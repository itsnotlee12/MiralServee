<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phil Miral Welfare - Paglaum Center</title>

    
    <!-- Fav Icon -->
    <link rel="icon" type="image/png" href="../MiralServe/assets/images/logo.png">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Style Css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- CloudFare Ni Sya -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
<body>
    <!-- Navbar with mobile menu button -->
    <nav class="navbar transparent" id="navbar">
        <div class="logo-container">
            <img src="../MiralServe/assets/images/logo.png" alt="Logo" class="logo-img">
            <div class="logo-text">
                <div class="logo-main">PHIL MIRAL WELFARE</div>
                <div class="logo-sub">PAGLAUM CENTER</div>
            </div>
        </div>
        
        <!-- Mobile Menu Button -->
        <button class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">About Us <span class="dropdown-arrow">▼</span></a>
                <div class="dropdown-content">
                    <a href="about_who_we_are.php">Who we are</a>
                    <a href="about_our_history.php">Our History</a>
                    <a href="about_mission_ministries.php">Mission Ministries</a>
                    <a href="about_where_we_work.php">Where we work</a>
                </div>
            </li>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">Our Programs <span class="dropdown-arrow">▼</span></a>
                <div class="dropdown-content">
                    <a href="program_vrc.php">Vocational Rehabilitation Center</a>
                    <a href="program_adult.php">Adult Day Care</a>
                    <a href="program_education.php">Educational Program</a>
                    <a href="program_recreational.php">Recreation and Socialization</a>
                    <a href="program_health.php">Health and Nutrition Support</a>
          
                </div>
            </li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="join_us.php">Join Us</a></li>
        </ul>
    </nav>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.remove('transparent');
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
                navbar.classList.add('transparent');
            }
        });
        
        // Mobile menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('navLinks').classList.toggle('active');
            
            // Change icon
            const icon = this.querySelector('i');
            if (icon.classList.contains('fa-bars')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
        
        // Dropdown functionality
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const dropdown = this.parentElement;
                
                // On mobile, close other dropdowns
                if (window.innerWidth <= 992) {
                    document.querySelectorAll('.dropdown').forEach(d => {
                        if (d !== dropdown && d.classList.contains('active')) {
                            d.classList.remove('active');
                        }
                    });
                } else {
                    // On desktop, close all dropdowns
                    document.querySelectorAll('.dropdown').forEach(d => {
                        if (d !== dropdown) {
                            d.classList.remove('active');
                        }
                    });
                }
                
                dropdown.classList.toggle('active');
            });
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown') && !e.target.closest('.menu-toggle')) {
                document.querySelectorAll('.dropdown').forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
                
                // On mobile, also close the menu if clicking outside
                if (window.innerWidth <= 992 && !e.target.closest('.nav-links')) {
                    document.getElementById('navLinks').classList.remove('active');
                    const icon = document.querySelector('.menu-toggle i');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }
        });
        

    </script>
  