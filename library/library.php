<?php
$page_title = "Library Management - School Management System";
include("../header.php");
include("../config.php");

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM books WHERE book_id = $id");
    $_SESSION['message'] = "Book deleted successfully!";
    $_SESSION['msg_type'] = "success";
    header("Location: library.php");
    exit();
}

// Get books
$books = $conn->query("
    SELECT b.*, 
           (SELECT COUNT(*) FROM book_issues bi WHERE bi.book_id = b.book_id AND bi.return_date IS NULL) as issued_count
    FROM books b 
    ORDER BY b.title
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-book me-2"></i>Library Management
    </h1>
    <a href="add_book.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Book
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Books</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo $books->num_rows; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book stats-icon"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Available Books</div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?php 
                            $available = $conn->query("SELECT COUNT(*) as count FROM books WHERE status = 'Available'")->fetch_assoc()['count'];
                            echo $available;
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle stats-icon"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Issued Books</div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?php 
                            $issued = $conn->query("SELECT COUNT(*) as count FROM books WHERE status = 'Issued'")->fetch_assoc()['count'];
                            echo $issued;
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book-reader stats-icon"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Categories</div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?php 
                            $categories = $conn->query("SELECT COUNT(DISTINCT category) as count FROM books WHERE category IS NOT NULL")->fetch_assoc()['count'];
                            echo $categories;
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">All Books</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($book = $books->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div>
                                    <div class="fw-bold"><?php echo $book['title']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?php echo $book['author'] ?: 'Unknown'; ?></td>
                        <td><?php echo $book['isbn'] ?: 'N/A'; ?></td>
                        <td>
                            <span class="badge bg-secondary"><?php echo $book['category'] ?: 'Uncategorized'; ?></span>
                        </td>
                        <td>
                            <?php
                            $status_class = $book['status'] == 'Available' ? 'success' : 'warning';
                            ?>
                            <span class="badge bg-<?php echo $status_class; ?>"><?php echo $book['status']; ?></span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="view_book.php?id=<?php echo $book['book_id']; ?>" 
                                   class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit_book.php?id=<?php echo $book['book_id']; ?>" 
                                   class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($book['status'] == 'Available'): ?>
                                <a href="issue_book.php?id=<?php echo $book['book_id']; ?>" 
                                   class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="Issue">
                                    <i class="fas fa-hand-holding"></i>
                                </a>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $book['book_id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   data-bs-toggle="tooltip" title="Delete"
                                   onclick="return confirmDelete('Are you sure you want to delete this book?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: bold;
}
</style>

<?php include("../footer.php"); ?>
