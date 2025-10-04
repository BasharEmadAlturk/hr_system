<?php
include_once 'config/db.php';

$demo = [
    'admin' => '1234',
    'hr'    => 'hr123',
    'employee1' => 'emp123'
];

foreach($demo as $username => $plain){
    $hash = password_hash($plain, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->bind_param('ss', $hash, $username);
    if($stmt->execute()){
        echo "Updated $username<br>";
    } else {
        echo "Failed $username: " . $stmt->error . "<br>";
    }
    $stmt->close();
}
$conn->close();
