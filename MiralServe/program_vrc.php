<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vocational Rehabilitation Center | Phil Miral Welfare Paglaum Center</title>
    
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
        .vrc-hero {
            background-image: url('assets/images/program_Barista3.jpg');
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

        .vrc-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .vrc-hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .vrc-hero-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
        }

        .vrc-hero-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 25px;
        }

        .vrc-hero-content p {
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
        }
        
        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12);
        }
        
        .program-image {
            height: 200px;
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
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        
        .program-content-area {
            padding: 20px;
            text-align: center;
        }
        
        .program-content-area h3 {
            font-size: 1.4rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }
        
        .target-participants {
            text-align: left;
            margin-top: 10px;
        }
        
        .target-participants h6 {
            font-size: 0.9rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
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
            margin-bottom: 6px;
            color: #666;
            font-size: 0.85rem;
            line-height: 1.3;
        }
        
        .participants-list li::before {
            content: '•';
            color: #03682A;
            margin-right: 8px;
            margin-top: 2px;
            font-size: 0.9rem;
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
            
            .vrc-hero-content h1 {
                font-size: 2.2rem;
            }
            
            .section-title {
                font-size: 1.8rem;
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
            
            .vrc-hero-content h1 {
                font-size: 2.8rem;
            }
            
            .section-title {
                font-size: 2.2rem;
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
                min-width: 280px;
                max-width: 320px;
            }
        }

        /* Large devices */
        @media (min-width: 992px) {
            .program-cards-row {
                gap: 25px;
            }
            
            .program-card {
                max-width: 350px;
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
    <section class="vrc-hero">
        <div class="vrc-hero-content">
            <h1>Vocational Rehabilitation Center</h1>
            <div class="vrc-hero-accent"></div>
            <p>Inclusive training for PWD and Non-PWD individuals</p>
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
                    The Vocational Rehabilitation Center (VRC) program provides comprehensive vocational training in barista skills, nail spa services, and massage therapy. Our program is inclusive for persons with disabilities (PWDs), vulnerable women, and community members, helping them achieve independence through practical skills development, job placement, and ongoing support.
                </p>
                <p class="section-text slide-in-right">
                    Our dedicated team of professionals works closely with each participant to ensure they receive the support and resources they need to succeed. We focus on empowering individuals with marketable skills that enable them to find sustainable employment or start their own small businesses.
                </p>
            </div>
        </div>
    </section>

    <!-- Training Programs Section -->
    <section class="training-programs-section">
        <div class="container">
            <h2 class="section-title fade-in">Training Programs</h2>
            <div class="section-accent fade-in"></div>
            
            <div class="program-cards-row">
                <!-- Barista Training -->
                <div class="program-card stagger-animation stagger-1">
                    <div class="program-image">
                        <img src="assets/images/vrc-barista.jpg" alt="Barista Training">
                        <div class="program-duration">178 hours</div>
                    </div>
                    <div class="program-content-area">
                        <h3>Barista</h3>
                        <div class="target-participants">
                            <h6>Target Participants:</h6>
                            <ul class="participants-list">
                                <li>Persons with Disabilities and their female guardians (Deaf and with Developmental disabilities are prioritized)</li>
                                <li>18-45 years old</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Massage Therapy -->
                <div class="program-card stagger-animation stagger-2">
                    <div class="program-image">
                        <img src="assets/images/vrc-massage spa final.jpg" alt="Massage Therapy">
                        <div class="program-duration">120 hours</div>
                    </div>
                    <div class="program-content-area">
                        <h3>Massage</h3>
                        <div class="target-participants">
                            <h6>Target Participants:</h6>
                            <ul class="participants-list">
                                <li>Persons with Disabilities and their female guardians (with Visual Impairment are prioritized)</li>
                                <li>18-45 years old</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Nail Care Services -->
                <div class="program-card stagger-animation stagger-3">
                    <div class="program-image">
                        <img src="assets/images/vrc-nail spa final.jpg" alt="Nail Care Services">
                        <div class="program-duration">186 hours</div>
                    </div>
                    <div class="program-content-area">
                        <h3>Nail Care Services</h3>
                        <div class="target-participants">
                            <h6>Target Participants:</h6>
                            <ul class="participants-list">
                                <li>Persons with Disabilities and their female guardians (Orthopedic and Deaf are prioritized)</li>
                                <li>18-45 years old</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="info-section">
        <div class="container">
            <div class="cta-section">
                <div class="cta-box scale-in">
                    <h3>Ready to Get Started?</h3>
                    <p>Enroll in our VRC program today to start your journey toward vocational rehabilitation and independence.</p>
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
            <p class="gallery-subtitle slide-in-left">View our training facilities and see our students in action</p>
            
            <div class="gallery-carousel scale-in">
                <div class="carousel-nav">
                    <button class="nav-button nav-prev"><i class="fas fa-chevron-left"></i></button>
                    <button class="nav-button nav-next"><i class="fas fa-chevron-right"></i></button>
                </div>
                
                <div class="carousel-container">
                    <div class="carousel-track" id="carouselTrack">
                        <div class="carousel-item">
                            <img src="assets/images/vrc-barista.jpg" alt="Barista Training">
                            <div class="carousel-item-overlay">
                                <h4>Barista Training</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/vrc-massage spa.jpg" alt="Massage Therapy">
                            <div class="carousel-item-overlay">
                                <h4>Massage Therapy</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/vrc-nail spa.jpg" alt="Nail Care Services">
                            <div class="carousel-item-overlay">
                                <h4>Nail Care Services</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/vrc-nail spa 1.jpg" alt="Student Group">
                            <div class="carousel-item-overlay">
                                <h4>Training Session</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/vrc-training program.jpg" alt="Training Session">
                            <div class="carousel-item-overlay">
                                <h4>Training Session</h4>
                            </div>
                        </div>
                        
                        <div class="carousel-item">
                            <img src="assets/images/vrc-trainiing program 1.jpg" alt="Graduation Ceremony">
                            <div class="carousel-item-overlay">
                                <h4>Training Session</h4>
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