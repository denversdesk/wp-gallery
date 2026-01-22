jQuery(document).ready(function($) {
    // State
    let currentIndex = 0;
    let isDescVisible = false;
    let allItems = [];

    // Helper to get elements (dynamic, as they might be re-rendered by Elementor)
    function getLightboxElements() {
        return {
            lightbox: document.getElementById('lightbox'),
            mediaContainer: document.getElementById('lightbox-media-container'),
            img: document.getElementById('lightbox-img'),
            video: document.getElementById('lightbox-video'),
            title: document.getElementById('lightbox-title'),
            desc: document.getElementById('lightbox-desc'),
            credit: document.getElementById('lightbox-credit'),
            descPanel: document.getElementById('lightbox-desc-panel'),
            thumbnails: document.getElementById('lightbox-thumbnails')
        };
    }

    function refreshItems() {
        allItems = Array.from(document.querySelectorAll('.gallery-item'));
    }

    function initThumbnails() {
        const els = getLightboxElements();
        if (!els.thumbnails) return;

        els.thumbnails.innerHTML = '';
        allItems.forEach((item, index) => {
            const thumbSrc = item.getAttribute('data-thumb');
            const thumbDiv = document.createElement('div');

            const isActive = index === currentIndex;
            const activeClass = 'border-4 opacity-100 scale-110 z-10';
            const inactiveClass = 'border opacity-50 hover:opacity-100 hover:scale-110 hover:border-4';

            thumbDiv.className = `flex-shrink-0 w-20 h-16 cursor-pointer transition-all duration-200 border-primary ${isActive ? activeClass : inactiveClass}`;

            const img = document.createElement('img');
            img.src = thumbSrc;
            img.className = "w-full h-full object-cover";

            thumbDiv.appendChild(img);

            thumbDiv.onclick = (e) => {
                e.stopPropagation();
                openLightbox(index);
            };
            els.thumbnails.appendChild(thumbDiv);
        });
    }

    function openLightbox(index) {
        refreshItems();
        if (index < 0 || index >= allItems.length) return;

        const els = getLightboxElements();
        if (!els.lightbox) return;

        currentIndex = index;

        els.lightbox.classList.remove('invisible', 'opacity-0');
        els.lightbox.classList.add('opacity-100');

        updateLightboxContent('none');
        initThumbnails();

        setTimeout(() => {
            const elsNow = getLightboxElements();
            if (elsNow.thumbnails && elsNow.thumbnails.children[currentIndex]) {
                 elsNow.thumbnails.children[currentIndex].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }, 100);
    }

    function updateLightboxContent(direction = 'none') {
        const item = allItems[currentIndex];
        if (!item) return;

        const type = item.getAttribute('data-type');
        const src = item.getAttribute('data-src');
        const title = item.getAttribute('data-title');
        const desc = item.getAttribute('data-desc');
        const credit = item.getAttribute('data-credit');

        const els = getLightboxElements();

        const updateDOM = () => {
             const els = getLightboxElements();
             if (!els.img) return;

            els.img.classList.add('hidden');
            els.video.classList.add('hidden');

            if (type === 'video') {
                els.video.src = src;
                els.video.classList.remove('hidden');
                els.video.classList.remove('opacity-0');
            } else {
                els.img.src = src;
                els.img.classList.remove('hidden');
                els.img.classList.remove('opacity-0');
            }

            if (els.title) els.title.textContent = title;
            if (els.desc) els.desc.textContent = desc;
            if (els.credit) els.credit.textContent = credit;

            updateDescriptionPanel();
        };

        if (direction === 'none') {
            if (els.mediaContainer) els.mediaContainer.classList.add('opacity-0');
            if (els.video) els.video.src = "";

            setTimeout(() => {
                updateDOM();
                const els = getLightboxElements();
                if (els.mediaContainer) els.mediaContainer.classList.remove('opacity-0');
            }, 100);
        } else {
            const slideOutClass = direction === 'next' ? '-translate-x-full' : 'translate-x-full';
            const slideInStartClass = direction === 'next' ? 'translate-x-full' : '-translate-x-full';

            if (els.mediaContainer) els.mediaContainer.classList.add('transition-all', 'duration-300', 'ease-in-out', slideOutClass, 'opacity-0');

            setTimeout(() => {
                const els = getLightboxElements();
                if (els.mediaContainer) {
                    els.mediaContainer.classList.remove('transition-all', 'duration-300', 'ease-in-out', slideOutClass);
                    els.mediaContainer.classList.add(slideInStartClass);
                }

                if (els.video) els.video.src = "";

                updateDOM();

                const elsAfter = getLightboxElements();
                if (elsAfter.mediaContainer) {
                    void elsAfter.mediaContainer.offsetWidth;
                    elsAfter.mediaContainer.classList.add('transition-all', 'duration-300', 'ease-in-out');
                    elsAfter.mediaContainer.classList.remove(slideInStartClass, 'opacity-0');
                }
            }, 300);
        }
    }

    function closeLightbox() {
        const els = getLightboxElements();
        if (!els.lightbox) return;

        els.lightbox.classList.remove('opacity-100');
        els.lightbox.classList.add('opacity-0');

        setTimeout(() => {
            const els = getLightboxElements();
            if (els.lightbox) els.lightbox.classList.add('invisible');
            if (els.video) els.video.src = "";
            isDescVisible = false;
            updateDescriptionPanel();
            if (els.mediaContainer) els.mediaContainer.className = "relative w-full h-full flex items-center justify-center opacity-100 transition-opacity duration-300";
        }, 300);
    }

    function toggleDescription() {
        isDescVisible = !isDescVisible;
        updateDescriptionPanel();
    }

    // Expose for the onclick in HTML
    window.toggleDescription = toggleDescription;

    function updateDescriptionPanel() {
        const els = getLightboxElements();
        if (!els.descPanel) return;

        if (isDescVisible) {
            els.descPanel.classList.remove('translate-y-[100%]', 'opacity-0');
        } else {
            els.descPanel.classList.add('translate-y-[100%]', 'opacity-0');
        }
    }

    // Event Delegation
    document.body.addEventListener('click', function(e) {
        // Gallery Item
        const item = e.target.closest('.gallery-item');
        if (item) {
            refreshItems();
            const index = allItems.indexOf(item);
            if (index !== -1) openLightbox(index);
            return;
        }

        // Lightbox Close
        if (e.target.closest('#lightbox-close')) {
            closeLightbox();
            return;
        }

        // Next
        if (e.target.closest('#lightbox-next')) {
            currentIndex = (currentIndex + 1) % allItems.length;
            updateLightboxContent('next');
            initThumbnails();
            return;
        }

        // Prev
        if (e.target.closest('#lightbox-prev')) {
            currentIndex = (currentIndex - 1 + allItems.length) % allItems.length;
            updateLightboxContent('prev');
            initThumbnails();
            return;
        }

        // Info Btn
        if (e.target.closest('#lightbox-info-btn')) {
            toggleDescription();
            return;
        }

        // Scroll Left
        if (e.target.closest('#thumbs-scroll-left')) {
            const els = getLightboxElements();
            if (els.thumbnails) els.thumbnails.scrollBy({ left: -100, behavior: 'smooth' });
            return;
        }

        // Scroll Right
        if (e.target.closest('#thumbs-scroll-right')) {
            const els = getLightboxElements();
            if (els.thumbnails) els.thumbnails.scrollBy({ left: 100, behavior: 'smooth' });
            return;
        }

        // Click outside (Background)
        const els = getLightboxElements();
        if (els.lightbox && !els.lightbox.classList.contains('invisible') && !els.lightbox.classList.contains('opacity-0')) {
             if (e.target === els.lightbox || (els.mediaContainer && e.target === els.mediaContainer)) {
                 // Optional close on background click
                 // closeLightbox();
             }
        }
    });

    // Keydown
    document.addEventListener('keydown', (e) => {
        const els = getLightboxElements();
        if (!els.lightbox || els.lightbox.classList.contains('invisible')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') {
            currentIndex = (currentIndex + 1) % allItems.length;
            updateLightboxContent('next');
            initThumbnails();
        }
        if (e.key === 'ArrowLeft') {
            currentIndex = (currentIndex - 1 + allItems.length) % allItems.length;
            updateLightboxContent('prev');
            initThumbnails();
        }
    });

});
