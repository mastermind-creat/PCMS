<?php
ob_start();
?>

<!-- Page Header -->
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Department Management</h1>
        <p class="text-gray-600 mt-2">Create and manage institutional departments</p>
    </div>
    <a href="<?= url('departments/create') ?>" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition shadow-lg">
        <i class="fas fa-plus mr-2"></i> Add Department
    </a>
</div>

<!-- Departments Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <?php if (empty($departments)): ?>
        <div class="text-center py-16">
            <i class="fas fa-building text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No Departments Found</h3>
            <p class="text-gray-500 mb-6">Start by adding your first department</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Description</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Created</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($departments as $dept): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                #<?= $dept['id'] ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-semibold text-gray-900"><?= $dept['name'] ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-600 truncate max-w-xs"><?= $dept['description'] ?: 'No description' ?></p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-500"><?= formatDate($dept['created_at']) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="<?= url('departments/edit?id=' . $dept['id']) ?>" 
                                   class="text-blue-600 hover:text-blue-800 font-medium mr-3">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <button onclick="deleteDepartment(<?= $dept['id'] ?>, '<?= $dept['name'] ?>')" 
                                        class="text-red-600 hover:text-red-800 font-medium">
                                    <i class="fas fa-trash mr-1"></i> Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteDepartment(id, name) {
    if (!confirm(`Are you sure you want to delete department "${name}"? This will only work if no users or requests are linked to it.`)) {
        return;
    }
    
    showLoading();
    
    fetch('<?= url('departments/delete') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id=' + id + '&<?= CSRF_TOKEN_NAME ?>=' + '<?= generateCsrfToken() ?>'
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            alert('Department deleted successfully');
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
$pageTitle = 'Departments';
include __DIR__ . '/../layouts/main.php';
?>
