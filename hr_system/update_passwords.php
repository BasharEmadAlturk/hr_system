<?php
// update_passwords.php
// Usage: place in project root (same folder as config/db.php) and open once in browser:
// http://localhost/hr_system/update_passwords.php
// IMPORTANT: Make a DB backup first and delete this file after running!

include_once 'config/db.php';

echo "<pre>Starting password hashing script...\n\n";


if (!$conn) {
    echo "Database connection failed.\n";
    exit;
}


$users = $conn->query("SELECT id, username, password FROM users");
if (!$users) {
    echo "Failed to fetch users: " . $conn->error . "\n";
    exit;
}

$updated = 0;
while ($u = $users->fetch_assoc()) {
    $id = (int)$u['id'];
    $username = $u['username'];
    $pwd = $u['password'];


    if (strpos($pwd, '$2y$') === 0 || strpos($pwd, '$argon') === 0 || password_needs_rehash($pwd, PASSWORD_DEFAULT) === false && password_verify($pwd, $pwd) === false && strpos($pwd, '$') === 0) {
        // If it already starts with a $ it's probably hashed — skip
        echo "SKIP: {$username} (already hashed)\n";
        continue;
    }

   
    if ($pwd === null || $pwd === '') {
        echo "SKIP: {$username} (empty password)\n";
        continue;
    }

    $hash = password_hash($pwd, PASSWORD_DEFAULT);
    if ($hash === false) {
        echo "ERROR: hashing failed for {$username}\n";
        continue;
    }

   
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    if (!$stmt) {
        echo "ERROR: prepare failed for {$username}: " . $conn->error . "\n";
        continue;
    }
    $stmt->bind_param('si', $hash, $id);
    if ($stmt->execute()) {
        echo "UPDATED: {$username} (id={$id})\n";
        $updated++;
    } else {
        echo "ERROR: update failed for {$username}: " . $stmt->error . "\n";
    }
    $stmt->close();
}

echo "\nFinished. Total updated: {$updated}\n";
echo "\n*** IMPORTANT: Delete this file (update_passwords.php) from the server now for security. ***\n";
echo "</pre>";
