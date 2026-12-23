/* ==========================================================================
   S A ORNAMENTS - Admin Dashboard Interactive Scripts
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
    // Responsive Sidebar Drawer
    const sidebar = document.getElementById('adSidebar');
    const backdrop = document.getElementById('adSidebarBackdrop');
    const toggleBtn = document.getElementById('adSidebarToggle');

    const closeSidebar = () => {
        if (sidebar) sidebar.classList.remove('show');
        if (backdrop) backdrop.classList.remove('show');
    };

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            if (backdrop) backdrop.classList.toggle('show');
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    // Live Image File Preview
    document.querySelectorAll('[data-preview-target]').forEach((input) => {
        const targetId = input.dataset.previewTarget;
        const previewImg = document.getElementById(targetId);
        if (!previewImg) return;

        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // Live Image URL Preview
    document.querySelectorAll('[data-url-preview-target]').forEach((input) => {
        const targetId = input.dataset.urlPreviewTarget;
        const previewImg = document.getElementById(targetId);
        if (!previewImg) return;

        input.addEventListener('input', function () {
            const val = this.value.trim();
            if (val.startsWith('http://') || val.startsWith('https://')) {
                previewImg.src = val;
                previewImg.classList.remove('d-none');
            }
        });
    });

    // Multiple Product Gallery Previews
    const multiInput = document.getElementById('additionalImagesInput');
    const multiContainer = document.getElementById('additionalImagesPreview');
    if (multiInput && multiContainer) {
        multiInput.addEventListener('change', function () {
            multiContainer.innerHTML = '';
            Array.from(this.files || []).forEach((file) => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'ad-thumb';
                    multiContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    }
});
