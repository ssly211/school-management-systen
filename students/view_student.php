<?php
$page_title = "View Student - School Management System";
include("../header.php");
include("../config.php");

$student_id = $_GET['id'];
$student = $conn->query("
    SELECT s.*, c.class_name, p.first_name as parent_first_name, p.last_name as parent_last_name, 
           p.phone as parent_phone, p.email as parent_email, u.username
    FROM students s 
    LEFT JOIN classes c ON s.class_id = c.class_id 
    LEFT JOIN parents p ON s.parent_id = p.parent_id
    LEFT JOIN users u ON s.user_id = u.user_id
    WHERE s.student_id = $student_id
")->fetch_assoc();

if (!$student) {
    $_SESSION['message'] = "Student not found!";
    $_SESSION['msg_type'] = "danger";
    header("Location: students.php");
    exit();
}

// Get attendance records
$attendance = $conn->query("
    SELECT * FROM attendance 
    WHERE student_id = $student_id 
    ORDER BY date DESC 
    LIMIT 10
");

// Get exam results
$results = $conn->query("
    SELECT r.*, s.subject_name, e.exam_name 
    FROM results r
    LEFT JOIN subjects s ON r.subject_id = s.subject_id
    LEFT JOIN exams e ON r.exam_id = e.exam_id
    WHERE r.student_id = $student_id 
    ORDER BY r.result_id DESC 
    LIMIT 10
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-user me-2"></i>Student Details
    </h1>
    <div>
        <a href="edit_student.php?id=<?php echo $student_id; ?>" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit Student
        </a>
        <a href="students.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Students
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                    <i class="fas fa-user fa-3x"></i>
                </div>
                <h4><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></h4>
                <p class="text-muted">Student ID: <?php echo $student['student_id']; ?></p>
                <span class="badge bg-info fs-6"><?php echo $student['class_name'] ?: 'Not Assigned'; ?></span>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Login Information</h6>
            </div>
            <div class="card-body">
                <p><strong>Username:</strong> <?php echo $student['username']; ?></p>
                <p><strong>Role:</strong> Student</p>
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
                        <p><strong>First Name:</strong> <?php echo $student['first_name']; ?></p>
                        <p><strong>Last Name:</strong> <?php echo $student['last_name']; ?></p>
                        <p><strong>Date of Birth:</strong> <?php echo date('M d, Y', strtotime($student['dob'])); ?></p>
                        <p><strong>Gender:</strong> <?php echo $student['gender']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Class:</strong> <?php echo $student['class_name'] ?: 'Not Assigned'; ?></p>
                        <p><strong>Admission Date:</strong> <?php echo date('M d, Y', strtotime($student['admission_date'])); ?></p>
                        <p><strong>Age:</strong> <?php echo date_diff(date_create($student['dob']), date_create('today'))->y; ?> years</p>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($student['parent_first_name']): ?>
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Parent Information</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> <?php echo $student['parent_first_name'] . ' ' . $student['parent_last_name']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $student['parent_phone'] ?: 'Not provided'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Email:</strong> <?php echo $student['parent_email'] ?: 'Not provided'; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Recent Attendance</h6>
            </div>
            <div class="card-body">
                <?php if ($attendance->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($att = $attendance->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($att['date'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $att['status'] == 'Present' ? 'success' : ($att['status'] == 'Late' ? 'warning' : 'danger'); ?>">
                                        <?php echo $att['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No attendance records found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Recent Results</h6>
            </div>
            <div class="card-body">
                <?php if ($results->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Exam</th>
                                <th>Marks</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($result = $results->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $result['subject_name']; ?></td>
                                <td><?php echo $result['exam_name']; ?></td>
                                <td><?php echo $result['marks']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $result['grade'] >= 'A' ? 'success' : ($result['grade'] >= 'B' ? 'info' : ($result['grade'] >= 'C' ? 'warning' : 'danger')); ?>">
                                        <?php echo $result['grade']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No exam results found.</p>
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
