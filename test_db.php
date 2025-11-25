<?php
// Database Connection Test
require_once __DIR__ . '/config/config.php';

echo "<h2>Database Connection Test</h2>";

try {
    require_once __DIR__ . '/config/database.php';
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connection successful!<br><br>";
    
    // Check if users table exists
    $stmt = $db->query("SELECT * FROM users WHERE username = 'admin'");
    $user = $stmt->fetch();
    
    if ($user) {
        echo "✅ Admin user found in database<br>";
        echo "Username: " . $user['username'] . "<br>";
        echo "Email: " . $user['email'] . "<br>";
        echo "Password Hash: " . substr($user['password'], 0, 20) . "...<br><br>";
        
        // Test password verification
        echo "<h3>Password Test</h3>";
        $testPassword = 'admin123';
        if (password_verify($testPassword, $user['password'])) {
            echo "✅ Password 'admin123' is CORRECT<br>";
        } else {
            echo "❌ Password 'admin123' is INCORRECT<br>";
            echo "<br><strong>⚠️ The password hash in the database doesn't match 'admin123'</strong><br>";
            echo "Run the password reset script to fix this:<br>";
            echo "<a href='reset_password.php' style='color: blue; text-decoration: underline;'>Click here to reset password</a>";
        }
    } else {
        echo "❌ Admin user NOT found in database<br>";
        echo "Please import the database.sql file";
    }
    
} catch(PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    echo "<br>Check your database configuration in config/config.php";
}

echo "<br><br><a href='admin/login.php'>Go to Admin Login</a>";
?>
