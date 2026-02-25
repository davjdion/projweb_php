<?php

function initDatabase(PDO $db) {
    // Create tables with MySQL syntax
    $db->exec("CREATE TABLE IF NOT EXISTS user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(255) NOT NULL,
        last_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        age INT NOT NULL,
        address VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS product (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        img VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS stock (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        cnt INT NOT NULL DEFAULT 0,
        unit_price DECIMAL(10, 2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS cart_item (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        product_id INT NOT NULL,
        cnt INT NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Seed data if tables are empty
    $userCount = $db->query("SELECT COUNT(*) FROM user")->fetchColumn();
    if ($userCount == 0) {
        seedData($db);
    }
}

function seedData(PDO $db) {
    // Insert users
    $db->exec("INSERT INTO user (first_name, last_name, email, password, age, address) VALUES
        ('John', 'Doe', 'john.doe@example.com', 'password123', 30, '123 Main St, Springfield, USA'),
        ('Jane', 'Smith', 'jane.smith@example.com', 'securepass456', 25, '456 Elm St, Metropolis, USA'),
        ('Alice', 'Johnson', 'alice.johnson@example.com', 'mypassword789', 28, '789 Oak St, Gotham, USA')
    ");

    // Insert products
    $db->exec("INSERT INTO product (name, description, img) VALUES
        ('Fender Telecaster', 'A Fender Telecaster guitar', 'img/telecaster.jpg'),
        ('DigiCo Console', 'A DigiCo sound console', 'img/digico_console.jpg'),
        ('Yamaha Mixer', 'A Yamaha mixing console', 'img/yamaha_mixer.jpg'),
        ('Shure Microphone', 'A Shure microphone', 'img/shure_microphone.jpg'),
        ('Roland Keyboard', 'A Roland keyboard', 'img/roland_keyboard.jpg')
    ");

    // Insert stock
    $db->exec("INSERT INTO stock (product_id, cnt, unit_price) VALUES
        (1, 10, 999.99),
        (2, 5, 4999.99),
        (3, 8, 1299.99),
        (4, 15, 199.99),
        (5, 12, 799.99)
    ");
}
