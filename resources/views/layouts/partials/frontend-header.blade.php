<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rafiqul Islam | Portfolio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'arial', Segoe UI, sans-serif;
      scroll-behavior: smooth;
      padding-top: 50px;
    }
    .hero {
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{asset("frontend/image/hero.jpg")}}') center/cover no-repeat;
      color: white;
      padding: 150px 0;
      text-align: center;
    }
    
    .section-title {
      font-weight: bold;
      margin-bottom: 40px;
    }
    .project-card img {
      height: 200px;
      object-fit: cover;
    }
    footer {
      background: #212529;
      color: white;
      padding: 20px 0;
    }

    a{
    text-decoration: none;
    color: #000000;
    font-size: 20px;
    font-weight: 500;
    padding: 0px 10px;
  }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="{{route('home')}}">My Portfolio </a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a href="{{route('home')}}" class="nav-link text-light">Home</a></li>
        <li class="nav-item"><a href="#about" class="nav-link text-light">About</a></li>
        <li class="nav-item"><a href="#projects" class="nav-link text-light">Portfolio</a></li>
        <li class="nav-item"><a href="#contact" class="nav-link text-light">Contact</a></li>
      </ul>

      <!-- Social Media Icons -->
      <div class="d-flex align-items-center ms-auto">
        <a href="https://facebook.com" target="_blank" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
        <a href="https://linkedin.com" target="_blank" class="text-light me-3"><i class="fab fa-linkedin-in"></i></a>
        <a href="https://twitter.com" target="_blank" class="text-light me-3"><i class="fab fa-twitter"></i></a>
        <a href="https://github.com" target="_blank" class="text-light"><i class="fab fa-github"></i></a>
      </div>
    </div>
  </div>
</nav>

<!-- Hero section -->
  <section class="hero d-flex align-items-center text-white">
    <div class="container text-center" data-aos="fade-up">
      <h1 class="display-5 fw-bold">Hi, I'm Rafiqul Islam</h1>
      <p class="lead">Laravel Developer • REST API • Full Stack Web Apps</p>
      <div class="mt-3">
        <a href="projects.html" class="btn btn-outline-light me-2">View Projects</a>
        <a href="contact.html" class="btn btn-primary">Contact Me</a>
      </div>
    </div>
  </section>


<!-- About Section -->
  <section class="py-5" id="about">
    <div class="container" data-aos="fade-up">
      <h2 class="text-center mb-5">About Me</h2>
      <div class="row align-items-center">
        <div class="col-md-5 text-center mb-4 mb-md-0" data-aos="zoom-in">
          <img src="{{asset('frontend/image/rafiqul.png')}}" alt="Rafiqul Islam" class="img-fluid rounded-circle shadow">
        </div>
        <div class="col-md-7" data-aos="fade-left">
          <h3>Hello! I'm Rafiqul Islam</h3>
          <p>I am a passionate Laravel backend developer and WordPress expert with over 3 years of experience in building web applications, eCommerce platforms, and custom CMS solutions. I love transforming complex problems into clean, efficient, and intuitive solutions.</p>
          <ul class="list-unstyled">
            My Skills:
            <li><i class="fas fa-check-circle text-success me-2"></i> Laravel & PHP Development</li>
            <li><i class="fas fa-check-circle text-success me-2"></i> WordPress Theme/Plugin Customization & Elementor Expert</li>
            <li><i class="fas fa-check-circle text-success me-2"></i> HTML, CSS, JavaScript, Bootstrap (Basics)</li>
            <li><i class="fas fa-check-circle text-success me-2"></i> MySQL Database & REST API Integration</li>
            <li><i class="fas fa-check-circle text-success me-2"></i> GitHub, Deployment & Basic SEO Knowledge</li>
          </ul>
        </div>
      </div>
    </div>
  </section>