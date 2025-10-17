<?php
$page_title = "Add Exam - School Management System";
include("../header.php");
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exam_name = $conn->real_escape_string($_POST['exam_name']);
    $term = $conn->real_escape_string($_POST['term']);
    $academic_year = $conn->real_escape_string($_POST['academic_year']);
    
    $sql = "INSERT INTO exams (exam_name, term, academic_year) VALUES ('$exam_name', '$term', '$academic_year')";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Exam added successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: exams.php");
        exit();
    } else {
        $_SESSION['message'] = "Error adding exam: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-plus me-2"></i>Add New Exam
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
                                   placeholder="e.g., Mid-term Exam, Final Exam" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="term" class="form-label">Term</label>
                            <select class="form-select" id="term" name="term">
                                <option value="">Select Term</option>
                                <option value="First Term">First Term</option>
                                <option value="Second Term">Second Term</option>
                                <option value="Third Term">Third Term</option>
                                <option value="Semester 1">Semester 1</option>
                                <option value="Semester 2">Semester 2</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="academic_year" class="form-label">Academic Year</label>
                            <input type="text" class="form-control" id="academic_year" name="academic_year" 
                                   placeholder="e.g., 2024-2025" value="<?php echo date('Y') . '-' . (date('Y') + 1); ?>">
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="exams.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Add Exam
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
                    <strong>Exam Naming:</strong> Use clear, descriptive names like "Mid-term Mathematics Exam" or "Final Science Test".
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>After creating an exam, you can:</strong>
                </div>
                
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Schedule exam dates and times</li>
                    <li><i class="fas fa-check text-success me-2"></i>Assign invigilators</li>
                    <li><i class="fas fa-check text-success me-2"></i>Record exam results</li>
                    <li><i class="fas fa-check text-success me-2"></i>Generate reports</li>
                </ul>
                
                <h6>Common Exam Types:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Mid-term Exams</li>
                    <li><i class="fas fa-check text-success me-2"></i>Final Exams</li>
                    <li><i class="fas fa-check text-success me-2"></i>Quizzes</li>
                    <li><i class="fas fa-check text-success me-2"></i>Tests</li>
                    <li><i class="fas fa-check text-success me-2"></i>Assessments</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
