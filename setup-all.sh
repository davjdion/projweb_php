#!/bin/bash

# Complete setup script for ProjWeb PHP on macOS
# This script performs all setup steps in one go

echo "=========================================="
echo "ProjWeb PHP - Complete Setup"
echo "=========================================="
echo ""

# Get current directory
PROJECT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"

# Step 1: Check XAMPP installation
echo "Step 1: Checking XAMPP installation..."
if [ ! -d "/Applications/XAMPP" ]; then
    echo "❌ XAMPP not found at /Applications/XAMPP"
    echo ""
    echo "Please install XAMPP first:"
    echo "1. Download from https://www.apachefriends.org/"
    echo "2. Install to /Applications/XAMPP"
    echo "3. Run this script again"
    exit 1
fi
echo "✅ XAMPP found"
echo ""

# Step 2: Check if MySQL is running
echo "Step 2: Checking MySQL status..."
if ! pgrep -x "mysqld" > /dev/null; then
    echo "⚠️  MySQL is not running"
    echo ""
    echo "Please start MySQL:"
    echo "1. Open XAMPP Manager"
    echo "2. Click 'Start' next to MySQL"
    echo "3. Run this script again"
    exit 1
fi
echo "✅ MySQL is running"
echo ""

# Step 3: Create symbolic link
echo "Step 3: Creating symbolic link..."
HTDOCS_DIR="/Applications/XAMPP/xamppfiles/htdocs"
LINK_NAME="projweb_php"

if [ -L "$HTDOCS_DIR/$LINK_NAME" ]; then
    echo "⚠️  Symbolic link already exists"
    read -p "Recreate it? (y/n) " -n 1 -r
    echo ""
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        sudo rm "$HTDOCS_DIR/$LINK_NAME"
        sudo ln -s "$PROJECT_DIR" "$HTDOCS_DIR/$LINK_NAME"
        echo "✅ Symbolic link recreated"
    else
        echo "✅ Using existing link"
    fi
else
    sudo ln -s "$PROJECT_DIR" "$HTDOCS_DIR/$LINK_NAME"
    if [ $? -eq 0 ]; then
        echo "✅ Symbolic link created"
    else
        echo "❌ Failed to create symbolic link"
        exit 1
    fi
fi
echo ""

# Step 4: Set permissions
echo "Step 4: Setting permissions..."
chmod -R 755 "$PROJECT_DIR"
echo "✅ Permissions set"
echo ""

# Step 5: Install Composer dependencies
echo "Step 5: Installing Composer dependencies..."

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo "⚠️  Composer not found. Checking for XAMPP's PHP composer..."

    # Try to use XAMPP's PHP to run composer
    if [ -f "/Applications/XAMPP/xamppfiles/bin/php" ]; then
        # Download composer if not exists
        if [ ! -f "$PROJECT_DIR/composer.phar" ]; then
            echo "Downloading Composer..."
            /Applications/XAMPP/xamppfiles/bin/php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
            /Applications/XAMPP/xamppfiles/bin/php composer-setup.php
            /Applications/XAMPP/xamppfiles/bin/php -r "unlink('composer-setup.php');"
        fi

        echo "Installing dependencies with composer.phar..."
        /Applications/XAMPP/xamppfiles/bin/php composer.phar install --no-dev
    else
        echo "❌ Neither Composer nor XAMPP PHP found"
        echo ""
        echo "Please install Composer:"
        echo "  brew install composer"
        echo "Or visit: https://getcomposer.org/download/"
        exit 1
    fi
else
    echo "Installing dependencies with composer..."
    composer install --no-dev
fi

if [ $? -eq 0 ]; then
    echo "✅ Composer dependencies installed"
else
    echo "❌ Failed to install Composer dependencies"
    exit 1
fi
echo ""

# Step 6: Setup database
echo "Step 6: Setting up MySQL database..."

DB_HOST="localhost"
DB_PORT="3306"
DB_NAME="projweb_php"
DB_USER="root"
DB_PASS=""
MYSQL_PATH="/Applications/XAMPP/xamppfiles/bin/mysql"

# Create database
echo "Creating database '$DB_NAME'..."
$MYSQL_PATH -h $DB_HOST -P $DB_PORT -u $DB_USER -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if [ $? -ne 0 ]; then
    echo "❌ Failed to create database"
    exit 1
fi

# Create tables and insert data
echo "Creating tables..."
$MYSQL_PATH -h $DB_HOST -P $DB_PORT -u $DB_USER $DB_NAME <<'EOF'
CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    age INT NOT NULL,
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    img VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    cnt INT NOT NULL DEFAULT 0,
    unit_price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cart_item (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    cnt INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO user (first_name, last_name, email, password, age, address) VALUES
    ('John', 'Doe', 'john.doe@example.com', 'password123', 30, '123 Main St, Springfield, USA'),
    ('Jane', 'Smith', 'jane.smith@example.com', 'securepass456', 25, '456 Elm St, Metropolis, USA'),
    ('Alice', 'Johnson', 'alice.johnson@example.com', 'mypassword789', 28, '789 Oak St, Gotham, USA')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO product (name, description, img) VALUES
    ('Fender Telecaster', 'A Fender Telecaster guitar', 'img/telecaster.jpg'),
    ('DigiCo Console', 'A DigiCo sound console', 'img/digico_console.jpg'),
    ('Yamaha Mixer', 'A Yamaha mixing console', 'img/yamaha_mixer.jpg'),
    ('Shure Microphone', 'A Shure microphone', 'img/shure_microphone.jpg'),
    ('Roland Keyboard', 'A Roland keyboard', 'img/roland_keyboard.jpg')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO stock (product_id, cnt, unit_price) VALUES
    (1, 10, 999.99),
    (2, 5, 4999.99),
    (3, 8, 1299.99),
    (4, 15, 199.99),
    (5, 12, 799.99)
ON DUPLICATE KEY UPDATE id=id;
EOF

echo "✅ Database created"
echo "✅ Tables created"
echo "✅ Sample data inserted"
echo ""

# Step 7: Check Apache
echo "Step 7: Checking Apache status..."
if ! pgrep -x "httpd" > /dev/null; then
    echo "⚠️  Apache is not running"
    echo ""
    echo "Please start Apache:"
    echo "1. Open XAMPP Manager"
    echo "2. Click 'Start' next to Apache"
else
    echo "✅ Apache is running"
fi
echo ""

# Final summary
echo "=========================================="
echo "Setup Complete! 🎉"
echo "=========================================="
echo ""
echo "Your application is ready at:"
echo "  http://localhost/projweb_php/public"
echo ""
echo "Login credentials:"
echo "  john.doe@example.com / password123"
echo "  jane.smith@example.com / securepass456"
echo "  alice.johnson@example.com / mypassword789"
echo ""
echo "Next steps:"
echo "1. Make sure Apache is running in XAMPP Manager"
echo "2. Open http://localhost/projweb_php/public"
echo "3. Click 'Login' and use the credentials above"
echo ""

