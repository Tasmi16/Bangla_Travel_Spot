<?php
require_once __DIR__.'/functions.php';
$page_title=$page_title??'Bangla Travel Spot';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=e($page_title)?> | Bangla Travel Spot</title>
    <link rel="stylesheet" href="<?=url('assets/css/style.css')?>">
    <link rel="stylesheet" href="<?=url('assets/css/footer.css')?>">
    <script defer src="<?=url('assets/js/app.js')?>"></script>
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?=url('index.php')?>">
        <span class="brand-mark" aria-hidden="true">◆</span>
        <span>Bangla<br><b>Travel Spot</b></span>
    </a>
    <button class="menu-toggle" type="button" aria-label="Open menu">☰</button>
    <nav class="nav" aria-label="Main navigation">
        <a href="<?=url('index.php')?>">Home</a>
        <a href="<?=url('auth/login.php')?>">User Login</a>
        <a href="<?=url('auth/register.php')?>">Register</a>
    </nav>
    <div class="nav-actions">
        <a class="btn btn-login btn-small" href="<?=url('auth/login.php')?>">User Login</a>
        <a class="btn btn-primary btn-small" href="<?=url('auth/register.php')?>">Register</a>
    </div>
</header>
<main class="main-wrap">
