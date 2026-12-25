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

    // Highlight ANY file input zone when a file is selected
    document.querySelectorAll('input[type="file"]').forEach((input) => {
        input.addEventListener('change', function () {
            const zone = this.closest('.ad-upload-zone');
            const badge = zone ? zone.querySelector('.ad-file-status') : null;
            if (this.files && this.files.length > 0) {
                if (zone) zone.classList.add('has-file');
                if (badge) {
                    const count = this.files.length;
                    badge.textContent = count > 1
                        ? `✓ ${count} files selected`
                        : `✓ Selected: ${this.files[0].name}`;
                    badge.classList.remove('d-none');
                }
            }
        });
    });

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

    // Live Video File Preview
    document.querySelectorAll('[data-video-preview-target]').forEach((input) => {
        const targetId = input.dataset.videoPreviewTarget;
        const previewVideo = document.getElementById(targetId);
        if (!previewVideo) return;

        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                previewVideo.src = URL.createObjectURL(this.files[0]);
                previewVideo.classList.remove('d-none');
                previewVideo.load();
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
