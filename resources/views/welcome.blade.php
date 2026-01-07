<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kuku-Soko - Poultry Marketplace</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1598514982733-e09c8a4c46ee') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Figtree', sans-serif;
            transition: background-color 0.3s ease;
        }

        /* Dark Mode */
        body.dark-mode {
            background-color: #121212;
            color: white;
            background-blend-mode: multiply;
        }

        .overlay {
            background: rgba(0,0,0,0.55);
            height: 100vh;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
        }

        .content-wrapper {
            position: relative;
            z-index: 2;
        }

        .hero-box {
            padding: 60px;
            background: rgba(255,255,255,0.85);
            border-radius: 15px;
            max-width: 650px;
        }

        .hero-title {
            font-size: 50px;
            font-weight: 800;
            color: #b35400;
        }

        .btn-main {
            background: #ff7c00;
            color: white;
            font-size: 18px;
        }

        .btn-main:hover {
            background: #cc6500;
        }

        footer {
            background: #1a1a1a;
            color: white;
            padding: 25px 0;
        }

        .testimonial-card {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        body.dark-mode .testimonial-card {
            background: #2b2b2b;
            color: white;
        }

        .product-card img {
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
        }

    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-light shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning fs-3" href="#">Kuku-Soko</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#products">Products</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#testimonials">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#get-started">Get Started</a></li>
                    <li class="nav-item">
                        <button id="darkToggle" class="btn btn-dark ms-3">Dark Mode</button>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- HERO SECTION -->
    <div class="overlay"></div>

    <div class="container h-100 d-flex justify-content-center align-items-center content-wrapper" style="margin-top:100px;">
        <div class="hero-box text-center">
            <div class="hero-title">Kuku-Soko</div>

            <p class="mt-3 text-secondary fs-5">
                Kenya’s trusted poultry marketplace for farmers, buyers, and agro-suppliers.
            </p>

            <a href="{{ route('login') }}" class="btn btn-main px-4 py-2 mt-3 w-100 mb-2">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-dark px-4 py-2 w-100">Create Account</a>
        </div>
    </div>

   <!-- PRODUCT SHOWCASE SECTION -->
<section class="py-5" id="products">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">Popular Poultry Products</h2>
        <p class="text-center text-muted mb-5">
            Explore high–quality poultry products available on Kuku-Soko.
        </p>

        <div class="row g-4">

            <!-- Product 1: Live Chickens -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <img src="https://media.istockphoto.com/id/2240911649/photo/large-indoor-poultry-farms.webp?a=1&b=1&s=612x612&w=0&k=20&c=NG8ZNXSbqgR93QPfRGrUJGgyW4pznmPmUe12qfof4y8="
                         class="card-img-top" alt="Live Chickens">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Live Chickens</h5>
                        <p class="card-text text-muted">
                            Healthy broilers and kienyeji breeds from verified farmers.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Product 2: Farm Chicks -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <img src="https://media.istockphoto.com/id/1006665202/photo/little-chicken-feeding-at-the-farm.webp?a=1&b=1&s=612x612&w=0&k=20&c=uonds5-5LbO5GcslHMlIl86zuh9HcF1UnpZISA7niyU="
                         class="card-img-top" alt="Farm Chicks">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Farm Chicks</h5>
                        <p class="card-text text-muted">
                            Healthy chicks ready for rearing, sourced from trusted farms.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Product 3: Chicken Feed -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1569466593977-94ee7ed02ec9?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2hpY2tlbiUyMGZlZWR8ZW58MHx8MHx8fDA%3D"
                         class="card-img-top" alt="Chicken Feed">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Chicken Feed</h5>
                        <p class="card-text text-muted">
                            Affordable, nutritious feeds for all poultry growth stages.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- FARMER TESTIMONIALS -->
    <section id="testimonials" class="container py-5 content-wrapper">
        <h2 class="text-center fw-bold mb-4 text-warning">What Farmers Say</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="testimonial-card">
                    <p>"Kuku-Soko helped me sell eggs faster than ever. Buyers contact me directly!"</p>
                    <strong>- Mary W., Nakuru</strong>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card">
                    <p>"I buy broilers in bulk for my butchery. Very reliable marketplace."</p>
                    <strong>- James K., Kiambu</strong>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card">
                    <p>"Thanks to Kuku-Soko, my poultry farm income has doubled."</p>
                    <strong>- Amina L., Eldoret</strong>
                </div>
            </div>

        </div>
    </section>

    <!-- GET STARTED SECTION -->
    <section id="get-started" class="py-5 text-center content-wrapper">
        <h2 class="fw-bold text-warning">Ready to Start?</h2>
        <p class="text-secondary fs-5">Join thousands of farmers earning more through digital poultry trading.</p>

        <a href="{{ route('register') }}" class="btn btn-main px-5 py-3 mt-3">Get Started</a>
    </section>

    <!-- FOOTER -->
    <footer class="mt-5">
        <div class="container text-center">

            <h5 class="fw-bold">Kuku-Soko</h5>

            <p class="mb-1">Email: support@kuku-soko.com</p>
            <p class="mb-1">Phone: +254 712 345 678</p>
            <p class="mb-2">Location: Nairobi, Kenya</p>

            <p class="text-white-50">
                &copy; 2025 Kuku-Soko. All Rights Reserved.
            </p>

        </div>
    </footer>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DARK MODE SCRIPT -->
    <script>
        const toggleButton = document.getElementById('darkToggle');

        toggleButton.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');
        });
    </script>

</body>
</html>
