<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}


require_once '../classes/User.php';
require_once '../classes/Program.php';
require_once '../classes/Enrollment.php';
require_once '../classes/Appointment.php';


$user = new User();
$program = new Program();
$enrollment = new Enrollment();
$appointment = new Appointment();


$user_stats = $user->getStats();
$program_stats = $program->getStats();
$enrollment_stats = $enrollment->getStats();
$appointment_stats = $appointment->getStats();

// Get recent activities
$recent_enrollments = $enrollment->getAll();
$recent_enrollments = array_slice($recent_enrollments, 0, 5); // Get first 5

$recent_appointments = $appointment->getRecent(5);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard - Miral Welfare</title>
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
        <a href="index.php" class="flex items-center gap-3 px-4 py-2 rounded bg-green-600 text-white font-semibold" aria-current="page">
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
            Dashboard Overview
          </h1>
          <p class="text-gray-600 text-sm mt-1 select-none">
            Welcome back, <?php echo htmlspecialchars($_SESSION['first_name']); ?>
          </p>
        </div>
        <div class="bg-white px-4 py-2 rounded-lg text-sm font-medium shadow-sm border border-gray-200">
          <time datetime="<?php echo date('Y-m-d'); ?>"><?php echo date('F d, Y'); ?></time>
        </div>
      </header>

      <!-- Stats Section -->
      <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl p-6 shadow-md">
          <p class="text-gray-500 text-sm mb-2 font-medium">Total Users</p>
          <div class="flex items-center gap-4">
            <div class="p-2 bg-blue-100 rounded">
              <i class="fas fa-users text-blue-500 text-xl"></i>
            </div>
            <span class="font-bold text-2xl"><?php echo $user_stats['regular_users']; ?></span>
          </div>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-md">
          <p class="text-gray-500 text-sm mb-2 font-medium">VRC Programs</p>
          <div class="flex items-center gap-4">
            <div class="p-2 bg-green-100 rounded">
              <i class="fas fa-graduation-cap text-green-500 text-xl"></i>
            </div>
            <span class="font-bold text-2xl"><?php echo $program_stats['vrc_programs']; ?></span>
          </div>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-md">
          <p class="text-gray-500 text-sm mb-2 font-medium">Enrollments</p>
          <div class="flex items-center gap-4">
            <div class="p-2 bg-purple-100 rounded">
              <i class="fas fa-file-alt text-purple-500 text-xl"></i>
            </div>
            <span class="font-bold text-2xl"><?php echo $enrollment_stats['total_enrollments']; ?></span>
          </div>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-md">
          <p class="text-gray-500 text-sm mb-2 font-medium">Pending Items</p>
          <div class="flex items-center gap-4">
            <div class="p-2 bg-yellow-100 rounded">
              <i class="fas fa-clock text-yellow-500 text-xl"></i>
            </div>
            <span class="font-bold text-2xl"><?php echo ($enrollment_stats['pending'] + $appointment_stats['pending']); ?></span>
          </div>
        </div>
      </section>

      <!-- Recent Activity -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Recent Enrollments -->
        <section class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Recent Enrollments</h2>
            <a href="manage_enrollment.php" class="text-green-600 hover:text-green-800 text-sm font-medium">View All</a>
          </div>
          
          <?php if (count($recent_enrollments) > 0): ?>
            <div class="overflow-x-auto">
              <table class="w-full text-left text-sm">
                <thead>
                  <tr class="border-b border-gray-200">
                    <th class="pb-3 font-semibold">Name</th>
                    <th class="pb-3 font-semibold">Program</th>
                    <th class="pb-3 font-semibold">Status</th>
                    <th class="pb-3 font-semibold">Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recent_enrollments as $enroll): ?>
                    <tr class="border-b border-gray-50">
                      <td class="py-3"><?php echo htmlspecialchars($enroll['first_name'] . ' ' . $enroll['last_name']); ?></td>
                      <td class="py-3"><?php echo htmlspecialchars($enroll['program_name']); ?></td>
                      <td class="py-3">
                        <?php 
                          $statusColor = 'bg-gray-200 text-gray-800';
                          if ($enroll['status'] === 'Approved') {
                              $statusColor = 'bg-green-500 text-white';
                          } else if ($enroll['status'] === 'Pending') {
                              $statusColor = 'bg-yellow-400 text-yellow-800';
                          } else if ($enroll['status'] === 'Rejected') {
                              $statusColor = 'bg-red-500 text-white';
                          } else if ($enroll['status'] === 'Priority') {
                              $statusColor = 'bg-blue-500 text-white';
                          }
                        ?>
                        <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded <?php echo $statusColor; ?>">
                          <?php echo htmlspecialchars($enroll['status']); ?>
                        </span>
                      </td>
                      <td class="py-3 text-gray-500 text-xs"><?php echo date('M d, Y', strtotime($enroll['created_at'])); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-gray-500 text-center py-4">No enrollments found.</p>
          <?php endif; ?>
        </section>

        <!-- Recent Appointments -->
        <section class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Recent Appointments</h2>
            <a href="manage_appointment.php" class="text-green-600 hover:text-green-800 text-sm font-medium">View All</a>
          </div>
          
          <?php if (count($recent_appointments) > 0): ?>
            <div class="overflow-x-auto">
              <table class="w-full text-left text-sm">
                <thead>
                  <tr class="border-b border-gray-200">
                    <th class="pb-3 font-semibold">Name</th>
                    <th class="pb-3 font-semibold">Purpose</th>
                    <th class="pb-3 font-semibold">Status</th>
                    <th class="pb-3 font-semibold">Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recent_appointments as $appt): ?>
                    <tr class="border-b border-gray-50">
                      <td class="py-3"><?php echo htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']); ?></td>
                      <td class="py-3"><?php echo htmlspecialchars($appt['title']); ?></td>
                      <td class="py-3">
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
                        <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded <?php echo $statusColor; ?>">
                          <?php echo htmlspecialchars($appt['status']); ?>
                        </span>
                      </td>
                      <td class="py-3 text-gray-500 text-xs"><?php echo date('M d, g:i A', strtotime($appt['appointment_date'])); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-gray-500 text-center py-4">No appointments found.</p>
          <?php endif; ?>
        </section>
      </div>

      <!-- Quick Action Cards -->
      <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="manage_vrc.php" class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-green-800">VRC Programs</h3>
            <span class="p-2 bg-green-100 rounded-full">
              <i class="fas fa-graduation-cap text-green-600"></i>
            </span>
          </div>
          <p class="text-gray-600 mb-4">Manage VRC programs, set capacity limits, and track enrollment progress.</p>
          <div class="flex items-center text-green-600 font-medium text-sm">
            <span>Manage Programs</span>
            <i class="fas fa-arrow-right ml-2"></i>
          </div>
        </a>
        
        <a href="announcements.php" class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-purple-800">Announcements</h3>
            <span class="p-2 bg-purple-100 rounded-full">
              <i class="fas fa-bullhorn text-purple-600"></i>
            </span>
          </div>
          <p class="text-gray-600 mb-4">Create and manage announcements for users and program participants.</p>
          <div class="flex items-center text-purple-600 font-medium text-sm">
            <span>Create Announcement</span>
            <i class="fas fa-arrow-right ml-2"></i>
          </div>
        </a>
        
        <a href="print_enrollment.php" class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-blue-800">Print Reports</h3>
            <span class="p-2 bg-blue-100 rounded-full">
              <i class="fas fa-print text-blue-600"></i>
            </span>
          </div>
          <p class="text-gray-600 mb-4">Generate printable enrollment reports with participant details.</p>
          <div class="flex items-center text-blue-600 font-medium text-sm">
            <span>Print Enrollments</span>
            <i class="fas fa-arrow-right ml-2"></i>
          </div>
        </a>
      </section>
    </main>
  </div>

  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    lucide.createIcons();
  </script>
</body>
</html>