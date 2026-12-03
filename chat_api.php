<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit();
}

$me = $_SESSION['user_id'];

// Send a new message
if (isset($_POST['send']) && !empty(trim($_POST['message']))) {
    $receiver = intval($_POST['receiver_id']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "INSERT INTO messages (sender_id, receiver_id, message_text) VALUES ($me, $receiver, '$msg')");
    exit();
}

// Fetch messages between logged-in user and selected recipient
if (isset($_GET['with'])) {
    $other = intval($_GET['with']);
    $sql = "SELECT messages.*, users.full_name 
            FROM messages 
            JOIN users ON messages.sender_id = users.id 
            WHERE (sender_id = $me AND receiver_id = $other) 
               OR (sender_id = $other AND receiver_id = $me) 
            ORDER BY sent_at ASC";
    $res = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($res)) {
        $align = ($row['sender_id'] == $me) ? "text-align:right; color:#1e3c72;" : "text-align:left; color:#333;";
        echo "<div style='margin-bottom:8px; $align'>
                <strong>" . htmlspecialchars($row['full_name']) . ":</strong> 
                " . htmlspecialchars($row['message_text']) . "
              </div>";
    }
}
?>
