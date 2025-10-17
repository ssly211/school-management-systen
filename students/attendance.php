<?php
$page_title = "Attendance - School Management System";
include("../header.php");
include("../config.php");

// Handle attendance submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $class_id = $_POST['class_id'];
    
    foreach ($_POST['attendance'] as $student_id => $status) {
        // Check if attendance already exists for this date
        $check = $conn->query("SELECT * FROM attendance WHERE student_id = $student_id AND date = '$date'");
        
        if ($check->num_rows > 0) {
            // Update existing attendance
            $conn->query("UPDATE attendance SET status = '$status' WHERE student_id = $student_id AND date = '$date'");
        } else {
            // Insert new attendance
            $conn->query("INSERT INTO attendance (student_id, date, status) VALUES ($student_id, '$date', '$status')");
        }
    }
    
    $_SESSION['message'] = "Attendance marked successfully!";
    $_SESSION['msg_type'] = "success";
    header("Location: attendance.php");
    exit();
}

// Get classes for dropdown
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name");

// Get students for selected class
$students = [];
if (isset($_GET['class_id'])) {
    $class_id = $_GET['class_id'];
    $students = $conn->query("
        SELECT s.*, c.class_name 
        FROM students s 
        LEFT JOIN classes c ON s.class_id = c.class_id 
        WHERE s.class_id = $class_id 
        ORDER BY s.first_name, s.last_name
    ");
}

// Get today's attendance for selected class
$today_attendance = [];
if (isset($_GET['class_id'])) {
    $class_id = $_GET['class_id'];
    $today = date('Y-m-d');
    $result = $conn->query("
        SELECT student_id, status 
        FROM attendance 
        WHERE student_id IN (SELECT student_id FROM students WHERE class_id = $class_id) 
        AND date = '$today'
    ");
    
    while ($row = $result->fetch_assoc()) {
        $today_attendance[$row['student_id']] = $row['status'];
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-calendar-check me-2"></i>Attendance Management
    </h1>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Select Class</h6>
            </div>
            <div class="card-body">
                <form method="GET">
                    <div class="mb-3">
                        <label for="class_id" class="form-label">Class</label>
                        <select class="form-select" id="class_id" name="class_id" onchange="this.form.submit()">
                            <option value="">Select a class</option>
                            <?php while($class = $classes->fetch_assoc()): ?>
                            <option value="<?php echo $class['class_id']; ?>" 
                                    <?php echo (isset($_GET['class_id']) && $_GET['class_id'] == $class['class_id']) ? 'selected' : ''; ?>>
                                <?php echo $class['class_name']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </form>
            </div>
        </div>
        
        <?php if (isset($_GET['class_id'])): ?>
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Attendance Summary</h6>
            </div>
            <div class="card-body">
                <?php
                $total_students = $students->num_rows;
                $present_count = count(array_filter($today_attendance, function($status) { return $status == 'Present'; }));
                $absent_count = count(array_filter($today_attendance, function($status) { return $status == 'Absent'; }));
                $late_count = count(array_filter($today_attendance, function($status) { return $status == 'Late'; }));
                ?>
                <div class="row text-center">
                    <div class="col-4">
                        <div class="text-success">
                            <h4><?php echo $present_count; ?></h4>
                            <small>Present</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-warning">
                            <h4><?php echo $late_count; ?></h4>
                            <small>Late</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-danger">
                            <h4><?php echo $absent_count; ?></h4>
                            <small>Absent</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-8">
        <?php if (isset($_GET['class_id']) && $students->num_rows > 0): ?>
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    Mark Attendance - <?php echo date('M d, Y'); ?>
                </h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="date" value="<?php echo date('Y-m-d'); ?>">
                    <input type="hidden" name="class_id" value="<?php echo $_GET['class_id']; ?>">
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Status</th>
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
                                                <small class="text-muted">ID: <?php echo $student['student_id']; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <input type="radio" class="btn-check" name="attendance[<?php echo $student['student_id']; ?>]" 
                                                   id="present_<?php echo $student['student_id']; ?>" value="Present"
                                                   <?php echo (isset($today_attendance[$student['student_id']]) && $today_attendance[$student['student_id']] == 'Present') ? 'checked' : ''; ?>>
                                            <label class="btn btn-outline-success" for="present_<?php echo $student['student_id']; ?>">Present</label>
                                            
                                            <input type="radio" class="btn-check" name="attendance[<?php echo $student['student_id']; ?>]" 
                                                   id="late_<?php echo $student['student_id']; ?>" value="Late"
                                                   <?php echo (isset($today_attendance[$student['student_id']]) && $today_attendance[$student['student_id']] == 'Late') ? 'checked' : ''; ?>>
                                            <label class="btn btn-outline-warning" for="late_<?php echo $student['student_id']; ?>">Late</label>
                                            
                                            <input type="radio" class="btn-check" name="attendance[<?php echo $student['student_id']; ?>]" 
                                                   id="absent_<?php echo $student['student_id']; ?>" value="Absent"
                                                   <?php echo (isset($today_attendance[$student['student_id']]) && $today_attendance[$student['student_id']] == 'Absent') ? 'checked' : ''; ?>>
                                            <label class="btn btn-outline-danger" for="absent_<?php echo $student['student_id']; ?>">Absent</label>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Attendance
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php elseif (isset($_GET['class_id'])): ?>
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5>No students found in this class</h5>
                <p class="text-muted">Please add students to this class first.</p>
            </div>
        </div>
        <?php else: ?>
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-chalkboard fa-3x text-muted mb-3"></i>
                <h5>Select a class to mark attendance</h5>
                <p class="text-muted">Choose a class from the dropdown to view and mark attendance.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: bold;
}

.btn-check:checked + .btn {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}
</style>

<?php include("../footer.php"); ?>
