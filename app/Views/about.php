<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .about-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('https://images.unsplash.com/photo-1600891964092-4316c288032e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            padding: 120px 0;
            color: white;
            text-align: center;
        }
        .about-hero h1 { font-size: 3.5rem; font-weight: 700; text-shadow: 0 4px 20px rgba(0,0,0,0.5); }
        
        .btn-glow {
            background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
            border: none;
            padding: 14px 40px;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 50px;
            color: #1a1a2e;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-glow:hover {
            transform: scale(1.08);
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.8);
            color: #1a1a2e;
        }

        .team-member img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <?= view('partials/navbar') ?>

    <!-- Hero Section -->
    <div class="about-hero">
        <div class="container">
            <h1>About Our Restaurant</h1>
            <p class="lead">Serving delicious food with love since 2024.</p>
        </div>
    </div>

    <!-- Story Section -->
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     class="img-fluid rounded shadow" alt="Restaurant interior">
            </div>
            <div class="col-md-6">
                <h2>Our Story</h2>
                <p class="text-muted">We started with a simple goal: to provide fresh, delicious, and affordable meals to our community. Every dish is made from scratch using the finest ingredients.</p>
                <p class="text-muted">Our team of expert chefs brings years of culinary experience to every plate. Whether you're craving classic comfort food or exploring new flavors, we've got something for everyone.</p>
                
                <!-- UPDATED: Using the absolute full URL to guarantee it works -->
                <a href="http://localhost:8080/login" class="btn-glow mt-3">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?= view('partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>