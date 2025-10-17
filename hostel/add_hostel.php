<?php
$page_title = "Add Hostel - School Management System";
include("../header.php");
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hostel_name = $conn->real_escape_string($_POST['hostel_name']);
    $capacity = $_POST['capacity'];
    $warden_id = $_POST['warden_id'] ?: 'NULL';
    
    $sql = "INSERT INTO hostels (hostel_name, capacity, warden_id) VALUES ('$hostel_name', $capacity, $warden_id)";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Hostel added successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: hostel.php");
        exit();
    } else {
        $_SESSION['message'] = "Error adding hostel: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}

// Get teachers for warden dropdown
$teachers = $conn->query("SELECT * FROM teachers ORDER BY first_name, last_name");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-plus me-2"></i>Add New Hostel
    </h1>
    <a href="hostel.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Hostels
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Hostel Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="hostel_name" class="form-label">Hostel Name *</label>
                            <input type="text" class="form-control" id="hostel_name" name="hostel_name" 
                                   placeholder="e.g., Boys Hostel A, Girls Hostel B" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="capacity" class="form-label">Capacity *</label>
                            <input type="number" class="form-control" id="capacity" name="capacity" 
                                   min="1" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="warden_id" class="form-label">Warden</label>
                            <select class="form-select" id="warden_id" name="warden_id">
                                <option value="">Select Warden (Optional)</option>
                                <?php while($teacher = $teachers->fetch_assoc()): ?>
                                <option value="<?php echo $teacher['teacher_id']; ?>">
                                    <?php echo $teacher['first_name'] . ' ' . $teacher['last_name']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="hostel.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Add Hostel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Tips</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Hostel Naming:</strong> Use clear names like "Boys Hostel A", "Girls Hostel B", or "International Students Hostel".
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>After creating a hostel, you can:</strong>
                </div>
                
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Allocate students to rooms</li>
                    <li><i class="fas fa-check text-success me-2"></i>Assign wardens</li>
                    <li><i class="fas fa-check text-success me-2"></i>Track occupancy</li>
                    <li><i class="fas fa-check text-success me-2"></i>Manage room assignments</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
