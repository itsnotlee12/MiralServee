<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adult Day Care Center | Phil Miral Welfare Paglaum Center</title>
    
    <!-- Fav Icon -->
    <link rel="icon" type="image/png" href="../MiralServe/assets/images/logo.png">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Style Css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- CloudFare Ni Sya -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Scroll Animation Styles */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .fade-in.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .slide-in-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.8s ease;
        }

        .slide-in-left.animate {
            opacity: 1;
            transform: translateX(0);
        }

        .slide-in-right {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.8s ease;
        }

        .slide-in-right.animate {
            opacity: 1;
            transform: translateX(0);
        }

        .scale-in {
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.8s ease;
        }

        .scale-in.animate {
            opacity: 1;
            transform: scale(1);
        }

        .stagger-animation {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .stagger-animation.animate {
            opacity: 1;
            transform: translateY(0);
        }

        /* Add delays for staggered animations */
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
        .stagger-4 { transition-delay: 0.4s; }
        .stagger-5 { transition-delay: 0.5s; }
        .stagger-6 { transition-delay: 0.6s; }
        .stagger-7 { transition-delay: 0.7s; }
        .stagger-8 { transition-delay: 0.8s; }

        /* Reset and base styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Hero Section */
        .adc-hero {
            background-image: url('assets/images/heroSection\ adult.jpg');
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

        .adc-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .adc-hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .adc-hero-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
        }

        .adc-hero-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 25px;
        }

        .adc-hero-content p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            color: white;
        }

        /* Scroll down indicator */
        .scroll-down-container {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 10;
            cursor: pointer;
        }

        .scroll-down-text {
            color: white;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .scroll-down-arrow {
            color: white;
            font-size: 1.5rem;
            animation: bounce 2s infinite;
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

        /* Sections */
        .program-content {
            padding: 100px 0;
            background-color: white;
        }

        .training-programs-section {
            padding: 100px 0;
            background-color: #f9f9f9;
        }

        .skills-section-standalone {
            padding: 100px 0;
            background-color: white;
        }

        .info-section {
            padding: 100px 0;
            background-color: white;
        }

        /* Section titles */
        .section-title {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #1a1a1a;
            font-weight: 700;
            text-align: center;
        }

        .section-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 30px;
        }

        .section-text {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #666;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        /* Container - Mobile First Approach */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Training Program Cards - Mobile First */
        .program-cards-row {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 100%;
            justify-content: center;
        }

        .program-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            border: 1px solid #f0f0f0;
            width: 100%;
            position: relative;
            max-width: 450px;
            margin: 0 auto;
        }
        
        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12);
        }
        
        .program-image {
            height: 220px;
            overflow: hidden;
            position: relative;
        }
        
        .program-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        
        .program-card:hover .program-image img {
            transform: scale(1.1);
        }

        .program-duration {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: #03682A;
            color: white;
            padding: 8px 16px;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        
        .program-content-area {
            padding: 25px;
            text-align: center;
        }
        
        .program-content-area h3 {
            font-size: 1.6rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        .program-description {
            font-size: 1rem;
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            text-align: left;
        }
        
        .target-participants {
            text-align: left;
            margin-top: 15px;
        }
        
        .target-participants h6 {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
            text-align: center;
        }
        
        .participants-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .participants-list li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 8px;
            color: #666;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        
        .participants-list li::before {
            content: '•';
            color: #03682A;
            margin-right: 8px;
            margin-top: 2px;
            font-size: 1rem;
        }

        /* Skills Section */
        .skills-intro {
            max-width: 700px;
            margin: 0 auto 60px;
            text-align: center;
        }

        .skills-intro h2 {
            color: #1a5d3a;
            margin-bottom: 20px;
        }

        .skills-intro p {
            font-size: 1.2rem;
            color: #555;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .skills-highlight {
            display: inline-block;
            background: linear-gradient(135deg, #2e8b57 0%, #228b22 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 8px 20px rgba(46, 139, 87, 0.3);
            margin-top: 15px;
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 50px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .skill-item {
            background: #f8fffe;
            padding: 25px 15px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #e8f5e8;
            transition: all 0.3s ease;
            cursor: pointer;
            height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .skill-item:hover {
            background: #2e8b57;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(46, 139, 87, 0.2);
        }

        .skill-item i {
            font-size: 2.2rem;
            color: #2e8b57;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }

        .skill-item:hover i {
            color: white;
        }

        .skill-item .skill-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #333;
            transition: color 0.3s ease;
            line-height: 1.3;
            margin: 0;
        }

        .skill-item:hover .skill-title {
            color: white;
        }

        .skills-cta {
            text-align: center;
            margin-top: 40px;
        }

        .skills-cta p {
            font-size: 1.1rem;
            color: #555;
            font-style: italic;
        }

        /* CTA Section */
        .cta-section {
            text-align: center;
            margin-top: 40px;
        }

        .cta-box {
            background-color: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            border: 1px solid #f0f0f0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.4s ease;
            max-width: 600px;
            margin: 0 auto;
        }

        .cta-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .cta-box h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .cta-box p {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            background-color: #2e8b57;
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(46, 139, 87, 0.2);
        }

        .cta-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(46, 139, 87, 0.3);
            background-color: #256e44;
            color: white;
            text-decoration: none;
        }

        .cta-button i {
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .cta-button:hover i {
            transform: translateX(5px);
        }

        /* Gallery Section */
        .gallery-section {
            padding: 100px 0;
            background-color: #f9f9f9;
        }
        
        .gallery-subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            line-height: 1.7;
            max-width: 800px;
            margin: 0 auto 60px;
        }
        
        .gallery-carousel {
            position: relative;
            overflow: hidden;
            margin: 0 auto;
            max-width: 1200px;
        }
        
        .carousel-container {
            overflow: hidden;
            margin: 0 auto;
            position: relative;
        }
        
        .carousel-track {
            display: flex;
            gap: 20px;
            transition: transform 0.5s ease;
        }
        
        .carousel-item {
            flex: 0 0 350px;
            height: 280px;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        
        .carousel-item:hover img {
            transform: scale(1.1);
        }
        
        .carousel-item-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0) 100%);
            padding: 20px;
            color: white;
            transform: translateY(50px);
            opacity: 0;
            transition: all 0.4s ease;
        }
        
        .carousel-item:hover .carousel-item-overlay {
            transform: translateY(0);
            opacity: 1;
        }
        
        .carousel-item-overlay h4 {
            font-size: 1.2rem;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .carousel-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            padding: 0 -20px;
            z-index: 10;
        }
        
        .nav-button {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .nav-button:hover {
            background-color: #2e8b57;
            color: white;
            transform: scale(1.1);
        }
        
        .carousel-pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }
        
        .pagination-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #ddd;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .pagination-dot.active {
            background-color: #2e8b57;
            transform: scale(1.2);
        }

        /* MOBILE RESPONSIVE - Specific overrides for training cards */
        
        /* Extra small devices */
        @media (max-width: 480px) {
            .training-programs-section {
                padding: 50px 0;
            }
            
            .skills-section-standalone {
                padding: 50px 0;
            }
            
            .training-programs-section .container {
                padding: 0 5px !important;
                max-width: 100% !important;
            }
            
            .program-cards-row {
                gap: 15px;
                padding: 0 !important;
                margin: 0 !important;
            }
            
            .program-card {
                width: 100% !important;
                max-width: none !important;
                min-width: auto !important;
                margin: 0 !important;
                border-radius: 12px;
            }
            
            .adc-hero-content h1 {
                font-size: 2.2rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }

            .skills-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
        }

        /* Small devices */
        @media (min-width: 481px) and (max-width: 768px) {
            .training-programs-section .container {
                padding: 0 8px !important;
            }
            
            .program-cards-row {
                gap: 18px;
            }
            
            .program-card {
                width: 100% !important;
                max-width: none !important;
            }
            
            .adc-hero-content h1 {
                font-size: 2.8rem;
            }
            
            .section-title {
                font-size: 2.2rem;
            }

            .skills-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 18px;
            }
        }

        /* Medium devices and up */
        @media (min-width: 769px) {
            .program-cards-row {
                flex-direction: row;
                justify-content: center;
                gap: 20px;
                flex-wrap: wrap;
            }
            
            .program-card {
                flex: 1;
                min-width: 400px;
                max-width: 500px;
            }

            .skills-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        /* Large devices */
        @media (min-width: 992px) {
            .program-cards-row {
                gap: 25px;
            }
            
            .program-card {
                max-width: 550px;
            }
        }

        /* Desktop specific adjustments */
        @media (min-width: 576px) {
            .program-content {
                padding: 100px 0;
            }
            
            .training-programs-section {
                padding: 100px 0;
            }
            
            .skills-section-standalone {
                padding: 100px 0;
            }
            
            .info-section {
                padding: 100px 0;
            }
            
            .gallery-section {
                padding: 100px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="adc-hero">
        <div class="adc-hero-content">
            <h1>Adult Day Care Center</h1>
            <div class="adc-hero-accent"></div>
            <p>Empowering individuals with developmental disabilities through comprehensive care and skill development</p>
        </div>
        
        <div class="scroll-down-container">
            <span class="scroll-down-text">SCROLL DOWN</span>
            <div class="scroll-down-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="program-content" id="about">
        <div class="container">
            <h2 class="section-title fade-in">About the Program</h2>
            <div class="section-accent fade-in"></div>
            <div style="max-width: 800px; margin: 0 auto;">
                <p class="section-text slide-in-left">
                    Our Adult Day Care Center provides a safe, supportive, and enriching environment for individuals with developmental disabilities. We focus on developing essential life skills, social interaction, and personal independence through structured activities and personalized care plans.
                </p>
                <p class="section-text slide-in-right">
                    Our experienced team  work collaboratively to ensure each participant receives individualized attention and support. We believe in empowering our participants to reach their fullest potential while maintaining their dignity and promoting community integration.
                </p>
            </div>
        </div>
    </section>

    <!-- Training Programs Section -->
    <section class="training-programs-section">
        <div class="container">
            <h2 class="section-title fade-in">Our Program</h2>
            <div class="section-accent fade-in"></div>
            
            <div class="program-cards-row">
                <!-- Social Adaptation Program -->
                <div class="program-card scale-in">
                    <div class="program-image">
                        <img src="assets/images/adult cooking.jpg" alt="Social Adaptation Program">
                        <div class="program-duration">Daily Program</div>
                    </div>
                    <div class="program-content-area">
                        <h3>Social Adaptation Program</h3>
                        
                        <div class="target-participants">
                            <h6>Target Participants:</h6>
                            <ul class="participants-list">
                                <li>Persons with developmental disabilities</li>
                                <li>18-35 years old</li>
                                <li>Individuals seeking to develop independent living skills</li>
                                <li>Those wanting to improve social interaction abilities</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="skills-section-standalone">
        <div class="container">
            <div class="skills-intro">
                <h2 class="section-title fade-in">Skills We Teach</h2>
                <div class="section-accent fade-in"></div>
                <p class="slide-in-left">Our comprehensive Social Adaptation Program is designed to empower individuals with developmental disabilities by teaching essential life skills that promote independence, confidence, and successful community integration.</p>
                <div class="skills-highlight scale-in">
                    ✨ Building Independence Through Practical Learning
                </div>
            </div>
            
            <div class="skills-grid">
                <div class="skill-item stagger-animation stagger-1">
                    <i class="fas fa-utensils"></i>
                    <div class="skill-title">Cooking & Meal Prep</div>
                </div>
                
                <div class="skill-item stagger-animation stagger-2">
                    <i class="fas fa-home"></i>
                    <div class="skill-title">Household Management</div>
                </div>
                
                <div class="skill-item stagger-animation stagger-3">
                    <i class="fas fa-users"></i>
                    <div class="skill-title">Social Skills</div>
                </div>
                
                <div class="skill-item stagger-animation stagger-4">
                    <i class="fas fa-shopping-cart"></i>
                    <div class="skill-title">Shopping & Budgeting</div>
                </div>
                
                <div class="skill-item stagger-animation stagger-5">
                    <i class="fas fa-calendar-alt"></i>
                    <div class="skill-title">Time Management</div>
                </div>
                
                <div class="skill-item stagger-animation stagger-6">
                    <i class="fas fa-hands-helping"></i>
                    <div class="skill-title">Personal Care</div>
                </div>
                
                <div class="skill-item stagger-animation stagger-7">
                    <i class="fas fa-comments"></i>
                    <div class="skill-title">Communication</div>
                </div>
                
                <div class="skill-item stagger-animation stagger-8">
                    <i class="fas fa-puzzle-piece"></i>
                    <div class="skill-title">Problem Solving</div>
                </div>
            </div>

            <div class="skills-cta fade-in">
                <p>"Every skill learned is a step toward greater independence and a brighter future."</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="info-section">
        <div class="container">
            <div class="cta-section">
                <div class="cta-box scale-in">
                    <h3>Ready to Join Our Program?</h3>
                    <p>Help someone you care about discover their potential in our supportive environment.</p>
                    <a href="contact.php" class="cta-button">
                        Enroll Now <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <h2 class="section-title fade-in">Program Gallery</h2>
            <div class="section-accent fade-in"></div>
            <p class="gallery-subtitle slide-in-left">See our participants engaging in various activities and skill-building exercises</p>
            
            <div class="gallery-carousel scale-in">
                <div class="carousel-nav">
                    <button class="nav-button nav-prev"><i class="fas fa-chevron-left"></i></button>
                    <button class="nav-button nav-next"><i class="fas fa-chevron-right"></i></button>
                </div>
                
                <div class="carousel-container">
                    <div class="carousel-track" id="carouselTrack">
                        <div class="carousel-item">
                            <img src="assets/images/adult cooking.jpg" alt="Cooking Class">
                            <div class="carousel-item-overlay">
                                <h4>Cooking Classes</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/adult physical education.jpg" alt="Social Activities">
                            <div class="carousel-item-overlay">
                                <h4>Physical Education</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/adult sex education.jpg" alt="Life Skills Training">
                            <div class="carousel-item-overlay">
                                <h4>Adult Sex Education</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/adult shopping.jpg" alt="Group Activities">
                            <div class="carousel-item-overlay">
                                <h4>Social Activities</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/adult cofee.jpg" alt="Independent Living Skills">
                            <div class="carousel-item-overlay">
                                <h4>Making Cofee</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/adult folding.jpg" alt="Community Integration">
                            <div class="carousel-item-overlay">
                                <h4>T-shirt Folding</h4>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="carousel-pagination" id="carouselPagination">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Scroll down button
            document.querySelector('.scroll-down-container').addEventListener('click', function() {
                document.getElementById('about').scrollIntoView({
                    behavior: 'smooth'
                });
            });
            
            // Scroll Animation Observer
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate');
                    }
                });
            }, observerOptions);

            // Observe all elements with animation classes
            const animatedElements = document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right, .scale-in, .stagger-animation');
            animatedElements.forEach(el => observer.observe(el));
            
            // Simple carousel functionality
            function initCarousel() {
                const track = document.getElementById('carouselTrack');
                const items = track.querySelectorAll('.carousel-item');
                const container = document.querySelector('.carousel-container');
                const pagination = document.getElementById('carouselPagination');
                const prevBtn = document.querySelector('.nav-prev');
                const nextBtn = document.querySelector('.nav-next');
                
                if (!track || items.length === 0) return;
                
                let currentIndex = 0;
                let itemWidth = items[0].offsetWidth + 20;
                let containerWidth = container.offsetWidth;
                let maxVisibleItems = Math.floor(containerWidth / itemWidth);
                let maxIndex = Math.max(0, items.length - maxVisibleItems);
                
                // Create pagination dots
                items.forEach((_, index) => {
                    const dot = document.createElement('div');
                    dot.classList.add('pagination-dot');
                    if (index === 0) dot.classList.add('active');
                    dot.addEventListener('click', () => goToSlide(index));
                    pagination.appendChild(dot);
                });
                
                function updatePagination() {
                    const dots = pagination.querySelectorAll('.pagination-dot');
                    dots.forEach((dot, index) => {
                        dot.classList.toggle('active', index === currentIndex);
                    });
                }
                
                function goToSlide(index) {
                    currentIndex = Math.max(0, Math.min(index, maxIndex));
                    track.style.transform = `translateX(-${itemWidth * currentIndex}px)`;
                    updatePagination();
                }
                
                prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
                nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));
                
                // Auto slide
                setInterval(() => {
                    goToSlide(currentIndex >= maxIndex ? 0 : currentIndex + 1);
                }, 5000);
            }
            
            initCarousel();
        });
    </script>
</body>
</html>