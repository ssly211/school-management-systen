<?php
include("config.php");

// Check if database exists, if not create it
$conn->query("CREATE DATABASE IF NOT EXISTS school_management");
$conn->select_db("school_management");

// Read and execute the SQL file
$sql = file_get_contents('school_system.sql');
$statements = explode(';', $sql);

foreach ($statements as $statement) {
    $statement = trim($statement);
    if (!empty($statement)) {
        $conn->query($statement);
    }
}

// Insert default admin user
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("INSERT IGNORE INTO users (username, password, role) VALUES ('admin', '$admin_password', 'admin')");

// Insert sample data
$conn->query("INSERT IGNORE INTO classes (class_name) VALUES 
    ('Grade 1A'), ('Grade 1B'), ('Grade 2A'), ('Grade 2B'), 
    ('Grade 3A'), ('Grade 3B'), ('Grade 4A'), ('Grade 4B'),
    ('Grade 5A'), ('Grade 5B'), ('Grade 6A'), ('Grade 6B')");

$conn->query("INSERT IGNORE INTO subjects (subject_name) VALUES 
    ('Mathematics'), ('English Language'), ('Science'), ('Social Studies'),
    ('Physical Education'), ('Art & Craft'), ('Music'), ('Computer Studies')");

$conn->query("INSERT IGNORE INTO parents (first_name, last_name, phone, email) VALUES 
    ('John', 'Doe', '123-456-7890', 'john.doe@email.com'),
    ('Jane', 'Smith', '123-456-7891', 'jane.smith@email.com'),
    ('Mike', 'Johnson', '123-456-7892', 'mike.johnson@email.com')");

// Insert sample students
$conn->query("INSERT IGNORE INTO students (first_name, last_name, dob, gender, class_id, parent_id, admission_date) VALUES 
    ('Alice', 'Johnson', '2015-03-15', 'Female', 1, 1, '2024-01-15'),
    ('Bob', 'Smith', '2015-07-22', 'Male', 1, 2, '2024-01-15'),
    ('Charlie', 'Brown', '2014-11-08', 'Male', 2, 3, '2024-01-15'),
    ('Diana', 'Wilson', '2014-05-30', 'Female', 2, 1, '2024-01-15')");

// Insert sample teachers
$conn->query("INSERT IGNORE INTO teachers (first_name, last_name, subject_specialization, hire_date) VALUES 
    ('Sarah', 'Williams', 'Mathematics', '2023-09-01'),
    ('David', 'Brown', 'English Language', '2023-09-01'),
    ('Lisa', 'Davis', 'Science', '2023-09-01'),
    ('Tom', 'Miller', 'Physical Education', '2023-09-01')");

// Insert sample fees
$conn->query("INSERT IGNORE INTO fees (student_id, amount, status, due_date) VALUES 
    (1, 500.00, 'Paid', '2024-02-01'),
    (2, 500.00, 'Unpaid', '2024-02-01'),
    (3, 500.00, 'Partial', '2024-02-01'),
    (4, 500.00, 'Paid', '2024-02-01')");

// Insert sample exams
$conn->query("INSERT IGNORE INTO exams (exam_name, term, academic_year) VALUES 
    ('Mid-term Exam', 'First Term', '2024-2025'),
    ('Final Exam', 'First Term', '2024-2025'),
    ('Quiz 1', 'First Term', '2024-2025')");

// Insert sample announcements
$conn->query("INSERT IGNORE INTO announcements (title, message, posted_by) VALUES 
    ('Welcome to New Academic Year', 'Welcome all students and parents to the new academic year 2024-2025. We look forward to a successful year ahead.', 1),
    ('Parent-Teacher Meeting', 'Parent-teacher meeting will be held on March 15, 2024. Please contact the school office to schedule your appointment.', 1),
    ('Sports Day Announcement', 'Annual Sports Day will be held on April 20, 2024. All students are encouraged to participate.', 1)");

echo "Database setup completed successfully!<br>";
echo "Default admin login: admin / admin123<br>";
echo "<a href='login.php'>Go to Login</a>";
?>
