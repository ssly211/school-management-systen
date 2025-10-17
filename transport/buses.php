<?php
$page_title = "Buses - Transport";
include("../header.php");
include("../config.php");

// Delete bus
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM buses WHERE bus_id = $id");
    $_SESSION['message'] = "Bus deleted";
    $_SESSION['msg_type'] = "success";
    header("Location: /school/transport/buses.php");
    exit();
}

$buses = $conn->query("SELECT b.*, s.first_name, s.last_name FROM buses b LEFT JOIN staff s ON b.driver_id = s.staff_id ORDER BY b.bus_id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-bus me-2"></i>Buses</h1>
    <a class="btn btn-primary" href="/school/transport/add_bus.php"><i class="fas fa-plus me-2"></i>Add Bus</a>
 </div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>Bus Number</th>
            <th>Capacity</th>
            <th>Driver</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($buses && $buses->num_rows): while($bus = $buses->fetch_assoc()): ?>
          <tr>
            <td><?php echo $bus['bus_id']; ?></td>
            <td><?php echo htmlspecialchars($bus['bus_number']); ?></td>
            <td><span class="badge bg-info"><?php echo (int)$bus['capacity']; ?></span></td>
            <td><?php echo $bus['first_name'] ? ($bus['first_name'].' '.$bus['last_name']) : 'Unassigned'; ?></td>
            <td>
              <div class="btn-group">
                <a class="btn btn-sm btn-warning" href="/school/transport/edit_bus.php?id=<?php echo $bus['bus_id']; ?>"><i class="fas fa-edit"></i></a>
                <a class="btn btn-sm btn-danger" href="?delete=<?php echo $bus['bus_id']; ?>" onclick="return confirmDelete('Delete this bus?')"><i class="fas fa-trash"></i></a>
              </div>
            </td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="5" class="text-center text-muted">No buses yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include("../footer.php"); ?>


