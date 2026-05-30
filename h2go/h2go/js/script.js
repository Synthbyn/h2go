// Show assignment form
function showAssignForm(orderId) {
    document.getElementById('assign-form-' + orderId).style.display = 'table-row';
}

// Hide assignment form
function hideAssignForm(orderId) {
    document.getElementById('assign-form-' + orderId).style.display = 'none';
}

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    // Validate order form
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            const quantity = document.querySelector('input[name="quantity"]').value;
            if (quantity <= 0) {
                alert('Quantity must be greater than 0!');
                e.preventDefault();
            }
        });
    }

    // Validate feedback form
    const feedbackForm = document.getElementById('feedbackForm');
    if (feedbackForm) {
        feedbackForm.addEventListener('submit', function(e) {
            const rating = document.querySelector('select[name="rating"]').value;
            if (!rating) {
                alert('Please select a rating!');
                e.preventDefault();
            }
        });
    }
});

// Close alerts after 5 seconds
window.addEventListener('load', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.display = 'none';
        }, 5000);
    });
});