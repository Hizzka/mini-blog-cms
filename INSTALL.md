# Installation Guide - Step by Step

This guide will walk you through setting up Mini Blog CMS on your local machine.

## Step 1: Download and Extract

1. Download the project files or clone from GitHub:
   ```bash
   git clone https://github.com/yourusername/mini-blog-cms.git
   ```

2. Extract/move the `mini_blog_cms` folder to your web server directory:
   - **XAMPP (Windows)**: `C:\xampp\htdocs\mini_blog_cms`
   - **XAMPP (Mac)**: `/Applications/XAMPP/htdocs/mini_blog_cms`
   - **WAMP**: `C:\wamp64\www\mini_blog_cms`
   - **MAMP**: `/Applications/MAMP/htdocs/mini_blog_cms`
   - **Linux**: `/var/www/html/mini_blog_cms`

## Step 2: Start Your Server

### For XAMPP:
1. Open XAMPP Control Panel
2. Start **Apache** module
3. Start **MySQL** module
4. Both should show green "Running" status

### For WAMP:
1. Start WAMP
2. Wait for icon to turn green
3. All services should be running

### For MAMP:
1. Open MAMP
2. Click "Start Servers"
3. Apache and MySQL should start

## Step 3: Create the Database

### Method 1: Using phpMyAdmin (Recommended)
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click on the **"Import"** tab
3. Click **"Choose File"** and select `database.sql` from the project folder
4. Click **"Go"** at the bottom
5. You should see "Import has been successfully finished"

### Method 2: Manual Creation
1. Open phpMyAdmin
2. Click **"New"** in the left sidebar
3. Database name: `mini_blog_cms`
4. Collation: `utf8mb4_unicode_ci`
5. Click **"Create"**
6. Click on the new database
7. Go to **"Import"** tab and import `database.sql`

## Step 4: Verify Database Configuration

1. Open `config/config.php` in a text editor
2. Check these settings match your environment:
   ```php
   define('DB_HOST', 'localhost');      // Usually 'localhost'
   define('DB_USER', 'root');           // Default XAMPP/WAMP user
   define('DB_PASS', '');               // Default is empty for XAMPP
   define('DB_NAME', 'mini_blog_cms');
   ```
3. If your MySQL has a password, update `DB_PASS`

## Step 5: Test the Installation

1. Open your browser
2. Go to: `http://localhost/mini_blog_cms`
3. You should see the blog homepage with 2 sample posts

## Step 6: Access Admin Panel

1. Go to: `http://localhost/mini_blog_cms/admin`
2. Login with default credentials:
   - **Username**: `admin`
   - **Password**: `admin123`
3. You should see the admin dashboard

## Step 7: Test Image Uploads

1. In the admin panel, click "Posts" → "New Post"
2. Try uploading a featured image
3. If you get permission errors (Linux/Mac):
   ```bash
   chmod 755 uploads/
   ```

## Troubleshooting

### "Connection refused" or "Can't connect to database"
- ✅ Make sure MySQL is running in XAMPP/WAMP
- ✅ Check database credentials in `config/config.php`
- ✅ Verify database was created successfully

### "404 Not Found" for post URLs
- ✅ Make sure Apache `mod_rewrite` is enabled
- ✅ Check `.htaccess` file exists in root folder
- ✅ For XAMPP, edit `httpd.conf` and enable `mod_rewrite`

### "Permission denied" for uploads
- **Linux/Mac**:
  ```bash
  chmod 755 uploads/
  ```
- **Windows**: Right-click `uploads` folder → Properties → Security → Edit → Allow "Full Control"

### Blank page or PHP errors
- ✅ Check PHP version is 7.4 or higher
- ✅ Enable error reporting in `config/config.php` (for development):
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```

### Page loads but no styling
- ✅ Check `assets` folder exists
- ✅ Verify `SITE_URL` in `config/config.php` is correct

## Next Steps

1. **Change default password**: Go to admin panel → User settings (coming soon)
2. **Delete sample posts**: Admin → Posts → Delete unwanted posts
3. **Add your categories**: Admin → Categories → Add new
4. **Create your first post**: Admin → Posts → New Post
5. **Customize site name**: Edit `SITE_NAME` in `config/config.php`

## Need Help?

- Check the main README.md
- Review the CONTRIBUTING.md
- Open an issue on GitHub
- Contact: your-email@example.com

---

**Congratulations! Your Mini Blog CMS is now running!** 🎉
