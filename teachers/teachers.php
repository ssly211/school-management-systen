<?php
$page_title = "Teachers - School Management System";
include("../header.php");
include("../config.php");

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM teachers WHERE teacher_id = $id");
    $_SESSION['message'] = "Teacher deleted successfully!";
    $_SESSION['msg_type'] = "success";
    header("Location: teachers.php");
    exit();
}

// Get teachers
$teachers = $conn->query("
    SELECT t.*, u.username 
    FROM teachers t 
    LEFT JOIN users u ON t.user_id = u.user_id 
    ORDER BY t.teacher_id DESC
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-chalkboard-teacher me-2"></i>Teachers Management
    </h1>
    <a href="add_teacher.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Teacher
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">All Teachers</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Hire Date</th>
                        <th>Username</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($teacher = $teachers->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $teacher['teacher_id']; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <?php echo strtoupper(substr($teacher['first_name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div class="fw-bold"><?php echo $teacher['first_name'] . ' ' . $teacher['last_name']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info"><?php echo $teacher['subject_specialization'] ?: 'Not Specified'; ?></span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($teacher['hire_date'])); ?></td>
                        <td><?php echo $teacher['username']; ?></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="view_teacher.php?id=<?php echo $teacher['teacher_id']; ?>" 
                                   class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit_teacher.php?id=<?php echo $teacher['teacher_id']; ?>" 
                                   class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $teacher['teacher_id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   data-bs-toggle="tooltip" title="Delete"
                                   onclick="return confirmDelete('Are you sure you want to delete this teacher?')">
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
