<?php
$pass = "gwegs33";
$hash = password_hash($pass, PASSWORD_DEFAULT);
echo "Hashed password: " . $hash;

if (password_verify("gwegs33", $hash)) {
    echo "<br>Password verified!";
} else {
    echo "<br>Password failed!";
}
?>
