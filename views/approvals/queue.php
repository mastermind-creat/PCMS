<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Approval Queue</h1>
    <p class="text-gray-600 mt-2">Review and approve pending requests for your department</p>
</div>

<!-- Pending Requests -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <?php if (empty($requests)): ?>
        <div class="text-center py-16">
            <i class="fas fa-check-circle text-green-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">All Caught Up!</h3>
            <p class="text-gray-500">No pending requests for approval</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Request #</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Requester</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Purpose</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($requests as $request): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-blue-600"><?= $request['request_number'] ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <p class="text-sm font-medium text-gray-900"><?= $request['requester_name'] ?></p>
                                    <p class="text-xs text-gray-500"><?= $request['category_name'] ?></p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-900"><?= truncate($request['purpose'], 60) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-bold text-gray-900"><?= formatCurrency($request['amount']) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600"><?= formatDate($request['request_date']) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex space-x-2">
                                    <button onclick="approveRequest(<?= $request['id'] ?>)" 
                                            class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition">
                                        <i class="fas fa-check mr-1"></i> Approve
                                    </button>
                                    <button onclick="rejectRequest(<?= $request['id'] ?>)" 
                                            class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition">
                                        <i class="fas fa-times mr-1"></i> Reject
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
function approveRequest(id) {
    const comments = prompt('Add comments (optional):');
    if (comments === null) return; // User cancelled
    
    showLoading();
    
    fetch('<?= url('approvals/approve') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'request_id=' + id + '&comments=' + encodeURIComponent(comments) + '&<?= CSRF_TOKEN_NAME ?>=' + '<?= generateCsrfToken() ?>'
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            alert('Request approved successfully');
            location.reload();
        } else {
            alert(data.message || 'An error occurred');
        }
    })
    .catch(error => {
        hideLoading();
        alert('An error occurred. Please try again.');
    });
}

function rejectRequest(id) {
    const comments = prompt('Reason for rejection (required):');
    if (!comments) {
        alert('Rejection reason is required');
        return;
    }
    
    showLoading();
    
    fetch('<?= url('approvals/reject') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'request_id=' + id + '&comments=' + encodeURIComponent(comments) + '&<?= CSRF_TOKEN_NAME ?>=' + '<?= generateCsrfToken() ?>'
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            alert('Request rejected');
            location.reload();
        } else {
            alert(data.message || 'An error occurred');
        }
    })
    .catch(error => {
        hideLoading();
        alert('An error occurred. Please try again.');
    });
}
</script>

<?php
$content = ob_get_clean();
$pageTitle = 'Approval Queue';
include __DIR__ . '/../layouts/main.php';
?>
