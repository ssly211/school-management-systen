<?php
$page_title = "Fees Management - School Management System";
include("../header.php");
include("../config.php");

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM fees WHERE fee_id = $id");
    $_SESSION['message'] = "Fee record deleted successfully!";
    $_SESSION['msg_type'] = "success";
    header("Location: fees.php");
    exit();
}

// Get fees with student information
$fees = $conn->query("
    SELECT f.*, s.first_name, s.last_name, s.student_id, c.class_name
    FROM fees f 
    LEFT JOIN students s ON f.student_id = s.student_id 
    LEFT JOIN classes c ON s.class_id = c.class_id
    ORDER BY f.fee_id DESC
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-dollar-sign me-2"></i>Fees Management
    </h1>
    <a href="add_fee.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Fee Record
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Fees</div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?php 
                            $total_fees = $conn->query("SELECT SUM(amount) as total FROM fees")->fetch_assoc()['total'];
                            echo '$' . number_format($total_fees ?: 0, 2);
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Paid Fees</div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?php 
                            $paid_fees = $conn->query("SELECT SUM(amount) as total FROM fees WHERE status = 'Paid'")->fetch_assoc()['total'];
                            echo '$' . number_format($paid_fees ?: 0, 2);
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Unpaid Fees</div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?php 
                            $unpaid_fees = $conn->query("SELECT SUM(amount) as total FROM fees WHERE status = 'Unpaid'")->fetch_assoc()['total'];
                            echo '$' . number_format($unpaid_fees ?: 0, 2);
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Overdue</div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?php 
                            $overdue = $conn->query("SELECT COUNT(*) as count FROM fees WHERE status = 'Unpaid' AND due_date < CURDATE()")->fetch_assoc()['count'];
                            echo $overdue;
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">All Fee Records</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($fee = $fees->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <?php echo strtoupper(substr($fee['first_name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div class="fw-bold"><?php echo $fee['first_name'] . ' ' . $fee['last_name']; ?></div>
                                    <small class="text-muted">ID: <?php echo $fee['student_id']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info"><?php echo $fee['class_name'] ?: 'Not Assigned'; ?></span>
                        </td>
                        <td>
                            <strong class="text-success">$<?php echo number_format($fee['amount'], 2); ?></strong>
                        </td>
                        <td>
                            <?php
                            $status_class = '';
                            switch($fee['status']) {
                                case 'Paid':
                                    $status_class = 'success';
                                    break;
                                case 'Unpaid':
                                    $status_class = 'danger';
                                    break;
                                case 'Partial':
                                    $status_class = 'warning';
                                    break;
                            }
                            ?>
                            <span class="badge bg-<?php echo $status_class; ?>"><?php echo $fee['status']; ?></span>
                        </td>
                        <td>
                            <?php 
                            $due_date = strtotime($fee['due_date']);
                            $is_overdue = $due_date < time() && $fee['status'] != 'Paid';
                            ?>
                            <span class="<?php echo $is_overdue ? 'text-danger fw-bold' : ''; ?>">
                                <?php echo date('M d, Y', $due_date); ?>
                            </span>
                            <?php if ($is_overdue): ?>
                                <br><small class="text-danger">Overdue</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="edit_fee.php?id=<?php echo $fee['fee_id']; ?>" 
                                   class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $fee['fee_id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   data-bs-toggle="tooltip" title="Delete"
                                   onclick="return confirmDelete('Are you sure you want to delete this fee record?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: bold;
}
</style>

<?php include("../footer.php"); ?>
