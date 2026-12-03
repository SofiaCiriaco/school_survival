<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$me = $_SESSION['user_id'];
$back_link = $_SESSION['role'] . "_dashboard.php";
$users = mysqli_query($conn, "SELECT id, full_name, role FROM users WHERE id != $me");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Survival - Live Chat</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9eff5; padding: 20px; }
        .chat-container { max-width: 650px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        #chat-box { height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 15px; border-radius: 5px; background: #f9fbfd; margin: 15px 0; }
        select, input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .send-row { display: flex; gap: 10px; }
        button { background: #1e3c72; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
<div class="chat-container">
    <div class="top-bar">
        <h3 style="margin:0;">School Survival Live Chat</h3>
        <a href="<?php echo $back_link; ?>">← Back to Dashboard</a>
    </div>

    <label><strong>Select Person to Message:</strong></label>
    <select id="receiver" onchange="loadMessages()">
        <?php while ($u = mysqli_fetch_assoc($users)): ?>
            <option value="<?php echo $u['id']; ?>">
                <?php echo htmlspecialchars($u['full_name']) . " (" . ucfirst($u['role']) . ")"; ?>
            </option>
        <?php endwhile; ?>
    </select>

    <div id="chat-box">Select a user to start chatting...</div>

    <form id="chat-form" class="send-row">
        <input type="text" id="message" placeholder="Type an urgent school message..." required>
        <button type="submit">Send</button>
    </form>
</div>

<script>
function loadMessages() {
    const receiverId = document.getElementById('receiver').value;
    if (!receiverId) return;

    fetch('chat_api.php?with=' + receiverId)
        .then(res => res.text())
        .then(data => {
            const box = document.getElementById('chat-box');
            box.innerHTML = data || "<p style='color:#888;'>No messages yet. Say hello!</p>";
            box.scrollTop = box.scrollHeight;
        });
}

document.getElementById('chat-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const receiverId = document.getElementById('receiver').value;
    const msgInput = document.getElementById('message');

    const formData = new FormData();
    formData.append('send', '1');
    formData.append('receiver_id', receiverId);
    formData.append('message', msgInput.value);

    fetch('chat_api.php', { method: 'POST', body: formData })
        .then(() => {
            msgInput.value = '';
            loadMessages();
        });
});

// Refresh messages automatically every 2 seconds without reloading the page
setInterval(loadMessages, 2000);
loadMessages();
</script>
</body>
</html>
