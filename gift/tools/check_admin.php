<?php
require_once __DIR__ . '/../config/Database.php';

try {
    $db = (new Database())->getConnection();
    $email = 'admin@giftshop.com';
    $stmt = $db->prepare('SELECT id, email, password, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        echo "FOUND:\n";
        echo "ID: " . $row['id'] . "\n";
        echo "EMAIL: " . $row['email'] . "\n";
        echo "ROLE: " . $row['role'] . "\n";
        echo "PASSWORD HASH: " . $row['password'] . "\n";
        // Optional: verify password
        $testPw = 'admin123';
        echo "password_verify('admin123', hash) => " . (password_verify($testPw, $row['password']) ? 'TRUE' : 'FALSE') . "\n";
    } else {
        echo "NOT FOUND\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
