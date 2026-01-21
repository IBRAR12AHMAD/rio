<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All News & Announcements | Riphah International University</title>
    <link rel="icon" href="{{ asset('public/assets/images/header.jpeg') }}" type="image/png">
    <link href="{{asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a5276;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --light-bg: #f8f9fa;
            --dark-text: #2c3e50;
            --light-text: #7f8c8d;
            --white: #ffffff;
            --border-radius: 8px;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark-text);
            background-color: var(--light-bg);
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }
        
        /* Header Styles */
        .main-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: var(--box-shadow);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .logo img {
            height: 50px;
        }
        
        .main-nav ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .main-nav li {
            margin-left: 30px;
        }
        
        .main-nav a {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: var(--transition);
            padding: 5px 0;
            position: relative;
        }
        
        .main-nav a:hover,
        .main-nav a.active {
            color: rgba(255, 255, 255, 0.9);
        }
        
        .main-nav a:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--white);
            transition: var(--transition);
        }
        
        .main-nav a:hover:after,
        .main-nav a.active:after {
            width: 100%;
        }
        
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: var(--white);
            font-size: 24px;
            cursor: pointer;
        }
        
        /* Hero Section */
        .news-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 50px;
        }
        
        .news-hero h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .news-hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Main Content */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* News Sections */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--primary-color);
        }
        
        .section-title {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin: 0;
            font-weight: 700;
            position: relative;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -18px;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--accent-color);
        }
        
        .news-count {
            background-color: var(--primary-color);
            color: white;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .news-card {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .news-image {
            position: relative;
            height: 220px;
            overflow: hidden;
        }
        
        .news-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .news-card:hover .news-image img {
            transform: scale(1.1);
        }
        
        .news-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            color: white;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .news-badge.primary {
            background-color: #007bff; /* Example for primary */
        }

        .news-badge.info {
            background-color: #17a2b8; /* Example for info */
        }

        .news-badge.secondary {
            background-color: #6c757d; /* Example for secondary */
        }

        .news-badge.success {
            background-color: #28a745; /* Example for success */
        }

        .news-badge.danger {
            background-color: #dc3545; /* Example for danger */
        }

        .news-badge.warning {
            background-color: #ffc107; /* Example for warning */
        }

        .news-badge.default {
            background-color: #6c757d; /* Default color */
        }

        
        .news-content {
            padding: 25px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .news-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 14px;
            color: var(--light-text);
        }
        
        .news-category {
            background-color: var(--light-bg);
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .news-title {
            font-size: 1.3rem;
            margin: 10px 0 15px;
            color: var(--dark-text);
            flex: 1;
            font-weight: 600;
        }
        
        .news-excerpt {
            color: var(--light-text);
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .news-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            transition: var(--transition);
            margin-top: auto;
        }
        
        .news-link:hover {
            color: var(--accent-color);
        }
        
        .news-link i {
            margin-left: 8px;
            transition: var(--transition);
        }
        
        .news-link:hover i {
            transform: translateX(5px);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px;
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        
        .empty-state i {
            font-size: 50px;
            color: var(--light-text);
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            color: var(--dark-text);
            margin-bottom: 15px;
        }
        
        .empty-state p {
            color: var(--light-text);
            max-width: 500px;
            margin: 0 auto;
        }
        
        /* Footer Styles */
        .main-footer {
            background-color: var(--dark-text);
            color: var(--white);
            padding: 40px 0 20px;
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        
        .footer-section {
            flex: 1;
            min-width: 250px;
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            color: var(--white);
            font-size: 18px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-section h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background-color: var(--accent-color);
        }
        
        .footer-section p,
        .footer-section a {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.8;
        }
        
        .footer-section a {
            display: block;
            text-decoration: none;
            transition: var(--transition);
            margin-bottom: 8px;
        }
        
        .footer-section a:hover {
            color: var(--white);
            padding-left: 5px;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
        }
        
        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: var(--primary-color);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 999;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }
        
        .back-to-top:hover {
            background-color: var(--accent-color);
            transform: translateY(-3px);
        }
        
        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }
        
        /* Responsive Styles */
        @media (max-width: 1199px) {
            .news-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }
        
        @media (max-width: 991px) {
            .news-hero {
                padding: 80px 0;
            }
            
            .news-hero h1 {
                font-size: 2.3rem;
            }
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
            
            .main-nav {
                position: fixed;
                top: 80px;
                left: 0;
                width: 100%;
                background-color: var(--primary-color);
                padding: 20px;
                box-shadow: var(--box-shadow);
                transform: translateY(-150%);
                transition: var(--transition);
                opacity: 0;
                visibility: hidden;
            }
            
            .main-nav.active {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
            }
            
            .main-nav ul {
                flex-direction: column;
            }
            
            .main-nav li {
                margin: 0 0 15px 0;
            }
            
            .main-nav a {
                font-size: 18px;
            }
            
            .news-hero {
                padding: 60px 0;
            }
            
            .news-hero h1 {
                font-size: 2rem;
            }
            
            .news-hero p {
                font-size: 1rem;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .news-count {
                margin-top: 15px;
            }
        }
        
        @media (max-width: 575px) {
            .news-hero {
                padding: 50px 0;
            }
            
            .news-hero h1 {
                font-size: 1.8rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="logo">
                <img src="{{ asset('public/assets/images/header.jpeg') }}" alt="Riphah International University">
            </div>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <nav class="main-nav" id="mainNav">
                <ul>
                    <li><a href="#university-news" class="active">University News</a></li>
                    <li><a href="#hec-notices">HEC Notices</a></li>
                    <li><a href="#scholarships">Scholarships</a></li>
                    <li><a href="#events">Events</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="news-hero">
        <div class="container">
            <h1>University News & Announcements</h1>
            <p>Stay informed with the latest updates, events, and important notices from Riphah International University and HEC</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mb-5">
        <!-- University News Section -->
        <section id="university-news" class="mb-5">
            <div class="section-header">
                <h2 class="section-title">University News</h2>
                <span class="news-count">{{ $newsCounts['university'] ?? 0 }} Items</span>
            </div>
            
            @if(isset($news['university']) && count($news['university']) > 0)
                <div class="news-grid">
                    @foreach($news['university'] as $item)
                        <div class="news-card">
                            <div class="news-image">
                                <img src="{{ asset('public/uploads/news&blogs/'.$item->image) }}" alt="{{ $item->title }}">
                                @if($item->badge_text)
                                    <div class="news-badge {{ $item->badge_color ?? 'default' }}">
                                        {{ $item->badge_text }}
                                    </div>
                                @endif
                            
                            </div>
                            <div class="news-content">
                                <div class="news-meta">
                                    <span class="news-date">{{ \Carbon\Carbon::parse($item->date)->format('F d, Y') }}</span>
                                    <span class="news-category">University News</span>
                                </div>
                                <h3 class="news-title">{{ $item->title }}</h3>
                                <p class="news-excerpt">{{ Str::limit($item->excerpt, 150) }}</p>
                                <a href="{{route('newsdetail', ['action_url' => $item->action_url, 'unique_id' => $item->unique_id]) }}" class="news-link">Read Full Story <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="far fa-newspaper"></i>
                    <h3>No University News Available</h3>
                    <p>There are currently no university news items to display. Please check back later for updates.</p>
                </div>
            @endif
        </section>

        <!-- HEC Notices Section -->
        <section id="hec-notices" class="mb-5">
            <div class="section-header">
                <h2 class="section-title">HEC Notices</h2>
                <span class="news-count">{{ $newsCounts['hec'] ?? 0 }} Items</span>
            </div>
            
            @if(isset($news['hec']) && count($news['hec']) > 0)
                <div class="news-grid">
                    @foreach($news['hec'] as $item)
                        <div class="news-card">
                            <div class="news-image">
                                <img src="{{ asset('public/uploads/news&blogs/'.$item->image) }}" alt="{{ $item->title }}">
                                @if($item->badge_text)
                                    <div class="news-badge">{{ $item->badge_text }}</div>
                                @endif
                            </div>
                            <div class="news-content">
                                <div class="news-meta">
                                    <span class="news-date">{{ \Carbon\Carbon::parse($item->date)->format('F d, Y') }}</span>
                                    <span class="news-category">HEC Notice</span>
                                </div>
                                <h3 class="news-title">{{ $item->title }}</h3>
                                <p class="news-excerpt">{{ Str::limit($item->excerpt, 150) }}</p>
                                <a href="{{route('newsdetail', ['action_url' => $item->action_url, 'unique_id' => $item->unique_id]) }}" class="news-link">View Details <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-bullhorn"></i>
                    <h3>No HEC Notices Available</h3>
                    <p>There are currently no HEC notices to display. Check back later for updates from the Higher Education Commission.</p>
                </div>
            @endif
        </section>

        <!-- Scholarships Section -->
        <section id="scholarships" class="mb-5">
            <div class="section-header">
                <h2 class="section-title">Scholarships</h2>
                <span class="news-count">{{ $newsCounts['scholarship'] ?? 0 }} Items</span>
            </div>
            
            @if(isset($news['scholarship']) && count($news['scholarship']) > 0)
                <div class="news-grid">
                    @foreach($news['scholarship'] as $item)
                        <div class="news-card">
                            <div class="news-image">
                                <img src="{{ asset('public/uploads/news&blogs/'.$item->image) }}" alt="{{ $item->title }}">
                                @if($item->badge_text)
                                <div class="news-badge {{ $item->badge_color ?? 'default' }}">
                                    {{ $item->badge_text }}
                                </div>
                            @endif
                            
                            </div>
                            <div class="news-content">
                                <div class="news-meta">
                                    <span class="news-date">{{ \Carbon\Carbon::parse($item->date)->format('F d, Y') }}</span>
                                    <span class="news-category">Scholarship</span>
                                </div>
                                <h3 class="news-title">{{ $item->title }}</h3>
                                <p class="news-excerpt">{{ Str::limit($item->excerpt, 150) }}</p>
                                <a href="{{route('newsdetail', ['action_url' => $item->action_url, 'unique_id' => $item->unique_id]) }}" class="news-link">View Details <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>No Scholarship Opportunities</h3>
                    <p>There are currently no scholarship announcements. Please check back later for scholarship opportunities.</p>
                </div>
            @endif
        </section>

        <!-- Events Section -->
        <section id="events" class="mb-5">
            <div class="section-header">
                <h2 class="section-title">University Events</h2>
                <span class="news-count">{{ $newsCounts['events'] ?? 0 }} Items</span>
            </div>
            
            @if(isset($news['events']) && count($news['events']) > 0)
                <div class="news-grid">
                    @foreach($news['events'] as $item)
                        <div class="news-card">
                            <div class="news-image">
                                <img src="{{ asset('public/uploads/news&blogs/'.$item->image) }}" alt="{{ $item->title }}">
                                @if($item->badge_text)
                                    <div class="news-badge">{{ $item->badge_text }}</div>
                                @endif
                            </div>
                            <div class="news-content">
                                <div class="news-meta">
                                    <span class="news-date">{{ \Carbon\Carbon::parse($item->date)->format('F d, Y') }}</span>
                                    <span class="news-category">Event</span>
                                </div>
                                <h3 class="news-title">{{ $item->title }}</h3>
                                <p class="news-excerpt">{{ Str::limit($item->excerpt, 150) }}</p>
                                
                                <a href="{{route('newsdetail', ['action_url' => $item->action_url, 'unique_id' => $item->unique_id]) }}" class="news-link">Event Details <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="far fa-calendar-alt"></i>
                    <h3>No Upcoming Events</h3>
                    <p>There are currently no university events scheduled. Check back later for updates on upcoming events.</p>
                </div>
            @endif
        </section>
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Riphah</h3>
                    <p>Riphah International University is committed to providing quality education with an Islamic perspective.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="#">Home</a>
                    <a href="#">Admissions</a>
                    <a href="#">Academics</a>
                    <a href="#">Research</a>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <a href="#"><i class="fas fa-map-marker-alt"></i> Sector I-14, Islamabad</a>
                    <a href="#"><i class="fas fa-phone"></i> +92 51 111 510 510</a>
                    <a href="#"><i class="fas fa-envelope"></i> info@riphah.edu.pk</a>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 Riphah International University. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Scripts -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.getElementById('mainNav').classList.toggle('active');
        });
        
        // Close mobile menu when clicking on a link
        document.querySelectorAll('.main-nav a').forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('mainNav').classList.remove('active');
            });
        });
        
        // Back to Top Button
        window.addEventListener('scroll', function() {
            var backToTop = document.getElementById('backToTop');
            if (window.pageYOffset > 300) {
                backToTop.classList.add('active');
            } else {
                backToTop.classList.remove('active');
            }
        });
        
        document.getElementById('backToTop').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({top: 0, behavior: 'smooth'});
        });
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('.main-nav a').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all links
                document.querySelectorAll('.main-nav a').forEach(link => {
                    link.classList.remove('active');
                });
                
                // Add active class to clicked link
                this.classList.add('active');
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            });
        });
        
        // Highlight active navigation based on scroll position
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('section[id]');
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 150;
                const sectionHeight = section.offsetHeight;
                
                if (window.pageYOffset >= sectionTop && window.pageYOffset < sectionTop + sectionHeight) {
                    currentSection = section.getAttribute('id');
                }
            });
            
            document.querySelectorAll('.main-nav a').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + currentSection) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>