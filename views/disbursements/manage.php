<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Petty Cash Treasury</h1>
        <p class="text-gray-600 mt-2">Manage allocations, top-ups, and balance reconciliation</p>
    </div>
    <div class="flex items-center space-x-3">
        <a href="<?= url('dashboard') ?>" class="px-5 py-3 bg-white border border-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition shadow-sm flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Dashboard
        </a>
        <button onclick="syncTreasury()" class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg flex items-center group">
            <i class="fas fa-sync-alt mr-2 group-hover:rotate-180 transition-transform duration-500"></i> Sync Treasury
        </button>
    </div>
</div>

<!-- Treasury Status Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 flex items-center space-x-6">
        <div class="bg-blue-100 w-16 h-16 rounded-2xl flex items-center justify-center text-blue-600">
            <i class="fas fa-plus-circle text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Total Allocation</p>
            <h3 id="display-allocation" class="text-3xl font-black text-gray-800 mt-1"><?= formatCurrency($balance['total_allocation']) ?></h3>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 flex items-center space-x-6">
        <div class="bg-red-100 w-16 h-16 rounded-2xl flex items-center justify-center text-red-600">
            <i class="fas fa-minus-circle text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Total Disbursed</p>
            <h3 id="display-disbursed" class="text-3xl font-black text-gray-800 mt-1"><?= formatCurrency($balance['total_disbursed']) ?></h3>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-indigo-600 to-blue-700 rounded-2xl shadow-xl p-8 text-white flex items-center space-x-6">
        <div class="bg-white/20 w-16 h-16 rounded-2xl flex items-center justify-center">
            <i class="fas fa-wallet text-2xl"></i>
        </div>
        <div>
            <p class="text-blue-100/80 text-xs font-bold uppercase tracking-widest">Current Balance</p>
            <h3 id="display-balance" class="text-3xl font-black mt-1 text-yellow-300"><?= formatCurrency($balance['current_balance']) ?></h3>
        </div>
    </div>
</div>

<!-- Financial Coaching & Analysis -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 flex items-center justify-between">
        <div class="flex items-center space-x-6">
            <div class="bg-orange-100 w-16 h-16 rounded-2xl flex items-center justify-center text-orange-600">
                <i class="fas fa-fire-alt text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Average Daily Burn Rate</p>
                <h3 class="text-2xl font-black text-gray-800 mt-1"><?= formatCurrency($analysis['daily_burn_rate']) ?> <span class="text-sm font-normal text-gray-500">/ day</span></h3>
                <p class="text-xs text-gray-400 mt-1">Based on last 30 days expenditure</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">30-Day Total</p>
            <p class="text-lg font-bold text-gray-700"><?= formatCurrency($analysis['last_30_days_total']) ?></p>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 flex items-center space-x-6">
        <div class="bg-<?= $analysis['days_remaining'] < 7 ? 'red' : ($analysis['days_remaining'] < 14 ? 'yellow' : 'green') ?>-100 w-16 h-16 rounded-2xl flex items-center justify-center text-<?= $analysis['days_remaining'] < 7 ? 'red' : ($analysis['days_remaining'] < 14 ? 'yellow' : 'green') ?>-600">
            <i class="fas fa-calendar-day text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Estimated Runway</p>
            <h3 class="text-2xl font-black text-gray-800 mt-1"><?= $analysis['days_remaining'] ?> Days <span class="text-sm font-normal text-gray-500">remaining</span></h3>
            <div class="w-full bg-gray-100 h-1.5 rounded-full mt-3 overflow-hidden">
                <div class="bg-<?= $analysis['days_remaining'] < 7 ? 'red' : ($analysis['days_remaining'] < 14 ? 'yellow' : 'green') ?>-500 h-full" style="width: <?= min(100, ($analysis['days_remaining'] / 30) * 100) ?>%"></div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Trends -->
<div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 mb-10">
    <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
        <i class="fas fa-chart-line mr-3 text-indigo-600"></i> Monthly Expenditure Trends
    </h3>
    <div class="flex items-end justify-between space-x-2 h-48 border-b border-gray-100 pb-2">
        <?php 
        $maxTrend = 0;
        foreach ($analysis['trends'] as $trend) {
            if ($trend['total_amount'] > $maxTrend) $maxTrend = $trend['total_amount'];
        }
        $maxTrend = $maxTrend ?: 1; // Avoid division by zero
        ?>
        
        <?php if (empty($analysis['trends'])): ?>
            <div class="w-full flex items-center justify-center h-full text-gray-400">
                No trend data available for the last 6 months.
            </div>
        <?php else: ?>
            <?php foreach ($analysis['trends'] as $trend): ?>
                <?php $height = ($trend['total_amount'] / $maxTrend) * 100; ?>
                <div class="flex-1 flex flex-col items-center group">
                    <div class="relative w-full flex justify-center items-end h-32 px-1">
                        <div class="absolute -top-8 bg-gray-800 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition shadow-lg pointer-events-none">
                            <?= formatCurrency($trend['total_amount']) ?>
                        </div>
                        <div class="w-full max-w-[40px] bg-indigo-500 rounded-t-lg transition-all duration-500 group-hover:bg-indigo-600" style="height: <?= $height ?>%"></div>
                    </div>
                    <p class="text-[10px] font-bold text-gray-400 mt-3 uppercase"><?= date('M Y', strtotime($trend['month'] . '-01')) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Top-up Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 sticky top-8">
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-plus-circle mr-3 text-blue-600"></i> Add Funds
            </h3>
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
                <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100 group">
                    <i class="fas fa-check-circle mr-2 group-hover:scale-110 transition-transform"></i> Confirm Allocation
                </button>
            </form>
        </div>
    </div>

    <!-- History Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <div class="p-8 border-b bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-800">Top-up History</h3>
                <i class="fas fa-history text-gray-300 text-2xl"></i>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-white border-b">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Amount</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Handled By</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (empty($history)): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                                    <i class="fas fa-inbox text-4xl mb-4 block opacity-20"></i>
                                    No top-up records found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($history as $record): ?>
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-500"><?= formatDate($record['created_at']) ?></td>
                                    <td class="px-6 py-4 text-sm font-black text-gray-900"><?= formatCurrency($record['amount']) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600 font-medium"><?= $record['admin_name'] ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-pre-wrap"><?= $record['description'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- CSRF Token for SYNC (outside form) -->
<input type="hidden" id="csrf-sync" name="<?= CSRF_TOKEN_NAME ?>" value="<?= generateCsrfToken() ?>">

<script>
function syncTreasury() {
    if (!confirm('This will reconcile the Treasury balance by calculating all disbursement and top-up records. Proceed?')) return;
    
    const csrf = document.getElementById('csrf-sync').value;
    showLoading();
    
    fetch('<?= url('petty-cash/sync') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `<?= CSRF_TOKEN_NAME ?>=${csrf}`
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            // Update UI elements with new values
            document.getElementById('display-allocation').textContent = formatCurrency(data.balance.total_allocation);
            document.getElementById('display-disbursed').textContent = formatCurrency(data.balance.total_disbursed);
            document.getElementById('display-balance').textContent = formatCurrency(data.balance.current_balance);
            
            alert('Treasury synchronized successfully! Mathematical discrepancies resolved.');
        } else {
            alert(data.message || 'Synchronization failed');
        }
    })
    .catch(error => {
        hideLoading();
        alert('An error occurred during synchronization.');
    });
}

function formatCurrency(amount) {
    return 'KES ' + parseFloat(amount).toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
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
</script>

<?php
$content = ob_get_clean();
$pageTitle = 'Manage Treasury';
include __DIR__ . '/../layouts/main.php';
?>
