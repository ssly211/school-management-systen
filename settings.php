<?php
$page_title = "Settings - School Management System";
include("header.php");
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $school_name = $conn->real_escape_string($_POST['school_name']);
    $school_address = $conn->real_escape_string($_POST['school_address']);
    $school_phone = $conn->real_escape_string($_POST['school_phone']);
    $school_email = $conn->real_escape_string($_POST['school_email']);
    
    // Create settings table if it doesn't exist
    $conn->query("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE,
        setting_value TEXT
    )");
    
    // Insert or update settings
    $settings = [
        'school_name' => $school_name,
        'school_address' => $school_address,
        'school_phone' => $school_phone,
        'school_email' => $school_email
    ];
    
    foreach ($settings as $key => $value) {
        $conn->query("INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value') 
                      ON DUPLICATE KEY UPDATE setting_value = '$value'");
    }
    
    $_SESSION['message'] = "Settings updated successfully!";
    $_SESSION['msg_type'] = "success";
}

// Ensure settings table exists (for first-time visits without POST)
$conn->query("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE,
        setting_value TEXT
    )");

// Get current settings
$settings_result = $conn->query("SELECT * FROM settings");
$settings = [];
if ($settings_result) {
    while ($row = $settings_result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-cog me-2"></i>System Settings
    </h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">School Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="school_name" class="form-label">School Name</label>
                            <input type="text" class="form-control" id="school_name" name="school_name" 
                                   value="<?php echo $settings['school_name'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="school_phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="school_phone" name="school_phone" 
                                   value="<?php echo $settings['school_phone'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="school_email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="school_email" name="school_email" 
                                   value="<?php echo $settings['school_email'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="school_address" class="form-label">Address</label>
                        <textarea class="form-control" id="school_address" name="school_address" rows="3"><?php echo $settings['school_address'] ?? ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">System Information</h6>
            </div>
            <div class="card-body">
                <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                <p><strong>Database:</strong> MySQL</p>
                <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
                <p><strong>System Version:</strong> 1.0.0</p>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
