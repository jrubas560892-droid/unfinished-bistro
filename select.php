<?php   //select.php
require_once 'config.php';

// customers list
$customers = $pdo->query("
    SELECT customer_id, first_name, last_name, phone_number
    FROM customers
    ORDER BY customer_id DESC
")->fetchAll();

// menu list
$menuItems = $pdo->query("
    SELECT item_id, dish_name, price, category
    FROM menuitems
    ORDER BY item_id DESC
")->fetchAll();

// orders list (JOIN) - uses your exact attributes
$orders = $pdo->query("
    SELECT 
      o.order_id,
      CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
      c.phone_number,
      m.dish_name,
      m.category,
      m.price,
      o.quantity,
      (m.price * o.quantity) AS total,
      o.order_date
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    JOIN menuitems m ON o.item_id = m.item_id
    ORDER BY o.order_id DESC
")->fetchAll();