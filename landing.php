<?php   //landing.php
require_once 'insert.php';
require_once 'delete.php';
require_once 'select.php';

$tab = $_GET['tab'] ?? 'orders';

function activeTab($name, $tab) {
    return $name === $tab ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>This is my Restaurant Manager</title>
<style>

</style>
</head>
<body>
<div class="container">
  <h1>Bistro Manager Pro</h1>

  <div class="nav">
    <a class="<?= activeTab('orders', $tab) ?>" href="landing.php?tab=orders">Orders</a>
    <a class="<?= activeTab('customers', $tab) ?>" href="landing.php?tab=customers">Customers</a>
    <a class="<?= activeTab('menu', $tab) ?>" href="landing.php?tab=menu">Menu Items</a>
  </div>

  <?php if ($tab === 'customers'): ?>
    <h3>Add New Customer</h3>
    <form method="POST" class="grid">
      <input name="first_name" placeholder="First Name" required>
      <input name="last_name" placeholder="Last Name" required>
      <input name="phone_number" placeholder="Phone Number">
      <button name="add_customer">Add Customer</button>
    </form>

    <table>
      <thead><tr><th>ID</th><th>First</th><th>Last</th><th>Phone</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($customers as $c): ?>
        <tr>
          <td><?= $c['customer_id'] ?></td>
          <td><?= htmlspecialchars($c['first_name']) ?></td>
          <td><?= htmlspecialchars($c['last_name']) ?></td>
          <td><?= htmlspecialchars($c['phone_number'] ?? '') ?></td>
          <td class="action">
            <a href="landing.php?tab=customers&delete_customer=<?= $c['customer_id'] ?>"
               onclick="return confirm('Delete customer?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>

  <?php elseif ($tab === 'menu'): ?>
    <h3>Add Menu Item</h3>
    <form method="POST" class="grid">
      <input name="dish_name" placeholder="Dish Name" required>
      <input name="price" type="number" step="1" placeholder="Price" required>
      <input name="category" placeholder="Category">
      <button name="add_item">Save Item</button>
    </form>

    <table>
      <thead><tr><th>ID</th><th>Dish</th><th>Category</th><th>Price</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($menuItems as $m): ?>
        <tr>
          <td><?= $m['item_id'] ?></td>
          <td><?= htmlspecialchars($m['dish_name']) ?></td>
          <td><?= htmlspecialchars($m['category'] ?? '') ?></td>
          <td>₱<?= number_format((float)$m['price'], 2) ?></td>
          <td class="action">
            <a href="landing.php?tab=menu&delete_item=<?= $m['item_id'] ?>"
               onclick="return confirm('Delete item?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>

  <?php else: ?>
    <h3>Place New Order</h3>
    <form method="POST" class="grid">
      <select name="customer_id" required>
        <option value="">Customer</option>
        <?php foreach ($customers as $c): ?>
          <option value="<?= $c['customer_id'] ?>">
            <?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <select name="item_id" required>
        <option value="">Menu Item</option>
        <?php foreach ($menuItems as $m): ?>
          <option value="<?= $m['item_id'] ?>">
            <?= htmlspecialchars($m['dish_name']) ?> (₱<?= number_format((float)$m['price'], 2) ?>)
          </option>
        <?php endforeach; ?>
      </select>

      <input name="quantity" type="number" min="1" value="1" required>
      <button name="add_order">Submit Order</button>
    </form>


    <table>
      <thead>
        <tr>
          <th>ID</th><th>Customer</th><th>Dish</th><th>Qty</th><th>Total</th><th>Date</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= $o['order_id'] ?></td>
          <td><?= htmlspecialchars($o['customer_name']) ?></td>
          <td><?= htmlspecialchars($o['dish_name']) ?></td>
          <td><?= (int)$o['quantity'] ?></td>
          <td>₱<?= number_format((float)$o['total'], 2) ?></td>
          <td><?= htmlspecialchars($o['order_date']) ?></td>
          <td class="action">
            <a href="landing.php?tab=orders&delete_order=<?= $o['order_id'] ?>"
               onclick="return confirm('Delete order?')">X</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

</div>
</body>
</html>