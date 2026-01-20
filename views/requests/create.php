<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Create New Request</h1>
    <p class="text-gray-600 mt-2">Submit a new petty cash request</p>
</div>

<!-- Request Form -->
<div class="bg-white rounded-xl shadow-lg p-8 max-w-3xl">
    <form action="<?= url('requests/store') ?>" method="POST" id="requestForm">
        <?= csrfField() ?>
        
        <div class="space-y-6">
            <!-- Amount -->
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount (KES) *</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500">KES</span>
                    </div>
                    <input type="number" id="amount" name="amount" step="0.01" min="0" required
                           value="<?= old('amount') ?>"
                           class="block w-full pl-16 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="0.00">
                </div>
            </div>
            
            <!-- Category -->
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                <select id="category_id" name="category_id" required
                        class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" <?= old('category_id') == $category['id'] ? 'selected' : '' ?>>
                            <?= $category['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Department (Auto-recognized) -->
            <input type="hidden" name="department_id" value="<?= $_SESSION['department_id'] ?>">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                <input type="text" value="<?= $department_name ?>" disabled
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 cursor-not-allowed">
            </div>
            
            <!-- Request Date -->
            <div>
                <label for="request_date" class="block text-sm font-medium text-gray-700 mb-2">Request Date *</label>
                <input type="date" id="request_date" name="request_date" required
                       value="<?= old('request_date', date('Y-m-d')) ?>"
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
            </div>
            
            <!-- Purpose -->
            <div>
                <label for="purpose" class="block text-sm font-medium text-gray-700 mb-2">Purpose/Description *</label>
                <textarea id="purpose" name="purpose" rows="4" required
                          class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                          placeholder="Describe the purpose of this request..."><?= old('purpose') ?></textarea>
                <p class="mt-1 text-xs text-gray-500">Provide detailed information about what the funds will be used for</p>
            </div>
            
            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                <a href="<?= url('requests') ?>" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" id="submitBtn"
                        class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition">
                    <i class="fas fa-paper-plane mr-2"></i> Submit Request
                </button>
            </div>
        </div>
    </form>
</div>

<script>
// Form submission with loading state
document.getElementById('requestForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Submitting...';
});
</script>

<?php
$content = ob_get_clean();
$pageTitle = 'Create Request';
include __DIR__ . '/../layouts/main.php';
?>
