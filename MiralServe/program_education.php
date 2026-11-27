<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education Support | Phil Miral Welfare Paglaum Center</title>
    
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
        /* Custom styles for Education Support page */
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        /* Hero Section */
        .education-hero {
            background-image: url('assets/images/reading\ book\ final.jpg');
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

        .education-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .education-hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .education-hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
        }

        .education-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 25px;
        }

        .education-hero p {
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
        .education-about {
            padding: 100px 0;
            text-align: center;
        }

        .education-about-title {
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

        .education-about-subtitle {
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
            .education-hero h1 {
                font-size: 3rem;
            }

            .education-hero p {
                font-size: 1.1rem;
            }

            .education-about-title,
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

            .education-hero h1 {
                font-size: 2.5rem;
            }

            .education-about-title,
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
    <section class="education-hero">
        <div class="education-hero-content">
            <h1>Education Support</h1>
            <div class="education-accent"></div>
            <p>Empowering futures through accessible and quality education for every child</p>
        </div>
        
        <!-- Fixed and centered scroll down indicator -->
        <div class="scroll-down-container">
            <div class="scroll-down-text">SCROLL DOWN</div>
            <div class="scroll-down-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- About Our Education Program -->
    <section id="about" class="education-about">
        <h2 class="education-about-title fade-in">Our Educational Programs</h2>
        <div class="about-accent fade-in delay-1"></div>
        <p class="education-about-subtitle fade-in delay-2">We offer a comprehensive range of educational programs designed to support children's development and empower communities.</p>
        
        <div class="about-content">
            <div class="about-image slide-in-left">
                <img src="assets/images/program_Tutorial2.jpg" alt="Education Support">
            </div>
            <div class="about-text slide-in-right">
                <span class="about-tag">Our Mission</span>
                <h3>Holistic Educational Support</h3>
                <p class="highlight-text">We provide free tutorial classes, reading materials, music education, awareness seminars, and school supplies to create well-rounded educational opportunities for all children.</p>
                <p>Our educational initiatives focus on academic support, creative development, life skills, awareness, and practical assistance to ensure that every child has the resources and knowledge they need to thrive. We believe in addressing the whole child's needs through diverse programs that support their growth and development.</p>
                <p>By combining direct educational support with awareness programs and parent education, we create a comprehensive approach that benefits not only children but entire families and communities.</p>
            </div>
        </div>
    </section>

    <!-- Programs Grid Section -->
    <section class="programs-section">
        <div class="container">
            <h2 class="programs-title fade-in">Our Support Programs</h2>
            <div class="programs-accent fade-in delay-1"></div>
            <p class="programs-subtitle fade-in delay-2">Explore our range of free educational programs designed to support holistic development.</p>
            
            <div class="program-grid">
                <!-- Program 1: Tutorial Classes -->
                <div class="program-item slide-up">
                    <div class="program-image">
                        <img src="assets/images/program_Tutorial.jpg" alt="Tutorial Classes">
                    
                    </div>
                    <div class="program-content">
                        <h3>Free Tutorial Classes</h3>
                        <p>Personalized academic support for kindergarten to grade 6 students in core subjects including mathematics and english.</p>
                    </div>
                </div>
                
                <!-- Program 2: Reading Books -->
                <div class="program-item slide-up delay-1">
                    <div class="program-image">
                        <img src="assets/images/program_Reading.jpg" alt="Reading Books">
                 
                    </div>
                    <div class="program-content">
                        <h3>Free Reading Books</h3>
                        <p>Access to age-appropriate books and reading materials to develop literacy skills and foster a love for reading in children of all ages.</p>
                    </div>
                </div>
                
                <!-- Program 3: Instrument Classes -->
                <div class="program-item slide-up delay-2">
                    <div class="program-image">
                        <img src="assets/images/free instrument class.jpg" alt="Instrument Classes">
                     
                    </div>
                    <div class="program-content">
                        <h3>Free Instrument Classes</h3>
                        <p>Musical instrument lessons to develop artistic talents, enhance cognitive skills.</p>
                    </div>
                </div>
                
                <!-- Program 4: Sex Education -->
                <div class="program-item slide-up">
                    <div class="program-image">
                        <img src="assets/images/program_Education.jpg" alt="Sex Education">
                      
                    </div>
                    <div class="program-content">
                        <h3>Sex Education</h3>
                        <p>Age-appropriate education on reproductive health, safety, and relationships to empower youth with essential knowledge for healthy development.</p>
                    </div>
                </div>
                
                <!-- Program 5: Children's Rights -->
                <div class="program-item slide-up delay-1">
                    <div class="program-image">
                        <img src="assets/images/chidren right seminar.jpg" alt="Children's Rights">
                      
                    </div>
                    <div class="program-content">
                        <h3>Children's Rights Seminars</h3>
                        <p>Educational workshops about children's rights, safety, and protection to create awareness and empower children to understand their rights.</p>
                    </div>
                </div>
                
                <!-- Program 6: Disability Awareness -->
                <div class="program-item slide-up delay-2">
                    <div class="program-image">
                        <img src="assets/images/program_Disability1.jpg" alt="Disability Awareness">
                
                    </div>
                    <div class="program-content">
                        <h3>Disability Awareness</h3>
                        <p>Programs promoting understanding, inclusion, and support for individuals with disabilities to build a more accepting and inclusive community.</p>
                    </div>
                </div>
                
                <!-- Program 7: Parents Education -->
                <div class="program-item slide-up">
                    <div class="program-image">
                        <img src="assets/images/paren education.jpg" alt="Parents Education">
                    
                    </div>
                    <div class="program-content">
                        <h3>Parents Education</h3>
                        <p>Workshops and resources for parents to enhance their ability to support their children's educational journey and overall development.</p>
                    </div>
                </div>
                
                <!-- Program 8: School Supplies -->
                <div class="program-item slide-up delay-1">
                    <div class="program-image">
                        <img src="assets/images/School Supplies.jpg" alt="School Supplies">

                    </div>
                    <div class="program-content">
                        <h3>School Supplies Support</h3>
                        <p>Provision of essential educational materials including notebooks, pens, backpacks, and other supplies to ensure all children have the tools for learning.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer from footer.php -->
    <?php include 'footer.php'; ?>

    <!-- Swiper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.js"></script>
    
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