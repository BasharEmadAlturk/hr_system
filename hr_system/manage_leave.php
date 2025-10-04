<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
if(!in_array($role, ['admin','hr'])){
    header('Location: leaves.php'); exit;
}

if(isset($_GET['approve'])){
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE leaves SET status='Approved' WHERE id=$id");
}

if(isset($_GET['reject'])){
    $id = (int)$_GET['reject'];
    $conn->query("UPDATE leaves SET status='Rejected' WHERE id=$id");
}

header('Location: leaves.php'); exit;
?>
