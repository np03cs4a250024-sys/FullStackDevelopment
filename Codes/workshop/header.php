<?php $pageTitle = $pageTitle ?? 'LearnHub'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | LearnHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="logo">
        <h1>Learn<span>Hub.</span></h1>
        <p>Your Gateway to Knowledge</p>
    </div>
    <nav class="navbar">
        <a href="index.php#home">Home</a>
        <a href="index.php#courses">Courses</a>
        <a href="index.php#resources">Resources</a>
        <a href="index.php#media">Media</a>
        <a href="index.php#about">About</a>
        <a href="add.php">Add Course</a>
    </nav>
</header>

<main id="home" class="container">
<div class="main-content">
