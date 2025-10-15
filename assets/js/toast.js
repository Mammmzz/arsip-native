/**
 * Toast Notification System
 */

// Show Toast Notification
function showToast(message, type) {
    console.log('showToast called:', message, type); // Debug
    
    const container = document.getElementById('toastContainer');
    if (!container) {
        console.error('Toast container not found!');
        return;
    }
    
    const toast = document.createElement('div');
    toast.className = 'toast ' + type;
    
    let icon = '';
    if (type === 'success') {
        icon = '<i class="bi bi-check-circle-fill toast-icon"></i>';
    } else if (type === 'error' || type === 'danger') {
        icon = '<i class="bi bi-x-circle-fill toast-icon"></i>';
    } else {
        icon = '<i class="bi bi-info-circle-fill toast-icon"></i>';
    }
    
    toast.innerHTML = icon + 
        '<div class="toast-content"><p class="toast-message">' + message + '</p></div>' +
        '<button class="toast-close" onclick="closeToast(this)"><i class="bi bi-x"></i></button>';
    
    container.appendChild(toast);
    console.log('Toast added to DOM'); // Debug
    
    // Auto close after 4 seconds
    setTimeout(function() {
        if (toast && toast.parentNode) {
            closeToast(toast.querySelector('.toast-close'));
        }
    }, 4000);
}

// Close Toast
function closeToast(button) {
    const toast = button.closest('.toast');
    if (toast) {
        toast.classList.add('hiding');
        setTimeout(function() {
            if (toast && toast.parentNode) {
                toast.remove();
            }
        }, 300);
    }
}

// Auto show toast from flash message (immediate check)
(function() {
    console.log('=== TOAST.JS LOADED ===');
    
    var toastShown = false; // Prevent duplicate
    
    // Function to check and show toast
    function checkAndShowToast() {
        if (toastShown) {
            console.log('⏭️ Toast already shown, skipping...');
            return;
        }
        
        console.log('Checking for flash message...'); 
        
        // Check if flash message data exists
        if (window.flashMessage && window.flashType) {
            console.log('✅ Flash found:', window.flashMessage, window.flashType);
            showToast(window.flashMessage, window.flashType);
            toastShown = true;
            
            // Clear flash data
            delete window.flashMessage;
            delete window.flashType;
        } else {
            console.log('❌ No flash message found');
        }
    }
    
    // Try on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', checkAndShowToast);
    } else {
        // DOM already ready, run immediately
        checkAndShowToast();
    }
})();

