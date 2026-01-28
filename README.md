# Petty Cash Management System (PCMS)

A production-ready, web-based financial management system built with PHP MVC architecture, MySQL, and Tailwind CSS for institutional petty cash tracking and approval workflows.

## Features

- ✅ **Role-Based Access Control**: Admin, HOD (Head of Department), and User roles
- 💰 **Request Management**: Submit, track, and manage petty cash requests
- ✔️ **Approval Workflow**: Multi-level approval system with comments
- 💸 **Disbursement Tracking**: Record and track fund disbursements
- 📊 **Reports & Analytics**: Real-time financial summaries and trends
- 📝 **Audit Trail**: Comprehensive logging of all system activities
- 📱 **Responsive Design**: Works seamlessly on desktop, tablet, and mobile
- 🔒 **Security**: CSRF protection, prepared statements, session management

## Technology Stack

- **Backend**: PHP 7.4+ with MVC architecture
- **Database**: MySQL 5.7+
- **Frontend**: Tailwind CSS 3.x (CDN), Alpine.js
- **Icons**: Font Awesome 6.x
- **Server**: Apache with mod_rewrite

## Installation

### Prerequisites

- **XAMPP** (Windows) or **LAMPP** (Linux) with PHP 7.4+ and MySQL 5.7+
- Apache with `mod_rewrite` enabled
- Web browser (Chrome, Firefox, Safari, Edge)

### Setup Instructions

#### 1. Project Placement
- **Windows**: Copy the project folder to `C:\xampp\htdocs\PCMS`
- **Linux/macOS**: Copy the project folder to `/var/www/html/PCMS` or `/opt/lampp/htdocs/PCMS`

#### 2. Start Services
- Open your XAMPP/LAMPP Control Panel and start **Apache** and **MySQL**.

#### 3. Database Setup
1. Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`).
2. Create a new database named `pcms_db`.
3. Import the schema:
   - Click on the `pcms_db` database.
   - Go to the **Import** tab.
   - Choose the file `database/schema.sql` from the project directory.
   - Click **Import** (or **Go**).
4. (Optional) Import sample data using `database/seed.sql` in the same way.

*Alternatively, using command line:*
```bash
mysql -u root -p -e "CREATE DATABASE pcms_db;"
mysql -u root -p pcms_db < database/schema.sql
# Optional: mysql -u root -p pcms_db < database/seed.sql
```

#### 4. Configuration
Edit `config/database.php` if your MySQL credentials differ:
```php
private $host = '127.0.0.1'; // Recommended for Windows
private $database = 'pcms_db';
private $username = 'root';
private $password = '';
```

#### 5. Permissions (Linux/macOS only)
```bash
sudo chmod -R 755 /opt/lampp/htdocs/PCMS
```

#### 6. Access the Application
Open your browser and navigate to:
```
http://localhost/PCMS/public
```

## Default Credentials

### Administrator
- **Email**: admin@school.ac.ke
- **Password**: password123
- **Role**: Full system access

### HOD (Head of Department)
- **Email**: hod.finance@school.ac.ke
- **Password**: password123
- **Role**: Approve/reject requests for Finance department

### Regular User
- **Email**: james.mwangi@school.ac.ke
- **Password**: password123
- **Role**: Submit and track requests

## User Roles & Permissions

### Admin (Principal/Bursar)
- View all requests across departments
- Disburse approved funds
- View all reports and analytics
- Access audit logs
- Manage petty cash balance

### HOD (Head of Department)
- View department requests
- Approve/reject requests for their department
- View department reports
- Track approval history

### User (Staff)
- Submit petty cash requests
- View own request history
- Track request status
- Cancel pending requests

## Project Structure

```
PCMS/
├── config/              # Configuration files
│   ├── app.php         # Application settings
│   └── database.php    # Database connection
├── core/               # Core MVC classes
│   ├── Controller.php  # Base controller
│   ├── Model.php       # Base model
│   └── Router.php      # Routing system
├── controllers/        # Application controllers
├── models/             # Data models
├── views/              # View templates
│   ├── layouts/        # Layout templates
│   ├── components/     # Reusable components
│   ├── auth/           # Authentication views
│   ├── dashboard/      # Dashboard views
│   ├── requests/       # Request management views
│   ├── approvals/      # Approval views
│   ├── disbursements/  # Disbursement views
│   ├── reports/        # Report views
│   └── audit/          # Audit log views
├── middleware/         # Middleware classes
├── helpers/            # Helper functions
├── public/             # Public assets
│   ├── css/           # Stylesheets
│   ├── js/            # JavaScript files
│   └── index.php      # Application entry point
└── database/           # Database files
    ├── schema.sql     # Database schema
    └── seed.sql       # Sample data
```

## Usage Guide

### Submitting a Request

1. Login with your credentials
2. Click "New Request" or navigate to Requests → Create
3. Fill in the required details:
   - Amount
   - Category (Office Supplies, Travel, etc.)
   - Department
   - Request Date
   - Purpose/Description
4. Click "Submit Request"
5. Track status in "My Requests"

### Approving Requests (HOD)

1. Login as HOD
2. Navigate to "Approval Queue"
3. Review pending requests for your department
4. Click "Approve" or "Reject"
5. Add comments (required for rejection)
6. View approval history in "Approval History"

### Disbursing Funds (Admin)

1. Login as Admin
2. Navigate to "Pending Disbursements"
3. Review approved requests
4. Click "Disburse"
5. Enter disbursement details:
   - Disbursement date
   - Payment method (Cash/Cheque/Bank Transfer)
   - Reference number
   - Notes
6. Confirm disbursement
7. View all disbursements in "Disbursements"

### Viewing Reports

1. Navigate to "Reports & Analytics"
2. Select date range
3. View:
   - Summary statistics
   - Category breakdown
   - Department comparison
   - Recent transactions
4. Use filters for detailed analysis

## Security Features

- **Password Hashing**: Bcrypt encryption for all passwords
- **CSRF Protection**: Token-based protection on all forms
- **SQL Injection Prevention**: Prepared statements for all queries
- **XSS Protection**: Input sanitization and output escaping
- **Session Management**: Automatic timeout after 30 minutes of inactivity
- **Role-Based Access**: Strict permission checking on all routes
- **Audit Logging**: All critical actions are logged with IP tracking

## Customization

### Changing Currency

Edit `config/app.php`:
```php
define('CURRENCY_SYMBOL', 'KES');
define('CURRENCY_CODE', 'KES');
```

### Adjusting Session Timeout

Edit `config/app.php`:
```php
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds
```

### Adding Categories/Departments

Use the database directly or create admin interfaces:
```sql
INSERT INTO categories (name, description) VALUES ('New Category', 'Description');
INSERT INTO departments (name, description) VALUES ('New Department', 'Description');
```

## Troubleshooting

### Database Connection Error
- Verify MySQL is running: `sudo /opt/lampp/lampp status`
- Check credentials in `config/database.php`
- Ensure database `pcms_db` exists

### Page Not Found (404)
- Verify mod_rewrite is enabled
- Check `.htaccess` files are present
- Ensure you're accessing via `/PCMS/public`

### Permission Denied
- Check file permissions: `chmod -R 755 /opt/lampp/htdocs/PCMS`
- Verify Apache has read access

### Session Issues
- Clear browser cookies
- Check PHP session configuration
- Verify session directory is writable

## Support & Maintenance

### Backup Database
```bash
mysqldump -u root -p pcms_db > backup_$(date +%Y%m%d).sql
```

### Update Balance
```sql
UPDATE petty_cash_balance 
SET total_allocation = 200000.00, 
    current_balance = 200000.00 - total_disbursed 
WHERE id = 1;
```

### View Audit Logs
Login as Admin → Navigate to "Audit Logs"

## License

This project is developed for institutional use. Modify and distribute as needed.

## Version

**Version**: 1.0.0  
**Last Updated**: January 2026
