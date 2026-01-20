<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$role = getCurrentUserRole();

/**
 * Helper to check if a path is active
 */
function isPathActive($path, $currentPath) {
    // Exact match or starts with path plus slash
    $urlPath = parse_url(url($path), PHP_URL_PATH);
    return ($currentPath === $urlPath) || (strpos($currentPath, $urlPath . '/') === 0);
}
?>

<aside id="sidebar" class="fixed left-0 top-16 h-[calc(100vh-4rem)] w-64 bg-white shadow-xl transform -translate-x-full lg:translate-x-0 transition-all duration-300 ease-in-out z-40 flex flex-col border-r border-gray-100 no-print">
    <nav class="flex-1 p-4 space-y-1 overflow-y-auto custom-scrollbar">
        
        <!-- General Section -->
        <div class="mb-6">
            <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Menu</p>
            
            <a href="<?= url('dashboard') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('dashboard', $currentPath) ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' ?>">
                <i class="fas fa-th-large w-5"></i>
                <span class="font-semibold text-sm">Dashboard</span>
            </a>
            
            <a href="<?= url('requests') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('requests', $currentPath) && !isPathActive('requests/create', $currentPath) ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' ?>">
                <i class="fas fa-file-invoice-dollar w-5"></i>
                <span class="font-semibold text-sm">My Requests</span>
            </a>
            
            <a href="<?= url('requests/create') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('requests/create', $currentPath) ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' ?>">
                <i class="fas fa-plus-circle w-5"></i>
                <span class="font-semibold text-sm">New Request</span>
            </a>
        </div>
        
        <?php if ($role === ROLE_HOD): ?>
        <!-- HOD Section -->
        <div class="mb-6">
            <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">HOD Management</p>
            
            <a href="<?= url('approvals/queue') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('approvals', $currentPath) ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' ?>">
                <i class="fas fa-check-double w-5"></i>
                <span class="font-semibold text-sm flex-1">Approval Queue</span>
                <?php if (($count = getPendingApprovalsCount($_SESSION['department_id'] ?? null)) > 0): ?>
                    <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">
                        <?= $count ?>
                    </span>
                <?php endif; ?>
            </a>
            
            <a href="<?= url('users') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('users', $currentPath) ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' ?>">
                <i class="fas fa-users w-5"></i>
                <span class="font-semibold text-sm">Staff Directory</span>
            </a>
            
            <a href="<?= url('reports') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('reports', $currentPath) ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' ?>">
                <i class="fas fa-chart-pie w-5"></i>
                <span class="font-semibold text-sm">Reports</span>
            </a>
        </div>
        <?php endif; ?>
        
        <?php if ($role === ROLE_ADMIN): ?>
        <!-- Admin Section -->
        <div class="mb-6">
            <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Administration</p>
            
            <a href="<?= url('disbursements/pending') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('disbursements/pending', $currentPath) ? 'bg-teal-600 text-white shadow-md shadow-teal-200' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' ?>">
                <i class="fas fa-hand-holding-usd w-5"></i>
                <span class="font-semibold text-sm flex-1">Pending Payouts</span>
                <?php if (($count = getPendingPayoutsCount()) > 0): ?>
                    <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">
                        <?= $count ?>
                    </span>
                <?php endif; ?>
            </a>
            
            <a href="<?= url('disbursements') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('disbursements', $currentPath) && !isPathActive('disbursements/pending', $currentPath) ? 'bg-teal-600 text-white shadow-md shadow-teal-200' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' ?>">
                <i class="fas fa-receipt w-5"></i>
                <span class="font-semibold text-sm">All Payouts</span>
            </a>
            
            <a href="<?= url('reports') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('reports', $currentPath) ? 'bg-teal-600 text-white shadow-md shadow-teal-200' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' ?>">
                <i class="fas fa-chart-line w-5"></i>
                <span class="font-semibold text-sm">Reports</span>
            </a>
            
            <a href="<?= url('users') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('users', $currentPath) ? 'bg-teal-600 text-white shadow-md shadow-teal-200' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' ?>">
                <i class="fas fa-user-shield w-5"></i>
                <span class="font-semibold text-sm">User Management</span>
            </a>
            
            <a href="<?= url('departments') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('departments', $currentPath) ? 'bg-teal-600 text-white shadow-md shadow-teal-200' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' ?>">
                <i class="fas fa-sitemap w-5"></i>
                <span class="font-semibold text-sm">Departments</span>
            </a>
            
            <a href="<?= url('audit') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all duration-200 <?= isPathActive('audit', $currentPath) ? 'bg-teal-600 text-white shadow-md shadow-teal-200' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' ?>">
                <i class="fas fa-fingerprint w-5"></i>
                <span class="font-semibold text-sm">System Logs</span>
            </a>
        </div>
        <?php endif; ?>
    </nav>

    <!-- Logout - Always at bottom -->
    <div class="p-4 border-t border-gray-50 bg-gray-50/50">
        <a href="<?= url('auth/logout') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 text-red-500 hover:bg-red-500 hover:text-white group">
            <i class="fas fa-power-off w-5 group-hover:rotate-90 transition-transform duration-300"></i>
            <span class="font-bold text-sm">Terminate Session</span>
        </a>
    </div>
</aside>

<script>
    // Sidebar toggle for mobile
    document.getElementById('sidebarToggle')?.addEventListener('click', function() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('-translate-x-full');
    });
</script>
