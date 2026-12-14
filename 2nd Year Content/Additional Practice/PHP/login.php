<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'db.php';

$notification = '';
$login_success = false;

// --- LOGIN HANDLER ---
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && (password_verify($password, $user['password']) || password_verify($password, $user['temp_password']))) {
        $_SESSION['user_id'] = $user['id'];

        // If logging in with temp password, redirect to ResetPassword.php
        if (password_verify($password, $user['temp_password'])) {
            header("Location: ResetPassword.php");
            exit();
        }

        $login_success = true;
    } else {
        $notification = "Invalid email or password.";
    }
}

// --- FORGOT PASSWORD HANDLER ---
if (isset($_POST['reset_request'])) {
    $email = $_POST['reset_email'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $tempPass = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);
        $hashedTemp = password_hash($tempPass, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET temp_password='$hashedTemp' WHERE email='$email'");

        // Send email
        $subject = "Your Finstar Temporary Password";
        $message = "Your temporary one-time password is: $tempPass\nUse it to log in, then reset your password.";
        $headers = "From: no-reply@finstar.com";

        if (mail($email, $subject, $message, $headers)) {
            $notification = "Temporary password sent to your email.";
        } else {
            $notification = "Error sending email (use test mode). Temporary password: $tempPass";
        }
    } else {
        $notification = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Finstar Login</title>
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
    margin: 0;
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
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    color: white;
    cursor: pointer;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    background-size: 400% 400%;
    animation: rainbow 4s ease infinite;
}
@keyframes rainbow {
  0%{background-position:0% 50%;}
  50%{background-position:100% 50%;}
  100%{background-position:0% 50%;}
}
@keyframes rainbow-fast {
  0%{background-position:0% 50%;}
  50%{background-position:100% 50%;}
  100%{background-position:0% 50%;}
}
.notification {
    position: absolute;
    top: 20px;
    left: 50%;
    transform: translateX(-50%) translateY(-100%);
    background: rgba(255,255,255,0.95);
    border: 1px solid #ccc;
    padding: 10px 20px;
    border-radius: 20px;
    box-shadow: 0px 5px 10px rgba(0,0,0,0.2);
    display: none;
    font-size: 14px;
    text-align: center;
    z-index: 100;
}
.show { display: block; animation: slideDown 1s forwards; }
@keyframes slideDown {
  0% { transform: translateX(-50%) translateY(-100%); opacity: 0; }
  100% { transform: translateX(-50%) translateY(0); opacity: 1; }
}
#loading-screen {
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: #fafafa;
    display:none;
    justify-content:center;
    align-items:center;
    font-family: 'Grand Hotel', cursive;
    font-size: 80px;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: rainbow-fast 1.5s ease infinite;
    z-index:999;
}
#forgot-container {
    display: none;
    width: 300px;
    margin-top: 20px;
}
.toggle-link {
    color: #dc2743;
    font-size: 14px;
    text-decoration: underline;
    cursor: pointer;
    margin-top: 5px;
}
</style>
</head>
<body>

<div class="header">Finstar</div>

<?php if($notification): ?>
<div class="notification" id="notification"><?php echo $notification; ?></div>
<script>
  const notif = document.getElementById('notification');
  notif.classList.add('show');
  setTimeout(()=>{ notif.style.transition="opacity 1s"; notif.style.opacity=0; },6000);
</script>
<?php endif; ?>

<form method="POST" id="login-form" <?php if($login_success) echo 'style="display:none;"'; ?>>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button name="login">Login</button>

  <!-- Forgot Password and Sign In Links -->
  <div style="margin-top:10px; text-align:center;">
    <span class="toggle-link" onclick="showForgot()">Forgot Password?</span>
    <a href="register.php" class="toggle-link" style="margin-left:15px;">Sign In</a>
  </div>
</form>

<!-- Forgot Password -->
<div id="forgot-container">
  <form method="POST">
    <input type="email" name="reset_email" placeholder="Enter your email" required>
    <button name="reset_request">Reset</button>
  </form>
  <div class="toggle-link" onclick="hideForgot()">Back to Login</div>
</div>

<div id="loading-screen">Finstar</div>

<?php if($login_success): ?>
<script>
  const loading = document.getElementById('loading-screen');
  loading.style.display = 'flex';
  setTimeout(()=>{ window.location.href = 'dashboard.php'; },3000);
</script>
<?php endif; ?>

<script>
function showForgot(){
  document.getElementById('login-form').style.display='none';
  document.getElementById('forgot-container').style.display='block';
}
function hideForgot(){
  document.getElementById('forgot-container').style.display='none';
  document.getElementById('login-form').style.display='flex';
}
</script>
</body>
</html>



