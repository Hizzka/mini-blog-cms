# Mini Blog CMS

A custom-built Content Management System (CMS) for blogging, developed with PHP, MySQL, and Bootstrap. This project demonstrates modern web development practices including OOP architecture, MVC-inspired structure, and responsive design.

![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)
![License](https://img.shields.io/badge/license-MIT-green)

## 🌟 Features

### Content Management
- ✅ **Create, Edit & Delete Posts** - Full CRUD operations for blog posts
- ✅ **Rich Content Support** - HTML content with proper formatting
- ✅ **Featured Images** - Upload and manage post images
- ✅ **Draft & Published Status** - Save posts as drafts before publishing
- ✅ **SEO-Friendly URLs** - Clean slug-based URLs (e.g., `/post/my-article`)
- ✅ **Post Excerpts** - Custom summaries for each post

### Organization
- ✅ **Categories** - Organize posts into categories
- ✅ **Tags** - Add multiple tags to posts for better classification
- ✅ **Post Filtering** - Browse posts by category

### Admin Panel
- ✅ **Secure Authentication** - Login system with password hashing
- ✅ **Dashboard Statistics** - View total posts, published, drafts, and categories
- ✅ **Intuitive Interface** - Clean, responsive admin panel
- ✅ **Quick Actions** - Easy access to create, edit, and delete operations

### Public Blog
- ✅ **Responsive Design** - Mobile-friendly layout
- ✅ **Pagination** - Navigate through posts easily
- ✅ **Recent Posts Sidebar** - Quick access to latest content
- ✅ **Category Sidebar** - Browse by category with post counts
- ✅ **View Counter** - Track post popularity

## 📸 Screenshots

### Admin Dashboard
![Admin Dashboard](screenshots/admin-dashboard.png)
*Clean and intuitive admin interface with statistics*

### Post Editor
![Post Editor](screenshots/post-editor.png)
*Full-featured post editor with categories, tags, and image upload*

### Public Blog
![Public Blog](screenshots/public-blog.png)
*Responsive blog layout with modern design*

### Single Post View
![Single Post](screenshots/single-post.png)
*Clean post reading experience*

## 🚀 Installation

### Prerequisites
- **PHP 7.4+** with PDO extension
- **MySQL 5.7+** or MariaDB
- **Apache** with mod_rewrite enabled (for XAMPP, WAMP, or LAMP)
- **Composer** (optional, for future enhancements)

### Setup Instructions

1. **Clone or Download the Repository**
   ```bash
   git clone https://github.com/yourusername/mini-blog-cms.git
   cd mini-blog-cms
   ```

2. **Move to Web Server Directory**
   - For XAMPP: `C:\xampp\htdocs\mini_blog_cms`
   - For WAMP: `C:\wamp64\www\mini_blog_cms`
   - For Linux: `/var/www/html/mini_blog_cms`

3. **Create the Database**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Import the `database/mini_blog_cms.sql` file
   - This will create the database and populate it with sample data

4. **Configure Database Connection**
   - Open `config/config.php`
   - Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'mini_blog_cms');
   ```

5. **Set Permissions**
   ```bash
   # Make uploads directory writable
   chmod 755 uploads/
   ```

6. **Access the Application**
   - **Public Blog**: `http://localhost/mini_blog_cms`
   - **Admin Panel**: `http://localhost/mini_blog_cms/admin`
   - **Default Admin Login**:
     - Username: `admin`
     - Password: `admin123`

## 📁 Project Structure

```
mini_blog_cms/
├── admin/                      # Admin panel files
│   ├── index.php              # Dashboard
│   ├── login.php              # Admin login
│   ├── logout.php             # Logout handler
│   ├── posts.php              # Posts list
│   ├── post-edit.php          # Create/Edit post
│   ├── post-delete.php        # Delete post handler
│   ├── categories.php         # Manage categories
│   ├── tags.php               # Manage tags
│   ├── header.php             # Admin header template
│   └── footer.php             # Admin footer template
├── assets/                     # Static assets
│   ├── css/
│   │   ├── style.css          # Public blog styles
│   │   └── admin.css          # Admin panel styles
│   └── js/
│       └── admin.js           # Admin panel JavaScript
├── config/                     # Configuration files
│   ├── config.php             # Main configuration
│   └── database.php           # Database connection (Singleton)
├── database/                   # Database files
│   └── mini_blog_cms.sql      # Database schema & sample data
├── includes/                   # Core PHP files
│   ├── classes/               # OOP Classes
│   │   ├── User.php           # User authentication
│   │   ├── Post.php           # Post management
│   │   ├── Category.php       # Category management
│   │   └── Tag.php            # Tag management
│   └── functions.php          # Helper functions
├── post/                       # Single post view
│   └── index.php              # Post detail page
├── public/                     # Public templates
│   ├── header.php             # Public header
│   ├── footer.php             # Public footer
│   └── sidebar.php            # Sidebar widget
├── uploads/                    # Uploaded images
├── .htaccess                   # URL rewriting rules
├── index.php                  # Homepage
└── README.md                  # Documentation
```

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+ (Object-Oriented Programming)
- **Database**: MySQL with PDO (Prepared Statements)
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Server**: Apache with mod_rewrite

## 🎯 Key Features Explained

### OOP Architecture
- **Singleton Pattern** for database connection
- **Class-based structure** for Users, Posts, Categories, and Tags
- **Separation of concerns** with MVC-inspired organization

### Security Features
- Password hashing with `password_hash()` and `password_verify()`
- Prepared statements to prevent SQL injection
- Input sanitization and validation
- Session-based authentication
- CSRF protection ready

### SEO Optimization
- Clean, readable URLs with slugs
- Meta-friendly structure
- Semantic HTML5 markup
- Responsive design for mobile SEO

## 📝 Usage Guide

### Creating a New Post
1. Login to admin panel
2. Click "New Post" button
3. Fill in title, content, excerpt
4. Select category and tags
5. Upload featured image (optional)
6. Choose "Published" or "Draft" status
7. Click "Publish" or "Update"

### Managing Categories
1. Navigate to "Categories" in admin menu
2. Add new category with name and description
3. Edit or delete existing categories
4. Categories show post count

### Managing Tags
1. Navigate to "Tags" in admin menu
2. Add tags for better content organization
3. Assign multiple tags to each post

## 🔧 Configuration Options

Edit `config/config.php` to customize:

```php
// Site settings
define('SITE_NAME', 'Mini Blog CMS');
define('SITE_URL', 'http://localhost/mini_blog_cms');

// Upload settings
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Pagination
define('POSTS_PER_PAGE', 6);
define('ADMIN_POSTS_PER_PAGE', 10);
```

## 🚧 Future Enhancements

- [ ] Comment system
- [ ] Search functionality
- [ ] User roles (admin, editor, author)
- [ ] Post scheduling
- [ ] Rich text editor (TinyMCE/CKEditor)
- [ ] Social media sharing buttons
- [ ] Email notifications
- [ ] RSS feed
- [ ] API endpoints
- [ ] Multi-language support

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 👨‍💻 Author

**Your Name**
- GitHub: [@yourusername](https://github.com/yourusername)
- LinkedIn: [Your Profile](https://linkedin.com/in/yourprofile)
- Portfolio: [yourwebsite.com](https://yourwebsite.com)

## 🙏 Acknowledgments

- Bootstrap team for the excellent CSS framework
- PHP community for best practices and documentation
- Icons by Bootstrap Icons

## 📞 Support

For support, email your-email@example.com or open an issue in the GitHub repository.

---

⭐ **Star this repository if you find it helpful!**

Made with ❤️ and PHP
