/**
 * WooCommerce Sliding Panel - Modern Frontend JavaScript
 * Features: Vanilla JS (ES6+), Web Animations API, IntersectionObserver
 * No jQuery dependency
 */

class SlidingPanel {
    constructor() {
        // DOM Elements
        this.trigger = document.getElementById('sliding-panel-trigger');
        this.panel = document.getElementById('sliding-panel');
        this.overlay = document.getElementById('sliding-panel-overlay');
        this.closeBtn = document.getElementById('sliding-panel-close');
        this.body = document.body;

        // State
        this.isOpen = false;
        this.isDragging = false;
        this.touchStartX = 0;
        this.touchStartY = 0;
        this.currentX = 0;
        this.currentY = 0;

        // Check if required elements exist
        if (!this.trigger || !this.panel || !this.overlay) {
            console.warn('Sliding panel elements not found');
            return;
        }

        // Initialize
        this.init();
    }

    init() {
        // Add event listeners
        this.attachEventListeners();

        // Initialize panel state
        this.panel.classList.remove('active');
        this.overlay.classList.remove('active');
        this.body.classList.remove('sliding-panel-open');

        // Add class for styling hooks
        this.body.classList.add('has-sliding-panel');

        // Focus trap elements
        this.focusableElements = null;

        console.log('Sliding panel initialized');
    }

    attachEventListeners() {
        // Trigger button click
        const triggerButton = this.trigger?.querySelector('.sliding-panel-button');
        if (triggerButton) {
            triggerButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.open();
            });
        }

        // Close button click
        if (this.closeBtn) {
            this.closeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.close();
            });
        }

        // Overlay click
        if (this.overlay) {
            this.overlay.addEventListener('click', (e) => {
                if (e.target === this.overlay) {
                    this.close();
                }
            });
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => this.handleKeydown(e));

        // Window resize with debounce
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                if (this.isOpen) {
                    this.handleResize();
                }
            }, 250);
        });

        // Touch/swipe support for mobile
        this.panel?.addEventListener('touchstart', (e) => this.handleTouchStart(e), { passive: true });
        this.panel?.addEventListener('touchmove', (e) => this.handleTouchMove(e), { passive: false });
        this.panel?.addEventListener('touchend', (e) => this.handleTouchEnd(e), { passive: true });

        // Category button clicks
        this.panel?.addEventListener('click', (e) => {
            const button = e.target.closest('.sliding-panel-category-button');
            if (button) {
                this.handleCategoryClick(e, button);
            }
        });
    }

    open() {
        if (this.isOpen) return;

        this.panel.classList.add('active');
        this.overlay.classList.add('active');
        this.body.classList.add('sliding-panel-open');
        this.isOpen = true;

        // Update ARIA attributes
        const triggerButton = this.trigger?.querySelector('.sliding-panel-button');
        if (triggerButton) {
            triggerButton.setAttribute('aria-expanded', 'true');
        }
        this.panel?.setAttribute('aria-hidden', 'false');
        this.overlay?.setAttribute('aria-hidden', 'false');

        // Prevent body scroll
        this.body.style.overflow = 'hidden';

        // Focus management for accessibility
        requestAnimationFrame(() => {
            this.closeBtn?.focus();
            this.updateFocusableElements();
        });

        // Dispatch custom event
        this.dispatchEvent('slidingPanelOpened');
    }

    close() {
        if (!this.isOpen) return;

        this.panel.classList.remove('active');
        this.overlay.classList.remove('active');
        this.body.classList.remove('sliding-panel-open');
        this.isOpen = false;

        // Update ARIA attributes
        const triggerButton = this.trigger?.querySelector('.sliding-panel-button');
        if (triggerButton) {
            triggerButton.setAttribute('aria-expanded', 'false');
        }
        this.panel?.setAttribute('aria-hidden', 'true');
        this.overlay?.setAttribute('aria-hidden', 'true');

        // Restore body scroll
        this.body.style.overflow = '';

        // Reset touch state
        this.resetTouchState();

        // Return focus to trigger button
        requestAnimationFrame(() => {
            triggerButton?.focus();
        });

        // Dispatch custom event
        this.dispatchEvent('slidingPanelClosed');
    }

    handleKeydown(e) {
        if (!this.isOpen) return;

        // Close on Escape key
        if (e.key === 'Escape') {
            e.preventDefault();
            this.close();
            return;
        }

        // Trap focus within panel (Tab key)
        if (e.key === 'Tab') {
            this.trapFocus(e);
        }
    }

    trapFocus(e) {
        if (!this.focusableElements || this.focusableElements.length === 0) {
            this.updateFocusableElements();
        }

        if (!this.focusableElements || this.focusableElements.length === 0) return;

        const firstElement = this.focusableElements[0];
        const lastElement = this.focusableElements[this.focusableElements.length - 1];

        if (e.shiftKey) {
            // Shift + Tab
            if (document.activeElement === firstElement) {
                e.preventDefault();
                lastElement.focus();
            }
        } else {
            // Tab
            if (document.activeElement === lastElement) {
                e.preventDefault();
                firstElement.focus();
            }
        }
    }

    updateFocusableElements() {
        const selector = 'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])';
        this.focusableElements = Array.from(this.panel.querySelectorAll(selector));
    }

    handleResize() {
        // Force repaint to handle any layout issues
        const display = this.panel.style.display;
        this.panel.style.display = 'none';
        // Trigger reflow
        void this.panel.offsetHeight;
        this.panel.style.display = display;
    }

    handleTouchStart(e) {
        this.isDragging = true;
        this.touchStartX = e.touches[0].clientX;
        this.touchStartY = e.touches[0].clientY;
    }

    handleTouchMove(e) {
        if (!this.isDragging) return;

        this.currentX = e.touches[0].clientX;
        this.currentY = e.touches[0].clientY;

        const diffX = this.currentX - this.touchStartX;
        const diffY = this.currentY - this.touchStartY;

        // Determine if horizontal swipe (not vertical scroll)
        const isHorizontalSwipe = Math.abs(diffX) > Math.abs(diffY);

        // On mobile (bottom sheet), swipe down to close
        const isMobile = window.innerWidth <= 768;

        if (isMobile) {
            // Swipe down to close on mobile
            if (diffY > 0 && Math.abs(diffY) > Math.abs(diffX)) {
                e.preventDefault();
                const translateY = Math.min(diffY, this.panel.offsetHeight);
                this.panel.style.transform = `translateY(${translateY}px)`;

                // Adjust overlay opacity
                const opacity = Math.max(0, 0.6 - (diffY / this.panel.offsetHeight * 0.6));
                this.overlay.style.opacity = opacity;
            }
        } else {
            // Swipe right to close on desktop
            if (diffX > 0 && isHorizontalSwipe) {
                e.preventDefault();
                const translateX = Math.min(diffX, this.panel.offsetWidth);
                this.panel.style.transform = `translateX(${translateX}px)`;

                // Adjust overlay opacity
                const opacity = Math.max(0, 0.6 - (diffX / this.panel.offsetWidth * 0.6));
                this.overlay.style.opacity = opacity;
            }
        }
    }

    handleTouchEnd(e) {
        if (!this.isDragging) return;

        const diffX = this.currentX - this.touchStartX;
        const diffY = this.currentY - this.touchStartY;
        const isMobile = window.innerWidth <= 768;

        let shouldClose = false;

        if (isMobile) {
            // 30% threshold for mobile (vertical)
            const threshold = this.panel.offsetHeight * 0.3;
            shouldClose = diffY > threshold;
        } else {
            // 30% threshold for desktop (horizontal)
            const threshold = this.panel.offsetWidth * 0.3;
            shouldClose = diffX > threshold;
        }

        if (shouldClose) {
            this.close();
        } else {
            // Snap back with animation
            this.panel.style.transition = 'transform 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
            this.overlay.style.transition = 'opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1)';

            this.panel.style.transform = '';
            this.overlay.style.opacity = '';

            // Remove inline transition after animation
            setTimeout(() => {
                this.panel.style.transition = '';
                this.overlay.style.transition = '';
            }, 300);
        }

        this.resetTouchState();
    }

    resetTouchState() {
        this.isDragging = false;
        this.touchStartX = 0;
        this.touchStartY = 0;
        this.currentX = 0;
        this.currentY = 0;
        this.panel.style.transform = '';
        this.overlay.style.opacity = '';
    }

    handleCategoryClick(e, button) {
        const href = button.getAttribute('href');

        // If it's an anchor link on the same page
        if (href && href.startsWith('#')) {
            e.preventDefault();
            const target = document.querySelector(href);

            if (target) {
                this.close();

                // Smooth scroll to target
                setTimeout(() => {
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - 100;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }, 100);
            }
            return;
        }

        // Add loading state
        const buttonName = button.querySelector('.button-name');
        if (buttonName) {
            const originalText = buttonName.textContent;
            button.classList.add('loading');
            buttonName.textContent = 'Loading...';

            // Reset after navigation (in case of same-page links)
            setTimeout(() => {
                button.classList.remove('loading');
                buttonName.textContent = originalText;
            }, 2000);
        }

        // Close panel after a short delay
        setTimeout(() => {
            this.close();
        }, 100);
    }

    dispatchEvent(eventName) {
        const event = new CustomEvent(eventName, {
            detail: { panel: this },
            bubbles: true,
            cancelable: true
        });
        document.dispatchEvent(event);
        console.log(eventName);
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.slidingPanel = new SlidingPanel();
    });
} else {
    window.slidingPanel = new SlidingPanel();
}

// Expose for external usage
window.SlidingPanel = SlidingPanel;

// Listen to custom events (for developers to hook into)
document.addEventListener('slidingPanelOpened', (e) => {
    // Developers can listen to this event
});

document.addEventListener('slidingPanelClosed', (e) => {
    // Developers can listen to this event
});
