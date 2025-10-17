<?php
$page_title = "Hostel Management - School Management System";
include("../header.php");
include("../config.php");

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM hostels WHERE hostel_id = $id");
    $_SESSION['message'] = "Hostel deleted successfully!";
    $_SESSION['msg_type'] = "success";
    header("Location: hostel.php");
    exit();
}

// Get hostels with warden information
$hostels = $conn->query("
    SELECT h.*, t.first_name as warden_first_name, t.last_name as warden_last_name,
           (SELECT COUNT(*) FROM hostel_allocation ha WHERE ha.hostel_id = h.hostel_id) as student_count
    FROM hostels h 
    LEFT JOIN teachers t ON h.warden_id = t.teacher_id 
    ORDER BY h.hostel_name
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-bed me-2"></i>Hostel Management
    </h1>
    <a href="add_hostel.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Hostel
    </a>
</div>

<div class="row">
    <?php while($hostel = $hostels->fetch_assoc()): ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="card-title text-primary"><?php echo $hostel['hostel_name']; ?></h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="view_hostel.php?id=<?php echo $hostel['hostel_id']; ?>">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a></li>
                            <li><a class="dropdown-item" href="edit_hostel.php?id=<?php echo $hostel['hostel_id']; ?>">
                                <i class="fas fa-edit me-2"></i>Edit Hostel
                            </a></li>
                            <li><a class="dropdown-item" href="allocate_student.php?id=<?php echo $hostel['hostel_id']; ?>">
                                <i class="fas fa-user-plus me-2"></i>Allocate Student
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="?delete=<?php echo $hostel['hostel_id']; ?>" 
                                   onclick="return confirmDelete('Are you sure you want to delete this hostel?')">
                                <i class="fas fa-trash me-2"></i>Delete
                            </a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-users text-info me-2"></i>
                        <span class="text-muted">Capacity:</span>
                    </div>
                    <p class="mb-0">
                        <span class="badge bg-primary fs-6"><?php echo $hostel['capacity']; ?> beds</span>
                    </p>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-user-shield text-success me-2"></i>
                        <span class="text-muted">Warden:</span>
                    </div>
                    <p class="mb-0">
                        <?php if ($hostel['warden_first_name']): ?>
                            <?php echo $hostel['warden_first_name'] . ' ' . $hostel['warden_last_name']; ?>
                        <?php else: ?>
                            <span class="text-muted">Not Assigned</span>
                        <?php endif; ?>
                    </p>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-bed text-warning me-2"></i>
                        <span class="text-muted">Occupied:</span>
                    </div>
                    <p class="mb-0">
                        <span class="badge bg-<?php echo $hostel['student_count'] >= $hostel['capacity'] ? 'danger' : 'success'; ?> fs-6">
                            <?php echo $hostel['student_count']; ?>/<?php echo $hostel['capacity']; ?>
                        </span>
                    </p>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="view_hostel.php?id=<?php echo $hostel['hostel_id']; ?>" class="btn btn-outline-primary">
                        <i class="fas fa-eye me-2"></i>View Details
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<?php if ($hostels->num_rows == 0): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-bed fa-3x text-muted mb-3"></i>
        <h5>No hostels found</h5>
        <p class="text-muted">Start by adding your first hostel.</p>
        <a href="add_hostel.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add First Hostel
        </a>
    </div>
</div>
<?php endif; ?>

<?php include("../footer.php"); ?>
