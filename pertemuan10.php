<?php
session_start();

if (!isset($_SESSION['data'])){
    $_SESSION['data'] = [];
}

if (isset($_GET['hapus'])){
    $index = $_GET['hapus'];
    unset($_SESSION['data'][$index]);
    $_SESSION['data'] = array_values($_SESSION['data']);
}

$editData = null;

?>