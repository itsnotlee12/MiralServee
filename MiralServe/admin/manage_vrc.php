<?php
session_start();

// Check if ang user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}


require_once '../classes/Program.php';
require_once '../classes/Enrollment.php';


$program = new Program();
$enrollment = new Enrollment();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Create or update VRC program
        if (isset($_POST['save_program'])) {
            $program->name = $_POST['name'];
            $program->description = $_POST['description'];
            $program->capacity = $_POST['capacity'];
            $program->start_date = $_POST['start_date'];
            $program->end_date = $_POST['end_date'];
            $program->location = $_POST['location'];
            $program->year_batch = $_POST['year_batch'];
            $program->program_type = 'VRC';
            $program->is_active = isset($_POST['is_active']) ? true : false;
            
            if (empty($program->name) || empty($program->capacity) || empty($program->start_date) || empty($program->end_date) || empty($program->year_batch)) {
                $error = "All required fields must be filled.";
            } else {
                if (isset($_POST['program_id']) && !empty($_POST['program_id'])) {
                    // Update existing program
                    $program->id = $_POST['program_id'];
                    if ($program->update()) {
                        $message = "VRC Program updated successfully.";
                    } else {
                        $error = "Failed to update program.";
                    }
                } else {
                    // Create new program
                    if ($program->create()) {
                        $message = "VRC Program created successfully.";
                    } else {
                        $error = "Failed to create program.";
                    }
                }
            }
        }
        
        // Delete program
        if (isset($_POST['delete_program'])) {
            $program_id = $_POST['program_id'];
            if ($program->delete($program_id)) {
                $message = "VRC Program deleted successfully.";
            } else {
                $error = "Failed to delete program.";
            }
        }
        
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get all the VRC programs
$vrc_programs = $program->getVRCPrograms();

// Get the program statistics
$stats = $program->getStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage VRC Programs - Miral Welfare</title>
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
        <a href="announcements.php" class="flex items-center gap-3 px-4 py-2 rounded text-gray-900 hover:bg-gray-100">
          <i data-lucide="megaphone" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">Announcements</span>
        </a>
        <a href="manage_vrc.php" class="flex items-center gap-3 px-4 py-2 rounded bg-green-600 text-white font-semibold">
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
            VRC Program Management
          </h1>
          <p class="text-gray-600 text-sm mt-1 select-none">
            Manage Vocational Rehabilitation Center programs and batches
          </p>
        </div>
        <button onclick="showProgramModal()" class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-md px-4 py-2 select-none">
          <i class="fas fa-plus"></i> New VRC Program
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

      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl p-6 shadow-md">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm mb-1">Total Programs</p>
              <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total_programs']; ?></p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
              <i class="fas fa-graduation-cap text-blue-600"></i>
            </div>
          </div>
        </div>
        
        <div class="bg-white rounded-xl p-6 shadow-md">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm mb-1">VRC Programs</p>
              <p class="text-2xl font-bold text-gray-900"><?php echo $stats['vrc_programs']; ?></p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
              <i class="fas fa-tools text-green-600"></i>
            </div>
          </div>
        </div>
        
        <div class="bg-white rounded-xl p-6 shadow-md">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm mb-1">Total Capacity</p>
              <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total_capacity']; ?></p>
            </div>
            <div class="p-3 bg-purple-100 rounded-full">
              <i class="fas fa-users text-purple-600"></i>
            </div>
          </div>
        </div>
        
        <div class="bg-white rounded-xl p-6 shadow-md">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm mb-1">Enrolled</p>
              <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total_enrolled']; ?></p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
              <i class="fas fa-user-check text-yellow-600"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- VRC Programs List -->
      <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">VRC Programs</h2>
        </div>
        
        <?php if (count($vrc_programs) > 0): ?>
          <div class="divide-y divide-gray-200">
            <?php foreach ($vrc_programs as $prog): ?>
              <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex-1">
                  <div class="flex items-center gap-3">
                    <h3 class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($prog['name']); ?></h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                      <?php echo htmlspecialchars($prog['year_batch']); ?>
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $prog['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                      <?php echo $prog['is_active'] ? 'Active' : 'Inactive'; ?>
                    </span>
                  </div>
                  
                  <p class="text-gray-600 mt-2"><?php echo htmlspecialchars($prog['description']); ?></p>
                  
                  <div class="flex items-center gap-4 mt-3 text-sm text-gray-500">
                    <span><i class="fas fa-calendar mr-1"></i> <?php echo date('M d, Y', strtotime($prog['start_date'])); ?> - <?php echo date('M d, Y', strtotime($prog['end_date'])); ?></span>
                    <span><i class="fas fa-map-marker-alt mr-1"></i> <?php echo htmlspecialchars($prog['location']); ?></span>
                    <span><i class="fas fa-users mr-1"></i> <?php echo $prog['enrolled_count']; ?>/<?php echo $prog['capacity']; ?> enrolled</span>
                  </div>
                  
                  <!-- Progress Bar -->
                  <div class="mt-3">
                    <div class="flex justify-between text-xs text-gray-600 mb-1">
                      <span>Enrollment Progress</span>
                      <span><?php echo round(($prog['enrolled_count'] / $prog['capacity']) * 100); ?>%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                      <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo ($prog['enrolled_count'] / $prog['capacity']) * 100; ?>%"></div>
                    </div>
                  </div>
                </div>
                
                <div class="flex items-center space-x-3">
                  <button onclick="editProgram(<?php echo htmlspecialchars(json_encode($prog)); ?>)" class="text-indigo-600 hover:text-indigo-900">
                    <i class="fas fa-edit"></i>
                  </button>
                  <button onclick="showDeleteConfirmation(<?php echo $prog['id']; ?>, '<?php echo htmlspecialchars($prog['name']); ?>')" class="text-red-600 hover:text-red-900">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="p-6 text-center text-gray-500">
            <p>No VRC programs found. Create your first VRC program using the "New VRC Program" button.</p>
          </div>
        <?php endif; ?>
      </div>
    </main>
  </div>

  <!-- Program Modal -->
  <div id="programModal" class="fixed inset-0 z-50 bg-black bg-opacity-40 flex justify-center items-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative mx-4 max-h-screen overflow-y-auto">
      <button onclick="closeModal('programModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
        <i class="fas fa-times"></i>
      </button>
      
      <h2 id="modalTitle" class="text-xl font-bold text-green-800 mb-4">Create VRC Program</h2>
      
      <form id="programForm" action="manage_vrc.php" method="POST">
        <input type="hidden" id="program_id" name="program_id" value="">
        
        <div class="mb-4">
          <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Program Name *</label>
          <input type="text" id="name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        
        <div class="mb-4">
          <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
          <textarea id="description" name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
        </div>
        
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div>
            <label for="capacity" class="block text-sm font-medium text-gray-700 mb-1">Capacity *</label>
            <input type="number" id="capacity" name="capacity" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
          </div>
          <div>
            <label for="year_batch" class="block text-sm font-medium text-gray-700 mb-1">Year Batch *</label>
            <input type="text" id="year_batch" name="year_batch" placeholder="e.g. 2025-A" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
          </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
            <input type="date" id="start_date" name="start_date" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
          </div>
          <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date *</label>
            <input type="date" id="end_date" name="end_date" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
          </div>
        </div>
        
        <div class="mb-4">
          <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
          <input type="text" id="location" name="location" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        
        <div class="mb-4">
          <div class="flex items-center">
            <input type="checkbox" id="is_active" name="is_active" class="h-4 w-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
            <label for="is_active" class="ml-2 text-sm text-gray-700">Active Program</label>
          </div>
        </div>
        
        <div class="flex justify-end space-x-3">
          <button type="button" onclick="closeModal('programModal')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
            Cancel
          </button>
          <button type="submit" name="save_program" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Save Program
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
      
      <h2 class="text-xl font-bold text-red-600 mb-4">Delete Program</h2>
      
      <p class="text-gray-700 mb-6">Are you sure you want to delete the program <span id="deleteTitle" class="font-semibold"></span>? This action cannot be undone and will also delete all related enrollments.</p>
      
      <form action="manage_vrc.php" method="POST">
        <input type="hidden" id="delete_id" name="program_id" value="">
        
        <div class="flex justify-end space-x-3">
          <button type="button" onclick="closeModal('deleteModal')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
            Cancel
          </button>
          <button type="submit" name="delete_program" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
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
    
    function showProgramModal() {
      // Reset form
      document.getElementById('programForm').reset();
      document.getElementById('program_id').value = '';
      document.getElementById('modalTitle').textContent = 'Create VRC Program';
      document.getElementById('is_active').checked = true;
      
      // Show modal
      document.getElementById('programModal').classList.remove('hidden');
    }
    
    function editProgram(program) {
      // Populate form
      document.getElementById('program_id').value = program.id;
      document.getElementById('name').value = program.name;
      document.getElementById('description').value = program.description || '';
      document.getElementById('capacity').value = program.capacity;
      document.getElementById('year_batch').value = program.year_batch;
      document.getElementById('start_date').value = program.start_date;
      document.getElementById('end_date').value = program.end_date;
      document.getElementById('location').value = program.location || '';
      document.getElementById('is_active').checked = program.is_active;
      
   
      document.getElementById('modalTitle').textContent = 'Edit VRC Program';

      document.getElementById('programModal').classList.remove('hidden');
    }
    
    function showDeleteConfirmation(id, title) {
      document.getElementById('delete_id').value = id;
      document.getElementById('deleteTitle').textContent = title;
      document.getElementById('deleteModal').classList.remove('hidden');
    }
  </script>
</body>
</html>