<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recreational & Socialization | Phil Miral Welfare Paglaum Center</title>
    
    <!-- Fav Icon -->
    <link rel="icon" type="image/png" href="../MiralServe/assets/images/logo.png">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Style Css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- CloudFare Ni Sya -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Custom styles for Recreational & Socialization page */
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        /* Hero Section */
        .recreational-hero {
            background-image: url('assets/images/hero\ recreational.jpg');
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

        .recreational-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .recreational-hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .recreational-hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
        }

        .recreational-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 25px;
        }

        .recreational-hero p {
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
        .recreational-about {
            padding: 100px 0;
            text-align: center;
        }

        .recreational-about-title {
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

        .recreational-about-subtitle {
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

        /* Programs Section */
        .programs-section {
            padding: 100px 0;
            background-color: #f9f9f9;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .programs-title {
            font-size: 3rem;
            color: #1a1a1a;
            margin-bottom: 15px;
            font-weight: 700;
            text-align: center;
        }

        .programs-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 30px;
        }

        .programs-subtitle {
            font-size: 1.2rem;
            color: #666;
            line-height: 1.7;
            max-width: 800px;
            margin: 0 auto 60px;
            text-align: center;
        }

        /* Photo Grid Style */
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .photo-grid-item {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            height: 350px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .photo-grid-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .photo-grid-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .photo-grid-item:hover img {
            transform: scale(1.1);
        }

        .photo-grid-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0.3), transparent);
            color: white;
            padding: 30px 25px;
            transition: all 0.3s ease;
        }

        .photo-grid-item:hover .photo-grid-overlay {
            background: linear-gradient(to top, rgba(46, 139, 87, 0.9), rgba(46, 139, 87, 0.7), rgba(46, 139, 87, 0.1));
        }

        .photo-grid-overlay h3 {
            font-size: 1.8rem;
            color: white;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .photo-grid-overlay p {
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            font-size: 0.95rem;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .photo-grid-item:hover .photo-grid-overlay p {
            max-height: 150px;
            opacity: 1;
            margin-top: 10px;
        }

        .photo-grid-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: rgba(46, 139, 87, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 1.4rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 2;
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

        /* Responsive styles */
        @media (max-width: 992px) {
            .about-content {
                flex-direction: column;
            }

            .about-image {
                margin-bottom: 40px;
            }

            .photo-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .recreational-hero h1 {
                font-size: 3rem;
            }

            .recreational-hero p {
                font-size: 1.1rem;
            }

            .recreational-about-title,
            .programs-title {
                font-size: 2.5rem;
            }

            .about-text h3 {
                font-size: 1.8rem;
            }
            
            .photo-grid-overlay h3 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .photo-grid {
                grid-template-columns: 1fr;
            }

            .recreational-hero h1 {
                font-size: 2.5rem;
            }

            .recreational-about-title,
            .programs-title {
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

    <!-- Hero Section -->
    <section class="recreational-hero">
        <div class="recreational-hero-content">
            <h1>Recreational & Socialization</h1>
            <div class="recreational-accent"></div>
            <p>Building connections, developing skills, and fostering joy through engaging recreational activities</p>
        </div>
        
        <!-- Fixed and centered scroll down indicator -->
        <div class="scroll-down-container">
            <div class="scroll-down-text">SCROLL DOWN</div>
            <div class="scroll-down-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- About Our Recreational Program -->
    <section id="about" class="recreational-about">
        <h2 class="recreational-about-title fade-in">Our Recreational Programs</h2>
        <div class="about-accent fade-in delay-1"></div>
        <p class="recreational-about-subtitle fade-in delay-2">We offer a diverse range of recreational and socialization activities designed to promote personal growth, teamwork, and life skills.</p>
        
        <div class="about-content">
            <div class="about-image slide-in-left">
                <img src="assets/images/main recreational.jpg" alt="Recreational Activities">
            </div>
            <div class="about-text slide-in-right">
                <span class="about-tag">Our Approach</span>
                <h3>Holistic Development Through Recreation</h3>
                <p class="highlight-text">Our recreational programs go beyond fun activities to develop crucial life skills including leadership, teamwork, responsibility, and practical vocational training.</p>
                <p>We believe that recreational activities and hands-on experiences are powerful tools for developing well-rounded individuals. Our programs are designed to help participants build confidence, improve social skills, learn practical vocational abilities, and discover new interests and talents.</p>
                <p>Through a combination of outdoor adventures, leadership development, and practical skills training, we create opportunities for growth that complement traditional education and prepare young people for diverse future paths.</p>
            </div>
        </div>
    </section>

    <!-- Programs Grid Section -->
    <section class="programs-section">
        <div class="container">
            <h2 class="programs-title fade-in">Our Programs</h2>
            <div class="programs-accent fade-in delay-1"></div>
            <p class="programs-subtitle fade-in delay-2">Explore our range of recreational and socialization programs designed to promote holistic development.</p>
            
            <div class="photo-grid">
                <!-- Program 1: Outings & Field Trips -->
                <div class="photo-grid-item slide-up">
                    <img src="assets/images/outing and field trip.jpg" alt="Outings and Field Trips">
                    <div class="photo-grid-icon">
                        <i class="fas fa-mountain"></i>
                    </div>
                    <div class="photo-grid-overlay">
                        <h3>Outings & Field Trips</h3>
                        <p>Educational and recreational excursions to natural and cultural sites around Cebu and beyond, providing exposure to new environments and hands-on learning experiences.</p>
                    </div>
                </div>
                
                <!-- Program 2: Leadership Camps -->
                <div class="photo-grid-item slide-up delay-1">
                    <img src="assets/images/leadership camps.jpg" alt="Leadership Camps">
                    <div class="photo-grid-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="photo-grid-overlay">
                        <h3>Leadership Camps</h3>
                        <p>Immersive camp experiences focused on developing leadership skills, teamwork, problem-solving, and personal growth. Our camps feature team-building activities, mentoring sessions, outdoor adventures, and workshops.</p>
                    </div>
                </div>
                
                <!-- Program 3: Pig Farming -->
                <div class="photo-grid-item slide-up delay-2">
                    <img src="assets/images/pig farming.png" alt="Pig Farming">
                    <div class="photo-grid-icon">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                    <div class="photo-grid-overlay">
                        <h3>Pig Farming Program</h3>
                        <p>Hands-on agricultural education teaching responsibility.</p>
                    </div>
                </div>
                
                <!-- Program 4: E-Bike Program -->
                <div class="photo-grid-item slide-up delay-3">
                    <img src="assets/images/programEbike1.jpg" alt="E-Bike Program">
                    <div class="photo-grid-icon">
                        <i class="fas fa-bicycle"></i>
                    </div>
                    <div class="photo-grid-overlay">
                        <h3>E-Bike Program</h3>
                        <p>We provide free electric bicycles to community members to improve their mobility and access to essential services. Our e-bike program helps families travel more efficiently while promoting sustainable transportation in our community.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer from footer.php -->
    <?php include 'footer.php'; ?>
    
    <script>
        // Scroll down button
        document.querySelector('.scroll-down-container').addEventListener('click', function() {
            document.getElementById('about').scrollIntoView({
                behavior: 'smooth'
            });
        });
        
        // Scroll animations
        document.addEventListener('DOMContentLoaded', function() {
            // Get all elements that need to be animated
            const animatedElements = document.querySelectorAll('.fade-in, .slide-up, .slide-in-left, .slide-in-right');
            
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