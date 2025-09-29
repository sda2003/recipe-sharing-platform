<?php
// Database Setup Script
// Run this script once to set up your database

require_once 'config/db.php';

echo "<h2>RecipeShare Database Setup</h2>";

// Read the schema file
$schema_file = 'database/schema.sql';
if (!file_exists($schema_file)) {
    die("Schema file not found: $schema_file");
}

$sql = file_get_contents($schema_file);

// Split the SQL into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

$success_count = 0;
$error_count = 0;

echo "<h3>Executing Database Setup...</h3>";

foreach ($statements as $statement) {
    if (empty($statement)) continue;
    
    try {
        if (mysqli_query($conn, $statement)) {
            $success_count++;
            echo "<p style='color: green;'>✓ Executed successfully</p>";
        } else {
            $error_count++;
            echo "<p style='color: red;'>✗ Error: " . mysqli_error($conn) . "</p>";
            echo "<p style='color: gray;'>Statement: " . htmlspecialchars(substr($statement, 0, 100)) . "...</p>";
        }
    } catch (Exception $e) {
        $error_count++;
        echo "<p style='color: red;'>✗ Exception: " . $e->getMessage() . "</p>";
    }
}

echo "<h3>Setup Complete!</h3>";
echo "<p><strong>Successful statements:</strong> $success_count</p>";
echo "<p><strong>Errors:</strong> $error_count</p>";

if ($error_count === 0) {
    echo "<p style='color: green; font-weight: bold;'>🎉 Database setup completed successfully!</p>";
    echo "<p>You can now <a href='index.php'>visit the homepage</a> to see your RecipeShare platform.</p>";
    echo "<p><strong>Admin Login:</strong><br>";
    echo "Email: admin@recipeplatform.com<br>";
    echo "Password: admin123</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>⚠️ Some errors occurred during setup. Please check the errors above.</p>";
}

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
</style>



