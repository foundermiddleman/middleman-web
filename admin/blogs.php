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
            $excerpt = trim($_POST['excerpt'] ?? '');
            $content = $_POST['content'] ?? ''; // Don't trim, preserve formatting
            $featured_image = trim($_POST['featured_image'] ?? '');
            $author = trim($_POST['author'] ?? 'Admin');
            $category = trim($_POST['category'] ?? '');
            $tags = trim($_POST['tags'] ?? '');
            $meta_description = trim($_POST['meta_description'] ?? '');
            $is_published = isset($_POST['is_published']) ? 1 : 0;
            
            // Auto-generate slug if empty
            if (empty($slug)) {
                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
            }
            
            $data = [
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $excerpt,
                'content' => $content,
                'featured_image' => $featured_image,
                'author' => $author,
                'category' => $category,
                'tags' => $tags,
                'meta_description' => $meta_description,
                'is_published' => $is_published
            ];
            
            // Set published_at timestamp if publishing
            if ($is_published) {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
            
            if ($post_action === 'add') {
                try {
                    db_insert('blog_posts', $data);
                    $message = 'Blog post added successfully!';
                    $action = 'list';
                } catch (Exception $e) {
                    $message = 'Error: ' . $e->getMessage();
                }
            } else {
                $edit_id = $_POST['id'];
                db_update('blog_posts', $data, 'id = ?', [$edit_id]);
                $message = 'Blog post updated successfully!';
                $action = 'list';
            }
        }
    }
}

// Handle delete
if ($action === 'delete' && $id) {
    db_delete('blog_posts', 'id = ?', [$id]);
    $message = 'Blog post deleted successfully!';
    $action = 'list';
}

// Get blog for editing
$blog = null;
if ($action === 'edit' && $id) {
    $blog = db_get_row("SELECT * FROM blog_posts WHERE id = ?", [$id]);
}

// Get all blogs for listing
$blogs = db_get_all("SELECT * FROM blog_posts ORDER BY created_at DESC");

// Blog categories
$categories = ['Corporate News', 'Industry Insights', 'Product Updates', 'Tips & Guides', 'Case Studies', 'Company Culture'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blogs - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Quill Rich Text Editor -->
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
            height: 500px;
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
        .ql-editor h2 { font-family: 'Poppins', sans-serif !important; font-size: 2em; font-weight: 700; color: #0A0B0B; }
        .ql-editor h3 { font-family: 'Poppins', sans-serif !important; font-size: 1.5em; font-weight: 600; color: #0A0B0B; }
        .ql-editor h4 { font-family: 'Poppins', sans-serif !important; font-size: 1.25em; font-weight: 600; color: #0A0B0B; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'nav.php'; ?>
    
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Blog Management</h1>
                    <p class="mt-2 text-sm text-gray-600">Create and manage blog posts</p>
                </div>
                <?php if ($action === 'list'): ?>
                <a href="?action=add" class="inline-flex items-center px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-sm transition-colors duration-150">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Post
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
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <?php
            $total = count($blogs);
            $published = count(array_filter($blogs, fn($b) => $b['is_published']));
            $drafts = $total - $published;
            $total_views = array_sum(array_column($blogs, 'views'));
            ?>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Posts</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total; ?></p>
                    </div>
                    <div class="p-3 bg-indigo-50 rounded-lg">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Published</p>
                        <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $published; ?></p>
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
                        <p class="text-sm font-medium text-gray-600">Drafts</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-2"><?php echo $drafts; ?></p>
                    </div>
                    <div class="p-3 bg-yellow-50 rounded-lg">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Views</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo number_format($total_views); ?></p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Blogs List -->
        <?php if (empty($blogs)): ?>
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No blog posts yet</h3>
            <p class="text-gray-500 mb-6">Get started by creating your first blog post</p>
            <a href="?action=add" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create First Post
            </a>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Views</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($blogs as $post): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if (!empty($post['featured_image'])): ?>
                            <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($post['title']); ?>"
                                 class="h-12 w-16 object-cover rounded">
                            <?php else: ?>
                            <div class="h-12 w-16 bg-gray-200 rounded flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($post['title']); ?></div>
                            <div class="text-sm text-gray-500">/{<?php echo htmlspecialchars($post['slug']); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($post['category']): ?>
                            <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">
                                <?php echo htmlspecialchars($post['category']); ?>
                            </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo htmlspecialchars($post['author']); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium <?php echo $post['is_published'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                <?php echo $post['is_published'] ? '● Published' : '○ Draft'; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo number_format($post['views']); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="?action=edit&id=<?php echo $post['id']; ?>" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                            <a href="?action=delete&id=<?php echo $post['id']; ?>" onclick="event.preventDefault(); openDeleteModal(this.href, 'blog post')" class="text-red-600 hover:text-red-900">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <?php elseif ($action === 'add' || $action === 'edit'): ?>
        <!-- Add/Edit Form -->
        <div class="bg-white shadow sm:rounded-lg">
            <form method="POST" class="space-y-6 p-6">
                <input type="hidden" name="action" value="<?php echo $action; ?>">
                <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?php echo $blog['id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Content Column -->
                    <div class="lg:col-span-2 space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Title *</label>
                            <input type="text" name="title" id="blog-title" required value="<?php echo htmlspecialchars($blog['title'] ?? ''); ?>"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"
                                   onkeyup="generateSlug()">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Excerpt</label>
                            <textarea name="excerpt" rows="3"
                                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"
                                      placeholder="Brief summary of the post..."><?php echo htmlspecialchars($blog['excerpt'] ?? ''); ?></textarea>
                            <p class="mt-1 text-xs text-gray-500">Short description shown on blog cards (optional)</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Content *</label>
                            <div id="editor-container"></div>
                            <textarea name="content" id="blog-content" style="display:none;"><?php echo htmlspecialchars($blog['content'] ?? ''); ?></textarea>
                            <p class="mt-1 text-xs text-red-600" id="content-error" style="display:none;">Content is required</p>
                        </div>
                    </div>
                    
                    <!-- Sidebar Column -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-sm font-semibold text-gray-900 mb-4">Publish Settings</h3>
                            
                            <div class="mb-4">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_published" value="1" <?php echo ($blog['is_published'] ?? 0) ? 'checked' : ''; ?>
                                           class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-gray-700">Published</span>
                                </label>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Author</label>
                                <input type="text" name="author" value="<?php echo htmlspecialchars($blog['author'] ?? 'Admin'); ?>"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 text-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <select name="category"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 text-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat; ?>" <?php echo ($blog['category'] ?? '') === $cat ? 'selected' : ''; ?>>
                                        <?php echo $cat; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-sm font-semibold text-gray-900 mb-4">SEO & Media</h3>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">URL Slug *</label>
                                <input type="text" name="slug" id="blog-slug" required value="<?php echo htmlspecialchars($blog['slug'] ?? ''); ?>"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 text-sm focus:outline-none focus:ring-red-500 focus:border-red-500"
                                       pattern="[a-z0-9-]+">
                                <p class="mt-1 text-xs text-gray-500">Auto-generated from title</p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Featured Image</label>
                                
                                <!-- Image Preview -->
                                <div id="image-preview-container" class="mb-3 <?php echo empty($blog['featured_image']) ? 'hidden' : ''; ?>">
                                    <img id="image-preview" src="<?php echo htmlspecialchars($blog['featured_image'] ?? ''); ?>" 
                                         alt="Preview" class="w-full h-40 object-cover rounded-lg border border-gray-300">
                                    <button type="button" onclick="removeImage()" 
                                            class="mt-2 text-xs text-red-600 hover:text-red-800">
                                        Remove Image
                                    </button>
                                </div>
                                
                                <!-- Upload Button -->
                                <div class="flex items-center space-x-2">
                                    <label class="flex-1 cursor-pointer">
                                        <div class="flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span id="upload-btn-text">Choose Image</span>
                                        </div>
                                        <input type="file" id="image-upload" accept="image/*" class="hidden" onchange="uploadImage(this)">
                                    </label>
                                </div>
                                
                                <!-- Hidden input to store the image URL -->
                                <input type="hidden" name="featured_image" id="featured-image-url" value="<?php echo htmlspecialchars($blog['featured_image'] ?? ''); ?>">
                                
                                <!-- Upload Status -->
                                <div id="upload-status" class="mt-2 text-xs"></div>
                                <p class="mt-1 text-xs text-gray-500">JPG, PNG, GIF or WebP (Max 5MB)</p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Tags</label>
                                <input type="text" name="tags" value="<?php echo htmlspecialchars($blog['tags'] ?? ''); ?>"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 text-sm focus:outline-none focus:ring-red-500 focus:border-red-500"
                                       placeholder="corporate, business, tips">
                                <p class="mt-1 text-xs text-gray-500">Comma-separated</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Meta Description</label>
                                <textarea name="meta_description" rows="3"
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 text-sm focus:outline-none focus:ring-red-500 focus:border-red-500"
                                          placeholder="SEO description..."><?php echo htmlspecialchars($blog['meta_description'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <a href="?action=list" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                            <button type="submit" class="bg-red-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-red-700">
                                <?php echo $action === 'add' ? 'Create Post' : 'Update Post'; ?>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
    <?php if ($action === 'add' || $action === 'edit'): ?>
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
        placeholder: 'Write your blog post content here...'
    });
    
    // Load existing content
    var existingContent = document.getElementById('blog-content').value;
    if (existingContent) {
        quill.root.innerHTML = existingContent;
    }
    
    // Update hidden textarea on form submit
    document.querySelector('form').onsubmit = function(e) {
        // Get content from Quill
        const content = quill.root.innerHTML;
        document.getElementById('blog-content').value = content;
        
        // Validate content (check if it's not empty or just whitespace)
        const textContent = quill.getText().trim();
        if (textContent.length === 0) {
            e.preventDefault();
            document.getElementById('content-error').style.display = 'block';
            document.getElementById('editor-container').scrollIntoView({ behavior: 'smooth', block: 'center' });
            return false;
        }
        
        // Hide error if validation passes
        document.getElementById('content-error').style.display = 'none';
        return true;
    };
    
    function generateSlug() {
        const title = document.getElementById('blog-title').value;
        const slugField = document.getElementById('blog-slug');
        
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
    
    document.getElementById('blog-slug')?.addEventListener('input', function() {
        this.dataset.manuallyEdited = 'true';
    });
    
    // Image Upload Functions
    function uploadImage(input) {
        const file = input.files[0];
        if (!file) return;
        
        // Validate file size
        if (file.size > 5 * 1024 * 1024) {
            showUploadStatus('File too large. Maximum size is 5MB.', 'error');
            input.value = '';
            return;
        }
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            showUploadStatus('Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.', 'error');
            input.value = '';
            return;
        }
        
        // Show loading state
        document.getElementById('upload-btn-text').textContent = 'Uploading...';
        showUploadStatus('Uploading image...', 'loading');
        
        // Create form data
        const formData = new FormData();
        formData.append('image', file);
        formData.append('type', 'blog');
        
        // Upload image
        fetch('upload_image.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update preview
                document.getElementById('image-preview').src = data.url;
                document.getElementById('image-preview-container').classList.remove('hidden');
                
                // Update hidden input
                document.getElementById('featured-image-url').value = data.url;
                
                // Show success message
                showUploadStatus('Image uploaded successfully!', 'success');
                document.getElementById('upload-btn-text').textContent = 'Change Image';
            } else {
                showUploadStatus(data.message || 'Upload failed', 'error');
                document.getElementById('upload-btn-text').textContent = 'Choose Image';
            }
        })
        .catch(error => {
            console.error('Upload error:', error);
            showUploadStatus('Upload failed. Please try again.', 'error');
            document.getElementById('upload-btn-text').textContent = 'Choose Image';
        });
        
        // Reset input
        input.value = '';
    }
    
    function removeImage() {
        document.getElementById('image-preview-container').classList.add('hidden');
        document.getElementById('featured-image-url').value = '';
        document.getElementById('upload-btn-text').textContent = 'Choose Image';
        showUploadStatus('', '');
    }
    
    function showUploadStatus(message, type) {
        const statusEl = document.getElementById('upload-status');
        statusEl.textContent = message;
        
        // Remove old classes
        statusEl.classList.remove('text-green-600', 'text-red-600', 'text-blue-600');
        
        // Add new class based on type
        if (type === 'success') {
            statusEl.classList.add('text-green-600');
        } else if (type === 'error') {
            statusEl.classList.add('text-red-600');
        } else if (type === 'loading') {
            statusEl.classList.add('text-blue-600');
        }
    }
    <?php endif; ?>
    </script>
    
    <?php include 'delete_modal.php'; ?>
</body>
</html>
