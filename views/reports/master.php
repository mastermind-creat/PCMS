<?php
ob_start();
?>

<!-- Print Controls (No Print) -->
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between no-print gap-4">
    <div>
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Consolidated Master Report</h1>
        <p class="text-lg text-gray-600 mt-2 flex items-center">
            <i class="fas fa-calendar-alt mr-2"></i>
            Period: <span class="font-semibold text-gray-800 ml-1"><?= formatDate($startDate) ?> to <?= formatDate($endDate) ?></span>
        </p>
    </div>
    <div class="flex items-center space-x-3">
        <a href="<?= url('reports') ?>" class="px-5 py-3 bg-white border border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition flex items-center shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
        </a>
        <button onclick="window.print()" class="px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg flex items-center">
            <i class="fas fa-print mr-2"></i> Print Full Report
        </button>
    </div>
</div>

<!-- Report Header (Print Only) -->
<div class="hidden print-block print-header-top mb-10 text-center border-b-4 border-gray-900 pb-8 pt-10">
    <h1 class="text-4xl font-black text-gray-900 uppercase tracking-wide leading-tight"><?= APP_NAME ?></h1>
    <h2 class="text-3xl font-bold text-gray-700 mt-5 underline decoration-blue-500 decoration-4 underline-offset-8">Consolidated Master Report</h2>
    <div class="mt-6 text-gray-600 space-y-1">
        <p class="text-lg">Reporting Period: <span class="font-bold"><?= formatDate($startDate) ?> - <?= formatDate($endDate) ?></span></p>
        <p class="text-sm italic">Status: <span class="text-green-600 font-bold uppercase">Official Document</span></p>
    </div>
    <p class="text-xs text-gray-400 mt-6">Generated on <?= date('d M Y H:i:s') ?> | Authority: System Administrator</p>
</div>

<!-- Section 1: Financial Summary -->
<div class="mb-12">
    <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">1. Financial Summary Statistics</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <p class="text-gray-500 text-xs font-bold uppercase mb-1">Total Requests</p>
            <h4 class="text-2xl font-bold text-gray-900"><?= $stats['total_requests'] ?></h4>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <p class="text-gray-500 text-xs font-bold uppercase mb-1">Total Approved</p>
            <h4 class="text-2xl font-bold text-gray-900"><?= formatCurrency($stats['approved_amount']) ?></h4>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <p class="text-gray-500 text-xs font-bold uppercase mb-1">Total Disbursed</p>
            <h4 class="text-2xl font-bold text-gray-900"><?= formatCurrency($stats['disbursed_amount']) ?></h4>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <p class="text-gray-500 text-xs font-bold uppercase mb-1">Pending Amount</p>
            <h4 class="text-2xl font-bold text-gray-900"><?= formatCurrency($stats['approved_amount'] - $stats['disbursed_amount']) ?></h4>
        </div>
    </div>
</div>

<!-- Section 2: Department Expenditure -->
<div class="mb-12 page-break-before">
    <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">2. Expenditure by Department</h3>
    <table class="w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border border-gray-300 px-4 py-2 text-left">Department</th>
                <th class="border border-gray-300 px-4 py-2 text-center">Transactions</th>
                <th class="border border-gray-300 px-4 py-2 text-right">Total Disbursed</th>
                <th class="border border-gray-300 px-4 py-2 text-right">% of Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($departmentBreakdown as $dept): ?>
                <tr>
                    <td class="border border-gray-300 px-4 py-2 font-medium"><?= $dept['department_name'] ?></td>
                    <td class="border border-gray-300 px-4 py-2 text-center"><?= $dept['count'] ?></td>
                    <td class="border border-gray-300 px-4 py-2 text-right font-bold"><?= formatCurrency($dept['total_amount']) ?></td>
                    <td class="border border-gray-300 px-4 py-2 text-right">
                        <?= number_format(($dept['total_amount'] / ($stats['disbursed_amount'] ?: 1)) * 100, 1) ?>%
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Section 3: User Inventory -->
<div class="mb-12 page-break-before">
    <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">3. User Inventory</h3>
    <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead>
            <tr class="bg-gray-100">
                <th class="border border-gray-300 px-3 py-2 text-left">Name</th>
                <th class="border border-gray-300 px-3 py-2 text-left">Email</th>
                <th class="border border-gray-300 px-3 py-2 text-left">Department</th>
                <th class="border border-gray-300 px-3 py-2 text-left">Type</th>
                <th class="border border-gray-300 px-3 py-2 text-left">Role</th>
                <th class="border border-gray-300 px-3 py-2 text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td class="border border-gray-300 px-3 py-2"><?= $user['first_name'] . ' ' . $user['last_name'] ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= $user['email'] ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= $user['department_name'] ?></td>
                    <td class="border border-gray-300 px-3 py-2 capitalize"><?= $user['user_type'] ?></td>
                    <td class="border border-gray-300 px-3 py-2 uppercase"><?= $user['role'] ?></td>
                    <td class="border border-gray-300 px-3 py-2 text-center">
                        <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Section 4: Detailed Project Transactions -->
<div class="mb-12 page-break-before">
    <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">4. Detailed Transaction Log</h3>
    <table class="w-full border-collapse border border-gray-300 text-xs">
        <thead>
            <tr class="bg-gray-100">
                <th class="border border-gray-300 px-2 py-2 text-left">Date</th>
                <th class="border border-gray-300 px-2 py-2 text-left">Ref / Req #</th>
                <th class="border border-gray-300 px-2 py-2 text-left">Requester</th>
                <th class="border border-gray-300 px-2 py-2 text-left">Purpose</th>
                <th class="border border-gray-300 px-2 py-2 text-left">Approved By</th>
                <th class="border border-gray-300 px-2 py-2 text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $transaction): ?>
                <tr>
                    <td class="border border-gray-300 px-2 py-2 whitespace-nowrap"><?= formatDate($transaction['disbursement_date']) ?></td>
                    <td class="border border-gray-300 px-2 py-2">
                        <span class="font-bold print:block"><?= $transaction['reference_number'] ?></span>
                        <span class="text-gray-500 text-[10px]"><?= $transaction['request_number'] ?></span>
                    </td>
                    <td class="border border-gray-300 px-2 py-2"><?= $transaction['requester_name'] ?></td>
                    <td class="border border-gray-300 px-2 py-2"><?= $transaction['purpose'] ?></td>
                    <td class="border border-gray-300 px-2 py-2"><?= $transaction['approved_by_name'] ?></td>
                    <td class="border border-gray-300 px-2 py-2 text-right font-bold"><?= formatCurrency($transaction['amount']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Report Footer (Print Only) -->
<div class="hidden print-block mt-12 pt-8 border-t border-gray-300">
    <div class="grid grid-cols-2 gap-12">
        <div class="text-center">
            <div class="h-20 border-b border-gray-400 mb-2"></div>
            <p class="text-sm font-bold">Generated By</p>
            <p class="text-xs text-gray-500"><?= $_SESSION['first_name'] . ' ' . $_SESSION['last_name'] ?></p>
        </div>
        <div class="text-center">
            <div class="h-20 border-b border-gray-400 mb-2"></div>
            <p class="text-sm font-bold">Authorized Signature</p>
            <p class="text-xs text-gray-500">Finance Department</p>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    .print-block { display: block !important; }
    .page-break-before { page-break-before: always; }
    body { background-color: white !important; font-size: 12pt; }
    main { margin-left: 0 !important; padding: 0 !important; margin-top: 0 !important; }
    .max-w-7xl { max-width: 100% !important; }
    th, td { border: 1px solid #000 !important; }
}
</style>

<?php
$content = ob_get_clean();
$pageTitle = 'Master Report';
include __DIR__ . '/../layouts/main.php';
?>
