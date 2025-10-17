<?php
$page_title = "View Teacher - School Management System";
include("../header.php");
include("../config.php");

$teacher_id = $_GET['id'];
$teacher = $conn->query("
    SELECT t.*, u.username 
    FROM teachers t 
    LEFT JOIN users u ON t.user_id = u.user_id 
    WHERE t.teacher_id = $teacher_id
")->fetch_assoc();

if (!$teacher) {
    $_SESSION['message'] = "Teacher not found!";
    $_SESSION['msg_type'] = "danger";
    header("Location: teachers.php");
    exit();
}

// Get classes taught by this teacher
$classes = $conn->query("
    SELECT c.*, (SELECT COUNT(*) FROM students WHERE class_id = c.class_id) as student_count
    FROM classes c 
    WHERE c.teacher_id = $teacher_id
");

// Get subjects taught by this teacher
$subjects = $conn->query("
    SELECT s.*, c.class_name 
    FROM subjects s 
    LEFT JOIN classes c ON s.class_id = c.class_id
    WHERE s.teacher_id = $teacher_id
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-chalkboard-teacher me-2"></i>Teacher Details
    </h1>
    <div>
        <a href="edit_teacher.php?id=<?php echo $teacher_id; ?>" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit Teacher
        </a>
        <a href="teachers.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Teachers
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar-lg bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                    <i class="fas fa-chalkboard-teacher fa-2x"></i>
                </div>
                <h4><?php echo $teacher['first_name'] . ' ' . $teacher['last_name']; ?></h4>
                <p class="text-muted">Teacher ID: <?php echo $teacher['teacher_id']; ?></p>
                <span class="badge bg-info fs-6"><?php echo $teacher['subject_specialization'] ?: 'Not Specified'; ?></span>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Login Information</h6>
            </div>
            <div class="card-body">
                <p><strong>Username:</strong> <?php echo $teacher['username']; ?></p>
                <p><strong>Role:</strong> Teacher</p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Personal Information</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>First Name:</strong> <?php echo $teacher['first_name']; ?></p>
                        <p><strong>Last Name:</strong> <?php echo $teacher['last_name']; ?></p>
                        <p><strong>Specialization:</strong> <?php echo $teacher['subject_specialization'] ?: 'Not Specified'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Hire Date:</strong> <?php echo date('M d, Y', strtotime($teacher['hire_date'])); ?></p>
                        <p><strong>Experience:</strong> <?php echo date_diff(date_create($teacher['hire_date']), date_create('today'))->y; ?> years</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Classes Teaching (<?php echo $classes->num_rows; ?>)</h6>
            </div>
            <div class="card-body">
                <?php if ($classes->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Class Name</th>
                                <th>Students</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($class = $classes->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $class['class_name']; ?></td>
                                <td>
                                    <span class="badge bg-primary"><?php echo $class['student_count']; ?> students</span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No classes assigned yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Subjects Teaching (<?php echo $subjects->num_rows; ?>)</h6>
            </div>
            <div class="card-body">
                <?php if ($subjects->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Class</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($subject = $subjects->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $subject['subject_name']; ?></td>
                                <td><?php echo $subject['class_name'] ?: 'Not Assigned'; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No subjects assigned yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 120px;
    height: 120px;
    font-size: 3rem;
}
</style>

<?php include("../footer.php"); ?>
