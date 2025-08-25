<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Djobzy — About')</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- UI styles -->
    <link rel="stylesheet" href="{{ asset('css/djobzy.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="nav container">
            <a href="{{ route('about') }}" class="brand">
                <span class="brand-mark">dj</span>
                <span class="brand-text">Djobzy</span>
            </a>

            <ul class="nav-links ">
                <li><a class="chip active" href="{{ route('about') }}">About Us</a></li>
                <li><a class="chip" href="/faq">FAQ</a></li>
                <li><a class="chip" href="/blog">Blog</a></li>
            </ul>

            <div class="nav-center">
                <span class="coin">Djobzy Coin | Invest With Us</span>
            </div>

            <div class="nav-cta">
                <a class="btn btn-outline" href="{{ route('signin') }}">Sign In</a>
                <a class="btn btn-primary" href="{{ route('signup') }}">Sign Up</a>
            </div>
        </nav>
        @yield('hero')
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Full Footer Start -->
   <footer class="site-footer bg-dark text-light">
    <div class="container footer-top">
        <!-- Key Features -->
        <div class="footer-col">
            <h4>KEY FEATURES</h4>
            <ul>
                <li>✔ It takes 2 minutes to Post a Job</li>
                <li>✔ Short-Term Jobs</li>
                <li>✔ Post any Tasks / Errands</li>
                <li>✔ Hire an Employee in another City / Country</li>
                <li>✔ Djobzy for Companies</li>
                <li>✔ Career Passport</li>
                <li>✔ Verified Users / Fair System</li>
                <li>✔ Same Time Employer / Employee</li>
                <li>✔ Job / Employee search on the Map</li>
                <li>✔ Get Employed Based on your Expertise</li>
            </ul>
        </div>

        <!-- Top Categories -->
        <div class="footer-col">
            <h4>TOP CATEGORIES</h4>
            <ul>
                <li>Daily Tasks and Demands</li>
                <li>Virtual / Remote Jobs</li>
                <li>Web & Software Development</li>
                <li>Meetups, Hangouts & Socializing</li>
                <li>Sales</li>
                <li>Mentoring / Meet a TOP Professional</li>
                <li>Healthcare</li>
                <li>Home Assistant</li>
                <li>General Labour</li>
                <li>Construction & Trades</li>
                <li>Animal Care</li>
                <li>Customer Service</li>
                <li>Restaurants</li>
                <li>Automotive</li>
                <li>Transportation</li>
                <li class="highlight">All Categories</li>
            </ul>
        </div>

        <!-- Main Sections -->
        <div class="footer-col">
            <h4>MAIN SECTIONS</h4>
            <ul>
                <li>Sign In / Sign Up</li>
                <li>Post a Job</li>
                <li>Find a Job</li>
                <li>Find an Employee Near me</li>
                <li>Find an Employer Near me</li>
                <li>Verification Levels</li>
                <li>Reviews</li>
                <li>Chat</li>
                <li>Wallet & Escrow Account</li>
            </ul>
        </div>

        <!-- About -->
        <div class="footer-col">
            <h4>ABOUT DJOBZY</h4>
            <ul>
                <li>What is Djobzy</li>
                <li>How to Post a Job</li>
                <li>How to Find a Job</li>
                <li>How to Get Paid</li>
                <li>About the Company</li>
                <li>F.A.Q</li>
            </ul>
            <ul class="sub-links">
                <li>Terms of Use</li>
                <li>User Agreement</li>
                <li>Privacy Policy</li>
                <li>All Legal Documents</li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-col">
            <h4>CONTACT US</h4>
            <p>Help and Support</p>
            <p>📧 info@djobzy.com</p>
            <p>📍 Beaver Road, North Vancouver, BC, Canada</p>
            <p>💬 Chat with us</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-telegram"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
            </div>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="footer-bottom">
        <!-- Left -->
        <div class="footer-left">
            <img src="https://flagcdn.com/w20/ca.png" alt="Canada">
            <span>© {{ date('Y') }} Djobzy™. All rights reserved.</span>
        </div>

        <!-- Center Subscribe -->
        <div class="footer-subscribe">
            <input type="email" placeholder="youremail@example.com">
            <button>Subscribe</button>
        </div>

        <!-- Right Social -->
        <div class="footer-right">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
    </div>
</footer>

    <!-- Full Footer End -->
</body>
</html>
