<?php
$page_title = "Edit Class - School Management System";
include("../header.php");
include("../config.php");

$class_id = $_GET['id'];
$class = $conn->query("SELECT * FROM classes WHERE class_id = $class_id")->fetch_assoc();

if (!$class) {
    $_SESSION['message'] = "Class not found!";
    $_SESSION['msg_type'] = "danger";
    header("Location: classes.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = $conn->real_escape_string($_POST['class_name']);
    $teacher_id = $_POST['teacher_id'] ?: 'NULL';
    
    $sql = "UPDATE classes SET class_name = '$class_name', teacher_id = $teacher_id WHERE class_id = $class_id";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Class updated successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: classes.php");
        exit();
    } else {
        $_SESSION['message'] = "Error updating class: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}

// Get teachers for dropdown
$teachers = $conn->query("SELECT * FROM teachers ORDER BY first_name, last_name");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-edit me-2"></i>Edit Class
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
                                   value="<?php echo $class['class_name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="teacher_id" class="form-label">Class Teacher</label>
                            <select class="form-select" id="teacher_id" name="teacher_id">
                                <option value="">Select Teacher (Optional)</option>
                                <?php while($teacher = $teachers->fetch_assoc()): ?>
                                <option value="<?php echo $teacher['teacher_id']; ?>" 
                                        <?php echo $class['teacher_id'] == $teacher['teacher_id'] ? 'selected' : ''; ?>>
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
                            <i class="fas fa-save me-2"></i>Update Class
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
