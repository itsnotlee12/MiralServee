<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our History | Phil Miral Welfare Paglaum Center</title>
    
    <!-- Fav Icon -->
    <link rel="icon" type="image/png" href="../MiralServe/assets/images/logo.png">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Style Css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- CloudFare Ni Sya -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Custom styles for Our History page */
        .history-hero {
            position: relative;
            height: 100vh;
            width: 100%;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .history-hero-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .history-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        .history-hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 800px;
            padding: 0 20px;
        }

        .history-hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
            line-height: 1.2;
        }

        .history-hero-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 25px;
        }

        .history-hero-subtitle {
            font-size: 1.3rem;
            line-height: 1.6;
            color: white;
        }

        /* Fixed and centered scroll down indicator - matching screenshot */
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

        /* Timeline Section - Matching your designs */
        .timeline-section {
            padding: 100px 0;
            background-color: white;
        }

        .section-title {
            text-align: center;
            font-size: 2.8rem;
            margin-bottom: 20px;
            color: #333;
            font-weight: 700;
        }

        .section-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 30px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            line-height: 1.7;
            max-width: 800px;
            margin: 0 auto 60px;
        }

        .timeline {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background: linear-gradient(to bottom, #2e8b57, #3da275);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
            border-radius: 3px;
        }
        
        .timeline-item {
            padding: 10px 40px;
            position: relative;
            width: 50%;
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
        }
        
        .timeline-item.show {
            opacity: 1;
            transform: translateY(0);
        }
        
        .timeline-item:nth-child(odd) {
            left: 0;
        }
        
        .timeline-item:nth-child(even) {
            left: 50%;
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            width: 25px;
            height: 25px;
            background-color: white;
            border: 4px solid #2e8b57;
            top: 20px;
            border-radius: 50%;
            z-index: 1;
        }
        
        .timeline-item:nth-child(odd)::after {
            right: -17px;
        }
        
        .timeline-item:nth-child(even)::after {
            left: -17px;
        }
        
        .timeline-card {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            border: 1px solid #f0f0f0;
        }
        
        .timeline-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        
        .timeline-card-img {
            width: 100%;
            height: 200px;
            border-radius: 10px;
            object-fit: cover;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .timeline-year {
            font-size: 2rem;
            color: #2e8b57;
            margin-bottom: 15px;
            font-weight: 700;
        }
        
        .timeline-title {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #333;
            font-weight: 600;
        }
        
        .timeline-desc {
            color: #666;
            line-height: 1.7;
            font-size: 1.05rem;
        }

        /* Impact section from Who We Are page */
        .impact-section {
            padding: 80px 0;
            background-color: #f9f9f9;
        }

        .impact-bottom {
            text-align: center;
            padding-top: 20px;
        }

        .impact-cta {
            background-color: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            border: 1px solid #f0f0f0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            max-width: 700px;
            margin: 0 auto;
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .impact-cta.show {
            opacity: 1;
            transform: translateY(0);
        }

        .impact-cta:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .impact-cta h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .impact-cta p {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .impact-button {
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

        .impact-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(46, 139, 87, 0.3);
            background-color: #256e44;
        }

        .impact-button i {
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .impact-button:hover i {
            transform: translateX(5px);
        }

        /* Responsive styles */
        @media (max-width: 992px) {
            .timeline::after {
                left: 31px;
            }
            
            .timeline-item {
                width: 100%;
                padding-left: 70px;
                padding-right: 25px;
            }
            
            .timeline-item:nth-child(even) {
                left: 0;
            }
            
            .timeline-item::after {
                left: 15px;
            }
            
            .timeline-item:nth-child(odd)::after {
                right: auto;
                left: 15px;
            }
        }

        @media (max-width: 768px) {
            .history-hero-title {
                font-size: 3rem;
            }
            
            .history-hero-subtitle {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2.2rem;
            }

            .timeline-card {
                padding: 25px;
            }
        }

        @media (max-width: 480px) {
            .history-hero-title {
                font-size: 2.2rem;
            }
            
            .history-hero-subtitle {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.8rem;
            }
            
            .timeline-card {
                padding: 20px;
            }
            
            .timeline-year {
                font-size: 1.8rem;
            }
            
            .timeline-title {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar from header.php -->
    <?php include 'header.php'; ?>

    <!-- Hero Section - Exactly matching the Who We Are page (no button) -->
    <section class="history-hero">
        <img src="assets/images/Our Journey Background.png" alt="Our History" class="history-hero-image">
        
        <div class="history-hero-content">
            <h1 class="history-hero-title">Our Journey<br>Through The<br>Years</h1>
            <div class="history-hero-accent"></div>
            <p class="history-hero-subtitle">Celebrating our years of innovation, growth, and success with a commitment to excellence and community service</p>
        </div>
        
        <!-- Scroll down indicator - Exactly matching the Who We Are page -->
        <div class="scroll-down-container">
            <span class="scroll-down-text">SCROLL DOWN</span>
            <div class="scroll-down-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="timeline-section" id="timeline-section">
        <h2 class="section-title">Our Journey</h2>
        <div class="section-accent"></div>
        <p class="section-subtitle">From our humble beginnings to where we are today, each milestone represents our commitment to creating lasting impacts in our communities.</p>
        
        <div class="timeline">
            <!-- 2010 -->
            <div class="timeline-item">
                <div class="timeline-card">
                    <img src="../MiralServe/assets/images/history 1.jpg" alt="2010 Milestone" class="timeline-card-img">
                    <h3 class="timeline-year">2010</h3>
                    <h4 class="timeline-title">Where It All Began</h4>
                    <p class="timeline-desc">Founded with a vision to transform lives. Our small team of dedicated individuals set out on a mission to create inclusive communities and opportunities for all.</p>
                </div>
            </div>
            
            <!-- 2013 -->
            <div class="timeline-item">
                <div class="timeline-card">
                    <img src="../MiralServe/assets/images/history 2.jpg" alt="2013 Milestone" class="timeline-card-img">
                    <h3 class="timeline-year">2013</h3>
                    <h4 class="timeline-title">First Community Programs</h4>
                    <p class="timeline-desc">Launched our first educational and vocational training programs that would become the foundation of our work. Reached over 100 individuals in our local community.</p>
                </div>
            </div>
            
            <!-- 2015 -->
            <div class="timeline-item">
                <div class="timeline-card">
                    <img src="../MiralServe/assets/images/history 3.jpg" alt="2015 Milestone" class="timeline-card-img">
                    <h3 class="timeline-year">2015</h3>
                    <h4 class="timeline-title">Expanding Our Reach</h4>
                    <p class="timeline-desc">Opened our second center and began serving communities throughout the region. Our innovative approach gained recognition from local government and partner organizations.</p>
                </div>
            </div>
            
            <!-- 2017 -->
            <div class="timeline-item">
                <div class="timeline-card">
                    <img src="../MiralServe/assets/images/history 4.jpg" alt="2017 Milestone" class="timeline-card-img">
                    <h3 class="timeline-year">2017</h3>
                    <h4 class="timeline-title">Scholarship Initiative</h4>
                    <p class="timeline-desc">Established our scholarship program, providing educational opportunities for disadvantaged youth. Celebrated our first graduates who went on to higher education and meaningful employment.</p>
                </div>
            </div>
            
            <!-- 2020 -->
            <div class="timeline-item">
                <div class="timeline-card">
                    <img src="../MiralServe/assets/images/history 5.jpg" alt="2020 Milestone" class="timeline-card-img">
                    <h3 class="timeline-year">2020</h3>
                    <h4 class="timeline-title">Pandemic Response</h4>
                    <p class="timeline-desc">Successfully adapted our programs to meet community needs during challenging times. Launched our health education initiative and emergency support services for vulnerable families.</p>
                </div>
            </div>
            
            <!-- 2023 -->
            <div class="timeline-item">
                <div class="timeline-card">
                    <img src="../MiralServe/assets/images/history 8.jpg" alt="2023 Milestone" class="timeline-card-img">
                    <h3 class="timeline-year">2023</h3>
                    <h4 class="timeline-title">A Decade of Impact</h4>
                    <p class="timeline-desc">Celebrating our achievements with over 1,000 lives transformed through our programs and a network of community partners helping us create sustainable change across the Philippines.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action - Using existing style -->
    <section class="impact-section">
        <div class="container">
            <div class="impact-bottom">
                <div class="impact-cta">
                    <h3>Be Part of Our Story</h3>
                    <p>Join us as we continue to write the next chapters of our journey. Together, we can create lasting change in our communities.</p>
                    <a href="contact.php" class="impact-button">Get Involved <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer from footer.php -->
    <?php include 'footer.php'; ?>

    <script>
        // Scroll down button
        document.querySelector('.scroll-down-container').addEventListener('click', function() {
            document.getElementById('timeline-section').scrollIntoView({
                behavior: 'smooth'
            });
        });
        
        // Timeline animation on scroll
        function isInViewport(element) {
            const rect = element.getBoundingClientRect();
            return (
                rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.75 &&
                rect.bottom >= 0
            );
        }
        
        function handleScroll() {
            const items = document.querySelectorAll('.timeline-item, .impact-cta');
            items.forEach(item => {
                if (isInViewport(item)) {
                    item.classList.add('show');
                }
            });
        }
        
        // Initial check on load
        window.addEventListener('load', handleScroll);
        
        // Check on scroll
        window.addEventListener('scroll', handleScroll);
    </script>
</body>
</html>