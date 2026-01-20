<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../helpers/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? APP_NAME ?> - <?= APP_SHORT_NAME ?></title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= asset('css/custom.css') ?>">
    
    <style>
        /* Custom Tailwind configuration */
        @layer utilities {
            .text-balance {
                text-wrap: balance;
            }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Loading Overlay -->
    <div id="loading-overlay" class="no-print">
        <div class="flex flex-col items-center">
            <div class="spinner mb-4"></div>
            <p class="text-gray-600 font-medium">Processing...</p>
        </div>
    </div>
    
    <?php if (isAuthenticated()): ?>
        <!-- Navbar -->
        <?php include __DIR__ . '/../components/navbar.php'; ?>
        
        <div class="flex">
            <!-- Sidebar -->
            <?php include __DIR__ . '/../components/sidebar.php'; ?>
            
            <!-- Main Content -->
            <main class="flex-1 p-6 lg:ml-64 mt-16">
                <!-- Flash Messages -->
                <?php include __DIR__ . '/../components/flash.php'; ?>
                
                <!-- Page Content -->
                <div class="max-w-7xl mx-auto">
                    <?php echo $content ?? ''; ?>
                </div>
            </main>
        </div>
    <?php else: ?>
        <!-- Guest Layout -->
        <main class="min-h-screen flex items-center justify-center p-4">
            <!-- Flash Messages -->
            <?php include __DIR__ . '/../components/flash.php'; ?>
            
            <!-- Page Content -->
            <?php echo $content ?? ''; ?>
        </main>
    <?php endif; ?>
    
    <!-- Custom JavaScript -->
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
