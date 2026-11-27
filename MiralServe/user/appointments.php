<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../index.php');
    exit;
}

// Include classes
require_once '../classes/Appointment.php';

// Initialize class
$appointment = new Appointment();

// Process appointment booking
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {
    try {
        $appointment->user_id = $_SESSION['user_id'];
        $appointment->title = $_POST['title'];
        $appointment->description = $_POST['description'];
        $appointment->appointment_date = $_POST['appointment_date'] . ' ' . $_POST['appointment_time'];
        $appointment->status = 'Pending';
        
        if ($appointment->create()) {
            $message = "Appointment request submitted successfully! We will contact you soon to confirm your appointment.";
        } else {
            $error = "Failed to submit appointment request. Please try again.";
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get user's appointments
$user_appointments = $appointment->getUserAppointments($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Appointments - MiralServe</title>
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
              <a href="programs.php" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">Programs</a>
              <a href="appointments.php" class="text-green-600 px-3 py-2 rounded-md text-sm font-medium">Appointments</a>
              <a href="profile.php" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">Profile</a>
            </nav>
          </div>
          <div class="flex items-center">
            <span class="text-gray-700 mr-4">
              Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>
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
        <div class="flex justify-between items-center mb-6">
          <div>
            <h1 class="text-2xl font-bold text-gray-900">My Appointments</h1>
            <p class="text-gray-600">Schedule and manage your appointments</p>
          </div>
          <button onclick="showAppointmentModal()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            <i class="fas fa-plus mr-2"></i>Book Appointment
          </button>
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

        <!-- Appointments List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
          <?php if (count($user_appointments) > 0): ?>
            <ul class="divide-y divide-gray-200">
              <?php foreach ($user_appointments as $appt): ?>
                <li class="px-6 py-4">
                  <div class="flex items-center justify-between">
                    <div class="flex-1">
                      <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($appt['title']); ?></h3>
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
                      </div>
                      
                      <div class="mt-2 flex items-center text-sm text-gray-500">
                        <i class="fas fa-calendar mr-2"></i>
                        <span><?php echo date('F j, Y', strtotime($appt['appointment_date'])); ?></span>
                        <i class="fas fa-clock ml-4 mr-2"></i>
                        <span><?php echo date('g:i A', strtotime($appt['appointment_date'])); ?></span>
                      </div>
                      
                      <?php if (!empty($appt['description'])): ?>
                        <p class="mt-2 text-gray-600"><?php echo htmlspecialchars($appt['description']); ?></p>
                      <?php endif; ?>
                      
                      <div class="mt-2 text-xs text-gray-500">
                        Requested on <?php echo date('M j, Y g:i A', strtotime($appt['created_at'])); ?>
                      </div>
                    </div>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <div class="text-center py-12">
              <i class="fas fa-calendar-alt text-gray-400 text-4xl mb-4"></i>
              <h3 class="text-lg font-medium text-gray-900 mb-2">No appointments yet</h3>
              <p class="text-gray-600 mb-6">Book your first appointment to get started.</p>
              <button onclick="showAppointmentModal()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-plus mr-2"></i>Book Appointment
              </button>
            </div>
          <?php endif; ?>
        </div>

        <!-- Appointment Guidelines -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
          <div class="flex">
            <div class="flex-shrink-0">
              <i class="fas fa-info-circle text-blue-400"></i>
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-blue-800">Appointment Guidelines</h3>
              <div class="mt-2 text-sm text-blue-700">
                <ul class="list-disc list-inside space-y-1">
                  <li>Book appointments at least 24 hours in advance</li>
                  <li>You will receive confirmation via email or phone</li>
                  <li>Please arrive 10 minutes before your scheduled time</li>
                  <li>Bring valid ID and any required documents</li>
                  <li>Contact us if you need to reschedule or cancel</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Appointment Modal -->
  <div id="appointmentModal" class="fixed inset-0 z-50 bg-black bg-opacity-40 flex justify-center items-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative mx-4 max-h-screen overflow-y-auto">
      <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
        <i class="fas fa-times"></i>
      </button>
      
      <h2 class="text-xl font-bold text-green-800 mb-4">Book an Appointment</h2>
      
      <form action="appointments.php" method="POST">
        <div class="mb-4">
          <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Purpose of Appointment *</label>
          <select id="title" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
            <option value="">Select purpose</option>
            <option value="Program Inquiry">Program Inquiry</option>
            <option value="Enrollment Assistance">Enrollment Assistance</option>
            <option value="Document Verification">Document Verification</option>
            <option value="Financial Assistance">Financial Assistance</option>
            <option value="Counseling Session">Counseling Session</option>
            <option value="Job Placement">Job Placement</option>
            <option value="General Consultation">General Consultation</option>
            <option value="Other">Other</option>
          </select>
        </div>
        
        <div class="mb-4">
          <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-1">Preferred Date *</label>
          <input type="date" id="appointment_date" name="appointment_date" required 
                 min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                 class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        
        <div class="mb-4">
          <label for="appointment_time" class="block text-sm font-medium text-gray-700 mb-1">Preferred Time *</label>
          <select id="appointment_time" name="appointment_time" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
            <option value="">Select time</option>
            <option value="09:00">9:00 AM</option>
            <option value="09:30">9:30 AM</option>
            <option value="10:00">10:00 AM</option>
            <option value="10:30">10:30 AM</option>
            <option value="11:00">11:00 AM</option>
            <option value="11:30">11:30 AM</option>
            <option value="13:00">1:00 PM</option>
            <option value="13:30">1:30 PM</option>
            <option value="14:00">2:00 PM</option>
            <option value="14:30">2:30 PM</option>
            <option value="15:00">3:00 PM</option>
            <option value="15:30">3:30 PM</option>
            <option value="16:00">4:00 PM</option>
          </select>
        </div>
        
        <div class="mb-4">
          <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Additional Details</label>
          <textarea id="description" name="description" rows="3" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Please provide any additional information about your appointment request..."></textarea>
        </div>
        
        <div class="bg-gray-50 p-4 rounded-lg mb-4">
          <h4 class="font-medium text-gray-900 mb-2">Please Note:</h4>
          <ul class="text-sm text-gray-600 space-y-1">
            <li>• Appointments must be booked at least 24 hours in advance</li>
            <li>• We will contact you to confirm your appointment</li>
            <li>• Please bring valid ID and any relevant documents</li>
            <li>• Appointment requests are subject to availability</li>
          </ul>
        </div>
        
        <div class="flex justify-end space-x-3">
          <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
            Cancel
          </button>
          <button type="submit" name="book_appointment" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Book Appointment
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function closeModal() {
      document.getElementById('appointmentModal').classList.add('hidden');
    }
    
    function showAppointmentModal() {
      document.getElementById('appointmentModal').classList.remove('hidden');
    }
    
    // Set minimum date to tomorrow
    document.addEventListener('DOMContentLoaded', function() {
      const dateInput = document.getElementById('appointment_date');
      const tomorrow = new Date();
      tomorrow.setDate(tomorrow.getDate() + 1);
      dateInput.min = tomorrow.toISOString().split('T')[0];
    });
  </script>
</body>
</html>