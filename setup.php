<?php
// Simple Database Setup Script
// Run this directly in your browser

echo "<h1>RecipeShare Database Setup</h1>";

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'recipe_platform';

// Create connection
$conn = mysqli_connect($host, $username, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<p style='color: green;'>✅ Connected to MySQL server successfully!</p>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS recipe_platform";
if (mysqli_query($conn, $sql)) {
    echo "<p style='color: green;'>✅ Database 'recipe_platform' created successfully!</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Database might already exist: " . mysqli_error($conn) . "</p>";
}

// Select database
mysqli_select_db($conn, $dbname);

// Create tables
$tables = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        bio TEXT,
        profile_image VARCHAR(255),
        is_admin BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) UNIQUE NOT NULL,
        description TEXT,
        icon VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS recipes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(200) NOT NULL,
        description TEXT,
        ingredients TEXT NOT NULL,
        instructions TEXT NOT NULL,
        prep_time INT,
        cook_time INT,
        servings VARCHAR(50),
        difficulty ENUM('Easy', 'Medium', 'Hard') DEFAULT 'Easy',
        category_id INT,
        user_id INT NOT NULL,
        featured_image VARCHAR(255),
        video_url VARCHAR(255),
        is_published BOOLEAN DEFAULT TRUE,
        views_count INT DEFAULT 0,
        likes_count INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )",
    
    "CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        recipe_id INT NOT NULL,
        user_id INT NOT NULL,
        parent_id INT NULL,
        content TEXT NOT NULL,
        is_approved BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE
    )",
    
    "CREATE TABLE IF NOT EXISTS likes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        recipe_id INT NOT NULL,
        user_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_like (recipe_id, user_id),
        FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )",
    
    "CREATE TABLE IF NOT EXISTS live_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(200) NOT NULL,
        description TEXT,
        recipe_id INT,
        host_id INT NOT NULL,
        scheduled_time DATETIME NOT NULL,
        duration INT DEFAULT 60,
        max_participants INT DEFAULT 50,
        meeting_url VARCHAR(255),
        status ENUM('scheduled', 'live', 'ended', 'cancelled') DEFAULT 'scheduled',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE SET NULL,
        FOREIGN KEY (host_id) REFERENCES users(id) ON DELETE CASCADE
    )",
    
    "CREATE TABLE IF NOT EXISTS session_participants (
        id INT AUTO_INCREMENT PRIMARY KEY,
        session_id INT NOT NULL,
        user_id INT NOT NULL,
        joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_participation (session_id, user_id),
        FOREIGN KEY (session_id) REFERENCES live_sessions(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )"
];

foreach ($tables as $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color: green;'>✅ Table created successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating table: " . mysqli_error($conn) . "</p>";
    }
}

// Insert default data
$default_data = [
    "INSERT IGNORE INTO categories (name, description, icon) VALUES
    ('Breakfast', 'Morning meals and quick bites', '🥞'),
    ('Lunch', 'Midday meals and light dishes', '🥗'),
    ('Dinner', 'Evening meals and hearty dishes', '🍽️'),
    ('Desserts', 'Sweet treats and desserts', '🍰'),
    ('Snacks', 'Quick bites and appetizers', '🍿'),
    ('Beverages', 'Drinks and beverages', '🥤'),
    ('Vegetarian', 'Plant-based recipes', '🥬'),
    ('Vegan', 'Plant-based recipes without animal products', '🌱'),
    ('Gluten-Free', 'Recipes without gluten', '🌾'),
    ('Quick & Easy', 'Fast and simple recipes', '⚡')",
    
    "INSERT IGNORE INTO users (username, email, password_hash, full_name, is_admin) VALUES
    ('admin', 'admin@recipeplatform.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', TRUE)"
];

foreach ($default_data as $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color: green;'>✅ Default data inserted successfully!</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Data might already exist: " . mysqli_error($conn) . "</p>";
    }
}

mysqli_close($conn);

echo "<hr>";
echo "<h2>🎉 Setup Complete!</h2>";
echo "<p><strong>Your RecipeShare platform is now ready!</strong></p>";
echo "<p><a href='index.php' style='background: #ff6b35; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Visit Homepage</a></p>";
echo "<hr>";
echo "<h3>Admin Login:</h3>";
echo "<p><strong>Email:</strong> admin@recipeplatform.com</p>";
echo "<p><strong>Password:</strong> admin123</p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background-color: #f5f5f5;
}
h1, h2, h3 {
    color: #333;
}
p {
    margin: 5px 0;
}
hr {
    margin: 20px 0;
    border: none;
    border-top: 1px solid #ddd;
}
</style>



