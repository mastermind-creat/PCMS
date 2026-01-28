<?php
ob_start();
?>

<!-- Report Header (Print only) -->
<div class="hidden print-block text-center mb-8 border-b-2 border-double border-gray-800 pb-6">
    <h2 class="text-3xl font-black uppercase text-gray-900 tracking-tight">Sirembe Secondary School</h2>
    <p class="text-lg font-bold text-gray-700">Departmental Expenditure Summary</p>
    <p class="text-sm font-mono mt-2">Period: <?= formatDate($startDate) ?> to <?= formatDate($endDate) ?></p>
</div>

<!-- Print Controls (No Print) -->
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between no-print gap-4">
    <div>
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Departmental Report</h1>
        <p class="text-lg text-gray-600 mt-2 flex items-center">
            <i class="fas fa-building mr-2"></i>
            Period: <span class="font-semibold text-gray-800 ml-1"><?= formatDate($startDate) ?> to <?= formatDate($endDate) ?></span>
        </p>
    </div>
    <div class="flex items-center space-x-3">
        <a href="<?= url('reports') ?>" class="px-5 py-3 bg-white border border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition flex items-center shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
        </a>
        <button onclick="window.print()" class="px-6 py-3 bg-yellow-600 text-white rounded-xl font-bold hover:bg-yellow-700 transition shadow-lg flex items-center">
            <i class="fas fa-print mr-2"></i> Print Report
        </button>
    </div>
</div>

<!-- Report Header (Print Only) -->
<div class="hidden print-block print-header-top mb-10 text-center border-b-4 border-gray-900 pb-8 pt-10">
    <h1 class="text-3xl font-black text-gray-900 uppercase tracking-wide leading-tight"><?= APP_NAME ?></h1>
    <h2 class="text-2xl font-bold text-gray-700 mt-4 underline decoration-yellow-500 decoration-4 underline-offset-8">Institutional Departmental Expenditure</h2>
    <p class="text-gray-500 mt-4 italic">Official Financial Summary | Period: <?= formatDate($startDate) ?> - <?= formatDate($endDate) ?></p>
</div>

<!-- Departments Table -->
<div class="bg-white rounded-xl shadow-lg border">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-4 text-left font-semibold text-gray-600 uppercase">Department</th>
                <th class="px-6 py-4 text-center font-semibold text-gray-600 uppercase">Number of Transactions</th>
                <th class="px-6 py-4 text-right font-semibold text-gray-600 uppercase">Total Amount Disbursed</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php $total = 0; ?>
            <?php foreach ($departments as $dept): ?>
                <?php $total += $dept['total_amount']; ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900"><?= $dept['department_name'] ?></td>
                    <td class="px-6 py-4 text-center text-gray-600"><?= $dept['count'] ?></td>
                    <td class="px-6 py-4 text-right font-bold text-gray-900"><?= formatCurrency($dept['total_amount']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="bg-gray-50 border-t-2">
            <tr>
                <td colspan="2" class="px-6 py-4 text-right font-bold text-gray-700 uppercase tracking-wider">Grand Total:</td>
                <td class="px-6 py-4 text-right font-bold text-blue-600 text-xl font-serif"><?= formatCurrency($total) ?></td>
            </tr>
        </tfoot>
    </table>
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
$pageTitle = 'Department Report';
include __DIR__ . '/../layouts/main.php';
?>
