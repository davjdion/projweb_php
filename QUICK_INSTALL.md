# Quick Install Guide - macOS

## Prerequisites

1. Download and install XAMPP for macOS from: https://www.apachefriends.org/download.html
2. Start MySQL in XAMPP Manager

## Installation

Run the automated setup script:

```bash
./setup-all.sh
```

This script will:
1. ✅ Check XAMPP installation
2. ✅ Create symbolic link to XAMPP
3. ✅ Set permissions
4. ✅ Install Composer dependencies
5. ✅ Setup MySQL database
6. ✅ Create tables and insert sample data
7. ✅ Verify Apache is running

## Test Your Application

### Start Apache
1. In XAMPP Manager, click **Start** next to Apache
2. Wait until status shows "Running"

### Access Your Application
Open your browser and go to:
```
http://localhost/projweb_php/public
```

You should see the **ProjWeb Shop** home page.

### Test Login
1. Click **Login** in the navigation menu
2. Use these credentials:
   - **Email:** john.doe@example.com
   - **Password:** password123
3. Click **Login**
4. You should be redirected to the Products page

### Verify Everything Works
- ✅ Home page loads
- ✅ Products page shows 5 items with prices
- ✅ Login works
- ✅ Can add items to cart
- ✅ Can logout

---

## Additional Resources

- **[Manual Installation](docs/MANUAL_INSTALL.md)** - Step-by-step manual setup
- **[Troubleshooting](docs/TROUBLESHOOTING.md)** - Common issues and solutions
- **[Documentation](docs/)** - Complete documentation

---

**That's it! Start shopping! 🛒**

