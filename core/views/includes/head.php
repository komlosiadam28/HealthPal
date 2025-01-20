<!DOCTYPE html>
<html lang="<?php echo (CONFIG["lang"]) ?>">

<head>
    <meta charset="<?php echo (CONFIG["charset"]) ?>">
    <meta name="description" content="<?php echo $route['description']; ?>">
    <meta name="keywords" content="<?php echo $route['keywords']; ?>">
    <meta name='author' content="Csuhaj Zsolt, Schlégl Krisztián, Komlósi Ádám">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo $route['title'] == "404 - A keresett oldal nem található" || $route['title'] == "403 - Hozzáférés megtagadva" || $route['title'] == "Nem elérhető" ? "<meta name='robots' content='noindex, nofollow'>" : '' ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <title><?php echo $route['title'] . (CONFIG["title"]) ?></title>
</head>
<body>