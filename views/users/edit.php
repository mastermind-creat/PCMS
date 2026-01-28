<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8">
    <a href="<?= url('users') ?>" class="text-blue-600 hover:text-blue-700 font-medium mb-4 inline-block">
        <i class="fas fa-arrow-left mr-2"></i> Back to Users
    </a>
    <h1 class="text-3xl font-bold text-gray-800">Edit User</h1>
    <p class="text-gray-600 mt-2">Update user information</p>
</div>

<!-- Edit Form -->
<div class="bg-white rounded-xl shadow-lg p-8 max-w-2xl">
    <form action="<?= url('users/update') ?>" method="POST">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
        
        <!-- Email -->
        <div class="mt-6">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
            <input type="email" id="email" name="email" required
                   value="<?= $user['email'] ?>"
                   class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        
        <!-- Phone -->
        <div class="mt-6">
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
            <input type="tel" id="phone" name="phone"
                   value="<?= $user['phone'] ?>"
                   class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        
        <!-- User Type -->
        <div class="mt-6">
            <label for="user_type" class="block text-sm font-medium text-gray-700 mb-2">User Type *</label>
            <div class="flex space-x-6">
                <label class="flex items-center cursor-pointer">
                    <input type="radio" name="user_type" value="staff" <?= $user['user_type'] === 'staff' ? 'checked' : '' ?>
                           class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                    <span class="ml-2 text-gray-700">Staff</span>
                </label>
                <label class="flex items-center cursor-pointer">
                    <input type="radio" name="user_type" value="student" <?= $user['user_type'] === 'student' ? 'checked' : '' ?>
                           class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                    <span class="ml-2 text-gray-700">Student</span>
                </label>
            </div>
        </div>
        
        <?php $isAdmin = getCurrentUserRole() === ROLE_ADMIN; ?>
        
        <?php if ($isAdmin): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- Role -->
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                <select id="role" name="role" required
                        class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="hod" <?= $user['role'] === 'hod' ? 'selected' : '' ?>>HOD</option>
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                </select>
            </div>
            
            <!-- Department -->
            <div>
                <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Department *</label>
                <select id="department_id" name="department_id" required
                        class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>" <?= $user['department_id'] == $dept['id'] ? 'selected' : '' ?>>
                            <?= $dept['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <!-- Status -->
        <div class="mt-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" <?= $user['is_active'] ? 'checked' : '' ?>
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <span class="ml-2 text-sm font-medium text-gray-700">Active User</span>
            </label>
        </div>
        <?php endif; ?>
        
        <!-- Password -->
        <div class="mt-6">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">New Password (leave blank to keep current)</label>
            <div class="relative">
                <input type="password" id="password" name="password"
                       class="block w-full px-4 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <button type="button" class="password-toggle absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition z-10 cursor-pointer" 
                        data-target="password">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <p class="mt-1 text-xs text-gray-500">Minimum <?= PASSWORD_MIN_LENGTH ?> characters if changing</p>
        </div>
        
        <!-- Submit Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-6 mt-6 border-t">
            <a href="<?= url('users') ?>" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition">
                <i class="fas fa-save mr-2"></i> Update User
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
$pageTitle = 'Edit User';
include __DIR__ . '/../layouts/main.php';
?>
