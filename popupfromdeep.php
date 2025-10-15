<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        a { text-decoration: none; }
        .table-actions { white-space: nowrap; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>User Management</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                Create User
            </button>
        </div>

        <!-- User Table -->
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'connect.php';
                    
                    $sql = "SELECT * FROM `crudcontent`";
                    $result = mysqli_query($conn, $sql);
                    
                    if($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $id = $row['id'];
                            $name = $row['name'];
                            $email = $row['email'];
                            $password = $row['password'];
                            $phone = $row['phone'];
                            
                            echo '
                            <tr>
                                <td>'.$id.'</td>
                                <td>'.$name.'</td>
                                <td>'.$email.'</td>
                                <td>'.$phone.'</td>
                                <td class="table-actions text-center">
                                    <button type="button" class="btn btn-sm btn-primary me-1 update-btn" 
                                        data-id="'.$id.'" 
                                        data-name="'.htmlspecialchars($name).'" 
                                        data-email="'.htmlspecialchars($email).'" 
                                        data-password="'.htmlspecialchars($password).'" 
                                        data-phone="'.htmlspecialchars($phone).'">
                                        Update
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="'.$id.'">
                                        Delete
                                    </button>
                                </td>
                            </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center">No users found</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create User Modal -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createUserModalLabel">Create New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="createUserForm">
                    <div class="modal-body">
                        <div id="createError" class="alert alert-danger d-none"></div>
                        
                        <div class="mb-3">
                            <label for="createName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="createName" name="Name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="createEmail" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="createEmail" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="createPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="createPassword" name="pasword" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="createCPassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="createCPassword" name="cpasword" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="createPhone" class="form-label">Phone No</label>
                            <input type="number" class="form-control" id="createPhone" name="phone" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="submit" class="btn btn-primary">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Update User Modal -->
    <div class="modal fade" id="updateUserModal" tabindex="-1" aria-labelledby="updateUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateUserModalLabel">Update User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="updateUserForm">
                    <div class="modal-body">
                        <div id="updateError" class="alert alert-danger d-none"></div>
                        
                        <input type="hidden" id="updateId" name="updateid">
                        
                        <div class="mb-3">
                            <label for="updateName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="updateName" name="Name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="updateEmail" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="updateEmail" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="updatePassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="updatePassword" name="pasword" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="updatePhone" class="form-label">Phone No</label>
                            <input type="number" class="form-control" id="updatePhone" name="phone" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update" class="btn btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteUserModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this user?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update button click handler
        document.querySelectorAll('.update-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const email = this.getAttribute('data-email');
                const password = this.getAttribute('data-password');
                const phone = this.getAttribute('data-phone');
                
                document.getElementById('updateId').value = id;
                document.getElementById('updateName').value = name;
                document.getElementById('updateEmail').value = email;
                document.getElementById('updatePassword').value = password;
                document.getElementById('updatePhone').value = phone;
                
                const updateModal = new bootstrap.Modal(document.getElementById('updateUserModal'));
                updateModal.show();
            });
        });

        // Delete button click handler
        let deleteId = null;
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                deleteId = this.getAttribute('data-id');
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
                deleteModal.show();
            });
        });

        // Confirm delete handler
        document.getElementById('confirmDelete').addEventListener('click', function() {
            if (deleteId) {
                window.location.href = `delete.php?deleteid=${deleteId}`;
            }
        });

        // Create form validation
        document.getElementById('createUserForm').addEventListener('submit', function(e) {
            const password = document.getElementById('createPassword').value;
            const confirmPassword = document.getElementById('createCPassword').value;
            const errorDiv = document.getElementById('createError');
            
            if (password !== confirmPassword) {
                e.preventDefault();
                errorDiv.textContent = 'Passwords do not match!';
                errorDiv.classList.remove('d-none');
            } else {
                errorDiv.classList.add('d-none');
            }
        });

        // Update form validation
        document.getElementById('updateUserForm').addEventListener('submit', function(e) {
            // Add any update form validation here if needed
        });
    </script>

    <?php
    // Handle Create User Form Submission
    if(isset($_POST['submit'])) {
        $name = $_POST['Name'];
        $email = $_POST['email'];
        $password = $_POST['pasword'];
        $cpassword = $_POST['cpasword'];
        $phone = $_POST['phone'];

        // Check if passwords match
        if($password !== $cpassword) {
            echo '<script>
                document.addEventListener("DOMContentLoaded", function() {
                    const createModal = new bootstrap.Modal(document.getElementById("createUserModal"));
                    createModal.show();
                    document.getElementById("createError").textContent = "Passwords do not match!";
                    document.getElementById("createError").classList.remove("d-none");
                });
            </script>';
        } else {
            $sql = "INSERT INTO `crudcontent`(`name`, `email`, `password`, `cpassword`, `phone`) 
                    VALUES ('$name','$email','$password','$cpassword','$phone')";
            
            $result = mysqli_query($conn, $sql);
            if($result) {
                echo '<script>window.location.href = window.location.href;</script>';
            } else {
                echo '<script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const createModal = new bootstrap.Modal(document.getElementById("createUserModal"));
                        createModal.show();
                        document.getElementById("createError").textContent = "Error creating user: ' . mysqli_error($conn) . '";
                        document.getElementById("createError").classList.remove("d-none");
                    });
                </script>';
            }
        }
    }

    // Handle Update User Form Submission
    if(isset($_POST['update'])) {
        $id = $_POST['updateid'];
        $name = $_POST['Name'];
        $email = $_POST['email'];
        $password = $_POST['pasword'];
        $phone = $_POST['phone'];

        $sql = "UPDATE `crudcontent` SET name='$name', email='$email', password='$password', phone='$phone' WHERE id=$id";
        $result = mysqli_query($conn, $sql);
        
        if($result) {
            echo '<script>window.location.href = window.location.href;</script>';
        } else {
            echo '<script>
                document.addEventListener("DOMContentLoaded", function() {
                    const updateModal = new bootstrap.Modal(document.getElementById("updateUserModal"));
                    updateModal.show();
                    document.getElementById("updateError").textContent = "Error updating user: ' . mysqli_error($conn) . '";
                    document.getElementById("updateError").classList.remove("d-none");
                });
            </script>';
        }
    }
    ?>
</body>
</html>