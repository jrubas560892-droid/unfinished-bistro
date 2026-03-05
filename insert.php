<?php   //insert.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Add Customer
    if (isset($_POST['add_customer'])) {
        $first = trim($_POST['first_name'] ?? '');
        $last  = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone_number'] ?? '');

        $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
        $stmt->execute([$first, $last, $phone]);

        header("Location: landing.php?tab=customers");
        exit;
    }

    // Add Menu Item
    if (isset($_POST['add_item'])) {
        $dish     = trim($_POST['dish_name'] ?? '');
        $price    = (float)($_POST['price'] ?? 0);
        $category = trim($_POST['category'] ?? '');

        // if category empty, store NULL (since your category allows NULL)
        $category = $category === '' ? null : $category;

        $stmt = $pdo->prepare("INSERT INTO menuitems (dish_name, price, category) VALUES (?, ?, ?)");
        $stmt->execute([$dish, $price, $category]);

        header("Location: landing.php?tab=menu");
        exit;
    }

    // Add Order
    if (isset($_POST['add_order'])) {
        $customer_id = (int)($_POST['customer_id'] ?? 0);
        $item_id     = (int)($_POST['item_id'] ?? 0);
        $qty         = (int)($_POST['quantity'] ?? 1);

        // order_date exists in your table, so we insert NOW()
        $stmt = $pdo->prepare("INSERT INTO orders (customer_id, item_id, order_date, quantity) VALUES (?, ?, NOW(), ?)");
        $stmt->execute([$customer_id, $item_id, $qty]);

        header("Location: landing.php?tab=orders");
        exit;
    }
}