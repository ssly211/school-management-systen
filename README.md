# School Management System

A comprehensive web-based school management system built with PHP and MySQL. This system provides complete management of students, teachers, classes, subjects, fees, exams, and more.

## Features

### 🎓 Student Management
- Add, edit, and delete student records
- Student profile management
- Class assignment
- Parent information linking
- Attendance tracking

### 👨‍🏫 Teacher Management
- Teacher profile management
- Subject specialization
- Class teacher assignment
- User account creation

### 📚 Academic Management
- Class management
- Subject management
- Exam scheduling
- Result recording
- Timetable management

### 💰 Financial Management
- Fee structure management
- Payment tracking
- Financial reports
- Overdue fee alerts

### 🏠 Facilities Management
- Hostel management
- Library management
- Transport management

### 📊 Reports & Analytics
- Dashboard with statistics
- Attendance reports
- Financial reports
- Student performance reports

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Web browser

### Setup Instructions

1. **Download/Clone the project**
   ```bash
   git clone <repository-url>
   cd school-management-system
   ```

2. **Database Setup**
   - Create a MySQL database named `school_management`
   - Import the database schema:
     ```sql
     mysql -u root -p school_management < school_system.sql
     ```

3. **Configuration**
   - Update `config.php` with your database credentials:
     ```php
     $servername = "localhost";
     $username   = "your_username";
     $password   = "your_password";
     $dbname     = "school_management";
     ```

4. **Initialize the System**
   - Run the setup script: `http://your-domain/setup.php`
   - This will create sample data and default admin account

5. **Access the System**
   - Go to: `http://your-domain/login.php`
   - Default admin login:
     - Username: `admin`
     - Password: `admin123`

## Default Login Credentials

### Admin Account
- **Username:** admin
- **Password:** admin123

### Sample Data
The setup script creates sample data including:
- Sample classes (Grade 1A-6B)
- Sample subjects (Mathematics, English, Science, etc.)
- Sample students and teachers
- Sample fee records
- Sample exams and announcements

## User Roles

### Admin
- Full system access
- User management
- System settings
- All modules access

### Teacher
- Student management
- Attendance marking
- Grade recording
- Class management

### Student
- View own profile
- View attendance
- View results
- View announcements

### Parent
- View child's information
- View attendance
- View results
- View fees

## System Modules

### 1. Dashboard
- System overview
- Statistics and charts
- Quick actions
- Recent activities

### 2. Student Management
- Student registration
- Profile management
- Class assignment
- Attendance tracking

### 3. Teacher Management
- Teacher registration
- Subject assignment
- Class teacher assignment

### 4. Academic Management
- Class management
- Subject management
- Exam scheduling
- Result management

### 5. Financial Management
- Fee structure
- Payment tracking
- Financial reports

### 6. Facilities
- Hostel management
- Library management
- Transport management

## File Structure

```
school-management-system/
├── assets/                 # Static assets
├── classes/               # Class management
├── exams/                 # Exam management
├── fees/                  # Fee management
├── hostel/                # Hostel management
├── library/               # Library management
├── students/              # Student management
├── subjects/              # Subject management
├── teachers/              # Teacher management
├── config.php             # Database configuration
├── login.php              # Login page
├── dashboard.php           # Main dashboard
├── header.php             # Header template
├── footer.php             # Footer template
├── setup.php              # Database setup
├── school_system.sql      # Database schema
└── README.md              # This file
```

## Security Features

- Password hashing
- Session management
- SQL injection prevention
- XSS protection
- Role-based access control

## Customization

### Adding New Modules
1. Create a new directory for your module
2. Add navigation links in `header.php`
3. Create CRUD operations for your module
4. Follow the existing code structure

### Styling
- The system uses Bootstrap 5 for responsive design
- Custom CSS is included in `header.php`
- Modify the CSS variables for color scheme changes

### Database Schema
- All tables are defined in `school_system.sql`
- Use proper foreign key relationships
- Follow naming conventions

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `config.php`
   - Ensure MySQL service is running
   - Verify database exists

2. **Permission Denied**
   - Check file permissions
   - Ensure web server has read/write access

3. **Session Issues**
   - Check PHP session configuration
   - Ensure session directory is writable

4. **Login Issues**
   - Verify user exists in database
   - Check password hashing
   - Clear browser cache

## Support

For support and questions:
- Check the documentation
- Review the code comments
- Test with sample data first

## License

This project is open source and available under the MIT License.

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## Version History

- **v1.0.0** - Initial release with core functionality
  - Student management
  - Teacher management
  - Class and subject management
  - Fee management
  - Exam management
  - Dashboard and reports

---

**Note:** This is a basic school management system. For production use, consider adding more security features, backup systems, and additional modules based on your specific requirements.
