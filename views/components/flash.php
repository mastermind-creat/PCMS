<?php
$success = getFlash('success');
$error = getFlash('error');
$warning = getFlash('warning');
$info = getFlash('info');
?>

<?php if ($success): ?>
<div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm animate-fade-in">
    <div class="flex items-center">
        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
        <div class="flex-1">
            <p class="text-green-800 font-medium"><?= $success ?></p>
        </div>
        <button onclick="this.parentElement.parentElement.remove()" class="text-green-500 hover:text-green-700">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-fade-in">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
        <div class="flex-1">
            <p class="text-red-800 font-medium"><?= $error ?></p>
        </div>
        <button onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php endif; ?>

<?php if ($warning): ?>
<div class="mb-6 bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-lg shadow-sm animate-fade-in">
    <div class="flex items-center">
        <i class="fas fa-exclamation-triangle text-yellow-500 text-xl mr-3"></i>
        <div class="flex-1">
            <p class="text-yellow-800 font-medium"><?= $warning ?></p>
        </div>
        <button onclick="this.parentElement.parentElement.remove()" class="text-yellow-500 hover:text-yellow-700">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php endif; ?>

<?php if ($info): ?>
<div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg shadow-sm animate-fade-in">
    <div class="flex items-center">
        <i class="fas fa-info-circle text-blue-500 text-xl mr-3"></i>
        <div class="flex-1">
            <p class="text-blue-800 font-medium"><?= $info ?></p>
        </div>
        <button onclick="this.parentElement.parentElement.remove()" class="text-blue-500 hover:text-blue-700">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php endif; ?>
