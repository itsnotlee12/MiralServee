
<?php include 'header.php'; ?>

    <!--HOME PAGE  -->
  <!-- Hero Section with Video Background -->
<section class="hero-video">
    <!-- Video Backgrounds -->
    <video class="video-background visible" id="video1" autoplay loop muted playsinline>
            <source src="../MiralServe/assets/images/HeroVideo.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <!-- Overlay -->
    <div class="overlay"></div>
    
    <!-- Hero Content -->
    <div class="hero-content">
        <h1>Hope with your support</h1>
        <h2>We plant Hope</h2>
        <p>Explore the programs that make a difference in our communities, from educational initiatives to sustainable health support.</p>
        <a href="program_education.php" class="explore-btn">
            Explore More
            <i class="fas fa-arrow-down"></i>
        </a>
    </div>

</section>

    

<!-- Mission Section - Modern Design -->
<div class="mission-section">
    <div class="container">
        <div class="mission-content">
            <div class="mission-media">
                <div class="mission-image">
                    <img src="assets/images/HomeBackground.jpg" alt="Community Impact">
                    <div class="image-accent"></div>
                </div>
            </div>
            
            <div class="mission-details">
    
                <h2 class="section-title">Empowering Lives Through Inclusive Opportunities</h2>
                
                <div class="mission-summary">
                    <p>At Phil Miral Welfare Paglaum Center, we believe in creating inclusive communities.</p>
                </div>
                
                <div class="mission-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Community Integration</h4>
                            <p>Building inclusive environments where everyone belongs</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Educational Support</h4>
                            <p>Providing learning opportunities for sustainable growth</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Employment Access</h4>
                            <p>Creating pathways to meaningful work and independence</p>
                        </div>
                    </div>
                </div>
                
                <a href="about_who_we_are.php" class="btn-primary">Learn More About Our Mission <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<script>
    // Mission Section Animation Effects
document.addEventListener('DOMContentLoaded', function() {
    // Initialize mission section animations
    initMissionAnimations();
    
    // Initialize hover effects
    initMissionHoverEffects();
});

// Animate mission section elements when they come into view
function initMissionAnimations() {
    const missionSection = document.querySelector('.mission-section');
    if (!missionSection) return;
    
    const options = {
        threshold: 0.2,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Add visible class to the section
                entry.target.classList.add('section-visible');
                
                // Get animation elements
                const missionImage = entry.target.querySelector('.mission-image');
                const floatingElement = entry.target.querySelector('.floating-element');
                const highlightTag = entry.target.querySelector('.highlight-tag');
                const sectionTitle = entry.target.querySelector('.section-title');
                const missionSummary = entry.target.querySelector('.mission-summary');
                const featureItems = entry.target.querySelectorAll('.feature-item');
                const actionButton = entry.target.querySelector('.btn-primary');
                
                // Animate elements with delay
                if (missionImage) {
                    setTimeout(() => {
                        missionImage.classList.add('animated');
                    }, 200);
                }
                
                if (floatingElement) {
                    setTimeout(() => {
                        floatingElement.classList.add('animated');
                    }, 400);
                }
                
                if (highlightTag) {
                    setTimeout(() => {
                        highlightTag.classList.add('animated');
                    }, 600);
                }
                
                if (sectionTitle) {
                    setTimeout(() => {
                        sectionTitle.classList.add('animated');
                    }, 800);
                }
                
                if (missionSummary) {
                    setTimeout(() => {
                        missionSummary.classList.add('animated');
                    }, 1000);
                }
                
                // Animate feature items one by one
                if (featureItems.length) {
                    featureItems.forEach((item, index) => {
                        setTimeout(() => {
                            item.classList.add('animated');
                        }, 1200 + (index * 200));
                    });
                }
                
                if (actionButton) {
                    setTimeout(() => {
                        actionButton.classList.add('animated');
                    }, 1800);
                }
                
                // Stop observing after animation
                observer.unobserve(entry.target);
            }
        });
    }, options);
    
    // Start observing the section
    observer.observe(missionSection);
    
    // Add animation classes to elements
    missionSection.classList.add('section-hidden');
    
    const animatedElements = [
        '.mission-image',
        '.floating-element',
        '.highlight-tag',
        '.section-title',
        '.mission-summary',
        '.feature-item',
        '.btn-primary'
    ];
    
    animatedElements.forEach(selector => {
        const elements = missionSection.querySelectorAll(selector);
        elements.forEach(el => {
            el.classList.add('element-hidden');
        });
    });
}

// Add interactive hover effects
function initMissionHoverEffects() {
    // 3D tilt effect for mission image
    const missionImage = document.querySelector('.mission-image');
    if (missionImage) {
        missionImage.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 20;
            const rotateY = (centerX - x) / 20;
            
            this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });
        
        missionImage.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0)';
        });
    }
    
    // Interactive feature items
    const featureItems = document.querySelectorAll('.feature-item');
    featureItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            // Highlight current item
            this.classList.add('feature-active');
            
            // Dim other items
            featureItems.forEach(otherItem => {
                if (otherItem !== this) {
                    otherItem.classList.add('feature-inactive');
                }
            });
        });
        
        item.addEventListener('mouseleave', function() {
            // Remove all special classes
            this.classList.remove('feature-active');
            featureItems.forEach(otherItem => {
                otherItem.classList.remove('feature-inactive');
            });
        });
    });
    
    // Button effect
    const actionButton = document.querySelector('.btn-primary');
    if (actionButton) {
        actionButton.addEventListener('mouseenter', function(e) {
            // Create ripple effect
            const ripple = document.createElement('span');
            ripple.classList.add('btn-ripple');
            this.appendChild(ripple);
            
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    }
}
</script>


<!-- Programs Section with Infinite Loop Carousel -->
<div class="programs-section">
    <div class="container">
        <div class="section-header modern-header">
            <h2 class="section-title">Our Programs</h2>
            <div class="title-accent"></div>
            <p class="section-subtitle">We run diverse programs designed to empower individuals and strengthen communities.</p>
        </div>
        
        <div class="program-carousel-wrapper">
            <div class="carousel-container">
                <div class="program-carousel" id="programCarousel">
                    <div class="program-card">
                        <div class="program-card-img">
                            <img src="assets/images/program_Barista4.jpg" alt="Employment Opportunities">
                            <div class="card-overlay"></div>
                        </div>
                        <div class="program-card-content">
                            <div class="card-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <h3>Employment Opportunities</h3>
                            <a href="program_vrc.php" class="program-link">Learn More <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                    
                    <div class="program-card">
                        <div class="program-card-img">
                            <img src="assets/images/program_Tutorial2.jpg" alt="Free Tutorial Classes">
                            <div class="card-overlay"></div>
                        </div>
                        <div class="program-card-content">
                            <div class="card-icon">
                                <i class="fas fa-book-reader"></i>
                            </div>
                            <h3>Free Tutorial Classes</h3>
                            <a href="program_education.php" class="program-link">Learn More <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                    
                    <div class="program-card">
                        <div class="program-card-img">
                            <img src="assets/images/School Supplies.jpg" alt="Scholarship Programs">
                            <div class="card-overlay"></div>
                        </div>
                        <div class="program-card-content">
                            <div class="card-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3>Scholarship Programs</h3>
                            <a href="program_education.php" class="program-link">Learn More <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                    
                    <div class="program-card">
                        <div class="program-card-img">
                            <img src="assets/images/program_Education.jpg" alt="Sex Education & Health">
                            <div class="card-overlay"></div>
                        </div>
                        <div class="program-card-content">
                            <div class="card-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h3>Sex Education & Health</h3>
                            <a href="program_education.php" class="program-link">Learn More <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                    
                    <div class="program-card">
                        <div class="program-card-img">
                            <img src="assets/images/outing filed trip.jpg" alt="Community Building">
                            <div class="card-overlay"></div>
                        </div>
                        <div class="program-card-content">
                            <div class="card-icon">
                                <i class="fas fa-hands-helping"></i>
                            </div>
                            <h3>Community Building</h3>
                            <a href="program_recreational.php" class="program-link">Learn More <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                    
                    <div class="program-card">
                        <div class="program-card-img">
                            <img src="assets/images/program_Reading.jpg" alt="Reading Programs">
                            <div class="card-overlay"></div>
                        </div>
                        <div class="program-card-content">
                            <div class="card-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <h3>Reading Book</h3>
                            <a href="program_education.php" class="program-link">Learn More <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                    
                    <!-- Duplicate cards for continuous loop effect -->
                    <div class="program-card clone">
                        <div class="program-card-img">
                            <img src="assets/images/vrc-employment.jpg" alt="Employment Opportunities">
                            <div class="card-overlay"></div>
                        </div>
                        <div class="program-card-content">
                            <div class="card-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <h3>Employment Opportunities</h3>
                            <a href="program_vrc.php" class="program-link">Learn More <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                    
                    <div class="program-card clone">
                        <div class="program-card-img">
                            <img src="assets/images/program_Tutorial1.jpg" alt="Free Tutorial Classes">
                            <div class="card-overlay"></div>
                        </div>
                        <div class="program-card-content">
                            <div class="card-icon">
                                <i class="fas fa-book-reader"></i>
                            </div>
                            <h3>Free Tutorial Classes</h3>
                            <a href="program_education.php" class="program-link">Learn More <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                    
                    <div class="program-card clone">
                        <div class="program-card-img">
                            <img src="assets/images/School Supplies.jpg" alt="Scholarship Programs">
                            <div class="card-overlay"></div>
                        </div>
                        <div class="program-card-content">
                            <div class="card-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3>Scholarship Programs</h3>
                            <a href="program_education.php" class="program-link">Learn More <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Smooth Infinite Loop Draggable Carousel
document.addEventListener('DOMContentLoaded', function() {
    // Get carousel elements
    const carousel = document.getElementById('programCarousel');
    if (!carousel) return;
    
    // Variables for dragging functionality
    let isDragging = false;
    let startPosition = 0;
    let currentTranslate = 0;
    let previousTranslate = 0;
    let animationID = 0;
    
    // Card and carousel variables
    const cards = carousel.querySelectorAll('.program-card');
    const cardWidth = 340; // Card width + gap
    const originalCards = carousel.querySelectorAll('.program-card:not(.clone)').length;
    const carouselWidth = cardWidth * originalCards;
    
    // Auto scroll variables
    let autoScrollInterval;
    let autoScrollSpeed = 0.5; // Pixels per frame - slower for smoother movement
    let isAutoScrolling = true;
    
    // Initialize carousel
    function initCarousel() {
        // Ensure we have enough cards for smooth looping
        ensureEnoughCards();
        
        // Add event listeners with optimized handlers
        carousel.addEventListener('mousedown', dragStart, { passive: true });
        carousel.addEventListener('touchstart', dragStart, { passive: true });
        
        // Use document for move and end events for better tracking
        document.addEventListener('mouseup', dragEnd);
        document.addEventListener('touchend', dragEnd);
        document.addEventListener('mousemove', drag, { passive: false });
        document.addEventListener('touchmove', drag, { passive: false });
        
        // Start auto-scrolling
        startAutoScroll();
        
        // Handle hover states
        carousel.addEventListener('mouseenter', () => {
            isAutoScrolling = false;
            cancelAnimationFrame(autoScrollInterval);
        });
        
        carousel.addEventListener('mouseleave', () => {
            if (!isDragging) {
                isAutoScrolling = true;
                startAutoScroll();
            }
        });
    }
    
    // Ensure we have enough cards for smooth looping
    function ensureEnoughCards() {
        // This function doesn't manipulate the DOM directly
        // It just verifies we have enough clone cards
    }
    
    // Optimized auto scroll function
    function startAutoScroll() {
        if (!isAutoScrolling) return;
        cancelAnimationFrame(autoScrollInterval);
        
        const scroll = () => {
            if (!isAutoScrolling || isDragging) {
                cancelAnimationFrame(autoScrollInterval);
                return;
            }
            
            // Get current transform matrix
            const style = window.getComputedStyle(carousel);
            const matrix = new DOMMatrix(style.transform);
            let currentPosition = matrix.m41; // Get the X translation
            
            // Move carousel by small amount each frame
            currentPosition -= autoScrollSpeed;
            
            // Check if we need to loop back for continuous effect
            if (Math.abs(currentPosition) >= carouselWidth) {
                // Reset position to create seamless loop
                currentPosition = currentPosition % carouselWidth;
            }
            
            // Use transform3d for hardware acceleration
            carousel.style.transform = `translate3d(${currentPosition}px, 0, 0)`;
            currentTranslate = currentPosition;
            previousTranslate = currentPosition;
            
            // Continue animation loop
            autoScrollInterval = requestAnimationFrame(scroll);
        };
        
        // Start the animation loop
        autoScrollInterval = requestAnimationFrame(scroll);
    }
    
    // Optimized drag start event
    function dragStart(event) {
        isDragging = true;
        
        // Stop auto scroll during drag
        isAutoScrolling = false;
        cancelAnimationFrame(autoScrollInterval);
        
        // Get starting position of mouse or touch
        startPosition = getPositionX(event);
        
        // Get current transform without computing style each time
        const style = window.getComputedStyle(carousel);
        const matrix = new DOMMatrix(style.transform);
        previousTranslate = matrix.m41;
        
        // Stop any animation
        cancelAnimationFrame(animationID);
        
        // Use hardware-accelerated transform during dragging
        carousel.style.transition = 'none';
        carousel.style.cursor = 'grabbing';
    }
    
    // Optimized dragging event with smoother tracking
    function drag(event) {
        if (!isDragging) return;
        
        // Prevent default to avoid page scrolling on mobile
        if (event.cancelable) {
            event.preventDefault();
        }
        
        const currentPosition = getPositionX(event);
        const moveDistance = currentPosition - startPosition;
        
        // Apply resistance at edges for more natural feel
        const dragOffset = moveDistance * 0.8;
        
        // Apply the transform with hardware acceleration
        currentTranslate = previousTranslate + dragOffset;
        carousel.style.transform = `translate3d(${currentTranslate}px, 0, 0)`;
        
        // Handle loop boundaries smoothly
        if (Math.abs(moveDistance) > 5) {
            requestAnimationFrame(() => {
                handleLoopBoundaries();
            });
        }
    }
    
    // Handle loop boundaries without visual glitches
    function handleLoopBoundaries() {
        // If we've scrolled beyond the first item
        if (currentTranslate > 0) {
            // Move to the opposite end smoothly
            const adjustment = currentTranslate - (currentTranslate % carouselWidth);
            previousTranslate = previousTranslate - carouselWidth - adjustment;
            currentTranslate = previousTranslate;
            
            // Instantly move without animation
            carousel.style.transition = 'none';
            carousel.style.transform = `translate3d(${currentTranslate}px, 0, 0)`;
            
            // Force browser to recognize the change
            void carousel.offsetWidth;
            startPosition = getPositionX({ type: 'adjusted', touches: [{ clientX: startPosition }] });
        }
        // If we've scrolled beyond the last item
        else if (Math.abs(currentTranslate) > carouselWidth) {
            // Move to the beginning smoothly
            const adjustment = currentTranslate % carouselWidth;
            previousTranslate = adjustment;
            currentTranslate = previousTranslate;
            
            // Instantly move without animation
            carousel.style.transition = 'none';
            carousel.style.transform = `translate3d(${currentTranslate}px, 0, 0)`;
            
            // Force browser to recognize the change
            void carousel.offsetWidth;
            startPosition = getPositionX({ type: 'adjusted', touches: [{ clientX: startPosition }] });
        }
    }
    
    // Optimized drag end event with smoother transition
    function dragEnd(event) {
        if (!isDragging) return;
        isDragging = false;
        
        // Calculate momentum based on movement speed
        const dragEndTime = new Date().getTime();
        const moveAmount = currentTranslate - previousTranslate;
        
        // Apply momentum for natural feel
        const momentum = moveAmount * 0.3;
        
        // Smooth transition to resting position
        carousel.style.transition = 'transform 0.5s cubic-bezier(0.23, 1, 0.32, 1)';
        
        // Calculate snap position - nearest card
        let snapPosition = Math.round(currentTranslate / cardWidth) * cardWidth;
        
        // Apply momentum to snap position
        snapPosition += momentum;
        
        // Snap to nearest card position
        carousel.style.transform = `translate3d(${snapPosition}px, 0, 0)`;
        currentTranslate = snapPosition;
        previousTranslate = snapPosition;
        
        // Reset transition after animation completes
        setTimeout(() => {
            carousel.style.transition = 'none';
            handleLoopBoundaries();
            
            // Resume auto-scroll
            setTimeout(() => {
                if (!carousel.matches(':hover')) {
                    isAutoScrolling = true;
                    startAutoScroll();
                }
            }, 1000);
        }, 500);
        
        carousel.style.cursor = 'grab';
    }
    
    // Get position from event with better touch support
    function getPositionX(event) {
        // Handle both mouse and touch events reliably
        return event.type.includes('mouse') ? 
               event.clientX : 
               (event.touches && event.touches[0] ? event.touches[0].clientX : 0);
    }
    
    // Handle window resize for responsiveness
    window.addEventListener('resize', () => {
        // Pause and recalculate card width
        isAutoScrolling = false;
        cancelAnimationFrame(autoScrollInterval);
        
        // Adjust current position proportionally
        handleLoopBoundaries();
        
        // Resume auto-scroll after resizing is complete
        setTimeout(() => {
            if (!carousel.matches(':hover') && !isDragging) {
                isAutoScrolling = true;
                startAutoScroll();
            }
        }, 200);
    });
    
    // Initialize carousel with slight delay to ensure DOM is ready
    setTimeout(initCarousel, 100);
});
</script>

<!-- Impact Section - Modern Design with White Background -->
<div class="impact-section">
    <div class="container">
        <div class="section-header impact-header">
            <h2 class="section-title">Our Impact</h2>
            <div class="title-accent"></div>
            <p class="section-subtitle">Together, we're creating meaningful change in communities across the Philippines.</p>
        </div>
        
        <div class="impact-grid">
            <div class="impact-visual">
                <div class="impact-image-container">
                    <img src="../MiralServe/assets/images/history 4.jpg" alt="Community Impact" class="main-impact-image">
                    <div class="impact-image-accent"></div>
                </div>
                
                <div class="impact-highlight">
                    <div class="highlight-content">
                        <span class="highlight-label">Our Reach</span>
                        <h3>Transforming Lives in Cordova</h3>
                        <p>We've expanded our programs to reach communities throughout Cebu Cordova.</p>
                    </div>
                    <div class="highlight-icon">
                        <i class="fas fa-globe-asia"></i>
                    </div>
                </div>
            </div>
            
            <div class="impact-stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-value="50+">0</div>
                        <div class="stat-label">PWDs Employed</div>
                    </div>
                    <svg class="progress-ring" viewBox="0 0 120 120">
                        <circle class="progress-ring-circle" r="54" cx="60" cy="60" stroke-width="6" fill="transparent"/>
                    </svg>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-value="450+">0</div>
                        <div class="stat-label">Students Tutored</div>
                    </div>
                    <svg class="progress-ring" viewBox="0 0 120 120">
                        <circle class="progress-ring-circle" r="54" cx="60" cy="60" stroke-width="6" fill="transparent"/>
                    </svg>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-value="600+">0</div>
                        <div class="stat-label">Scholarship</div>
                    </div>
                    <svg class="progress-ring" viewBox="0 0 120 120">
                        <circle class="progress-ring-circle" r="54" cx="60" cy="60" stroke-width="6" fill="transparent"/>
                    </svg>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-value="20+">0</div>
                        <div class="stat-label">Community Partners</div>
                    </div>
                    <svg class="progress-ring" viewBox="0 0 120 120">
                        <circle class="progress-ring-circle" r="54" cx="60" cy="60" stroke-width="6" fill="transparent"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="impact-bottom">
            <div class="impact-cta">
                <h3>Join Our Mission</h3>
                <p>Help us make a lasting difference in communities across the Philippines.</p>
                <a href="contact.php" class="impact-button">Get Involved <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<script>
    // Impact Section - Statistics Counting Animation
document.addEventListener('DOMContentLoaded', function() {
    // Initialize impact section animations
    initImpactSection();
});

function initImpactSection() {
    // Get all stat elements
    const statElements = document.querySelectorAll('.stat-number');
    const statCards = document.querySelectorAll('.stat-card');
    const progressRings = document.querySelectorAll('.progress-ring-circle');
    
    if (!statElements.length) return;
    
    // Function to check if an element is in viewport
    function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.8 &&
            rect.bottom >= 0
        );
    }
    
    // Function to animate counting
    function animateCounter(element, startValue, endValue, duration) {
        let startTime = null;
        const step = timestamp => {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            
            // Use easing function for smoother animation
            const easeOutQuad = t => t * (2 - t);
            const easedProgress = easeOutQuad(progress);
            
            const currentValue = Math.floor(startValue + (endValue - startValue) * easedProgress);
            
            // Format with commas if needed
            element.textContent = currentValue.toLocaleString() + (element.textContent.includes('+') ? '+' : '');
            
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                // Ensure final value is exactly the target
                element.textContent = endValue.toLocaleString() + (element.textContent.includes('+') ? '+' : '');
                element.classList.add('animated');
            }
        };
        
        window.requestAnimationFrame(step);
    }
    
    // Function to animate progress ring
    function animateProgressRing(ring) {
        if (!ring) return;
        
        const radius = ring.r.baseVal.value;
        const circumference = 2 * Math.PI * radius;
        
        // Set up the circle
        ring.style.strokeDasharray = `${circumference} ${circumference}`;
        ring.style.strokeDashoffset = circumference;
        
        // Animate the circle
        setTimeout(() => {
            ring.style.transition = 'stroke-dashoffset 2s ease-out';
            ring.style.strokeDashoffset = '0';
        }, 100);
    }
    
    // Observer for stats animation
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const card = entry.target;
                const statElement = card.querySelector('.stat-number');
                const progressRing = card.querySelector('.progress-ring-circle');
                
                if (statElement) {
                    const finalValue = parseInt(statElement.getAttribute('data-value'));
                    if (!isNaN(finalValue)) {
                        // Start from zero and count up
                        animateCounter(statElement, 0, finalValue, 2000);
                        
                        // Animate the progress ring
                        animateProgressRing(progressRing);
                    }
                }
                
                // Stop observing after animation
                observer.unobserve(card);
            }
        });
    }, {
        threshold: 0.5
    });
    
    // Start observing each stat card
    statCards.forEach(card => {
        observer.observe(card);
    });
    
    // Add hover effect to trigger animation again
    statCards.forEach((card, index) => {
        card.addEventListener('mouseenter', function() {
            const statElement = this.querySelector('.stat-number');
            const progressRing = this.querySelector('.progress-ring-circle');
            
            if (statElement && !this.classList.contains('hovered')) {
                this.classList.add('hovered');
                
                const finalValue = parseInt(statElement.getAttribute('data-value'));
                if (!isNaN(finalValue)) {
                    // Get current value (might be already animated)
                    let currentText = statElement.textContent;
                    let currentValue = parseInt(currentText.replace(/,/g, '').replace(/\+/g, ''));
                    
                    if (isNaN(currentValue)) currentValue = 0;
                    
                    // Animate from current to final value
                    animateCounter(statElement, currentValue, finalValue, 1000);
                    
                    // Reset and reanimate progress ring
                    if (progressRing) {
                        const radius = progressRing.r.baseVal.value;
                        const circumference = 2 * Math.PI * radius;
                        
                        progressRing.style.transition = 'none';
                        progressRing.style.strokeDashoffset = circumference;
                        
                        setTimeout(() => {
                            progressRing.style.transition = 'stroke-dashoffset 1s ease-out';
                            progressRing.style.strokeDashoffset = '0';
                        }, 50);
                    }
                }
            }
        });
        
        card.addEventListener('mouseleave', function() {
            this.classList.remove('hovered');
        });
    });
    
    // Add scroll animation to impact section elements
    const impactElements = document.querySelectorAll('.impact-image-container, .impact-highlight, .impact-cta');
    
    impactElements.forEach(element => {
        element.classList.add('animate-on-scroll');
    });
    
    const scrollObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                scrollObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.3
    });
    
    impactElements.forEach(element => {
        scrollObserver.observe(element);
    });
    
    // Add extra animation when interacting with the image
    const impactImage = document.querySelector('.impact-image-container');
    if (impactImage) {
        impactImage.addEventListener('mouseenter', function() {
            this.classList.add('active');
        });
        
        impactImage.addEventListener('mouseleave', function() {
            this.classList.remove('active');
        });
        
        // Add a 3D tilt effect
        impactImage.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const xPercent = x / rect.width;
            const yPercent = y / rect.height;
            
            const maxRotate = 5; // Maximum rotation in degrees
            const rotateY = (xPercent - 0.5) * maxRotate;
            const rotateX = (0.5 - yPercent) * maxRotate;
            
            this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });
        
        impactImage.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateY(5deg)';
        });
    }
}
</script>


    
<?php include 'footer.php'; ?>
    