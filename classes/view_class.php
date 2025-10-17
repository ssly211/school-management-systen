<?php
$page_title = "View Class - School Management System";
include("../header.php");
include("../config.php");

$class_id = $_GET['id'];
$class = $conn->query("
    SELECT c.*, t.first_name as teacher_first_name, t.last_name as teacher_last_name
    FROM classes c 
    LEFT JOIN teachers t ON c.teacher_id = t.teacher_id 
    WHERE c.class_id = $class_id
")->fetch_assoc();

if (!$class) {
    $_SESSION['message'] = "Class not found!";
    $_SESSION['msg_type'] = "danger";
    header("Location: classes.php");
    exit();
}

// Get students in this class
$students = $conn->query("
    SELECT s.*, p.first_name as parent_first_name, p.last_name as parent_last_name
    FROM students s 
    LEFT JOIN parents p ON s.parent_id = p.parent_id
    WHERE s.class_id = $class_id 
    ORDER BY s.first_name, s.last_name
");

// Get subjects for this class
$subjects = $conn->query("
    SELECT s.*, t.first_name as teacher_first_name, t.last_name as teacher_last_name
    FROM subjects s 
    LEFT JOIN teachers t ON s.teacher_id = t.teacher_id
    WHERE s.class_id = $class_id 
    ORDER BY s.subject_name
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-chalkboard me-2"></i>Class Details: <?php echo $class['class_name']; ?>
    </h1>
    <div>
        <a href="edit_class.php?id=<?php echo $class_id; ?>" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit Class
        </a>
        <a href="classes.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Classes
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                    <i class="fas fa-chalkboard fa-2x"></i>
                </div>
                <h4><?php echo $class['class_name']; ?></h4>
                <p class="text-muted">Class ID: <?php echo $class['class_id']; ?></p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Class Teacher</h6>
            </div>
            <div class="card-body">
                <?php if ($class['teacher_first_name']): ?>
                    <p><strong>Name:</strong> <?php echo $class['teacher_first_name'] . ' ' . $class['teacher_last_name']; ?></p>
                <?php else: ?>
                    <p class="text-muted">No class teacher assigned</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Students in this Class (<?php echo $students->num_rows; ?>)</h6>
            </div>
            <div class="card-body">
                <?php if ($students->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Parent</th>
                                <th>Admission Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($student = $students->fetch_assoc()): ?>
                            <tr>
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
                                    <?php if ($student['parent_first_name']): ?>
                                        <?php echo $student['parent_first_name'] . ' ' . $student['parent_last_name']; ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($student['admission_date'])); ?></td>
                                <td>
                                    <a href="../students/view_student.php?id=<?php echo $student['student_id']; ?>" 
                                       class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No students in this class yet.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Subjects for this Class (<?php echo $subjects->num_rows; ?>)</h6>
            </div>
            <div class="card-body">
                <?php if ($subjects->num_rows > 0): ?>
                <div class="row">
                    <?php while($subject = $subjects->fetch_assoc()): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <h6 class="card-title"><?php echo $subject['subject_name']; ?></h6>
                                <p class="card-text">
                                    <small class="text-muted">
                                        Teacher: <?php echo $subject['teacher_first_name'] ? $subject['teacher_first_name'] . ' ' . $subject['teacher_last_name'] : 'Not assigned'; ?>
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <p class="text-muted">No subjects assigned to this class yet.</p>
                <?php endif; ?>
            </div>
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

.avatar-lg {
    width: 120px;
    height: 120px;
    font-size: 3rem;
}
</style>

<?php include("../footer.php"); ?>
