(function () {
    'use strict';

    var sidebar = document.getElementById('sidebar');
    var menuBtn = document.getElementById('menuBtn');
    var closeBtn = document.getElementById('closeBtn');
    if (menuBtn) { menuBtn.addEventListener('click', function () { sidebar.classList.add('active'); }); }
    if (closeBtn) { closeBtn.addEventListener('click', function () { sidebar.classList.remove('active'); }); }

    document.querySelectorAll('.menu .dropdown .menu-title').forEach(function (title) {
        title.addEventListener('click', function () { title.parentNode.classList.toggle('open'); });
    });

    var toast = document.querySelector('.toast_msg');
    if (toast) {
        setTimeout(function () {
            toast.style.opacity = '0';
            setTimeout(function () { toast.remove(); }, 500);
        }, 5000);
    }

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) { event.preventDefault(); }
        });
    });

    /* Search + pagination for list tables */
    var search = document.getElementById('searchData');
    var rows = Array.prototype.slice.call(document.querySelectorAll('#tableBody .data_row'));
    var pager = document.getElementById('pagination');
    var info = document.getElementById('tableInfo');
    if (!rows.length) {
        if (search) { search.closest('.search-box').style.visibility = 'hidden'; }
    } else if (pager) {
        var perPage = 10, page = 1, matches = rows;
        var button = function (label, target, active, disabled) {
            var b = document.createElement('button');
            b.type = 'button';
            b.innerHTML = label;
            b.className = 'page_btn' + (active ? ' active' : '');
            b.disabled = disabled;
            b.addEventListener('click', function () { page = target; draw(); });
            pager.appendChild(b);
        };
        var draw = function () {
            var pages = Math.max(1, Math.ceil(matches.length / perPage));
            page = Math.min(page, pages);
            var start = (page - 1) * perPage;
            rows.forEach(function (row) { row.style.display = 'none'; });
            matches.slice(start, start + perPage).forEach(function (row) { row.style.display = ''; });
            info.textContent = matches.length
                ? 'Showing ' + (start + 1) + ' to ' + Math.min(start + perPage, matches.length) + ' of ' + matches.length + ' entries'
                : 'No matching entries';
            pager.innerHTML = '';
            if (pages > 1) {
                button('<i class="fa-solid fa-chevron-left"></i>', page - 1, false, page === 1);
                for (var i = 1; i <= pages; i++) { button(i, i, i === page, false); }
                button('<i class="fa-solid fa-chevron-right"></i>', page + 1, false, page === pages);
            }
        };
        if (search) {
            search.addEventListener('input', function () {
                var term = search.value.toLowerCase();
                matches = rows.filter(function (row) { return row.textContent.toLowerCase().indexOf(term) !== -1; });
                page = 1;
                draw();
            });
        }
        draw();
    } else if (search) {
        search.closest('.search-box').style.visibility = 'hidden';
    }

    document.querySelectorAll('.image_input').forEach(function (input) {
        input.addEventListener('change', function () {
            var img = input.parentNode.querySelector('.image_preview img');
            if (input.files[0] && img) { img.src = URL.createObjectURL(input.files[0]); img.hidden = false; }
        });
    });

    if (window.ClassicEditor) {
        document.querySelectorAll('.rich_editor').forEach(function (area) {
            ClassicEditor.create(area, { removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'ImageUpload', 'MediaEmbed'] })
                .catch(function (error) { console.error(error); });
        });
    }
})();
