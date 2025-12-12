<?php
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h3>Password Hash Generator</h3>";
echo "<strong>Password:</strong> " . $password . "<br>";
echo "<strong>Generated Hash:</strong> <br>";
echo "<textarea style='width:100%; height:80px;'>" . $hash . "</textarea><br><br>";
echo "<strong>Verification Test:</strong> " . (password_verify($password, $hash) ? '✅ Success' : '❌ Failed');
?>
