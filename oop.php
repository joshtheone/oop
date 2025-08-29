<?php
include './database/connection.php';
include './App/helpers.php';
include './App/Models/Order.php';

$user = authUser();

// $order = new Order();
// $order->user_id = $user['id'];
// $order->item = 'Laptop';
// $order->create();


foreach ($user->orders() as $order) {
    echo "<pre>";
    print_r($order);
    echo "</pre>";
}
