<?php
// Variables set by each page BEFORE including this file:
// $pageTitle   = text shown in the browser tab
// $currentPage = used to highlight the active link in the navbar
if (!isset($pageTitle)) { $pageTitle = "Stardew Valley"; }
if (!isset($currentPage)) { $currentPage = ""; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $pageTitle; ?> | Stardew Valley</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Pixelify+Sans:wght@500;700&display=swap" rel="stylesheet">

    <!-- Our own CSS (must come AFTER Bootstrap so it can override it) -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark site-nav">
    <div class="container">
        <a class="navbar-brand" href="index.php">Stardew Valley</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentPage == 'home') echo 'active'; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentPage == 'about') echo 'active'; ?>" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentPage == 'gameplay') echo 'active'; ?>" href="gameplay.php">Gameplay</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentPage == 'why') echo 'active'; ?>" href="why-play.php">Why Play?</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentPage == 'gallery') echo 'active'; ?>" href="gallery.php">Gallery</a>
                </li>
            </ul>
        </div>
    </div>
</nav>