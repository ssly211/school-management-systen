<?php
$page_title = "Add Fee Record - School Management System";
include("../header.php");
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];
    
    $sql = "INSERT INTO fees (student_id, amount, status, due_date) VALUES ($student_id, $amount, '$status', '$due_date')";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Fee record added successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: fees.php");
        exit();
    } else {
        $_SESSION['message'] = "Error adding fee record: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}

// Get students for dropdown
$students = $conn->query("
    SELECT s.*, c.class_name 
    FROM students s 
    LEFT JOIN classes c ON s.class_id = c.class_id 
    ORDER BY s.first_name, s.last_name
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-plus me-2"></i>Add Fee Record
    </h1>
    <a href="fees.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Fees
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Fee Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="student_id" class="form-label">Student *</label>
                            <select class="form-select" id="student_id" name="student_id" required>
                                <option value="">Select Student</option>
                                <?php while($student = $students->fetch_assoc()): ?>
                                <option value="<?php echo $student['student_id']; ?>">
                                    <?php echo $student['first_name'] . ' ' . $student['last_name']; ?>
                                    <?php if ($student['class_name']): ?>
                                        - <?php echo $student['class_name']; ?>
                                    <?php endif; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">Amount *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="amount" name="amount" 
                                       step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Paid">Paid</option>
                                <option value="Unpaid">Unpaid</option>
                                <option value="Partial">Partial</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label">Due Date *</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="fees.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Add Fee Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Fee Status Guide</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-success me-2">Paid</span>
                    <small>Fee has been fully paid</small>
                </div>
                <div class="mb-3">
                    <span class="badge bg-danger me-2">Unpaid</span>
                    <small>Fee has not been paid</small>
                </div>
                <div class="mb-3">
                    <span class="badge bg-warning me-2">Partial</span>
                    <small>Fee has been partially paid</small>
                </div>
                
                <hr>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Tip:</strong> You can create fee records for different purposes like tuition, books, uniforms, etc.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
