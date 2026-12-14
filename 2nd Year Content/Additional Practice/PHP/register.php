<?php
include 'db.php'; // connects to the database
$notification = '';

if(isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $notification = "That email is already registered. Try logging in instead.";
    } else {
        $query = "INSERT INTO users(fullname,email,password) VALUES('$fullname','$email','$password')";
        $run = mysqli_query($conn, $query);

        if($run){
            $notification = "Registration successful! You can now log in.";
        } else {
            $notification = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Finstar Registration</title>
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

    /* Header */
    .header {
        font-family: 'Grand Hotel', cursive;
        font-size: 60px;
        margin-bottom: 50px;
        text-align: center;
    }

    /* Form */
    form {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 300px;
    }

    input {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ddd;
        text-align: center;
        font-size: 16px;
    }

    /* Rainbow button */
    button {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
        background-size: 400% 400%;
        animation: rainbow 4s ease infinite;
    }

    button[type="button"] {
        background: linear-gradient(45deg, #bc1888, #cc2366, #dc2743, #e6683c, #f09433);
    }

    @keyframes rainbow {
        0%{background-position:0% 50%;}
        50%{background-position:100% 50%;}
        100%{background-position:0% 50%;}
    }

    /* Notification bubble */
    .notification {
        position: absolute;
        top: 20px;
        left: 50%;
        transform: translateX(-50%) translateY(-100%);
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid #ccc;
        padding: 10px 20px;
        border-radius: 20px;
        box-shadow: 0px 5px 10px rgba(0,0,0,0.2);
        display: none;
        font-size: 14px;
        text-align: center;
        z-index: 100;
    }

    .show {
        display: block;
        animation: slideDown 1s forwards;
    }

    @keyframes slideDown {
        0% { transform: translateX(-50%) translateY(-100%); opacity: 0; }
        50% { transform: translateX(-50%) translateY(10px); opacity: 1; }
        100% { transform: translateX(-50%) translateY(0); opacity: 1; }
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
    setTimeout(() => {
        notif.style.transition = "opacity 1s";
        notif.style.opacity = 0;
    }, 10000); // disappears after 10 seconds
</script>
<?php endif; ?>

<form method='POST'>
  <input type='text' name='fullname' placeholder='Full Name' required><br>
  <input type='email' name='email' placeholder='Email' required><br>
  <input type='password' name='password' placeholder='Password' required><br>
  
  <!-- Register Button -->
  <button name='register'>Register</button>

  <!-- Go to Login Button -->
  <button type='button' onclick="window.location.href='login.php'">Go to Login</button>
</form>

</body>
</html>


