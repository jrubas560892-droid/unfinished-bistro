<?php //delete.php
require_once 'config.php';

// delete customer
if (isset($_GET['delete_customer'])) {
    $id = (int)$_GET['delete_customer'];

    $stmt = $pdo->prepare("DELETE FROM customers WHERE customer_id = ?");
    $stmt->execute([$id]);

    header("Location: landing.php?tab=customers");
    exit;
}

// delete menu item
if (isset($_GET['delete_item'])) {
    $id = (int)$_GET['delete_item'];

    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE item_id = ?");
    $stmt->execute([$id]);

    header("Location: landing.php?tab=menu");
    exit;
}

// delete order
if (isset($_GET['delete_order'])) {
    $id = (int)$_GET['delete_order'];

    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->execute([$id]);

    header("Location: landing.php?tab=orders");
    exit;
}