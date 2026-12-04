<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$judulHalaman = $judulHalaman ?? 'PromptPedia';
$deskripsiHalaman = $deskripsiHalaman ?? 'Tutorial AI praktis dan kumpulan prompt siap pakai.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?></title>
    <meta name="description" content="<?= e($deskripsiHalaman) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/">PromptPedia</a>
    </div>
</nav>
<main class="container my-4">