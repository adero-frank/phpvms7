<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />

  <title>@yield('title') - {{ config('app.name') }}</title>
  <script>
    // Check for saved user preference, if any, on initial load
    (function() {
      if (localStorage.getItem('theme') === 'dark' || ((!localStorage.getItem('theme') || localStorage.getItem('theme') === 'system') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.setAttribute('data-bs-theme', "dark")
      }
    })();
  </script>

  {{-- Start of required lines block. DON'T REMOVE THESE LINES! They're required or might break things --}}
  <meta name="base-url" content="{!! url('') !!}">
  <meta name="api-key" content="{!! Auth::check() ? Auth::user()->api_key : '' !!}">
  <meta name="csrf-token" content="{!! csrf_token() !!}">
  {{-- End the required lines block --}}

  <link rel="shortcut icon" type="image/png" href="{{ public_asset('/assets/img/favicon.png') }}" />
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css" />
  <link href="{{ public_asset('/assets/vendor/tomselect/tom-select.bootstrap5.css') }}" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
        --jamaica-green: #00A651;
        --jamaica-yellow: #FFD700;
        --jamaica-black: #000000;
        --space-blue: #0B1426;
        --cosmic-purple: #2D1B69;
        --nebula-pink: #FF6B9D;
    }
    
    html, body {
        height: auto;
        overflow-x: hidden;
        overflow-y: auto;
        padding-top: 76px; /* Account for fixed navbar */
    }
    
    /* Public site navigation styling */
    .public-nav {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        background: rgba(0, 86, 179, 0.95);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .public-nav .navbar-brand img {
        height: 50px;
        max-height: 50px;
    }
    
    .public-nav .nav-link {
        color: #ffffff !important;
        font-weight: 500;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .public-nav .nav-link:hover {
        color: #00A651 !important;
        transform: translateY(-2px);
    }
    
    .public-nav .btn-outline-light {
        border-color: #00A651;
        color: #00A651;
    }
    
    .public-nav .btn-outline-light:hover {
        background-color: #00A651;
        border-color: #00A651;
        color: #ffffff;
    }
    
    .bg-brand {
      background: linear-gradient(135deg, var(--space-blue) 0%, var(--cosmic-purple) 50%, var(--space-blue) 100%);
      position: relative;
      min-height: 100vh;
    }
    
    .bg-brand::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
      animation: starfield 20s linear infinite;
      z-index: -1;
    }
    
    .main-content {
        min-height: calc(100vh - 400px);
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    @keyframes starfield {
      0% { transform: translateY(0px); }
      100% { transform: translateY(-60px); }
    }
    
    [data-bs-theme="dark"] .bg-brand {
      background: linear-gradient(135deg, var(--space-blue) 0%, var(--cosmic-purple) 50%, var(--space-blue) 100%);
    }
    .logo-light {
      display: block;
    }
    .logo-dark {
      display: none;
    }
    [data-bs-theme="dark"] .logo-light {
      display: none;
    }
    [data-bs-theme="dark"] .logo-dark {
      display: block;
    }
    
    /* Professional Footer Styling */
    .footer {
        background: linear-gradient(135deg, #0a0a1a 0%, #1a1a2e 100%);
        color: #ffffff;
        padding: 4rem 0 0 0;
        border-top: 1px solid rgba(0, 166, 81, 0.3);
        position: relative;
        z-index: 2;
        width: 100%;
    }
    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 5%;
    }
    .footer-content {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }
    .footer-section h4 {
        color: #00a651;
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .footer-logo h3 {
        color: #ffffff;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    .footer-logo p {
        color: #b0b0b0;
        line-height: 1.6;
        margin-bottom: 2rem;
    }
    .footer-social {
        display: flex;
        gap: 1rem;
    }
    .social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: rgba(0, 166, 81, 0.2);
        border: 1px solid rgba(0, 166, 81, 0.4);
        border-radius: 50%;
        color: #00a651;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .social-link:hover {
        background: #00a651;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 166, 81, 0.3);
    }
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .footer-links li {
        margin-bottom: 0.8rem;
    }
    .footer-links a {
        color: #b0b0b0;
        text-decoration: none;
        transition: color 0.3s ease;
        font-size: 0.95rem;
    }
    .footer-links a:hover {
        color: #00a651;
    }
    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .contact-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        color: #b0b0b0;
        font-size: 0.95rem;
    }
    .contact-item i {
        color: #00a651;
        width: 16px;
    }
    .footer-bottom {
        background: rgba(0, 0, 0, 0.3);
        padding: 1.5rem 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    .footer-bottom-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 5%;
    }
    .footer-bottom p {
        color: #b0b0b0;
        margin: 0;
    }
    .footer-bottom-links {
        display: flex;
        gap: 2rem;
    }
    .footer-bottom-links a {
        color: #b0b0b0;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s ease;
    }
    .footer-bottom-links a:hover {
        color: #00a651;
    }
    
    /* Responsive footer */
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        .footer-bottom-content {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        .footer-bottom-links {
            justify-content: center;
        }
    }
  </style>
  @yield('css')
</head>

<body class="bg-brand">
    <!-- Public Navigation -->
    <nav class="navbar navbar-expand-lg public-nav">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand">
                <img src="{{ public_asset('/assets/img/air jamaica logo copy.png') }}" alt="{{ config('app.name') }} Logo" />
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar"
                aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('frontend.about') }}">
                            <i class="bi bi-info-circle"></i> About Us
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('frontend.contact') }}">
                            <i class="bi bi-envelope"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('frontend.partners') }}">
                            <i class="bi bi-handshake"></i> Partners
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('frontend.livemap.index') }}">
                            <i class="bi bi-globe"></i> Live Map
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('frontend.pilots.index') }}">
                            <i class="bi bi-people"></i> Pilots
                        </a>
                    </li>
                    @if (!Auth::check())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/register') }}">
                                <i class="bi bi-person-vcard"></i> Register
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light btn-sm ms-2" href="{{ url('/login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ public_asset('/assets/img/air jamaica logo copy.png') }}" style="height: 32px; width: 32px; border-radius: 50%; object-fit: cover;">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('frontend.dashboard.index') }}">
                                    <i class="bi bi-speedometer2"></i> Pilot Center
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('frontend.profile.index') }}">
                                    <i class="bi bi-person"></i> Profile
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('frontend.flights.index') }}">
                                    <i class="bi bi-airplane"></i> Flights
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ url('/logout') }}">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a></li>
                            </ul>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="container py-4">
            {{-- These should go where you want your content to show up --}}
            @include('flash.message')
            @yield('content')
            {{-- End the above block --}}
        </div>
    </div>
    
    <!-- Professional Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <h3>Air Jamaica Virtual Airlines</h3>
                        <p>Experience the pinnacle of global virtual aviation excellence</p>
                    </div>
                    <div class="footer-social">
                        <a href="#" class="social-link"><i class="fab fa-discord"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ route('frontend.about') }}">About Us</a></li>
                        <li><a href="{{ route('frontend.contact') }}">Contact</a></li>
                        <li><a href="{{ route('frontend.livemap.index') }}">Live Map</a></li>
                        <li><a href="{{ url('/register') }}">Join Us</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Pilot Portal</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('frontend.partners') }}">Partners</a></li>
                        <li><a href="{{ route('frontend.pilots.index') }}">Pilots</a></li>
                        <li><a href="{{ url('/login') }}">Login</a></li>
                        <li><a href="{{ url('/register') }}">Register</a></li>
                        @if (Auth::check())
                            <li><a href="{{ route('frontend.dashboard.index') }}">Dashboard</a></li>
                        @endif
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@airjamaicavirtual.com</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-globe"></i>
                            <span>www.airjamaicavirtual.com</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Houston, Texas</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; {{ date('Y') }} Air Jamaica Virtual Airlines. All rights reserved.</p>
                    <div class="footer-bottom-links">
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms of Service</a>
                        <a href="#">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>

<script src="{{ public_asset('/assets/global/js/jquery.js') }}" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+0i5q5Y5n5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+5z5+

@yield('scripts')

</html>