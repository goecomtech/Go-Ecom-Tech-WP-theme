<?php
/**
 * GoEcom Tech — GitHub Releases Auto-Updater
 *
 * Checks the configured GitHub repository's Releases API and integrates with
 * WordPress's native Theme Updates screen (Dashboard → Updates & Appearance → Themes).
 *
 * You can configure the repository either by:
 *   1. Defining GOECOM_GITHUB_REPO (e.g. 'username/goecom-tech') in wp-config.php or functions.php, OR
 *   2. Entering it in WP Admin → Appearance → Theme Updates.
 *
 * @package GoEcomTech
 * @since 1.15.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GoEcom_GitHub_Updater {

	const OPTION_KEY = 'goecom_github_updater_settings';
	const CACHE_TTL  = 21600; // 6 hours
	const ERR_TTL    = 900;   // 15 minutes on transient API errors

	/** @var self|null */
	private static $instance = null;

	public static function init() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_filter( 'pre_set_site_transient_update_themes', array( $this, 'inject_update' ) );
		add_filter( 'themes_api', array( $this, 'theme_info' ), 10, 3 );
		add_filter( 'upgrader_source_selection', array( $this, 'fix_source_folder' ), 10, 4 );
		add_filter( 'auto_update_theme', array( $this, 'maybe_auto_update' ), 10, 2 );
		add_filter( 'http_request_args', array( $this, 'maybe_add_auth_header' ), 10, 2 );
		add_action( 'upgrader_process_complete', array( $this, 'clear_cache_after_update' ), 10, 2 );

		if ( is_admin() ) {
			add_action( 'admin_menu', array( $this, 'register_admin_page' ) );
			add_action( 'admin_post_goecom_save_github_updater', array( $this, 'handle_save' ) );
			add_action( 'admin_post_goecom_check_github_update', array( $this, 'handle_manual_check' ) );
		}
	}

	/** Theme directory slug (always 'goecom-tech'). */
	public function get_theme_slug() {
		return get_template();
	}

	/** Current installed theme version from style.css. */
	public function get_current_version() {
		$theme = wp_get_theme( $this->get_theme_slug() );
		$ver   = $theme->exists() ? (string) $theme->get( 'Version' ) : '';
		return $ver !== '' ? $ver : ( defined( 'GOECOM_VERSION' ) ? GOECOM_VERSION : '1.0.0' );
	}

	/** Saved updater settings merged with defaults/constants. */
	public function get_settings() {
		$saved = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		$default_repo = defined( 'GOECOM_GITHUB_REPO' ) ? (string) GOECOM_GITHUB_REPO : '';
		$repo         = isset( $saved['repo'] ) && trim( (string) $saved['repo'] ) !== ''
			? (string) $saved['repo']
			: $default_repo;

		return array(
			'repo'        => $this->normalize_repo( $repo ),
			'auto_update' => ! empty( $saved['auto_update'] ),
			'token'       => isset( $saved['token'] ) ? trim( (string) $saved['token'] ) : '',
		);
	}

	/** Normalize 'https://github.com/owner/repo' or 'owner/repo' -> 'owner/repo'. */
	public function normalize_repo( $raw ) {
		$raw = trim( (string) $raw );
		if ( '' === $raw ) {
			return '';
		}
		if ( preg_match( '#github\.com[:/]([^/\s]+/[^/\s?#]+)#i', $raw, $m ) ) {
			$raw = $m[1];
		}
		$raw = preg_replace( '/\.git$/i', '', $raw );
		$raw = trim( $raw, "/ \t\n\r\0\x0B" );
		if ( ! preg_match( '/^[A-Za-z0-9_.-]+\/[A-Za-z0-9_.-]+$/', $raw ) ) {
			return '';
		}
		return $raw;
	}

	/** Resolve optional GitHub token (constant takes precedence if defined). */
	private function get_token() {
		if ( defined( 'GOECOM_GITHUB_TOKEN' ) && GOECOM_GITHUB_TOKEN ) {
			return trim( (string) GOECOM_GITHUB_TOKEN );
		}
		$settings = $this->get_settings();
		return $settings['token'];
	}

	/** Transient cache key scoped to current repo. */
	private function get_cache_key( $repo ) {
		return 'goecom_gh_rel_' . md5( $repo );
	}

	/** Fetch latest GitHub Release info (cached). */
	public function fetch_latest_release( $force = false ) {
		$settings = $this->get_settings();
		$repo     = $settings['repo'];
		if ( '' === $repo ) {
			return null;
		}

		$cache_key = $this->get_cache_key( $repo );
		if ( ! $force ) {
			$cached = get_site_transient( $cache_key );
			if ( is_array( $cached ) ) {
				return ! empty( $cached['error'] ) ? null : $cached;
			}
		}

		$url     = 'https://api.github.com/repos/' . $repo . '/releases/latest';
		$headers = array(
			'Accept'     => 'application/vnd.github+json',
			'User-Agent' => 'GoEcom-Tech-Updater/' . $this->get_current_version() . '; ' . home_url( '/' ),
		);
		$token = $this->get_token();
		if ( '' !== $token ) {
			$headers['Authorization'] = 'Bearer ' . $token;
		}

		$response = wp_remote_get( $url, array(
			'timeout' => 12,
			'headers' => $headers,
		) );

		if ( is_wp_error( $response ) ) {
			set_site_transient( $cache_key, array( 'error' => $response->get_error_message() ), self::ERR_TTL );
			return null;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );

		if ( 200 !== $code || ! is_array( $data ) || empty( $data['tag_name'] ) ) {
			$msg = is_array( $data ) && ! empty( $data['message'] ) ? (string) $data['message'] : 'HTTP ' . $code;
			set_site_transient( $cache_key, array( 'error' => $msg ), self::ERR_TTL );
			return null;
		}

		$tag     = (string) $data['tag_name'];
		$version = ltrim( trim( $tag ), 'vV' );
		if ( '' === $version ) {
			return null;
		}

		// Prefer the packaged theme .zip release asset; fall back to GitHub zipball.
		$package   = '';
		$slug      = $this->get_theme_slug();
		$zip_asset = null;

		if ( ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
			foreach ( $data['assets'] as $asset ) {
				if ( empty( $asset['name'] ) ) {
					continue;
				}
				$name = (string) $asset['name'];
				if ( substr( strtolower( $name ), -4 ) !== '.zip' ) {
					continue;
				}
				if ( strtolower( $name ) === strtolower( $slug . '.zip' ) ) {
					$zip_asset = $asset;
					break;
				}
				if ( null === $zip_asset ) {
					$zip_asset = $asset;
				}
			}
		}

		if ( $zip_asset ) {
			if ( '' !== $token && ! empty( $zip_asset['url'] ) ) {
				$package = (string) $zip_asset['url'];
			} elseif ( ! empty( $zip_asset['browser_download_url'] ) ) {
				$package = (string) $zip_asset['browser_download_url'];
			}
		}

		if ( '' === $package && ! empty( $data['zipball_url'] ) ) {
			$package = (string) $data['zipball_url'];
		}

		if ( '' === $package ) {
			return null;
		}

		$release = array(
			'version'      => $version,
			'tag_name'     => $tag,
			'html_url'     => ! empty( $data['html_url'] ) ? (string) $data['html_url'] : 'https://github.com/' . $repo . '/releases',
			'body'         => ! empty( $data['body'] ) ? (string) $data['body'] : '',
			'published_at' => ! empty( $data['published_at'] ) ? (string) $data['published_at'] : '',
			'package'      => $package,
			'checked_at'   => time(),
		);

		set_site_transient( $cache_key, $release, self::CACHE_TTL );
		return $release;
	}

	/** Hook into WordPress theme update check. */
	public function inject_update( $transient ) {
		if ( ! is_object( $transient ) ) {
			return $transient;
		}

		$slug    = $this->get_theme_slug();
		$current = $this->get_current_version();
		$force   = isset( $_GET['force-check'] ) && '1' === (string) $_GET['force-check'];
		$release = $this->fetch_latest_release( $force );

		if ( ! is_array( $release ) || empty( $release['version'] ) ) {
			return $transient;
		}

		if ( version_compare( $release['version'], $current, '>' ) ) {
			$transient->response[ $slug ] = array(
				'theme'       => $slug,
				'new_version' => $release['version'],
				'url'         => $release['html_url'],
				'package'     => $release['package'],
			);
			if ( isset( $transient->no_update[ $slug ] ) ) {
				unset( $transient->no_update[ $slug ] );
			}
		} else {
			if ( ! isset( $transient->no_update ) || ! is_array( $transient->no_update ) ) {
				$transient->no_update = array();
			}
			$transient->no_update[ $slug ] = array(
				'theme'       => $slug,
				'new_version' => $current,
				'url'         => $release['html_url'],
				'package'     => '',
			);
			if ( isset( $transient->response[ $slug ] ) ) {
				unset( $transient->response[ $slug ] );
			}
		}

		return $transient;
	}

	/** Populate "View version details" modal inside WordPress Dashboard. */
	public function theme_info( $result, $action, $args ) {
		if ( 'theme_information' !== $action || empty( $args->slug ) || $args->slug !== $this->get_theme_slug() ) {
			return $result;
		}

		$release = $this->fetch_latest_release();
		if ( ! is_array( $release ) ) {
			return $result;
		}

		$theme = wp_get_theme( $this->get_theme_slug() );
		$info  = new stdClass();

		$info->name          = $theme->get( 'Name' ) ?: 'GoEcom Tech';
		$info->slug          = $this->get_theme_slug();
		$info->version       = $release['version'];
		$info->author        = $theme->get( 'Author' ) ?: 'GoEcom Tech';
		$info->homepage      = $release['html_url'];
		$info->requires      = $theme->get( 'RequiresWP' ) ?: '6.2';
		$info->requires_php  = $theme->get( 'RequiresPHP' ) ?: '8.0';
		$info->last_updated  = $release['published_at'];
		$info->download_link = $release['package'];
		$info->sections      = array(
			'description' => wp_kses_post( wpautop( $theme->get( 'Description' ) ) ),
			'changelog'   => $release['body'] !== ''
				? '<pre style="white-space:pre-wrap">' . esc_html( $release['body'] ) . '</pre>'
				: '<p>' . esc_html__( 'Updated via GitHub Releases.', 'goecom-tech' ) . '</p>',
		);

		return $info;
	}

	/**
	 * Ensure the extracted zip folder name matches 'goecom-tech' so WordPress
	 * updates the active theme in place rather than creating a versioned folder.
	 */
	public function fix_source_folder( $source, $remote_source, $upgrader, $hook_extra ) {
		global $wp_filesystem;
		if ( ! $wp_filesystem ) {
			return $source;
		}

		$slug = $this->get_theme_slug();
		$is_our_theme = isset( $hook_extra['theme'] ) && $hook_extra['theme'] === $slug;

		if ( ! $is_our_theme ) {
			$settings = $this->get_settings();
			$base     = basename( untrailingslashit( $source ) );
			$repo_end = $settings['repo'] ? basename( $settings['repo'] ) : '';
			$matches_repo = $repo_end && 0 === stripos( $base, str_replace( '/', '-', $settings['repo'] ) );
			if ( ! $matches_repo && 0 !== stripos( $base, $slug ) ) {
				return $source;
			}
		}

		$source_slash = trailingslashit( $source );

		// Handle zipballs where the theme lives inside a nested goecom-tech/ subdirectory.
		if ( ! $wp_filesystem->exists( $source_slash . 'style.css' ) && $wp_filesystem->exists( $source_slash . $slug . '/style.css' ) ) {
			$source_slash = $source_slash . $slug . '/';
		}

		$target = trailingslashit( $remote_source ) . $slug . '/';
		if ( $source_slash === $target ) {
			return $source_slash;
		}

		if ( $wp_filesystem->exists( $target ) ) {
			$wp_filesystem->delete( $target, true );
		}

		if ( $wp_filesystem->move( $source_slash, $target ) ) {
			return $target;
		}

		return $source;
	}

	/** Enable silent background auto-updates when toggled on in theme settings. */
	public function maybe_auto_update( $update, $item ) {
		if ( isset( $item->theme ) && $item->theme === $this->get_theme_slug() ) {
			$settings = $this->get_settings();
			if ( ! empty( $settings['auto_update'] ) ) {
				return true;
			}
		}
		return $update;
	}

	/** Add auth header when downloading from GitHub API/zipball with a token. */
	public function maybe_add_auth_header( $args, $url ) {
		$token = $this->get_token();
		if ( '' === $token ) {
			return $args;
		}
		$host = wp_parse_url( $url, PHP_URL_HOST );
		if ( in_array( $host, array( 'api.github.com', 'github.com', 'codeload.github.com' ), true ) ) {
			if ( ! isset( $args['headers'] ) || ! is_array( $args['headers'] ) ) {
				$args['headers'] = array();
			}
			$args['headers']['Authorization'] = 'Bearer ' . $token;
			if ( 'api.github.com' === $host && false !== strpos( $url, '/releases/assets/' ) ) {
				$args['headers']['Accept'] = 'application/octet-stream';
			}
		}
		return $args;
	}

	/** Purge cached GitHub release info after a theme update completes. */
	public function clear_cache_after_update( $upgrader, $options ) {
		if ( ! empty( $options['type'] ) && 'theme' === $options['type'] ) {
			$settings = $this->get_settings();
			if ( $settings['repo'] ) {
				delete_site_transient( $this->get_cache_key( $settings['repo'] ) );
			}
		}
	}

	/** Register WP Admin → Appearance → Theme Updates page. */
	public function register_admin_page() {
		add_theme_page(
			__( 'GoEcom Theme Updates', 'goecom-tech' ),
			__( 'Theme Updates', 'goecom-tech' ),
			'update_themes',
			'goecom-theme-updates',
			array( $this, 'render_admin_page' )
		);
	}

	/** Render admin settings & status page. */
	public function render_admin_page() {
		if ( ! current_user_can( 'update_themes' ) ) {
			return;
		}

		$settings = $this->get_settings();
		$current  = $this->get_current_version();
		$release  = $settings['repo'] ? $this->fetch_latest_release() : null;
		$has_upd  = is_array( $release ) && version_compare( $release['version'], $current, '>' );
		$saved_ok = isset( $_GET['saved'] ) && '1' === (string) $_GET['saved'];
		$checked  = isset( $_GET['checked'] ) && '1' === (string) $_GET['checked'];
		$last_err = '';
		if ( $settings['repo'] && ! is_array( $release ) ) {
			$cached = get_site_transient( $this->get_cache_key( $settings['repo'] ) );
			if ( is_array( $cached ) && ! empty( $cached['error'] ) ) {
				$last_err = (string) $cached['error'];
			}
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'GoEcom Tech — GitHub Auto Updates', 'goecom-tech' ); ?></h1>

			<?php if ( $saved_ok ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'GitHub updater settings saved.', 'goecom-tech' ); ?></p></div>
			<?php endif; ?>

			<?php if ( $checked ) : ?>
				<div class="notice notice-info is-dismissible"><p>
					<?php
					if ( $has_upd ) {
						printf(
							/* translators: %s: remote version */
							esc_html__( 'New update available: v%s! Go to Dashboard → Updates or click the update button below.', 'goecom-tech' ),
							esc_html( $release['version'] )
						);
					} elseif ( is_array( $release ) ) {
						esc_html_e( 'You are running the latest version.', 'goecom-tech' );
					} else {
						esc_html_e( 'Could not fetch release info from GitHub.', 'goecom-tech' );
					}
					?>
				</p></div>
			<?php endif; ?>

			<div class="card" style="max-width:740px;padding:18px 22px;margin-top:16px">
				<h2 style="margin-top:0"><?php esc_html_e( 'Update Status', 'goecom-tech' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Installed Version', 'goecom-tech' ); ?></th>
						<td><code>v<?php echo esc_html( $current ); ?></code></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Connected Repository', 'goecom-tech' ); ?></th>
						<td>
							<?php if ( $settings['repo'] ) : ?>
								<a href="<?php echo esc_url( 'https://github.com/' . $settings['repo'] ); ?>" target="_blank" rel="noopener"><code><?php echo esc_html( $settings['repo'] ); ?></code></a>
							<?php else : ?>
								<em><?php esc_html_e( 'Not connected yet', 'goecom-tech' ); ?></em>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Latest GitHub Release', 'goecom-tech' ); ?></th>
						<td>
							<?php if ( is_array( $release ) ) : ?>
								<code>v<?php echo esc_html( $release['version'] ); ?></code>
								<?php if ( $has_upd ) : ?>
									<span style="display:inline-block;margin-left:8px;padding:2px 8px;border-radius:999px;background:#dbeafe;color:#1d4ed8;font-weight:600;font-size:12px"><?php esc_html_e( 'Update available', 'goecom-tech' ); ?></span>
									<p style="margin-top:8px">
										<a class="button button-primary" href="<?php echo esc_url( admin_url( 'update-core.php' ) ); ?>"><?php esc_html_e( 'Go to WordPress Updates', 'goecom-tech' ); ?></a>
									</p>
								<?php else : ?>
									<span style="display:inline-block;margin-left:8px;padding:2px 8px;border-radius:999px;background:#dcfce7;color:#166534;font-weight:600;font-size:12px"><?php esc_html_e( 'Up to date', 'goecom-tech' ); ?></span>
								<?php endif; ?>
							<?php elseif ( $last_err ) : ?>
								<span style="color:#b91c1c"><?php echo esc_html( $last_err ); ?></span>
							<?php else : ?>
								<span>—</span>
							<?php endif; ?>
						</td>
					</tr>
				</table>

				<?php if ( $settings['repo'] ) : ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="goecom_check_github_update" />
						<?php wp_nonce_field( 'goecom_check_github_update' ); ?>
						<?php submit_button( __( 'Check for Updates Now', 'goecom-tech' ), 'secondary', 'submit', false ); ?>
					</form>
				<?php endif; ?>
			</div>

			<div class="card" style="max-width:740px;padding:18px 22px;margin-top:16px">
				<h2 style="margin-top:0"><?php esc_html_e( 'GitHub Connection Settings', 'goecom-tech' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="goecom_save_github_updater" />
					<?php wp_nonce_field( 'goecom_save_github_updater' ); ?>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="goecom_gh_repo"><?php esc_html_e( 'GitHub Repository', 'goecom-tech' ); ?></label></th>
							<td>
								<input id="goecom_gh_repo" name="repo" type="text" class="regular-text" value="<?php echo esc_attr( $settings['repo'] ); ?>" placeholder="username/goecom-tech" />
								<p class="description"><?php esc_html_e( 'Enter owner/repo (e.g. yourname/goecom-tech) or paste the full GitHub repository URL.', 'goecom-tech' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Automatic Updates', 'goecom-tech' ); ?></th>
							<td>
								<label>
									<input type="checkbox" name="auto_update" value="1" <?php checked( $settings['auto_update'] ); ?> />
									<?php esc_html_e( 'Automatically install new theme releases in the background', 'goecom-tech' ); ?>
								</label>
								<p class="description"><?php esc_html_e( 'When enabled, WordPress automatically updates this theme whenever a new GitHub Release is published.', 'goecom-tech' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="goecom_gh_token"><?php esc_html_e( 'GitHub Token (Optional)', 'goecom-tech' ); ?></label></th>
							<td>
								<input id="goecom_gh_token" name="token" type="password" class="regular-text" value="<?php echo esc_attr( $settings['token'] ); ?>" autocomplete="new-password" />
								<p class="description"><?php esc_html_e( 'Not needed for public repositories. Only add a token if you switch to a private repository or want higher API rate limits.', 'goecom-tech' ); ?></p>
							</td>
						</tr>
					</table>

					<?php submit_button( __( 'Save Settings', 'goecom-tech' ) ); ?>
				</form>
			</div>
		</div>
		<?php
	}

	/** Handle settings form submission. */
	public function handle_save() {
		if ( ! current_user_can( 'update_themes' ) ) {
			wp_die( 'Forbidden' );
		}
		check_admin_referer( 'goecom_save_github_updater' );

		$raw_repo    = isset( $_POST['repo'] ) ? wp_unslash( $_POST['repo'] ) : '';
		$repo        = $this->normalize_repo( $raw_repo );
		$auto_update = ! empty( $_POST['auto_update'] );
		$token       = isset( $_POST['token'] ) ? sanitize_text_field( wp_unslash( $_POST['token'] ) ) : '';

		$old = $this->get_settings();
		if ( $old['repo'] ) {
			delete_site_transient( $this->get_cache_key( $old['repo'] ) );
		}
		if ( $repo ) {
			delete_site_transient( $this->get_cache_key( $repo ) );
		}

		update_option( self::OPTION_KEY, array(
			'repo'        => $repo,
			'auto_update' => $auto_update,
			'token'       => $token,
		), false );

		delete_site_transient( 'update_themes' );

		wp_safe_redirect( add_query_arg( array( 'page' => 'goecom-theme-updates', 'saved' => '1' ), admin_url( 'themes.php' ) ) );
		exit;
	}

	/** Handle manual "Check for Updates Now" button. */
	public function handle_manual_check() {
		if ( ! current_user_can( 'update_themes' ) ) {
			wp_die( 'Forbidden' );
		}
		check_admin_referer( 'goecom_check_github_update' );

		$settings = $this->get_settings();
		if ( $settings['repo'] ) {
			delete_site_transient( $this->get_cache_key( $settings['repo'] ) );
			$this->fetch_latest_release( true );
		}

		delete_site_transient( 'update_themes' );
		wp_update_themes();

		wp_safe_redirect( add_query_arg( array( 'page' => 'goecom-theme-updates', 'checked' => '1' ), admin_url( 'themes.php' ) ) );
		exit;
	}
}

GoEcom_GitHub_Updater::init();
