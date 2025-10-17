<?php
$page_title = "Students - School Management System";
include("../header.php");
include("../config.php");

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE student_id = $id");
    $_SESSION['message'] = "Student deleted successfully!";
    $_SESSION['msg_type'] = "success";
    header("Location: students.php");
    exit();
}

// Get students with class information
$students = $conn->query("
    SELECT s.*, c.class_name, p.first_name as parent_first_name, p.last_name as parent_last_name 
    FROM students s 
    LEFT JOIN classes c ON s.class_id = c.class_id 
    LEFT JOIN parents p ON s.parent_id = p.parent_id 
    ORDER BY s.student_id DESC
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-users me-2"></i>Students Management
    </h1>
    <a href="add_student.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Student
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">All Students</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Parent</th>
                        <th>Admission Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($student = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $student['student_id']; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <?php echo strtoupper(substr($student['first_name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div class="fw-bold"><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></div>
                                    <small class="text-muted"><?php echo $student['gender']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info"><?php echo $student['class_name'] ?: 'Not Assigned'; ?></span>
                        </td>
                        <td><?php echo $student['parent_first_name'] . ' ' . $student['parent_last_name']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($student['admission_date'])); ?></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="view_student.php?id=<?php echo $student['student_id']; ?>" 
                                   class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit_student.php?id=<?php echo $student['student_id']; ?>" 
                                   class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $student['student_id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   data-bs-toggle="tooltip" title="Delete"
                                   onclick="return confirmDelete('Are you sure you want to delete this student?')">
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
