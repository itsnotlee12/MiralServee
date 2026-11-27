<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Include classes
require_once '../classes/Announcement.php';

// Initialize class
$announcement = new Announcement();

// Process form submission
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Create or update announcement
        if (isset($_POST['save_announcement'])) {
            $announcement->title = $_POST['title'];
            $announcement->description = $_POST['description'];
            $announcement->date = $_POST['date'];
            $announcement->status = $_POST['status'];
            
            if (empty($announcement->title) || empty($announcement->description) || empty($announcement->date)) {
                $error = "All fields are required.";
            } else {
                if (isset($_POST['announcement_id']) && !empty($_POST['announcement_id'])) {
                    // Update existing announcement
                    $announcement->id = $_POST['announcement_id'];
                    if ($announcement->update()) {
                        $message = "Announcement updated successfully.";
                    } else {
                        $error = "Failed to update announcement.";
                    }
                } else {
                    // Create new announcement
                    if ($announcement->create()) {
                        $message = "Announcement created successfully.";
                    } else {
                        $error = "Failed to create announcement.";
                    }
                }
            }
        }
        
        // Delete announcement
        if (isset($_POST['delete_announcement'])) {
            $id = $_POST['announcement_id'];
            if ($announcement->delete($id)) {
                $message = "Announcement deleted successfully.";
            } else {
                $error = "Failed to delete announcement.";
            }
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get announcements
$announcements = $announcement->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Announcements - Miral Welfare</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
  />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap"
    rel="stylesheet"
  />
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    .icon-lg {
      width: 1.5rem;
      height: 1.5rem;
    }
    .icon {
      display: inline-block;
      vertical-align: middle;
    }
    .icon-sm {
      width: 1rem;
      height: 1rem;
    }
    .icon-green {
      color: #22c55e;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-900">
  <div class="flex min-h-screen">
      <!-- Sidebar -->
    <aside class="w-64 border-r border-gray-200 bg-white flex flex-col">
      <div class="flex items-center gap-2 px-6 py-5 border-b border-gray-200">
        <i data-lucide="briefcase" class="icon icon-lg icon-green"></i>
        <span class="font-semibold text-green-800 text-lg select-none">Admin Panel</span>
      </div>
      <nav class="flex flex-col mt-4 space-y-1 px-2">
        <a href="index.php" class="flex items-center gap-3 px-4 py-2 rounded text-gray-900 hover:bg-gray-100">
          <i data-lucide="layout-dashboard" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">Dashboard</span>
        </a>
        <a href="announcements.php" class="flex items-center gap-3 px-4 py-2 rounded bg-green-600 text-white font-semibold">
          <i data-lucide="megaphone" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">Announcements</span>
        </a>
        <a href="manage_vrc.php" class="flex items-center gap-3 px-4 py-2 rounded text-gray-900 hover:bg-gray-100">
          <i data-lucide="graduation-cap" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">VRC Programs</span>
        </a>
        <a href="manage_enrollment.php" class="flex items-center gap-3 px-4 py-2 rounded text-gray-900 hover:bg-gray-100">
          <i data-lucide="file-text" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">Enrollments</span>
        </a>
        <a href="manage_appointment.php" class="flex items-center gap-3 px-4 py-2 rounded text-gray-900 hover:bg-gray-100">
          <i data-lucide="calendar" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">Appointments</span>
        </a>
        <a href="users.php" class="flex items-center gap-3 px-4 py-2 rounded text-gray-900 hover:bg-gray-100">
          <i data-lucide="users" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">User Management</span>
        </a>
        <a href="print_enrollment.php" class="flex items-center gap-3 px-4 py-2 rounded text-gray-900 hover:bg-gray-100">
          <i data-lucide="printer" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">Print Enrollments</span>
        </a>
        <a href="logout.php" class="flex items-center gap-3 px-4 py-2 rounded text-gray-900 hover:bg-gray-100 mt-auto">
          <i data-lucide="log-out" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">Logout</span>
        </a>
      </nav>
    </aside>

    <!-- Main content -->
    <main class="flex-1 p-6">
      <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
          <h1 class="text-2xl font-extrabold text-green-800 leading-tight">
            Announcements
          </h1>
          <p class="text-gray-600 text-sm mt-1 select-none">
            Create and manage announcements for users
          </p>
        </div>
        <button onclick="showAnnouncementModal()" class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-md px-4 py-2 select-none">
          <i class="fas fa-plus"></i> New Announcement
        </button>
      </header>

      <?php if ($message): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
          <p><?php echo $message; ?></p>
        </div>
      <?php endif; ?>
      
      <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
          <p><?php echo $error; ?></p>
        </div>
      <?php endif; ?>

      <!-- Announcements List -->
      <div class="bg-white rounded-lg shadow-sm divide-y divide-gray-200">
        <?php if (count($announcements) > 0): ?>
          <?php foreach ($announcements as $ann): ?>
            <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
              <div class="flex-1">
                <div class="flex items-center gap-2">
                  <h3 class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($ann['title']); ?></h3>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $ann['status'] === 'Published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                    <?php echo htmlspecialchars($ann['status']); ?>
                  </span>
                </div>
                <p class="text-sm text-gray-500 mt-1"><?php echo date('F j, Y', strtotime($ann['date'])); ?></p>
                <p class="text-gray-600 mt-2"><?php echo htmlspecialchars($ann['description']); ?></p>
              </div>
              <div class="flex items-center space-x-3">
                <button onclick="editAnnouncement(<?php echo htmlspecialchars(json_encode($ann)); ?>)" class="text-indigo-600 hover:text-indigo-900">
                  <i class="fas fa-edit"></i>
                </button>
                <button onclick="showDeleteConfirmation(<?php echo $ann['id']; ?>, '<?php echo htmlspecialchars($ann['title']); ?>')" class="text-red-600 hover:text-red-900">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="p-6 text-center text-gray-500">
            <p>No announcements found. Create your first announcement using the "New Announcement" button.</p>
          </div>
        <?php endif; ?>
      </div>
    </main>
  </div>

  <!-- Announcement Modal -->
  <div id="announcementModal" class="fixed inset-0 z-50 bg-black bg-opacity-40 flex justify-center items-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative mx-4">
      <button onclick="closeModal('announcementModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
        <i class="fas fa-times"></i>
      </button>
      
      <h2 id="modalTitle" class="text-xl font-bold text-green-800 mb-4">Create Announcement</h2>
      
      <form id="announcementForm" action="announcements.php" method="POST">
        <input type="hidden" id="announcement_id" name="announcement_id" value="">
        
        <div class="mb-4">
          <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
          <input type="text" id="title" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        
        <div class="mb-4">
          <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
          <textarea id="description" name="description" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
        </div>
        
        <div class="mb-4">
          <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
          <input type="date" id="date" name="date" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        
        <div class="mb-4">
          <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
          <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
            <option value="Draft">Draft</option>
            <option value="Published">Published</option>
          </select>
        </div>
        
        <div class="flex justify-end space-x-3">
          <button type="button" onclick="closeModal('announcementModal')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
            Cancel
          </button>
          <button type="submit" name="save_announcement" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Save
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="fixed inset-0 z-50 bg-black bg-opacity-40 flex justify-center items-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative mx-4">
      <button onclick="closeModal('deleteModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
        <i class="fas fa-times"></i>
      </button>
      
      <h2 class="text-xl font-bold text-red-600 mb-4">Delete Announcement</h2>
      
      <p class="text-gray-700 mb-6">Are you sure you want to delete the announcement <span id="deleteTitle" class="font-semibold"></span>? This action cannot be undone.</p>
      
      <form action="announcements.php" method="POST">
        <input type="hidden" id="delete_id" name="announcement_id" value="">
        
        <div class="flex justify-end space-x-3">
          <button type="button" onclick="closeModal('deleteModal')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
            Cancel
          </button>
          <button type="submit" name="delete_announcement" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
            Delete
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    lucide.createIcons();
    
    function closeModal(modalId) {
      document.getElementById(modalId).classList.add('hidden');
    }
    
    function showAnnouncementModal() {
      // Reset form
      document.getElementById('announcementForm').reset();
      document.getElementById('announcement_id').value = '';
      document.getElementById('modalTitle').textContent = 'Create Announcement';
      document.getElementById('date').value = new Date().toISOString().split('T')[0]; // Set today's date
      
      // Show modal
      document.getElementById('announcementModal').classList.remove('hidden');
    }
    
    function editAnnouncement(announcement) {
      // Populate form
      document.getElementById('announcement_id').value = announcement.id;
      document.getElementById('title').value = announcement.title;
      document.getElementById('description').value = announcement.description;
      document.getElementById('date').value = announcement.date;
      document.getElementById('status').value = announcement.status;
      
      // Update modal title
      document.getElementById('modalTitle').textContent = 'Edit Announcement';
      
      // Show modal
      document.getElementById('announcementModal').classList.remove('hidden');
    }
    
    function showDeleteConfirmation(id, title) {
      document.getElementById('delete_id').value = id;
      document.getElementById('deleteTitle').textContent = title;
      document.getElementById('deleteModal').classList.remove('hidden');
    }
  </script>
</body>
</html>