// Digital Library - JavaScript Utilities & Validation

/**
 * Form Validation Functions
 */

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const cleanPhone = phone.replace(/\D/g, '');
    return cleanPhone.length >= 10;
}

function validateText(text, minLength = 3) {
    return text.trim().length >= minLength;
}

function validateNumber(number, minValue = 1) {
    return !isNaN(number) && number >= minValue;
}

/**
 * Date Functions
 */

function formatDate(date) {
    if (typeof date === 'string') {
        date = new Date(date);
    }
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function calculateDaysDifference(date1, date2) {
    const d1 = new Date(date1);
    const d2 = new Date(date2);
    const timeDifference = d2 - d1;
    return Math.floor(timeDifference / (1000 * 60 * 60 * 24));
}

function isDateValid(dateString) {
    return !isNaN(new Date(dateString).getTime());
}

/**
 * Storage Functions (LocalStorage)
 */

function setLocalStorage(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
        return true;
    } catch (e) {
        console.error('Error saving to localStorage:', e);
        return false;
    }
}

function getLocalStorage(key) {
    try {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    } catch (e) {
        console.error('Error reading from localStorage:', e);
        return null;
    }
}

function removeLocalStorage(key) {
    try {
        localStorage.removeItem(key);
        return true;
    } catch (e) {
        console.error('Error removing from localStorage:', e);
        return false;
    }
}

/**
 * AJAX Functions
 */

function makeAjaxRequest(method, url, data = null, callback = null) {
    const xhr = new XMLHttpRequest();
    xhr.open(method, url, true);

    xhr.onload = function() {
        if (callback) {
            try {
                const response = xhr.status === 200 ? JSON.parse(xhr.responseText) : null;
                callback(null, response, xhr.status);
            } catch (e) {
                callback(e, null, xhr.status);
            }
        }
    };

    xhr.onerror = function() {
        if (callback) {
            callback(new Error('Network error'), null, 0);
        }
    };

    if (method === 'POST' || method === 'PUT') {
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send(typeof data === 'string' ? data : new URLSearchParams(data).toString());
    } else {
        xhr.send();
    }

    return xhr;
}

/**
 * String Functions
 */

function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
}

function truncate(str, length = 50) {
    return str.length > length ? str.substring(0, length) + '...' : str;
}

function stripHtml(html) {
    const tmp = document.createElement('DIV');
    tmp.innerHTML = html;
    return tmp.textContent || tmp.innerText || '';
}

/**
 * Array Functions
 */

function removeDuplicates(arr) {
    return [...new Set(arr)];
}

function groupBy(arr, key) {
    return arr.reduce((acc, obj) => {
        const groupKey = obj[key];
        if (!acc[groupKey]) {
            acc[groupKey] = [];
        }
        acc[groupKey].push(obj);
        return acc;
    }, {});
}

/**
 * UI Helper Functions
 */

function showNotification(message, type = 'info', duration = 3000) {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background-color: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#0ea5e9'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        animation: slideIn 0.3s ease-out;
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, duration);
}

function showConfirm(message, callback) {
    if (confirm(message)) {
        callback(true);
    } else {
        callback(false);
    }
}

function clearForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.reset();
    }
}

function disableForm(formId, disable = true) {
    const form = document.getElementById(formId);
    if (form) {
        const inputs = form.querySelectorAll('input, select, textarea, button');
        inputs.forEach(input => {
            input.disabled = disable;
        });
    }
}

/**
 * Formatting Functions
 */

function formatCurrency(amount, currency = '₹') {
    return currency + parseFloat(amount).toFixed(2);
}

function formatNumber(number, decimals = 2) {
    return parseFloat(number).toFixed(decimals);
}

/**
 * Animation Keyframes (CSS)
 */

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
`;

document.head.appendChild(style);

/**
 * Dark Mode & Live Clock Initialization
 */
document.addEventListener('DOMContentLoaded', () => {
    // Clock
    const clockElement = document.getElementById('liveClock');
    if (clockElement) {
        setInterval(() => {
            const now = new Date();
            clockElement.textContent = now.toLocaleTimeString();
        }, 1000);
        clockElement.textContent = new Date().toLocaleTimeString();
    }

    // Dark Mode Toggle
    const themeToggle = document.getElementById('themeToggle');
    // Ensure early check outside of DOMContentLoaded to prevent flash, but this is fine for now
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    
    if (themeToggle) {
        themeToggle.textContent = savedTheme === 'dark' ? '☀️' : '🌙';

        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            themeToggle.textContent = newTheme === 'dark' ? '☀️' : '🌙';
        });
    }
});

// Export for use in modules if needed
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        validateEmail,
        validatePhone,
        validateText,
        validateNumber,
        formatDate,
        calculateDaysDifference,
        isDateValid,
        setLocalStorage,
        getLocalStorage,
        removeLocalStorage,
        makeAjaxRequest,
        capitalize,
        truncate,
        stripHtml,
        removeDuplicates,
        groupBy,
        showNotification,
        showConfirm,
        clearForm,
        disableForm,
        formatCurrency,
        formatNumber
    };
}
