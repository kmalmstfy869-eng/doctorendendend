/**
 * Lightbox / Gallery مستقل تماماً (المرحلة 6)
 * - يدعم data-gallery="clinic-X"
 * - أسهم يمين / شمال
 * - كيبورد (ArrowLeft, ArrowRight, Escape)
 * - سوايب Touch Swipe على الموبايل
 * - عداد (1/5)
 * - لا يتعارض مع أي مودالات أو IDs قائمة
 */
(function () {
    'use strict';

    let currentGallery = [];
    let currentIndex = 0;
    let lightboxEl = null;
    let mainImgEl = null;
    let counterEl = null;
    let touchStartX = 0;
    let touchEndX = 0;

    function buildLightboxDOM() {
        if (lightboxEl) return;

        lightboxEl = document.createElement('div');
        lightboxEl.className = 'gl-lightbox';
        lightboxEl.setAttribute('role', 'dialog');
        lightboxEl.setAttribute('aria-modal', 'true');
        lightboxEl.setAttribute('aria-label', 'معرض الصور');

        lightboxEl.innerHTML = `
            <button type="button" class="gl-btn-close" aria-label="إغلاق">&times;</button>
            <button type="button" class="gl-btn-prev" aria-label="السابق">&#10095;</button>
            <div class="gl-container">
                <img src="" alt="صورة العرض المكبر" class="gl-main-image" />
            </div>
            <button type="button" class="gl-btn-next" aria-label="التالي">&#10094;</button>
            <div class="gl-counter"></div>
        `;

        document.body.appendChild(lightboxEl);

        mainImgEl = lightboxEl.querySelector('.gl-main-image');
        counterEl = lightboxEl.querySelector('.gl-counter');

        lightboxEl.querySelector('.gl-btn-close').addEventListener('click', closeLightbox);
        lightboxEl.querySelector('.gl-btn-prev').addEventListener('click', showPrev);
        lightboxEl.querySelector('.gl-btn-next').addEventListener('click', showNext);

        lightboxEl.addEventListener('click', function (e) {
            if (e.target === lightboxEl || e.target.classList.contains('gl-container')) {
                closeLightbox();
            }
        });

        // Touch Swipe
        lightboxEl.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        lightboxEl.addEventListener('touchend', function (e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });

        // Keyboard
        document.addEventListener('keydown', function (e) {
            if (!lightboxEl.classList.contains('gl-active')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') showPrev(); // RTL: Right is previous
            if (e.key === 'ArrowLeft') showNext();  // RTL: Left is next
        });
    }

    function handleSwipe() {
        const threshold = 45;
        if (touchEndX < touchStartX - threshold) {
            // Swiped Left
            showNext();
        } else if (touchEndX > touchStartX + threshold) {
            // Swiped Right
            showPrev();
        }
    }

    function openLightbox(galleryGroup, index) {
        buildLightboxDOM();
        currentGallery = galleryGroup;
        currentIndex = index;
        updateView();
        lightboxEl.classList.add('gl-active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        if (!lightboxEl) return;
        lightboxEl.classList.remove('gl-active');
        document.body.style.overflow = '';
    }

    function updateView() {
        if (!currentGallery.length) return;
        const item = currentGallery[currentIndex];
        mainImgEl.src = item.src;
        mainImgEl.alt = item.alt || 'صورة العيادة';
        counterEl.textContent = `${currentIndex + 1} / ${currentGallery.length}`;
    }

    function showNext() {
        if (!currentGallery.length) return;
        currentIndex = (currentIndex + 1) % currentGallery.length;
        updateView();
    }

    function showPrev() {
        if (!currentGallery.length) return;
        currentIndex = (currentIndex - 1 + currentGallery.length) % currentGallery.length;
        updateView();
    }

    function initGalleries() {
        // Collect items that have [data-gallery] or fall back to .med-gallery-image
        const galleryNodes = document.querySelectorAll('[data-gallery], .med-gallery-image');
        if (!galleryNodes.length) return;

        // Group by gallery name
        const groups = {};

        galleryNodes.forEach((node) => {
            const groupName = node.getAttribute('data-gallery') || 'default-clinic-gallery';
            if (!groups[groupName]) groups[groupName] = [];

            const img = node.tagName === 'IMG' ? node : node.querySelector('img');
            const src = node.getAttribute('data-image') || (img ? img.getAttribute('src') : '');

            if (src) {
                const itemIndex = groups[groupName].length;
                groups[groupName].push({
                    src: src,
                    alt: img ? img.getAttribute('alt') : ''
                });

                node.style.cursor = 'pointer';
                node.addEventListener('click', function (e) {
                    e.preventDefault();
                    openLightbox(groups[groupName], itemIndex);
                });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGalleries);
    } else {
        initGalleries();
    }

    window.AppGallery = {
        open: openLightbox,
        close: closeLightbox
    };
})();
