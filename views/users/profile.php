<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">My Profile</h1>
    <p class="text-gray-600 mt-2">Manage your account information</p>
</div>

<!-- Profile Form -->
<div class="bg-white rounded-xl shadow-lg p-8 max-w-2xl">
    <form action="<?= url('profile/update') ?>" method="POST">
        <?= csrfField() ?>
        
        <!-- User Info Display -->
        <div class="mb-6 pb-6 border-b">
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center text-white text-2xl font-bold">
                    <?= strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)) ?>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800"><?= $user['first_name'] . ' ' . $user['last_name'] ?></h2>
                    <p class="text-gray-600"><?= $user['email'] ?></p>
                    <p class="text-sm text-gray-500 capitalize mt-1">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $user['role'] === 'admin' ? 'bg-red-100 text-red-800' : ($user['role'] === 'hod' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800') ?>">
                            <?= strtoupper($user['role']) ?>
                        </span>
                        • <?= $user['department_name'] ?>
                    </p>
                </div>
            </div>
        </div>
        
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- First Name -->
            <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                <input type="text" id="first_name" name="first_name" required
                       value="<?= $user['first_name'] ?>"
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            
            <!-- Last Name -->
            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                <input type="text" id="last_name" name="last_name" required
                       value="<?= $user['last_name'] ?>"
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        
        <!-- Email (Read-only) -->
        <div class="mb-6">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
            <input type="email" id="email" value="<?= $user['email'] ?>" disabled
                   class="block w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 cursor-not-allowed">
            <p class="mt-1 text-xs text-gray-500">Email cannot be changed</p>
        </div>
        
        <!-- Phone -->
        <div class="mb-6">
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
            <input type="tel" id="phone" name="phone"
                   value="<?= $user['phone'] ?>"
                   class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                   placeholder="+254712345678">
        </div>
        
        <!-- Change Password Section -->
        <div class="mt-8 pt-6 border-t">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Change Password</h3>
            <p class="text-sm text-gray-600 mb-4">Leave blank if you don't want to change your password</p>
            
            <!-- Current Password -->
            <div class="mb-4">
                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                <div class="relative">
                    <input type="password" id="current_password" name="current_password"
                           class="block w-full px-4 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <button type="button" class="password-toggle absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition z-10 cursor-pointer" 
                            data-target="current_password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- New Password -->
                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                    <div class="relative">
                        <input type="password" id="new_password" name="new_password"
                               class="block w-full px-4 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <button type="button" class="password-toggle absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition z-10 cursor-pointer" 
                                data-target="new_password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Minimum <?= PASSWORD_MIN_LENGTH ?> characters</p>
                </div>
                
                <!-- Confirm Password -->
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                    <div class="relative">
                        <input type="password" id="confirm_password" name="confirm_password"
                               class="block w-full px-4 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <button type="button" class="password-toggle absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition z-10 cursor-pointer" 
                                data-target="confirm_password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Submit Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-6 mt-6 border-t">
            <a href="<?= url('dashboard') ?>" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition">
                <i class="fas fa-save mr-2"></i> Update Profile
            </button>
        </div>
    </form>
</div>

<!-- Logout Section -->
<div class="mt-8 bg-red-50 rounded-xl shadow-lg p-8 max-w-2xl border border-red-100">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-bold text-red-800">Sign Out</h3>
            <p class="text-sm text-red-600">Finished for today? Securely log out of your account.</p>
        </div>
        <a href="<?= url('auth/logout') ?>" class="px-6 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition shadow-md">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout Now
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
$pageTitle = 'My Profile';
include __DIR__ . '/../layouts/main.php';
?>
