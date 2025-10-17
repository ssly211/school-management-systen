<?php
$page_title = "Reports - School Management System";
include("../header.php");
include("../config.php");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-chart-bar me-2"></i>Reports
    </h1>
</div>

<?php
// Simple KPIs
$kpi_students = $conn->query("SELECT COUNT(*) as c FROM students");
$kpi_students = $kpi_students ? (int)$kpi_students->fetch_assoc()['c'] : 0;
$kpi_teachers = $conn->query("SELECT COUNT(*) as c FROM teachers");
$kpi_teachers = $kpi_teachers ? (int)$kpi_teachers->fetch_assoc()['c'] : 0;
$kpi_classes  = $conn->query("SELECT COUNT(*) as c FROM classes");
$kpi_classes  = $kpi_classes ? (int)$kpi_classes->fetch_assoc()['c'] : 0;
$kpi_books    = $conn->query("SELECT COUNT(*) as c FROM books");
$kpi_books    = $kpi_books ? (int)$kpi_books->fetch_assoc()['c'] : 0;

$overdue = $conn->query("SELECT COUNT(*) as c FROM fees WHERE status='Unpaid' AND due_date < CURDATE()");
$overdue = $overdue ? (int)$overdue->fetch_assoc()['c'] : 0;

$attendance_today = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE date = CURDATE() AND status='Present'");
$attendance_today = $attendance_today ? (int)$attendance_today->fetch_assoc()['c'] : 0;
?>

<div class="row mb-4">
  <div class="col-md-2 col-6 mb-3">
    <div class="card stats-card"><div class="card-body text-center">
      <div class="text-uppercase small">Students</div>
      <div class="h4 mb-0"><?php echo $kpi_students; ?></div>
    </div></div>
  </div>
  <div class="col-md-2 col-6 mb-3">
    <div class="card stats-card"><div class="card-body text-center">
      <div class="text-uppercase small">Teachers</div>
      <div class="h4 mb-0"><?php echo $kpi_teachers; ?></div>
    </div></div>
  </div>
  <div class="col-md-2 col-6 mb-3">
    <div class="card stats-card"><div class="card-body text-center">
      <div class="text-uppercase small">Classes</div>
      <div class="h4 mb-0"><?php echo $kpi_classes; ?></div>
    </div></div>
  </div>
  <div class="col-md-2 col-6 mb-3">
    <div class="card stats-card"><div class="card-body text-center">
      <div class="text-uppercase small">Books</div>
      <div class="h4 mb-0"><?php echo $kpi_books; ?></div>
    </div></div>
  </div>
  <div class="col-md-2 col-6 mb-3">
    <div class="card stats-card"><div class="card-body text-center">
      <div class="text-uppercase small">Overdue Fees</div>
      <div class="h4 mb-0"><?php echo $overdue; ?></div>
    </div></div>
  </div>
  <div class="col-md-2 col-6 mb-3">
    <div class="card stats-card"><div class="card-body text-center">
      <div class="text-uppercase small">Present Today</div>
      <div class="h4 mb-0"><?php echo $attendance_today; ?></div>
    </div></div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-table me-2"></i>Recent Fee Records</h6>
  </div>
  <div class="card-body">
    <?php $fees = $conn->query("SELECT f.*, s.first_name, s.last_name FROM fees f LEFT JOIN students s ON s.student_id=f.student_id ORDER BY f.fee_id DESC LIMIT 10"); ?>
    <div class="table-responsive">
      <table class="table table-sm table-bordered">
        <thead><tr><th>Student</th><th>Amount</th><th>Status</th><th>Due Date</th></tr></thead>
        <tbody>
        <?php if ($fees && $fees->num_rows): while($f=$fees->fetch_assoc()): ?>
          <tr>
            <td><?php echo $f['first_name'].' '.$f['last_name']; ?></td>
            <td>$<?php echo number_format($f['amount'],2); ?></td>
            <td><span class="badge bg-<?php echo $f['status']=='Paid'?'success':($f['status']=='Partial'?'warning':'danger'); ?>"><?php echo $f['status']; ?></span></td>
            <td><?php echo date('M d, Y', strtotime($f['due_date'])); ?></td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="4" class="text-center text-muted">No fee records yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include("../footer.php"); ?>


