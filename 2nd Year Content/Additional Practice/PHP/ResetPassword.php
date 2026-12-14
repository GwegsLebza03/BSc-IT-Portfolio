<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$notification = '';

if (isset($_POST['update_password'])) {
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new === $confirm) {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $id = $_SESSION['user_id'];
        mysqli_query($conn, "UPDATE users SET password='$hashed', temp_password=NULL WHERE id='$id'");
        $notification = "Password updated successfully. Redirecting...";
        session_destroy();
        header("refresh:3; url=login.php");
    } else {
        $notification = "Passwords do not match.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<link href="https://fonts.googleapis.com/css2?family=Grand+Hotel&display=swap" rel="stylesheet">
<style>
body {
    font-family: Arial, sans-serif;
    background: #fafafa;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
}
.header {
    font-family: 'Grand Hotel', cursive;
    font-size: 60px;
    margin-bottom: 40px;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: rainbow-fast 2s ease infinite;
    background-size: 400% 400%;
}
form {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 300px;
}
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 5px;
    border: 1px solid #ddd;
    text-align: center;
}
button {
    width: 100%;
    padding: 10px;
    font-weight: bold;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    background-size: 400% 400%;
    animation: rainbow 4s ease infinite;
}
@keyframes rainbow-fast {
  0%{background-position:0% 50%;}
  50%{background-position:100% 50%;}
  100%{background-position:0% 50%;}
}
.notification {
    color: #333;
    margin-bottom: 10px;
}
</style>
</head>
<body>
<div class="header">Reset Password</div>

<?php if($notification): ?><div class="notification"><?php echo $notification; ?></div><?php endif; ?>

<form method="POST">
  <input type="password" name="new_password" placeholder="New Password" required>
  <input type="password" name="confirm_password" placeholder="Confirm Password" required>
  <button name="update_password">Enter</button>
</form>
</body>
</html>
