<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'School Management System'; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .nav-link {
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 5px;
            margin: 0 2px;
        }
        
        .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            transform: translateY(-1px);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .sidebar {
            min-height: calc(100vh - 56px);
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            color: #6c757d;
            padding: 12px 20px;
            border-radius: 0;
            margin: 0;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
        }
        
        .main-content {
            padding: 20px;
        }
        
        .stats-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-radius: 15px;
        }
        
        .stats-card .card-body {
            padding: 1.5rem;
        }
        
        .stats-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table thead th {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            font-weight: 600;
        }
        
        .alert {
            border: none;
            border-radius: 10px;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        
        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid">
            <a class="navbar-brand" href="/school/dashboard.php">
                <i class="fas fa-graduation-cap me-2"></i>School Management
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/school/dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-users me-1"></i>Students
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/school/students/students.php"><i class="fas fa-list me-2"></i>All Students</a></li>
                            <li><a class="dropdown-item" href="/school/students/add_student.php"><i class="fas fa-plus me-2"></i>Add Student</a></li>
                            <li><a class="dropdown-item" href="/school/students/attendance.php"><i class="fas fa-calendar-check me-2"></i>Attendance</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-friends me-1"></i>Parents
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/school/parents/parents.php"><i class="fas fa-list me-2"></i>All Parents</a></li>
                            <li><a class="dropdown-item" href="/school/parents/add_parent.php"><i class="fas fa-plus me-2"></i>Add Parent</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-chalkboard-teacher me-1"></i>Teachers
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/school/teachers/teachers.php"><i class="fas fa-list me-2"></i>All Teachers</a></li>
                            <li><a class="dropdown-item" href="/school/teachers/add_teacher.php"><i class="fas fa-plus me-2"></i>Add Teacher</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-book me-1"></i>Academic
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/school/classes/classes.php"><i class="fas fa-chalkboard me-2"></i>Classes</a></li>
                            <li><a class="dropdown-item" href="/school/subjects/subjects.php"><i class="fas fa-book-open me-2"></i>Subjects</a></li>
                            <li><a class="dropdown-item" href="/school/exams/exams.php"><i class="fas fa-clipboard-list me-2"></i>Exams</a></li>
                            <li><a class="dropdown-item" href="/school/timetable/timetable.php"><i class="fas fa-calendar-alt me-2"></i>Timetable</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-dollar-sign me-1"></i>Finance
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/school/fees/fees.php"><i class="fas fa-money-bill-wave me-2"></i>Fees</a></li>
                            <li><a class="dropdown-item" href="/school/fees/payments.php"><i class="fas fa-credit-card me-2"></i>Payments</a></li>
                            <li><a class="dropdown-item" href="/school/payroll/payroll.php"><i class="fas fa-money-check me-2"></i>Payroll</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-building me-1"></i>Facilities
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/school/hostel/hostel.php"><i class="fas fa-bed me-2"></i>Hostel</a></li>
                            <li><a class="dropdown-item" href="/school/library/library.php"><i class="fas fa-book me-2"></i>Library</a></li>
                            <li><a class="dropdown-item" href="/school/transport/transport.php"><i class="fas fa-bus me-2"></i>Transport</a></li>
                            <li><a class="dropdown-item" href="/school/transport/buses.php"><i class="fas fa-bus-alt me-2"></i>Buses</a></li>
                            <li><a class="dropdown-item" href="/school/transport/routes.php"><i class="fas fa-route me-2"></i>Routes</a></li>
                        </ul>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?php echo $_SESSION['username']; ?> (<?php echo ucfirst($_SESSION['role']); ?>)
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/school/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="/school/settings.php"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/school/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
</ul>
</div>
</div>
</nav>
    
    <div class="container-fluid">
        <div class="row">
            <?php if ($_SESSION['role'] == 'admin'): ?>
            <div class="col-md-2 sidebar">
                <div class="nav flex-column nav-pills mt-3">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="/school/dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'students') !== false ? 'active' : ''; ?>" href="/school/students/students.php">
                        <i class="fas fa-users me-2"></i>Students
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'teachers') !== false ? 'active' : ''; ?>" href="/school/teachers/teachers.php">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Teachers
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'classes') !== false ? 'active' : ''; ?>" href="/school/classes/classes.php">
                        <i class="fas fa-chalkboard me-2"></i>Classes
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'subjects') !== false ? 'active' : ''; ?>" href="/school/subjects/subjects.php">
                        <i class="fas fa-book-open me-2"></i>Subjects
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'exams') !== false ? 'active' : ''; ?>" href="/school/exams/exams.php">
                        <i class="fas fa-clipboard-list me-2"></i>Exams
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'fees') !== false ? 'active' : ''; ?>" href="/school/fees/fees.php">
                        <i class="fas fa-dollar-sign me-2"></i>Fees
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'hostel') !== false ? 'active' : ''; ?>" href="/school/hostel/hostel.php">
                        <i class="fas fa-bed me-2"></i>Hostel
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'library') !== false ? 'active' : ''; ?>" href="/school/library/library.php">
                        <i class="fas fa-book me-2"></i>Library
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'transport') !== false ? 'active' : ''; ?>" href="/school/transport/transport.php">
                        <i class="fas fa-bus me-2"></i>Transport
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'reports') !== false ? 'active' : ''; ?>" href="/school/reports/reports.php">
                        <i class="fas fa-chart-bar me-2"></i>Reports
                    </a>
                </div>
            </div>
            <div class="col-md-10 main-content">
            <?php else: ?>
            <div class="col-12 main-content">
            <?php endif; ?>
<?php
if(isset($_SESSION['message'])){
                    echo '<div class="alert alert-'.$_SESSION['msg_type'].' alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i>'.$_SESSION['message'].'
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>';
                    unset($_SESSION['message']); 
                    unset($_SESSION['msg_type']);
}
?>
