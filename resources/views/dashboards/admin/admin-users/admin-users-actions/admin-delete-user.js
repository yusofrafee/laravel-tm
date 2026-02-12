document.addEventListener('DOMContentLoaded', function () {
    let deleteUserId = null;

    // Delete Button Click - Show Modal
    document.body.addEventListener('click', function (e) {
        if (e.target.closest('.delete-user-btn')) {
            const btn = e.target.closest('.delete-user-btn');
            deleteUserId = btn.getAttribute('data-id');
            const modal = new coreui.Modal(document.getElementById('deleteUserModal'));
            modal.show();
        }
    });

    // Confirm Delete Click
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function () {
            if (!deleteUserId) return;

            const url = `/admin/users/${deleteUserId}`;

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const modal = coreui.Modal.getInstance(document.getElementById('deleteUserModal'));
                        modal.hide();
                        location.reload();
                    } else {
                        alert('Error deleting user');
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    }
});
