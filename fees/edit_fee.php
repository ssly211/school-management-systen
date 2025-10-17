<?php
$page_title = "Edit Fee Record - School Management System";
include("../header.php");
include("../config.php");

$fee_id = $_GET['id'];
$fee = $conn->query("SELECT * FROM fees WHERE fee_id = $fee_id")->fetch_assoc();

if (!$fee) {
    $_SESSION['message'] = "Fee record not found!";
    $_SESSION['msg_type'] = "danger";
    header("Location: fees.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];
    
    $sql = "UPDATE fees SET 
            student_id = $student_id,
            amount = $amount,
            status = '$status',
            due_date = '$due_date'
            WHERE fee_id = $fee_id";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Fee record updated successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: fees.php");
        exit();
    } else {
        $_SESSION['message'] = "Error updating fee record: " . $conn->error;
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
        <i class="fas fa-edit me-2"></i>Edit Fee Record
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
                                <option value="<?php echo $student['student_id']; ?>" 
                                        <?php echo $fee['student_id'] == $student['student_id'] ? 'selected' : ''; ?>>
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
                                       step="0.01" min="0" value="<?php echo $fee['amount']; ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Paid" <?php echo $fee['status'] == 'Paid' ? 'selected' : ''; ?>>Paid</option>
                                <option value="Unpaid" <?php echo $fee['status'] == 'Unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                                <option value="Partial" <?php echo $fee['status'] == 'Partial' ? 'selected' : ''; ?>>Partial</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label">Due Date *</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" 
                                   value="<?php echo $fee['due_date']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="fees.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Fee Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
