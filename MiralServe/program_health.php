<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health & Nutrition Support | Phil Miral Welfare Paglaum Center</title>
    
    <!-- Fav Icon -->
    <link rel="icon" type="image/png" href="../MiralServe/assets/images/logo.png">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Style Css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- CloudFare Ni Sya -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Swiper JS CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.css">

    <style>
        /* Custom styles for Health & Nutrition Support page */
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        /* Hero Section */
        .health-hero {
            background-image: url('assets/images/program_livelihood3.jpg');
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

        .health-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .health-hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .health-hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
        }

        .health-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 25px;
        }

        .health-hero p {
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
        .health-about {
            padding: 100px 0;
            text-align: center;
        }

        .health-about-title {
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

        .health-about-subtitle {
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

        .program-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .program-item {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .program-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .program-image {
            height: 200px;
            position: relative;
            overflow: hidden;
        }

        .program-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .program-item:hover .program-image img {
            transform: scale(1.1);
        }

        .program-icon {
            position: absolute;
            bottom: -25px;
            right: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #2e8b57;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .program-content {
            padding: 30px 25px 25px;
        }

        .program-content h3 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .program-content p {
            color: #666;
            line-height: 1.7;
        }

        /* Photo Gallery Section */
        .gallery-section {
            padding: 100px 0;
            background-color: #fff;
            text-align: center;
        }

        .gallery-title {
            font-size: 3rem;
            color: #1a1a1a;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .gallery-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 30px;
        }

        .gallery-subtitle {
            font-size: 1.2rem;
            color: #666;
            line-height: 1.7;
            max-width: 800px;
            margin: 0 auto 60px;
        }

        /* Photo Card Carousel Styles */
        .swiper {
            width: 100%;
            padding-bottom: 50px;
        }

        .photo-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 350px;
            position: relative;
        }

        .photo-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .photo-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .photo-card:hover img {
            transform: scale(1.1);
        }

        .photo-card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 20px;
            background: linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0));
            color: white;
            text-align: left;
        }

        .photo-card-overlay h3 {
            font-size: 1.5rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        /* Swiper Navigation Buttons */
        .swiper-button-next,
        .swiper-button-prev {
            color: #2e8b57;
            width: 50px;
            height: 50px;
            background-color: white;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            background-color: #2e8b57;
            color: white;
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 20px;
            font-weight: bold;
        }

        /* Swiper Pagination */
        .swiper-pagination-bullet {
            width: 12px;
            height: 12px;
            background-color: #2e8b57;
            opacity: 0.5;
        }

        .swiper-pagination-bullet-active {
            opacity: 1;
            transform: scale(1.2);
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

            .program-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .health-hero h1 {
                font-size: 3rem;
            }

            .health-hero p {
                font-size: 1.1rem;
            }

            .health-about-title,
            .programs-title,
            .gallery-title {
                font-size: 2.5rem;
            }

            .about-text h3 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .program-grid {
                grid-template-columns: 1fr;
            }

            .health-hero h1 {
                font-size: 2.5rem;
            }

            .health-about-title,
            .programs-title,
            .gallery-title {
                font-size: 2rem;
            }

            .about-text h3 {
                font-size: 1.5rem;
            }

            .swiper-button-next,
            .swiper-button-prev {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar from header.php -->
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="health-hero">
        <div class="health-hero-content">
            <h1>Health & Nutrition Support</h1>
            <div class="health-accent"></div>
            <p>Providing essential nutrition and healthcare support for families in need</p>
        </div>
        
        <!-- Fixed and centered scroll down indicator -->
        <div class="scroll-down-container">
            <div class="scroll-down-text">SCROLL DOWN</div>
            <div class="scroll-down-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- About Our Health & Nutrition Program -->
    <section id="about" class="health-about">
        <h2 class="health-about-title fade-in">Our Health & Nutrition Programs</h2>
        <div class="about-accent fade-in delay-1"></div>
        <p class="health-about-subtitle fade-in delay-2">We provide essential nutrition and health support to enhance the wellbeing of vulnerable families and individuals in our community.</p>
        
        <div class="about-content">
            <div class="about-image slide-in-left">
                <img src="assets/images/program_livelihood1.jpg" alt="Health & Nutrition Support">
            </div>
            <div class="about-text slide-in-right">
                <span class="about-tag">Our Mission</span>
                <h3>Supporting Health & Nutrition</h3>
                <p class="highlight-text">Our initiatives focus on providing essential nutritional support including milk, rice, and biscuits as well as access to basic medical care for those in need.</p>
                <p>We believe that good health and proper nutrition are foundational to a thriving community. Our programs aim to address immediate nutritional needs while also supporting long-term health through medicine support and livelihood initiatives.</p>
                <p>By ensuring access to essential food items and basic healthcare, we help community members maintain their health and wellbeing, allowing them to focus on other aspects of their lives such as education and livelihood development.</p>
            </div>
        </div>
    </section>

    <!-- Programs Grid Section -->
    <section class="programs-section">
        <div class="container">
            <h2 class="programs-title fade-in">Our Support Programs</h2>
            <div class="programs-accent fade-in delay-1"></div>
            <p class="programs-subtitle fade-in delay-2">Explore our range of health and nutrition support initiatives designed to promote community wellbeing.</p>
            
            <div class="program-grid">
                <!-- Program 1: Milk Distribution -->
                <div class="program-item slide-up">
                    <div class="program-image">
                        <img src="assets/images/program_livelihood.jpg" alt="Milk Distribution">
                        <div class="program-icon">
                            <i class="fas fa-baby-carriage"></i>
                        </div>
                    </div>
                    <div class="program-content">
                        <h3>Milk Distribution</h3>
                        <p>Regular distribution of milk to support the nutritional needs of infants, children, and pregnant women, promoting healthy growth and development.</p>
                    </div>
                </div>
                
                <!-- Program 2: Rice Distribution -->
                <div class="program-item slide-up delay-1">
                    <div class="program-image">
                        <img src="assets/images/biscuit distribution.jpg" alt="Rice Distribution">
                        <div class="program-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                    </div>
                    <div class="program-content">
                        <h3>Rice Distribution</h3>
                        <p>Provision of rice to families experiencing food insecurity, ensuring access to this staple food for adequate daily nutrition and energy.</p>
                    </div>
                </div>
                
                <!-- Program 3: Biscuit Distribution -->
                <div class="program-item slide-up delay-2">
                    <div class="program-image">
                        <img src="assets/images/rice distribution.jpg" alt="Biscuit Distribution">
                        <div class="program-icon">
                            <i class="fas fa-cookie"></i>
                        </div>
                    </div>
                    <div class="program-content">
                        <h3>Biscuit Distribution</h3>
                        <p>Distribution of nutritious biscuits especially for children and the elderly, providing ready-to-eat supplementary nutrition and energy.</p>
                    </div>
                </div>
             
    </section>

    
    <!-- Footer from footer.php -->
    <?php include 'footer.php'; ?>

    <!-- Swiper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.js"></script>
    
    <script>
        // Initialize Swiper
        const gallerySwiper = new Swiper('.gallery-swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            centeredSlides: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            effect: 'coverflow',
            coverflowEffect: {
                rotate: 0,
                stretch: 0,
                depth: 100,
                modifier: 1,
                slideShadows: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            },
        });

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

