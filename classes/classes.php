<?php
$page_title = "Classes - School Management System";
include("../header.php");
include("../config.php");

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM classes WHERE class_id = $id");
    $_SESSION['message'] = "Class deleted successfully!";
    $_SESSION['msg_type'] = "success";
    header("Location: classes.php");
    exit();
}

// Get classes with teacher information
$classes = $conn->query("
    SELECT c.*, t.first_name as teacher_first_name, t.last_name as teacher_last_name,
           (SELECT COUNT(*) FROM students WHERE class_id = c.class_id) as student_count
    FROM classes c 
    LEFT JOIN teachers t ON c.teacher_id = t.teacher_id 
    ORDER BY c.class_name
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-chalkboard me-2"></i>Classes Management
    </h1>
    <a href="add_class.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Class
    </a>
</div>

<div class="row">
    <?php while($class = $classes->fetch_assoc()): ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="card-title text-primary"><?php echo $class['class_name']; ?></h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="view_class.php?id=<?php echo $class['class_id']; ?>">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a></li>
                            <li><a class="dropdown-item" href="edit_class.php?id=<?php echo $class['class_id']; ?>">
                                <i class="fas fa-edit me-2"></i>Edit Class
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="?delete=<?php echo $class['class_id']; ?>" 
                                   onclick="return confirmDelete('Are you sure you want to delete this class?')">
                                <i class="fas fa-trash me-2"></i>Delete
                            </a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-chalkboard-teacher text-success me-2"></i>
                        <span class="text-muted">Class Teacher:</span>
                    </div>
                    <p class="mb-0">
                        <?php if ($class['teacher_first_name']): ?>
                            <?php echo $class['teacher_first_name'] . ' ' . $class['teacher_last_name']; ?>
                        <?php else: ?>
                            <span class="text-muted">Not Assigned</span>
                        <?php endif; ?>
                    </p>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-users text-info me-2"></i>
                        <span class="text-muted">Students:</span>
                    </div>
                    <p class="mb-0">
                        <span class="badge bg-primary fs-6"><?php echo $class['student_count']; ?> students</span>
                    </p>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="view_class.php?id=<?php echo $class['class_id']; ?>" class="btn btn-outline-primary">
                        <i class="fas fa-eye me-2"></i>View Details
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<?php if ($classes->num_rows == 0): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-chalkboard fa-3x text-muted mb-3"></i>
        <h5>No classes found</h5>
        <p class="text-muted">Start by adding your first class.</p>
        <a href="add_class.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add First Class
        </a>
    </div>
</div>
<?php endif; ?>

<?php include("../footer.php"); ?>
