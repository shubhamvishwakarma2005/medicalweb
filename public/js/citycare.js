document.addEventListener('DOMContentLoaded', () => {
    // Admin collapsible sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminBody = document.getElementById('adminBody');

    if (sidebarToggle && adminBody) {
        sidebarToggle.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                adminBody.classList.toggle('sidebar-open');
            } else {
                adminBody.classList.toggle('sidebar-collapsed');
            }
        });
    }

    // Delete confirmation prompts for admin forms
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Are you sure you want to delete this record?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Website preview viewport switcher (Admin Preview page)
    const previewFrame = document.getElementById('websitePreviewFrame');
    const viewportButtons = document.querySelectorAll('[data-preview-width]');

    if (previewFrame && viewportButtons.length > 0) {
        viewportButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                viewportButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                previewFrame.style.width = btn.getAttribute('data-preview-width');
            });
        });
    }

    // QR Code custom URL input toggle
    const presetSelect = document.getElementById('qrPresetSelect');
    const customUrlGroup = document.getElementById('customUrlGroup');
    if (presetSelect && customUrlGroup) {
        const syncCustomGroup = () => {
            customUrlGroup.style.display = presetSelect.value === 'custom' ? 'block' : 'none';
        };
        syncCustomGroup();
        presetSelect.addEventListener('change', syncCustomGroup);
    }
});
