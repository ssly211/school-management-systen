<?php
$page_title = "Routes - Transport";
include("../header.php");
include("../config.php");

$routes = $conn->query("SELECT r.*, b.bus_number FROM bus_routes r LEFT JOIN buses b ON r.bus_id = b.bus_id ORDER BY r.route_id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-route me-2"></i>Routes</h1>
    <a class="btn btn-primary" href="#" disabled><i class="fas fa-plus me-2"></i>Add Route (coming soon)</a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>Route Name</th>
            <th>Bus</th>
            <th>Stops</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($routes && $routes->num_rows): while($r = $routes->fetch_assoc()): ?>
          <tr>
            <td><?php echo $r['route_id']; ?></td>
            <td><?php echo htmlspecialchars($r['route_name']); ?></td>
            <td><?php echo $r['bus_number'] ?: 'Unassigned'; ?></td>
            <td><small class="text-muted"><?php echo $r['stops'] ? substr($r['stops'],0,80).'...' : '—'; ?></small></td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="4" class="text-center text-muted">No routes yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include("../footer.php"); ?>


