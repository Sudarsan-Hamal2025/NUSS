// API utility functions for NUSS

const API_BASE_URL = './api';

// User authentication functions
const UserAPI = {
    // Register a new user
    register: async (userData) => {
        try {
            const response = await fetch(`${API_BASE_URL}/users.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'register',
                    ...userData
                })
            });
            return await response.json();
        } catch (error) {
            console.error('Registration error:', error);
            return { success: false, message: 'Network error occurred' };
        }
    },

    // Login user
    login: async (email, password) => {
        try {
            const response = await fetch(`${API_BASE_URL}/users.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'login',
                    email,
                    password
                })
            });
            return await response.json();
        } catch (error) {
            console.error('Login error:', error);
            return { success: false, message: 'Network error occurred' };
        }
    },

    // Get user profile
    getProfile: async (userId) => {
        try {
            const response = await fetch(`${API_BASE_URL}/users.php/${userId}`);
            return await response.json();
        } catch (error) {
            console.error('Get profile error:', error);
            return { success: false, message: 'Network error occurred' };
        }
    },

    // Update user profile
    updateProfile: async (userId, profileData) => {
        try {
            const response = await fetch(`${API_BASE_URL}/users.php/${userId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(profileData)
            });
            return await response.json();
        } catch (error) {
            console.error('Update profile error:', error);
            return { success: false, message: 'Network error occurred' };
        }
    }
};

// Service functions
const ServiceAPI = {
    // Get all services
    getAllServices: async () => {
        try {
            const response = await fetch(`${API_BASE_URL}/services.php`);
            return await response.json();
        } catch (error) {
            console.error('Get services error:', error);
            return { success: false, message: 'Network error occurred' };
        }
    },

    // Get service by ID
    getServiceById: async (serviceId) => {
        try {
            const response = await fetch(`${API_BASE_URL}/services.php/${serviceId}`);
            return await response.json();
        } catch (error) {
            console.error('Get service error:', error);
            return { success: false, message: 'Network error occurred' };
        }
    },

    // Get services by category
    getServicesByCategory: async (categoryId) => {
        try {
            const response = await fetch(`${API_BASE_URL}/services.php?category_id=${categoryId}`);
            return await response.json();
        } catch (error) {
            console.error('Get services by category error:', error);
            return { success: false, message: 'Network error occurred' };
        }
    }
};

// Utility function to show notifications
const showNotification = (message, type = 'info') => {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Style the notification
    Object.assign(notification.style, {
        position: 'fixed',
        top: '20px',
        right: '20px',
        padding: '15px 20px',
        borderRadius: '5px',
        color: 'white',
        zIndex: '9999',
        boxShadow: '0 4px 6px rgba(0,0,0,0.1)',
        maxWidth: '400px',
        wordWrap: 'break-word'
    });
    
    // Set background color based on type
    if (type === 'success') {
        notification.style.backgroundColor = '#28a745';
    } else if (type === 'error') {
        notification.style.backgroundColor = '#dc3545';
    } else if (type === 'warning') {
        notification.style.backgroundColor = '#ffc107';
        notification.style.color = '#000';
    } else {
        notification.style.backgroundColor = '#007bff';
    }
    
    // Add to page
    document.body.appendChild(notification);
    
    // Remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
};