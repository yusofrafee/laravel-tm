document.addEventListener('DOMContentLoaded', function() {
    const addUserForm = document.getElementById('addUserForm');
    
    if(addUserForm) {
        addUserForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Saving...';
            
            fetch('/admin/users', { 
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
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
                    // Close modal
                    const modal = coreui.Modal.getInstance(document.getElementById('addUserModal'));
                    modal.hide();
                    
                    // Show success message (or reload table)
                    location.reload(); 
                } else {
                    alert('Error adding user: ' + JSON.stringify(data.errors));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });
    }
});
