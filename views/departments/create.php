<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8">
    <a href="<?= url('departments') ?>" class="text-blue-600 hover:text-blue-700 font-medium mb-4 inline-block">
        <i class="fas fa-arrow-left mr-2"></i> Back to Departments
    </a>
    <h1 class="text-3xl font-bold text-gray-800">Add Department</h1>
    <p class="text-gray-600 mt-2">Create a new institutional department</p>
</div>

<!-- Create Form -->
<div class="bg-white rounded-xl shadow-lg p-8 max-w-2xl">
    <form action="<?= url('departments/store') ?>" method="POST">
        <?= csrfField() ?>
        
        <div class="space-y-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Department Name *</label>
                <input type="text" id="name" name="name" required
                       placeholder="e.g., Computer Science, Finance"
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            
            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Briefly describe the department's purpose..."
                          class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            
            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                <a href="<?= url('departments') ?>" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition">
                    <i class="fas fa-save mr-2"></i> Save Department
                </button>
            </div>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
$pageTitle = 'Add Department';
include __DIR__ . '/../layouts/main.php';
?>
