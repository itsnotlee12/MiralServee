<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Who We Are | Phil Miral Welfare Paglaum Center</title>
    
    <!-- Fav Icon -->
    <link rel="icon" type="image/png" href="../MiralServe/assets/images/logo.png">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Style Css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- CloudFare Ni Sya -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Custom styles for Who We Are page */
        .who-we-are-hero {
            background-image: url('assets/images/who\ we\ are\ background\ \(1\).png');
            background-size: cover;
            background-position: center;
            height: 100vh;
            width: 100%;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 0 20px;
        }

        .who-we-are-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .who-we-are-hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .who-we-are-hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
        }

        .who-we-are-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 25px;
        }

        .who-we-are-hero p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            color: white;
        }

        /* Fixed and centered scroll down indicator */
        .scroll-down-container {
            position: absolute;
            bottom: 40px;
            left: 0;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .scroll-down-text {
            color: white;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .scroll-down-arrow {
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: bounce 2s infinite;
        }

        .scroll-down-arrow i {
            color: white;
            font-size: 1.5rem;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        /* About Section */
        .about-organization {
            padding: 100px 0;
            text-align: center;
        }

        .about-organization-title {
            font-size: 3rem;
            color: #1a1a1a;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .about-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 30px;
        }

        .about-organization-subtitle {
            font-size: 1.2rem;
            color: #666;
            line-height: 1.7;
            max-width: 800px;
            margin: 0 auto 60px;
        }

        .about-content {
            display: flex;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            gap: 50px;
            text-align: left;
        }

        .about-image {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .about-text {
            flex: 1;
        }

        .about-tag {
            display: inline-block;
            background-color: rgba(46, 139, 87, 0.1);
            color: #2e8b57;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .about-text h3 {
            font-size: 2.2rem;
            color: #333;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .about-text p {
            color: #666;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .highlight-text {
            color: #2e8b57;
            font-weight: 500;
        }

        /* Vision & Mission Section */
        .vision-mission {
            padding: 100px 0;
            background-color: #f9f9f9;
            text-align: center;
        }

        .vm-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .vm-title {
            font-size: 3rem;
            color: #1a1a1a;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .vm-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 30px;
        }

        .vm-subtitle {
            font-size: 1.2rem;
            color: #666;
            line-height: 1.7;
            max-width: 800px;
            margin: 0 auto 60px;
        }

        .vm-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }

        .vm-card {
            background-color: white;
            border-radius: 10px;
            padding: 40px 30px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
            flex: 1;
            min-width: 300px;
            max-width: 380px;
            transition: all 0.3s ease;
        }

        .vm-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .vm-card-icon {
            width: 70px;
            height: 70px;
            background-color: #2e8b57;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 1.8rem;
        }

        .vm-card h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .vm-card p {
            color: #666;
            line-height: 1.7;
            text-align: center;
        }

        /* Scroll Animation Classes */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1s ease, transform 1s ease;
        }

        .fade-in.active {
            opacity: 1;
            transform: translateY(0);
        }

        .slide-up {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .slide-up.active {
            opacity: 1;
            transform: translateY(0);
        }

        .slide-in-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .slide-in-left.active {
            opacity: 1;
            transform: translateX(0);
        }

        .slide-in-right {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .slide-in-right.active {
            opacity: 1;
            transform: translateX(0);
        }

        .scale-in {
            opacity: 0;
            transform: scale(0.9);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .scale-in.active {
            opacity: 1;
            transform: scale(1);
        }

        /* Delay classes for staggered animations */
        .delay-1 {
            transition-delay: 0.1s;
        }

        .delay-2 {
            transition-delay: 0.2s;
        }

        .delay-3 {
            transition-delay: 0.3s;
        }

        .delay-4 {
            transition-delay: 0.4s;
        }

        .delay-5 {
            transition-delay: 0.5s;
        }

        /* Responsive styles */
        @media (max-width: 992px) {
            .about-content {
                flex-direction: column;
            }

            .about-image {
                margin-bottom: 40px;
            }

            .vm-card {
                min-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .who-we-are-hero h1 {
                font-size: 3rem;
            }

            .who-we-are-hero p {
                font-size: 1.1rem;
            }

            .about-organization-title,
            .vm-title {
                font-size: 2.5rem;
            }

            .about-text h3 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 480px) {
            .who-we-are-hero h1 {
                font-size: 2.5rem;
            }

            .about-organization-title,
            .vm-title {
                font-size: 2rem;
            }

            .about-text h3 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar from header.php -->
    <?php include 'header.php'; ?>

    <!-- Hero Section - Using Exactly the Image You Shared -->
    <section class="who-we-are-hero">
        <div class="who-we-are-hero-content">
            <h1>Who We Are</h1>
            <div class="who-we-are-accent"></div>
            <p>A community dedicated to serving with compassion and making a lasting impact in people's lives</p>
        </div>
        
        <!-- Fixed and centered scroll down indicator -->
        <div class="scroll-down-container">
            <div class="scroll-down-text">SCROLL DOWN</div>
            <div class="scroll-down-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- About Our Organization -->
    <section id="about" class="about-organization">
        <h2 class="about-organization-title fade-in">About Our Organization</h2>
        <div class="about-accent fade-in delay-1"></div>
        <p class="about-organization-subtitle fade-in delay-2">We are committed to creating inclusive communities and empowering individuals through sustainable programs and initiatives.</p>
        
        <div class="about-content">
            <div class="about-image slide-in-left">
                <img src="assets/images/history 5.jpg" alt="Our History">
            </div>
            <div class="about-text slide-in-right">
                <span class="about-tag">Our Story</span>
                <h3>Committed to Creating Positive Change</h3>
                <p class="highlight-text">Founded with a vision to transform lives, Phil Miral Welfare Paglaum Center began as a small initiative and has grown into a comprehensive community-focused organization.</p>
                <p>What started as a local effort to address immediate needs has evolved into a multifaceted approach to community development. We believe in empowering individuals through education, employment opportunities, and support services that foster independence and dignity.</p>
              
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <section class="vision-mission">
        <div class="vm-container">
            <h2 class="vm-title fade-in">Our Vision & Mission</h2>
            <div class="vm-accent fade-in delay-1"></div>
            <p class="vm-subtitle fade-in delay-2">Guided by strong principles and a clear direction, we work towards creating inclusive communities where everyone can thrive.</p>
            
            <div class="vm-grid">
                <div class="vm-card slide-up delay-1">
                    <div class="vm-card-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>We envision inclusive communities where everyone has equal opportunities to develop their full potential, regardless of background or circumstances.</p>
                </div>
                
                <div class="vm-card slide-up delay-2">
                    <div class="vm-card-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To empower individuals through accessible education, meaningful employment opportunities, and comprehensive support services.</p>
                </div>
                
                <div class="vm-card slide-up delay-3">
                    <div class="vm-card-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Our Values</h3>
                    <p>Compassion, Integrity, Inclusivity, Excellence, and Community guide our approach. We believe in treating everyone with dignity and respect.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action - Using existing style -->
    <section class="impact-section">
        <div class="container">
            <div class="impact-bottom scale-in">
                <div class="impact-cta">
                    <h3>Join Our Mission</h3>
                    <p>Help us make a lasting difference in communities across the Philippines.</p>
                    <a href="contact.php" class="impact-button">Get Involved <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer from footer.php -->
    <?php include 'footer.php'; ?>

    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"], .scroll-down-container').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelector('#about').scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Scroll animations
        document.addEventListener('DOMContentLoaded', function() {
            // Get all elements that need to be animated
            const animatedElements = document.querySelectorAll('.fade-in, .slide-up, .slide-in-left, .slide-in-right, .scale-in');
            
            // Function to check if an element is in viewport
            function isInViewport(element) {
                const rect = element.getBoundingClientRect();
                return (
                    rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.85
                );
            }
            
            // Function to handle scroll animation
            function handleScrollAnimation() {
                animatedElements.forEach(element => {
                    if (isInViewport(element)) {
                        element.classList.add('active');
                    }
                });
            }
            
            // Check on scroll
            window.addEventListener('scroll', handleScrollAnimation);
            
            // Check on page load
            handleScrollAnimation();
        });
    </script>
</body>
</html>