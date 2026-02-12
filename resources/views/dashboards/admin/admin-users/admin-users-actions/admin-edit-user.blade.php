document.addEventListener('DOMContentLoaded', function() {
    // Edit Button Click - Populate Modal
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.edit-user-btn')) {
            const btn = e.target.closest('.edit-user-btn');
            const userId = btn.getAttribute('data-id');
            const url = `/admin/users/${userId}/edit`;

            fetch(url, {
                headers: {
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
                    // unexpected response (likely HTML from 404 or redirect)
                    return response.text().then(text => {
                        console.error('Received non-JSON response:', text.substring(0, 500)); // Log snippet
                        throw new Error('Server returned invalid format (HTML). Check console.');
                    });
                }
            })
            .then(data => {
                if(data.success) {
                    const user = data.user;
                    const form = document.getElementById('editUserForm');
                    
                    form.action = `/admin/users/${userId}`;
                    document.getElementById('edit_first_name').value = user.first_name;
                    document.getElementById('edit_last_name').value = user.last_name;
                    document.getElementById('edit_email').value = user.email;
                    document.getElementById('edit_user_type').value = user.user_type;
                    
                    const modal = new coreui.Modal(document.getElementById('editUserModal'));
                    modal.show();
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                alert('Failed to load user data: ' + error.message);
            });
        }
    });

    // Handle Edit Form Submit
    const editUserForm = document.getElementById('editUserForm');
    if(editUserForm) {
        editUserForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const url = this.action;
            
            fetch(url, {
                method: 'POST', // Method spoofing handling below
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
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
                    const modal = coreui.Modal.getInstance(document.getElementById('editUserModal'));
                    modal.hide();
                    location.reload();
                } else {
                     alert('Error updating user: ' + JSON.stringify(data.errors));
                }
            })
            .catch(error => {
                console.error('Update Error:', error);
                alert('An error occurred while updating: ' + error.message);
            });
        });
    }
});
