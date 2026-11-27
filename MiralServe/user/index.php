<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../index.php');
    exit;
}

// Include classes
require_once '../classes/Program.php';
require_once '../classes/Enrollment.php';
require_once '../classes/Appointment.php';
require_once '../classes/Announcement.php';
require_once '../classes/User.php';

// Initialize classes
$program = new Program();
$enrollment = new Enrollment();
$appointment = new Appointment();
$announcement = new Announcement();
$user = new User();

// Get current year for VRC enrollment check
$current_year = date('Y');

// Check if user can enroll in VRC this year
$can_enroll_vrc = $user->canEnrollInVRC($_SESSION['user_id'], $current_year);

// Get available VRC programs for current year
$available_vrc_programs = $program->getAvailableVRCPrograms($current_year);

// Get user's enrollments
$user_enrollments = $enrollment->getUserEnrollments($_SESSION['user_id']);

// Get user's appointments
$user_appointments = $appointment->getUserAppointments($_SESSION['user_id']);

// Get recent announcements
$recent_announcements = $announcement->getPublished();
$recent_announcements = array_slice($recent_announcements, 0, 3); // Show only 3 most recent

// Get user's VRC history
$vrc_history = $user->getVRCHistory($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Dashboard - MiralServe</title>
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
  <div class="min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <a href="index.php" class="flex-shrink-0 flex items-center">
              <span class="text-green-600 font-bold text-xl">MiralServe</span>
            </a>
            <nav class="ml-10 flex items-center space-x-4">
              <a href="index.php" class="text-green-600 px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
              <a href="programs.php" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">Programs</a>
              <a href="appointments.php" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">Appointments</a>
              <a href="profile.php" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">Profile</a>
            </nav>
          </div>
          <div class="flex items-center">
            <span class="text-gray-700 mr-4">
              Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>
              <?php if ($_SESSION['is_pwd']): ?>
                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  PWD
                </span>
              <?php endif; ?>
            </span>
            <a href="logout.php" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 rounded-md text-sm font-medium">
              Logout
            </a>
          </div>
        </div>
      </div>
    </header>

    <!-- Main content -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <!-- Welcome Section -->
        <div class="bg-white overflow-hidden shadow rounded-lg mb-6">
          <div class="px-4 py-5 sm:p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">
              Welcome to MiralServe, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!
            </h1>
            <p class="text-gray-600">
              Access programs, manage appointments, and stay updated with announcements.
            </p>
          </div>
        </div>

        <!-- VRC Enrollment Status -->
        <div class="bg-white overflow-hidden shadow rounded-lg mb-6">
          <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
              <div>
                <h2 class="text-lg font-medium text-gray-900">VRC Program Enrollment - <?php echo $current_year; ?></h2>
                <?php if ($can_enroll_vrc): ?>
                  <p class="text-green-600 text-sm mt-1">
                    <i class="fas fa-check-circle mr-1"></i>
                    You can enroll in VRC programs for <?php echo $current_year; ?>
                  </p>
                <?php else: ?>
                  <p class="text-red-600 text-sm mt-1">
                    <i class="fas fa-times-circle mr-1"></i>
                    You have already enrolled in a VRC program for <?php echo $current_year; ?>
                  </p>
                <?php endif; ?>
              </div>
              <?php if ($can_enroll_vrc && count($available_vrc_programs) > 0): ?>
                <a href="programs.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                  View Available Programs
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- Main Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
          <!-- Available VRC Programs -->
          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div class="w-8 h-8 bg-green-100 rounded-md flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-green-600"></i>
                  </div>
                </div>
                <div class="ml-4">
                  <h3 class="text-lg font-medium text-gray-900">Available VRC Programs</h3>
                  <p class="text-2xl font-semibold text-green-600"><?php echo count($available_vrc_programs); ?></p>
                </div>
              </div>
            </div>
          </div>

          <!-- My Enrollments -->
          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div class="w-8 h-8 bg-blue-100 rounded-md flex items-center justify-center">
                    <i class="fas fa-file-alt text-blue-600"></i>
                  </div>
                </div>
                <div class="ml-4">
                  <h3 class="text-lg font-medium text-gray-900">My Enrollments</h3>
                  <p class="text-2xl font-semibold text-blue-600"><?php echo count($user_enrollments); ?></p>
                </div>
              </div>
            </div>
          </div>

          <!-- My Appointments -->
          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div class="w-8 h-8 bg-purple-100 rounded-md flex items-center justify-center">
                    <i class="fas fa-calendar text-purple-600"></i>
                  </div>
                </div>
                <div class="ml-4">
                  <h3 class="text-lg font-medium text-gray-900">My Appointments</h3>
                  <p class="text-2xl font-semibold text-purple-600"><?php echo count($user_appointments); ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Recent Enrollments -->
          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">My Recent Enrollments</h3>
              <?php if (count($user_enrollments) > 0): ?>
                <div class="space-y-3">
                  <?php foreach (array_slice($user_enrollments, 0, 3) as $enroll): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                      <div>
                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($enroll['program_name']); ?></p>
                        <p class="text-sm text-gray-500">
                          Applied: <?php echo date('M d, Y', strtotime($enroll['created_at'])); ?>
                        </p>
                      </div>
                      <div>
                        <?php 
                          $statusColor = 'bg-gray-200 text-gray-800';
                          if ($enroll['status'] === 'Approved') {
                              $statusColor = 'bg-green-500 text-white';
                          } else if ($enroll['status'] === 'Pending') {
                              $statusColor = 'bg-yellow-400 text-yellow-800';
                          } else if ($enroll['status'] === 'Rejected') {
                              $statusColor = 'bg-red-500 text-white';
                          }
                        ?>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $statusColor; ?>">
                          <?php echo htmlspecialchars($enroll['status']); ?>
                        </span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
                <?php if (count($user_enrollments) > 3): ?>
                  <div class="mt-4">
                    <a href="enrollments.php" class="text-green-600 hover:text-green-800 text-sm font-medium">
                      View all enrollments →
                    </a>
                  </div>
                <?php endif; ?>
              <?php else: ?>
                <p class="text-gray-500 text-center py-4">No enrollments yet.</p>
                <div class="text-center">
                  <a href="programs.php" class="text-green-600 hover:text-green-800 text-sm font-medium">
                    Browse available programs →
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Recent Announcements -->
          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Latest Announcements</h3>
              <?php if (count($recent_announcements) > 0): ?>
                <div class="space-y-4">
                  <?php foreach ($recent_announcements as $ann): ?>
                    <div class="border-l-4 border-green-400 pl-4">
                      <h4 class="font-medium text-gray-900"><?php echo htmlspecialchars($ann['title']); ?></h4>
                      <p class="text-sm text-gray-600 mt-1"><?php echo htmlspecialchars($ann['description']); ?></p>
                      <p class="text-xs text-gray-500 mt-2"><?php echo date('M d, Y', strtotime($ann['date'])); ?></p>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <p class="text-gray-500 text-center py-4">No announcements available.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- VRC History (if user has VRC enrollments) -->
        <?php if (count($vrc_history) > 0): ?>
          <div class="bg-white overflow-hidden shadow rounded-lg mt-6">
            <div class="px-4 py-5 sm:p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">My VRC Program History</h3>
              <div class="space-y-3">
                <?php foreach ($vrc_history as $vrc): ?>
                  <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                    <div>
                      <p class="font-medium text-gray-900"><?php echo htmlspecialchars($vrc['program_name']); ?></p>
                      <p class="text-sm text-gray-500">
                        Batch: <?php echo htmlspecialchars($vrc['year_batch']); ?> | 
                        <?php echo date('M Y', strtotime($vrc['start_date'])); ?> - <?php echo date('M Y', strtotime($vrc['end_date'])); ?>
                      </p>
                    </div>
                    <div>
                      <?php 
                        $statusColor = 'bg-gray-200 text-gray-800';
                        if ($vrc['status'] === 'Approved') {
                            $statusColor = 'bg-green-500 text-white';
                        } else if ($vrc['status'] === 'Pending') {
                            $statusColor = 'bg-yellow-400 text-yellow-800';
                        } else if ($vrc['status'] === 'Rejected') {
                            $statusColor = 'bg-red-500 text-white';
                        }
                      ?>
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $statusColor; ?>">
                        <?php echo htmlspecialchars($vrc['status']); ?>
                      </span>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="bg-white overflow-hidden shadow rounded-lg mt-6">
          <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
              <a href="programs.php" class="flex items-center p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <i class="fas fa-graduation-cap text-green-600 mr-3"></i>
                <span class="text-sm font-medium text-gray-900">Browse Programs</span>
              </a>
              <a href="appointments.php" class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <i class="fas fa-calendar-plus text-blue-600 mr-3"></i>
                <span class="text-sm font-medium text-gray-900">Book Appointment</span>
              </a>
              <a href="profile.php" class="flex items-center p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <i class="fas fa-user-edit text-purple-600 mr-3"></i>
                <span class="text-sm font-medium text-gray-900">Update Profile</span>
              </a>
              <a href="help.php" class="flex items-center p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                <i class="fas fa-question-circle text-yellow-600 mr-3"></i>
                <span class="text-sm font-medium text-gray-900">Get Help</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    lucide.createIcons();
  </script>
</body>
</html>