<?php
$page_title = "Add Subject - School Management System";
include("../header.php");
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject_name = $conn->real_escape_string($_POST['subject_name']);
    $class_id = $_POST['class_id'] ?: 'NULL';
    $teacher_id = $_POST['teacher_id'] ?: 'NULL';
    
    $sql = "INSERT INTO subjects (subject_name, class_id, teacher_id) VALUES ('$subject_name', $class_id, $teacher_id)";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Subject added successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: subjects.php");
        exit();
    } else {
        $_SESSION['message'] = "Error adding subject: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}

// Get classes and teachers for dropdowns
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name");
$teachers = $conn->query("SELECT * FROM teachers ORDER BY first_name, last_name");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-plus me-2"></i>Add New Subject
    </h1>
    <a href="subjects.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Subjects
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Subject Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="subject_name" class="form-label">Subject Name *</label>
                            <input type="text" class="form-control" id="subject_name" name="subject_name" 
                                   placeholder="e.g., Mathematics, English, Science" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="class_id" class="form-label">Class</label>
                            <select class="form-select" id="class_id" name="class_id">
                                <option value="">Select Class (Optional)</option>
                                <?php while($class = $classes->fetch_assoc()): ?>
                                <option value="<?php echo $class['class_id']; ?>"><?php echo $class['class_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="teacher_id" class="form-label">Teacher</label>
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
                        <a href="subjects.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Add Subject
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
                    <strong>Subject Naming:</strong> Use clear, standard subject names like "Mathematics", "English Language", "Physics", etc.
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Assignment:</strong> You can assign subjects to specific classes and teachers, or leave them unassigned for now.
                </div>
                
                <h6>Common Subjects:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Mathematics</li>
                    <li><i class="fas fa-check text-success me-2"></i>English Language</li>
                    <li><i class="fas fa-check text-success me-2"></i>Science</li>
                    <li><i class="fas fa-check text-success me-2"></i>Social Studies</li>
                    <li><i class="fas fa-check text-success me-2"></i>Physical Education</li>
                    <li><i class="fas fa-check text-success me-2"></i>Art & Craft</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
