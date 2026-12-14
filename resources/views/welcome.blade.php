<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Berahle District Health Office Recruitment Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f7fa;
        }

        .navbar{
            background:#00695C;
        }

        .hero{
            background:linear-gradient(rgba(0,105,92,.85),rgba(0,105,92,.85)),
            url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80');
            background-size:cover;
            background-position:center;
            color:white;
            padding:120px 20px;
        }

        .process-card{
            transition:.3s;
        }

        .process-card:hover{
            transform:translateY(-8px);
        }

        footer{
            background:#00695C;
            color:white;
        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="#">

<img src="{{ asset('logo.png') }}" width="60" height="60" class="me-2 rounded-circle" alt="Berahle District Health Office Logo">

Berahle District Health Office

</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item"><a class="nav-link" href="#">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="#">Vacancies</a></li>
<li class="nav-item"><a class="nav-link" href="#">About</a></li>
<li class="nav-item"><a class="nav-link" href="#">Contact</a></li>

<li class="nav-item">
    <a class="btn btn-warning ms-3" href="{{ route('login') }}">
        Login
    </a>
</li>

</ul>

</div>

</div>

</nav>

<section class="hero text-center">

<div class="container">

<h1 class="display-3 fw-bold">

Recruitment Portal

</h1>

<p class="lead">

Welcome to the Official Berahle District Health Office Recruitment Portal

</p>

<a href="{{ route('job-vacancies.index') }}" class="btn btn-light btn-lg mt-3">
    View Vacancies
</a>

<a href="{{ route('job-vacancies.index') }}" class="btn btn-warning btn-lg mt-3">
    Apply Now
</a>

</div>

</section>

<section class="container py-5">

<h2 class="text-center mb-5">

Recruitment Process

</h2>

<div class="row text-center">

<div class="col-md-2">
<div class="card process-card shadow">
<div class="card-body">
<h3>1</h3>
Register
</div>
</div>
</div>

<div class="col-md-2">
<div class="card process-card shadow">
<div class="card-body">
<h3>2</h3>
Complete Profile
</div>
</div>
</div>

<div class="col-md-2">
<div class="card process-card shadow">
<div class="card-body">
<h3>3</h3>
Apply
</div>
</div>
</div>

<div class="col-md-2">
<div class="card process-card shadow">
<div class="card-body">
<h3>4</h3>
Shortlisting
</div>
</div>
</div>

<div class="col-md-2">
<div class="card process-card shadow">
<div class="card-body">
<h3>5</h3>
Interview
</div>
</div>
</div>

<div class="col-md-2">
<div class="card process-card shadow">
<div class="card-body">
<h3>6</h3>
Results
</div>
</div>
</div>

</div>

</section>

<footer class="text-center p-4">

© 2026 Berahle District Health Office • Recruitment Portal

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>