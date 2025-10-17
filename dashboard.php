<?php
$page_title = "Dashboard - School Management System";
include("header.php");
include("config.php");

// Get statistics
$stats = [];

// Total students
$result = $conn->query("SELECT COUNT(*) as count FROM students");
$stats['students'] = $result ? $result->fetch_assoc()['count'] : 0;

// Total teachers
$result = $conn->query("SELECT COUNT(*) as count FROM teachers");
$stats['teachers'] = $result ? $result->fetch_assoc()['count'] : 0;

// Total classes
$result = $conn->query("SELECT COUNT(*) as count FROM classes");
$stats['classes'] = $result ? $result->fetch_assoc()['count'] : 0;

// Total subjects
$result = $conn->query("SELECT COUNT(*) as count FROM subjects");
$stats['subjects'] = $result ? $result->fetch_assoc()['count'] : 0;

// Recent students
$recent_students = $conn->query("SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.class_id ORDER BY s.student_id DESC LIMIT 5");
if (!$recent_students) $recent_students = $conn->query("SELECT 0 as num_rows");

// Recent announcements
$announcements = $conn->query("SELECT * FROM announcements ORDER BY date_posted DESC LIMIT 3");
if (!$announcements) $announcements = $conn->query("SELECT 0 as num_rows");

// Attendance today
$today = date('Y-m-d');
$attendance_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date = '$today' AND status = 'Present'");
$attendance_count = $attendance_today ? $attendance_today->fetch_assoc()['count'] : 0;
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </h1>
        <p class="text-muted">Welcome back, <?php echo $_SESSION['username']; ?>!</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Students</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo $stats['students']; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users stats-icon"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Teachers</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo $stats['teachers']; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chalkboard-teacher stats-icon"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Classes</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo $stats['classes']; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chalkboard stats-icon"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Attendance Today</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo $attendance_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Students -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-users me-2"></i>Recent Students
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Admission Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($student = $recent_students->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></td>
                                <td><?php echo $student['class_name'] ?: 'Not Assigned'; ?></td>
                                <td><?php echo date('M d, Y', strtotime($student['admission_date'])); ?></td>
                                <td>
                                    <a href="students/view_student.php?id=<?php echo $student['student_id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Announcements -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bullhorn me-2"></i>Recent Announcements
                </h6>
            </div>
            <div class="card-body">
                <?php if($announcements->num_rows > 0): ?>
                    <?php while($announcement = $announcements->fetch_assoc()): ?>
                    <div class="mb-3">
                        <h6 class="text-primary"><?php echo $announcement['title']; ?></h6>
                        <p class="text-muted small"><?php echo substr($announcement['message'], 0, 100) . '...'; ?></p>
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            <?php echo date('M d, Y', strtotime($announcement['date_posted'])); ?>
                        </small>
                    </div>
                    <hr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted">No announcements yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt me-2"></i>Quick Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="students/add_student.php" class="btn btn-primary w-100">
                            <i class="fas fa-user-plus me-2"></i>Add Student
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="teachers/add_teacher.php" class="btn btn-success w-100">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Add Teacher
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="students/attendance.php" class="btn btn-warning w-100">
                            <i class="fas fa-calendar-check me-2"></i>Mark Attendance
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="fees/fees.php" class="btn btn-info w-100">
                            <i class="fas fa-dollar-sign me-2"></i>Manage Fees
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
