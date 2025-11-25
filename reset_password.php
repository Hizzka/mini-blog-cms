<?php
// TEMPORARY PASSWORD RESET SCRIPT
// Delete this file after use for security!

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

echo "<h2>Password Reset Tool</h2>";

$db = Database::getInstance()->getConnection();

// Check current user first
echo "<h3>Current Admin User Info:</h3>";
try {
    $stmt = $db->query("SELECT * FROM users WHERE username = 'admin'");
    $user = $stmt->fetch();
    
    if ($user) {
        echo "✅ Found admin user<br>";
        echo "Username: " . $user['username'] . "<br>";
        echo "Email: " . $user['email'] . "<br>";
        echo "Old Password Hash: " . substr($user['password'], 0, 30) . "...<br><br>";
    } else {
        echo "❌ Admin user not found!<br>";
        exit;
    }
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
    exit;
}

// New password: admin123
$newPassword = password_hash('admin123', PASSWORD_DEFAULT);

echo "<h3>Resetting Password...</h3>";
try {
    $stmt = $db->prepare("UPDATE users SET password = :password WHERE username = 'admin'");
    $result = $stmt->execute([':password' => $newPassword]);
    
    if ($result) {
        echo "✅ Password updated successfully!<br>";
        echo "New Password Hash: " . substr($newPassword, 0, 30) . "...<br><br>";
        
        // Verify it works
        echo "<h3>Verification Test:</h3>";
        if (password_verify('admin123', $newPassword)) {
            echo "✅ Password verification TEST PASSED<br>";
            echo "The password 'admin123' now works correctly!<br><br>";
        } else {
            echo "❌ Password verification FAILED (this shouldn't happen)<br><br>";
        }
        
        echo "<h3>✅ All Done!</h3>";
        echo "<strong>Login Credentials:</strong><br>";
        echo "Username: <code>admin</code><br>";
        echo "Password: <code>admin123</code><br><br>";
        echo "<a href='admin/login.php' style='display: inline-block; padding: 10px 20px; background: #0d6efd; color: white; text-decoration: none; border-radius: 5px;'>Go to Admin Login</a><br><br>";
        echo "⚠️ <strong style='color: red;'>IMPORTANT: Delete this file (reset_password.php) immediately for security!</strong>";
    } else {
        echo "❌ Failed to update password<br>";
    }
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
