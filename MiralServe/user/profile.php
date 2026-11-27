<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../index.php');
    exit;
}

// Include classes
require_once '../classes/User.php';

// Initialize class
$user = new User();

// Process profile update
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    try {
        $user->id = $_SESSION['user_id'];
        $user->first_name = $_POST['first_name'];
        $user->last_name = $_POST['last_name'];
        $user->email = $_POST['email'];
        $user->phone = $_POST['phone'];
        $user->address = $_POST['address'];
        $user->dob = $_POST['dob'];
        $user->is_pwd = isset($_POST['is_pwd']) ? true : false;
        
        if ($user->update()) {
            // Update session data
            $_SESSION['first_name'] = $user->first_name;
            $_SESSION['last_name'] = $user->last_name;
            $_SESSION['email'] = $user->email;
            $_SESSION['is_pwd'] = $user->is_pwd;
            
            $message = "Profile updated successfully!";
        } else {
            $error = "Failed to update profile. Please try again.";
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Process password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    try {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = "All password fields are required.";
        } elseif ($new_password !== $confirm_password) {
            $error = "New passwords do not match.";
        } else {
            // Verify current password
            $current_user = $user->login($_SESSION['email'], $current_password);
            if (!$current_user) {
                $error = "Current password is incorrect.";
            } else {
                if ($user->changePassword($_SESSION['user_id'], $new_password)) {
                    $message = "Password changed successfully!";
                } else {
                    $error = "Failed to change password. Please try again.";
                }
            }
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get current user data
$user_data = $user->getById($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profile - MiralServe</title>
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
              <a href="appointments.php" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">Appointments</a>
              <a href="profile.php" class="text-green-600 px-3 py-2 rounded-md text-sm font-medium">Profile</a>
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
        <div class="mb-6">
          <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
          <p class="text-gray-600">Manage your account information and settings</p>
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <!-- Profile Information -->
          <div class="lg:col-span-2">
            <div class="bg-white shadow rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                
                <form action="profile.php" method="POST">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                      <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                      <input type="text" id="first_name" name="first_name" required 
                             value="<?php echo htmlspecialchars($user_data['first_name']); ?>"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                      <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                      <input type="text" id="last_name" name="last_name" required 
                             value="<?php echo htmlspecialchars($user_data['last_name']); ?>"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                      <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                      <input type="email" id="email" name="email" required 
                             value="<?php echo htmlspecialchars($user_data['email']); ?>"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                      <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                      <input type="tel" id="phone" name="phone" 
                             value="<?php echo htmlspecialchars($user_data['phone']); ?>"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                      <label for="dob" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                      <input type="date" id="dob" name="dob" 
                             value="<?php echo $user_data['dob']; ?>"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div class="flex items-center">
                      <input type="checkbox" id="is_pwd" name="is_pwd" 
                             <?php echo $user_data['is_pwd'] ? 'checked' : ''; ?>
                             class="h-4 w-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                      <label for="is_pwd" class="ml-2 text-sm text-gray-700">I am a Person with Disability (PWD)</label>
                    </div>
                  </div>
                  
                  <div class="mt-6">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <textarea id="address" name="address" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"><?php echo htmlspecialchars($user_data['address']); ?></textarea>
                  </div>
                  
                  <div class="mt-6">
                    <button type="submit" name="update_profile" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                      Update Profile
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <!-- Account Summary & Actions -->
          <div class="space-y-6">
            <!-- Account Summary -->
            <div class="bg-white shadow rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Account Summary</h3>
                
                <div class="space-y-3">
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Member Since</span>
                    <span class="text-sm font-medium text-gray-900">
                      <?php echo date('M Y', strtotime($user_data['created_at'])); ?>
                    </span>
                  </div>
                  
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Account Status</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                      Active
                    </span>
                  </div>
                  
                  <?php if ($user_data['is_pwd']): ?>
                    <div class="flex justify-between">
                      <span class="text-sm text-gray-500">PWD Status</span>
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-star mr-1"></i>Priority
                      </span>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Change Password -->
            <div class="bg-white shadow rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
                
                <form action="profile.php" method="POST">
                  <div class="space-y-4">
                    <div>
                      <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                      <input type="password" id="current_password" name="current_password" required 
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                      <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                      <input type="password" id="new_password" name="new_password" required minlength="6"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                      <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                      <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                  </div>
                  
                  <div class="mt-4">
                    <button type="submit" name="change_password" class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                      Change Password
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Help & Support -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <h3 class="text-sm font-medium text-blue-800 mb-2">Need Help?</h3>
                <p class="text-sm text-blue-700 mb-3">
                  If you need assistance with your account or have questions about our programs, we're here to help.
                </p>
                <a href="appointments.php" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                  Book an appointment →
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    // Password confirmation validation
    document.getElementById('confirm_password').addEventListener('input', function() {
      const newPassword = document.getElementById('new_password').value;
      const confirmPassword = this.value;
      
      if (newPassword !== confirmPassword) {
        this.setCustomValidity('Passwords do not match');
      } else {
        this.setCustomValidity('');
      }
    });
  </script>
</body>
</html>