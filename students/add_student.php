<?php
$page_title = "Add Student - School Management System";
include("../header.php");
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $class_id = $_POST['class_id'];
    $parent_id = $_POST['parent_id'];
    $admission_date = $_POST['admission_date'];
    
    // Create user account
    $username = strtolower($first_name . $last_name . rand(100, 999));
    $password = password_hash('student123', PASSWORD_DEFAULT);
    
    $user_sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'student')";
    if ($conn->query($user_sql)) {
        $user_id = $conn->insert_id;
        
        // Insert student
        $student_sql = "INSERT INTO students (user_id, first_name, last_name, dob, gender, class_id, parent_id, admission_date) 
                        VALUES ($user_id, '$first_name', '$last_name', '$dob', '$gender', $class_id, $parent_id, '$admission_date')";
        
        if ($conn->query($student_sql)) {
            $_SESSION['message'] = "Student added successfully! Username: $username, Password: student123";
            $_SESSION['msg_type'] = "success";
            header("Location: students.php");
            exit();
        } else {
            $_SESSION['message'] = "Error adding student: " . $conn->error;
            $_SESSION['msg_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Error creating user account: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}

// Get classes and parents for dropdowns
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name");
$parents = $conn->query("SELECT * FROM parents ORDER BY first_name, last_name");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-user-plus me-2"></i>Add New Student
    </h1>
    <a href="students.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Students
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Student Information</h6>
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
                            <label for="dob" class="form-label">Date of Birth *</label>
                            <input type="date" class="form-control" id="dob" name="dob" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender *</label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="class_id" class="form-label">Class *</label>
                            <select class="form-select" id="class_id" name="class_id" required>
                                <option value="">Select Class</option>
                                <?php while($class = $classes->fetch_assoc()): ?>
                                <option value="<?php echo $class['class_id']; ?>"><?php echo $class['class_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="parent_id" class="form-label">Parent</label>
                            <select class="form-select" id="parent_id" name="parent_id">
                                <option value="">Select Parent (Optional)</option>
                                <?php while($parent = $parents->fetch_assoc()): ?>
                                <option value="<?php echo $parent['parent_id']; ?>">
                                    <?php echo $parent['first_name'] . ' ' . $parent['last_name']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="admission_date" class="form-label">Admission Date *</label>
                            <input type="date" class="form-control" id="admission_date" name="admission_date" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="students.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Add Student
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
                    <strong>Note:</strong> A user account will be automatically created for the student with a default password.
                </div>
                
                <h6>Default Login Credentials:</h6>
                <ul class="list-unstyled">
                    <li><strong>Username:</strong> firstname + lastname + random number</li>
                    <li><strong>Password:</strong> student123</li>
                </ul>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Please inform the student to change their password after first login.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
