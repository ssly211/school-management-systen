<?php
$page_title = "Add Class - School Management System";
include("../header.php");
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = $conn->real_escape_string($_POST['class_name']);
    $teacher_id = $_POST['teacher_id'] ?: 'NULL';
    
    $sql = "INSERT INTO classes (class_name, teacher_id) VALUES ('$class_name', $teacher_id)";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Class added successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: classes.php");
        exit();
    } else {
        $_SESSION['message'] = "Error adding class: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}

// Get teachers for dropdown
$teachers = $conn->query("SELECT * FROM teachers ORDER BY first_name, last_name");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-plus me-2"></i>Add New Class
    </h1>
    <a href="classes.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Classes
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Class Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="class_name" class="form-label">Class Name *</label>
                            <input type="text" class="form-control" id="class_name" name="class_name" 
                                   placeholder="e.g., Grade 1, Class A, Form 5" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="teacher_id" class="form-label">Class Teacher</label>
                            <select class="form-select" id="teacher_id" name="teacher_id">
                                <option value="">Select Teacher (Optional)</option>
                                <?php while($teacher = $teachers->fetch_assoc()): ?>
                                <option value="<?php echo $teacher['teacher_id']; ?>">
                                    <?php echo $teacher['first_name'] . ' ' . $teacher['last_name']; ?>
                                    <?php if ($teacher['subject_specialization']): ?>
                                        - <?php echo $teacher['subject_specialization']; ?>
                                    <?php endif; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="classes.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Add Class
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Tips</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Class Naming:</strong> Use clear, descriptive names like "Grade 1A", "Form 5 Science", or "Nursery Class".
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Class Teacher:</strong> You can assign a class teacher now or later. This teacher will be responsible for the class.
                </div>
                
                <h6>After creating a class, you can:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Add students to the class</li>
                    <li><i class="fas fa-check text-success me-2"></i>Assign subjects to the class</li>
                    <li><i class="fas fa-check text-success me-2"></i>Create a timetable</li>
                    <li><i class="fas fa-check text-success me-2"></i>Mark attendance</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>