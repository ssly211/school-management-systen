<?php
$page_title = "Add Teacher - School Management System";
include("../header.php");
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $subject_specialization = $conn->real_escape_string($_POST['subject_specialization']);
    $hire_date = $_POST['hire_date'];
    
    // Create user account
    $username = strtolower($first_name . $last_name . rand(100, 999));
    $password = password_hash('teacher123', PASSWORD_DEFAULT);
    
    $user_sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'teacher')";
    if ($conn->query($user_sql)) {
        $user_id = $conn->insert_id;
        
        // Insert teacher
        $teacher_sql = "INSERT INTO teachers (user_id, first_name, last_name, subject_specialization, hire_date) 
                        VALUES ($user_id, '$first_name', '$last_name', '$subject_specialization', '$hire_date')";
        
        if ($conn->query($teacher_sql)) {
            $_SESSION['message'] = "Teacher added successfully! Username: $username, Password: teacher123";
            $_SESSION['msg_type'] = "success";
            header("Location: teachers.php");
            exit();
        } else {
            $_SESSION['message'] = "Error adding teacher: " . $conn->error;
            $_SESSION['msg_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Error creating user account: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-user-plus me-2"></i>Add New Teacher
    </h1>
    <a href="teachers.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Teachers
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Teacher Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name *</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name *</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="subject_specialization" class="form-label">Subject Specialization *</label>
                            <input type="text" class="form-control" id="subject_specialization" name="subject_specialization" 
                                   placeholder="e.g., Mathematics, English, Science" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="hire_date" class="form-label">Hire Date *</label>
                            <input type="date" class="form-control" id="hire_date" name="hire_date" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="teachers.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Add Teacher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Quick Info</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Note:</strong> A user account will be automatically created for the teacher with a default password.
                </div>
                
                <h6>Default Login Credentials:</h6>
                <ul class="list-unstyled">
                    <li><strong>Username:</strong> firstname + lastname + random number</li>
                    <li><strong>Password:</strong> teacher123</li>
                </ul>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Please inform the teacher to change their password after first login.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
