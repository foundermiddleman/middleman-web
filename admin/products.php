<?php
require_once 'auth.php';
require_once '../db_config.php';

$message = '';
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $post_action = $_POST['action'];
        
        if ($post_action === 'add' || $post_action === 'edit') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $icon_svg = trim($_POST['icon_svg'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $items = $_POST['items'] ?? [];
            $display_order = intval($_POST['display_order'] ?? 0);
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            // Filter empty items
            $items = array_filter($items, function($v) { return !empty(trim($v)); });
            
            $data = [
                'title' => $title,
                'description' => $description,
                'icon_svg' => $icon_svg,
                'category' => $category,
                'items' => json_encode(array_values($items)),
                'display_order' => $display_order,
                'is_active' => $is_active
            ];
            
            if ($post_action === 'add') {
                db_insert('products', $data);
                $message = 'Product added successfully!';
                $action = 'list';
            } else {
                $edit_id = $_POST['id'];
                db_update('products', $data, 'id = ?', [$edit_id]);
                $message = 'Product updated successfully!';
                $action = 'list';
            }
        }
    }
}

// Handle delete
if ($action === 'delete' && $id) {
    db_delete('products', 'id = ?', [$id]);
    $message = 'Product deleted successfully!';
    $action = 'list';
}

// Get product for editing
$product = null;
if ($action === 'edit' && $id) {
    $product = db_get_row("SELECT * FROM products WHERE id = ?", [$id]);
    if ($product && $product['items']) {
        $product['items'] = json_decode($product['items'], true);
    }
}

// Get all products for listing
$products = db_get_all("SELECT * FROM products ORDER BY display_order ASC, id DESC");

// Product categories
$categories = ['office', 'tech', 'apparel', 'gifting', 'promotional', 'custom', 'other'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'nav.php'; ?>
    
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Products Management</h1>
                    <p class="mt-2 text-sm text-gray-600">Manage your product catalogue and offerings</p>
                </div>
                <?php if ($action === 'list'): ?>
                <a href="?action=add" class="inline-flex items-center px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-sm transition-colors duration-150">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Product
                </a>
                <?php else: ?>
                <a href="?action=list" class="inline-flex items-center px-4 py-2.5 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg shadow-sm transition-colors duration-150">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to List
                </a>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if ($message): ?>
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-green-700 font-medium"><?php echo htmlspecialchars($message); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($action === 'list'): 
            $totalItems = 0;
            foreach ($products as $prod) {
                $items = json_decode($prod['items'], true) ?? [];
                $totalItems += count($items);
            }
        ?>
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Products</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo count($products); ?></p>
                    </div>
                    <div class="p-3 bg-indigo-50 rounded-lg">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Active Products</p>
                        <p class="text-3xl font-bold text-green-600 mt-2"><?php echo count(array_filter($products, fn($p) => $p['is_active'])); ?></p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Items</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo $totalItems; ?></p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Inactive Products</p>
                        <p class="text-3xl font-bold text-red-600 mt-2"><?php echo count(array_filter($products, fn($p) => !$p['is_active'])); ?></p>
                    </div>
                    <div class="p-3 bg-red-50 rounded-lg">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- List View - Card Grid -->
        <?php if (empty($products)): ?>
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No products yet</h3>
            <p class="text-gray-500 mb-6">Get started by adding your first product</p>
            <a href="?action=add" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add First Product
            </a>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($products as $prod): 
                $items = json_decode($prod['items'], true) ?? [];
            ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-hover">
                <!-- Status Badge -->
                <div class="px-6 pt-6 pb-4">
                    <div class="flex items-start justify-between mb-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium <?php echo $prod['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                            <?php echo $prod['is_active'] ? '● Active' : '○ Inactive'; ?>
                        </span>
                        <div class="flex items-center space-x-2">
                            <?php if (!empty($prod['category'])): ?>
                            <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">
                                <?php echo ucfirst(htmlspecialchars($prod['category'])); ?>
                            </span>
                            <?php endif; ?>
                            <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                                #<?php echo $prod['display_order']; ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Title -->
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        <?php echo htmlspecialchars($prod['title']); ?>
                    </h3>
                    
                    <!-- Description -->
                    <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                        <?php echo htmlspecialchars($prod['description']); ?>
                    </p>
                    
                    <!-- Items -->
                    <?php if (!empty($items)): ?>
                    <div class="mb-4">
                        <p class="text-xs font-medium text-gray-500 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                            </svg>
                            <?php echo count($items); ?> Items:
                        </p>
                        <ul class="space-y-1">
                            <?php foreach (array_slice($items, 0, 4) as $item): ?>
                            <li class="text-xs text-gray-600 flex items-start">
                                <svg class="w-4 h-4 text-indigo-500 mr-1.5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <?php echo htmlspecialchars($item); ?>
                            </li>
                            <?php endforeach; ?>
                            <?php if (count($items) > 4): ?>
                            <li class="text-xs text-gray-400 italic ml-5">+<?php echo count($items) - 4; ?> more</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-xs text-gray-500">ID: <?php echo $prod['id']; ?></span>
                    <div class="flex space-x-2">
                        <a href="?action=edit&id=<?php echo $prod['id']; ?>" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-md transition-colors duration-150">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <a href="?action=delete&id=<?php echo $prod['id']; ?>" onclick="event.preventDefault(); openDeleteModal(this.href, 'product')" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md transition-colors duration-150">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php elseif ($action === 'add' || $action === 'edit'): ?>
            <!-- Add/Edit Form -->
            <div class="bg-white shadow sm:rounded-lg">
                <form method="POST" class="space-y-6 p-6">
                    <input type="hidden" name="action" value="<?php echo $action; ?>">
                    <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <?php endif; ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Product Title *</label>
                        <input type="text" name="title" required value="<?php echo htmlspecialchars($product['title'] ?? ''); ?>"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description *</label>
                        <textarea name="description" rows="3" required
                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Category</label>
                        <select name="category"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo ($product['category'] ?? '') === $cat ? 'selected' : ''; ?>>
                                <?php echo ucfirst($cat); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Icon SVG Path</label>
                        <input type="text" name="icon_svg" value="<?php echo htmlspecialchars($product['icon_svg'] ?? ''); ?>"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"
                               placeholder='<path stroke-linecap="round" ...'>
                        <p class="mt-1 text-xs text-gray-500">SVG path element for icon (optional)</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Items</label>
                        <div id="items-list" class="space-y-2">
                            <?php 
                            $items = $product['items'] ?? ['', '', ''];
                            foreach ($items as $idx => $item): 
                            ?>
                            <input type="text" name="items[]" value="<?php echo htmlspecialchars($item); ?>"
                                   class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"
                                   placeholder="Item <?php echo $idx + 1; ?>">
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addItem()" class="mt-2 text-sm text-red-600 hover:text-red-900">+ Add Item</button>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Display Order</label>
                            <input type="number" name="display_order" value="<?php echo $product['display_order'] ?? 0; ?>"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div class="flex items-center pt-6">
                            <input type="checkbox" name="is_active" id="is_active" value="1" <?php echo ($product['is_active'] ?? 1) ? 'checked' : ''; ?>
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <a href="?action=list" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                        <button type="submit" class="bg-red-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-red-700">
                            <?php echo $action === 'add' ? 'Add Product' : 'Update Product'; ?>
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    function addItem() {
        const list = document.getElementById('items-list');
        const count = list.querySelectorAll('input').length + 1;
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'items[]';
        input.placeholder = 'Item ' + count;
        input.className = 'block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500';
        list.appendChild(input);
    }
    </script>
    
    <?php include 'delete_modal.php'; ?>
</body>
</html>
