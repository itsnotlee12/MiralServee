<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Phil Miral Welfare Paglaum Center</title>
    
    <!-- Fav Icon -->
    <link rel="icon" type="image/png" href="../MiralServe/assets/images/logo.png">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Style Css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- CloudFare Ni Sya -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Custom styles for Contact Us page */
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
            background-color: #f9f9f9;
        }
        
        /* Hero Section */
        .contact-hero {
            position: relative;
            height: 50vh;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .contact-hero-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
        }
        
        .contact-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7));
            z-index: 2;
        }
        
        .contact-hero-content {
            position: relative;
            z-index: 3;
            text-align: center;
            color: white;
            max-width: 900px;
            padding: 0 20px;
        }
        
        .contact-hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .contact-accent {
            width: 80px;
            height: 5px;
            background-color: #2e8b57;
            margin: 1.5rem auto;
        }
        
        .contact-hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 0;
        }
        
        /* Floating Contact Cards */
        .floating-cards-section {
            margin-top: -80px;
            position: relative;
            z-index: 10;
            padding-bottom: 80px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .floating-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }
        
        .contact-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
            flex: 1;
            min-width: 250px;
            max-width: 350px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .contact-card-icon {
            width: 70px;
            height: 70px;
            background-color: rgba(46, 139, 87, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #2e8b57;
            font-size: 1.8rem;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        .contact-card:hover .contact-card-icon {
            background-color: #2e8b57;
            color: white;
        }
        
        .contact-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: #333;
        }
        
        .contact-card p {
            color: #666;
            margin-bottom: 0;
        }
        
        .contact-card a {
            color: #2e8b57;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .contact-card a:hover {
            color: #1a6540;
        }
        
        /* Section Styles */
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
        }
        
        .section-accent {
            width: 80px;
            height: 5px;
            background-color: #2e8b57;
            margin: 0 auto 30px;
        }
        
        .section-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: #666;
            max-width: 700px;
            margin: 0 auto 60px;
        }
        
        /* Map Section */
        .map-section {
            padding: 80px 0;
            background-color: #fff;
        }
        
        .map-container-wrapper {
            width: 100%;
            height: 500px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
        }
        
        /* FAQ Section */
        .faq-section {
            padding: 80px 0;
            background-color: #f9f9f9;
        }
        
        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .accordion {
            margin-top: 50px;
        }
        
        .accordion-item {
            margin-bottom: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            background-color: white;
        }
        
        .accordion-header {
            background-color: #f9f9f9;
            padding: 0;
            margin: 0;
        }
        
        .accordion-button {
            width: 100%;
            padding: 20px 25px;
            text-align: left;
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            background-color: transparent;
            border: none;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s ease;
        }
        
        .accordion-button:hover {
            background-color: #f0f0f0;
        }
        
        .accordion-button:focus {
            outline: none;
        }
        
        .accordion-button::after {
            content: '+';
            font-size: 1.5rem;
            font-weight: 500;
            color: #2e8b57;
        }
        
        .accordion-button.active::after {
            content: '-';
        }
        
        .accordion-content {
            padding: 0 25px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }
        
        .accordion-content.active {
            padding: 25px;
            max-height: 500px;
        }
        
        .accordion-content p {
            margin: 0;
            color: #666;
        }
        
        /* Animation Classes */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1s ease, transform 1s ease;
        }
        
        .fade-in.active {
            opacity: 1;
            transform: translateY(0);
        }
        
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .contact-hero-title {
                font-size: 3rem;
            }
            
            .floating-cards {
                gap: 20px;
            }
            
            .contact-card {
                min-width: 200px;
            }
            
            .map-container-wrapper {
                height: 450px;
            }
        }
        
        @media (max-width: 768px) {
            .contact-hero-title {
                font-size: 2.5rem;
            }
            
            .contact-hero-subtitle {
                font-size: 1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .map-container-wrapper {
                height: 400px;
            }
        }
        
        @media (max-width: 576px) {
            .contact-hero-title {
                font-size: 2rem;
            }
            
            .floating-cards {
                flex-direction: column;
                align-items: center;
            }
            
            .contact-card {
                max-width: 100%;
                width: 100%;
            }
            
            .map-container-wrapper {
                height: 350px;
            }
            
            .accordion-button {
                font-size: 1rem;
                padding: 15px 20px;
            }
            
            .accordion-content.active {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar from header.php -->
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="contact-hero">
        <img src="assets/images/history2.jpg" alt="Contact Us" class="contact-hero-image">
        
        <div class="contact-hero-content">
            <h1 class="contact-hero-title">Contact Us</h1>
            <div class="contact-accent"></div>
            <p class="contact-hero-subtitle">We'd love to hear from you. Reach out to us using any of our contact channels.</p>
        </div>
    </section>

    <!-- Floating Contact Cards Section -->
    <section class="floating-cards-section">
        <div class="container">
            <div class="floating-cards">
                <!-- Card 1: Phone -->
                <div class="contact-card fade-in stagger-1">
                    <div class="contact-card-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3>Call Us</h3>
                    <p>Our friendly team is here to help.</p>
                    <p><a href="#">09123478061</a></p>
                </div>
                
                <!-- Card 2: Email -->
                <div class="contact-card fade-in stagger-2">
                    <div class="contact-card-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email Us</h3>
                    <p>Send us an email and we'll respond shortly.</p>
                    <p><a href="#">paglaumct@gmail.com</a></p>
                </div>
                
                <!-- Card 3: Visit -->
                <div class="contact-card fade-in stagger-3">
                    <div class="contact-card-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Visit Us</h3>
                    <p>Come say hello at our center.</p>
                    <p>Purok Paglaum , Cordova, Cebu , Philippines</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <h2 class="section-title fade-in">Find Us</h2>
            <div class="section-accent fade-in"></div>
            <p class="section-subtitle fade-in">Visit our center to learn more about our programs and services.</p>
            
            <div class="map-container-wrapper fade-in">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d981.4810300468712!2d123.95246086342387!3d10.267697743245886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a99a41dd45da75%3A0x4667e96516e84592!2sPaglaum%20Center%20And%20Calvary%20Church!5e0!3m2!1sen!2sph!4v1746852876531!5m2!1sen!2sph" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="map-container"></iframe>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2 class="section-title fade-in">Frequently Asked Questions</h2>
            <div class="section-accent fade-in"></div>
            <p class="section-subtitle fade-in">Find answers to common questions about contacting us and our services.</p>
            
            <div class="faq-container">
                <div class="accordion fade-in">
                    <!-- FAQ Item 1 -->
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button">What are your office hours?</button>
                        </h3>
                        <div class="accordion-content">
                            <p>Our office is open Monday through Saturday from 8:00 AM to 5:00 PM. We are closed on Sundays and major holidays. If you need assistance outside of these hours, you can send us an email, and we'll respond as soon as possible during our next business day.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 2 -->
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button">How long does it take to get a response?</button>
                        </h3>
                        <div class="accordion-content">
                            <p>We strive to respond to all inquiries within 24-48 business hours. For urgent matters, we recommend calling our office directly. If you've sent an email and haven't received a response within 2 business days, please check your spam folder or contact us through another channel.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 3 -->
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button">Can I visit the center without an appointment?</button>
                        </h3>
                        <div class="accordion-content">
                            <p>While walk-ins are welcome during our operating hours, we recommend scheduling an appointment to ensure that the appropriate staff member is available to assist you. This is especially important if you're interested in learning about specific programs or services. You can schedule an appointment by calling our office.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 4 -->
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button">How can I get involved as a volunteer?</button>
                        </h3>
                        <div class="accordion-content">
                            <p>We're always looking for dedicated volunteers to help with our various programs and initiatives. To get involved, you can email us directly at Our Fb page and email us paglaumct@gmail.com. Please include any specific skills or interests you have, as well as your availability. We'll get back to you with information about current volunteer opportunities.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 5 -->
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button">How can I make a donation to support your programs?</button>
                        </h3>
                        <div class="accordion-content">
                            <p>Thank you for your interest in supporting our work! You can make a donation through our website by visiting the "Donate" page, or by sending a check to our office address. We also accept in-kind donations of goods and services. For more information about donation options or to discuss larger contributions, please contact our development team at donations@philmiralwelfare.org.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer from footer.php -->
    <?php include 'footer.php'; ?>
    
    <script>
        // Accordion functionality
        document.addEventListener('DOMContentLoaded', function() {
            const accordionButtons = document.querySelectorAll('.accordion-button');
            
            accordionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Toggle active class for the button
                    this.classList.toggle('active');
                    
                    // Get the accordion content
                    const content = this.parentElement.nextElementSibling;
                    
                    // Toggle active class for content
                    content.classList.toggle('active');
                });
            });
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Scroll animations
        document.addEventListener('DOMContentLoaded', function() {
            // Get all elements that need to be animated
            const animatedElements = document.querySelectorAll('.fade-in');
            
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