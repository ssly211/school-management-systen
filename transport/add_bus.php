<?php
$page_title = "Add Bus - Transport";
include("../header.php");
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bus_number = $conn->real_escape_string($_POST['bus_number']);
    $capacity = (int)$_POST['capacity'];
    $driver_id = $_POST['driver_id'] ? (int)$_POST['driver_id'] : 'NULL';
    $sql = "INSERT INTO buses (bus_number, capacity, driver_id) VALUES ('$bus_number', $capacity, $driver_id)";
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Bus added";
        $_SESSION['msg_type'] = "success";
        header("Location: /school/transport/buses.php");
        exit();
    } else {
        $_SESSION['message'] = "Error: ".$conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}

$drivers = $conn->query("SELECT * FROM staff ORDER BY position, staff_id");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-bus me-2"></i>Add Bus</h1>
    <a class="btn btn-secondary" href="/school/transport/buses.php"><i class="fas fa-arrow-left me-2"></i>Back</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Bus Number *</label>
          <input class="form-control" name="bus_number" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Capacity *</label>
          <input class="form-control" type="number" name="capacity" min="1" required>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Driver</label>
          <select class="form-select" name="driver_id">
            <option value="">Select driver (optional)</option>
            <?php if ($drivers) while($d = $drivers->fetch_assoc()): ?>
              <option value="<?php echo $d['staff_id']; ?>"><?php echo $d['first_name'].' '.$d['last_name'].' - '.$d['position']; ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a class="btn btn-secondary" href="/school/transport/buses.php">Cancel</a>
        <button class="btn btn-primary" type="submit"><i class="fas fa-save me-2"></i>Add Bus</button>
      </div>
    </form>
  </div>
</div>

<?php include("../footer.php"); ?>


