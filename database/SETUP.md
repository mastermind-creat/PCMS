# PCMS Database Setup Guide

## Quick Setup

Follow these steps to set up the database for the Petty Cash Management System:

### Step 1: Start MySQL

```bash
sudo /opt/lampp/lampp startmysql
# or
sudo /opt/lampp/lampp start
```

### Step 2: Access MySQL

```bash
mysql -u root -p
# Press Enter if no password is set
```

### Step 3: Create Database and Import Schema

```sql
-- Create the database
CREATE DATABASE IF NOT EXISTS pcms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Exit MySQL
exit;
```

### Step 4: Import Schema

```bash
mysql -u root -p pcms_db < /opt/lampp/htdocs/PCMS/database/schema.sql
```

### Step 5: Import Sample Data (Optional)

```bash
mysql -u root -p pcms_db < /opt/lampp/htdocs/PCMS/database/seed.sql
```

### Step 6: Verify Installation

```bash
mysql -u root -p
```

```sql
USE pcms_db;
SHOW TABLES;
SELECT * FROM users;
exit;
```

You should see 8 tables and sample users.

## Access the Application

Open your browser and navigate to:
```
http://localhost/PCMS/public
```

## Default Login Credentials

### Administrator
- **Email**: admin@school.ac.ke
- **Password**: password123

### HOD (Finance)
- **Email**: hod.finance@school.ac.ke
- **Password**: password123

### Regular User
- **Email**: james.mwangi@school.ac.ke
- **Password**: password123

## Troubleshooting

### Database Connection Error

If you see a database connection error, check:

1. MySQL is running:
   ```bash
   sudo /opt/lampp/lampp status
   ```

2. Database credentials in `config/database.php`:
   ```php
   private $host = 'localhost';
   private $database = 'pcms_db';
   private $username = 'root';
   private $password = '';
   ```

### Tables Not Created

Re-run the schema:
```bash
mysql -u root -p pcms_db < /opt/lampp/htdocs/PCMS/database/schema.sql
```

### Permission Issues

```bash
chmod -R 755 /opt/lampp/htdocs/PCMS
```

## Manual Database Creation (Alternative)

If the automated import doesn't work, you can manually create the database:

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "New" to create a database
3. Name it `pcms_db`
4. Set collation to `utf8mb4_unicode_ci`
5. Click "SQL" tab
6. Copy and paste the contents of `database/schema.sql`
7. Click "Go"
8. Repeat for `database/seed.sql`

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- Minimum 512MB RAM
- 100MB disk space

## Next Steps

After successful setup:

1. Login with admin credentials
2. Explore the dashboard
3. Create a test request
4. Test the approval workflow (login as HOD)
5. Test disbursement (login as admin)
6. View reports and audit logs

## Support

For issues or questions, refer to the main README.md file.
