<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $title ?? APP_NAME ?></title>
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include APP_PATH . '/views/layouts/header.php'; ?>
    
    <main class="main-content">
        <?php 
        // Afficher les messages flash
        $flashMessage = null;
        if (isset($_SESSION['flash_message'])) {
            $flashMessage = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
        }
        
        if ($flashMessage): 
        ?>
        <div class="alert alert-<?= escape($flashMessage['type']) ?>" id="flash-message">
            <?= escape($flashMessage['message']) ?>
        </div>
        <?php endif; ?>
        
        <?php echo $content ?? ''; ?>
    </main>
    
    <?php include APP_PATH . '/views/layouts/footer.php'; ?>
    
    <script src="<?= ASSETS_URL ?>/js/main.js"></script>
</body>
</html>
