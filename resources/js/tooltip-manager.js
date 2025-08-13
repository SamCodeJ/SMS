class TooltipManager {
    constructor() {
        this.tooltips = new Map();
        this.activeTooltip = null;
        this.defaultConfig = {
            placement: 'top',
            offset: 8,
            delay: 200,
            hideDelay: 100,
            animation: true,
            arrow: true,
            interactive: false,
            maxWidth: 300,
            theme: 'default'
        };
    }

    init() {
        this.createStyles();
        this.bindEvents();
        this.scanForTooltips();
    }

    createStyles() {
        if (document.getElementById('tooltip-styles')) return;

        const styles = document.createElement('style');
        styles.id = 'tooltip-styles';
        styles.textContent = `
            .tooltip {
                position: absolute;
                z-index: 9999;
                pointer-events: none;
                opacity: 0;
                transform: scale(0.8);
                transition: opacity 0.2s ease, transform 0.2s ease;
                font-size: 0.875rem;
                line-height: 1.25rem;
            }

            .tooltip.show {
                opacity: 1;
                transform: scale(1);
                pointer-events: auto;
            }

            .tooltip-content {
                background: #1f2937;
                color: #f9fafb;
                padding: 0.5rem 0.75rem;
                border-radius: 0.375rem;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                max-width: 300px;
                word-wrap: break-word;
                font-weight: 500;
            }

            .tooltip-arrow {
                position: absolute;
                width: 0;
                height: 0;
                border: 5px solid transparent;
            }

            .tooltip[data-placement^="top"] .tooltip-arrow {
                bottom: -5px;
                left: 50%;
                margin-left: -5px;
                border-top-color: #1f2937;
            }

            .tooltip[data-placement^="bottom"] .tooltip-arrow {
                top: -5px;
                left: 50%;
                margin-left: -5px;
                border-bottom-color: #1f2937;
            }

            .tooltip[data-placement^="left"] .tooltip-arrow {
                right: -5px;
                top: 50%;
                margin-top: -5px;
                border-left-color: #1f2937;
            }

            .tooltip[data-placement^="right"] .tooltip-arrow {
                left: -5px;
                top: 50%;
                margin-top: -5px;
                border-right-color: #1f2937;
            }

            /* Theme variations */
            .tooltip-light .tooltip-content {
                background: #ffffff;
                color: #374151;
                border: 1px solid #e5e7eb;
            }

            .tooltip-light .tooltip-arrow {
                border-top-color: #ffffff;
                border-bottom-color: #ffffff;
                border-left-color: #ffffff;
                border-right-color: #ffffff;
            }

            .tooltip-error .tooltip-content {
                background: #dc2626;
                color: #ffffff;
            }

            .tooltip-success .tooltip-content {
                background: #16a34a;
                color: #ffffff;
            }

            .tooltip-warning .tooltip-content {
                background: #d97706;
                color: #ffffff;
            }

            .tooltip-info .tooltip-content {
                background: #2563eb;
                color: #ffffff;
            }

            /* Mobile responsive */
            @media (max-width: 768px) {
                .tooltip-content {
                    font-size: 0.8rem;
                    padding: 0.4rem 0.6rem;
                    max-width: 250px;
                }
            }
        `;
        document.head.appendChild(styles);
    }

    bindEvents() {
        document.addEventListener('mouseenter', this.handleMouseEnter.bind(this), true);
        document.addEventListener('mouseleave', this.handleMouseLeave.bind(this), true);
        document.addEventListener('focus', this.handleFocus.bind(this), true);
        document.addEventListener('blur', this.handleBlur.bind(this), true);
        
        // Handle window resize and scroll
        window.addEventListener('resize', this.handleResize.bind(this));
        window.addEventListener('scroll', this.handleScroll.bind(this), true);
        
        // Touch events for mobile
        document.addEventListener('touchstart', this.handleTouchStart.bind(this), true);
        document.addEventListener('touchend', this.handleTouchEnd.bind(this), true);
    }

    scanForTooltips() {
        // Scan for elements with data-tooltip attribute
        const elements = document.querySelectorAll('[data-tooltip]');
        elements.forEach(element => {
            this.addTooltip(element);
        });

        // Convert existing title attributes to tooltips
        const titleElements = document.querySelectorAll('[title]');
        titleElements.forEach(element => {
            if (!element.hasAttribute('data-tooltip')) {
                const title = element.getAttribute('title');
                element.setAttribute('data-tooltip', title);
                element.removeAttribute('title');
                this.addTooltip(element);
            }
        });
    }

    addTooltip(element, options = {}) {
        const config = { ...this.defaultConfig, ...options };
        const tooltipText = element.getAttribute('data-tooltip') || element.getAttribute('title');
        
        if (!tooltipText) return;

        const tooltipData = {
            element,
            text: tooltipText,
            config,
            tooltip: null,
            showTimeout: null,
            hideTimeout: null
        };

        this.tooltips.set(element, tooltipData);
    }

    handleMouseEnter(event) {
        const element = event.target.closest('[data-tooltip]');
        if (element && this.tooltips.has(element)) {
            this.showTooltip(element);
        }
    }

    handleMouseLeave(event) {
        const element = event.target.closest('[data-tooltip]');
        if (element && this.tooltips.has(element)) {
            this.hideTooltip(element);
        }
    }

    handleFocus(event) {
        const element = event.target.closest('[data-tooltip]');
        if (element && this.tooltips.has(element)) {
            this.showTooltip(element);
        }
    }

    handleBlur(event) {
        const element = event.target.closest('[data-tooltip]');
        if (element && this.tooltips.has(element)) {
            this.hideTooltip(element);
        }
    }

    handleTouchStart(event) {
        const element = event.target.closest('[data-tooltip]');
        if (element && this.tooltips.has(element)) {
            this.showTooltip(element);
            // Auto-hide after 3 seconds on mobile
            setTimeout(() => this.hideTooltip(element), 3000);
        }
    }

    handleTouchEnd(event) {
        // Prevent hiding immediately on touch end
        event.preventDefault();
    }

    handleResize() {
        if (this.activeTooltip) {
            this.positionTooltip(this.activeTooltip.element, this.activeTooltip.tooltip);
        }
    }

    handleScroll() {
        if (this.activeTooltip) {
            this.positionTooltip(this.activeTooltip.element, this.activeTooltip.tooltip);
        }
    }

    showTooltip(element) {
        const tooltipData = this.tooltips.get(element);
        if (!tooltipData) return;

        // Clear any existing timeouts
        if (tooltipData.hideTimeout) {
            clearTimeout(tooltipData.hideTimeout);
            tooltipData.hideTimeout = null;
        }

        // Don't show if already visible
        if (tooltipData.tooltip && tooltipData.tooltip.classList.contains('show')) {
            return;
        }

        tooltipData.showTimeout = setTimeout(() => {
            this.createTooltip(element, tooltipData);
        }, tooltipData.config.delay);
    }

    hideTooltip(element) {
        const tooltipData = this.tooltips.get(element);
        if (!tooltipData) return;

        // Clear show timeout
        if (tooltipData.showTimeout) {
            clearTimeout(tooltipData.showTimeout);
            tooltipData.showTimeout = null;
        }

        if (tooltipData.tooltip) {
            tooltipData.hideTimeout = setTimeout(() => {
                this.removeTooltip(tooltipData);
            }, tooltipData.config.hideDelay);
        }
    }

    createTooltip(element, tooltipData) {
        // Hide any existing tooltip
        if (this.activeTooltip && this.activeTooltip !== tooltipData) {
            this.removeTooltip(this.activeTooltip);
        }

        const tooltip = document.createElement('div');
        tooltip.className = `tooltip tooltip-${tooltipData.config.theme}`;
        tooltip.setAttribute('role', 'tooltip');
        tooltip.setAttribute('data-placement', tooltipData.config.placement);

        const content = document.createElement('div');
        content.className = 'tooltip-content';
        content.textContent = tooltipData.text;

        if (tooltipData.config.arrow) {
            const arrow = document.createElement('div');
            arrow.className = 'tooltip-arrow';
            tooltip.appendChild(arrow);
        }

        tooltip.appendChild(content);
        document.body.appendChild(tooltip);

        tooltipData.tooltip = tooltip;
        this.activeTooltip = tooltipData;

        // Position and show
        this.positionTooltip(element, tooltip);
        
        // Trigger animation
        requestAnimationFrame(() => {
            tooltip.classList.add('show');
        });
    }

    positionTooltip(element, tooltip) {
        const elementRect = element.getBoundingClientRect();
        const tooltipRect = tooltip.getBoundingClientRect();
        const placement = tooltip.getAttribute('data-placement');
        const offset = 8;

        let top, left;

        switch (placement) {
            case 'top':
                top = elementRect.top - tooltipRect.height - offset;
                left = elementRect.left + (elementRect.width - tooltipRect.width) / 2;
                break;
            case 'bottom':
                top = elementRect.bottom + offset;
                left = elementRect.left + (elementRect.width - tooltipRect.width) / 2;
                break;
            case 'left':
                top = elementRect.top + (elementRect.height - tooltipRect.height) / 2;
                left = elementRect.left - tooltipRect.width - offset;
                break;
            case 'right':
                top = elementRect.top + (elementRect.height - tooltipRect.height) / 2;
                left = elementRect.right + offset;
                break;
            default:
                top = elementRect.top - tooltipRect.height - offset;
                left = elementRect.left + (elementRect.width - tooltipRect.width) / 2;
        }

        // Viewport boundary checking
        const viewportWidth = window.innerWidth;
        const viewportHeight = window.innerHeight;

        // Horizontal boundary
        if (left < 5) {
            left = 5;
        } else if (left + tooltipRect.width > viewportWidth - 5) {
            left = viewportWidth - tooltipRect.width - 5;
        }

        // Vertical boundary
        if (top < 5) {
            top = elementRect.bottom + offset;
            tooltip.setAttribute('data-placement', 'bottom');
        } else if (top + tooltipRect.height > viewportHeight - 5) {
            top = elementRect.top - tooltipRect.height - offset;
            tooltip.setAttribute('data-placement', 'top');
        }

        tooltip.style.top = `${top + window.scrollY}px`;
        tooltip.style.left = `${left + window.scrollX}px`;
    }

    removeTooltip(tooltipData) {
        if (tooltipData.tooltip) {
            tooltipData.tooltip.classList.remove('show');
            setTimeout(() => {
                if (tooltipData.tooltip && tooltipData.tooltip.parentNode) {
                    tooltipData.tooltip.parentNode.removeChild(tooltipData.tooltip);
                }
                tooltipData.tooltip = null;
                if (this.activeTooltip === tooltipData) {
                    this.activeTooltip = null;
                }
            }, 200);
        }
    }

    // Public API methods
    addTooltipToElement(element, text, options = {}) {
        element.setAttribute('data-tooltip', text);
        this.addTooltip(element, options);
    }

    removeTooltipFromElement(element) {
        if (this.tooltips.has(element)) {
            const tooltipData = this.tooltips.get(element);
            if (tooltipData.tooltip) {
                this.removeTooltip(tooltipData);
            }
            this.tooltips.delete(element);
            element.removeAttribute('data-tooltip');
        }
    }

    updateTooltipText(element, newText) {
        if (this.tooltips.has(element)) {
            element.setAttribute('data-tooltip', newText);
            const tooltipData = this.tooltips.get(element);
            tooltipData.text = newText;
            
            if (tooltipData.tooltip) {
                const content = tooltipData.tooltip.querySelector('.tooltip-content');
                if (content) {
                    content.textContent = newText;
                }
            }
        }
    }

    refresh() {
        this.scanForTooltips();
    }
}

// Initialize tooltip manager
const tooltipManager = new TooltipManager();

// Auto-initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => tooltipManager.init());
} else {
    tooltipManager.init();
}

// Export for use in other modules
window.tooltipManager = tooltipManager;
export { tooltipManager }; 