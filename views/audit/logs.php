<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8 flex justify-between items-center no-print">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Audit Logs</h1>
        <p class="text-gray-600 mt-2">System activity and accountability tracking</p>
    </div>
    <button onclick="window.print()" class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg flex items-center">
        <i class="fas fa-print mr-2"></i> Print Audit Trail
    </button>
</div>

<!-- Print Header (Print Only) -->
<div class="hidden print-block print-header-top mb-10 text-center border-b-4 border-gray-900 pb-8 pt-10">
    <h1 class="text-3xl font-black text-gray-900 uppercase tracking-wide leading-tight"><?= APP_NAME ?></h1>
    <h2 class="text-2xl font-bold text-gray-700 mt-4 underline decoration-indigo-500 decoration-4 underline-offset-8">System Audit Trail & Accountability Log</h2>
    <div class="mt-4 text-gray-500 italic text-sm">
        <?php if (!empty($filters['start_date']) && !empty($filters['end_date'])): ?>
            Period: <?= formatDate($filters['start_date']) ?> - <?= formatDate($filters['end_date']) ?>
        <?php else: ?>
            Full System History (Most Recent 100 Entries)
        <?php endif; ?>
    </div>
    <p class="text-xs text-gray-400 mt-6">Generated on <?= date('d M Y H:i:s') ?> | Certified Official Record</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-lg p-6 mb-6 no-print border">
    <form method="GET" action="<?= url('audit') ?>" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="lg:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Search Description</label>
            <input type="text" name="search" placeholder="Action or details..." value="<?= $filters['search'] ?? '' ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
            <select name="user" class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Users</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?= $user['id'] ?>" <?= ($filters['user_id'] ?? '') == $user['id'] ? 'selected' : '' ?>>
                        <?= $user['first_name'] . ' ' . $user['last_name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
            <select name="action" class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Actions</option>
                <option value="LOGIN" <?= ($filters['action'] ?? '') === 'LOGIN' ? 'selected' : '' ?>>Login</option>
                <option value="LOGOUT" <?= ($filters['action'] ?? '') === 'LOGOUT' ? 'selected' : '' ?>>Logout</option>
                <option value="CREATE_REQUEST" <?= ($filters['action'] ?? '') === 'CREATE_REQUEST' ? 'selected' : '' ?>>Create Request</option>
                <option value="APPROVE_REQUEST" <?= ($filters['action'] ?? '') === 'APPROVE_REQUEST' ? 'selected' : '' ?>>Approve Request</option>
                <option value="REJECT_REQUEST" <?= ($filters['action'] ?? '') === 'REJECT_REQUEST' ? 'selected' : '' ?>>Reject Request</option>
                <option value="DISBURSE_FUNDS" <?= ($filters['action'] ?? '') === 'DISBURSE_FUNDS' ? 'selected' : '' ?>>Disburse Funds</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
            <input type="date" name="start_date" value="<?= $filters['start_date'] ?? '' ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
            <input type="date" name="end_date" value="<?= $filters['end_date'] ?? '' ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="lg:col-span-6 flex justify-end space-x-2">
            <a href="<?= url('audit') ?>" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">Reset</a>
            <button type="submit" class="px-8 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-filter mr-2"></i> Apply Filters
            </button>
        </div>
    </form>
</div>

<!-- Audit Logs Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden border">
    <?php if (empty($logs)): ?>
        <div class="text-center py-16">
            <i class="fas fa-history text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No Logs Found</h3>
            <p class="text-gray-500">No audit logs match your criteria</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Timestamp</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">User</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Action</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Description</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase no-print">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600"><?= formatDateTime($log['created_at']) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <p class="text-sm font-bold text-gray-900"><?= $log['user_name'] ?? 'System' ?></p>
                                    <?php if (isset($log['email'])): ?>
                                        <p class="text-[10px] text-gray-400"><?= $log['email'] ?></p>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase bg-blue-100 text-blue-800 border border-blue-200">
                                    <?= str_replace('_', ' ', $log['action']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-700"><?= $log['description'] ?? '-' ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap no-print">
                                <span class="text-xs text-gray-500 font-mono"><?= $log['ip_address'] ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
@media print {
    .lg\:lg\:col-span-6 { grid-column: span 6 / span 6; }
    th { background-color: #f3f4f6 !important; -webkit-print-color-adjust: exact; }
}
</style>

<?php
$content = ob_get_clean();
$pageTitle = 'Audit Logs';
include __DIR__ . '/../layouts/main.php';
?>
