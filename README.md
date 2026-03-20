# PoultryPro - Poultry Farm Management System

A comprehensive web-based poultry farm management system built with PHP, MySQL, and TailwindCSS using the MVC architecture pattern.

## 🚀 Features

### Dashboard Overview
- **Real-time Statistics**: Total birds, egg production, feed stock, expenses, and revenue
- **Quick Actions**: Easy access to add new records
- **Recent Activity**: Track latest farm activities

### Core Management Modules
- **Egg Production Management**: Track daily egg collection with flock association
- **Flocks Management**: Manage different poultry breeds and bird counts
- **Feed Inventory**: Monitor feed stock levels and costs
- **Health Records**: Track vaccinations, treatments, and medical records
- **Employee Management**: Manage farm staff and their details
- **Expenses Tracking**: Categorize and monitor farm expenses
- **Sales Management**: Record and track product sales

## 🛠️ Technology Stack

- **Frontend**: HTML, CSS, TailwindCSS, Font Awesome Icons
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Architecture**: MVC (Model-View-Controller) Pattern
- **Server**: XAMPP (Apache + MySQL)

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- XAMPP or similar local server environment
- Modern web browser

## 🚀 Installation & Setup

### 1. Clone/Download the Project
```bash
# If using git
git clone <repository-url>
# Or download and extract the ZIP file
```

### 2. Set Up XAMPP
1. Install XAMPP on your system
2. Start Apache and MySQL services
3. Place the project folder in `htdocs` directory

### 3. Database Setup
1. Open your browser and navigate to:
   ```
   http://localhost/poultrySysIntern/setup_database.php
   ```
2. This script will automatically:
   - Create the `PoultryFarm` database
   - Create all required tables
   - Insert sample data
   - Create default admin user

### 4. Access the System
1. **Public Home**: `http://localhost/poultrySysIntern/`
2. **Admin Login**: `http://localhost/poultrySysIntern/index.php?page=login`
3. **User Registration**: `http://localhost/poultrySysIntern/index.php?page=register`

### 5. Default Login Credentials
- **Username**: `admin`
- **Password**: `admin123`

### 6. New User Registration
- Users can create new accounts through the registration page
- All passwords are securely hashed using bcrypt
- Username and email uniqueness is enforced

## 🏗️ Project Structure

```
poultrySysIntern/
├── config/
│   └── database.php          # Database configuration
├── controllers/              # Business logic controllers
│   └── UserController.php    # User authentication controller
├── models/                   # Data models
│   ├── User.php
│   ├── EggProduction.php
│   ├── Flock.php
│   ├── Feed.php
│   ├── HealthRecord.php
│   ├── Employee.php
│   ├── Expense.php
│   └── Sale.php
├── views/                    # View templates
│   ├── public/              # Public pages
│   ├── auth/                # Authentication pages
│   ├── dashboard/           # Dashboard layout
│   ├── eggs/                # Egg production views
│   ├── flocks/              # Flock management views
│   ├── feed/                # Feed inventory views
│   ├── health/              # Health records views
│   ├── employees/           # Employee management views
│   ├── expenses/            # Expense tracking views
│   └── sales/               # Sales management views
├── asset/                   # Static assets
│   └── images/
├── index.php                # Main entry point & router
├── setup_database.php       # Database setup script
└── README.md               # This file
```

## 🎨 Design System

The system uses a consistent design system with:
- **Primary Color**: `#4CAF50` (Green) - Represents nature and farming
- **Secondary Color**: `#FFD54F` (Yellow) - Represents eggs and poultry
- **Accent Color**: `#FF9800` (Orange) - Call-to-action buttons
- **Typography**: Clean, readable fonts with proper hierarchy
- **Layout**: Responsive grid system with cards and tables

## 🔐 Security Features

- **Session Management**: Secure user sessions
- **Password Hashing**: Bcrypt password encryption
- **SQL Injection Prevention**: Prepared statements
- **XSS Protection**: HTML escaping
- **Access Control**: Private page protection

## 📱 Responsive Design

- Mobile-first approach
- Responsive tables and forms
- Touch-friendly interface
- Optimized for all screen sizes

## 🚀 Usage Guide

### Adding New Records
1. Navigate to any management module
2. Click the "Add" button
3. Fill in the required information
4. Submit the form

### Editing Records
1. Find the record in the list view
2. Click the "Edit" link
3. Modify the information
4. Save changes

### Deleting Records
1. Find the record in the list view
2. Click the "Delete" button
3. Confirm the deletion

### Dashboard Navigation
- Use the left sidebar to navigate between modules
- Each module shows relevant statistics and data
- Quick action buttons provide easy access to common tasks

## 🔧 Customization

### Adding New Modules
1. Create a new model in `models/` folder
2. Create corresponding views in `views/` folder
3. Add routing logic in `index.php`
4. Update the sidebar navigation

### Modifying Styles
- Edit TailwindCSS classes in the view files
- Custom CSS can be added to the layout files
- Color scheme can be modified in the design system

## 🐛 Troubleshooting

### Common Issues

**Database Connection Error**
- Ensure MySQL service is running in XAMPP
- Check database credentials in `config/database.php`
- Verify database name is `PoultryFarm`

**Page Not Found**
- Check Apache service is running
- Verify file paths and permissions
- Clear browser cache

**Login Issues**
- Ensure database setup script was run
- Check default credentials: admin/admin123
- Verify users table exists

### Error Logs
- Check XAMPP error logs in `xampp/apache/logs/`
- Enable PHP error reporting for debugging

## 📈 Future Enhancements

- **Reporting System**: Advanced analytics and reports
- **Mobile App**: Native mobile application
- **API Integration**: RESTful API for external systems
- **Multi-language Support**: Internationalization
- **Advanced Analytics**: Charts and graphs
- **Export Functionality**: PDF/Excel reports
- **User Roles**: Advanced permission system

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 📞 Support

For support and questions:
- Create an issue in the repository
- Contact the development team
- Check the documentation

---

**PoultryPro** - Making poultry farming management simple and efficient! 🐔🥚
