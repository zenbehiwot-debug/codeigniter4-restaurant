<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<style>
    /* ---------------- HERO SLIDER ---------------- */
    .hero-slider {
        position: relative;
        width: 100%;
        height: 100vh;
        overflow: hidden;
    }
    .slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 1.5s ease-in-out;
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .slide.active { opacity: 1; }
    .slide::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.6);
    }
    .slide-content {
        position: relative;
        z-index: 2;
        padding: 20px;
        animation: slideUp 1.2s ease-out;
        color: white;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .slide h1 { font-size: 5rem; font-weight: 800; margin-bottom: 20px; letter-spacing: 2px; text-shadow: 0 0 20px rgba(255, 215, 0, 0.5); }
    .slide p { font-size: 1.8rem; font-weight: 300; margin-bottom: 30px; }
    
    /* ---------------- GLOWING BUTTON ---------------- */
    .btn-shine {
        background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
        border: none;
        padding: 18px 50px;
        font-size: 1.2rem;
        font-weight: 700;
        border-radius: 50px;
        color: #1a1a2e;
        box-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    .btn-shine:hover {
        transform: scale(1.08);
        box-shadow: 0 0 40px rgba(255, 215, 0, 0.9);
        color: #1a1a2e;
    }

    /* ---------------- SLIDER DOTS ---------------- */
    .slider-dots {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 15px;
    }
    .dot {
        width: 14px;
        height: 14px;
        border: 2px solid white;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .dot.active {
        background: #ffd700;
        border-color: #ffd700;
        box-shadow: 0 0 15px #ffd700;
    }

    /* ---------------- SECTION 1: THE ART OF DINING ---------------- */
    .section-art-dining {
        padding: 80px 0;
        background: linear-gradient(rgba(15, 15, 15, 0.85), rgba(15, 15, 15, 0.85)), 
                    url('https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-attachment: fixed;
    }
    .section-art-dining h2 { color: #ffd700; text-align: center; font-size: 3rem; font-weight: 700; margin-bottom: 50px; }
    .dining-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 40px 20px;
        text-align: center;
        transition: all 0.4s ease;
        color: white;
    }
    .dining-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 15px 40px rgba(255, 215, 0, 0.15);
        border-color: #ffd700;
    }
    .dining-icon { font-size: 4rem; margin-bottom: 20px; color: #ffd700; }
    .dining-card h4 { color: #ffd700; font-weight: 600; }
    .dining-card p { color: #ccc; font-style: italic; }

    /* ---------------- SECTION 2: OUR HISTORY ---------------- */
    .section-history {
        padding: 80px 0;
        background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), 
                    url('https://images.unsplash.com/photo-1556910103-1c02745a30bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-attachment: fixed;
    }
    .section-history h2 { color: #ffd700; text-align: center; font-size: 3rem; font-weight: 700; margin-bottom: 50px; }
    .timeline-item {
        display: flex;
        align-items: center;
        gap: 30px;
        margin-bottom: 40px;
        padding: 20px;
        border-left: 4px solid #ffd700;
        background: rgba(255,255,255,0.03);
        border-radius: 12px;
    }
    .timeline-year { font-size: 2.5rem; font-weight: 800; color: #ffd700; min-width: 120px; }
    .timeline-text { font-size: 1.2rem; color: #ddd; }

    /* ---------------- SECTION 3: CHEF'S SPECIAL ---------------- */
    .section-chef {
        padding: 80px 0;
        background: linear-gradient(180deg, #1a1a2e 0%, #0f0f0f 100%);
    }
    .section-chef h2 { color: #ffd700; text-align: center; font-size: 3rem; font-weight: 700; margin-bottom: 50px; }
    .chef-card {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        height: 400px;
        transition: all 0.4s ease;
    }
    .chef-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .chef-card:hover img { transform: scale(1.1); }
    .chef-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 30px;
        background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
        color: white;
    }
    .chef-overlay h5 { color: #ffd700; font-weight: 700; margin: 0; }
    .chef-overlay p { margin: 5px 0 0 0; font-size: 0.9rem; color: #ccc; }

    /* ---------------- SECTION 4: GUEST TESTIMONIALS ---------------- */
    .section-testimonials {
        padding: 80px 0;
        background: #0f0f0f;
    }
    .section-testimonials h2 { color: #ffd700; text-align: center; font-size: 3rem; font-weight: 700; margin-bottom: 50px; }
    .testimonial-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        transition: 0.3s ease;
    }
    .testimonial-card:hover { border-color: #ffd700; transform: scale(1.02); }
    .testimonial-card i { color: #ffd700; font-size: 2rem; margin-bottom: 15px; }
    .testimonial-card p { font-style: italic; color: #ddd; font-size: 1.1rem; }
    .testimonial-card h6 { color: #ffd700; margin-top: 15px; font-weight: 600; }

    /* ---------------- SECTION 5: RESERVATION ---------------- */
    .section-reservation {
        padding: 80px 0;
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-attachment: fixed;
        background-size: cover;
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 40px;
        color: white;
    }
    .glass-card input, .glass-card select {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 12px;
        padding: 12px 16px;
    }
    .glass-card input:focus, .glass-card select:focus {
        border-color: #ffd700;
        box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
        background: rgba(255, 255, 255, 0.15);
    }

    @media (max-width: 768px) {
        .slide h1 { font-size: 2.5rem; }
        .slide p { font-size: 1.2rem; }
        .btn-shine { padding: 14px 30px; font-size: 1rem; }
        .timeline-item { flex-direction: column; text-align: center; border-left: none; border-top: 4px solid #ffd700; padding-top: 20px; }
        .timeline-year { min-width: auto; }
    }
</style>

<!-- ========== HERO SLIDER ========== -->
<div class="hero-slider" id="heroSlider">
    
    <!-- Slide 1 -->
    <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        <div class="slide-content">
            <h1 class="glow-text">Welcome to <span style="color:#ffd700;">Restaurant</span></h1>
            <p>Where every meal tells a story.</p>
            <a href="/login" class="btn-shine"><i class="fas fa-sign-in-alt me-2"></i> Login</a>
        </div>
    </div>

    <!-- Slide 2 -->
    <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        <div class="slide-content">
            <h1 class="glow-text">Taste the <span style="color:#ffd700;">Excellence</span></h1>
            <p>Fresh ingredients, masterfully prepared.</p>
            <a href="/login" class="btn-shine"><i class="fas fa-sign-in-alt me-2"></i> Login</a>
        </div>
    </div>

    <!-- Slide 3 -->
    <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        <div class="slide-content">
            <h1 class="glow-text">Dine with <span style="color:#ffd700;">Elegance</span></h1>
            <p>Perfect ambiance, unforgettable flavors.</p>
            <a href="/login" class="btn-shine"><i class="fas fa-sign-in-alt me-2"></i> Login</a>
        </div>
    </div>

    <!-- Slide 4 -->
    <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1600891964592-f7b3c8e30cd1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        <div class="slide-content">
            <h1 class="glow-text">Savor the <span style="color:#ffd700;">Moment</span></h1>
            <p>Good food, good company, good memories.</p>
            <a href="/login" class="btn-shine"><i class="fas fa-sign-in-alt me-2"></i> Login</a>
        </div>
    </div>

    <!-- Dots -->
    <div class="slider-dots" id="sliderDots">
        <span class="dot active" onclick="goToSlide(0)"></span>
        <span class="dot" onclick="goToSlide(1)"></span>
        <span class="dot" onclick="goToSlide(2)"></span>
        <span class="dot" onclick="goToSlide(3)"></span>
    </div>
</div>

<!-- ========== SECTION 1: THE ART OF DINING ========== -->
<section class="section-art-dining">
    <div class="container">
        <h2>The Art of Dining</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="dining-card">
                    <div class="dining-icon"><i class="fas fa-clock"></i></div>
                    <h4>Where Time Stands Still</h4>
                    <p>"Every moment at our table is a pause in the rush of life. We serve not just food, but an experience worth savoring."</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dining-card">
                    <div class="dining-icon"><i class="fas fa-leaf"></i></div>
                    <h4>Nature's Finest Palette</h4>
                    <p>"We paint our plates with the colors of nature. Every ingredient is handpicked from the earth to your table."</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dining-card">
                    <div class="dining-icon"><i class="fas fa-star"></i></div>
                    <h4>A Symphony of Flavors</h4>
                    <p>"Each dish is a composition — a perfect harmony of spices, textures, and aromas that lingers in your memory."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SECTION 2: OUR HISTORY ========== -->
<section class="section-history">
    <div class="container">
        <h2>Our Story</h2>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="timeline-item">
                    <div class="timeline-year">2015</div>
                    <div class="timeline-text">
                        <strong>The Dream Begins</strong><br>
                        A small kitchen with a big dream. Our founder, Chef Alexander, started with a single stove and a passion for perfecting classic recipes.
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2018</div>
                    <div class="timeline-text">
                        <strong>A New Home</strong><br>
                        We moved into our first official restaurant space. With 20 seats and a menu of 15 dishes, we began serving our local community.
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2021</div>
                    <div class="timeline-text">
                        <strong>Rising Star</strong><br>
                        Our dedication paid off. We were featured in the city's "Top 10 Best New Restaurants" and grew a loyal family of regulars.
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2024</div>
                    <div class="timeline-text">
                        <strong>Today & Beyond</strong><br>
                        We are proud to serve you with over 50 signature dishes, a team of 20 passionate chefs, and a legacy of love for food.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SECTION 3: CHEF'S SPECIAL ========== -->
<section class="section-chef">
    <div class="container">
        <h2>Chef's Special</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="chef-card">
                    <img src="https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Dish 1">
                    <div class="chef-overlay">
                        <h5>Grilled Salmon with Herbs</h5>
                        <p>Fresh Atlantic salmon, served with a delicate herb glaze.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="chef-card">
                    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Dish 2">
                    <div class="chef-overlay">
                        <h5>Classic Beef Wellington</h5>
                        <p>Juicy beef fillet wrapped in flaky puff pastry and mushroom duxelles.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="chef-card">
                    <img src="https://images.unsplash.com/photo-1579631542720-3a87824fff86?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Dish 3">
                    <div class="chef-overlay">
                        <h5>Tiramisu Deluxe</h5>
                        <p>A rich Italian dessert with coffee-soaked sponge and mascarpone cream.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SECTION 4: GUEST TESTIMONIALS ========== -->
<section class="section-testimonials">
    <div class="container">
        <h2>What Our Guests Say</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card">
                    <i class="fas fa-quote-left"></i>
                    <p>"The best dining experience I've ever had. The flavors were incredible and the service was top-notch!"</p>
                    <h6>— Sarah M.</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <i class="fas fa-quote-left"></i>
                    <p>"I brought my family here for a celebration, and we were all blown away. This place is truly a gem."</p>
                    <h6>— James T.</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <i class="fas fa-quote-left"></i>
                    <p>"From the ambiance to the food, everything was perfect. I can't wait to come back."</p>
                    <h6>— Emily R.</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SECTION 5: RESERVATION ========== -->
<section class="section-reservation">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass-card text-center">
                    <h2 class="glow-text" style="font-size:2.5rem; margin-bottom:20px;">Reserve Your Table</h2>
                    <p class="mb-4" style="font-size:1.2rem;">Experience fine dining at its best. Book your table today.</p>
                    <form action="/reserve" method="POST">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="customer_name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="col-md-6">
                                <input type="date" name="reservation_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <select name="guests" class="form-select">
                                    <option value="1">1 Guest</option>
                                    <option value="2">2 Guests</option>
                                    <option value="3">3 Guests</option>
                                    <option value="4">4+ Guests</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-shine w-100">Reserve Now</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== JAVASCRIPT ========== -->
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    let slideInterval;

    function goToSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
        resetTimer();
    }

    function nextSlide() {
        let next = (currentSlide + 1) % slides.length;
        goToSlide(next);
    }

    function resetTimer() {
        clearInterval(slideInterval);
        slideInterval = setInterval(nextSlide, 5000);
    }

    // Start the slider
    resetTimer();
</script>

<?= $this->endSection() ?>