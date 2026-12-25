/* ==========================================================================
   S A ORNAMENTS - Kisna-Inspired Storefront Interactions
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.getElementById('saMainNavbar');
    const spacer = document.getElementById('saHeaderSpacer');
    if (navbar) {
        let lastScrollY = Math.max(0, window.scrollY || 0);
        let ticking = false;
        let headerHeight = navbar.offsetHeight || 96;

        const updateHeader = () => {
            const currentY = Math.max(0, window.scrollY || 0);
            const scrollingDown = currentY > lastScrollY + 2;
            const scrollingUp = currentY < lastScrollY - 2;

            if (currentY <= 4) {
                // Back at very top: return seamlessly to natural flow above hero banner
                navbar.classList.remove('is-fixed-ready', 'is-visible');
                if (spacer) spacer.style.height = '0px';
                headerHeight = navbar.offsetHeight || headerHeight;
            } else if (currentY > headerHeight + 10) {
                // Past the header height: switch to fixed-ready mode with zero layout shift
                if (!navbar.classList.contains('is-fixed-ready')) {
                    headerHeight = navbar.offsetHeight || headerHeight;
                    if (spacer) spacer.style.height = headerHeight + 'px';
                    navbar.classList.add('is-fixed-ready');
                }

                if (scrollingUp) {
                    // Reveal smoothly on scroll up
                    navbar.classList.add('is-visible');
                } else if (scrollingDown) {
                    // Hide smoothly upward on scroll down
                    navbar.classList.remove('is-visible');
                }
            } else if (!navbar.classList.contains('is-fixed-ready')) {
                // Within initial header height from top: scroll naturally with banner
                if (spacer) spacer.style.height = '0px';
            } else if (scrollingDown) {
                navbar.classList.remove('is-visible');
            }

            lastScrollY = currentY;
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(updateHeader);
                ticking = true;
            }
        }, { passive: true });

        window.addEventListener('resize', () => {
            if (!navbar.classList.contains('is-fixed-ready')) {
                headerHeight = navbar.offsetHeight || headerHeight;
            }
        }, { passive: true });

        updateHeader();
    }

    // Sync Hero Custom Indicators
    const heroCarousel = document.getElementById('saHeroCarousel');
    const heroIndicators = document.querySelectorAll('#saHeroIndicators button');
    if (heroCarousel && heroIndicators.length) {
        heroCarousel.addEventListener('slide.bs.carousel', function (e) {
            heroIndicators.forEach((btn, idx) => {
                btn.classList.toggle('active', idx === e.to);
            });
        });
    }

    // Horizontal Category & Product Track Arrow Scrolling
    document.querySelectorAll('[data-scroll-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const track = document.getElementById(btn.dataset.scrollTarget);
            if (!track) return;
            const dir = btn.dataset.scrollDir === 'left' ? -1 : 1;
            track.scrollBy({ left: dir * Math.max(track.clientWidth * 0.72, 260), behavior: 'smooth' });
        });
    });

    // BestSellers Category Tabs
    const bsTabs = document.querySelectorAll('.kisna-tab-btn[data-bs-cat]');
    const bsItems = document.querySelectorAll('.kisna-bs-item');
    if (bsTabs.length && bsItems.length) {
        bsTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const targetCat = tab.dataset.bsCat;
                bsTabs.forEach((t) => t.classList.toggle('active', t === tab));
                bsItems.forEach((item) => {
                    const show = targetCat === 'all' || item.dataset.cat === targetCat;
                    item.classList.toggle('d-none', !show);
                });
                const track = document.getElementById('kisnaBestSellersTrack');
                if (track) track.scrollLeft = 0;
            });
        });
    }

    // Product Detail Gallery (Images + Optional MP4 Video) & Lightbox
    const mainFrame = document.getElementById('saDetailMainFrame');
    const mainImg = document.getElementById('saDetailMainImg');
    const mainVideo = document.getElementById('saDetailMainVideo');
    const zoomHint = document.getElementById('saDetailZoomHint');
    const thumbButtons = document.querySelectorAll('.sa-thumb-btn');
    const lightbox = document.getElementById('saLightbox');
    const lightboxImg = document.getElementById('saLightboxImg');
    const lightboxCounter = document.getElementById('saLightboxCounter');
    const lightboxClose = document.getElementById('saLightboxClose');
    const lightboxZoomBtn = document.getElementById('saLightboxZoomBtn');
    const lightboxPrev = document.getElementById('saLightboxPrev');
    const lightboxNext = document.getElementById('saLightboxNext');

    if (mainFrame && (mainImg || mainVideo)) {
        const imageSources = Array.from(thumbButtons)
            .filter((btn) => btn.dataset.type !== 'video')
            .map((btn) => btn.dataset.src);

        if (!imageSources.length && mainImg) {
            imageSources.push(mainImg.src);
        }

        let activeImgIndex = 0;

        const showMedia = (type, src) => {
            if (type === 'video' && mainVideo) {
                mainVideo.src = src;
                mainVideo.classList.remove('d-none');
                if (mainImg) mainImg.classList.add('d-none');
                if (zoomHint) zoomHint.classList.add('d-none');
                mainFrame.style.cursor = 'default';
            } else if (mainImg) {
                if (mainVideo) {
                    mainVideo.pause();
                    mainVideo.classList.add('d-none');
                }
                mainImg.src = src;
                mainImg.classList.remove('d-none');
                if (zoomHint) zoomHint.classList.remove('d-none');
                mainFrame.style.cursor = 'zoom-in';
                const idx = imageSources.indexOf(src);
                if (idx !== -1) activeImgIndex = idx;
            }
        };

        thumbButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                thumbButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                showMedia(btn.dataset.type || 'image', btn.dataset.src);
            });
        });

        if (mainImg) {
            mainFrame.addEventListener('mousemove', function (e) {
                if (window.innerWidth < 992 || mainImg.classList.contains('d-none')) return;
                const rect = mainFrame.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                mainImg.style.transformOrigin = `${x}% ${y}%`;
                mainImg.style.transform = 'scale(1.65)';
            });

            mainFrame.addEventListener('mouseleave', function () {
                mainImg.style.transformOrigin = 'center center';
                mainImg.style.transform = 'scale(1)';
            });
        }

        const selectLightboxImage = (index) => {
            if (!imageSources.length || !lightboxImg) return;
            activeImgIndex = (index + imageSources.length) % imageSources.length;
            lightboxImg.src = imageSources[activeImgIndex];
            lightboxImg.classList.remove('is-zoomed');
            if (lightboxCounter) {
                lightboxCounter.textContent = `${activeImgIndex + 1} / ${imageSources.length}`;
            }
        };

        mainFrame.addEventListener('click', () => {
            if (mainImg && mainImg.classList.contains('d-none')) return;
            if (!lightbox || !imageSources.length) return;
            selectLightboxImage(activeImgIndex);
            lightbox.classList.add('open');
            document.body.style.overflow = 'hidden';
        });

        const closeLightbox = () => {
            if (!lightbox) return;
            lightbox.classList.remove('open');
            if (lightboxImg) lightboxImg.classList.remove('is-zoomed');
            document.body.style.overflow = '';
        };

        if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
        if (lightboxZoomBtn && lightboxImg) {
            const toggleZoom = () => lightboxImg.classList.toggle('is-zoomed');
            lightboxZoomBtn.addEventListener('click', toggleZoom);
            lightboxImg.addEventListener('click', toggleZoom);
        }
        if (lightboxPrev) lightboxPrev.addEventListener('click', () => selectLightboxImage(activeImgIndex - 1));
        if (lightboxNext) lightboxNext.addEventListener('click', () => selectLightboxImage(activeImgIndex + 1));
        if (lightbox) {
            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox) closeLightbox();
            });
            document.addEventListener('keydown', (e) => {
                if (!lightbox.classList.contains('open')) return;
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowLeft') selectLightboxImage(activeImgIndex - 1);
                if (e.key === 'ArrowRight') selectLightboxImage(activeImgIndex + 1);
            });
        }
    }
});
