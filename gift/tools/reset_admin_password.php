<?php
require_once __DIR__ . '/../config/Database.php';

try {
    $db = (new Database())->getConnection();
    $email = 'admin@giftshop.com';
    $newPw = 'admin123';
    $hash = password_hash($newPw, PASSWORD_BCRYPT);

    $stmt = $db->prepare('UPDATE users SET password = ? WHERE email = ?');
    $stmt->execute([$hash, $email]);

    echo "Updated password for $email to hash: $hash\n";

    // Verify
    $stmt = $db->prepare('SELECT password FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        echo "password_verify('admin123', stored) => " . (password_verify($newPw, $row['password']) ? 'TRUE' : 'FALSE') . "\n";
    } else {
        echo "Could not find user after update.\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
