class TouchManager {
    constructor() {
        this.touchStartX = 0;
        this.touchStartY = 0;
        this.touchEndX = 0;
        this.touchEndY = 0;
        this.minSwipeDistance = 50;
        this.maxSwipeTime = 300;
        this.touchStartTime = 0;
        this.initialized = false;
    }

    init() {
        if (this.initialized) return;

        // Initialize pull-to-refresh
        this.initPullToRefresh();

        // Initialize swipe actions
        this.initSwipeActions();

        this.initialized = true;
    }

    initPullToRefresh() {
        const pullToRefreshElements = document.querySelectorAll('[data-pull-to-refresh]');
        
        pullToRefreshElements.forEach(element => {
            let touchStartY = 0;
            let pullDistance = 0;
            const maxPullDistance = 150;
            
            // Create pull indicator
            const indicator = document.createElement('div');
            indicator.className = 'pull-to-refresh hidden';
            indicator.innerHTML = `
                <div class="flex items-center justify-center">
                    <i class="fas fa-sync-alt pull-to-refresh-icon"></i>
                    <span>Pull to refresh</span>
                </div>
            `;
            element.insertBefore(indicator, element.firstChild);

            element.addEventListener('touchstart', (e) => {
                if (element.scrollTop === 0) {
                    touchStartY = e.touches[0].clientY;
                    indicator.classList.remove('hidden');
                }
            }, { passive: true });

            element.addEventListener('touchmove', (e) => {
                if (touchStartY > 0) {
                    pullDistance = e.touches[0].clientY - touchStartY;
                    if (pullDistance > 0 && pullDistance <= maxPullDistance) {
                        indicator.style.transform = `translateY(${pullDistance}px)`;
                        if (pullDistance > maxPullDistance * 0.6) {
                            indicator.querySelector('span').textContent = 'Release to refresh';
                        }
                    }
                }
            }, { passive: true });

            element.addEventListener('touchend', async () => {
                if (pullDistance > maxPullDistance * 0.6) {
                    indicator.querySelector('span').textContent = 'Refreshing...';
                    indicator.querySelector('i').classList.add('animate-spin');
                    
                    try {
                        const refreshFunction = element.getAttribute('data-pull-to-refresh');
                        if (window[refreshFunction]) {
                            await window[refreshFunction]();
                        }
                    } catch (error) {
                        console.error('Pull to refresh error:', error);
                    }
                }

                // Reset
                touchStartY = 0;
                pullDistance = 0;
                indicator.classList.add('hidden');
                indicator.style.transform = '';
                indicator.querySelector('span').textContent = 'Pull to refresh';
                indicator.querySelector('i').classList.remove('animate-spin');
            });
        });
    }

    initSwipeActions() {
        const swipeElements = document.querySelectorAll('[data-swipe-actions]');
        
        swipeElements.forEach(element => {
            let touchStartX = 0;
            let touchStartTime = 0;
            let currentOffset = 0;
            const actions = JSON.parse(element.getAttribute('data-swipe-actions'));

            // Create action buttons
            const actionsContainer = document.createElement('div');
            actionsContainer.className = 'absolute inset-y-0 right-0 flex items-center transform translate-x-full';
            
            actions.forEach(action => {
                const button = document.createElement('button');
                button.className = `h-full px-4 text-white ${action.class || 'bg-gray-600'}`;
                button.innerHTML = `<i class="fas fa-${action.icon}"></i>`;
                button.addEventListener('click', () => {
                    if (window[action.handler]) {
                        window[action.handler](element);
                    }
                });
                actionsContainer.appendChild(button);
            });

            element.style.position = 'relative';
            element.style.overflow = 'hidden';
            element.appendChild(actionsContainer);

            element.addEventListener('touchstart', (e) => {
                touchStartX = e.touches[0].clientX;
                touchStartTime = Date.now();
                element.style.transition = 'none';
            }, { passive: true });

            element.addEventListener('touchmove', (e) => {
                const diff = e.touches[0].clientX - touchStartX;
                currentOffset = Math.min(0, Math.max(-actionsContainer.offsetWidth, diff));
                element.style.transform = `translateX(${currentOffset}px)`;
            }, { passive: true });

            element.addEventListener('touchend', (e) => {
                const touchEndX = e.changedTouches[0].clientX;
                const touchEndTime = Date.now();
                const timeDiff = touchEndTime - touchStartTime;
                const distanceDiff = touchEndX - touchStartX;

                element.style.transition = 'transform 0.2s ease-out';

                if (timeDiff < this.maxSwipeTime && Math.abs(distanceDiff) > this.minSwipeDistance) {
                    // Fast swipe
                    if (distanceDiff < 0) {
                        // Swipe left - open actions
                        currentOffset = -actionsContainer.offsetWidth;
                    } else {
                        // Swipe right - close actions
                        currentOffset = 0;
                    }
                } else {
                    // Slow swipe - snap to closest position
                    if (Math.abs(currentOffset) > actionsContainer.offsetWidth / 2) {
                        currentOffset = -actionsContainer.offsetWidth;
                    } else {
                        currentOffset = 0;
                    }
                }

                element.style.transform = `translateX(${currentOffset}px)`;
            });
        });
    }

    // Add touch feedback to buttons and links
    addTouchFeedback() {
        const elements = document.querySelectorAll('button, a, [role="button"]');
        
        elements.forEach(element => {
            element.addEventListener('touchstart', () => {
                element.classList.add('active');
            }, { passive: true });

            element.addEventListener('touchend', () => {
                element.classList.remove('active');
            });

            element.addEventListener('touchcancel', () => {
                element.classList.remove('active');
            });
        });
    }
}

export const touchManager = new TouchManager(); 