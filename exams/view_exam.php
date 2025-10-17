<?php
$page_title = "View Exam - School Management System";
include("../header.php");
include("../config.php");

$exam_id = $_GET['id'];
$exam = $conn->query("SELECT * FROM exams WHERE exam_id = $exam_id")->fetch_assoc();

if (!$exam) {
    $_SESSION['message'] = "Exam not found!";
    $_SESSION['msg_type'] = "danger";
    header("Location: exams.php");
    exit();
}

// Get exam schedules
$schedules = $conn->query("
    SELECT es.*, s.subject_name, c.class_name, t.first_name as teacher_first_name, t.last_name as teacher_last_name
    FROM exam_schedule es
    LEFT JOIN subjects s ON es.subject_id = s.subject_id
    LEFT JOIN classes c ON es.class_id = c.class_id
    LEFT JOIN teachers t ON es.invigilator_id = t.teacher_id
    WHERE es.exam_id = $exam_id
    ORDER BY es.date, es.time
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-clipboard-list me-2"></i>Exam Details: <?php echo $exam['exam_name']; ?>
    </h1>
    <div>
        <a href="edit_exam.php?id=<?php echo $exam_id; ?>" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit Exam
        </a>
        <a href="exams.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Exams
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                    <i class="fas fa-clipboard-list fa-2x"></i>
                </div>
                <h4><?php echo $exam['exam_name']; ?></h4>
                <p class="text-muted">Exam ID: <?php echo $exam['exam_id']; ?></p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Exam Information</h6>
            </div>
            <div class="card-body">
                <p><strong>Term:</strong> <?php echo $exam['term'] ?: 'Not specified'; ?></p>
                <p><strong>Academic Year:</strong> <?php echo $exam['academic_year'] ?: 'Not specified'; ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Exam Schedule (<?php echo $schedules->num_rows; ?>)</h6>
            </div>
            <div class="card-body">
                <?php if ($schedules->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Invigilator</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($schedule = $schedules->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-info"><?php echo $schedule['subject_name'] ?: 'Not Assigned'; ?></span>
                                </td>
                                <td><?php echo $schedule['class_name'] ?: 'Not Assigned'; ?></td>
                                <td><?php echo date('M d, Y', strtotime($schedule['date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($schedule['time'])); ?></td>
                                <td>
                                    <?php if ($schedule['teacher_first_name']): ?>
                                        <?php echo $schedule['teacher_first_name'] . ' ' . $schedule['teacher_last_name']; ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not Assigned</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No schedule found for this exam.</p>
                <a href="schedule_exam.php?id=<?php echo $exam_id; ?>" class="btn btn-primary">
                    <i class="fas fa-calendar me-2"></i>Create Schedule
                </a>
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
