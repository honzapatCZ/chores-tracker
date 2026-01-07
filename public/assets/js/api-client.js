// API Client for Chores Tracker

class ApiClient {
    constructor(baseUrl = '') {
        this.baseUrl = baseUrl;
        this.defaultHeaders = {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        };
    }

    async request(endpoint, options = {}) {
        const url = this.baseUrl + endpoint;
        const headers = { ...this.defaultHeaders, ...options.headers };

        const config = {
            method: options.method || 'GET',
            headers,
            credentials: 'same-origin'
        };

        if (options.body) {
            config.body = JSON.stringify(options.body);
        }

        try {
            const response = await fetch(url, config);

            // Handle HTTP errors
            if (!response.ok) {
                const error = await response.text();
                throw new Error(`HTTP ${response.status}: ${error}`);
            }

            // Parse JSON response
            const data = await response.json();
            return data;

        } catch (error) {
            console.error('API request failed:', error);
            throw error;
        }
    }

    // Chores endpoints
    async getChores(params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const endpoint = `/api/chores${queryString ? '?' + queryString : ''}`;
        return this.request(endpoint);
    }

    async getChore(id) {
        return this.request(`/api/chores/${id}`);
    }

    async createChore(data) {
        return this.request('/api/chores', {
            method: 'POST',
            body: data
        });
    }

    async updateChore(id, data) {
        return this.request(`/api/chores/${id}`, {
            method: 'PUT',
            body: data
        });
    }

    async deleteChore(id) {
        return this.request(`/api/chores/${id}`, {
            method: 'DELETE'
        });
    }

    // User endpoints
    async getUserStats(userId) {
        return this.request(`/api/users/${userId}/stats`);
    }

    async getCurrentUserStats() {
        return this.request('/api/users/me/stats');
    }

    async updateProfile(data) {
        return this.request('/api/users/profile', {
            method: 'PUT',
            body: data
        });
    }

    // Assignment endpoints
    async assignChore(choreId, userId, dueDate = null) {
        return this.request('/api/assignments', {
            method: 'POST',
            body: { chore_id: choreId, user_id: userId, due_date: dueDate }
        });
    }

    async completeChore(assignmentId, proofImage = null, notes = null) {
        return this.request(`/api/assignments/${assignmentId}/complete`, {
            method: 'POST',
            body: { proof_image: proofImage, notes }
        });
    }

    async verifyChore(assignmentId, rating = null, feedback = null) {
        return this.request(`/api/assignments/${assignmentId}/verify`, {
            method: 'POST',
            body: { rating, feedback }
        });
    }

    // Notification endpoints


    // Stats endpoints
    async getSystemStats() {
        return this.request('/api/stats/system');
    }

    async getUserLeaderboard(limit = 10) {
        return this.request(`/api/stats/leaderboard?limit=${limit}`);
    }

    async getChoreStats(choreId) {
        return this.request(`/api/stats/chores/${choreId}`);
    }

    // Utility methods
    async uploadFile(file, endpoint = '/api/upload') {
        const formData = new FormData();
        formData.append('file', file);

        return this.request(endpoint, {
            method: 'POST',
            headers: {}, // Let browser set Content-Type for FormData
            body: formData
        });
    }

    async search(query, type = 'all') {
        return this.request(`/api/search?q=${encodeURIComponent(query)}&type=${type}`);
    }

    // Real-time updates
    subscribeToChores(callback) {
        // This could be implemented with WebSockets or Server-Sent Events
        // For now, we'll use polling as a fallback
        const pollInterval = setInterval(async () => {
            try {
                const data = await this.getChores();
                callback(data);
            } catch (error) {
                console.error('Polling failed:', error);
            }
        }, 30000); // Poll every 30 seconds

        return () => clearInterval(pollInterval);
    }

    // Batch operations
    async batchAssignChores(choreIds, userIds, dueDate = null) {
        return this.request('/api/assignments/batch', {
            method: 'POST',
            body: { chore_ids: choreIds, user_ids: userIds, due_date: dueDate }
        });
    }

    async batchUpdateChoresStatus(assignmentIds, status) {
        return this.request('/api/assignments/batch/status', {
            method: 'PUT',
            body: { assignment_ids: assignmentIds, status }
        });
    }

    // Export data
    async exportUserData(userId, format = 'json') {
        return this.request(`/api/export/users/${userId}?format=${format}`);
    }

    async exportChoresData(format = 'json') {
        return this.request(`/api/export/chores?format=${format}`);
    }
}

// UI integration helper
class ApiUI {
    constructor(apiClient) {
        this.api = apiClient || new ApiClient();
        this.cache = new Map();
        this.cacheDuration = 5 * 60 * 1000; // 5 minutes
    }

    async withLoading(operation, buttonElement = null) {
        let originalContent = null;

        if (buttonElement) {
            originalContent = buttonElement.innerHTML;
            buttonElement.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Načítání...';
            buttonElement.disabled = true;
        }

        try {
            const result = await operation();
            return result;
        } finally {
            if (buttonElement && originalContent) {
                buttonElement.innerHTML = originalContent;
                buttonElement.disabled = false;
            }
        }
    }

    async loadChoresList(containerId, filters = {}) {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = '<div class="text-center p-4"><div class="spinner-border" role="status"></div></div>';

        try {
            const cacheKey = `chores-${JSON.stringify(filters)}`;
            const cached = this.getFromCache(cacheKey);

            let data;
            if (cached) {
                data = cached;
            } else {
                data = await this.api.getChores(filters);
                this.setCache(cacheKey, data);
            }

            this.renderChoresList(container, data.data);
        } catch (error) {
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                    Chyba při načítání úkolů: ${error.message}
                </div>
            `;
        }
    }

    renderChoresList(container, chores) {
        if (!chores || chores.length === 0) {
            container.innerHTML = '<div class="alert alert-info">Žádné úkoly k zobrazení.</div>';
            return;
        }

        let html = '<div class="row">';

        chores.forEach(chore => {
            html += `
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">${chore.title}</h5>
                            <p class="card-text text-muted">${chore.description ? this.truncate(chore.description, 100) : 'Bez popisu'}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-primary">${chore.points} bodů</span>
                                <span class="badge bg-secondary">${chore.category}</span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="/chores/${chore.id}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </div>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        container.innerHTML = html;
    }

    async loadUserStats(userId, containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        try {
            const data = await this.api.getUserStats(userId);
            this.renderUserStats(container, data.data);
        } catch (error) {
            console.error('Error loading user stats:', error);
        }
    }

    renderUserStats(container, data) {
        const { user, stats } = data;

        container.innerHTML = `
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h1 class="display-4 text-primary">${user.points}</h1>
                            <p class="card-text">Celkem bodů</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h1 class="display-4 text-success">${stats?.completed_chores || 0}</h1>
                            <p class="card-text">Splněných úkolů</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h1 class="display-4 text-warning">${stats?.avg_rating ? stats.avg_rating.toFixed(1) : '0.0'}</h1>
                            <p class="card-text">Průměrné hodnocení</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    async loadLeaderboard(containerId, limit = 10) {
        const container = document.getElementById(containerId);
        if (!container) return;

        try {
            const data = await this.api.getUserLeaderboard(limit);
            this.renderLeaderboard(container, data.data);
        } catch (error) {
            console.error('Error loading leaderboard:', error);
        }
    }

    renderLeaderboard(container, users) {
        let html = '<div class="list-group">';

        users.forEach((user, index) => {
            const medal = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : `${index + 1}.`;

            html += `
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <span class="me-2">${medal}</span>
                        <strong>${user.username}</strong>
                    </div>
                    <div>
                        <span class="badge bg-primary rounded-pill">${user.points} bodů</span>
                        <small class="text-muted ms-2">${user.chores_completed} úkolů</small>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        container.innerHTML = html;
    }

    // Cache management
    setCache(key, data) {
        this.cache.set(key, {
            data,
            timestamp: Date.now()
        });
    }

    getFromCache(key) {
        const cached = this.cache.get(key);

        if (cached && Date.now() - cached.timestamp < this.cacheDuration) {
            return cached.data;
        }

        this.cache.delete(key);
        return null;
    }

    clearCache() {
        this.cache.clear();
    }

    // Utility methods
    truncate(text, maxLength) {
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength) + '...';
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Create global API client instance
    window.apiClient = new ApiClient();
    window.apiUI = new ApiUI(window.apiClient);

    // Auto-initialize components with data-api attributes
    document.querySelectorAll('[data-api-load]').forEach(element => {
        const config = element.dataset;

        switch (config.apiLoad) {
            case 'chores':
                window.apiUI.loadChoresList(element.id, JSON.parse(config.filters || '{}'));
                break;

            case 'user-stats':
                const userId = config.userId || 'current';
                window.apiUI.loadUserStats(userId, element.id);
                break;

            case 'leaderboard':
                const limit = parseInt(config.limit) || 10;
                window.apiUI.loadLeaderboard(element.id, limit);
                break;
        }
    });
});

// Export for testing
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { ApiClient, ApiUI };
}