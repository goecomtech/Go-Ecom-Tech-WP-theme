(function () {
    'use strict';

    function parseIds(value) {
        return String(value || '').split(',').map(function (id) {
            return parseInt(id, 10) || 0;
        }).filter(function (id, index, arr) {
            return id && arr.indexOf(id) === index;
        });
    }

    function initSorter(root) {
        if (!root || root.dataset.ready === '1') return;
        root.dataset.ready = '1';

        var input = root.querySelector('.ge-product-sorter-value');
        var select = root.querySelector('.ge-product-sorter__select');
        var add = root.querySelector('.ge-product-sorter__add');
        var list = root.querySelector('.ge-product-sorter__list');
        if (!input || !select || !add || !list) return;
        list.setAttribute('data-empty', root.getAttribute('data-empty-text') || 'No manual products selected.');

        var labels = {};
        Array.prototype.forEach.call(select.options, function (opt) {
            if (opt.value) labels[String(opt.value)] = opt.textContent;
        });

        function save() {
            var ids = Array.prototype.map.call(list.querySelectorAll('li[data-id]'), function (li) {
                return li.getAttribute('data-id');
            });
            input.value = ids.join(',');
            input.dispatchEvent(new Event('change', { bubbles: true }));
            list.classList.toggle('is-empty', ids.length === 0);
        }

        function makeItem(id) {
            var li = document.createElement('li');
            li.setAttribute('data-id', id);
            li.setAttribute('draggable', 'true');
            li.innerHTML = '<label><input type="checkbox" checked> <span></span></label><button type="button" aria-label="Remove">×</button>';
            li.querySelector('span').textContent = labels[String(id)] || ('Product #' + id);
            li.querySelector('input').addEventListener('change', function () {
                if (!this.checked) {
                    li.remove();
                    save();
                }
            });
            li.querySelector('button').addEventListener('click', function () {
                li.remove();
                save();
            });
            li.addEventListener('dragstart', function () { li.classList.add('is-dragging'); });
            li.addEventListener('dragend', function () { li.classList.remove('is-dragging'); save(); });
            return li;
        }

        function render() {
            list.innerHTML = '';
            parseIds(input.value).forEach(function (id) { list.appendChild(makeItem(id)); });
            save();
        }

        add.addEventListener('click', function () {
            var id = parseInt(select.value, 10) || 0;
            if (!id || list.querySelector('li[data-id="' + id + '"]')) return;
            list.appendChild(makeItem(id));
            select.value = '';
            save();
        });

        list.addEventListener('dragover', function (event) {
            event.preventDefault();
            var dragging = list.querySelector('.is-dragging');
            if (!dragging) return;
            var after = Array.prototype.reduce.call(list.querySelectorAll('li:not(.is-dragging)'), function (closest, child) {
                var box = child.getBoundingClientRect();
                var offset = event.clientY - box.top - box.height / 2;
                return offset < 0 && offset > closest.offset ? { offset: offset, element: child } : closest;
            }, { offset: Number.NEGATIVE_INFINITY, element: null }).element;
            if (after) list.insertBefore(dragging, after);
            else list.appendChild(dragging);
        });

        render();
    }

    function boot() {
        document.querySelectorAll('.ge-product-sorter').forEach(initSorter);
    }

    document.addEventListener('DOMContentLoaded', boot);
    if (window.wp && wp.customize) wp.customize.bind('ready', boot);
})();