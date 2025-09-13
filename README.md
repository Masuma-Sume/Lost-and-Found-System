# BRAC University Lost & Found System

A comprehensive web-based lost and found management system designed specifically for BRAC University.

## 📁 Project Structure

```
lostfound/
├── 📄 Core Files
│   ├── index.php              # Main entry point
│   ├── config.php             # Database configuration & helper functions
│   ├── login.php              # User authentication
│   ├── register.php           # User registration
│   └── home.php               # Main dashboard
│
├── 🔍 Search & Discovery
│   ├── search.php             # Basic search functionality
│   ├── advanced_search.php    # Advanced search with filters
│   └── items.php              # Browse all items
│
├── 📝 Item Management
│   ├── report_lost.php        # Report lost items
│   ├── report_found.php       # Report found items
│   ├── view_item.php          # View item details
│   ├── edit_item.php          # Edit item information
│   └── delete_item.php        # Delete items
│
├── 🤝 Claims System
│   ├── claim_item.php         # Claim found items
│   ├── my_claims.php          # User's claims
│   └── mark_returned.php      # Mark items as returned
│
├── 🔔 Notifications
│   ├── notifications.php      # Notification center
│   └── notifications_fixed.php # Fixed notification system
│
├── 👤 User Management
│   ├── profile.php            # User profile
│   ├── my_reports.php         # User's reported items
│   ├── my_items.php           # User's items
│   ├── rewards.php            # Rewards & points
│   └── settings.php           # User settings
│
├── 🎯 Advanced Features
│   ├── simple_ai.php          # AI-powered suggestions
│   ├── hotspots.php           # Location analytics
│   ├── suggest_category.php   # Category suggestions
│   └── suggest_item_names.php # Item name suggestions
│
├── 🔧 Admin Panel
│   ├── admin/                 # Admin-specific files
│   │   ├── admin_home.php     # Admin dashboard
│   │   ├── admin_login.php    # Admin authentication
│   │   ├── admin_users.php    # User management
│   │   ├── admin_review_items.php    # Item approval
│   │   ├── admin_review_claims.php   # Claims review
│   │   └── setup_admin.php    # Admin setup
│   └── admin.php              # Main admin interface
│
├── 🛠️ Setup & Maintenance
│   ├── setup_database.php     # Database setup
│   ├── add_sample_data.php    # Sample data population
│   ├── fix_*.php              # Various fix scripts
│   └── update_*.php           # Update scripts
│
├── 📚 Documentation
│   ├── docs/                  # Documentation files
│   │   ├── database.sql       # Database schema
│   │   ├── *.md              # Markdown documentation
│   │   └── *.sql             # SQL scripts
│   └── README.md              # This file
│
├── 🧪 Testing
│   └── tests/                 # Test and debug files
│       ├── test_*.php         # Test scripts
│       ├── debug_*.php        # Debug utilities
│       └── simple_test.php    # Simple tests
│
├── 🎨 Assets
│   └── assets/                # Static assets
│       ├── *.css              # Stylesheets
│       ├── *.jpg              # Images
│       └── *.png              # Images
│
└── 📁 Uploads
    └── uploads/               # User uploaded files
        └── *.jpg              # User images
```

## 🚀 Quick Start

### 1. Database Setup
```bash
# Run the database setup
http://localhost/lostfound/setup_database.php

# Add sample data (optional)
http://localhost/lostfound/add_sample_data.php
```

### 2. Admin Setup
```bash
# Create admin user
http://localhost/lostfound/admin/setup_admin.php

# Login as admin
http://localhost/lostfound/admin/admin_login.php
```

### 3. User Access
```bash
# Main application
http://localhost/lostfound/

# User registration
http://localhost/lostfound/register.php
```

## 🔑 Default Credentials

- **Admin**: admin@bracu.ac.bd / admin123
- **Sample Users**: usr001@bracu.ac.bd to usr010@bracu.ac.bd / user123

## ✨ Key Features

### For Users
- 🔍 **Search & Filter** - Find lost/found items
- 📝 **Report Items** - Report lost or found items
- 🤝 **Claim System** - Claim found items with verification
- 🔔 **Notifications** - Real-time notifications
- 🏆 **Rewards** - Points and badges system
- 🤖 **AI Assistant** - Smart suggestions

### For Admins
- 👥 **User Management** - Manage user accounts
- ✅ **Item Approval** - Approve/reject reported items
- 🔍 **Claims Review** - Review and manage claims
- 📊 **Analytics** - System statistics and hotspots
- 📈 **Reports** - Generate various reports

## 🛠️ Technical Details

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Security**: CSRF protection, SQL injection prevention
- **Features**: File uploads, email notifications, AI integration

## 📋 System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- GD extension for image processing
- PDO MySQL extension

## 🔧 Configuration

Edit `config.php` to configure:
- Database connection settings
- Email settings
- Security settings
- Application settings

## 📞 Support

For technical support or questions, please contact the system administrator.

---

**BRAC University Lost & Found System** - Making campus life easier, one found item at a time! 🎓
