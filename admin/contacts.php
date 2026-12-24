<?php
require_once 'auth.php';
require_once '../db_config.php';

$message = '';
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $post_action = $_POST['action'];
        
        if ($post_action === 'update_status') {
            $contact_id = $_POST['id'];
            $status = $_POST['status'];
            $admin_notes = trim($_POST['admin_notes'] ?? '');
            
            $update_data = ['status' => $status];
            
            if (!empty($admin_notes)) {
                $update_data['admin_notes'] = $admin_notes;
            }
            
            if ($status === 'read') {
                $update_data['read_at'] = date('Y-m-d H:i:s');
            } elseif ($status === 'replied') {
                $update_data['replied_at'] = date('Y-m-d H:i:s');
            }
            
            db_update('contact_submissions', $update_data, 'id = ?', [$contact_id]);
            $message = 'Contact status updated successfully!';
            $action = 'list';
        }
    }
}

// Handle delete
if ($action === 'delete' && $id) {
    db_delete('contact_submissions', 'id = ?', [$id]);
    $message = 'Contact submission deleted successfully!';
    $action = 'list';
}

// Mark as read when viewing
if ($action === 'view' && $id) {
    $contact = db_get_row("SELECT * FROM contact_submissions WHERE id = ?", [$id]);
    if ($contact && $contact['status'] === 'new') {
        db_update('contact_submissions', ['status' => 'read', 'read_at' => date('Y-m-d H:i:s')], 'id = ?', [$id]);
    }
} else {
    $contact = null;
}

// Get all contacts for listing
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

$where_conditions = [];
$params = [];

if ($filter !== 'all') {
    $where_conditions[] = 'status = ?';
    $params[] = $filter;
}

if (!empty($search)) {
    $where_conditions[] = '(name LIKE ? OR email LIKE ? OR company LIKE ? OR message LIKE ?)';
    $search_param = '%' . $search . '%';
    $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param]);
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
$contacts = db_get_all("SELECT * FROM contact_submissions $where_clause ORDER BY submitted_at DESC", $params);

// Get statistics
$stats = [
    'total' => db_get_value("SELECT COUNT(*) FROM contact_submissions"),
    'new' => db_get_value("SELECT COUNT(*) FROM contact_submissions WHERE status = 'new'"),
    'read' => db_get_value("SELECT COUNT(*) FROM contact_submissions WHERE status = 'read'"),
    'replied' => db_get_value("SELECT COUNT(*) FROM contact_submissions WHERE status = 'replied'"),
    'closed' => db_get_value("SELECT COUNT(*) FROM contact_submissions WHERE status = 'closed'")
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Submissions - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-new { background-color: #DBEAFE; color: #1E40AF; }
        .status-read { background-color: #FEF3C7; color: #92400E; }
        .status-replied { background-color: #D1FAE5; color: #065F46; }
        .status-closed { background-color: #E5E7EB; color: #374151; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'nav.php'; ?>
    
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <?php if ($action === 'list'): ?>
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Contact Submissions</h1>
                    <p class="mt-2 text-sm text-gray-600">Manage and respond to customer inquiries</p>
                </div>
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
        
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
            <a href="?filter=all" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $stats['total']; ?></p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </a>
            
            <a href="?filter=new" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">New</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo $stats['new']; ?></p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </a>
            
            <a href="?filter=read" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Read</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-2"><?php echo $stats['read']; ?></p>
                    </div>
                    <div class="p-3 bg-yellow-50 rounded-lg">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                </div>
            </a>
            
            <a href="?filter=replied" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Replied</p>
                        <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $stats['replied']; ?></p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </a>
            
            <a href="?filter=closed" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Closed</p>
                        <p class="text-3xl font-bold text-gray-600 mt-2"><?php echo $stats['closed']; ?></p>
                    </div>
                    <div class="p-3 bg-gray-100 rounded-lg">
                        <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>
            </a>
        </div>
        
        <!-- Search and Filter -->
        <div class="mb-6 bg-white rounded-xl shadow-sm p-4">
            <form method="GET" class="flex gap-4">
                <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                <input 
                    type="text" 
                    name="search" 
                    value="<?php echo htmlspecialchars($search); ?>"
                    placeholder="Search by name, email, company, or message..."
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                <button type="submit" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-150">
                    Search
                </button>
                <?php if (!empty($search)): ?>
                <a href="?filter=<?php echo htmlspecialchars($filter); ?>" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-colors duration-150">
                    Clear
                </a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Contacts List -->
        <?php if (empty($contacts)): ?>
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No contact submissions found</h3>
            <p class="text-gray-500">Contact submissions will appear here when customers submit the contact form.</p>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($contacts as $c): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150 <?php echo $c['status'] === 'new' ? 'bg-blue-50' : ''; ?>">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-red-100 rounded-full flex items-center justify-center">
                                        <span class="text-red-600 font-semibold text-sm"><?php echo strtoupper(substr($c['name'], 0, 2)); ?></span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($c['name']); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars($c['email']); ?></div>
                                        <?php if (!empty($c['company'])): ?>
                                        <div class="text-xs text-gray-400"><?php echo htmlspecialchars($c['company']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">
                                    <?php echo !empty($c['service_interest']) ? ucwords(str_replace('_', ' ', htmlspecialchars($c['service_interest']))) : 'General'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 line-clamp-2 max-w-md"><?php echo htmlspecialchars(substr($c['message'], 0, 100)); ?><?php echo strlen($c['message']) > 100 ? '...' : ''; ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="status-badge status-<?php echo $c['status']; ?>">
                                    <?php echo ucfirst($c['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('M j, Y', strtotime($c['submitted_at'])); ?><br>
                                <span class="text-xs text-gray-400"><?php echo date('g:i A', strtotime($c['submitted_at'])); ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="?action=view&id=<?php echo $c['id']; ?>" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                <a href="mailto:<?php echo htmlspecialchars($c['email']); ?>" class="text-green-600 hover:text-green-900 mr-3">Reply</a>
                                <a href="?action=delete&id=<?php echo $c['id']; ?>" onclick="event.preventDefault(); openDeleteModal(this.href, 'contact submission')" class="text-red-600 hover:text-red-900">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <?php elseif ($action === 'view' && $contact): ?>
        <!-- View Contact Detail -->
        <div class="mb-8">
            <a href="?action=list" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-4">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to List
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Contact Submission Details</h1>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Contact Info Card -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-16 w-16 bg-red-100 rounded-full flex items-center justify-center">
                                <span class="text-red-600 font-bold text-xl"><?php echo strtoupper(substr($contact['name'], 0, 2)); ?></span>
                            </div>
                            <div class="ml-4">
                                <h2 class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($contact['name']); ?></h2>
                                <?php if (!empty($contact['company'])): ?>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($contact['company']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <span class="status-badge status-<?php echo $contact['status']; ?>">
                            <?php echo ucfirst($contact['status']); ?>
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="flex items-center text-sm">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="text-blue-600 hover:underline"><?php echo htmlspecialchars($contact['email']); ?></a>
                        </div>
                        <?php if (!empty($contact['phone'])): ?>
                        <div class="flex items-center text-sm">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>" class="text-gray-700 hover:underline"><?php echo htmlspecialchars($contact['phone']); ?></a>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($contact['service_interest'])): ?>
                    <div class="mb-6">
                        <label class="text-sm font-medium text-gray-700 block mb-2">Service Interest:</label>
                        <span class="text-sm font-medium text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-full">
                            <?php echo ucwords(str_replace('_', ' ', htmlspecialchars($contact['service_interest']))); ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-700 block mb-2">Message:</label>
                        <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-800 whitespace-pre-wrap border border-gray-200"><?php echo htmlspecialchars($contact['message']); ?></div>
                    </div>
                </div>
                
                <!-- Admin Notes -->
                <?php if (!empty($contact['admin_notes'])): ?>
                <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-semibold text-yellow-800 mb-1">Admin Notes:</h4>
                            <p class="text-sm text-yellow-700"><?php echo nl2br(htmlspecialchars($contact['admin_notes'])); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-150">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Reply via Email
                        </a>
                        <?php if (!empty($contact['phone'])): ?>
                        <a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-150">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            Call Contact
                        </a>
                        <?php endif; ?>
                        <a href="?action=delete&id=<?php echo $contact['id']; ?>" onclick="event.preventDefault(); openDeleteModal(this.href, 'contact submission')" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-150">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete Submission
                        </a>
                    </div>
                </div>
                
                <!-- Update Status Form -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                <option value="new" <?php echo $contact['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                <option value="read" <?php echo $contact['status'] === 'read' ? 'selected' : ''; ?>>Read</option>
                                <option value="replied" <?php echo $contact['status'] === 'replied' ? 'selected' : ''; ?>>Replied</option>
                                <option value="closed" <?php echo $contact['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes</label>
                            <textarea name="admin_notes" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Add notes about this contact..."><?php echo htmlspecialchars($contact['admin_notes'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-150">
                            Update Status
                        </button>
                    </form>
                </div>
                
                <!-- Submission Info -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Submission Info</h3>
                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-gray-600">Submitted:</dt>
                            <dd class="text-gray-900 font-medium"><?php echo date('F j, Y, g:i A', strtotime($contact['submitted_at'])); ?></dd>
                        </div>
                        <?php if ($contact['read_at']): ?>
                        <div>
                            <dt class="text-gray-600">Read:</dt>
                            <dd class="text-gray-900 font-medium"><?php echo date('F j, Y, g:i A', strtotime($contact['read_at'])); ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if ($contact['replied_at']): ?>
                        <div>
                            <dt class="text-gray-600">Replied:</dt>
                            <dd class="text-gray-900 font-medium"><?php echo date('F j, Y, g:i A', strtotime($contact['replied_at'])); ?></dd>
                        </div>
                        <?php endif; ?>
                        <div>
                            <dt class="text-gray-600">IP Address:</dt>
                            <dd class="text-gray-900 font-mono text-xs"><?php echo htmlspecialchars($contact['ip_address']); ?></dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <?php include 'delete_modal.php'; ?>
</body>
</html>
