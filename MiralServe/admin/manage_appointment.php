<?php
session_start();


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit; 
}


require_once '../classes/Appointment.php';


$appointment = new Appointment();

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';


$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    try {
        $appointment_id = $_POST['appointment_id'];
        $new_status = $_POST['new_status'];
        
        if ($appointment->updateStatus($appointment_id, $new_status)) {
            $success_message = "Appointment status updated successfully.";
        } else {
            $error_message = "Failed to update appointment status.";
        }
    } catch (Exception $e) {
        $error_message = "Error updating appointment status: " . $e->getMessage();
    }
}

$appointments = [];
try {
    if ($status_filter !== 'all') {
        $appointments = $appointment->getByStatus($status_filter);
    } else {
        $appointments = $appointment->getAll();
    }
} catch (Exception $e) {
    $error_message = "Error retrieving appointments: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Appointments - Miral Welfare</title>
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
        <a href="manage_appointment.php" class="flex items-center gap-3 px-4 py-2 rounded bg-green-600 text-white font-semibold">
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
            Manage Appointments
          </h1>
          <p class="text-gray-600 text-sm mt-1 select-none">
            Review and process appointment requests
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

      <!-- Filter Section -->
      <div class="bg-white rounded-lg shadow p-4 mb-6 flex items-center space-x-4">
        <span class="text-gray-700 font-medium">Filter by Status:</span>
        <a href="manage_appointment.php" class="px-3 py-1 rounded-full text-sm <?php echo $status_filter === 'all' ? 'bg-gray-200 font-semibold' : 'hover:bg-gray-100'; ?>">
          All
        </a>
        <a href="manage_appointment.php?status=Pending" class="px-3 py-1 rounded-full text-sm <?php echo $status_filter === 'Pending' ? 'bg-yellow-200 text-yellow-800 font-semibold' : 'hover:bg-gray-100'; ?>">
          Pending
        </a>
        <a href="manage_appointment.php?status=Approved" class="px-3 py-1 rounded-full text-sm <?php echo $status_filter === 'Approved' ? 'bg-green-200 text-green-800 font-semibold' : 'hover:bg-gray-100'; ?>">
          Approved
        </a>
        <a href="manage_appointment.php?status=Rejected" class="px-3 py-1 rounded-full text-sm <?php echo $status_filter === 'Rejected' ? 'bg-red-200 text-red-800 font-semibold' : 'hover:bg-gray-100'; ?>">
          Rejected
        </a>
        <a href="manage_appointment.php?status=Rescheduled" class="px-3 py-1 rounded-full text-sm <?php echo $status_filter === 'Rescheduled' ? 'bg-blue-200 text-blue-800 font-semibold' : 'hover:bg-gray-100'; ?>">
          Rescheduled
        </a>
      </div>

      <!-- Appointments Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full whitespace-nowrap">
            <thead>
              <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Name
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Purpose
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Date & Time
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
              <?php if (count($appointments) > 0): ?>
                <?php foreach ($appointments as $appt): ?>
                  <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                      <div class="flex items-center">
                        <div class="ml-4">
                          <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']); ?></div>
                          <div class="text-sm text-gray-500"><?php echo htmlspecialchars($appt['email']); ?></div>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                      <?php echo htmlspecialchars($appt['title']); ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                      <?php echo date('M d, Y, g:i A', strtotime($appt['appointment_date'])); ?>
                    </td>
                    <td class="px-6 py-4">
                      <?php 
                        $statusColor = 'bg-gray-200 text-gray-800';
                        
                        if ($appt['status'] === 'Approved') {
                            $statusColor = 'bg-green-500 text-white';
                        } else if ($appt['status'] === 'Pending') {
                            $statusColor = 'bg-yellow-400 text-yellow-800';
                        } else if ($appt['status'] === 'Rejected') {
                            $statusColor = 'bg-red-500 text-white';
                        } else if ($appt['status'] === 'Rescheduled') {
                            $statusColor = 'bg-blue-500 text-white';
                        }
                      ?>
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $statusColor; ?>">
                        <?php echo htmlspecialchars($appt['status']); ?>
                      </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium">
                      <div class="flex space-x-2">
                        <button onclick="viewDetails(<?php echo htmlspecialchars(json_encode($appt)); ?>)" 
                                class="text-indigo-600 hover:text-indigo-900">
                          View
                        </button>
                        <button onclick="showUpdateStatus(<?php echo $appt['id']; ?>, '<?php echo $appt['status']; ?>')" 
                                class="text-green-600 hover:text-green-900">
                          Update
                        </button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                    No appointments found.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <!-- Appointment Details Modal -->
  <div id="detailsModal" class="fixed inset-0 z-50 bg-black bg-opacity-40 flex justify-center items-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative mx-4">
      <button onclick="closeModal('detailsModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
        <i class="fas fa-times"></i>
      </button>
      
      <h2 class="text-xl font-bold text-green-800 mb-4">Appointment Details</h2>
      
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

  
  <div id="statusModal" class="fixed inset-0 z-50 bg-black bg-opacity-40 flex justify-center items-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative mx-4">
      <button onclick="closeModal('statusModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
        <i class="fas fa-times"></i>
      </button>
      
      <h2 class="text-xl font-bold text-green-800 mb-4">Update Appointment Status</h2>
      
      <form action="manage_appointment.php<?php echo $status_filter !== 'all' ? '?status=' . urlencode($status_filter) : ''; ?>" method="POST">
        <input type="hidden" id="appointment_id" name="appointment_id" value="">
        
        <div class="mb-4">
          <label for="new_status" class="block text-sm font-medium text-gray-700 mb-2">New Status</label>
          <select id="new_status" name="new_status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
            <option value="Rescheduled">Rescheduled</option>
          </select>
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
    
    function viewDetails(appointment) {
      const modal = document.getElementById('detailsModal');
      const content = document.getElementById('detailsContent');
      
      
      let statusColor = 'bg-gray-200 text-gray-800';
      if (appointment.status === 'Approved') {
        statusColor = 'bg-green-500 text-white';
      } else if (appointment.status === 'Pending') {
        statusColor = 'bg-yellow-400 text-yellow-800';
      } else if (appointment.status === 'Rejected') {
        statusColor = 'bg-red-500 text-white';
      } else if (appointment.status === 'Rescheduled') {
        statusColor = 'bg-blue-500 text-white';
      }
      
  
      const appointmentDate = new Date(appointment.appointment_date).toLocaleString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: 'numeric',
        hour12: true
      });
      
      const createdDate = new Date(appointment.created_at).toLocaleDateString('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric'
      });
      

      content.innerHTML = `
        <div class="bg-gray-50 p-4 rounded">
          <div class="flex justify-between items-center">
            <p class="font-semibold text-lg text-gray-900">${appointment.title}</p>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusColor}">
              ${appointment.status}
            </span>
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <p class="text-sm text-gray-500 mb-1">Client</p>
            <p class="font-medium">${appointment.first_name} ${appointment.last_name}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500 mb-1">Contact</p>
            <p class="font-medium">${appointment.email}</p>
            <p class="text-sm">${appointment.phone || 'No phone provided'}</p>
          </div>
        </div>
        
        <div>
          <p class="text-sm text-gray-500 mb-1">Date & Time</p>
          <p class="font-medium">${appointmentDate}</p>
        </div>
        
        <div>
          <p class="text-sm text-gray-500 mb-1">Requested On</p>
          <p class="font-medium">${createdDate}</p>
        </div>
        
        ${appointment.description ? `
        <div>
          <p class="text-sm text-gray-500 mb-1">Notes</p>
          <p class="text-gray-700">${appointment.description}</p>
        </div>
        ` : ''}
      `;
      
      modal.classList.remove('hidden');
    }
    
    function showUpdateStatus(appointmentId, currentStatus) {
      document.getElementById('appointment_id').value = appointmentId;
      document.getElementById('new_status').value = currentStatus;
      document.getElementById('statusModal').classList.remove('hidden');
    }
  </script>
</body>
</html>