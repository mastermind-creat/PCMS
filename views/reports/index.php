<?php
ob_start();
?>

<!-- Report Header (Print only) -->
<div class="hidden print-block text-center mb-8 border-b-2 border-double border-gray-800 pb-6">
    <h2 class="text-3xl font-black uppercase text-gray-900 tracking-tight">Sirembe Secondary School</h2>
    <p class="text-lg font-bold text-gray-700">Financial Reports & Analytics</p>
    <p class="text-sm font-mono mt-2">Generated on: <?= date('d/m/Y H:i') ?></p>
</div>

<!-- Page Header -->
<div class="mb-8 flex items-center justify-between no-print">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Reports & Analytics</h1>
        <p class="text-gray-600 mt-2">Financial summaries and insights</p>
    </div>
    <div class="flex space-x-3">
        <button onclick="window.print()" class="px-6 py-3 bg-gray-600 text-white rounded-lg font-semibold hover:bg-gray-700 transition shadow-lg">
            <i class="fas fa-print mr-2"></i> Print Report
        </button>
        <button onclick="exportToExcel()" class="px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition shadow-lg">
            <i class="fas fa-file-excel mr-2"></i> Export to Excel
        </button>
    </div>
</div>

<!-- Specialized Reports Section -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 no-print">
    <a href="<?= url('reports/master?start_date=' . $startDate . '&end_date=' . $endDate) ?>" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition border border-gray-100 flex flex-col items-center text-center group">
        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
            <i class="fas fa-file-invoice w-6 h-6"></i>
        </div>
        <h3 class="font-bold text-gray-800">Master Report</h3>
        <p class="text-xs text-gray-500 mt-2">Full consolidated overview of all data</p>
    </a>
    
    <a href="<?= url('reports/monthly-summary') ?>" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition border border-gray-100 flex flex-col items-center text-center group">
        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center text-orange-600 mb-4 group-hover:bg-orange-600 group-hover:text-white transition">
            <i class="fas fa-calendar-alt w-6 h-6"></i>
        </div>
        <h3 class="font-bold text-gray-800">Monthly Summary</h3>
        <p class="text-xs text-gray-500 mt-2">Detailed report for a specific month</p>
    </a>
    
    <a href="<?= url('reports/transactions?start_date=' . $startDate . '&end_date=' . $endDate) ?>" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition border border-gray-100 flex flex-col items-center text-center group">
        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 mb-4 group-hover:bg-green-600 group-hover:text-white transition">
            <i class="fas fa-exchange-alt w-6 h-6"></i>
        </div>
        <h3 class="font-bold text-gray-800">Transactions</h3>
        <p class="text-xs text-gray-500 mt-2">Detailed list of all disbursements</p>
    </a>
    
    <?php if (hasAnyRole([ROLE_ADMIN, ROLE_HOD])): ?>
    <a href="<?= url('reports/users') ?>" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition border border-gray-100 flex flex-col items-center text-center group">
        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 mb-4 group-hover:bg-purple-600 group-hover:text-white transition">
            <i class="fas fa-user-friends w-6 h-6"></i>
        </div>
        <h3 class="font-bold text-gray-800">User Inventory</h3>
        <p class="text-xs text-gray-500 mt-2">Current list of all system users</p>
    </a>
    
    <a href="<?= url('reports/departments?start_date=' . $startDate . '&end_date=' . $endDate) ?>" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition border border-gray-100 flex flex-col items-center text-center group">
        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 mb-4 group-hover:bg-yellow-600 group-hover:text-white transition">
            <i class="fas fa-building w-6 h-6"></i>
        </div>
        <h3 class="font-bold text-gray-800">Departments</h3>
        <p class="text-xs text-gray-500 mt-2">Expenditure breakdown by department</p>
    </a>
    <?php endif; ?>
</div>

<!-- Date Filter -->
<div class="bg-white rounded-xl shadow-lg p-6 mb-6 no-print">
    <form method="GET" action="<?= url('reports') ?>" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
            <input type="date" name="start_date" value="<?= $startDate ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
            <input type="date" name="end_date" value="<?= $endDate ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-filter mr-2"></i> Apply Filter
            </button>
        </div>
    </form>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
        <p class="text-gray-500 text-sm font-medium">Total Requests</p>
        <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $stats['total_requests'] ?></h3>
    </div>
    
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm font-medium">Total Approved</p>
        <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= formatCurrency($stats['approved_amount']) ?></h3>
    </div>
    
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-indigo-500">
        <p class="text-gray-500 text-sm font-medium">Total Disbursed</p>
        <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= formatCurrency($stats['disbursed_amount']) ?></h3>
    </div>
    
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
        <p class="text-gray-500 text-sm font-medium">Pending</p>
        <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $stats['pending_count'] ?></h3>
    </div>
</div>

<!-- Category Breakdown -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Expenditure by Category</h2>
        <?php if (empty($categoryBreakdown)): ?>
            <p class="text-gray-500 text-center py-8">No data available</p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($categoryBreakdown as $category): ?>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700"><?= $category['category_name'] ?></span>
                            <span class="text-sm font-bold text-gray-900"><?= formatCurrency($category['total_amount']) ?></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <?php 
                            $percentage = ($category['total_amount'] / $stats['disbursed_amount']) * 100;
                            ?>
                            <div class="bg-blue-600 h-2 rounded-full" style="width: <?= $percentage ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if (!empty($departmentBreakdown)): ?>
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Expenditure by Department</h2>
        <div class="space-y-4">
            <?php foreach ($departmentBreakdown as $dept): ?>
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700"><?= $dept['department_name'] ?></span>
                        <span class="text-sm font-bold text-gray-900"><?= formatCurrency($dept['total_amount']) ?></span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <?php 
                        $percentage = ($dept['total_amount'] / $stats['disbursed_amount']) * 100;
                        ?>
                        <div class="bg-green-600 h-2 rounded-full" style="width: <?= $percentage ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-xl shadow-lg p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Recent Transactions</h2>
    <?php if (empty($recentTransactions)): ?>
        <p class="text-gray-500 text-center py-8">No transactions in selected period</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Request #</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Category</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Department</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Approved By</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach (array_slice($recentTransactions, 0, 10) as $transaction): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-600"><?= formatDate($transaction['disbursement_date']) ?></td>
                            <td class="px-4 py-3 text-sm font-medium text-blue-600"><?= $transaction['request_number'] ?></td>
                            <td class="px-4 py-3 text-sm text-gray-600"><?= $transaction['category_name'] ?></td>
                            <td class="px-4 py-3 text-sm text-gray-600"><?= $transaction['department_name'] ?></td>
                            <td class="px-4 py-3 text-sm text-gray-600"><?= $transaction['approved_by_name'] ?? 'N/A' ?></td>
                            <td class="px-4 py-3 text-sm font-bold text-gray-900"><?= formatCurrency($transaction['amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
    </div>
<?php endif; ?>
</div>

<script>
function exportToExcel() {
    // Create a comprehensive Excel export
    let html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    html += '<head><meta charset="UTF-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>';
    html += '<x:Name>Report</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet>';
    html += '</x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body>';
    
    // Add report title and date range
    html += '<h1>Petty Cash Management System - Financial Report</h1>';
    html += '<p>Period: <?= formatDate($startDate) ?> to <?= formatDate($endDate) ?></p><br>';
    
    // Add statistics
    html += '<h2>Summary Statistics</h2>';
    html += '<table border="1"><tr><th>Metric</th><th>Value</th></tr>';
    html += '<tr><td>Total Requests</td><td><?= $stats['total_requests'] ?></td></tr>';
    html += '<tr><td>Total Approved</td><td><?= formatCurrency($stats['approved_amount']) ?></td></tr>';
    html += '<tr><td>Total Disbursed</td><td><?= formatCurrency($stats['disbursed_amount']) ?></td></tr>';
    html += '<tr><td>Pending</td><td><?= $stats['pending_count'] ?></td></tr>';
    html += '</table><br>';
    
    // Add category breakdown
    <?php if (!empty($categoryBreakdown)): ?>
    html += '<h2>Expenditure by Category</h2>';
    html += '<table border="1"><tr><th>Category</th><th>Amount</th></tr>';
    <?php foreach ($categoryBreakdown as $category): ?>
    html += '<tr><td><?= $category['category_name'] ?></td><td><?= formatCurrency($category['total_amount']) ?></td></tr>';
    <?php endforeach; ?>
    html += '</table><br>';
    <?php endif; ?>
    
    // Add department breakdown
    <?php if (!empty($departmentBreakdown)): ?>
    html += '<h2>Expenditure by Department</h2>';
    html += '<table border="1"><tr><th>Department</th><th>Amount</th></tr>';
    <?php foreach ($departmentBreakdown as $dept): ?>
    html += '<tr><td><?= $dept['department_name'] ?></td><td><?= formatCurrency($dept['total_amount']) ?></td></tr>';
    <?php endforeach; ?>
    html += '</table><br>';
    <?php endif; ?>
    
    // Add recent transactions
    <?php if (!empty($recentTransactions)): ?>
    html += '<h2>Recent Transactions</h2>';
    html += '<table border="1"><tr><th>Date</th><th>Request #</th><th>Category</th><th>Department</th><th>Approved By</th><th>Amount</th></tr>';
    <?php foreach (array_slice($recentTransactions, 0, 10) as $transaction): ?>
    html += '<tr>';
    html += '<td><?= formatDate($transaction['disbursement_date']) ?></td>';
    html += '<td><?= $transaction['request_number'] ?></td>';
    html += '<td><?= $transaction['category_name'] ?></td>';
    html += '<td><?= $transaction['department_name'] ?></td>';
    html += '<td><?= $transaction['approved_by_name'] ?? 'N/A' ?></td>';
    html += '<td><?= formatCurrency($transaction['amount']) ?></td>';
    html += '</tr>';
    <?php endforeach; ?>
    html += '</table>';
    <?php endif; ?>
    
    html += '</body></html>';
    
    // Create download link
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'PCMS_Report_<?= date('Y-m-d') ?>.xls';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}
</script>

<?php
$content = ob_get_clean();
$pageTitle = 'Reports';
include __DIR__ . '/../layouts/main.php';
?>
