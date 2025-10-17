<?php
$page_title = "Parents - School Management System";
include("../header.php");
include("../config.php");

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM parents WHERE parent_id = $id");
    $_SESSION['message'] = "Parent deleted successfully!";
    $_SESSION['msg_type'] = "success";
    header("Location: /school/parents/parents.php");
    exit();
}

$parents = $conn->query("SELECT p.*, u.username FROM parents p LEFT JOIN users u ON p.user_id = u.user_id ORDER BY p.parent_id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-user-friends me-2"></i>Parents Management
    </h1>
    <a href="/school/parents/add_parent.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Parent
    </a>
 </div>

<div class="card">
  <div class="card-header">
    <h6 class="m-0 font-weight-bold text-primary">All Parents</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Username</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($parents && $parents->num_rows): while($parent = $parents->fetch_assoc()): ?>
          <tr>
            <td><?php echo $parent['parent_id']; ?></td>
            <td><?php echo $parent['first_name'].' '.$parent['last_name']; ?></td>
            <td><?php echo $parent['phone'] ?: '—'; ?></td>
            <td><?php echo $parent['email'] ?: '—'; ?></td>
            <td><?php echo $parent['username'] ?: '—'; ?></td>
            <td>
              <div class="btn-group">
                <a class="btn btn-sm btn-warning" href="/school/parents/edit_parent.php?id=<?php echo $parent['parent_id']; ?>"><i class="fas fa-edit"></i></a>
                <a class="btn btn-sm btn-danger" href="?delete=<?php echo $parent['parent_id']; ?>" onclick="return confirmDelete('Delete this parent?')"><i class="fas fa-trash"></i></a>
              </div>
            </td>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="6" class="text-center text-muted">No parents found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include("../footer.php"); ?>


