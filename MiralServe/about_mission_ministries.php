<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mission Ministry | Phil Miral Welfare Paglaum Center</title>
    
    <!-- Fav Icon -->
    <link rel="icon" type="image/png" href="../MiralServe/assets/images/logo.png">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Style Css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- CloudFare Ni Sya -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Custom styles for Mission Ministry page - matching Who We Are and Our History */
        .ministry-hero {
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

        .ministry-hero-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .ministry-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        .ministry-hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 800px;
            padding: 0 20px;
        }

        .ministry-hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
            line-height: 1.2;
        }

        .ministry-hero-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 25px;
        }

        .ministry-hero-subtitle {
            font-size: 1.3rem;
            line-height: 1.6;
            color: white;
        }

        /* Fixed and centered scroll down indicator - matching other pages */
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

        /* Churches Section - Styled like Who We Are and Our History */
        .churches-section {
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

        .churches-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .church-card {
            width: 350px;
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            border: 1px solid #f0f0f0;
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
        }
        
        .church-card.show {
            opacity: 1;
            transform: translateY(0);
        }
        
        .church-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        
        .church-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .church-card:hover .church-image {
            transform: scale(1.05);
        }
        
        .church-content {
            padding: 25px;
        }
        
        .church-name {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #333;
            font-weight: 600;
        }
                
        .church-desc {
            color: #666;
            line-height: 1.7;
            margin-bottom: 25px;
            font-size: 1.05rem;
        }
        
        /* Facebook button - primary action */
        .fb-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 15px;
            background-color: #2e8b57;
            color: white;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(46, 139, 87, 0.2);
        }
        
        .fb-button i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .fb-button:hover {
            background-color: #256e44;
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(46, 139, 87, 0.3);
        }

        /* Impact section - matching Who We Are and Our History */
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
            .churches-container {
                flex-direction: column;
                align-items: center;
            }
            
            .church-card {
                width: 100%;
                max-width: 450px;
            }
        }

        @media (max-width: 768px) {
            .ministry-hero-title {
                font-size: 3rem;
            }
            
            .ministry-hero-subtitle {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2.2rem;
            }

            .church-name {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 480px) {
            .ministry-hero-title {
                font-size: 2.2rem;
            }
            
            .ministry-hero-subtitle {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.8rem;
            }
            
            .church-name {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar from header.php -->
    <?php include 'header.php'; ?>

    <!-- Hero Section - Matching Who We Are and Our History -->
    <section class="ministry-hero">
        <img src="assets/images/mission ackground.png" alt="Mission Ministry" class="ministry-hero-image">
        
        <div class="ministry-hero-content">
            <h1 class="ministry-hero-title">Our Mission<br>Ministry</h1>
            <div class="ministry-hero-accent"></div>
            <p class="ministry-hero-subtitle">Serving communities and sharing God's love through our network of churches across Cebu</p>
        </div>
        
        <!-- Scroll down indicator - Matching Who We Are and Our History -->
        <div class="scroll-down-container">
            <span class="scroll-down-text">SCROLL DOWN</span>
            <div class="scroll-down-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- Churches Section -->
    <section class="churches-section" id="churches-section">
        <h2 class="section-title">Our Churches</h2>
        <div class="section-accent"></div>
        <p class="section-subtitle">Through our network of three vibrant churches, we are committed to serving the community, sharing the gospel, and fostering spiritual growth. Each of our churches has a unique mission and focus area, yet all are united in their dedication to spreading love and compassion.</p>
        <br>
        <br>
        <div class="churches-container">
            <!-- Cebu Calvary Church -->
            <div class="church-card">
                <img src="assets/images/calvarychurch.jpg" alt="Cebu Calvary Church" class="church-image">
                <div class="church-content">
                    <h3 class="church-name">Calvary Church</h3>
                    <p class="church-desc">
                        Located in Cordova , Cebu 
                    </p>
                    <a href="https://www.facebook.com/calvary.church.2024" class="fb-button">
                        <i class="fab fa-facebook-f"></i> Follow us on Facebook
                    </a>
                </div>
            </div>
            
            <!-- Cebu Soojung Church -->
            <div class="church-card">
                <img src="assets/images/soojung church.jpg" alt="Cebu Soojung Church" class="church-image">
                <div class="church-content">
                    <h3 class="church-name">Cebu Soojung Church</h3>
                    <p class="church-desc">
                        Located in  Cebu 
                    </p>
                    <a href="https://www.facebook.com/profile.php?id=100086410327217" class="fb-button">
                        <i class="fab fa-facebook-f"></i> Follow us on Facebook
                    </a>
                </div>
            </div>
            
            <!-- Ludo Church -->
            <div class="church-card">
                <img src="assets/images/sungdong Church.jpg" alt="Ludo Church" class="church-image">
                <div class="church-content">
                    <h3 class="church-name">Cebu Sungdong Church</h3>
                    <p class="church-desc">
                        Located in Argao, Cebu
                    </p>
                    <a href="https://www.facebook.com/profile.php?id=61556006296194" class="fb-button">
                        <i class="fab fa-facebook-f"></i> Follow us on Facebook
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Join Us Section - Using impact-section style from Who We Are and Our History -->
    <section class="impact-section">
        <div class="container">
            <div class="impact-bottom">
                <div class="impact-cta">
                    <h3>Join Our Community</h3>
                    <p>We invite you to be a part of our mission to serve and share God's love in Cebu. Whether you're looking for a church home or interested in supporting our community work, we'd love to connect with you.</p>
                    <a href="contact.php" class="impact-button">Contact Us Today <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer from footer.php -->
    <?php include 'footer.php'; ?>

    <script>
        // Scroll down button
        document.querySelector('.scroll-down-container').addEventListener('click', function() {
            document.getElementById('churches-section').scrollIntoView({
                behavior: 'smooth'
            });
        });
        
        // Timeline animation on scroll with staggered effect
        function isInViewport(element) {
            const rect = element.getBoundingClientRect();
            return (
                rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.75 &&
                rect.bottom >= 0
            );
        }
        
        function handleScroll() {
            // Animate church cards with staggered effect
            const cards = document.querySelectorAll('.church-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    if (isInViewport(card)) {
                        card.classList.add('show');
                    }
                }, index * 150);
            });
            
            // Animate CTA
            const ctaElements = document.querySelectorAll('.impact-cta');
            ctaElements.forEach(element => {
                if (isInViewport(element)) {
                    element.classList.add('show');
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