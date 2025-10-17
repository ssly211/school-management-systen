<?php
$page_title = "Edit Parent - School Management System";
include("../header.php");
include("../config.php");

$parent_id = (int)$_GET['id'];
$parent = $conn->query("SELECT * FROM parents WHERE parent_id = $parent_id")->fetch_assoc();
if (!$parent) {
    $_SESSION['message'] = "Parent not found";
    $_SESSION['msg_type'] = "danger";
    header("Location: /school/parents/parents.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name  = $conn->real_escape_string($_POST['last_name']);
    $phone      = $conn->real_escape_string($_POST['phone']);
    $email      = $conn->real_escape_string($_POST['email']);
    $sql = "UPDATE parents SET first_name='$first_name', last_name='$last_name', phone='$phone', email='$email' WHERE parent_id = $parent_id";
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Parent updated";
        $_SESSION['msg_type'] = "success";
        header("Location: /school/parents/parents.php");
        exit();
    } else {
        $_SESSION['message'] = "Error: ".$conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-edit me-2"></i>Edit Parent</h1>
  <a class="btn btn-secondary" href="/school/parents/parents.php"><i class="fas fa-arrow-left me-2"></i>Back</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">First Name *</label>
          <input class="form-control" name="first_name" value="<?php echo $parent['first_name']; ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Last Name *</label>
          <input class="form-control" name="last_name" value="<?php echo $parent['last_name']; ?>" required>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Phone</label>
          <input class="form-control" name="phone" value="<?php echo $parent['phone']; ?>">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" value="<?php echo $parent['email']; ?>">
        </div>
      </div>
      <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a class="btn btn-secondary" href="/school/parents/parents.php">Cancel</a>
        <button class="btn btn-primary" type="submit"><i class="fas fa-save me-2"></i>Update</button>
      </div>
    </form>
  </div>
</div>

<?php include("../footer.php"); ?>


