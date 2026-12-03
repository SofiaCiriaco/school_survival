<?php
session_start();
include 'db.php';

// Protect page: only students can enter
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$order_msg = "";

// CREATE ORDER & DEDUCT STOCK
if (isset($_POST['order_item'])) {
    $product_id = intval($_POST['product_id']);
    $qty = intval($_POST['quantity']);

    $check = mysqli_query($conn, "SELECT stock_quantity, item_name FROM products WHERE id = $product_id");
    $prod = mysqli_fetch_assoc($check);

    if ($prod && $prod['stock_quantity'] >= $qty && $qty > 0) {
        mysqli_query($conn, "INSERT INTO orders (student_id, product_id, quantity) VALUES ($student_id, $product_id, $qty)");
        mysqli_query($conn, "UPDATE products SET stock_quantity = stock_quantity - $qty WHERE id = $product_id");
        $order_msg = "<p style='color:green;'>Pre-ordered {$qty}x {$prod['item_name']}! Stock updated.</p>";
    } else {
        $order_msg = "<p style='color:red;'>Not enough stock available for that quantity.</p>";
    }
}

// READ Lessons/Tasks and Store Products
$lessons = mysqli_query($conn, "SELECT lessons_tasks.*, users.full_name AS teacher_name FROM lessons_tasks JOIN users ON lessons_tasks.teacher_id = users.id ORDER BY created_at DESC");
$products = mysqli_query($conn, "SELECT * FROM products WHERE stock_quantity > 0");
$my_orders = mysqli_query($conn, "SELECT orders.*, products.item_name, products.price FROM orders JOIN products ON orders.product_id = products.id WHERE student_id = $student_id ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - School Survival</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9eff5; margin: 0; padding: 20px; }
        .container { max-width: 950px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 30px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #1e3c72; color: white; }
        button { background: #28a745; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; }
        input[type="number"] { width: 60px; padding: 5px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>School Survival: Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
        <div>
            <a href="chat.php" style="margin-right: 15px; color: #1e3c72; font-weight: bold;">Live Chat</a>
            <a href="logout.php" style="color: #d9534f; font-weight: bold;">Logout</a>
        </div>
    </div>

    <h3>1. Active Lessons, Tasks & Deadlines</h3>
    <table>
        <tr>
            <th>Type</th>
            <th>Title</th>
            <th>Details</th>
            <th>Teacher</th>
            <th>Deadline</th>
        </tr>
        <?php while ($l = mysqli_fetch_assoc($lessons)): ?>
        <tr>
            <td><strong><?php echo strtoupper($l['type']); ?></strong></td>
            <td><?php echo htmlspecialchars($l['title']); ?></td>
            <td><?php echo htmlspecialchars($l['description']); ?></td>
            <td><?php echo htmlspecialchars($l['teacher_name']); ?></td>
            <td><?php echo $l['deadline'] ? $l['deadline'] : 'None'; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3>2. Canteen & Bookstore Pre-Order (Manage Scarce Resources)</h3>
    <?php echo $order_msg; ?>
    <table>
        <tr>
            <th>Item</th>
            <th>Store</th>
            <th>Price</th>
            <th>Stocks Left</th>
            <th>Reserve Now</th>
        </tr>
        <?php while ($p = mysqli_fetch_assoc($products)): ?>
        <tr>
            <td><?php echo htmlspecialchars($p['item_name']); ?></td>
            <td><?php echo ucfirst($p['category']); ?></td>
            <td>₱<?php echo number_format($p['price'], 2); ?></td>
            <td><strong><?php echo $p['stock_quantity']; ?></strong></td>
            <td>
                <form method="POST" style="margin:0;">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $p['stock_quantity']; ?>">
                    <button type="submit" name="order_item">Pre-Order</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3>3. My Pre-Orders</h3>
    <table>
        <tr>
            <th>Item</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
        <?php while ($o = mysqli_fetch_assoc($my_orders)): ?>
        <tr>
            <td><?php echo htmlspecialchars($o['item_name']); ?></td>
            <td><?php echo $o['quantity']; ?></td>
            <td>₱<?php echo number_format($o['price'] * $o['quantity'], 2); ?></td>
            <td><strong><?php echo strtoupper($o['status']); ?></strong></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>