<?php
// cart_functions.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function add_to_cart($tovar_id, $quantity = 1) {
    if (isset($_SESSION['cart'][$tovar_id])) {
        $_SESSION['cart'][$tovar_id] += $quantity;
    } else {
        $_SESSION['cart'][$tovar_id] = $quantity;
    }
}

function remove_from_cart($tovar_id) {
    if (isset($_SESSION['cart'][$tovar_id])) {
        unset($_SESSION['cart'][$tovar_id]);
    }
}

function update_cart_quantity($tovar_id, $quantity) {
    if ($quantity <= 0) {
        remove_from_cart($tovar_id);
    } else {
        $_SESSION['cart'][$tovar_id] = $quantity;
    }
}

function get_cart_items() {
    global $link;
    $cart_items = [];
    
    if (!empty($_SESSION['cart']) && isset($link)) {
        $ids = array_keys($_SESSION['cart']);
        $ids_str = implode(',', array_map('intval', $ids));
        
        $query = "SELECT tovars.id, tovars.name, categories.category, tovars.cena, tovars.kol, tovars.srok 
                  FROM tovars, categories 
                  WHERE tovars.id_cat = categories.id_cat 
                  AND tovars.id IN ($ids_str)";
        $result = mysqli_query($link, $query);
        
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $row['quantity'] = $_SESSION['cart'][$row['id']];
                $row['subtotal'] = $row['cena'] * $row['quantity'];
                $cart_items[] = $row;
            }
        }
    }
    
    return $cart_items;
}

function get_cart_total_count() {
    return array_sum($_SESSION['cart']);
}

function get_cart_total_sum() {
    global $link;
    $total = 0;
    
    if (!empty($_SESSION['cart']) && isset($link)) {
        $ids = array_keys($_SESSION['cart']);
        $ids_str = implode(',', array_map('intval', $ids));
        
        $query = "SELECT id, cena FROM tovars WHERE id IN ($ids_str)";
        $result = mysqli_query($link, $query);
        
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $total += $row['cena'] * $_SESSION['cart'][$row['id']];
            }
        }
    }
    
    return $total;
}

function clear_cart() {
    $_SESSION['cart'] = [];
}
?>