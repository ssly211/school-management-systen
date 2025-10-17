<?php
$page_title = "Edit Exam - School Management System";
include("../header.php");
include("../config.php");

$exam_id = $_GET['id'];
$exam = $conn->query("SELECT * FROM exams WHERE exam_id = $exam_id")->fetch_assoc();

if (!$exam) {
    $_SESSION['message'] = "Exam not found!";
    $_SESSION['msg_type'] = "danger";
    header("Location: exams.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exam_name = $conn->real_escape_string($_POST['exam_name']);
    $term = $conn->real_escape_string($_POST['term']);
    $academic_year = $conn->real_escape_string($_POST['academic_year']);
    
    $sql = "UPDATE exams SET 
            exam_name = '$exam_name',
            term = '$term',
            academic_year = '$academic_year'
            WHERE exam_id = $exam_id";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Exam updated successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: exams.php");
        exit();
    } else {
        $_SESSION['message'] = "Error updating exam: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-edit me-2"></i>Edit Exam
    </h1>
    <a href="exams.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Exams
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Exam Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="exam_name" class="form-label">Exam Name *</label>
                            <input type="text" class="form-control" id="exam_name" name="exam_name" 
                                   value="<?php echo $exam['exam_name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="term" class="form-label">Term</label>
                            <select class="form-select" id="term" name="term">
                                <option value="">Select Term</option>
                                <option value="First Term" <?php echo $exam['term'] == 'First Term' ? 'selected' : ''; ?>>First Term</option>
                                <option value="Second Term" <?php echo $exam['term'] == 'Second Term' ? 'selected' : ''; ?>>Second Term</option>
                                <option value="Third Term" <?php echo $exam['term'] == 'Third Term' ? 'selected' : ''; ?>>Third Term</option>
                                <option value="Semester 1" <?php echo $exam['term'] == 'Semester 1' ? 'selected' : ''; ?>>Semester 1</option>
                                <option value="Semester 2" <?php echo $exam['term'] == 'Semester 2' ? 'selected' : ''; ?>>Semester 2</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="academic_year" class="form-label">Academic Year</label>
                            <input type="text" class="form-control" id="academic_year" name="academic_year" 
                                   value="<?php echo $exam['academic_year']; ?>" placeholder="e.g., 2024-2025">
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="exams.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Exam
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
