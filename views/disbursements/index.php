<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Disbursement History</h1>
    <p class="text-gray-600 mt-2">Track all disbursed funds</p>
</div>

<!-- Balance Card -->
<?php if ($balance): ?>
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-xl p-8 mb-8 text-white">
    <h2 class="text-2xl font-bold mb-6">Petty Cash Overview</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <p class="text-indigo-100 text-sm mb-1">Total Allocation</p>
            <h3 class="text-3xl font-bold"><?= formatCurrency($balance['total_allocation']) ?></h3>
        </div>
        <div>
            <p class="text-indigo-100 text-sm mb-1">Total Disbursed</p>
            <h3 class="text-3xl font-bold"><?= formatCurrency($balance['total_disbursed']) ?></h3>
        </div>
        <div>
            <p class="text-indigo-100 text-sm mb-1">Current Balance</p>
            <h3 class="text-3xl font-bold"><?= formatCurrency($balance['current_balance']) ?></h3>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Disbursements Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <?php if (empty($disbursements)): ?>
        <div class="text-center py-16">
            <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No Disbursements</h3>
            <p class="text-gray-500">No funds have been disbursed yet</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Request #</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Requester</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Department</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Payment Method</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Approved By</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Disbursed By</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($disbursements as $disbursement): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-blue-600"><?= $disbursement['request_number'] ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-medium text-gray-900"><?= $disbursement['requester_name'] ?></p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600"><?= $disbursement['department_name'] ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-bold text-gray-900"><?= formatCurrency($disbursement['amount']) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600"><?= ucfirst(str_replace('_', ' ', $disbursement['payment_method'])) ?></span>
                                <?php if ($disbursement['reference_number']): ?>
                                    <br><span class="text-xs text-gray-500"><?= $disbursement['reference_number'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600"><?= formatDate($disbursement['disbursement_date']) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600"><?= $disbursement['approved_by_name'] ?? 'N/A' ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600"><?= $disbursement['disbursed_by_name'] ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$pageTitle = 'Disbursements';
include __DIR__ . '/../layouts/main.php';
?>
