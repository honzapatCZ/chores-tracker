// SSE Client for real-time notifications

class SSEClient {
    constructor() {
        this.eventSource = null;
        this.reconnectAttempts = 0;
        this.maxReconnectAttempts = 5;
        this.reconnectDelay = 3000;
        this.connected = false;
        
        this.init();
    }

    init() {
        if (!this.supportsSSE()) {
            console.warn('SSE not supported by browser');
            return;
        }

        this.connect();
        this.setupEventListeners();
    }

    supportsSSE() {
        return typeof EventSource !== 'undefined';
    }

    connect() {
        try {
            this.eventSource = new EventSource('/sse');
            this.setupEventHandlers();
            this.connected = true;
            this.reconnectAttempts = 0;
            
            console.log('SSE connected');
        } catch (error) {
            console.error('SSE connection failed:', error);
            this.reconnect();
        }
    }

    setupEventHandlers() {
        if (!this.eventSource) return;

        // Handle messages
        this.eventSource.onmessage = (event) => {
            try {
                const data = JSON.parse(event.data);
                this.handleEvent('message', data);
            } catch (error) {
                console.error('Error parsing SSE data:', error);
            }
        };

        // Handle custom events
        this.eventSource.addEventListener('notification', (event) => {
            try {
                const data = JSON.parse(event.data);
                this.handleNotification(data);
            } catch (error) {
                console.error('Error parsing notification:', error);
            }
        });

        // Handle errors
        this.eventSource.onerror = (error) => {
            console.error('SSE error:', error);
            this.connected = false;
            
            if (this.eventSource) {
                this.eventSource.close();
            }
            
            this.reconnect();
        };

        // Handle open
        this.eventSource.onopen = () => {
            console.log('SSE connection opened');
            this.connected = true;
            this.reconnectAttempts = 0;
        };
    }

    handleEvent(type, data) {
        switch (type) {
            case 'message':
                console.log('SSE message:', data);
                break;
            default:
                console.log('Unknown SSE event type:', type, data);
        }
    }

    handleNotification(notification) {
        console.log('New notification:', notification);
        
        // Update notification count
        this.updateNotificationCount();
        
        // Show notification toast
        this.showNotificationToast(notification);
        
        // Play notification sound
        this.playNotificationSound();
        
        // Update notification list if open
        this.updateNotificationList();
    }

    updateNotificationCount() {
        const countElement = document.getElementById('notificationCount');
        if (countElement) {
            let currentCount = parseInt(countElement.textContent) || 0;
            countElement.textContent = currentCount + 1;
            countElement.classList.remove('d-none');
        }
    }

    showNotificationToast(notification) {
        // Create toast container if it doesn't exist
        let toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toastContainer';
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '1060';
            document.body.appendChild(toastContainer);
        }

        // Create toast
        const toastId = 'toast-' + Date.now();
        const toast = document.createElement('div');
        toast.id = toastId;
        toast.className = 'toast';
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');

        // Toast content
        const icon = this.getNotificationIcon(notification.type);
        const time = new Date().toLocaleTimeString('cs-CZ', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });

        toast.innerHTML = `
            <div class="toast-header bg-${this.getNotificationColor(notification.type)} text-white">
                <i class="bi ${icon} me-2"></i>
                <strong class="me-auto">${notification.data.title}</strong>
                <small>${time}</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${notification.data.message}
            </div>
        `;

        toastContainer.appendChild(toast);

        // Initialize and show toast
        const bsToast = new bootstrap.Toast(toast, {
            autohide: true,
            delay: 5000
        });
        
        bsToast.show();

        // Remove toast after it's hidden
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    }

    getNotificationIcon(type) {
        const icons = {
            'assigned': 'bi-plus-circle',
            'completed': 'bi-check-circle',
            'verified': 'bi-shield-check',
            'rejected': 'bi-x-circle',
            'system': 'bi-info-circle',
            'message': 'bi-chat'
        };
        
        return icons[type] || 'bi-bell';
    }

    getNotificationColor(type) {
        const colors = {
            'assigned': 'info',
            'completed': 'success',
            'verified': 'primary',
            'rejected': 'danger',
            'system': 'warning',
            'message': 'secondary'
        };
        
        return colors[type] || 'secondary';
    }

    playNotificationSound() {
        // Create audio context if supported
        if (typeof AudioContext !== 'undefined' || typeof webkitAudioContext !== 'undefined') {
            try {
                const audioContext = new (AudioContext || webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.frequency.value = 800;
                oscillator.type = 'sine';
                
                gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
                
                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.2);
            } catch (error) {
                console.error('Error playing notification sound:', error);
            }
        }
    }

    updateNotificationList() {
        // If notification list is open, refresh it
        const notificationList = document.getElementById('notificationList');
        if (notificationList) {
            this.fetchNotifications();
        }
    }

    async fetchNotifications() {
        try {
            const response = await fetch('/api/notifications?limit=10');
            const data = await response.json();
            
            if (data.success) {
                this.renderNotificationList(data.data);
            }
        } catch (error) {
            console.error('Error fetching notifications:', error);
        }
    }

    renderNotificationList(notifications) {
        const listElement = document.getElementById('notificationList');
        if (!listElement) return;

        if (notifications.length === 0) {
            listElement.innerHTML = '<div class="text-center p-3 text-muted">Žádné notifikace</div>';
            return;
        }

        let html = '';
        notifications.forEach(notification => {
            const icon = this.getNotificationIcon(notification.type);
            const time = new Date(notification.created_at).toLocaleTimeString('cs-CZ', {
                hour: '2-digit',
                minute: '2-digit'
            });
            
            html += `
                <div class="list-group-item list-group-item-action ${notification.is_read ? '' : 'list-group-item-primary'}">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">
                            <i class="bi ${icon} me-2"></i>
                            ${notification.title}
                        </h6>
                        <small>${time}</small>
                    </div>
                    <p class="mb-1">${notification.message}</p>
                    <small class="text-muted">${new Date(notification.created_at).toLocaleDateString('cs-CZ')}</small>
                </div>
            `;
        });

        listElement.innerHTML = html;
    }

    reconnect() {
        if (this.reconnectAttempts >= this.maxReconnectAttempts) {
            console.warn('Max reconnection attempts reached');
            return;
        }

        this.reconnectAttempts++;
        
        console.log(`Reconnecting in ${this.reconnectDelay}ms... (Attempt ${this.reconnectAttempts}/${this.maxReconnectAttempts})`);
        
        setTimeout(() => {
            this.connect();
        }, this.reconnectDelay);
    }

    disconnect() {
        if (this.eventSource) {
            this.eventSource.close();
            this.eventSource = null;
            this.connected = false;
            console.log('SSE disconnected');
        }
    }

    setupEventListeners() {
        // Reconnect when page becomes visible
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible' && !this.connected) {
                this.connect();
            }
        });

        // Disconnect before page unload
        window.addEventListener('beforeunload', () => {
            this.disconnect();
        });
    }

    // Public API
    isConnected() {
        return this.connected;
    }

    getReconnectAttempts() {
        return this.reconnectAttempts;
    }
}

// Initialize SSE client when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Only initialize if user is logged in
    if (document.body.classList.contains('logged-in')) {
        window.sseClient = new SSEClient();
    }
});

// Export for testing
if (typeof module !== 'undefined' && module.exports) {
    module.exports = SSEClient;
}