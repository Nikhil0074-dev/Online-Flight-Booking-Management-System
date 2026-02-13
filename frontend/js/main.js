// Main JavaScript file for Online Flight Booking System

// Form validation functions
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^\+?[\d\s\-\(\)]{10,}$/;
    return re.test(phone);
}

function validateCardNumber(cardNumber) {
    // Remove spaces and check if it's 13-19 digits
    const cleaned = cardNumber.replace(/\s+/g, '');
    const re = /^\d{13,19}$/;
    return re.test(cleaned);
}

function validateExpiryDate(expiry) {
    const re = /^(0[1-9]|1[0-2])\/\d{2}$/;
    if (!re.test(expiry)) return false;

    const [month, year] = expiry.split('/');
    const currentDate = new Date();
    const currentYear = currentDate.getFullYear() % 100;
    const currentMonth = currentDate.getMonth() + 1;

    const expYear = parseInt(year);
    const expMonth = parseInt(month);

    if (expYear < currentYear || (expYear === currentYear && expMonth < currentMonth)) {
        return false;
    }

    return true;
}

function validateCVV(cvv) {
    const re = /^\d{3,4}$/;
    return re.test(cvv);
}

// Show/hide password toggle
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
    input.setAttribute('type', type);
}

// Format card number with spaces
function formatCardNumber(input) {
    let value = input.value.replace(/\s+/g, '');
    value = value.replace(/(\d{4})/g, '$1 ').trim();
    input.value = value;
}

// Format expiry date
function formatExpiryDate(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    input.value = value;
}

// Show alert messages
function showAlert(message, type = 'info', containerId = 'message') {
    const container = document.getElementById(containerId);
    container.className = `alert alert-${type}`;
    container.textContent = message;
    container.style.display = 'block';

    // Auto-hide after 5 seconds
    setTimeout(() => {
        container.style.display = 'none';
    }, 5000);
}

// Loading spinner
function showLoading(buttonId, text = 'Processing...') {
    const button = document.getElementById(buttonId);
    const originalText = button.textContent;
    button.disabled = true;
    button.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${text}`;

    return () => {
        button.disabled = false;
        button.textContent = originalText;
    };
}

// AJAX helper function
function makeRequest(url, method = 'GET', data = null) {
    return fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        },
        body: data ? JSON.stringify(data) : null,
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    });
}

// Check if user is logged in (for protected pages)
function checkAuth() {
    // This would typically check for a session or token
    // For now, just check if we're on a protected page
    const protectedPages = ['booking.html', 'ticket.html'];
    const currentPage = window.location.pathname.split('/').pop();

    if (protectedPages.includes(currentPage)) {
        // In a real implementation, check for authentication
        // For demo purposes, we'll assume user is logged in
        console.log('Checking authentication...');
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Add form validation to all forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(form)) {
                e.preventDefault();
            }
        });
    });

    // Add input formatting
    const cardInputs = document.querySelectorAll('input[name="card_number"]');
    cardInputs.forEach(input => {
        input.addEventListener('input', () => formatCardNumber(input));
    });

    const expiryInputs = document.querySelectorAll('input[name="expiry_date"]');
    expiryInputs.forEach(input => {
        input.addEventListener('input', () => formatExpiryDate(input));
    });

    // Check authentication
    checkAuth();

    // Add fade-in animation to main content
    const mainContent = document.querySelector('.container');
    if (mainContent) {
        mainContent.classList.add('fade-in');
    }
});

// Form validation
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');

    inputs.forEach(input => {
        if (!input.value.trim()) {
            showAlert(`${input.name || input.id} is required`, 'danger');
            isValid = false;
            input.focus();
            return false;
        }

        // Email validation
        if (input.type === 'email' && !validateEmail(input.value)) {
            showAlert('Please enter a valid email address', 'danger');
            isValid = false;
            input.focus();
            return false;
        }

        // Phone validation
        if (input.type === 'tel' && !validatePhone(input.value)) {
            showAlert('Please enter a valid phone number', 'danger');
            isValid = false;
            input.focus();
            return false;
        }

        // Password confirmation
        if (input.name === 'confirm_password') {
            const password = form.querySelector('input[name="password"]').value;
            if (input.value !== password) {
                showAlert('Passwords do not match', 'danger');
                isValid = false;
                input.focus();
                return false;
            }
        }

        // Card validation
        if (input.name === 'card_number' && !validateCardNumber(input.value)) {
            showAlert('Please enter a valid card number', 'danger');
            isValid = false;
            input.focus();
            return false;
        }

        if (input.name === 'expiry_date' && !validateExpiryDate(input.value)) {
            showAlert('Please enter a valid expiry date (MM/YY)', 'danger');
            isValid = false;
            input.focus();
            return false;
        }

        if (input.name === 'cvv' && !validateCVV(input.value)) {
            showAlert('Please enter a valid CVV', 'danger');
            isValid = false;
            input.focus();
            return false;
        }
    });

    return isValid;
}

// Utility functions for date handling
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function calculateDuration(startTime, endTime) {
    const start = new Date(startTime);
    const end = new Date(endTime);
    const diff = end - start;

    const hours = Math.floor(diff / (1000 * 60 * 60));
    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

    return `${hours}h ${minutes}m`;
}

// Print functionality
function printTicket() {
    window.print();
}

// Download functionality (placeholder)
function downloadTicket() {
    alert('Download functionality would be implemented here. For now, use Print.');
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Handle browser back/forward buttons
window.addEventListener('popstate', function(event) {
    // Handle navigation state changes if needed
    console.log('Navigation state changed');
});
