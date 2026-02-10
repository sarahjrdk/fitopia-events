<?php
// views/partials/header.php
// Shared header for front and back office.

$isAdmin = $isAdmin ?? false;
$pageTitle = $pageTitle ?? 'Fitopia';
$bodyClass = $isAdmin ? 'back-office' : 'front-office';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="<?php echo $bodyClass; ?>">
<div id="page-loader" class="page-loader">
    <div class="text-center">
        <div class="spinner-border text-success" role="status"></div>
        <div class="mt-2 text-muted">Chargement...</div>
    </div>
</div>
<nav class="navbar navbar-expand-lg navbar-dark <?php echo $isAdmin ? 'bg-primary' : 'bg-success'; ?>">
    <div class="container">
        <a class="navbar-brand" href="index.php?route=events">FITOPIA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php?route=events">Événements</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?route=admin">Back Office</a></li>
            </ul>
            <span class="navbar-text text-white small">Gestion des événements</span>
        </div>
    </div>
</nav>
<main class="container py-4">
