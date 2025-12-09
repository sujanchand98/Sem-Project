<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Donation System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand img {
            height: 45px;
        }

        /* Hero Section */
        .hero {
            height: 85vh;
            background: url('https://images.unsplash.com/photo-1582719478241-03d1ac84d1c3') center/cover no-repeat;
            display: flex;
            align-items: center;
            color: #1c1515ff;
            padding-left: 6%;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            text-shadow: 3px 3px 12px rgba(0,0,0,0.7);
        }
        .hero p {
            font-size: 1.4rem;
            max-width: 600px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
        }
        .btn-main {
            background: #c70909;
            color: white;
            padding: 12px 28px;
            border-radius: 30px;
            font-size: 1.2rem;
        }
        .btn-main:hover {
            background: #9b0606;
        }

        .btn-outline {
            border: 2px solid #fff;
            padding: 12px 28px;
            border-radius: 30px;
            color: white;
            font-size: 1.2rem;
        }
        .btn-outline:hover {
            background: #ffffff;
            color: #c70909;
        }

        footer {
            background: #181818;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="https://cdn-icons-png.flaticon.com/512/1484/1484842.png">
            <span class="ms-2 fw-bold fs-4">Blood Donation</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
    <ul class="navbar-nav ms-auto fw-semibold">
        <li class="nav-item mx-2">
            <a class="nav-link active" href="index.php">Home</a>
        </li>

    

        <li class="nav-item mx-2">
            <a class="nav-link" href="about.php">About</a>
        </li>

        <li class="nav-item mx-2">
            <a class="nav-link" href="contact.php">Contact</a>
        </li>
        <li class="nav-item mx-2">
            <a class="nav-link" href="signup.php">Register</a>
        </li>

        <li class="nav-item mx-2">
            <a class="nav-link" href="login.php">Login</a>
        </li>
    </ul>
</div>


    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <div>
        <h1>Be a Hero — Save Lives</h1>
        <p>Your one donation can save up to three lives. Every drop counts — be the reason someone smiles today.</p>

        <a href="donate.php" class="btn btn-main mt-3 me-3">Donate Blood</a>
        <a href="receive.php" class="btn btn-outline mt-3">Request Blood</a>
    </div>
</section>

<!-- THREE FEATURES SECTION -->
<div class="container text-center py-5">
    <h2 class="fw-bold mb-4">Why Donate Blood?</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="p-4 shadow-sm bg-white rounded">
                <img src="https://cdn-icons-png.flaticon.com/512/2965/2965879.png" height="60">
                <h4 class="mt-3 fw-bold">Save Lives</h4>
                <p>Every donation helps patients in need of emergency surgeries and treatments.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 shadow-sm bg-white rounded">
                <img src="https://cdn-icons-png.flaticon.com/512/2965/2965875.png" height="60">
                <h4 class="mt-3 fw-bold">Quick & Easy</h4>
                <p>Fast, safe and simple — donating blood only takes a few minutes.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 shadow-sm bg-white rounded">
                <img src="https://cdn-icons-png.flaticon.com/512/2965/2965876.png" height="60">
                <h4 class="mt-3 fw-bold">Help Community</h4>
                <p>Your donation supports hospitals and patients in your local area.</p>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center text-white py-3">
    © <?= date("Y") ?> Blood Donation System — All Rights Reserved.
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
