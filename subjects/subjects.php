<?php
$page_title = "Subjects - School Management System";
include("../header.php");
include("../config.php");

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM subjects WHERE subject_id = $id");
    $_SESSION['message'] = "Subject deleted successfully!";
    $_SESSION['msg_type'] = "success";
    header("Location: subjects.php");
    exit();
}

// Get subjects with class and teacher information
$subjects = $conn->query("
    SELECT s.*, c.class_name, t.first_name as teacher_first_name, t.last_name as teacher_last_name
    FROM subjects s 
    LEFT JOIN classes c ON s.class_id = c.class_id 
    LEFT JOIN teachers t ON s.teacher_id = t.teacher_id 
    ORDER BY s.subject_name
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-book-open me-2"></i>Subjects Management
    </h1>
    <a href="add_subject.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Subject
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">All Subjects</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Subject Name</th>
                        <th>Class</th>
                        <th>Teacher</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($subject = $subjects->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div>
                                    <div class="fw-bold"><?php echo $subject['subject_name']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary"><?php echo $subject['class_name'] ?: 'Not Assigned'; ?></span>
                        </td>
                        <td>
                            <?php if ($subject['teacher_first_name']): ?>
                                <?php echo $subject['teacher_first_name'] . ' ' . $subject['teacher_last_name']; ?>
                            <?php else: ?>
                                <span class="text-muted">Not Assigned</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="edit_subject.php?id=<?php echo $subject['subject_id']; ?>" 
                                   class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $subject['subject_id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   data-bs-toggle="tooltip" title="Delete"
                                   onclick="return confirmDelete('Are you sure you want to delete this subject?')">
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
