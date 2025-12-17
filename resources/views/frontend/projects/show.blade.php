<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Details | Laravel eCommerce</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
  <div class="container">
    <a class="navbar-brand" href="index.html">Rafiqul Islam</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="{{route('home')}}" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="{{route('project-details')}}" class="nav-link">Projects</a></li>
        <li class="nav-item"><a href="{{route('contact.create')}}" class="nav-link">Hire Me</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Banner -->
<section class="py-5 text-white text-center" style="background:#0d6efd;">
    <div class="container">
        <h1 class="fw-bold">Laravel eCommerce Website</h1>
        <p>Full Stack Web Application using Laravel + MySQL + Bootstrap</p>
    </div>
</section>

<!-- Project Details -->
<section class="py-5">
    <div class="container">

        <div class="row">
            <div class="col-lg-8">

                <h2 class="fw-bold mb-3">Project Overview</h2>
                <p>
                    This is a full-featured Laravel-based eCommerce website including user authentication,
                    product management, cart system, checkout, and online payment gateway integration.
                </p>

                <h3 class="fw-bold mt-4 mb-3">Features</h3>
                <ul>
                    <li>✔ User Authentication (Register, Login)</li>
                    <li>✔ Admin Dashboard</li>
                    <li>✔ Product CRUD</li>
                    <li>✔ Category & Subcategory System</li>
                    <li>✔ Add To Cart + Update + Remove</li>
                    <li>✔ Checkout with Shipping Address</li>
                    <li>✔ Payment Gateway (bKash / Card / COD)</li>
                    <li>✔ Real-time Order Tracking</li>
                </ul>

                <h3 class="fw-bold mt-4">Technologies Used</h3>
                <p><strong>Backend:</strong> Laravel 10, PHP 8, MySQL</p>
                <p><strong>Frontend:</strong> HTML, CSS, Bootstrap, JavaScript</p>
                <p><strong>Tools:</strong> VS Code, Postman, GitHub, XAMPP</p>

                <h3 class="fw-bold mt-4 mb-3">Project Screenshots</h3>

                <div class="row g-3">
                    <div class="col-md-6">
                        <img src="assets/images/project1-1.jpg" class="img-fluid rounded shadow">
                    </div>
                    <div class="col-md-6">
                        <img src="assets/images/project1-2.jpg" class="img-fluid rounded shadow">
                    </div>
                </div>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">

                <div class="p-4 shadow-sm rounded bg-white">
                    <h4 class="fw-bold">Project Info</h4>
                    <p><strong>Client:</strong> Demo Project</p>
                    <p><strong>Category:</strong> Web Application</p>
                    <p><strong>Duration:</strong> 3 Weeks</p>
                    <p><strong>Version:</strong> 1.0.0</p>

                    <a href="https://rafiqul-dev.com/ecommerce" target="_blank" class="btn btn-primary w-100 mt-3">Live Preview</a>
                    <a href="https://github.com/yourname/yourrepo" 
                    target="_blank" class="btn btn-dark w-100 mt-2">GitHub Code</a>
                    <a href="{{route('home')}}" class="btn btn-outline-secondary w-100 mt-2">← Back to Projects</a>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
    © 2025 Rafiqul Islam — Laravel Developer
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
