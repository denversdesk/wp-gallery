/**
 * AMK Media Gallery JavaScript
 */
(function ($) {
    'use strict';

    class AMKGallery {
        constructor($wrapper) {
            this.$wrapper = $wrapper;
            this.$galleryItems = $wrapper.find('.amk-gallery-item');
            this.$lightbox = $wrapper.find('.amk-lightbox');
            this.$mediaContainer = this.$lightbox.find('.amk-lightbox-media-container');
            this.$img = this.$lightbox.find('.amk-lightbox-img');
            this.$video = this.$lightbox.find('.amk-lightbox-video');
            this.$title = this.$lightbox.find('.amk-lightbox-title');
            this.$desc = this.$lightbox.find('.amk-lightbox-desc');
            this.$credit = this.$lightbox.find('.amk-credit-text');
            this.$descPanel = this.$lightbox.find('.amk-lightbox-desc-panel');
            this.$thumbnailsContainer = this.$lightbox.find('.amk-thumbnails-container');

            this.currentIndex = 0;
            this.isDescVisible = false;

            this.init();
        }

        init() {
            this.bindEvents();
        }

        bindEvents() {
            const self = this;

            // Gallery item click
            this.$galleryItems.on('click', function () {
                const index = self.$galleryItems.index($(this));
                self.openLightbox(index);
            });

            // Close button
            this.$lightbox.find('.amk-lightbox-close').on('click', () => {
                this.closeLightbox();
            });

            // Navigation buttons
            this.$lightbox.find('.amk-lightbox-prev').on('click', () => {
                this.prevImage();
            });

            this.$lightbox.find('.amk-lightbox-next').on('click', () => {
                this.nextImage();
            });

            // Info button
            this.$lightbox.find('.amk-lightbox-info-btn').on('click', () => {
                this.toggleDescription();
            });

            // Description close
            this.$lightbox.find('.amk-desc-close').on('click', () => {
                this.toggleDescription();
            });

            // Thumbnail scroll buttons
            this.$lightbox.find('.amk-thumbs-scroll-left').on('click', () => {
                this.scrollThumbnails(-100);
            });

            this.$lightbox.find('.amk-thumbs-scroll-right').on('click', () => {
                this.scrollThumbnails(100);
            });

            // Keyboard navigation
            $(document).on('keydown', (e) => {
                if (!this.$lightbox.hasClass('active')) return;

                if (e.key === 'Escape') {
                    this.closeLightbox();
                } else if (e.key === 'ArrowRight') {
                    this.nextImage();
                } else if (e.key === 'ArrowLeft') {
                    this.prevImage();
                }
            });

            // Click outside to close (optional)
            this.$lightbox.on('click', (e) => {
                if ($(e.target).hasClass('amk-lightbox')) {
                    // Uncomment to enable click-outside-to-close
                    // this.closeLightbox();
                }
            });
        }

        openLightbox(index) {
            this.currentIndex = index;

            // Show lightbox
            this.$lightbox.addClass('active');

            // Update content without animation
            this.updateContent('none');

            // Initialize thumbnails
            this.initThumbnails();

            // Scroll to active thumbnail
            setTimeout(() => {
                this.scrollToActiveThumbnail();
            }, 100);
        }

        closeLightbox() {
            // Fade out
            this.$lightbox.removeClass('active');

            setTimeout(() => {
                // Stop video
                this.$video.attr('src', '');

                // Reset description state
                this.isDescVisible = false;
                this.updateDescriptionPanel();

                // Reset transforms
                this.$mediaContainer.css({
                    'opacity': '1',
                    'transform': 'translateX(0)'
                });
            }, 300);
        }

        updateContent(direction = 'none') {
            const $item = this.$galleryItems.eq(this.currentIndex);
            const type = $item.data('type');
            const src = $item.data('src');
            const title = $item.data('title');
            const desc = $item.data('desc');
            const credit = $item.data('credit');

            const updateDOM = () => {
                // Hide both media elements
                this.$img.hide();
                this.$video.hide();

                // Set content based on type
                if (type === 'video') {
                    this.$video.attr('src', src).show();
                } else {
                    this.$img.attr('src', src).show();
                }

                // Update text
                this.$title.text(title);
                this.$desc.text(desc);
                this.$credit.text(credit);

                // Show/hide copyright section based on credit text
                const $copyrightSection = this.$descPanel.find('.amk-copyright');
                if (credit && credit.trim() !== '') {
                    $copyrightSection.show();
                } else {
                    $copyrightSection.hide();
                }

                // Update description panel visibility
                this.updateDescriptionPanel();
            };

            if (direction === 'none') {
                // Fade transition
                this.$mediaContainer.css('opacity', '0');
                this.$video.attr('src', ''); // Stop video

                setTimeout(() => {
                    updateDOM();
                    this.$mediaContainer.css('opacity', '1');
                }, 100);

            } else {
                // Slide transition
                const slideOutClass = direction === 'next' ? '-100%' : '100%';
                const slideInStartClass = direction === 'next' ? '100%' : '-100%';

                // Animate out
                this.$mediaContainer.css({
                    'transition': 'all 0.3s ease',
                    'transform': `translateX(${slideOutClass})`,
                    'opacity': '0'
                });

                setTimeout(() => {
                    // Reset position
                    this.$mediaContainer.css({
                        'transition': 'none',
                        'transform': `translateX(${slideInStartClass})`
                    });

                    // Stop video
                    this.$video.attr('src', '');

                    // Update content
                    updateDOM();

                    // Force reflow
                    this.$mediaContainer[0].offsetWidth;

                    // Animate in
                    this.$mediaContainer.css({
                        'transition': 'all 0.3s ease',
                        'transform': 'translateX(0)',
                        'opacity': '1'
                    });
                }, 300);
            }
        }

        nextImage() {
            this.currentIndex = (this.currentIndex + 1) % this.$galleryItems.length;
            this.updateContent('next');
            this.updateThumbnails();
        }

        prevImage() {
            this.currentIndex = (this.currentIndex - 1 + this.$galleryItems.length) % this.$galleryItems.length;
            this.updateContent('prev');
            this.updateThumbnails();
        }

        toggleDescription() {
            this.isDescVisible = !this.isDescVisible;
            this.updateDescriptionPanel();
        }

        updateDescriptionPanel() {
            if (this.isDescVisible) {
                this.$descPanel.addClass('visible');
            } else {
                this.$descPanel.removeClass('visible');
            }
        }

        initThumbnails() {
            this.$thumbnailsContainer.empty();

            this.$galleryItems.each((index, item) => {
                const $item = $(item);
                const thumbSrc = $item.data('thumb');
                const isActive = index === this.currentIndex;

                const $thumb = $('<div>', {
                    class: 'amk-thumbnail' + (isActive ? ' active' : ''),
                    html: `<img src="${thumbSrc}" alt="Thumbnail ${index + 1}">`,
                    click: () => {
                        this.openLightbox(index);
                    }
                });

                this.$thumbnailsContainer.append($thumb);
            });
        }

        updateThumbnails() {
            this.$thumbnailsContainer.find('.amk-thumbnail').removeClass('active');
            this.$thumbnailsContainer.find('.amk-thumbnail').eq(this.currentIndex).addClass('active');
            this.scrollToActiveThumbnail();
        }

        scrollToActiveThumbnail() {
            const $activeThumb = this.$thumbnailsContainer.find('.amk-thumbnail').eq(this.currentIndex);
            if ($activeThumb.length) {
                $activeThumb[0].scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest',
                    inline: 'center'
                });
            }
        }

        scrollThumbnails(amount) {
            this.$thumbnailsContainer.animate({
                scrollLeft: this.$thumbnailsContainer.scrollLeft() + amount
            }, 300);
        }
    }

    // Initialize all galleries
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/amk_media_gallery.default', function ($scope) {
            new AMKGallery($scope);
        });
    });

    // Fallback for non-Elementor pages (if widget is used elsewhere)
    $(document).ready(function () {
        $('.amk-gallery-wrapper').each(function () {
            new AMKGallery($(this));
        });
    });

})(jQuery);
