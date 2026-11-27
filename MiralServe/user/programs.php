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
require_once '../classes/User.php';

// Initialize classes
$program = new Program();
$enrollment = new Enrollment();
$user = new User();

// Process enrollment
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    try {
        $program_id = $_POST['program_id'];
        $current_year = date('Y');
        
        // Check if user can enroll in VRC for this year
        if (!$user->canEnrollInVRC($_SESSION['user_id'], $current_year)) {
            $error = "You have already enrolled in a VRC program for " . $current_year . ". You can enroll in VRC programs for the next year when they become available.";
        } else {
            // Create enrollment
            $enrollment->user_id = $_SESSION['user_id'];
            $enrollment->program_id = $program_id;
            $enrollment->status = $_SESSION['is_pwd'] ? 'Priority' : 'Pending';
            $enrollment->is_pwd = $_SESSION['is_pwd'];
            $enrollment->enrollment_year = $current_year;
            $enrollment->notes = $_POST['notes'] ?? '';
            
            if ($enrollment->create()) {
                $message = "Enrollment submitted successfully! " . 
                          ($_SESSION['is_pwd'] ? "Your application has been marked as priority due to your PWD status." : "Your application is pending review.");
            } else {
                $error = "Failed to submit enrollment. Please try again.";
            }
        }
    } catch (Exception $e) {
        $error = "Enrollment failed: " . $e->getMessage();
    }
}

// Get current year
$current_year = date('Y');

// Check if user can enroll in VRC this year
$can_enroll_vrc = $user->canEnrollInVRC($_SESSION['user_id'], $current_year);

// Get available programs
$vrc_programs = $program->getVRCPrograms();
$general_programs = [];

// Separate VRC and general programs
$all_programs = $program->getAll();
foreach ($all_programs as $prog) {
    if ($prog['program_type'] !== 'VRC' && $prog['is_active']) {
        $general_programs[] = $prog;
    }
}

// Filter VRC programs - only show available ones if user can enroll
if ($can_enroll_vrc) {
    $vrc_programs = array_filter($vrc_programs, function($prog) use ($current_year) {
        return $prog['is_active'] && 
               strpos($prog['year_batch'], $current_year) !== false && 
               $prog['enrolled_count'] < $prog['capacity'];
    });
} else {
    // Show future year programs
    $next_year = $current_year + 1;
    $future_vrc_programs = array_filter($vrc_programs, function($prog) use ($next_year) {
        return strpos($prog['year_batch'], $next_year) !== false;
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Programs - MiralServe</title>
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
              <a href="index.php" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
              <a href="programs.php" class="text-green-600 px-3 py-2 rounded-md text-sm font-medium">Programs</a>
              <a href="appointments.php" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">Appointments</a>
              <a href="profile.php" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">Profile</a>
            </nav>
          </div>
          <div class="flex items-center">
            <span class="text-gray-700 mr-4">
              Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>
              <?php if ($_SESSION['is_pwd']): ?>
                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  PWD Priority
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
        <!-- Page Header -->
        <div class="mb-6">
          <h1 class="text-2xl font-bold text-gray-900">Available Programs</h1>
          <p class="text-gray-600">Explore and enroll in our vocational and community programs</p>
        </div>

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

        <!-- VRC Enrollment Status -->
        <div class="bg-white overflow-hidden shadow rounded-lg mb-6">
          <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
              <div>
                <h2 class="text-lg font-medium text-gray-900">VRC Program Enrollment Status - <?php echo $current_year; ?></h2>
                <?php if ($can_enroll_vrc): ?>
                  <p class="text-green-600 text-sm mt-1">
                    <i class="fas fa-check-circle mr-1"></i>
                    You are eligible to enroll in VRC programs for <?php echo $current_year; ?>
                  </p>
                <?php else: ?>
                  <p class="text-red-600 text-sm mt-1">
                    <i class="fas fa-times-circle mr-1"></i>
                    You have already enrolled in a VRC program for <?php echo $current_year; ?>
                  </p>
                  <p class="text-gray-600 text-sm mt-1">
                    You can enroll in VRC programs for <?php echo ($current_year + 1); ?> when they become available.
                  </p>
                <?php endif; ?>
              </div>
              <?php if ($_SESSION['is_pwd']): ?>
                <div class="text-right">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    <i class="fas fa-star mr-1"></i>
                    PWD Priority Status
                  </span>
                  <p class="text-xs text-gray-500 mt-1">Your applications receive priority processing</p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- VRC Programs Section -->
        <div class="mb-8">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-900">VRC Programs (Vocational Rehabilitation Center)</h2>
            <span class="text-sm text-gray-600">Specialized training for PWDs and vulnerable women</span>
          </div>
          
          <?php if ($can_enroll_vrc && count($vrc_programs) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <?php foreach ($vrc_programs as $prog): ?>
                <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                  <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-start justify-between">
                      <div class="flex-1">
                        <h3 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($prog['name']); ?></h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                          <?php echo htmlspecialchars($prog['year_batch']); ?>
                        </span>
                      </div>
                    </div>
                    
                    <p class="text-gray-600 mt-3 text-sm"><?php echo htmlspecialchars($prog['description']); ?></p>
                    
                    <div class="mt-4 space-y-2 text-sm text-gray-500">
                      <div class="flex items-center">
                        <i class="fas fa-calendar mr-2"></i>
                        <?php echo date('M d, Y', strtotime($prog['start_date'])); ?> - <?php echo date('M d, Y', strtotime($prog['end_date'])); ?>
                      </div>
                      <div class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        <?php echo htmlspecialchars($prog['location']); ?>
                      </div>
                      <div class="flex items-center">
                        <i class="fas fa-users mr-2"></i>
                        <?php echo $prog['enrolled_count']; ?>/<?php echo $prog['capacity']; ?> enrolled
                      </div>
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
                    
                    <div class="mt-4">
                      <?php if ($prog['enrolled_count'] >= $prog['capacity']): ?>
                        <button disabled class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-md text-sm font-medium cursor-not-allowed">
                          Program Full
                        </button>
                      <?php else: ?>
                        <button onclick="showEnrollModal(<?php echo htmlspecialchars(json_encode($prog)); ?>)" 
                                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-md text-sm font-medium">
                          Enroll Now
                        </button>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php elseif (!$can_enroll_vrc): ?>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
              <div class="flex">
                <div class="flex-shrink-0">
                  <i class="fas fa-info-circle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                  <h3 class="text-sm font-medium text-yellow-800">VRC Enrollment Limit Reached</h3>
                  <div class="mt-2 text-sm text-yellow-700">
                    <p>You have already enrolled in a VRC program for <?php echo $current_year; ?>. Each participant can only enroll in one VRC program per year.</p>
                    <?php if (isset($future_vrc_programs) && count($future_vrc_programs) > 0): ?>
                      <p class="mt-2">VRC programs for <?php echo ($current_year + 1); ?> will be available soon!</p>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          <?php else: ?>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
              <div class="text-center">
                <i class="fas fa-graduation-cap text-gray-400 text-3xl mb-2"></i>
                <h3 class="text-sm font-medium text-gray-900">No VRC Programs Available</h3>
                <p class="text-sm text-gray-500 mt-1">VRC programs for <?php echo $current_year; ?> are currently full or not available.</p>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <!-- General Programs Section -->
        <div class="mb-8">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-900">General Programs</h2>
            <span class="text-sm text-gray-600">Community workshops and training</span>
          </div>
          
          <?php if (count($general_programs) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <?php foreach ($general_programs as $prog): ?>
                <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                  <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-start justify-between">
                      <div class="flex-1">
                        <h3 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($prog['name']); ?></h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                          General Program
                        </span>
                      </div>
                    </div>
                    
                    <p class="text-gray-600 mt-3 text-sm"><?php echo htmlspecialchars($prog['description']); ?></p>
                    
                    <div class="mt-4 space-y-2 text-sm text-gray-500">
                      <div class="flex items-center">
                        <i class="fas fa-calendar mr-2"></i>
                        <?php echo date('M d, Y', strtotime($prog['start_date'])); ?> - <?php echo date('M d, Y', strtotime($prog['end_date'])); ?>
                      </div>
                      <div class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        <?php echo htmlspecialchars($prog['location']); ?>
                      </div>
                      <div class="flex items-center">
                        <i class="fas fa-users mr-2"></i>
                        <?php echo $prog['enrolled_count']; ?>/<?php echo $prog['capacity']; ?> enrolled
                      </div>
                    </div>
                    
                    <div class="mt-4">
                      <?php if ($prog['enrolled_count'] >= $prog['capacity']): ?>
                        <button disabled class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-md text-sm font-medium cursor-not-allowed">
                          Program Full
                        </button>
                      <?php else: ?>
                        <button onclick="showEnrollModal(<?php echo htmlspecialchars(json_encode($prog)); ?>)" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md text-sm font-medium">
                          Enroll Now
                        </button>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
              <div class="text-center">
                <i class="fas fa-tools text-gray-400 text-3xl mb-2"></i>
                <h3 class="text-sm font-medium text-gray-900">No General Programs Available</h3>
                <p class="text-sm text-gray-500 mt-1">General programs are currently not available. Check back later for updates.</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </main>
  </div>

  <!-- Enrollment Modal -->
  <div id="enrollModal" class="fixed inset-0 z-50 bg-black bg-opacity-40 flex justify-center items-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative mx-4 max-h-screen overflow-y-auto">
      <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
        <i class="fas fa-times"></i>
      </button>
      
      <h2 id="modalTitle" class="text-xl font-bold text-green-800 mb-4">Enroll in Program</h2>
      
      <form action="programs.php" method="POST">
        <input type="hidden" id="program_id" name="program_id" value="">
        
        <div id="programDetails" class="mb-4">
          <!-- Program details will be populated by JavaScript -->
        </div>
        
        <?php if ($_SESSION['is_pwd']): ?>
          <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="flex items-center">
              <i class="fas fa-star text-blue-600 mr-2"></i>
              <span class="text-sm font-medium text-blue-800">PWD Priority Status</span>
            </div>
            <p class="text-xs text-blue-700 mt-1">Your application will receive priority processing due to your PWD status.</p>
          </div>
        <?php endif; ?>
        
        <div class="mb-4">
          <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Additional Notes (Optional)</label>
          <textarea id="notes" name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Any additional information or special requests..."></textarea>
        </div>
        
        <div class="bg-gray-50 p-4 rounded-lg mb-4">
          <h4 class="font-medium text-gray-900 mb-2">Important Information:</h4>
          <ul class="text-sm text-gray-600 space-y-1">
            <li>• For VRC programs: You can only enroll in ONE VRC program per year</li>
            <li>• Your application will be reviewed by our team</li>
            <li>• You will receive email notifications about your application status</li>
            <li>• PWD applicants receive priority consideration</li>
          </ul>
        </div>
        
        <div class="flex justify-end space-x-3">
          <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
            Cancel
          </button>
          <button type="submit" name="enroll" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Submit Enrollment
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function closeModal() {
      document.getElementById('enrollModal').classList.add('hidden');
    }
    
    function showEnrollModal(program) {
      // Check if it's a VRC program and user cannot enroll
      <?php if (!$can_enroll_vrc): ?>
        if (program.program_type === 'VRC') {
          alert('You have already enrolled in a VRC program for <?php echo $current_year; ?>. You can only enroll in one VRC program per year.');
          return;
        }
      <?php endif; ?>
      
      document.getElementById('program_id').value = program.id;
      document.getElementById('modalTitle').textContent = 'Enroll in ' + program.name;
      
      // Format dates
      const startDate = new Date(program.start_date).toLocaleDateString('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric'
      });
      const endDate = new Date(program.end_date).toLocaleDateString('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric'
      });
      
      // Build program details HTML
      const detailsHtml = `
        <div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="font-medium text-gray-900">${program.name}</h3>
          <p class="text-sm text-gray-600 mt-1">${program.description}</p>
          <div class="mt-3 space-y-1 text-sm text-gray-500">
            <div><i class="fas fa-calendar mr-2"></i>${startDate} - ${endDate}</div>
            <div><i class="fas fa-map-marker-alt mr-2"></i>${program.location}</div>
            <div><i class="fas fa-users mr-2"></i>${program.enrolled_count}/${program.capacity} enrolled</div>
            ${program.program_type === 'VRC' ? '<div class="text-green-600 font-medium"><i class="fas fa-star mr-2"></i>VRC Program</div>' : ''}
          </div>
        </div>
      `;
      
      document.getElementById('programDetails').innerHTML = detailsHtml;
      document.getElementById('enrollModal').classList.remove('hidden');
    }
  </script>
</body>
</html>