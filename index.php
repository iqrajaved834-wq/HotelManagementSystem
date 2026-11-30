<!DOCTYPE html>
<html>
<head>
    <title>Snow Breeze Hotel - Murree</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        /* HERO */
        .hero {
            background-image: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb');
            background-size: cover;
            background-position: center;
            height: 100vh;
            position: relative;
            color: white;
        }

        .overlay {
            background: rgba(0,0,0,0.5);
            position: absolute;
            top:0; left:0;
            width:100%; height:100%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            top: 50%;
            transform: translateY(-50%);
        }

        /* SECTION TITLES */
        .section-title {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .section-divider {
            width: 60px;
            height: 4px;
            background: #3498db;
            margin: 0 auto 40px auto;
            border-radius: 2px;
        }

        /* FEATURE CARDS */
        .feature-card {
            border: none;
            border-radius: 15px;
            padding: 30px 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        /* GALLERY */
        .gallery-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            transition: transform 0.3s;
        }

        .gallery-img:hover {
            transform: scale(1.05);
        }

        /* AREA SECTION */
        .area-section {
            background: #f8f9fa;
            padding: 80px 0;
        }

        .area-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        /* ROOMS SECTION */
        .room-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .room-card:hover {
            transform: translateY(-8px);
        }

        .room-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        /* TESTIMONIAL */
        .testimonial {
            background: #2c3e50;
            color: white;
            padding: 80px 0;
        }

        .testimonial-card {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 30px;
            margin: 10px;
        }

        /* NAVBAR */
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .nav-link {
            color: white !important;
            margin: 0 10px;
        }

        .navbar .btn-outline-light {
    background: rgba(255,255,255,0.9);
    color: #2c3e50 !important;
    border-radius: 20px;
    font-weight: 500;
}

.navbar .btn-outline-light:hover {
    background: white;
    color: black !important;
    transform: scale(1.05);
    transition: 0.3s;
}
        /* SMOOTH SCROLL */
        html {
            scroll-behavior: smooth;
        }
    </style>

</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container">
        <span class="navbar-brand">❄️ Snow Breeze Hotel</span>
        <div>
            <a href="#features" class="btn btn-outline-light btn-sm me-2">Features</a>
            <a href="#gallery" class="btn btn-outline-light btn-sm me-2">Gallery</a>
            <a href="#rooms" class="btn btn-outline-light btn-sm me-2">Rooms</a>
            <a href="#area" class="btn btn-outline-light btn-sm me-2">Area</a>
        </div>
    </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<div class="hero text-center">
    <div class="overlay"></div>
    <div class="container hero-content">
        <h1 class="display-3 fw-bold">Welcome to Snow Breeze Hotel</h1>
        <p class="lead fs-4 mt-3">Experience luxury in the heart of Murree, Pakistan</p>
        <div class="mt-4">
            <a href="viewroom.php" class="btn btn-primary btn-lg me-3">
                🛏️ Book Now
            </a>
            <a href="#features" class="btn btn-outline-light btn-lg">
                Explore ↓
            </a>
        </div>
    </div>
</div>

<!-- ===== FEATURES SECTION ===== -->
<section id="features" class="py-5 mt-4">
    <div class="container text-center">

        <h2 class="section-title">Why Choose Us?</h2>
        <div class="section-divider"></div>

        <div class="row">

            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">🛏️</div>
                    <h4>Luxury Rooms</h4>
                    <p class="text-muted">Comfortable, modern rooms with breathtaking views of Murree hills</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">🍽️</div>
                    <h4>Fine Dining</h4>
                    <p class="text-muted">Enjoy traditional Pakistani cuisine and international dishes</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">🌨️</div>
                    <h4>Snow Experience</h4>
                    <p class="text-muted">Wake up to fresh snowfall and enjoy winter activities</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">📶</div>
                    <h4>Free WiFi</h4>
                    <p class="text-muted">High speed internet throughout the hotel</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">🚗</div>
                    <h4>Free Parking</h4>
                    <p class="text-muted">Secure and spacious parking available 24/7</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">💆</div>
                    <h4>Spa & Wellness</h4>
                    <p class="text-muted">Relax with our premium spa and wellness services</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===== GALLERY SECTION ===== -->
<section id="gallery" class="py-5 bg-light">
    <div class="container text-center">

        <h2 class="section-title">Hotel Gallery</h2>
        <div class="section-divider"></div>

        <div class="row g-3">

            <!-- NATURE 1 -->
            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80"
                     class="gallery-img" alt="Murree Hills">
                <p class="mt-2 text-muted">Murree Hills</p>
            </div>

            <!-- NATURE 2 -->
            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1491555103944-7c647fd857e6?auto=format&fit=crop&w=600&q=80"
                     class="gallery-img" alt="Snow View">
                <p class="mt-2 text-muted">Snow Season</p>
            </div>

                <!-- DRAWING ROOM -->
         <div class="col-md-4">
          <img src="https://images.unsplash.com/photo-1567767292278-a4f21aa2d36e?auto=format&fit=crop&w=600&q=80"
           class="gallery-img" alt="Drawing Room">
             <p class="mt-2 text-muted">Drawing Room</p>
             </div>

            <!-- KITCHEN — no person -->
           <div class="col-md-4">
           <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=600&q=80"
            class="gallery-img" alt="Kitchen">
            <p class="mt-2 text-muted">Kitchen</p>
             </div>

            <!-- DINING ROOM -->
            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=600&q=80"
                     class="gallery-img" alt="Dining Room">
                <p class="mt-2 text-muted">Dining Room</p>
            </div>

            <!-- HOTEL EXTERIOR -->
            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1445019980597-93fa8acb246c?auto=format&fit=crop&w=600&q=80"
                     class="gallery-img" alt="Hotel Exterior">
                <p class="mt-2 text-muted">Hotel Exterior</p>
            </div>

        </div>
    </div>
</section>
<!-- ===== ROOMS SECTION ===== -->
<section id="rooms" class="py-5">
    <div class="container text-center">

        <h2 class="section-title">Our Rooms</h2>
        <div class="section-divider"></div>

        <div class="row">

            <!-- SINGLE ROOM -->
            <div class="col-md-4 mb-4">
                <div class="room-card">
                    <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=600&q=80"
                         alt="Single Room">
                    <div class="p-3 text-start">
                        <h5>Single Room</h5>
                        <p class="text-muted mb-1">🛏️ 1 Single Bed &nbsp;|&nbsp; 1 Person</p>
                        <p class="text-muted mb-1">📶 Free WiFi &nbsp;|&nbsp; 🚿 Attached Bath</p>
                        <p class="text-muted mb-2">🏔️ Hill View</p>
                        <p class="fw-bold text-primary fs-5">PKR 3,000 / night</p>
                        <a href="viewroom.php" class="btn btn-dark btn-sm w-100">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- DOUBLE ROOM -->
            <div class="col-md-4 mb-4">
                <div class="room-card">
                    <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80"
                         alt="Double Room">
                    <div class="p-3 text-start">
                        <h5>Double Room</h5>
                        <p class="text-muted mb-1">🛏️ 2 Beds &nbsp;|&nbsp; 2 Persons</p>
                        <p class="text-muted mb-1">📶 Free WiFi &nbsp;|&nbsp; 🚿 Attached Bath</p>
                        <p class="text-muted mb-2">🏔️ Snow View</p>
                        <p class="fw-bold text-primary fs-5">PKR 5,000 / night</p>
                        <a href="viewroom.php" class="btn btn-dark btn-sm w-100">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- SUITE ROOM -->
            <div class="col-md-4 mb-4">
                <div class="room-card">
                    <img src="https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=600&q=80"
                         alt="Suite Room">
                    <div class="p-3 text-start">
                        <h5>Suite Room</h5>
                        <p class="text-muted mb-1">🛏️ King Bed &nbsp;|&nbsp; 4 Persons</p>
                        <p class="text-muted mb-1">📶 Free WiFi &nbsp;|&nbsp; 🛁 Jacuzzi</p>
                        <p class="text-muted mb-2">🏔️ Panoramic View</p>
                        <p class="fw-bold text-primary fs-5">PKR 10,000 / night</p>
                        <a href="viewroom.php" class="btn btn-dark btn-sm w-100">Book Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===== MURREE AREA SECTION ===== -->
<section id="area" class="area-section">
    <div class="container">

        <div class="text-center">
            <h2 class="section-title">Explore Murree</h2>
            <div class="section-divider"></div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4"
                     class="area-img" alt="Murree Hills">
            </div>
            <div class="col-md-6 ps-md-5 mt-4 mt-md-0">
                <h3 class="fw-bold">🏔️ Beautiful Murree Hills</h3>
                <p class="text-muted fs-5 mt-3">
                    Murree is a beautiful hill station nestled in the Himalayas of Pakistan.
                    Famous for its lush green forests, cool climate, and stunning viewpoints,
                    it attracts millions of visitors every year.
                </p>
                <ul class="text-muted fs-5">
                    <li>Mall Road — Shopping & Food</li>
                    <li>Pindi Point — Chairlift Rides</li>
                    <li>Kashmir Point — Scenic Views</li>
                    <li>Ayubia National Park</li>
                </ul>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-6 order-md-2">
                <img src="https://images.unsplash.com/photo-1519451241324-20b4ea2c4220"
                     class="area-img" alt="Snow Murree">
            </div>
            <div class="col-md-6 pe-md-5 mt-4 mt-md-0 order-md-1">
                <h3 class="fw-bold">❄️ Snow Season in Murree</h3>
                <p class="text-muted fs-5 mt-3">
                    Experience the magical winter wonderland of Murree covered in fresh white snow.
                    Snow Breeze Hotel offers the perfect cozy retreat during the winter season
                    with warm rooms and breathtaking snowy views.
                </p>
                <ul class="text-muted fs-5">
                    <li>Snow Activities & Sledding</li>
                    <li>Warm Bonfire Evenings</li>
                    <li>Hot Tea & Traditional Food</li>
                    <li>Photography Paradise</li>
                </ul>
            </div>
        </div>

    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="testimonial text-center">
    <div class="container">

        <h2 class="section-title text-white">What Our Guests Say</h2>
        <div class="section-divider"></div>

        <div class="row mt-4">

            <div class="col-md-4">
                <div class="testimonial-card">
                    <p>"Amazing experience! The rooms were luxurious and the view was breathtaking."</p>
                    <h6 class="mt-3">— Ali Khan, Lahore</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card">
                    <p>"Best hotel in Murree! Staff was very friendly and food was delicious."</p>
                    <h6 class="mt-3">— Sara Ahmed, Karachi</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card">
                    <p>"Perfect winter getaway. Snow view from the room was absolutely magical!"</p>
                    <h6 class="mt-3">— Usman Tariq, Islamabad</h6>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="bg-dark text-white py-4">
    <div class="container text-center">
        <h5>❄️ Snow Breeze Hotel</h5>
        <p class="text-muted">Murree, Pakistan | hotel@gmail.com | 0300-1126543</p>
        <p class="text-muted mt-2">© 2026 Snow Breeze Hotel Management System</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>