<?php
ob_start();
?>

<!-- Report Header (Print only) -->
<div class="hidden print-block text-center mb-8 border-b-2 border-double border-gray-800 pb-6">
    <h2 class="text-3xl font-black uppercase text-gray-900 tracking-tight">Sirembe Secondary School</h2>
    <p class="text-lg font-bold text-gray-700">System User Inventory</p>
    <p class="text-sm font-mono mt-2">Generated on: <?= date('d/m/Y') ?></p>
</div>

<!-- Print Controls (No Print) -->
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between no-print gap-4">
    <div>
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">User Inventory Report</h1>
        <p class="text-lg text-gray-600 mt-2">Comprehensive list of all system personnel</p>
    </div>
    <div class="flex items-center space-x-3">
        <a href="<?= url('reports') ?>" class="px-5 py-3 bg-white border border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition flex items-center shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
        </a>
        <button onclick="window.print()" class="px-6 py-3 bg-purple-600 text-white rounded-xl font-bold hover:bg-purple-700 transition shadow-lg flex items-center">
            <i class="fas fa-print mr-2"></i> Print Inventory
        </button>
    </div>
</div>

<!-- Filters (No Print) -->
<div class="bg-white rounded-2xl shadow-xl p-8 mb-10 no-print border border-gray-100">
    <div class="flex items-center mb-6">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 mr-4">
            <i class="fas fa-filter"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800">Filter Personnel</h3>
    </div>
    <form method="GET" action="<?= url('reports/users') ?>" class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
            <select name="department" class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" <?= hasRole(ROLE_HOD) ? 'disabled' : '' ?>>
                <?php if (hasRole(ROLE_ADMIN)): ?>
                    <option value="">All Departments</option>
                <?php endif; ?>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?= $dept['id'] ?>" <?= ($filters['department_id'] ?? '') == $dept['id'] ? 'selected' : '' ?>>
                        <?= $dept['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (hasRole(ROLE_HOD)): ?>
                <input type="hidden" name="department" value="<?= $_SESSION['department_id'] ?>">
            <?php endif; ?>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
            <select name="role" class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Roles</option>
                <option value="admin" <?= ($filters['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="hod" <?= ($filters['role'] ?? '') === 'hod' ? 'selected' : '' ?>>HOD</option>
                <option value="user" <?= ($filters['role'] ?? '') === 'user' ? 'selected' : '' ?>>User</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">User Type</label>
            <select name="user_type" class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Types</option>
                <option value="staff" <?= ($filters['user_type'] ?? '') === 'staff' ? 'selected' : '' ?>>Staff</option>
                <option value="student" <?= ($filters['user_type'] ?? '') === 'student' ? 'selected' : '' ?>>Student</option>
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-filter mr-2"></i> Filter
            </button>
        </div>
    </form>
</div>

<!-- Report Header (Print Only) -->
<div class="hidden print-block print-header-top mb-10 text-center border-b-4 border-gray-900 pb-8 pt-10">
    <h1 class="text-3xl font-black text-gray-900 uppercase tracking-wide leading-tight"><?= APP_NAME ?></h1>
    <h2 class="text-2xl font-bold text-gray-700 mt-4 underline decoration-purple-500 decoration-4 underline-offset-8">User Inventory & Personnel Audit</h2>
    <p class="text-gray-500 mt-4 italic">Official Personnel Record | Generated on <?= date('d M Y H:i:s') ?></p>
</div>

<!-- Users Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden border">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Name</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Email</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Department</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Type</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Role</th>
                    <th class="px-6 py-3 text-center font-semibold text-gray-600 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 font-medium text-gray-900"><?= $user['first_name'] . ' ' . $user['last_name'] ?></td>
                        <td class="px-6 py-3 text-gray-600"><?= $user['email'] ?></td>
                        <td class="px-6 py-3 text-gray-600"><?= $user['phone'] ?: '-' ?></td>
                        <td class="px-6 py-3 text-gray-600"><?= $user['department_name'] ?></td>
                        <td class="px-6 py-3 text-gray-600 capitalize"><?= $user['user_type'] ?></td>
                        <td class="px-6 py-3 text-gray-600 uppercase"><?= $user['role'] ?></td>
                        <td class="px-6 py-3 text-center">
                            <span class="<?= $user['is_active'] ? 'text-green-600' : 'text-red-600' ?>">
                                <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    .print-block { display: block !important; }
    body { background-color: white !important; }
    main { margin-left: 0 !important; padding: 0 !important; margin-top: 0 !important; }
}
</style>

<?php
$content = ob_get_clean();
$pageTitle = 'User Inventory';
include __DIR__ . '/../layouts/main.php';
?>
