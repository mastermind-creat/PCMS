<?php
ob_start();
?>

<!-- Report Header (Print only) -->
<div class="hidden print-block text-center mb-8 border-b-2 border-double border-gray-800 pb-6">
    <h2 class="text-3xl font-black uppercase text-gray-900 tracking-tight">Sirembe Secondary School</h2>
    <p class="text-lg font-bold text-gray-700">Detailed Transactions Report</p>
    <p class="text-sm font-mono mt-2">Period: <?= formatDate($startDate) ?> to <?= formatDate($endDate) ?></p>
</div>

<!-- Print Controls (No Print) -->
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between no-print gap-4">
    <div>
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Transaction Report</h1>
        <p class="text-lg text-gray-600 mt-2 flex items-center">
            <i class="fas fa-calendar-alt mr-2"></i>
            Period: <span class="font-semibold text-gray-800 ml-1"><?= formatDate($startDate) ?> to <?= formatDate($endDate) ?></span>
        </p>
    </div>
    <div class="flex items-center space-x-3">
        <a href="<?= url('reports') ?>" class="px-5 py-3 bg-white border border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition flex items-center shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
        </a>
        <button onclick="window.print()" class="px-6 py-3 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 transition shadow-lg flex items-center">
            <i class="fas fa-print mr-2"></i> Print Report
        </button>
    </div>
</div>

<!-- Report Header (Print Only) -->
<div class="hidden print-block print-header-top mb-10 text-center border-b-4 border-gray-900 pb-8 pt-10">
    <h1 class="text-3xl font-black text-gray-900 uppercase tracking-wide leading-tight"><?= APP_NAME ?></h1>
    <h2 class="text-2xl font-bold text-gray-700 mt-4 underline decoration-green-500 decoration-4 underline-offset-8">Detailed Disbursement Log</h2>
    <p class="text-gray-500 mt-4 italic">Official Financial Record: <?= formatDate($startDate) ?> - <?= formatDate($endDate) ?></p>
</div>

<!-- Transactions Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden border">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-4 text-left font-bold text-gray-700 uppercase">Date</th>
                    <th class="px-4 py-4 text-left font-bold text-gray-700 uppercase">Ref Number</th>
                    <th class="px-4 py-4 text-left font-bold text-gray-700 uppercase">Requester</th>
                    <th class="px-4 py-4 text-left font-bold text-gray-700 uppercase">Department</th>
                    <th class="px-4 py-4 text-center font-bold text-gray-700 uppercase">Status</th>
                    <th class="px-4 py-4 text-right font-bold text-gray-700 uppercase">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php $total = 0; ?>
                <?php foreach ($transactions as $t): ?>
                    <?php $total += $t['amount']; ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap"><?= formatDate($t['disbursement_date']) ?></td>
                        <td class="px-4 py-3 font-medium text-gray-900"><?= $t['reference_number'] ?></td>
                        <td class="px-4 py-3 text-gray-600">
                            <p class="font-medium text-gray-800"><?= $t['requester_name'] ?></p>
                            <p class="text-[10px] text-gray-400"><?= $t['request_number'] ?></p>
                        </td>
                        <td class="px-4 py-3 text-gray-600"><?= $t['department_name'] ?></td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-blue-700">Disbursed</span>
                        </td>
                        <td class="px-4 py-3 text-right font-black text-gray-900"><?= formatCurrency($t['amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="bg-gray-50 border-t-2">
                <tr>
                    <td colspan="5" class="px-4 py-4 text-right font-bold text-gray-700">Total Expenditure:</td>
                    <td class="px-4 py-4 text-right font-bold text-blue-600 text-lg"><?= formatCurrency($total) ?></td>
                </tr>
            </tfoot>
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
$pageTitle = 'Transaction Report';
include __DIR__ . '/../layouts/main.php';
?>
