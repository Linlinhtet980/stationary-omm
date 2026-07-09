document.addEventListener('DOMContentLoaded', function () {

    /* ---------------- Mobile sidebar toggle ---------------- */
    var sidebarToggle = document.getElementById('sidebar-toggle');
    var sidebar = document.querySelector('.admin-sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('admin-sidebar--open');
        });

        document.addEventListener('click', function (e) {
            if (sidebar.classList.contains('admin-sidebar--open') &&
                !sidebar.contains(e.target) &&
                e.target !== sidebarToggle) {
                sidebar.classList.remove('admin-sidebar--open');
            }
        });
    }

    /*
     * ---------------- Delete confirmation ----------------
     * Usage: <form data-confirm="Delete this product?"> ... </form>
     * Works on any form (typically the small DELETE forms in table rows).
     */
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    /*
     * ---------------- Image preview ----------------
     * Usage: <input type="file" data-preview-target="#my-preview">
     *        <div id="my-preview" class="image-preview">📦</div>
     * On file select, swaps the preview box's content for an <img>.
     */
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.querySelector(input.dataset.previewTarget);
            var file = input.files && input.files[0];

            if (!target || !file) {
                return;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                target.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            };
            reader.readAsDataURL(file);
        });
    });

    /*
     * ---------------- Auto-submit filter selects ----------------
     * Usage: <select data-auto-submit>...</select> inside a <form>
     */
    document.querySelectorAll('[data-auto-submit]').forEach(function (el) {
        el.addEventListener('change', function () {
            el.form && el.form.submit();
        });
    });
});
