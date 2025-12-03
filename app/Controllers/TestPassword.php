<?php
// Test password hashing
$password = 'password';
$hash_from_db = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

echo "Testing Password: " . $password . "<br>";
echo "Hash from DB: " . $hash_from_db . "<br>";
echo "Verify Result: " . (password_verify($password, $hash_from_db) ? 'MATCH ✓' : 'NO MATCH ✗') . "<br>";

// Generate new hash
$new_hash = password_hash($password, PASSWORD_DEFAULT);
echo "<br>New generated hash: " . $new_hash . "<br>";
echo "Verify new hash: " . (password_verify($password, $new_hash) ? 'MATCH ✓' : 'NO MATCH ✗') . "<br>";
?>