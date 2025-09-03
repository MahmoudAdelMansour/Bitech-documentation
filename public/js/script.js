
// Enhanced auto-hide alerts
const disappearingToastMessage = () => {
    const alerts = document.querySelectorAll('.alert:not([id])');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = "0";
            setTimeout(() => {
                alert.style.display = 'none';
            }, 500);
        }, 4000);
    });
};

function hideAlert(alertId) {
    const alert = document.getElementById(alertId);
    alert.style.transition = 'opacity 0.3s ease';
    alert.style.opacity = "0";
    setTimeout(() => {
        alert.style.display = 'none';
    }, 300);
}

function showSuccess(message) {
    const alert = document.getElementById('successAlert');
    document.getElementById('successMessage').textContent = message;
    alert.style.display = 'block';
    alert.style.opacity = '1';
    setTimeout(() => hideAlert('successAlert'), 4000);
}

function showError(message) {
    const alert = document.getElementById('errorAlert');
    document.getElementById('errorMessage').textContent = message;
    alert.style.display = 'block';
    alert.style.opacity = '1';
    setTimeout(() => hideAlert('errorAlert'), 4000);
}

function showRoleModal() {
    new bootstrap.Modal(document.getElementById('roleModal')).show();
}

function showPermissionModal() {
    new bootstrap.Modal(document.getElementById('permissionModal')).show();
}

function assignRole() {
    const roleSelect = document.getElementById('role_id');
    if (roleSelect.value) {
        showSuccess('Role assigned successfully!');
        bootstrap.Modal.getInstance(document.getElementById('roleModal')).hide();
    } else {
        showError('Please select a role first.');
    }
}

function assignPermission() {
    const permissionSelect = document.getElementById('permission_id');
    if (permissionSelect.value) {
        showSuccess('Permission assigned successfully!');
        bootstrap.Modal.getInstance(document.getElementById('permissionModal')).hide();
    } else {
        showError('Please select a permission first.');
    }
}

// Initialize
disappearingToastMessage();

// Add click animation for sidebar items
document.querySelectorAll('.sidebar .list-group-item').forEach(item => {
    item.addEventListener('click', function() {
        // Remove active class from all items
        document.querySelectorAll('.sidebar .list-group-item').forEach(i => i.classList.remove('active'));
        // Add active class to clicked item
        this.classList.add('active');
    });
});
