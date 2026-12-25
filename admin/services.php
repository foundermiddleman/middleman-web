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
            $slug = trim($_POST['slug'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $icon_svg = trim($_POST['icon_svg'] ?? '');
            $features = $_POST['features'] ?? [];
            $display_order = intval($_POST['display_order'] ?? 0);
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            // Auto-generate slug if empty
            if (empty($slug)) {
                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
            }
            
            // Filter empty features
            $features = array_filter($features, function($v) { return !empty(trim($v)); });
            
            $data = [
                'title' => $title,
                'slug' => $slug,
                'description' => $description,
                'content' => $content,
                'icon_svg' => $icon_svg,
                'features' => json_encode(array_values($features)),
                'display_order' => $display_order,
                'is_active' => $is_active
            ];
            
            if ($post_action === 'add') {
                try {
                    db_insert('services', $data);
                    $message = 'Service added successfully!';
                    $action = 'list';
                } catch (Exception $e) {
                    $message = 'Error: ' . $e->getMessage();
                }
            } else {
                $edit_id = $_POST['id'];
                db_update('services', $data, 'id = ?', [$edit_id]);
                $message = 'Service updated successfully!';
                $action = 'list';
            }
        }
    }
}

// Handle delete
if ($action === 'delete' && $id) {
    db_delete('services', 'id = ?', [$id]);
    $message = 'Service deleted successfully!';
    $action = 'list';
}

// Get service for editing
$service = null;
if ($action === 'edit' && $id) {
    $service = db_get_row("SELECT * FROM services WHERE id = ?", [$id]);
    if ($service && $service['features']) {
        $service['features'] = json_decode($service['features'], true);
    }
}

// Get all services for listing
$services = db_get_all("SELECT * FROM services ORDER BY display_order ASC, id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Quill Rich Text Editor (No API key required) -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    
    <!-- Poppins Font for Editor -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        
        /* Quill Editor Styling */
        #editor-container {
            height: 400px;
            background: white;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
        }
        .ql-toolbar {
            border-top-left-radius: 0.375rem;
            border-top-right-radius: 0.375rem;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }
        .ql-container {
            font-family: 'Poppins', sans-serif !important;
            font-size: 15px;
            line-height: 1.7;
            border-bottom-left-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }
        .ql-editor {
            font-family: 'Poppins', sans-serif !important;
            color: #6E6E6E;
        }
        .ql-editor h2 {
            font-family: 'Poppins', sans-serif !important;
            font-size: 2em;
            font-weight: 700;
            color: #0A0B0B;
            margin-top: 1em;
            margin-bottom: 0.5em;
            line-height: 1.3;
        }
        .ql-editor h3 {
            font-family: 'Poppins', sans-serif !important;
            font-size: 1.5em;
            font-weight: 600;
            color: #0A0B0B;
            margin-top: 0.8em;
            margin-bottom: 0.4em;
        }
        .ql-editor h4 {
            font-family: 'Poppins', sans-serif !important;
            font-size: 1.25em;
            font-weight: 600;
            color: #0A0B0B;
            margin-top: 0.6em;
            margin-bottom: 0.3em;
        }
        .ql-editor p {
            font-family: 'Poppins', sans-serif !important;
            margin-bottom: 1em;
            line-height: 1.7;
        }
        .ql-editor strong {
            font-weight: 600;
            color: #0A0B0B;
        }
        .ql-editor a {
            color: #DD101B;
            text-decoration: underline;
        }
        .ql-editor blockquote {
            border-left: 4px solid #DD101B;
            padding-left: 1em;
            margin: 1em 0;
            font-style: italic;
        }
        .ql-editor ul, .ql-editor ol {
            padding-left: 1.5em;
        }
        .ql-snow .ql-picker.ql-header .ql-picker-label[data-value="2"]::before,
        .ql-snow .ql-picker.ql-header .ql-picker-item[data-value="2"]::before {
            content: 'Heading 2' !important;
            font-family: 'Poppins', sans-serif !important;
        }
        .ql-snow .ql-picker.ql-header .ql-picker-label[data-value="3"]::before,
        .ql-snow .ql-picker.ql-header .ql-picker-item[data-value="3"]::before {
            content: 'Heading 3' !important;
            font-family: 'Poppins', sans-serif !important;
        }
        .ql-snow .ql-picker.ql-header .ql-picker-label[data-value="4"]::before,
        .ql-snow .ql-picker.ql-header .ql-picker-item[data-value="4"]::before {
            content: 'Heading 4' !important;
            font-family: 'Poppins', sans-serif !important;
        }
        .ql-snow .ql-picker.ql-header .ql-picker-label:not([data-value])::before,
        .ql-snow .ql-picker.ql-header .ql-picker-item:not([data-value])::before {
            content: 'Normal' !important;
            font-family: 'Poppins', sans-serif !important;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'nav.php'; ?>
    
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Services Management</h1>
                    <p class="mt-2 text-sm text-gray-600">Manage your corporate services and offerings</p>
                </div>
                <?php if ($action === 'list'): ?>
                <a href="?action=add" class="inline-flex items-center px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-sm transition-colors duration-150">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Service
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
        
        <?php if ($action === 'list'): ?>
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Services</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo count($services); ?></p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Active Services</p>
                        <p class="text-3xl font-bold text-green-600 mt-2"><?php echo count(array_filter($services, fn($s) => $s['is_active'])); ?></p>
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
                        <p class="text-sm font-medium text-gray-600">Inactive Services</p>
                        <p class="text-3xl font-bold text-red-600 mt-2"><?php echo count(array_filter($services, fn($s) => !$s['is_active'])); ?></p>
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
        <?php if (empty($services)): ?>
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No services yet</h3>
            <p class="text-gray-500 mb-6">Get started by creating your first service</p>
            <a href="?action=add" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add First Service
            </a>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($services as $svc): 
                $features = json_decode($svc['features'], true) ?? [];
            ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-hover">
                <!-- Status Badge -->
                <div class="px-6 pt-6 pb-4">
                    <div class="flex items-start justify-between mb-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium <?php echo $svc['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                            <?php echo $svc['is_active'] ? '● Active' : '○ Inactive'; ?>
                        </span>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                            Order: <?php echo $svc['display_order']; ?>
                        </span>
                    </div>
                    
                    <!-- Title -->
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        <?php echo htmlspecialchars($svc['title']); ?>
                    </h3>
                    
                    <!-- Description -->
                    <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                        <?php echo htmlspecialchars($svc['description']); ?>
                    </p>
                    
                    <!-- Features -->
                    <?php if (!empty($features)): ?>
                    <div class="mb-4">
                        <p class="text-xs font-medium text-gray-500 mb-2">Features:</p>
                        <ul class="space-y-1">
                            <?php foreach (array_slice($features, 0, 3) as $feature): ?>
                            <li class="text-xs text-gray-600 flex items-start">
                                <svg class="w-4 h-4 text-red-500 mr-1.5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <?php echo htmlspecialchars($feature); ?>
                            </li>
                            <?php endforeach; ?>
                            <?php if (count($features) > 3): ?>
                            <li class="text-xs text-gray-400 italic">+<?php echo count($features) - 3; ?> more</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-xs text-gray-500">ID: <?php echo $svc['id']; ?></span>
                    <div class="flex space-x-2">
                        <a href="?action=edit&id=<?php echo $svc['id']; ?>" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-md transition-colors duration-150">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <a href="?action=delete&id=<?php echo $svc['id']; ?>" onclick="event.preventDefault(); openDeleteModal(this.href, 'service')" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md transition-colors duration-150">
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
                    <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                    <?php endif; ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title *</label>
                        <input type="text" name="title" id="service-title" required value="<?php echo htmlspecialchars($service['title'] ?? ''); ?>"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"
                               onkeyup="generateSlug()">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">URL Slug *</label>
                        <input type="text" name="slug" id="service-slug" required value="<?php echo htmlspecialchars($service['slug'] ?? ''); ?>"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"
                               pattern="[a-z0-9-]+" placeholder="service-name">
                        <p class="mt-1 text-xs text-gray-500">URL-friendly name (lowercase, hyphens only). Will be auto-generated from title if left empty.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Short Description *</label>
                        <textarea name="description" rows="3" required
                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"><?php echo htmlspecialchars($service['description'] ?? ''); ?></textarea>
                        <p class="mt-1 text-xs text-gray-500">Brief description shown on service cards and listing pages</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Page Content</label>
                        <div id="editor-container"></div>
                        <textarea name="content" id="service-content" style="display:none;"><?php echo htmlspecialchars($service['content'] ?? ''); ?></textarea>
                        <p class="mt-2 text-xs text-gray-500">Detailed formatted content for the dedicated service page. Use the editor toolbar for formatting.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Icon SVG Path</label>
                        <input type="text" name="icon_svg" value="<?php echo htmlspecialchars($service['icon_svg'] ?? ''); ?>"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"
                               placeholder='<path stroke-linecap="round" ...'>
                        <p class="mt-1 text-xs text-gray-500">SVG path element for icon (optional)</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Features</label>
                        <div id="features-list" class="space-y-2">
                            <?php 
                            $features = $service['features'] ?? ['', '', ''];
                            foreach ($features as $idx => $feature): 
                            ?>
                            <input type="text" name="features[]" value="<?php echo htmlspecialchars($feature); ?>"
                                   class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"
                                   placeholder="Feature <?php echo $idx + 1; ?>">
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addFeature()" class="mt-2 text-sm text-red-600 hover:text-red-900">+ Add Feature</button>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Display Order</label>
                            <input type="number" name="display_order" value="<?php echo $service['display_order'] ?? 0; ?>"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div class="flex items-center pt-6">
                            <input type="checkbox" name="is_active" id="is_active" value="1" <?php echo ($service['is_active'] ?? 1) ? 'checked' : ''; ?>
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <a href="?action=list" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                        <button type="submit" class="bg-red-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-red-700">
                            <?php echo $action === 'add' ? 'Add Service' : 'Update Service'; ?>
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    // Initialize Quill Rich Text Editor
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [2, 3, 4, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link', 'image'],
                ['blockquote', 'code-block'],
                ['clean']
            ]
        },
        placeholder: 'Enter detailed content for the service page...'
    });
    
    // Load existing content
    var existingContent = document.getElementById('service-content').value;
    if (existingContent) {
        quill.root.innerHTML = existingContent;
    }
    
    // Update hidden textarea on form submit
    document.querySelector('form').onsubmit = function() {
        document.getElementById('service-content').value = quill.root.innerHTML;
    };
    
    function addFeature() {
        const list = document.getElementById('features-list');
        const count = list.querySelectorAll('input').length + 1;
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'features[]';
        input.placeholder = 'Feature ' + count;
        input.className = 'block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500';
        list.appendChild(input);
    }
    
    function generateSlug() {
        const title = document.getElementById('service-title').value;
        const slugField = document.getElementById('service-slug');
        
        // Only auto-generate if slug field is empty or was auto-generated
        if (!slugField.dataset.manuallyEdited) {
            const slug = title
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim();
            slugField.value = slug;
        }
    }
    
    // Mark slug as manually edited if user types in it
    document.getElementById('service-slug')?.addEventListener('input', function() {
        this.dataset.manuallyEdited = 'true';
    });
    </script>
    
    <?php include 'delete_modal.php'; ?>
</body>
</html>
