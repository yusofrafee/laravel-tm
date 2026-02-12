document.addEventListener('DOMContentLoaded', function() {
    let deleteUserId = null;

    // Delete Button Click - Show Modal
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.delete-user-btn')) {
            const btn = e.target.closest('.delete-user-btn');
            deleteUserId = btn.getAttribute('data-id');
            const modal = new coreui.Modal(document.getElementById('deleteUserModal'));
            modal.show();
        }
    });

    // Confirm Delete Click
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if(confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            if(!deleteUserId) return;

            const url = `/admin/users/${deleteUserId}`;

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    if (!response.ok) {
                         return response.json().then(data => { throw new Error(data.message || 'Error') });
                    }
                    return response.json();
                } else {
                    return response.text().then(text => {
                         console.error('Received non-JSON response:', text.substring(0, 500));
                         throw new Error('Server returned invalid format (HTML). Check console.');
                    });
                }
            })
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
