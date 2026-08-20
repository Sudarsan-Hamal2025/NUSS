# Nepal Unified Government Services (NUSS) - Installation Guide

## Prerequisites
- XAMPP (Apache, MySQL, PHP)
- Web browser

## Setup Instructions

### 1. Database Setup
1. Open XAMPP Control Panel
2. Start Apache and MySQL services
3. Open your browser and go to `http://localhost/phpmyadmin`
4. Create a new database named `nuss_db`
5. Import the schema file located at `/database/schema.sql`

Alternatively, you can run the following command in your terminal:
```bash
mysql -u root -p nuss_db < database/schema.sql
```

### 2. Configuration
The application is pre-configured to work with XAMPP default settings:
- Database Host: localhost
- Database User: root
- Database Password: (empty by default in XAMPP)

If you have a different MySQL setup, update the configuration in `/config/database.php`

### 3. Features Included
- User authentication (registration and login)
- Dark/Light mode toggle
- Government services listing
- Responsive design
- API endpoints for user and service management

### 4. File Structure
- `/api/` - API endpoints
- `/classes/` - PHP classes for business logic
- `/config/` - Configuration files
- `/database/` - Database schema
- `/darkmode/` - Dark mode CSS and JS
- `/includes/` - Utility functions
- `/js/` - Frontend JavaScript
- `/css/` - Additional CSS files

### 5. Testing
Open your browser and go to `http://localhost/nuss`

## Troubleshooting

### Database Connection Issues
- Make sure MySQL is running in XAMPP
- Verify database credentials in `/config/database.php`
- Ensure the database `nuss_db` exists

### API Endpoints Not Working
- Check that `.htaccess` file is present (if using URL rewriting)
- Verify file permissions

### Frontend Issues
- Clear browser cache
- Check browser console for JavaScript errors
- Ensure all CSS and JS files are loading properly