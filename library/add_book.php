<?php
$page_title = "Add Book - School Management System";
include("../header.php");
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $isbn = $conn->real_escape_string($_POST['isbn']);
    $category = $conn->real_escape_string($_POST['category']);
    
    $sql = "INSERT INTO books (title, author, isbn, category, status) VALUES ('$title', '$author', '$isbn', '$category', 'Available')";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Book added successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: library.php");
        exit();
    } else {
        $_SESSION['message'] = "Error adding book: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-plus me-2"></i>Add New Book
    </h1>
    <a href="library.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Library
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Book Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Book Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   placeholder="e.g., Introduction to Mathematics" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author *</label>
                            <input type="text" class="form-control" id="author" name="author" 
                                   placeholder="e.g., John Smith" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" 
                                   placeholder="e.g., 978-0-123456-78-9">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Select Category</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="Science">Science</option>
                                <option value="Literature">Literature</option>
                                <option value="History">History</option>
                                <option value="Geography">Geography</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Reference">Reference</option>
                                <option value="Fiction">Fiction</option>
                                <option value="Non-Fiction">Non-Fiction</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="library.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Add Book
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
                    <strong>Book Information:</strong> Fill in as much information as possible for better organization.
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>After adding a book, you can:</strong>
                </div>
                
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Issue it to students</li>
                    <li><i class="fas fa-check text-success me-2"></i>Track its status</li>
                    <li><i class="fas fa-check text-success me-2"></i>View borrowing history</li>
                    <li><i class="fas fa-check text-success me-2"></i>Manage returns</li>
                </ul>
                
                <h6>Common Categories:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Mathematics</li>
                    <li><i class="fas fa-check text-success me-2"></i>Science</li>
                    <li><i class="fas fa-check text-success me-2"></i>Literature</li>
                    <li><i class="fas fa-check text-success me-2"></i>History</li>
                    <li><i class="fas fa-check text-success me-2"></i>Reference</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
