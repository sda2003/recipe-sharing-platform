<?php
// Migration Script: Update servings column from INT to VARCHAR(50)
// Run this script once to update your existing database

require_once 'config/db.php';

echo "<h2>RecipeShare Database Migration</h2>";
echo "<h3>Updating servings column...</h3>";

// Check if the column exists and what type it is
$check_query = "SHOW COLUMNS FROM recipes LIKE 'servings'";
$result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($result) > 0) {
    $column_info = mysqli_fetch_assoc($result);
    echo "<p>Current servings column type: <strong>" . $column_info['Type'] . "</strong></p>";
    
    if ($column_info['Type'] === 'int(11)') {
        // Update the column type
        $alter_query = "ALTER TABLE recipes MODIFY COLUMN servings VARCHAR(50)";
        
        if (mysqli_query($conn, $alter_query)) {
            echo "<p style='color: green;'>✅ Successfully updated servings column to VARCHAR(50)</p>";
            echo "<p>Your database is now ready to use string values for servings!</p>";
        } else {
            echo "<p style='color: red;'>❌ Error updating column: " . mysqli_error($conn) . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Servings column is already VARCHAR(50) - no changes needed</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Servings column not found in recipes table</p>";
}

echo "<h3>Migration Complete!</h3>";
echo "<p><a href='index.php'>← Back to Homepage</a></p>";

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
    margin: 10px 0;
    padding: 10px;
    border-radius: 5px;
}
</style>
