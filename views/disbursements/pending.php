<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Pending Disbursements</h1>
    <p class="text-gray-600 mt-2">Process approved requests for fund disbursement</p>
</div>

<!-- Approved Requests -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <?php if (empty($requests)): ?>
        <div class="text-center py-16">
            <i class="fas fa-check-double text-green-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">All Disbursed!</h3>
            <p class="text-gray-500">No approved requests pending disbursement</p>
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
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Approved</th>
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
                                <p class="text-sm font-medium text-gray-900"><?= $request['requester_name'] ?></p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600"><?= $request['department_name'] ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-lg font-bold text-green-600"><?= formatCurrency($request['amount']) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600"><?= formatDate($request['updated_at']) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap flex space-x-2">
                                <button onclick="disburseRequest(<?= $request['id'] ?>, <?= $request['amount'] ?>)" 
                                        class="px-3 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition">
                                    <i class="fas fa-hand-holding-usd mr-1"></i> Disburse
                                </button>
                                <button onclick="rejectRequest(<?= $request['id'] ?>)" 
                                        class="px-3 py-2 bg-red-100 text-red-600 text-sm rounded-lg hover:bg-red-200 transition">
                                    <i class="fas fa-times mr-1"></i> Reject
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Rejection Modal -->
<div id="rejectModal" class="hidden modal-backdrop">
    <div class="modal-content p-6 max-w-md">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Reject Request</h3>
        <form id="rejectForm">
            <input type="hidden" id="reject_request_id" name="request_id">
            <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= generateCsrfToken() ?>">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason for Rejection *</label>
                    <textarea name="comments" rows="4" required
                              class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"
                              placeholder="Please provide a reason for rejecting this disbursement..."></textarea>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeRejectModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-times mr-2"></i> Reject Request
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Disbursement Modal -->
<div id="disburseModal" class="hidden modal-backdrop">
    <div class="modal-content p-6 max-w-md">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Disburse Funds</h3>
        <form id="disburseForm">
            <input type="hidden" id="request_id" name="request_id">
            <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= generateCsrfToken() ?>">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                    <input type="number" id="amount" name="amount" step="0.01" readonly
                           class="block w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Disbursement Date *</label>
                    <input type="date" name="disbursement_date" required
                           value="<?= date('Y-m-d') ?>"
                           class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method *</label>
                    <select name="payment_method" required
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="cash">Cash</option>
                        <option value="cheque">Cheque</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reference Number</label>
                    <div class="flex space-x-2">
                        <input type="text" id="reference_number" name="reference_number"
                               class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., CHQ-001, TXN-12345">
                        <button type="button" onclick="autoGenerateRef()" 
                                class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm flex items-center">
                            <i class="fas fa-magic mr-1"></i> Auto
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Leave blank to auto-generate on save</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" rows="3"
                              class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                              placeholder="Additional notes..."></textarea>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeDisburseModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-check mr-2"></i> Confirm Disbursement
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function autoGenerateRef() {
    const date = new Date();
    const dateStr = date.getFullYear() + 
                  String(date.getMonth() + 1).padStart(2, '0') + 
                  String(date.getDate()).padStart(2, '0');
    const random = Math.random().toString(36).substring(2, 6).toUpperCase();
    const ref = 'REF-' + dateStr + '-' + random;
    document.getElementById('reference_number').value = ref;
}

function disburseRequest(id, amount) {
    document.getElementById('request_id').value = id;
    document.getElementById('amount').value = amount;
    document.getElementById('disburseModal').classList.remove('hidden');
}

function closeDisburseModal() {
    document.getElementById('disburseModal').classList.add('hidden');
    document.getElementById('disburseForm').reset();
}

function rejectRequest(id) {
    document.getElementById('reject_request_id').value = id;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectForm').reset();
}

document.getElementById('rejectForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    showLoading();
    fetch('<?= url('disbursements/reject') ?>', {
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
            alert('Request rejected successfully');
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

document.getElementById('disburseForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    showLoading();
    
    fetch('<?= url('disbursements/disburse') ?>', {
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
            alert('Funds disbursed successfully');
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
$pageTitle = 'Pending Disbursements';
include __DIR__ . '/../layouts/main.php';
?>
