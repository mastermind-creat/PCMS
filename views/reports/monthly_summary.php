<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8 flex items-center justify-between no-print">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Monthly Summary Report</h1>
        <p class="text-gray-600 mt-2">Detailed overview for <?= date('F Y', strtotime($month . '-01')) ?></p>
    </div>
    <div class="flex space-x-3">
        <button onclick="window.print()" class="px-6 py-3 bg-gray-600 text-white rounded-lg font-semibold hover:bg-gray-700 transition shadow-lg">
            <i class="fas fa-print mr-2"></i> Print Report
        </button>
        <a href="<?= url('reports') ?>" class="px-6 py-3 bg-white border border-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i> Back to Reports
        </a>
    </div>
</div>

<!-- Month Selector -->
<div class="bg-white rounded-xl shadow-lg p-6 mb-8 no-print">
    <form method="GET" action="<?= url('reports/monthly-summary') ?>" class="flex items-end space-x-4">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-2">Select Month</label>
            <input type="month" name="month" value="<?= $month ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        <button type="submit" class="px-8 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-sync-alt mr-2"></i> Update
        </button>
    </form>
</div>

<!-- Report Header (Print only) -->
<div class="hidden print-block text-center mb-8 border-b-2 border-double border-gray-800 pb-6">
    <h2 class="text-3xl font-black uppercase text-gray-900 tracking-tight">Sirembe Secondary School</h2>
    <p class="text-lg font-bold text-gray-700">Monthly Expenditure Summary Report</p>
    <p class="text-sm font-mono mt-2">Reporting Period: <?= date('F Y', strtotime($month . '-01')) ?></p>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-blue-500">
        <p class="text-gray-500 text-xs font-bold uppercase">Total Disbursed</p>
        <h3 class="text-3xl font-black text-gray-800 mt-2"><?= formatCurrency($stats['disbursed_amount']) ?></h3>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-green-500">
        <p class="text-gray-500 text-xs font-bold uppercase">Total Approved</p>
        <h3 class="text-3xl font-black text-gray-800 mt-2"><?= formatCurrency($stats['approved_amount']) ?></h3>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-indigo-500">
        <p class="text-gray-500 text-xs font-bold uppercase">Transaction Count</p>
        <h3 class="text-3xl font-black text-gray-800 mt-2"><?= count($details) ?></h3>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Category Breakdown -->
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">Category Analysis</h3>
        <div class="space-y-6">
            <?php foreach ($categoryBreakdown as $cat): ?>
                <?php $percent = $stats['disbursed_amount'] > 0 ? ($cat['total_amount'] / $stats['disbursed_amount']) * 100 : 0; ?>
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-bold text-gray-700"><?= $cat['category_name'] ?></span>
                        <span class="text-sm font-black text-gray-900"><?= formatCurrency($cat['total_amount']) ?></span>
                    </div>
                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                        <div class="bg-blue-600 h-full" style="width: <?= $percent ?>%"></div>
                    </div>
                    <p class="text-right text-[10px] text-gray-400 mt-1"><?= number_format($percent, 1) ?>% of total spend</p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Department Breakdown -->
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">Department Analysis</h3>
        <div class="space-y-6">
            <?php if (empty($departmentBreakdown)): ?>
                <p class="text-gray-400 text-center py-10 italic">No departmental data available.</p>
            <?php else: ?>
                <?php foreach ($departmentBreakdown as $dept): ?>
                    <?php $percent = $stats['disbursed_amount'] > 0 ? ($dept['total_amount'] / $stats['disbursed_amount']) * 100 : 0; ?>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-gray-700"><?= $dept['department_name'] ?></span>
                            <span class="text-sm font-black text-gray-900"><?= formatCurrency($dept['total_amount']) ?></span>
                        </div>
                        <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-teal-600 h-full" style="width: <?= $percent ?>%"></div>
                        </div>
                        <p class="text-right text-[10px] text-gray-400 mt-1"><?= number_format($percent, 1) ?>% of total spend</p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Detailed Transactions -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
    <div class="p-8 border-b bg-gray-50/50">
        <h3 class="text-lg font-bold text-gray-800">Transaction Registry</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-white border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Date</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Ref #</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Requester</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Category</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($details)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">No transactions recorded for this period.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($details as $tx): ?>
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= formatDate($tx['disbursement_date']) ?></td>
                            <td class="px-6 py-4 text-sm font-bold text-blue-600"><?= $tx['request_number'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-700"><?= $tx['requester_name'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= $tx['category_name'] ?></td>
                            <td class="px-6 py-4 text-sm font-black text-gray-900 text-right"><?= formatCurrency($tx['amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot class="bg-gray-50 font-black">
                <tr>
                    <td colspan="4" class="px-6 py-4 text-right text-gray-600 uppercase tracking-widest text-xs">Monthly Total</td>
                    <td class="px-6 py-4 text-right text-lg"><?= formatCurrency($stats['disbursed_amount']) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
$pageTitle = 'Monthly Summary Report - ' . date('M Y', strtotime($month . '-01'));
include __DIR__ . '/../layouts/main.php';
?>
