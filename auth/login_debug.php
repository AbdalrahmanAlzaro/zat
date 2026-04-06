<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Login Debug</title>";
echo "<style>body{font-family:Arial;padding:20px;background:#f5f5f5;}pre{background:#2d2d2d;color:#fff;padding:15px;border-radius:5px;overflow:auto;}.success{color:green;font-weight:bold;}.error{color:red;font-weight:bold;}</style></head><body>";

echo "<h1>🔍 Login Debug</h1>";

require_once '../config/database.php';
require_once '../config/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    echo "<h2>Step 1: Form Data Received</h2>";
    echo "<pre>";
    echo "Email: " . htmlspecialchars($email) . "\n";
    echo "Password: " . str_repeat('*', strlen($password)) . " (" . strlen($password) . " characters)\n";
    echo "</pre>";

    $conn = getConnection();

    echo "<h2>Step 2: Database Connection</h2>";
    echo "<p class='success'>✅ Connected to database</p>";

    $stmt = $conn->prepare("SELECT user_id, full_name, email, password_hash, role, is_active FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<h2>Step 3: User Lookup</h2>";
    if ($result->num_rows === 0) {
        echo "<p class='error'>❌ No user found with email: " . htmlspecialchars($email) . "</p>";
        echo "<p>Check if email is correct in database.</p>";
    } else {
        echo "<p class='success'>✅ User found in database</p>";

        $user = $result->fetch_assoc();
        echo "<pre>";
        echo "User ID: " . $user['user_id'] . "\n";
        echo "Name: " . htmlspecialchars($user['full_name']) . "\n";
        echo "Email: " . htmlspecialchars($user['email']) . "\n";
        echo "Role: " . $user['role'] . "\n";
        echo "Active: " . ($user['is_active'] ? 'Yes' : 'No') . "\n";
        echo "Hash: " . substr($user['password_hash'], 0, 30) . "...\n";
        echo "</pre>";

        echo "<h2>Step 4: Account Status Check</h2>";
        if (!$user['is_active']) {
            echo "<p class='error'>❌ Account is not active</p>";
        } else {
            echo "<p class='success'>✅ Account is active</p>";
        }

        echo "<h2>Step 5: Password Verification</h2>";
        echo "<p>Testing password: <code>" . htmlspecialchars($password) . "</code></p>";

        if (password_verify($password, $user['password_hash'])) {
            echo "<p class='success'>✅ PASSWORD VERIFIED!</p>";

            echo "<h2>Step 6: Session Creation</h2>";
            session_start();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['logged_in'] = true;

            echo "<p class='success'>✅ Session created</p>";
            echo "<pre>";
            print_r($_SESSION);
            echo "</pre>";

            echo "<h2>Step 7: Redirect</h2>";
            $redirect = '';
            switch ($user['role']) {
                case 'admin':
                    $redirect = '../admin/dashboard.php';
                    break;
                case 'therapist':
                    $redirect = '../therapist/dashboard.php';
                    break;
                case 'client':
                    $redirect = '../client/dashboard.php';
                    break;
            }

            echo "<p class='success'>✅ Should redirect to: <code>$redirect</code></p>";
            echo "<p><a href='$redirect' style='display:inline-block;background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>Click Here to Go to Dashboard</a></p>";
        } else {
            echo "<p class='error'>❌ PASSWORD VERIFICATION FAILED!</p>";
            echo "<p>The password you entered doesn't match the hash in database.</p>";

            echo "<h3>Debug Information:</h3>";
            echo "<pre>";
            echo "Password entered: " . htmlspecialchars($password) . "\n";
            echo "Expected hash: " . $user['password_hash'] . "\n";
            echo "\nTesting known passwords:\n";

            $test_passwords = ['admin123', 'therapist123', 'client123', '123456', 'password'];
            foreach ($test_passwords as $test) {
                $match = password_verify($test, $user['password_hash']);
                echo "  '$test' => " . ($match ? '✅ MATCH' : '❌ no match') . "\n";
            }
            echo "</pre>";
        }
    }

    $stmt->close();
    closeConnection($conn);
} else {
    echo "<form method='POST'>";
    echo "<h2>Test Login</h2>";
    echo "<div style='margin-bottom:15px;'>";
    echo "<label>Email:</label><br>";
    echo "<input type='email' name='email' value='admin@zat.ps' style='width:300px;padding:8px;font-size:16px;'>";
    echo "</div>";
    echo "<div style='margin-bottom:15px;'>";
    echo "<label>Password:</label><br>";
    echo "<input type='text' name='password' value='admin123' style='width:300px;padding:8px;font-size:16px;'>";
    echo "</div>";
    echo "<button type='submit' style='background:#667eea;color:white;border:none;padding:10px 30px;font-size:16px;cursor:pointer;border-radius:5px;'>Test Login</button>";
    echo "</form>";
}

echo "</body></html>";
