<?php
session_start();

// Check if the user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}


require_once '../classes/Program.php';
require_once '../classes/Enrollment.php';


$program = new Program();
$enrollment = new Enrollment();


$selected_program = isset($_GET['program_id']) ? $_GET['program_id'] : '';
$print_mode = isset($_GET['print']) ? true : false;


$vrc_programs = $program->getVRCPrograms();


$enrollments = [];
if ($selected_program) {
    $enrollments = $enrollment->getApprovedEnrollments($selected_program);
} else {
    $enrollments = $enrollment->getApprovedEnrollments();
}


if (!$selected_program) {
    $enrollments = array_filter($enrollments, function($enroll) {
        return $enroll['program_type'] === 'VRC';
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Print Enrollments - Miral Welfare</title>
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
    
    @media print {
      .no-print {
        display: none !important;
      }
      .print-only {
        display: block !important;
      }
      body {
        background: white !important;
      }
      .print-table {
        width: 100% !important;
        border-collapse: collapse !important;
      }
      .print-table th,
      .print-table td {
        border: 1px solid #000 !important;
        padding: 8px !important;
        text-align: left !important;
      }
      .print-table th {
        background-color: #f3f4f6 !important;
        font-weight: bold !important;
      }
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-900">
  <div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 border-r border-gray-200 bg-white flex flex-col no-print">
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
        <a href="users.php" class="flex items-center gap-3 px-4 py-2 rounded text-gray-900 hover:bg-gray-100">
          <i data-lucide="users" class="icon icon-sm"></i>
          <span class="text-sm font-semibold select-none">User Management</span>
        </a>
        <a href="print_enrollment.php" class="flex items-center gap-3 px-4 py-2 rounded bg-green-600 text-white font-semibold">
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
      <!-- Header -->
      <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4 no-print">
        <div>
          <h1 class="text-2xl font-extrabold text-green-800 leading-tight">
            Print Enrollments
          </h1>
          <p class="text-gray-600 text-sm mt-1 select-none">
            Generate printable list of approved enrollments
          </p>
        </div>
        <?php if (count($enrollments) > 0): ?>
          <button onclick="window.print()" class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-md px-4 py-2 select-none">
            <i class="fas fa-print"></i> Print List
          </button>
        <?php endif; ?>
      </header>

      <!-- Filter Section -->
      <div class="bg-white rounded-lg shadow p-4 mb-6 no-print">
        <form method="GET" class="flex items-center gap-4">
          <div class="flex-1">
            <label for="program_id" class="block text-sm font-medium text-gray-700 mb-1">Select Program</label>
            <select id="program_id" name="program_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" onchange="this.form.submit()">
              <option value="">All VRC Programs</option>
              <?php foreach ($vrc_programs as $prog): ?>
                <option value="<?php echo $prog['id']; ?>" <?php echo $selected_program == $prog['id'] ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($prog['name']); ?> (<?php echo htmlspecialchars($prog['year_batch']); ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </form>
      </div>

      <!-- Print Header (visible only when printing) -->
      <div class="hidden print-only mb-8">
        <div class="text-center mb-6">
          <h1 class="text-3xl font-bold text-gray-900">MiralServe</h1>
          <h2 class="text-xl font-semibold text-gray-700 mt-2">Approved Enrollments Report</h2>
          <?php if ($selected_program): ?>
            <?php 
            $selected_prog = array_filter($vrc_programs, function($p) use ($selected_program) {
                return $p['id'] == $selected_program;
            });
            $selected_prog = reset($selected_prog);
            ?>
            <p class="text-gray-600 mt-1">Program: <?php echo htmlspecialchars($selected_prog['name']); ?> (<?php echo htmlspecialchars($selected_prog['year_batch']); ?>)</p>
          <?php else: ?>
            <p class="text-gray-600 mt-1">All VRC Programs</p>
          <?php endif; ?>
          <p class="text-gray-500 text-sm mt-2">Generated on: <?php echo date('F d, Y g:i A'); ?></p>
        </div>
      </div>

      <!-- Enrollments Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <?php if (count($enrollments) > 0): ?>
          <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap print-table">
              <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    #
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Full Name
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Phone Number
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Email
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Program
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    PWD
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Enrollment Date
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <?php $counter = 1; ?>
                <?php foreach ($enrollments as $enroll): ?>
                  <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">
                      <?php echo $counter++; ?>
                    </td>
                    <td class="px-6 py-4">
                      <div class="text-sm font-medium text-gray-900">
                        <?php echo htmlspecialchars($enroll['first_name'] . ' ' . $enroll['last_name']); ?>
                      </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                      <?php echo htmlspecialchars($enroll['phone'] ?: 'Not provided'); ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                      <?php echo htmlspecialchars($enroll['email']); ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                      <?php echo htmlspecialchars($enroll['program_name']); ?>
                      <?php if (!empty($enroll['year_batch'])): ?>
                        <br><span class="text-xs text-gray-500"><?php echo htmlspecialchars($enroll['year_batch']); ?></span>
                      <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                      <?php if ($enroll['is_pwd']): ?>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                          Yes
                        </span>
                      <?php else: ?>
                        <span class="text-gray-500 text-sm">No</span>
                      <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                      <?php echo date('M d, Y', strtotime($enroll['created_at'])); ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          
          <!-- Summary -->
          <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex justify-between items-center">
              <div class="text-sm text-gray-600">
                Total Approved Enrollments: <span class="font-semibold"><?php echo count($enrollments); ?></span>
              </div>
              <div class="text-sm text-gray-600">
                PWD Enrollments: <span class="font-semibold"><?php echo count(array_filter($enrollments, function($e) { return $e['is_pwd']; })); ?></span>
              </div>
            </div>
          </div>
        <?php else: ?>
          <div class="p-6 text-center text-gray-500">
            <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
            <p class="text-lg font-medium">No Approved Enrollments Found</p>
            <p class="text-sm mt-1">
              <?php if ($selected_program): ?>
                No approved enrollments for the selected program.
              <?php else: ?>
                No approved VRC enrollments available for printing.
              <?php endif; ?>
            </p>
          </div>
        <?php endif; ?>
      </div>

     
      <div class="hidden print-only mt-8">
        <div class="border-t border-gray-300 pt-4 text-center text-sm text-gray-600">
          <p>This report was generated by MiralServe Admin System</p>
          <p>Printed by: <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?> on <?php echo date('F d, Y g:i A'); ?></p>
        </div>
      </div>
    </main>
  </div>

  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    lucide.createIcons();
    
    // Auto-focus on print if print parameter is present
    <?php if ($print_mode): ?>
    window.onload = function() {
      window.print();
    };
    <?php endif; ?>
  </script>
</body>
</html>