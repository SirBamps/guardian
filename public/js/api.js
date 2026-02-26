/**
 * Pharmacy API Helper
 * Simple way to connect frontend to backend API
 */

class PharmacyAPI {
    constructor(baseURL = '/api') {
        this.baseURL = baseURL;
        this.token = localStorage.getItem('auth_token');
    }

    setToken(token) {
        this.token = token;
        localStorage.setItem('auth_token', token);
    }

    removeToken() {
        localStorage.removeItem('auth_token');
        this.token = null;
    }

    async request(method, endpoint, data = null) {
        const config = {
            method,
            headers: {
                'Content-Type': 'application/json'
            }
        };

        if (this.token) {
            config.headers['Authorization'] = `Bearer ${this.token}`;
        }

        if (data) {
            config.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(`${this.baseURL}${endpoint}`, config);
            console.log(`[API] Fetch completed for ${method} ${endpoint}. Status: ${response.status}`);
            
            if (response.status === 401) {
                console.log('[API] Got 401 Unauthorized, logging out');
                this.logout();
                window.location.href = '/login';
                return;
            }

            let result;
            try {
                result = await response.json();
                console.log(`[API] Response parsed for ${method} ${endpoint}:`, result);
            } catch (parseError) {
                console.error(`[API] Failed to parse JSON for ${method} ${endpoint}:`, parseError);
                console.log(`[API] Raw response text length:`, response.headers.get('content-length'));
                throw new Error('Failed to parse server response: ' + parseError.message);
            }
            
            return result;
        } catch (error) {
            console.error(`[API Error] ${method} ${endpoint}:`, error);
            console.error(`[API Error] Message:`, error.message);
            throw error;
        }
    }

    // ===== AUTH =====
    async login(email, password) {
        try {
            console.log('[API.login] Starting login attempt for:', email);
            const result = await this.request('POST', '/auth/login', { email, password });
            
            console.log('[API.login] Result received, type:', typeof result);
            console.log('[API.login] Result is:', result);
            
            // If server returned an error
            if (result?.error) {
                console.log('[API.login] Server error:', result.error);
                return result;
            }
            
            // If we got a token, store it immediately
            if (result?.token) {
                console.log('[API.login] Token found, storing...');
                this.setToken(result.token);
                console.log('[API.login] Token stored, returning full result');
            }
            
            // Return everything the server sent
            console.log('[API.login] Returning:', result);
            return result;
            
        } catch (error) {
            console.error('[API.login] Exception:', error.message);
            return { error: error.message, exception: true };
        }
    }

    async logout() {
        await this.request('POST', '/auth/logout');
        this.removeToken();
    }

    async register(name, email, password) {
        const result = await this.request('POST', '/auth/register', {
            name,
            email,
            password,
            password_confirmation: password
        });
        if (result.token) {
            this.setToken(result.token);
        }
        return result;
    }

    async getUser() {
        return await this.request('GET', '/user');
    }

    async updateUser(data) {
        return await this.request('PUT', '/user', data);
    }

    async changePassword(currentPassword, newPassword) {
        return await this.request('POST', '/auth/change-password', {
            current_password: currentPassword,
            new_password: newPassword,
            new_password_confirmation: newPassword
        });
    }

    // ===== MEDICINES =====
    async getMedicines() {
        return await this.request('GET', '/medicines');
    }

    async createMedicine(medicineData) {
        return await this.request('POST', '/medicines', medicineData);
    }

    async getMedicine(id) {
        return await this.request('GET', `/medicines/${id}`);
    }

    async updateMedicine(id, medicineData) {
        return await this.request('PUT', `/medicines/${id}`, medicineData);
    }

    async deleteMedicine(id) {
        return await this.request('DELETE', `/medicines/${id}`);
    }

    async resolveMedicine(medicineId, reason, notes) {
        return await this.request('POST', `/medicines/${medicineId}/resolve`, {
            resolve_reason: reason,
            resolve_notes: notes
        });
    }

    async getExpiringMedicines() {
        return await this.request('GET', '/medicines/expiring/all');
    }

    async searchMedicines(query) {
        return await this.request('GET', `/medicines/search/${query}`);
    }

    // ===== ALERTS =====
    async getAlerts() {
        return await this.request('GET', '/alerts');
    }

    async refreshAlerts() {
        return await this.request('POST', '/alerts/refresh');
    }

    async snoozeAlert(alertId, days, reason) {
        return await this.request('POST', `/alerts/${alertId}/snooze`, {
            days,
            snooze_reason: reason
        });
    }

    async resolveAlert(alertId) {
        return await this.request('POST', `/alerts/${alertId}/resolve`);
    }

    async getAlertDetails(alertId) {
        return await this.request('GET', `/alerts/${alertId}/disposal`);
    }

    // ===== ACTIVITIES =====
    async getActivities() {
        return await this.request('GET', '/activities');
    }

    async logActivity(description) {
        return await this.request('POST', '/activities/log', { description });
    }

    async clearActivities() {
        return await this.request('DELETE', '/activities/clear');
    }

    // ===== DISPOSAL =====
    async getDisposalLogs() {
        return await this.request('GET', '/disposal-logs');
    }

    async createDisposalLog(medicineId, quantity, reason, notes) {
        return await this.request('POST', '/disposal-logs', {
            medicine_id: medicineId,
            quantity_disposed: quantity,
            reason: reason,
            notes: notes
        });
    }

    // ===== REPORTS =====
    async getDashboardReport() {
        return await this.request('GET', '/reports/dashboard');
    }

    async getAnalyticsReport() {
        return await this.request('GET', '/reports/analytics');
    }

    async getDisposalReport() {
        return await this.request('GET', '/reports/disposal');
    }

    // ===== STAFF (Admin Only) =====
    async getStaff() {
        return await this.request('GET', '/staff');
    }

    async createStaff(name, email, password) {
        return await this.request('POST', '/staff', {
            name,
            email,
            password
        });
    }

    async updateStaff(id, data) {
        return await this.request('PUT', `/staff/${id}`, data);
    }

    async deleteStaff(id) {
        return await this.request('DELETE', `/staff/${id}`);
    }

    async toggleStaffStatus(id) {
        return await this.request('POST', `/staff/${id}/toggle-status`);
    }
}

// Create global API instance
const api = new PharmacyAPI();
