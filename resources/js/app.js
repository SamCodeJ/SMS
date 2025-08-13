import './bootstrap';
import { offlineSync } from './offline-sync';
import { notificationManager } from './notification-manager';
import { touchManager } from './touch-manager';
import { tooltipManager } from './tooltip-manager';

// Initialize offline functionality, notifications, and touch interactions
document.addEventListener('DOMContentLoaded', async () => {
    // Initialize IndexedDB
    await offlineSync.initDB();

    // Initialize notifications
    await notificationManager.init();

    // Initialize touch interactions
    touchManager.init();
    touchManager.addTouchFeedback();

    // Initialize tooltip system
    tooltipManager.init();

    // Handle offline/online status
    const updateOnlineStatus = () => {
        const status = navigator.onLine;
        document.body.classList.toggle('offline', !status);
        
        // Show offline indicator
        const offlineIndicator = document.getElementById('offlineIndicator');
        if (offlineIndicator) {
            offlineIndicator.classList.toggle('hidden', status);
        }
    };

    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    updateOnlineStatus();

    // Handle notification permission requests
    const notificationButtons = document.querySelectorAll('[data-notification-request]');
    notificationButtons.forEach(button => {
        button.addEventListener('click', async () => {
            const granted = await notificationManager.requestPermission();
            if (granted) {
                button.textContent = 'Notifications Enabled';
                button.disabled = true;
            }
        });
    });

    // Intercept form submissions for offline support
    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!form.hasAttribute('data-offline-submit')) return;

        e.preventDefault();

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            if (navigator.onLine) {
                const response = await fetch(form.action, {
                    method: form.method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });

                if (response.ok) {
                    const result = await response.json();
                    // Cache the response data if needed
                    if (form.hasAttribute('data-cache-response')) {
                        await offlineSync.cacheData(form.getAttribute('data-store-name'), result);
                    }
                    window.location.href = form.getAttribute('data-success-url') || response.headers.get('Location') || window.location.href;
                }
            } else {
                // Add to sync queue for later processing
                await offlineSync.addToSyncQueue({
                    url: form.action,
                    method: form.method,
                    data: data
                });

                // Show offline success message
                const offlineMessage = document.createElement('div');
                offlineMessage.className = 'fixed bottom-4 right-4 bg-blue-600 text-white px-6 py-3 rounded-lg shadow-lg';
                offlineMessage.textContent = 'Changes saved offline. Will sync when back online.';
                document.body.appendChild(offlineMessage);
                setTimeout(() => offlineMessage.remove(), 3000);
            }
        } catch (error) {
            console.error('Form submission error:', error);
        }
    });

    // Load cached data for offline access
    const loadCachedData = async () => {
        const dataElements = document.querySelectorAll('[data-offline-store]');
        for (const element of dataElements) {
            const storeName = element.getAttribute('data-offline-store');
            const data = await offlineSync.getCachedData(storeName);
            
            // Update UI with cached data
            if (element.hasAttribute('data-template')) {
                const template = document.getElementById(element.getAttribute('data-template'));
                if (template) {
                    element.innerHTML = data.map(item => {
                        let html = template.innerHTML;
                        Object.entries(item).forEach(([key, value]) => {
                            html = html.replace(new RegExp(`{{${key}}}`, 'g'), value);
                        });
                        return html;
                    }).join('');
                }
            }
        }
    };

    // Load cached data on page load
    await loadCachedData();

    // Process sync queue when coming back online
    window.addEventListener('online', async () => {
        await offlineSync.processSyncQueue();
        await loadCachedData(); // Refresh data after sync
    });
});
