import { openDB } from 'idb';

const DB_NAME = 'sms_offline_db';
const DB_VERSION = 1;

// Initialize IndexedDB
async function initDB() {
    return openDB(DB_NAME, DB_VERSION, {
        upgrade(db) {
            // Timetable store
            if (!db.objectStoreNames.contains('timetables')) {
                const timetableStore = db.createObjectStore('timetables', { keyPath: 'id' });
                timetableStore.createIndex('user_id', 'user_id');
                timetableStore.createIndex('updated_at', 'updated_at');
            }

            // Grades store
            if (!db.objectStoreNames.contains('grades')) {
                const gradesStore = db.createObjectStore('grades', { keyPath: 'id' });
                gradesStore.createIndex('student_id', 'student_id');
                gradesStore.createIndex('updated_at', 'updated_at');
            }

            // Messages store
            if (!db.objectStoreNames.contains('messages')) {
                const messagesStore = db.createObjectStore('messages', { keyPath: 'id' });
                messagesStore.createIndex('conversation_id', 'conversation_id');
                messagesStore.createIndex('created_at', 'created_at');
            }

            // Sync queue store
            if (!db.objectStoreNames.contains('sync_queue')) {
                db.createObjectStore('sync_queue', { keyPath: 'id', autoIncrement: true });
            }
        }
    });
}

// Cache data for offline use
async function cacheData(storeName, data) {
    const db = await initDB();
    const tx = db.transaction(storeName, 'readwrite');
    const store = tx.objectStore(storeName);

    if (Array.isArray(data)) {
        for (const item of data) {
            await store.put(item);
        }
    } else {
        await store.put(data);
    }

    await tx.done;
}

// Get cached data
async function getCachedData(storeName, query = null) {
    const db = await initDB();
    const tx = db.transaction(storeName, 'readonly');
    const store = tx.objectStore(storeName);

    if (query) {
        const index = store.index(query.index);
        return await index.getAll(query.value);
    }

    return await store.getAll();
}

// Add item to sync queue
async function addToSyncQueue(action) {
    const db = await initDB();
    await db.add('sync_queue', {
        ...action,
        timestamp: new Date().toISOString(),
        status: 'pending'
    });
}

// Process sync queue
async function processSyncQueue() {
    const db = await initDB();
    const tx = db.transaction('sync_queue', 'readwrite');
    const store = tx.objectStore('sync_queue');
    const items = await store.getAll();

    for (const item of items) {
        try {
            const response = await fetch(item.url, {
                method: item.method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(item.data)
            });

            if (response.ok) {
                await store.delete(item.id);
            } else {
                await store.put({
                    ...item,
                    status: 'failed',
                    error: await response.text()
                });
            }
        } catch (error) {
            console.error('Sync failed:', error);
        }
    }

    await tx.done;
}

// Listen for online/offline events
window.addEventListener('online', async () => {
    console.log('Back online, processing sync queue...');
    await processSyncQueue();
});

// Export functions
export const offlineSync = {
    initDB,
    cacheData,
    getCachedData,
    addToSyncQueue,
    processSyncQueue
}; 