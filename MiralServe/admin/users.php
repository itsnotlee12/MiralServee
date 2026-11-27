<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Include classes
require_once '../classes/User.php';

// Initialize class
$user = new User();

// Process user status update
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    try {
        $user_id = $_POST['user_id'];
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        if ($user->updateStatus($user_id, $is_active)) {
            $success_message = "User status updated successfully.";
        } else {
            $error_message = "Failed to update user status.";
        }
    } catch (Exception $e) {
        $error_message = "Error updating user status: " . $e->getMessage();
    }
}

// Get users
$users = [];
try {
    $users = $user->getByRole('user');
} catch (Exception $e) {
    $error_message = "Error retrieving users: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Management - Miral Welfare</title>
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
        <a href="users.php" class="flex items-center gap-3 px-4 py-2 rounded bg-green-600 text-white font-semibold">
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
            User Management
          </h1>
          <p class="text-gray-600 text-sm mt-1 select-none">
            Manage user accounts and permissions
          </p>
        </div>
      </header>

      <?php if ($success_message): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
          <p><?php echo $success_message; ?></p>
        </div>
      <?php endif; ?>
      
      <?php if ($error_message): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
          <p><?php echo $error_message; ?></p>
        </div>
      <?php endif; ?>

      <!-- Users Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full whitespace-nowrap">
            <thead>
              <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Name
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Email
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Join Date
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  PWD Status
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Status
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <?php if (count($users) > 0): ?>
                <?php foreach ($users as $usr): ?>
                  <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                      <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                          <?php if (!empty($usr['profile_photo'])): ?>
                            <img class="h-10 w-10 rounded-full" src="../assets/uploads/profiles/<?php echo htmlspecialchars($usr['profile_photo']); ?>" alt="">
                          <?php else: ?>
                            <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center text-green-500">
                              <i class="fas fa-user"></i>
                            </div>
                          <?php endif; ?>
                        </div>
                        <div class="ml-4">
                          <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($usr['first_name'] . ' ' . $usr['last_name']); ?></div>
                          <div class="text-sm text-gray-500"><?php echo !empty($usr['phone']) ? htmlspecialchars($usr['phone']) : 'No phone'; ?></div>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                      <?php echo htmlspecialchars($usr['email']); ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                      <?php echo date('M d, Y', strtotime($usr['created_at'])); ?>
                    </td>
                    <td class="px-6 py-4">
                      <?php if ($usr['is_pwd']): ?>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                          PWD
                        </span>
                      <?php else: ?>
                        <span class="text-gray-500">Standard</span>
                      <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $usr['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                        <?php echo $usr['is_active'] ? 'Active' : 'Inactive'; ?>
                      </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium">
                      <div class="flex space-x-2">
                        <button onclick="viewDetails(<?php echo htmlspecialchars(json_encode($usr)); ?>)" 
                                class="text-indigo-600 hover:text-indigo-900">
                          View
                        </button>
                        <button onclick="showUpdateStatus(<?php echo $usr['id']; ?>, <?php echo $usr['is_active'] ? 'true' : 'false'; ?>)" 
                                class="text-green-600 hover:text-green-900">
                          <?php echo $usr['is_active'] ? 'Deactivate' : 'Activate'; ?>
                        </button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                    No users found.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <!-- User Details Modal -->
  <div id="detailsModal" class="fixed inset-0 z-50 bg-black bg-opacity-40 flex justify-center items-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative mx-4">
      <button onclick="closeModal('detailsModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
        <i class="fas fa-times"></i>
      </button>
      
      <h2 class="text-xl font-bold text-green-800 mb-4">User Details</h2>
      
      <div id="detailsContent" class="space-y-4">
        <!-- Content will be populated by JavaScript -->
      </div>
      
      <div class="flex justify-end mt-6">
        <button onclick="closeModal('detailsModal')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
          Close
        </button>
      </div>
    </div>
  </div>

  <!-- Update Status Modal -->
  <div id="statusModal" class="fixed inset-0 z-50 bg-black bg-opacity-40 flex justify-center items-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative mx-4">
      <button onclick="closeModal('statusModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
        <i class="fas fa-times"></i>
      </button>
      
      <h2 class="text-xl font-bold text-green-800 mb-4">Update User Status</h2>
      
      <form action="users.php" method="POST">
        <input type="hidden" id="user_id" name="user_id" value="">
        
        <div class="mb-4">
          <div class="flex items-start">
            <div class="flex items-center h-5">
              <input id="is_active" name="is_active" type="checkbox" class="h-4 w-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
            </div>
            <div class="ml-3 text-sm">
              <label for="is_active" class="font-medium text-gray-700">User Active</label>
              <p class="text-gray-500">Active users can login and access the system.</p>
            </div>
          </div>
        </div>
        
        <div class="flex justify-end mt-6 space-x-3">
          <button type="button" onclick="closeModal('statusModal')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
            Cancel
          </button>
          <button type="submit" name="update_status" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Update Status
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
    
    function viewDetails(user) {
      const modal = document.getElementById('detailsModal');
      const content = document.getElementById('detailsContent');
      
      // Format dates
      const joinDate = new Date(user.created_at).toLocaleDateString('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric'
      });
      
      const dobDate = user.dob ? new Date(user.dob).toLocaleDateString('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric'
      }) : 'Not provided';
      
      content.innerHTML = `
        <div class="flex items-center mb-4">
          <div class="flex-shrink-0 h-16 w-16">
            ${user.profile_photo ? 
              `<img class="h-16 w-16 rounded-full" src="../assets/uploads/profiles/${user.profile_photo}" alt="">` : 
              `<div class="h-16 w-16 rounded-full bg-green-100 flex items-center justify-center text-green-500 text-xl">
                <i class="fas fa-user"></i>
              </div>`
            }
          </div>
          <div class="ml-4">
            <h3 class="text-lg font-medium text-gray-900">${user.first_name} ${user.last_name}</h3>
            <p class="text-sm text-gray-500">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                ${user.is_active ? 'Active' : 'Inactive'}
              </span>
              ${user.is_pwd ? 
                `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 ml-2">
                  PWD
                </span>` : 
                ''}
            </p>
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <p class="text-sm text-gray-500 mb-1">Email</p>
            <p class="font-medium">${user.email}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500 mb-1">Phone</p>
            <p class="font-medium">${user.phone || 'Not provided'}</p>
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <p class="text-sm text-gray-500 mb-1">Date of Birth</p>
            <p class="font-medium">${dobDate}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500 mb-1">Join Date</p>
            <p class="font-medium">${joinDate}</p>
          </div>
        </div>
        
        ${user.address ? `
        <div>
          <p class="text-sm text-gray-500 mb-1">Address</p>
          <p class="font-medium">${user.address}</p>
        </div>
        ` : ''}
      `;
      
      modal.classList.remove('hidden');
    }
    
    function showUpdateStatus(userId, isActive) {
      document.getElementById('user_id').value = userId;
      document.getElementById('is_active').checked = isActive === 'true';
      document.getElementById('statusModal').classList.remove('hidden');
    }
  </script>
</body>
</html>