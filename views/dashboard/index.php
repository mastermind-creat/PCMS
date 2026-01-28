<?php
ob_start();
$role = getCurrentUserRole();
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600 mt-2">Welcome back, <?= $_SESSION['first_name'] ?>!</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Requests -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Requests</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $stats['total_requests'] ?></h3>
            </div>
            <div class="bg-blue-100 w-14 h-14 rounded-full flex items-center justify-center">
                <i class="fas fa-file-invoice text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Pending -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500 hover:shadow-xl transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Pending</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $stats['pending_count'] ?></h3>
            </div>
            <div class="bg-yellow-100 w-14 h-14 rounded-full flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Approved & Rejected -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Approved / Rejected</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">
                    <?= $stats['approved_count'] ?> <span class="text-gray-300 mx-2">/</span> <span class="text-red-500"><?= $stats['rejected_count'] ?></span>
                </h3>
            </div>
            <div class="bg-green-100 w-14 h-14 rounded-full flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Disbursed -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-indigo-500 hover:shadow-xl transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Disbursed</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $stats['disbursed_count'] ?></h3>
            </div>
            <div class="bg-indigo-100 w-14 h-14 rounded-full flex items-center justify-center">
                <i class="fas fa-money-bill-wave text-indigo-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Balance Card (Admin Only) -->
<?php if ($role === ROLE_ADMIN && $balance): ?>
<div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-xl p-8 mb-8 text-white relative overflow-hidden group">
    <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-20 transition-opacity">
        <i class="fas fa-vault text-9xl"></i>
    </div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
        <div class="flex-1">
            <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-piggy-bank mr-3"></i> Petty Cash Treasury
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <p class="text-blue-100 text-xs font-semibold uppercase tracking-wider">Total Allocation</p>
                    <h3 class="text-4xl font-black mt-2"><?= formatCurrency($balance['total_allocation']) ?></h3>
                </div>
                <div>
                    <p class="text-blue-100 text-xs font-semibold uppercase tracking-wider">Total Disbursed</p>
                    <h3 class="text-4xl font-black mt-2"><?= formatCurrency($balance['total_disbursed']) ?></h3>
                </div>
                <div>
                    <p class="text-blue-100 text-xs font-semibold uppercase tracking-wider">Current Balance</p>
                    <h3 class="text-4xl font-black mt-2 text-yellow-300"><?= formatCurrency($balance['current_balance']) ?></h3>
                </div>
            </div>
        </div>
        <div class="flex-shrink-0 flex flex-col md:flex-row gap-3">
            <button onclick="toggleTopupModal()" class="w-full md:w-auto px-6 py-3 bg-white text-blue-600 rounded-xl font-bold hover:bg-blue-50 transition shadow-lg flex items-center justify-center">
                <i class="fas fa-plus-circle mr-2"></i> Add Funds
            </button>
            <a href="<?= url('petty-cash/manage') ?>" class="w-full md:w-auto px-6 py-3 bg-blue-500/20 text-white border border-white/30 rounded-xl font-bold hover:bg-white/10 transition flex items-center justify-center">
                <i class="fas fa-cog mr-2"></i> Manage Treasury
            </a>
        </div>
    </div>
</div>

<!-- TOP UP MODAL -->
<div id="topupModal" class="hidden modal-backdrop z-[60]">
    <div class="modal-content p-8 max-w-md bg-white rounded-2xl shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800">Add Funds to Treasury</h3>
            <button onclick="toggleTopupModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="topupForm" class="space-y-6">
            <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= generateCsrfToken() ?>">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Amount to Add (KES)</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">KES</span>
                    <input type="number" name="amount" step="0.01" required min="1"
                           class="block w-full pl-16 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 font-bold text-lg"
                           placeholder="0.00">
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Source / Description</label>
                <textarea name="description" rows="3" required
                          class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500"
                          placeholder="e.g., Monthly Petty Cash Refill, Emergency Fund Top-up..."></textarea>
            </div>
            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-blue-200 shadow-lg group">
                    <i class="fas fa-paper-plane mr-2 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                    Confirm Top-up
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Analytics Charts (Admin Only) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Expenditure Trend -->
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-chart-line mr-3 text-blue-500"></i> Expenditure Trend
        </h2>
        <div class="h-[300px] relative">
            <canvas id="trendChart"></canvas>
        </div>
    </div>
    
    <!-- Departmental Breakdown -->
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-chart-pie mr-3 text-indigo-500"></i> Departmental Distribution
        </h2>
        <div class="h-[300px] relative">
            <canvas id="deptChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function toggleTopupModal() {
    const modal = document.getElementById('topupModal');
    modal.classList.toggle('hidden');
}

document.getElementById('topupForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    showLoading();
    fetch('<?= url('disbursements/add-funds') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(data)
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            alert('Funds added successfully!');
            location.reload();
        } else {
            alert(data.message || 'An error occurred');
        }
    })
    .catch(error => {
        hideLoading();
        alert('An error occurred. Please try again.');
    });
});

// Analytics Charts
document.addEventListener('DOMContentLoaded', function() {
    // Trend Chart
    const trendCtx = document.getElementById('trendChart')?.getContext('2d');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($monthlyTrend, 'month')) ?>,
                datasets: [{
                    label: 'Monthly Expenditure',
                    data: <?= json_encode(array_column($monthlyTrend, 'total')) ?>,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointBackgroundColor: '#2563eb'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // Department Chart
    const deptCtx = document.getElementById('deptChart')?.getContext('2d');
    if (deptCtx) {
        new Chart(deptCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($deptExpenditure, 'department_name')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($deptExpenditure, 'total_amount')) ?>,
                    backgroundColor: [
                        '#2563eb', '#4f46e5', '#7c3aed', '#db2777', '#dc2626', '#ea580c', '#ca8a04', '#16a34a'
                    ],
                    borderWidth: 0,
                    hoverOffset: 20
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 20, usePointStyle: true }
                    }
                },
                cutout: '70%'
            }
        });
    }
});
</script>
<?php endif; ?>

<!-- Recent Requests -->
<div class="bg-white rounded-xl shadow-lg p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">Recent Requests</h2>
        <a href="<?= url('requests') ?>" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
            View All <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    <?php if (empty($recentRequests)): ?>
        <div class="text-center py-12">
            <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
            <p class="text-gray-500">No requests found</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Request #</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Purpose</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach (array_slice($recentRequests, 0, 5) as $request): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-4 text-sm font-medium text-gray-900"><?= $request['request_number'] ?></td>
                            <td class="px-4 py-4 text-sm text-gray-600"><?= truncate($request['purpose'], 50) ?></td>
                            <td class="px-4 py-4 text-sm font-semibold text-gray-900"><?= formatCurrency($request['amount']) ?></td>
                            <td class="px-4 py-4 text-sm text-gray-600"><?= formatDate($request['request_date']) ?></td>
                            <td class="px-4 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= getStatusBadgeClass($request['status']) ?>">
                                    <?= getStatusLabel($request['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="<?= url('requests/create') ?>" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition group">
        <div class="flex items-center space-x-4">
            <div class="bg-blue-100 w-12 h-12 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition">
                <i class="fas fa-plus text-blue-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800">New Request</h3>
                <p class="text-sm text-gray-500">Submit a new petty cash request</p>
            </div>
        </div>
    </a>
    
    <a href="<?= url('requests') ?>" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition group">
        <div class="flex items-center space-x-4">
            <div class="bg-green-100 w-12 h-12 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition">
                <i class="fas fa-list text-green-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800">My Requests</h3>
                <p class="text-sm text-gray-500">View all your requests</p>
            </div>
        </div>
    </a>
    
    <?php if ($role === ROLE_HOD): ?>
    <a href="<?= url('approvals/queue') ?>" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition group">
        <div class="flex items-center space-x-4">
            <div class="bg-yellow-100 w-12 h-12 rounded-lg flex items-center justify-center group-hover:bg-yellow-200 transition">
                <i class="fas fa-tasks text-yellow-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800">Approval Queue</h3>
                <p class="text-sm text-gray-500">Review pending approvals</p>
            </div>
        </div>
    </a>
    <?php endif; ?>
    
    <?php if ($role === ROLE_ADMIN): ?>
    <a href="<?= url('disbursements/pending') ?>" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition group">
        <div class="flex items-center space-x-4">
            <div class="bg-indigo-100 w-12 h-12 rounded-lg flex items-center justify-center group-hover:bg-indigo-200 transition">
                <i class="fas fa-hand-holding-usd text-indigo-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800">Pending Disbursements</h3>
                <p class="text-sm text-gray-500">Process approved requests</p>
            </div>
        </div>
    </a>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$pageTitle = 'Dashboard';
include __DIR__ . '/../layouts/main.php';
?>
