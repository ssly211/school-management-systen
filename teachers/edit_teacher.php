<?php
$page_title = "Edit Teacher - School Management System";
include("../header.php");
include("../config.php");

$teacher_id = $_GET['id'];
$teacher = $conn->query("SELECT * FROM teachers WHERE teacher_id = $teacher_id")->fetch_assoc();

if (!$teacher) {
    $_SESSION['message'] = "Teacher not found!";
    $_SESSION['msg_type'] = "danger";
    header("Location: teachers.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $subject_specialization = $conn->real_escape_string($_POST['subject_specialization']);
    $hire_date = $_POST['hire_date'];
    
    $sql = "UPDATE teachers SET 
            first_name = '$first_name',
            last_name = '$last_name',
            subject_specialization = '$subject_specialization',
            hire_date = '$hire_date'
            WHERE teacher_id = $teacher_id";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Teacher updated successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: teachers.php");
        exit();
    } else {
        $_SESSION['message'] = "Error updating teacher: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-edit me-2"></i>Edit Teacher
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
                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                   value="<?php echo $teacher['first_name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name *</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                   value="<?php echo $teacher['last_name']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="subject_specialization" class="form-label">Subject Specialization *</label>
                            <input type="text" class="form-control" id="subject_specialization" name="subject_specialization" 
                                   value="<?php echo $teacher['subject_specialization']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="hire_date" class="form-label">Hire Date *</label>
                            <input type="date" class="form-control" id="hire_date" name="hire_date" 
                                   value="<?php echo $teacher['hire_date']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="teachers.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Teacher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
