<?php
ob_start();
$role = getCurrentUserRole();
?>

<!-- Print Only Receipt Header -->
<div class="hidden print-block text-center border-b-2 border-double border-gray-800 pb-6 mb-8">
    <h1 class="text-3xl font-black uppercase text-gray-900 tracking-tight">Sirembe Secondary School</h1>
    <p class="text-lg font-bold text-gray-700">Petty Cash Payment Receipt</p>
    <div class="mt-4 flex justify-between text-sm font-mono text-gray-600 px-10">
        <span>REC #: <?= $request['request_number'] ?></span>
        <span>DATE: <?= date('d/m/Y') ?></span>
    </div>
</div>

<!-- Page Header -->
<div class="mb-8 flex items-center justify-between no-print">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Request Details</h1>
        <p class="text-gray-600 mt-2"><?= $request['request_number'] ?></p>
    </div>
    <div class="flex items-center space-x-3">
        <a href="<?= url('requests') ?>" class="px-6 py-3 bg-white border border-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
        <?php if (in_array($request['status'], [STATUS_APPROVED, STATUS_DISBURSED])): ?>
        <button onclick="window.print()" class="px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg flex items-center">
            <i class="fas fa-print mr-2"></i> Print & Download
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Request Information -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Main Details -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Request Information</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500 mb-1">Request Number</p>
                <p class="text-lg font-semibold text-gray-900"><?= $request['request_number'] ?></p>
            </div>
            
            <div>
                <p class="text-sm text-gray-500 mb-1">Status</p>
                <span class="px-4 py-2 rounded-full text-sm font-semibold <?= getStatusBadgeClass($request['status']) ?>">
                    <?= getStatusLabel($request['status']) ?>
                </span>
            </div>
            
            <div>
                <p class="text-sm text-gray-500 mb-1">Amount</p>
                <p class="text-2xl font-bold text-blue-600"><?= formatCurrency($request['amount']) ?></p>
            </div>
            
            <div>
                <p class="text-sm text-gray-500 mb-1">Request Date</p>
                <p class="text-lg font-semibold text-gray-900"><?= formatDate($request['request_date']) ?></p>
            </div>
            
            <div>
                <p class="text-sm text-gray-500 mb-1">Category</p>
                <p class="text-lg font-semibold text-gray-900"><?= $request['category_name'] ?></p>
            </div>
            
            <div>
                <p class="text-sm text-gray-500 mb-1">Department</p>
                <p class="text-lg font-semibold text-gray-900"><?= $request['department_name'] ?></p>
            </div>
            
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 mb-1">Requester</p>
                <p class="text-lg font-semibold text-gray-900"><?= $request['requester_name'] ?></p>
                <p class="text-sm text-gray-600"><?= $request['requester_email'] ?></p>
            </div>
            
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 mb-2">Purpose</p>
                <p class="text-gray-900 leading-relaxed"><?= nl2br(htmlspecialchars($request['purpose'])) ?></p>
            </div>
        </div>
    </div>
    
    <!-- Timeline -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Timeline</h2>
        
        <div class="space-y-4">
            <!-- Submitted -->
            <div class="flex items-start space-x-3">
                <div class="bg-blue-100 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-file-alt text-blue-600"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Submitted</p>
                    <p class="text-sm text-gray-600"><?= formatDateTime($request['created_at']) ?></p>
                </div>
            </div>
            
            <?php if ($approval): ?>
            <!-- Approved/Rejected -->
            <div class="flex items-start space-x-3">
                <div class="bg-<?= $approval['status'] === 'approved' ? 'green' : 'red' ?>-100 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-<?= $approval['status'] === 'approved' ? 'check' : 'times' ?> text-<?= $approval['status'] === 'approved' ? 'green' : 'red' ?>-600"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-900"><?= ucfirst($approval['status']) ?></p>
                    <p class="text-sm text-gray-600"><?= formatDateTime($approval['approved_at']) ?></p>
                    <p class="text-sm text-gray-600">by <?= $approval['approver_name'] ?></p>
                    <?php if ($approval['comments']): ?>
                        <p class="text-sm text-gray-700 mt-1 italic">"<?= $approval['comments'] ?>"</p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($disbursement): ?>
            <!-- Disbursed -->
            <div class="flex items-start space-x-3">
                <div class="bg-indigo-100 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-money-bill-wave text-indigo-600"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Disbursed</p>
                    <p class="text-sm text-gray-600"><?= formatDate($disbursement['disbursement_date']) ?></p>
                    <p class="text-sm text-gray-600"><?= ucfirst(str_replace('_', ' ', $disbursement['payment_method'])) ?></p>
                    <?php if ($disbursement['reference_number']): ?>
                        <p class="text-sm text-gray-600">Ref: <?= $disbursement['reference_number'] ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Actions -->
<?php if ($request['status'] === STATUS_PENDING && $request['user_id'] == getCurrentUserId()): ?>
<div class="bg-white rounded-xl shadow-lg p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Actions</h2>
    <button onclick="cancelRequest(<?= $request['id'] ?>)" 
            class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
        <i class="fas fa-times mr-2"></i> Cancel Request
    </button>
</div>

<script>
function cancelRequest(id) {
    if (!confirm('Are you sure you want to cancel this request?')) return;
    
    fetch('<?= url('requests/cancel') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id=' + id + '&<?= CSRF_TOKEN_NAME ?>=' + '<?= generateCsrfToken() ?>'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Request cancelled successfully');
            window.location.href = '<?= url('requests') ?>';
        } else {
            alert(data.message || 'An error occurred');
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
    });
}
</script>
<?php endif; ?>

<script>
window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('print')) {
        setTimeout(() => {
            window.print();
            // Close window after print dialog is closed (optional)
            // window.onafterprint = () => window.close();
        }, 500);
    }
}
</script>

<?php
$content = ob_get_clean();
$pageTitle = 'Request Details';
include __DIR__ . '/../layouts/main.php';
?>
