<?php

function validateNumber($number) {
    if (!is_numeric($number) || $number < 0) {
        die("Invalid input: Negative values are not allowed.");
    }
    return $number;
}

function computeTotal($price, $qty) {
    return $price * $qty;
}

function redirect($page) {
    header("Location: $page");
    exit();
}
?>