<?php
// Database Connection Test Script
echo "<h2>RecipeShare Database Connection Test</h2>";

// Test database connection
require_once 'config/db.php';

if ($conn) {
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Test if database exists
    $db_check = mysqli_query($conn, "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'recipe_platform'");
    
    if (mysqli_num_rows($db_check) > 0) {
        echo "<p style='color: green;'>✅ Database 'recipe_platform' exists!</p>";
        
        // Test if tables exist
        mysqli_select_db($conn, 'recipe_platform');
        $tables = ['users', 'categories', 'recipes', 'comments', 'likes'];
        
        foreach ($tables as $table) {
            $table_check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
            if (mysqli_num_rows($table_check) > 0) {
                echo "<p style='color: green;'>✅ Table '$table' exists!</p>";
            } else {
                echo "<p style='color: red;'>❌ Table '$table' missing!</p>";
            }
        }
        
        // Check if admin user exists
        $admin_check = mysqli_query($conn, "SELECT id FROM users WHERE username = 'admin'");
        if (mysqli_num_rows($admin_check) > 0) {
            echo "<p style='color: green;'>✅ Admin user exists!</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ Admin user missing!</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Database 'recipe_platform' does not exist!</p>";
        echo "<p><strong>Solution:</strong> You need to create the database first.</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Database connection failed!</p>";
    echo "<p>Error: " . mysqli_connect_error() . "</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<p>1. If database doesn't exist, copy the SQL from <code>database/quick_setup.sql</code></p>";
echo "<p>2. Run it in phpMyAdmin or MySQL command line</p>";
echo "<p>3. Then visit <a href='index.php'>index.php</a> to see your platform</p>";

mysqli_close($conn);
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background-color: #f5f5f5;
}
h2, h3 {
    color: #333;
}
p {
    margin: 5px 0;
}
code {
    background: #e9ecef;
    padding: 2px 6px;
    border-radius: 3px;
}
</style>



