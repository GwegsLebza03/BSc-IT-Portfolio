<?php
session_start();
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include 'db.php';

$id = $_SESSION['user_id'];

// Logout handler
if(isset($_POST['logout'])){
    session_destroy();
    header('Location: login.php');
    exit;
}

// Fetch all users (for tagging and search)
$users_result = mysqli_query($conn, "SELECT id, fullname FROM users");
$users = [];
$usernamesMap = []; // map first names/lowercase for mentions
while($u = mysqli_fetch_assoc($users_result)) {
    $users[] = $u;
    $usernamesMap[strtolower(explode(' ',$u['fullname'])[0])] = $u['id'];
}

// Handle new post
if(isset($_POST['post'])) {
    $content = $_POST['content'];
    $mediaPath = '';

    if(isset($_FILES['media']) && $_FILES['media']['name'] != '') {
        $targetDir = 'uploads/';
        if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $fileName = time().'_'.basename($_FILES['media']['name']);
        $targetFile = $targetDir . $fileName;
        if(move_uploaded_file($_FILES['media']['tmp_name'], $targetFile)) {
            $mediaPath = $targetFile;
        }
    }

    mysqli_query($conn, "INSERT INTO posts(user_id, content, media, created_at) VALUES('$id','$content','$mediaPath',NOW())");
}

// Fetch posts
$result = mysqli_query($conn, "SELECT posts.*, users.fullname, users.profile_pic 
                               FROM posts 
                               JOIN users ON posts.user_id=users.id 
                               ORDER BY posts.id DESC");

// Fetch unread messages count
$unread_result = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM messages WHERE receiver_id='$id' AND is_read=0");
$unread_count = mysqli_fetch_assoc($unread_result)['cnt'];

// Fetch last messages for notification toast
$latest_msgs_result = mysqli_query($conn, "SELECT messages.*, users.fullname AS sender_name 
                                           FROM messages 
                                           JOIN users ON messages.sender_id = users.id 
                                           WHERE messages.receiver_id='$id' AND messages.is_read=0
                                           ORDER BY messages.created_at DESC
                                           LIMIT 5");
$latest_msgs = [];
while($m = mysqli_fetch_assoc($latest_msgs_result)) $latest_msgs[] = $m;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Finstar Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Grand+Hotel&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
<style>
body{font-family: Arial, sans-serif; background:#fafafa; margin:0;}
header{display:flex; justify-content:space-between; align-items:center; padding:10px 20px; background:#fff; box-shadow:0px 2px 5px rgba(0,0,0,0.1);}
.header-logo{font-family:'Grand Hotel', cursive; font-size:40px; cursor:pointer; background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); -webkit-background-clip:text; -webkit-text-fill-color:transparent; animation:rainbow-fast 2s ease infinite;}
.nav-icons i{font-size:22px; margin-left:18px; cursor:pointer; background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); -webkit-background-clip:text; -webkit-text-fill-color:transparent; animation: rainbow 4s ease infinite; position:relative;}
.unread-badge{
    position:absolute;
    top:-6px;
    right:-6px;
    background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    color:white;
    font-size:12px;
    font-weight:bold;
    width:18px;
    height:18px;
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:50%;
}
.toast-msg{
    position:fixed;
    top:20px;
    right:-300px;
    background:#fff;
    padding:12px 18px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.3);
    color:#000;
    font-weight:bold;
    z-index:10000;
    transition: all 0.5s ease;
}
.toast-show{ right:20px; }
.container{ max-width:800px; margin:20px auto; }
.post-box{background:#fff; border-radius:10px; padding:15px; margin-bottom:20px; box-shadow:0px 2px 5px rgba(0,0,0,0.1);}
.post-header{display:flex; align-items:center; gap:10px; margin-bottom:8px;}
.profile-pic{width:40px; height:40px; border-radius:50%; object-fit:cover;}
.fullname{font-weight:bold; color:#000; text-decoration:none;}
.tag{color:#999; margin-left:5px; font-size:14px;}
.timestamp{text-align:right; font-size:12px; color:#888; margin-top:10px;}
textarea{width:100%; padding:10px; border-radius:10px; border:1px solid #ddd; resize:none; font-size:16px;}
button{margin-top:10px; padding:10px 15px; border:none; border-radius:10px; background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); color:white; font-weight:bold; cursor:pointer;}
.file-upload{position: relative; display: inline-block; margin-top: 10px; width:100%;}
.file-upload input[type="file"]{position: absolute; width: 100%; height: 100%; opacity: 0; cursor: pointer;}
.file-upload label{display: inline-block; padding: 10px 15px; text-align: center; border-radius: 10px; font-weight: bold; color: white; background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); background-size:400% 400%; animation: rainbow 4s ease infinite; cursor:pointer; transition: transform 0.2s ease; margin-right: 10px;}
.file-upload label:hover{transform: scale(1.03);}
#file-chosen{display:inline-block; color:#777; font-size:14px; vertical-align: middle; margin-left:5px;}
.media-container img, .media-container video{max-width:100%; max-height:250px; border-radius:10px; cursor:pointer; object-fit:cover; display:block; margin-top:10px;}
#lightbox{display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); justify-content:center; align-items:center; z-index:9999;}
#lightbox img, #lightbox video{max-width:90%; max-height:90%; border-radius:10px;}
.search-bar{position:absolute; top:70px; right:20px; background:white; border:1px solid #ccc; border-radius:8px; padding:5px; display:none; box-shadow:0px 2px 8px rgba(0,0,0,0.2);}
.search-bar input{border:none; outline:none; padding:5px; width:200px;}
.search-results{max-height:150px; overflow-y:auto;}
.search-results div{padding:8px; border-bottom:1px solid #eee; cursor:pointer;}
.search-results div:hover{background:#f0f0f0;}
.mention{color:#007bff; text-decoration:none; font-weight:bold;}
.mention:hover{text-decoration:underline;}
</style>
</head>
<body>

<header>
    <div style="display:flex; align-items:center; gap:15px;">
        <div class="header-logo" onclick="window.location.href='Profile.php?id=<?php echo $id; ?>'">Finstar</div>
        <form method="POST" style="margin:0;">
            <button type="submit" name="logout" style="
                padding:8px 12px;
                border:none;
                border-radius:8px;
                background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
                color:white;
                font-weight:bold;
                cursor:pointer;
                font-size:16px;
            ">Logout</button>
        </form>
    </div>
    <div class="nav-icons">
        <i class="fa-solid fa-house" title="Home" onclick="window.location.href='dashboard.php'"></i>
        <i class="fa-solid fa-magnifying-glass" title="Search" id="searchIcon"></i>
        <i class="fa-solid fa-comment" title="Messages" id="msgIcon" onclick="window.location.href='messages.php'">
            <?php if($unread_count>0): ?>
                <span class="unread-badge" id="unreadCount"><?php echo $unread_count; ?></span>
            <?php endif; ?>
        </i>
        <i class="fa-solid fa-user" title="Profile" onclick="window.location.href='Profile.php?id=<?php echo $id; ?>'"></i>
    </div>
</header>

<div class="search-bar" id="searchBar">
    <input type="text" id="searchInput" placeholder="Search users...">
    <div class="search-results" id="searchResults"></div>
</div>

<div class="container">
    <!-- Create post -->
    <div class="post-box">
        <form method="POST" enctype="multipart/form-data">
            <textarea name="content" placeholder="What’s on your mind?" rows="3"></textarea>
            <div class="file-upload">
                <input type="file" name="media" id="media" accept="image/*,video/*">
                <label for="media">Choose a file</label>
                <span id="file-chosen">No file chosen</span>
            </div>
            <div style="margin-top:10px;">
                <button name="post" type="submit">Post</button>
            </div>
        </form>
    </div>

    <!-- Display posts -->
    <?php while($row=mysqli_fetch_assoc($result)):
        $fname = explode(' ', $row['fullname'])[0];
        $timestamp = date('Y-m-d H:i', strtotime($row['created_at']));
        $content = nl2br(htmlspecialchars($row['content']));
        // Replace mentions with correct profile link
        $content = preg_replace_callback('/@([A-Za-z0-9_]+)/', function($matches) use($usernamesMap) {
            $name = strtolower($matches[1]);
            if(isset($usernamesMap[$name])) {
                return '<a href="Profile.php?id='.$usernamesMap[$name].'" class="mention">@'.$matches[1].'</a>';
            } else {
                return '@'.$matches[1];
            }
        }, $content);
    ?>
    <div class="post-box">
        <div class="post-header">
            <a href="Profile.php?id=<?php echo $row['user_id']; ?>">
                <img src="<?php echo $row['profile_pic'] ?: 'default.jpg'; ?>" class="profile-pic">
            </a>
            <a href="Profile.php?id=<?php echo $row['user_id']; ?>" class="fullname"><?php echo htmlspecialchars($row['fullname']); ?></a>
            <span class="tag">@<?php echo htmlspecialchars($fname); ?></span>
        </div>

        <div class="post-content">
            <?php echo $content; ?>
            <?php if(!empty($row['media'])): ?>
            <div class="media-container">
                <?php if(strpos($row['media'], '.mp4') !== false): ?>
                    <video src="<?php echo $row['media']; ?>" controls></video>
                <?php else: ?>
                    <img src="<?php echo $row['media']; ?>">
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="timestamp"><?php echo $timestamp; ?></div>
    </div>
    <?php endwhile; ?>
</div>

<div id="lightbox">
    <img id="lightbox-img" src="">
    <video id="lightbox-video" controls></video>
</div>

<div id="toastContainer"></div>

<script>
const mediaInput = document.getElementById("media");
const fileChosen = document.getElementById("file-chosen");

mediaInput.addEventListener("change", function() {
    fileChosen.textContent = this.files.length > 0 ? this.files[0].name : "No file chosen";
});

// Lightbox
const lightbox = document.getElementById('lightbox');
const lbImg = document.getElementById('lightbox-img');
const lbVid = document.getElementById('lightbox-video');
document.querySelectorAll('.media-container img, .media-container video').forEach(el=>{
    el.addEventListener('click', ()=>{
        if(el.tagName==='IMG'){
            lbImg.src=el.src; lbImg.style.display='block'; lbVid.style.display='none';
        } else {
            lbVid.src=el.src; lbVid.style.display='block'; lbImg.style.display='none';
        }
        lightbox.style.display='flex';
    });
});
lightbox.addEventListener('click', ()=>{ lightbox.style.display='none'; lbImg.src=''; lbVid.src=''; });

// Search
const searchIcon=document.getElementById('searchIcon');
const searchBar=document.getElementById('searchBar');
const searchInput=document.getElementById('searchInput');
const searchResults=document.getElementById('searchResults');
searchIcon.onclick=()=> searchBar.style.display= searchBar.style.display==='block'?'none':'block';
const users=<?php echo json_encode($users); ?>;
searchInput.addEventListener('input', ()=>{
    const val=searchInput.value.toLowerCase();
    searchResults.innerHTML='';
    if(val.length>0){
        const matches=users.filter(u=>u.fullname.toLowerCase().includes(val));
        matches.forEach(u=>{
            const div=document.createElement('div');
            div.textContent=u.fullname;
            div.onclick=()=>{ window.location.href='Profile.php?id='+u.id; };
            searchResults.appendChild(div);
        });
    }
});

// Toast notifications for new messages
const latestMsgs = <?php echo json_encode($latest_msgs); ?>;
const toastContainer = document.getElementById('toastContainer');

latestMsgs.forEach(msg=>{
    const div = document.createElement('div');
    div.className = 'toast-msg';
    div.textContent = `${msg.content.length>20?msg.content.substr(0,20)+'...':msg.content} from ${msg.sender_name}`;
    toastContainer.appendChild(div);
    setTimeout(()=> div.classList.add('toast-show'), 100);
    setTimeout(()=> div.remove(), 5000);
});
</script>
</body>
</html>
