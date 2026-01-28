// PCMS JavaScript

// Show loading overlay
function showLoading() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) {
        overlay.style.display = 'flex';
    }
}

// Hide loading overlay
function hideLoading() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

// Confirm dialog
function confirmAction(message) {
    return confirm(message || 'Are you sure you want to proceed?');
}

// Format currency
function formatCurrency(amount) {
    return 'KES ' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

// Auto-dismiss flash messages after 5 seconds
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        const flashMessages = document.querySelectorAll('[class*="bg-green-50"], [class*="bg-red-50"], [class*="bg-yellow-50"], [class*="bg-blue-50"]');
        flashMessages.forEach(function (msg) {
            if (msg.parentElement) {
                msg.style.transition = 'opacity 0.5s';
                msg.style.opacity = '0';
                setTimeout(function () {
                    msg.remove();
                }, 500);
            }
        });
    }, 5000);
});

// AJAX Helper
function ajaxRequest(url, method, data, successCallback, errorCallback) {
    showLoading();

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: method !== 'GET' ? JSON.stringify(data) : null
    })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (successCallback) successCallback(data);
        })
        .catch(error => {
            hideLoading();
            if (errorCallback) errorCallback(error);
            else alert('An error occurred. Please try again.');
        });
}

// Modal Functions
function showModal(title, content, buttons) {
    const modal = document.createElement('div');
    modal.className = 'modal-backdrop';
    modal.id = 'customModal';

    let buttonHtml = '';
    if (buttons) {
        buttons.forEach(btn => {
            buttonHtml += `<button onclick="${btn.onclick}" class="${btn.class}">${btn.text}</button>`;
        });
    }

    modal.innerHTML = `
        <div class="modal-content p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-800">${title}</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mb-6">${content}</div>
            <div class="flex justify-end space-x-3">
                ${buttonHtml}
            </div>
        </div>
    `;

    document.body.appendChild(modal);
}

function closeModal() {
    const modal = document.getElementById('customModal');
    if (modal) {
        modal.remove();
    }
}

// Click outside modal to close
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('modal-backdrop')) {
        closeModal();
    }
});

// Number input formatting
document.addEventListener('DOMContentLoaded', function () {
    const numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('blur', function () {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    });
});

// Password visibility toggle
document.addEventListener('click', function (e) {
    const toggle = e.target.closest('.password-toggle');
    if (toggle) {
        e.preventDefault(); // Prevent any default button behavior
        const inputId = toggle.getAttribute('data-target');
        const input = document.getElementById(inputId);
        const icon = toggle.querySelector('i');

        if (input && icon) {
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        } else {
            console.error('Password toggle: Input or Icon not found', { inputId, input, icon });
        }
    }
});
