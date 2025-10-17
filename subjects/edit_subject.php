<?php
$page_title = "Edit Subject - School Management System";
include("../header.php");
include("../config.php");

$subject_id = $_GET['id'];
$subject = $conn->query("SELECT * FROM subjects WHERE subject_id = $subject_id")->fetch_assoc();

if (!$subject) {
    $_SESSION['message'] = "Subject not found!";
    $_SESSION['msg_type'] = "danger";
    header("Location: subjects.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject_name = $conn->real_escape_string($_POST['subject_name']);
    $class_id = $_POST['class_id'] ?: 'NULL';
    $teacher_id = $_POST['teacher_id'] ?: 'NULL';
    
    $sql = "UPDATE subjects SET 
            subject_name = '$subject_name',
            class_id = $class_id,
            teacher_id = $teacher_id
            WHERE subject_id = $subject_id";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Subject updated successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: subjects.php");
        exit();
    } else {
        $_SESSION['message'] = "Error updating subject: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}

// Get classes and teachers for dropdowns
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name");
$teachers = $conn->query("SELECT * FROM teachers ORDER BY first_name, last_name");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-edit me-2"></i>Edit Subject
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
                                   value="<?php echo $subject['subject_name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="class_id" class="form-label">Class</label>
                            <select class="form-select" id="class_id" name="class_id">
                                <option value="">Select Class (Optional)</option>
                                <?php while($class = $classes->fetch_assoc()): ?>
                                <option value="<?php echo $class['class_id']; ?>" 
                                        <?php echo $subject['class_id'] == $class['class_id'] ? 'selected' : ''; ?>>
                                    <?php echo $class['class_name']; ?>
                                </option>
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
                                <option value="<?php echo $teacher['teacher_id']; ?>" 
                                        <?php echo $subject['teacher_id'] == $teacher['teacher_id'] ? 'selected' : ''; ?>>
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
                            <i class="fas fa-save me-2"></i>Update Subject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
