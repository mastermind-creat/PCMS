<?php
ob_start();
?>

<div class="w-full max-w-md">
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <!-- Logo and Header -->
        <div class="text-center mb-8">
            <div class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white w-16 h-16 rounded-2xl flex items-center justify-center mb-4">
                <i class="fas fa-wallet text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-800"><?= APP_SHORT_NAME ?></h2>
            <p class="text-gray-600 mt-2">Petty Cash Management System</p>
        </div>
        
        <!-- Login Form -->
        <form action="<?= url('auth/login') ?>" method="POST" class="space-y-6">
            <?= csrfField() ?>
            
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400"></i>
                    </div>
                    <input type="email" id="email" name="email" required
                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="your.email@example.com">
                </div>
            </div>
            
            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input type="password" id="password" name="password" required
                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="••••••••">
                </div>
            </div>
            
            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transform hover:scale-[1.02] transition duration-200 shadow-lg">
                <i class="fas fa-sign-in-alt mr-2"></i> Sign In
            </button>
        </form>
        
        <!-- Register Link -->
        <div class="mt-6 text-center">
            <p class="text-gray-600">Don't have an account? 
                <a href="<?= url('auth/register') ?>" class="text-blue-600 hover:text-blue-700 font-semibold">Register here</a>
            </p>
        </div>
        
        <!-- Default Credentials Info -->
        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <p class="text-xs text-blue-800 font-semibold mb-2"><i class="fas fa-info-circle mr-1"></i> Default Credentials:</p>
            <p class="text-xs text-blue-700">Admin: admin@school.ac.ke / password123</p>
            <p class="text-xs text-blue-700">HOD: hod.finance@school.ac.ke / password123</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$pageTitle = 'Login';
include __DIR__ . '/../layouts/main.php';
?>
