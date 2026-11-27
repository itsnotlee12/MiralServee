<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Where We Work | Phil Miral Welfare Paglaum Center</title>
    
    <!-- Fav Icon -->
    <link rel="icon" type="image/png" href="../MiralServe/assets/images/logo.png">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Style Css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- CloudFare Ni Sya -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Custom styles for Where We Work page - matching other pages */
        .locations-hero {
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

        .locations-hero-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .locations-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        .locations-hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 800px;
            padding: 0 20px;
        }

        .locations-hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
            line-height: 1.2;
        }

        .locations-hero-accent {
            height: 5px;
            width: 80px;
            background-color: #2e8b57;
            margin: 0 auto 25px;
        }

        .locations-hero-subtitle {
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

        /* Locations Section - Matching other pages */
        .locations-section {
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

        .locations-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .location-card {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            margin-bottom: 50px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
            border: 1px solid #f0f0f0;
        }
        
        .location-card.show {
            opacity: 1;
            transform: translateY(0);
        }
        
        .location-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        
        .location-info {
            flex: 1;
            min-width: 300px;
            padding: 40px;
        }
        
        .location-map {
            flex: 1;
            min-width: 300px;
            height: 400px;
        }
        
        .location-name {
            font-size: 1.8rem;
            color: #2e8b57;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .location-address {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 25px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        
        .location-address i {
            color: #2e8b57;
            margin-top: 3px;
        }
        
        .location-desc {
            color: #666;
            line-height: 1.7;
            margin-bottom: 25px;
            font-size: 1.05rem;
        }
        
        .location-hours {
            margin-bottom: 25px;
        }
        
        .hours-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .hours-list {
            list-style: none;
        }
        
        .hours-list li {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #eee;
        }
        
        .hours-list li:last-child {
            border-bottom: none;
        }
        
        .day {
            color: #555;
        }
        
        .time {
            color: #2e8b57;
            font-weight: 500;
        }
        
        .contact-btn {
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
        
        .contact-btn:hover {
            background-color: #256e44;
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(46, 139, 87, 0.3);
        }
        
        .contact-btn i {
            margin-left: 10px;
            transition: transform 0.3s ease;
        }
        
        .contact-btn:hover i {
            transform: translateX(5px);
        }
        
        .map-container {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Impact section - from other pages */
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
            .location-card {
                flex-direction: column;
            }
            
            .location-map {
                order: -1;
                height: 350px;
            }
        }

        @media (max-width: 768px) {
            .locations-hero-title {
                font-size: 3rem;
            }
            
            .locations-hero-subtitle {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2.2rem;
            }

            .location-info {
                padding: 30px;
            }
            
            .location-name {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 480px) {
            .locations-hero-title {
                font-size: 2.2rem;
            }
            
            .locations-hero-subtitle {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.8rem;
            }
            
            .location-name {
                font-size: 1.4rem;
            }
            
            .location-address {
                font-size: 1rem;
            }
            
            .location-map {
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar from header.php -->
    <?php include 'header.php'; ?>

    <!-- Hero Section - Matching Who We Are and Our History -->
    <section class="locations-hero">
        <img src="assets/images/where we work background (2).png" alt="Where We Work" class="locations-hero-image">
        
        <div class="locations-hero-content">
            <h1 class="locations-hero-title">Where We<br>Work</h1>
            <div class="locations-hero-accent"></div>
            <p class="locations-hero-subtitle">Discover our mission locations where we serve communities with love and compassion</p>
        </div>
        
        <!-- Scroll down indicator - Matching other pages -->
        <div class="scroll-down-container">
            <span class="scroll-down-text">SCROLL DOWN</span>
            <div class="scroll-down-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- Locations Section -->
    <section class="locations-section" id="locations-section">
        <h2 class="section-title">Our Mission Locations</h2>
        <div class="section-accent"></div>
        <p class="section-subtitle">We are actively serving in multiple locations, bringing hope and transformation to communities in need.</p>
        
        <div class="locations-container">
            <!-- Paglaum Center, Ibabao Cordova -->
            <div class="location-card">
                <div class="location-info">
                    <h3 class="location-name">Paglaum Center</h3>
                    <div class="location-address">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Ibabao, Cordova, Cebu City, Philippines</span>
                    </div>
                    <p class="location-desc">
                        Our Paglaum Center in Ibabao, Cordova serves as a beacon of hope for the community. We provide educational programs, livelihood training, spiritual guidance, and community support services to families in the area.
                    </p>
                    <div class="location-hours">
                        <h4 class="hours-title">Service Hours</h4>
                        <ul class="hours-list">
                            <li><span class="day">Sunday</span> <span class="time">Closed</span></li>
                            <li><span class="day">Monday-Friday</span> <span class="time">9:00 AM - 6:00 PM</span></li>
                            <li><span class="day">Saturday</span> <span class="time">10:00 AM - 3:00 PM</span></li>
                        </ul>
                    </div>
                    <a href="contact.php" class="contact-btn">Contact This Location <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="location-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d981.4810300468712!2d123.95246086342387!3d10.267697743245886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a99a41dd45da75%3A0x4667e96516e84592!2sPaglaum%20Center%20And%20Calvary%20Church!5e0!3m2!1sen!2sph!4v1746852876531!5m2!1sen!2sph" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="map-container"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action - Using impact-section style from other pages -->
    <section class="impact-section">
        <div class="container">
            <div class="impact-bottom">
                <div class="impact-cta">
                    <h3>Visit Us Today</h3>
                    <p>We invite you to visit our locations and see firsthand the work we're doing in communities. Contact us to schedule a visit or learn more about our programs.</p>
                    <a href="contact.php" class="impact-button">Get In Touch <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer from footer.php -->
    <?php include 'footer.php'; ?>

    <script>
        // Scroll down button
        document.querySelector('.scroll-down-container').addEventListener('click', function() {
            document.getElementById('locations-section').scrollIntoView({
                behavior: 'smooth'
            });
        });
        
        // Location card and CTA animations on scroll
        function isInViewport(element) {
            const rect = element.getBoundingClientRect();
            return (
                rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.75 &&
                rect.bottom >= 0
            );
        }
        
        function handleScroll() {
            // Animate location cards
            const cards = document.querySelectorAll('.location-card');
            cards.forEach(card => {
                if (isInViewport(card)) {
                    card.classList.add('show');
                }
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