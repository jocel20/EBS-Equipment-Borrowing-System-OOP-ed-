<!-- User Management -->
<section id="user-management" class="mt-5">
    <h2>User Management</h2>
    <div id="error_message_container">
            <?php 
            include '../../../helpers/popup_message.php';
            ?> 
            </div>
    <div class="card">
        <div class="card-body">
            <button type="button" class="btn btn-primary mb-3" id="addUserBtn" data-bs-toggle="modal" data-bs-target="#addUserModal">Add New User</button>
            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="text-center d-none">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <table class="table table-bordered" id="userTable">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>ID Number</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addUserForm">
                    <div class="mb-3">
                        <label for="addFirstName" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="addFirstName" required>
                    </div>
                    <div class="mb-3">
                        <label for="addMiddleName" class="form-label">Middle Name (Optional)</label>
                        <input type="text" class="form-control" id="addMiddleName">
                    </div>                  
                    <div class="mb-3">
                        <label for="addLastName" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="addLastName" required>
                    </div>
                    <div class="mb-3">
                        <label for="addRoleId" class="form-label">Role</label>
                        <select class="form-select" id="addRoleId" required></select>
                    </div>
                    <div class="mb-3">
                        <label for="addYearLevel" class="form-label">Year Level</label>
                        <select class="form-select" id="addYearLevel" required></select>
                    </div>
                    <div class="mb-3">
                        <label for="addCourseId" class="form-label">Course</label>
                        <select class="form-select" id="addCourseId" required></select>
                    </div>
                    <div class="mb-3">
                        <label for="addIdNumber" class="form-label">ID Number</label>
                        <input type="text" class="form-control" id="addIdNumber" required>
                    </div>
                    <div class="mb-3">
                        <label for="addPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="addPassword" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <div class="mb-3">
                        <label for="editFirstName" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="editFirstName" required>
                    </div>
                    <div class="mb-3">
                        <label for="editMiddleName" class="form-label">Middle Name</label>
                        <input type="text" class="form-control" id="editMiddleName">
                    </div>
                    <div class="mb-3">
                        <label for="editLastName" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="editLastName" required>
                    </div>
                    <div class="mb-3">
                        <label for="editRoleId" class="form-label">Role</label>
                        <select class="form-select" id="editRoleId" required></select>
                    </div>
                    <div class="mb-3">
                        <label for="editYearLevel" class="form-label">Year Level</label>
                        <select class="form-select" id="editYearLevel" required></select>
                    </div>
                    <div class="mb-3">
                        <label for="editCourseId" class="form-label">Course</label>
                        <select class="form-select" id="editCourseId" required></select>
                    </div>
                    <div class="mb-3">
                        <label for="editIdNumber" class="form-label">ID Number</label>
                        <input type="text" class="form-control" id="editIdNumber" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JS Script -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    // URL to backend endpoint (adjust if needed)
    const apiUrl = './backends/UserController.php';

    // Fetch and populate user table
    function loadUsers() {
        document.getElementById('loadingSpinner').classList.remove('d-none');
        
        fetch(apiUrl + '?action=getUsers')
            .then(response => response.json())
            .then(data => {
                document.getElementById('loadingSpinner').classList.add('d-none');
                const tbody = document.querySelector('#userTable tbody');
                tbody.innerHTML = ''; // Clear the table
                
                data.forEach(user => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${user.user_id}</td>
                        <td>${user.first_name} ${user.middle_name} ${user.last_name}</td>
                        <td>${user.roles}</td>
                        <td>${user.id_number}</td>
                        <td>
                            <button class="btn btn-info btn-sm" onclick="editUser(${user.user_id})">Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteUser(${user.user_id})">Delete</button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error fetching users:', error);
                document.getElementById('loadingSpinner').classList.add('d-none');
            });
    }

    // Fetch roles, year levels, and courses
    function loadDropdowns() {
        // Fetch roles
        fetch(apiUrl + '?action=getRoles')
            .then(response => response.json())
            .then(data => {
                const roleSelect = document.getElementById('addRoleId');
                const editRoleSelect = document.getElementById('editRoleId');
                
                data.forEach(role => {
                    const option = document.createElement('option');
                    option.value = role.role_id;
                    option.textContent = role.roles;
                    roleSelect.appendChild(option);
                    const editOption = option.cloneNode(true);
                    editRoleSelect.appendChild(editOption);
                });
            });
        
        // Fetch year levels
        fetch(apiUrl + '?action=getYearLevels')
            .then(response => response.json())
            .then(data => {
                const yearLevelSelect = document.getElementById('addYearLevel');
                const editYearLevelSelect = document.getElementById('editYearLevel');
                
                data.forEach(year => {
                    const option = document.createElement('option');
                    option.value = year.yearlevel_id;
                    option.textContent = year.year_level;
                    yearLevelSelect.appendChild(option);
                    const editOption = option.cloneNode(true);
                    editYearLevelSelect.appendChild(editOption);
                });
            });

        // Fetch courses
        fetch(apiUrl + '?action=getCourses')
            .then(response => response.json())
            .then(data => {
                const courseSelect = document.getElementById('addCourseId');
                const editCourseSelect = document.getElementById('editCourseId');
                
                data.forEach(course => {
                    const option = document.createElement('option');
                    option.value = course.course_id;
                    option.textContent = course.course_name;
                    courseSelect.appendChild(option);
                    const editOption = option.cloneNode(true);
                    editCourseSelect.appendChild(editOption);
                });
            });
    }

    // Handle Add User
    document.getElementById('addUserForm').addEventListener('submit', function(event) {
        event.preventDefault();
        
        const newUser = {
            first_name: document.getElementById('addFirstName').value,
            middle_name: document.getElementById('addMiddleName').value,
            last_name: document.getElementById('addLastName').value,
            role_id: document.getElementById('addRoleId').value,
            yearlevel_id: document.getElementById('addYearLevel').value,
            course_id: document.getElementById('addCourseId').value,
            id_number: document.getElementById('addIdNumber').value,
            password: document.getElementById('addPassword').value,
        };
        
        fetch(apiUrl + '?action=addUser', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(newUser),
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) { // Assuming 'success' is returned in your JSON response
                swal({
                    title: "Error!",
                    text: data.message || "An error occurred while adding the user.",
                    icon: "error",
                    button: "OK",
                });
            } else {
                swal({
                    title: "Success!",
                    text: "User added successfully.",
                    icon: "success",
                    button: "OK",
                }).then(() => {
                    loadUsers(); // Reload the users table
                    $('#addUserModal').modal('hide'); // Close modal
                });
                
            }
        })
        .catch(error => {
            console.error('Error adding user:', error);
            swal({
                title: "Error!",
                text: "Failed to add user. Please try again.",
                icon: "error",
                button: "OK",
            });
        });
    });

    // Handle Edit User (open modal and populate data)
    function editUser(userId) {
    fetch(apiUrl + `?action=getUser&user_id=${userId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(user => {
            if (Object.keys(user).length === 0) {
                alert('User not found.');
                return;
            }

            document.getElementById('editFirstName').value = user.first_name || '';
            document.getElementById('editMiddleName').value = user.middle_name || '';
            document.getElementById('editLastName').value = user.last_name || '';
            document.getElementById('editRoleId').value = user.role_id || '';
            document.getElementById('editYearLevel').value = user.yearlevel_id || '';
            document.getElementById('editCourseId').value = user.course_id || '';
            document.getElementById('editIdNumber').value = user.id_number || '';

            // Set up the form submission
            document.getElementById('editUserForm').onsubmit = function (event) {
                event.preventDefault();
                const updatedData = {
                    user_id: user.user_id,
                    first_name: document.getElementById('editFirstName').value,
                    middle_name: document.getElementById('editMiddleName').value,
                    last_name: document.getElementById('editLastName').value,
                    role_id: document.getElementById('editRoleId').value,
                    yearlevel_id: document.getElementById('editYearLevel').value,
                    course_id: document.getElementById('editCourseId').value,
                    id_number: document.getElementById('editIdNumber').value
                };
                fetch(apiUrl + '?action=editUser', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(updatedData)
                })
                .then(response => response.json())
                .then(data => {
                    swal({
                        title: "Success!",
                        text: "User updated successfully.",
                        icon: "success",
                        button: "OK",
                    });
                    loadUsers(); // Refresh the table
                    $('#editUserModal').modal('hide'); // Close the modal
                })
                .catch(error => console.error('Error editing user:', error));
            };

            // Show the modal
            $('#editUserModal').modal('show');
        })
        .catch(error => {
            console.error('Error fetching user data:', error);
            alert('Failed to fetch user data. Please try again.');
        });
}

    // Handle Delete User
    function deleteUser(userId) {
        swal({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            buttons: ["Cancel", "Yes, delete it!"],
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                fetch(apiUrl + '?action=deleteUser', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ user_id: userId })
                })
                .then(response => response.json())
                .then(data => {
                    swal("Deleted!", "User has been deleted.", "success");
                    loadUsers(); // Refresh the table
                })
                .catch(error => console.error('Error deleting user:', error));
            } else {
                swal("User is safe!", {
                    icon: "info",
                });
            }
        });

    }

    // Initial data load
    document.addEventListener('DOMContentLoaded', () => {
        loadUsers();
        loadDropdowns();
    });
</script>