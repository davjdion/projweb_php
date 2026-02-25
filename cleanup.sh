#!/bin/bash

# Cleanup script for ProjWeb PHP
# This script removes all installed components to allow fresh installation testing

echo "=========================================="
echo "ProjWeb PHP - Cleanup Script"
echo "=========================================="
echo ""
echo "⚠️  WARNING: This will remove:"
echo "  - Database 'projweb_php'"
echo "  - vendor/ folder"
echo "  - composer.phar file"
echo "  - Symbolic link in XAMPP"
echo ""
read -p "Are you sure you want to continue? (y/n) " -n 1 -r
echo ""

if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    echo "Cleanup cancelled."
    exit 0
fi

echo ""
echo "Starting cleanup..."
echo ""

# Step 1: Drop database
echo "Step 1: Dropping database 'projweb_php'..."
if command -v /Applications/XAMPP/xamppfiles/bin/mysql &> /dev/null; then
    /Applications/XAMPP/xamppfiles/bin/mysql -u root -e "DROP DATABASE IF EXISTS projweb_php;" 2>/dev/null
    if [ $? -eq 0 ]; then
        echo "✅ Database dropped"
    else
        echo "⚠️  Could not drop database (might not exist or MySQL not running)"
    fi
else
    echo "⚠️  MySQL not found, skipping database cleanup"
fi
echo ""

# Step 2: Remove vendor folder
echo "Step 2: Removing vendor folder..."
if [ -d "vendor" ]; then
    rm -rf vendor
    echo "✅ vendor/ folder removed"
else
    echo "✅ vendor/ folder already removed"
fi
echo ""

# Step 3: Remove composer files
echo "Step 3: Removing composer.phar and setup files..."
REMOVED_FILES=0
if [ -f "composer.phar" ]; then
    rm -f composer.phar
    echo "✅ composer.phar removed"
    REMOVED_FILES=1
fi
if [ -f "composer-setup.php" ]; then
    rm -f composer-setup.php
    echo "✅ composer-setup.php removed"
    REMOVED_FILES=1
fi
if [ $REMOVED_FILES -eq 0 ]; then
    echo "✅ No composer files to remove"
fi
echo ""

# Step 4: Remove symbolic link
echo "Step 4: Removing symbolic link..."
HTDOCS_DIR="/Applications/XAMPP/xamppfiles/htdocs"
LINK_NAME="projweb_php"

if [ -L "$HTDOCS_DIR/$LINK_NAME" ]; then
    echo "Removing symbolic link (requires sudo)..."
    sudo rm -f "$HTDOCS_DIR/$LINK_NAME"
    if [ $? -eq 0 ]; then
        echo "✅ Symbolic link removed"
    else
        echo "❌ Failed to remove symbolic link"
    fi
elif [ -e "$HTDOCS_DIR/$LINK_NAME" ]; then
    echo "⚠️  $HTDOCS_DIR/$LINK_NAME exists but is not a symbolic link"
    echo "Please remove it manually"
else
    echo "✅ Symbolic link already removed"
fi
echo ""

# Verification
echo "=========================================="
echo "Cleanup Complete! ✅"
echo "=========================================="
echo ""
echo "Verification:"
echo ""

# Check vendor
if [ ! -d "vendor" ]; then
    echo "✅ vendor/ folder: removed"
else
    echo "❌ vendor/ folder: still exists"
fi

# Check composer.phar
if [ ! -f "composer.phar" ]; then
    echo "✅ composer.phar: removed"
else
    echo "❌ composer.phar: still exists"
fi

# Check symlink
if [ ! -e "$HTDOCS_DIR/$LINK_NAME" ]; then
    echo "✅ Symbolic link: removed"
else
    echo "❌ Symbolic link: still exists"
fi

# Check database
if command -v /Applications/XAMPP/xamppfiles/bin/mysql &> /dev/null; then
    DB_EXISTS=$(/Applications/XAMPP/xamppfiles/bin/mysql -u root -e "SHOW DATABASES LIKE 'projweb_php';" 2>/dev/null | grep projweb_php)
    if [ -z "$DB_EXISTS" ]; then
        echo "✅ Database: dropped"
    else
        echo "❌ Database: still exists"
    fi
else
    echo "⚠️  Database: cannot verify (MySQL not accessible)"
fi

echo ""
echo "=========================================="
echo "You can now run ./setup-all.sh to test"
echo "a fresh installation!"
echo "=========================================="
echo ""

