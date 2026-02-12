document.addEventListener('DOMContentLoaded', function () {
    // Edit Button Click - Populate Modal
    document.body.addEventListener('click', function (e) {
        if (e.target.closest('.edit-user-btn')) {
            const btn = e.target.closest('.edit-user-btn');
            const userId = btn.getAttribute('data-id');
            const url = `/admin/users/${userId}/edit`;

            fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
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
                });
        }
    });

    // Handle Edit Form Submit
    const editUserForm = document.getElementById('editUserForm');
    if (editUserForm) {
        editUserForm.addEventListener('submit', function (e) {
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
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const modal = coreui.Modal.getInstance(document.getElementById('editUserModal'));
                        modal.hide();
                        location.reload();
                    } else {
                        alert('Error updating user: ' + JSON.stringify(data.errors));
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    }
});
