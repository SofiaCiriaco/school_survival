<?php
session_start();
include 'db.php';

// Protect page: only bookstore sellers can enter
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'bookstore') {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['user_id'];
$msg = "";

// CREATE: Add school supply item
if (isset($_POST['add_product'])) {
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock_quantity']);

    $sql = "INSERT INTO products (vendor_id, item_name, category, price, stock_quantity) 
            VALUES ('$vendor_id', '$item_name', 'bookstore', '$price', '$stock')";
    if (mysqli_query($conn, $sql)) {
        $msg = "<p style='color:green;'>Bookstore supply added!</p>";
    }
}

// UPDATE: Update stock quantity
if (isset($_POST['update_stock'])) {
    $prod_id = intval($_POST['product_id']);
    $new_stock = intval($_POST['new_stock']);
    mysqli_query($conn, "UPDATE products SET stock_quantity = $new_stock WHERE id = $prod_id AND vendor_id = $vendor_id");
    $msg = "<p style='color:green;'>Stock updated!</p>";
}

// UPDATE: Change student order status
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id = $order_id");
}

// DELETE: Remove item
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM products WHERE id = $del_id AND vendor_id = $vendor_id");
    header("Location: bookstore_dashboard.php");
    exit();
}

$items = mysqli_query($conn, "SELECT * FROM products WHERE vendor_id = $vendor_id AND category = 'bookstore'");
$orders = mysqli_query($conn, "SELECT orders.*, products.item_name, users.full_name AS student_name 
                               FROM orders 
                               JOIN products ON orders.product_id = products.id 
                               JOIN users ON orders.student_id = users.id 
                               WHERE products.vendor_id = $vendor_id ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bookstore Dashboard - School Survival</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9eff5; margin: 0; padding: 20px; }
        .container { max-width: 950px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        input, select { padding: 7px; margin: 5px 0 12px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #1e3c72; color: white; padding: 8px 14px; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 25px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #1e3c72; color: white; }
        .btn-del { background: #d9534f; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Bookstore Seller: <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
        <div>
            <a href="chat.php" style="margin-right: 15px; color: #1e3c72; font-weight: bold;">Live Chat</a>
            <a href="logout.php" style="color: #d9534f; font-weight: bold;">Logout</a>
        </div>
    </div>

    <h3>Add School Supply / Book</h3>
    <?php echo $msg; ?>
    <form method="POST">
        <input type="text" name="item_name" placeholder="Supply Name (e.g., Yellow Pad Paper)" required>
        <input type="number" step="0.01" name="price" placeholder="Price (₱)" required>
        <input type="number" name="stock_quantity" placeholder="Stocks Available" required>
        <button type="submit" name="add_product">Add Supply</button>
    </form>

    <h3>Manage Bookstore Inventory</h3>
    <table>
        <tr>
            <th>Item</th>
            <th>Price</th>
            <th>Current Stock</th>
            <th>Action</th>
        </tr>
        <?php while ($p = mysqli_fetch_assoc($items)): ?>
        <tr>
            <td><?php echo htmlspecialchars($p['item_name']); ?></td>
            <td>₱<?php echo number_format($p['price'], 2); ?></td>
            <td>
                <form method="POST" style="margin:0; display:flex; gap:5px;">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <input type="number" name="new_stock" value="<?php echo $p['stock_quantity']; ?>" style="width:70px; margin:0;">
                    <button type="submit" name="update_stock">Update</button>
                </form>
            </td>
            <td><a href="?delete=<?php echo $p['id']; ?>" class="btn-del" onclick="return confirm('Remove item?');">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3>Student Supply Pre-Orders</h3>
    <table>
        <tr>
            <th>Student</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Status</th>
            <th>Update Order</th>
        </tr>
        <?php while ($o = mysqli_fetch_assoc($orders)): ?>
        <tr>
            <td><?php echo htmlspecialchars($o['student_name']); ?></td>
            <td><?php echo htmlspecialchars($o['item_name']); ?></td>
            <td><?php echo $o['quantity']; ?></td>
            <td><strong><?php echo strtoupper($o['status']); ?></strong></td>
            <td>
                <form method="POST" style="margin:0; display:flex; gap:5px;">
                    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                    <select name="status" style="margin:0;">
                        <option value="pending" <?php if($o['status']=='pending') echo 'selected'; ?>>Pending</option>
                        <option value="ready" <?php if($o['status']=='ready') echo 'selected'; ?>>Ready for Pickup</option>
                        <option value="completed" <?php if($o['status']=='completed') echo 'selected'; ?>>Completed</option>
                        <option value="cancelled" <?php if($o['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status">Save</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
