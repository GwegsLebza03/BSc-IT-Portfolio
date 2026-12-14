<?php
session_start();
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include 'db.php';

$me = $_SESSION['user_id'];

// target profile id (if not provided, show current user)
$profile_id = isset($_GET['id']) ? (int)$_GET['id'] : $me;
$notification = '';

// Handle profile update (only allowed for current user)
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile']) && $profile_id === $me){
    $newname = trim(mysqli_real_escape_string($conn, $_POST['fullname']));

    // Handle profile picture upload
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK){
        $dir = 'uploads/';
        if(!is_dir($dir)) mkdir($dir,0755,true);
        $fileName = time() . '_pf_' . basename($_FILES['profile_pic']['name']);
        $target = $dir . $fileName;
        
        // Check if file is an image
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['profile_pic']['type'];
        
        if(in_array($file_type, $allowed_types)){
            if(move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)){
                $profilePicPath = $target;
                mysqli_query($conn, "UPDATE users SET profile_pic='".mysqli_real_escape_string($conn,$profilePicPath)."' WHERE id=$me");
            } else {
                $notification = "Failed to upload profile picture.";
            }
        } else {
            $notification = "Only image files are allowed (JPEG, PNG, GIF, WEBP).";
        }
    }

    if($newname !== ''){
        $update_result = mysqli_query($conn, "UPDATE users SET fullname='".mysqli_real_escape_string($conn,$newname)."' WHERE id=$me");
        if(!$update_result){
            $notification = "Error updating name: " . mysqli_error($conn);
        }
    }

    if($notification === ''){
        $notification = "Profile updated successfully!";
        // Refresh profile data
        $user_q = mysqli_query($conn, "SELECT id, fullname, profile_pic FROM users WHERE id=$profile_id LIMIT 1");
        $profile = mysqli_fetch_assoc($user_q);
    }
}

// Fetch profile user data
$user_q = mysqli_query($conn, "SELECT id, fullname, profile_pic FROM users WHERE id=$profile_id LIMIT 1");
if(!$user_q || mysqli_num_rows($user_q) === 0){
    echo "User not found.";
    exit;
}
$profile = mysqli_fetch_assoc($user_q);

// Fetch profile posts
$posts_q = mysqli_query($conn, "SELECT * FROM posts WHERE user_id={$profile['id']} ORDER BY created_at DESC");

// helper: first name tag
$first_name_tag = explode(' ', $profile['fullname'])[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?php echo htmlspecialchars($profile['fullname']); ?> — Finstar</title>
<link href="https://fonts.googleapis.com/css2?family=Grand+Hotel&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
<style>
/* ------------------- STYLING ------------------- */
body{font-family:Arial, sans-serif;background:#fafafa;margin:0;padding:0;}
.header{display:flex;align-items:center;gap:20px;padding:12px 20px;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,0.06);}
.header .logo{font-family:'Grand Hotel',cursive;font-size:28px;cursor:pointer;background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);-webkit-background-clip:text;-webkit-text-fill-color:transparent; background-size:400% 400%;animation:rainbow-fast 2s linear infinite;}
.header .actions{margin-left:auto;display:flex;gap:12px;align-items:center;}
.container{max-width:900px;margin:20px auto;padding:0 16px;}
.profile-card{display:flex;align-items:center;gap:16px;background:#fff;padding:16px;border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,0.06);}
.profile-pic{width:90px;height:90px;border-radius:50%;object-fit:cover;border:2px solid #eee;}
.profile-meta{display:flex;flex-direction:column;}
.profile-meta .name{font-size:20px;font-weight:700;}
.profile-meta .tag{color:#999;margin-top:4px;}
.edit-form{margin-top:12px;}
.post-box{background:#fff;border-radius:10px;padding:15px;margin-top:20px;box-shadow:0 2px 6px rgba(0,0,0,0.06);}
.post{border-radius:10px;padding:12px;background:#fff;margin-bottom:12px;box-shadow:0 1px 4px rgba(0,0,0,0.04);}
.post .post-header{display:flex;align-items:center;gap:10px;}
.post .profile-pic-small{width:36px;height:36px;border-radius:50%;object-fit:cover;}
.post .fullname{font-weight:700;}
.post .tag{color:#999;margin-left:6px;}
.post .timestamp{margin-left:auto;color:#888;font-size:12px;}
.post .post-content{margin-top:8px;font-size:15px;}
.post .media{margin-top:8px;max-width:100%;max-height:260px;border-radius:8px;object-fit:cover;display:block;}
.button{display:inline-block;padding:8px 12px;border-radius:8px;border:none;background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);color:#fff;font-weight:700;cursor:pointer;}
.small{padding:6px 10px;font-size:14px;border-radius:8px}
.note{color:#2c2c2c;margin-top:8px}
@keyframes rainbow-fast{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}

/* FORM STYLING */
.form-layout {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 15px;
}
.form-field {
    display: flex;
    align-items: center;
    gap: 15px;
}
.name-input {
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
    width: 300px;
    font-size: 14px;
}
.file-upload-wrapper {
    position: relative;
    display: inline-block;
    width: 180px;
}
.file-upload-wrapper input[type="file"] {
    position: absolute;
    left: 0;
    top: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
    z-index: 2;
}
.file-upload-label {
    display: block;
    padding: 10px 15px;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    color: white;
    border-radius: 8px;
    text-align: center;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s;
    z-index: 1;
}
.file-upload-label:hover {
    transform: scale(1.03);
}
#file-chosen {
    display: block;
    margin-top: 8px;
    font-size: 12px;
    color: #666;
    text-align: center;
}
#preview {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #ddd;
    display: none;
}
.save-button {
    padding: 12px 25px;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    font-size: 15px;
    width: 140px;
    margin-top: 10px;
    transition: transform 0.2s;
}
.save-button:hover {
    transform: scale(1.05);
}
.notification{
    position:fixed;
    top:20px;
    left:50%;
    transform:translateX(-50%);
    background:#fff;
    padding:15px 25px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    font-size:14px;
    z-index:1000;
    border-left:4px solid #4CAF50;
}
.notification.error{
    border-left-color:#f44336;
}
</style>
</head>
<body>

<header class="header">
  <div class="logo" onclick="window.location.href='dashboard.php'">Finstar</div>
  <div class="actions">
    <button class="button small" onclick="window.location.href='messages.php'"><i class="fa-solid fa-comment"></i></button>
    <button class="button small" onclick="window.location.href='dashboard.php'"><i class="fa-solid fa-house"></i></button>
  </div>
</header>

<?php if($notification): ?>
<div class="notification <?php echo strpos($notification, 'Error') !== false || strpos($notification, 'Failed') !== false ? 'error' : ''; ?>" id="notification">
    <?php echo htmlspecialchars($notification); ?>
</div>
<script>
setTimeout(()=>{ 
    const notification = document.getElementById('notification');
    if(notification) notification.style.display = 'none'; 
}, 4000);
</script>
<?php endif; ?>

<div class="container">

  <div class="profile-card">
    <img src="<?php echo $profile['profile_pic'] ? htmlspecialchars($profile['profile_pic']) : 'default.jpg'; ?>" class="profile-pic" id="current-pic" alt="Profile">
    <div class="profile-meta">
      <div class="name"><?php echo htmlspecialchars($profile['fullname']); ?> <span class="tag">@<?php echo htmlspecialchars($first_name_tag); ?></span></div>
      
      <?php if($profile['id'] === $me): ?>
        <div class="note">This is your profile. Edit your display name or profile picture below.</div>
        
        <form class="edit-form" method="POST" enctype="multipart/form-data">
          <div class="form-layout">
            <!-- Name Field -->
            <div class="form-field">
              <label style="font-weight:600; width:120px;">Display Name:</label>
              <input type="text" name="fullname" value="<?php echo htmlspecialchars($profile['fullname']); ?>" class="name-input" placeholder="Your full name" required>
            </div>
            
            <!-- Profile Picture Field -->
            <div class="form-field">
              <label style="font-weight:600; width:120px;">Profile Picture:</label>
              <div class="file-upload-wrapper">
                <label class="file-upload-label">
                  <i class="fa-solid fa-camera"></i> Choose Image
                  <input type="file" name="profile_pic" id="profile_pic" accept="image/*">
                </label>
                <span id="file-chosen">No file chosen</span>
              </div>
              <img id="preview" src="" alt="Preview">
            </div>
            
            <!-- Save Button - Now properly positioned and clickable -->
            <div class="form-field">
              <div style="width:120px;"></div> <!-- Spacer for alignment -->
              <button type="submit" name="update_profile" class="save-button">
                <i class="fa-solid fa-floppy-disk"></i> Save Changes
              </button>
            </div>
          </div>
        </form>
        
      <?php else: ?>
        <div class="note">Viewing public timeline for this user.</div>
      <?php endif; ?>
    </div>
  </div>

  <h3 style="margin-top:20px">Posts by <?php echo htmlspecialchars($profile['fullname']); ?></h3>
  <?php 
  if($posts_q && mysqli_num_rows($posts_q) > 0):
      while($p = mysqli_fetch_assoc($posts_q)): 
          $ts = date('Y-m-d H:i', strtotime($p['created_at']));
  ?>
    <div class="post">
        <div style="display:flex;align-items:center;">
            <a href="Profile.php?id=<?php echo $profile['id']; ?>">
                <img src="<?php echo $profile['profile_pic'] ? htmlspecialchars($profile['profile_pic']) : 'default.jpg'; ?>" class="profile-pic-small" alt="">
            </a>
            <div style="margin-left:8px;">
                <a class="fullname" href="Profile.php?id=<?php echo $profile['id']; ?>"><?php echo htmlspecialchars($profile['fullname']); ?></a>
                <span class="tag">@<?php echo htmlspecialchars(explode(' ',$profile['fullname'])[0]); ?></span>
            </div>
            <div class="timestamp" style="margin-left:auto;"><?php echo $ts; ?></div>
        </div>

        <div class="post-content">
            <?php echo nl2br(htmlspecialchars($p['content'])); ?>
            <?php if(!empty($p['media'])): ?>
                <?php if(strpos($p['media'], '.mp4') !== false): ?>
                    <video src="<?php echo htmlspecialchars($p['media']); ?>" controls class="media"></video>
                <?php else: ?>
                    <img src="<?php echo htmlspecialchars($p['media']); ?>" class="media" alt="">
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
  <?php 
      endwhile;
  else: 
  ?>
    <div class="post">
        <div class="post-content" style="text-align:center; color:#666; padding:40px;">
            No posts yet.
        </div>
    </div>
  <?php endif; ?>

</div>

<script>
const profileInput = document.getElementById("profile_pic");
const fileChosen = document.getElementById("file-chosen");
const preview = document.getElementById("preview");
const currentPic = document.getElementById("current-pic");

profileInput.addEventListener("change", function(){
    if(this.files && this.files[0]){
        fileChosen.textContent = this.files[0].name;
        const reader = new FileReader();
        reader.onload = function(e){
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(this.files[0]);
    } else {
        fileChosen.textContent = "No file chosen";
        preview.style.display = 'none';
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const nameInput = document.querySelector('input[name="fullname"]');
    if(nameInput.value.trim() === '') {
        e.preventDefault();
        alert('Please enter your display name');
        nameInput.focus();
    }
});
</script>

</body>
</html>