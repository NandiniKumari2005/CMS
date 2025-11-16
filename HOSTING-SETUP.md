# UIT College System - Hosting Setup Guide

## Quick Deployment Steps

### 1. Prepare Your Files
- All PHP files are ready with no syntax errors ✅
- Production configuration is set up ✅
- Assets folder has been corrected (was "assests") ✅
- Test files have been removed ✅

### 2. Database Setup
1. Create a MySQL database on your hosting provider
2. Import the database schema using `schema.sql`
3. Optionally import sample data using `database-export.sql`

### 3. Configuration for Production
Update the database credentials in `config.php` by setting environment variables or directly editing:
```php
// In production, update these values:
define('DB_HOST', 'your_host');
define('DB_USER', 'your_username'); 
define('DB_PASS', 'your_password');
define('DB_NAME', 'your_database_name');
```

### 4. File Upload
Upload all files to your hosting provider's public_html or htdocs directory:
- `/admin/` - Admin panel files
- `/assets/` - Images and static files  
- `/faculty/` - Faculty portal
- `/student/` - Student portal
- `/partials/` - Shared templates
- `/uploads/` - File upload directory (ensure writable permissions)
- `index.php` - Main homepage
- `config.php` - Configuration file
- `.htaccess` - URL rewriting and security rules

### 5. Permissions
Set proper permissions:
- `/uploads/` directory: 755 or 777 (writable)
- All PHP files: 644
- Directories: 755

### 6. Security Notes
- The `.htaccess` file protects sensitive files
- Production mode automatically disables error display
- Database credentials should use environment variables when possible

### 7. Default Admin Account
After database setup, create an admin account by running:
`/admin/seed_admin.php` (then delete this file for security)

## File Structure
```
/
├── admin/              # Admin panel
├── assets/            # Static files (images, etc.)
├── faculty/           # Faculty portal
├── student/           # Student portal  
├── partials/          # Shared templates
├── uploads/           # File uploads (needs write permission)
├── index.php          # Homepage
├── config.php         # Main configuration
├── schema.sql         # Database structure
├── .htaccess          # Server configuration
└── README.md          # Documentation
```

## Testing
1. Visit your domain to see the homepage
2. Test login portals: `/admin/login.php`, `/faculty/login.php`, `/student/login.php`
3. Check database connectivity
4. Verify file upload functionality

Your UIT College System is now ready for hosting! 🚀
