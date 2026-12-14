<?php
session_start();
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include 'db.php';

$me = $_SESSION['user_id'];
$selected_user = isset($_GET['with']) ? (int)$_GET['with'] : null;
$note = '';

// Handle sending a message
if(isset($_POST['send_message']) && isset($_POST['to_id']) && isset($_POST['message'])){
    $to = (int)$_POST['to_id'];
    $msg = mysqli_real_escape_string($conn, trim($_POST['message']));
    if($msg !== ''){
        mysqli_query($conn, "INSERT INTO messages (sender_id, receiver_id, message) VALUES ($me, $to, '$msg')");
        // redirect to keep URL clean and show new message
        header("Location: messages.php?with=$to");
        exit;
    }
}

// Fetch user list (for search and listing)
$all_users_q = mysqli_query($conn, "SELECT id, fullname, profile_pic, email FROM users WHERE id != $me ORDER BY fullname ASC");
$users = [];
while($u = mysqli_fetch_assoc($all_users_q)) $users[] = $u;

// If a conversation partner is selected, fetch messages between them and me
$conversation = [];
$partner = null;
if($selected_user){
    $partner_q = mysqli_query($conn, "SELECT id, fullname, profile_pic FROM users WHERE id=$selected_user LIMIT 1");
    if($partner_q && mysqli_num_rows($partner_q)){
        $partner = mysqli_fetch_assoc($partner_q);
        $msgs_q = mysqli_query($conn, "SELECT * FROM messages WHERE (sender_id=$me AND receiver_id=$selected_user) OR (sender_id=$selected_user AND receiver_id=$me) ORDER BY created_at ASC");
        while($m = mysqli_fetch_assoc($msgs_q)) $conversation[] = $m;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Messages — Finstar</title>
<link href="https://fonts.googleapis.com/css2?family=Grand+Hotel&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
<style>
body{font-family:Arial, sans-serif;background:#fafafa;margin:0}
.header{display:flex;align-items:center;gap:12px;padding:12px 18px;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,0.06)}
.header .logo{font-family:'Grand Hotel',cursive;font-size:28px;cursor:pointer;
  background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:rainbow-fast 2s linear infinite}
.container{display:flex;max-width:1100px;margin:18px auto;gap:16px;padding:0 16px}
.left{width:320px;background:#fff;border-radius:10px;padding:12px;box-shadow:0 2px 6px rgba(0,0,0,0.06)}
.right{flex:1;background:#fff;border-radius:10px;padding:12px;box-shadow:0 2px 6px rgba(0,0,0,0.06);display:flex;flex-direction:column}
.search{display:flex;gap:8px;margin-bottom:10px}
.search input{flex:1;padding:8px;border-radius:8px;border:1px solid #ddd}
.user-row{display:flex;align-items:center;gap:10px;padding:8px;border-radius:8px;cursor:pointer}
.user-row:hover{background:#f6f6f6}
.user-row img{width:44px;height:44px;border-radius:50%;object-fit:cover}
.conv{flex:1;overflow:auto;padding:8px}
.msg{max-width:70%;padding:8px;border-radius:10px;margin-bottom:8px;display:inline-block}
.msg.me{background:#dcf8c6;margin-left:auto}
.msg.them{background:#f0f0f0}
.composer{display:flex;gap:8px;padding-top:8px}
.composer textarea{flex:1;padding:10px;border-radius:8px;border:1px solid #ddd}
.btn{padding:8px 12px;border-radius:8px;border:none;background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);color:#fff;cursor:pointer}
@keyframes rainbow-fast{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
.small-muted{font-size:13px;color:#888}
</style>
</head>
<body>

<header class="header">
  <div class="logo" onclick="window.location.href='dashboard.php'">Finstar</div>
  <div style="margin-left:auto">
    <button class="btn" onclick="window.location.href='dashboard.php'"><i class="fa-solid fa-house"></i></button>
  </div>
</header>

<div class="container">
  <div class="left">
    <div class="search">
      <input type="text" id="searchBox" placeholder="Search by name or email">
      <button class="btn" onclick="doSearch()">Search</button>
    </div>

    <div id="usersList">
      <?php foreach($users as $u): ?>
        <div class="user-row" onclick="openConv(<?php echo $u['id']; ?>)">
          <img src="<?php echo $u['profile_pic'] ? htmlspecialchars($u['profile_pic']) : 'default.jpg'; ?>" alt="">
          <div>
            <div style="font-weight:700"><?php echo htmlspecialchars($u['fullname']); ?></div>
            <div class="small-muted"><?php echo htmlspecialchars(explode(' ',$u['fullname'])[0]); ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="right">
    <?php if(!$partner): ?>
      <div class="small-muted" style="padding:12px">Select a user from the left to start a conversation.</div>
    <?php else: ?>
      <div style="display:flex;align-items:center;gap:12px;border-bottom:1px solid #eee;padding-bottom:8px;">
         <img src="<?php echo $partner['profile_pic'] ? htmlspecialchars($partner['profile_pic']) : 'default.jpg'; ?>" style="width:48px;height:48px;border-radius:50%;object-fit:cover">
         <div>
            <div style="font-weight:700"><?php echo htmlspecialchars($partner['fullname']); ?></div>
            <div class="small-muted">@<?php echo htmlspecialchars(explode(' ',$partner['fullname'])[0]); ?></div>
         </div>
         <div style="margin-left:auto"><a href="Profile.php?id=<?php echo $partner['id']; ?>" class="small-muted">View Profile</a></div>
      </div>

      <div class="conv" id="conversation">
        <?php foreach($conversation as $m): 
            $mine = $m['sender_id'] == $me;
            $ts = date('Y-m-d H:i', strtotime($m['created_at']));
        ?>
          <div style="display:flex;flex-direction:column;align-items:<?php echo $mine ? 'flex-end' : 'flex-start'; ?>;">
            <div class="msg <?php echo $mine ? 'me' : 'them'; ?>"><?php echo nl2br(htmlspecialchars($m['message'])); ?></div>
            <div class="small-muted" style="font-size:11px;margin-bottom:8px;"><?php echo $ts; ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <form method="POST" class="composer">
        <input type="hidden" name="to_id" value="<?php echo $partner['id']; ?>">
        <textarea name="message" rows="2" placeholder="Write a message..." required></textarea>
        <button class="btn" name="send_message">Send</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<script>
function openConv(id){
  window.location.href = 'messages.php?with=' + id;
}

function doSearch(){
  const q = document.getElementById('searchBox').value.toLowerCase();
  const users = <?php echo json_encode($users); ?>;
  const container = document.getElementById('usersList');
  container.innerHTML = '';
  const results = users.filter(u => u.fullname.toLowerCase().includes(q) || (u.email && u.email.toLowerCase().includes(q)));
  if(results.length === 0){
    container.innerHTML = '<div class="small-muted">No users found.</div>';
    return;
  }
  results.forEach(u=>{
    const div = document.createElement('div');
    div.className = 'user-row';
    div.onclick = ()=> openConv(u.id);
    div.innerHTML = `<img src="${u.profile_pic ? u.profile_pic : 'default.jpg'}"><div><div style="font-weight:700">${u.fullname}</div><div class="small-muted">@${u.fullname.split(' ')[0]}</div></div>`;
    container.appendChild(div);
  });
}

// auto-scroll conversation to bottom
const convEl = document.getElementById('conversation');
if(convEl) convEl.scrollTop = convEl.scrollHeight;
</script>

</body>
</html>
