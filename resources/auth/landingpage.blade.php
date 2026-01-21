<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('public/assets/images/header.jpeg') }}" type="image/png">
    <link href="{{asset('public/assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet">
    <link href="{{asset('public/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet">
    <link href="{{asset('public/assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet">
    <link href="{{asset('public/assets/css/pace.min.css') }}" rel="stylesheet">
    <script src="{{asset('public/assets/js/pace.min.js') }}"></script>
    <link href="{{asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{asset('public/assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{asset('public/assets/sass/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('public/assets/sass/dark-theme.css') }}">
    <link href="{{asset('public/assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{asset('public/assets/css/landingpage.css')}}" rel="stylesheet">
    <link href="{{asset('public/assets/css/animate.min.css')}}" rel="stylesheet">

    <title>RIO - Welcome to Riphah</title>
    <style>
        /* Main container */
        .whatsapp-container {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            display: flex;
            align-items: center;
        }
        
        /* WhatsApp main button */
        .whatsapp-button {
            width: 55px;
            height: 55px;
            background-color: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }
        
        .whatsapp-button:hover {
            transform: scale(1.1);
        }
        
        /* Hover "Need Help?" text */
        .wa__btn_popup_txt {
            background-color: #f5f7f9;
            border-radius: 30px;
            color: #43474e;
            font-size: 14px;
            padding: 8px 15px 8px 35px;
            position: absolute;
            right: 100%;
            margin-right: 10px;
            white-space: nowrap;
            transform: translateX(20px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .wa__btn_popup_txt::before {
            content: "";
            position: absolute;
            right: -8px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-top: 8px solid transparent;
            border-bottom: 8px solid transparent;
            border-left: 8px solid #f5f7f9;
        }
        
        .whatsapp-close {
            margin-left: 10px;
            cursor: pointer;
            color: #888;
            font-size: 12px;
            transition: all 0.2s ease;
        }
        
        .whatsapp-close:hover {
            color: #25d366;
        }
        
        /* Click popup */
        .whatsapp-popup {
            position: absolute;
            bottom: 70px;
            right: 0;
            width: 320px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            padding: 15px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.3s ease;
            z-index: 3;
        }
        
        .whatsapp-popup.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .popup-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .popup-header span {
            font-weight: bold;
            color: #333;
        }
        
        .close-popup {
            color: #888;
            cursor: pointer;
            font-size: 16px;
        }
        
        .close-popup:hover {
            color: #25D366;
        }
        
        .popup-content a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #25D366;
            text-decoration: none;
            font-size: 16px;
            padding: 8px 0;
        }
        
        .popup-content i {
            font-size: 20px;
        }
        
        /* Hover effects */
        .whatsapp-container:hover .wa__btn_popup_txt {
            transform: translateX(0);
            opacity: 1;
        }
        
        /* Mobile styles */
        @media (max-width: 768px) {
            .whatsapp-container {
                bottom: 20px;
                right: 20px;
            }
            
            .wa__btn_popup_txt {
                display: none;
            }
            
            .whatsapp-popup {
                width: 220px;
            }
            .whatsapp-container.mobile-hover .wa__btn_popup_txt {
                display: flex;
                transform: translateX(0);
                opacity: 1;
                right: calc(100% + 10px);
            }
        }

        .whatsapp-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f5f7f9;
            border-left: 2px solid #2db742;
            color: #25D366;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .whatsapp-link:hover {
            background-color: rgba(37, 211, 102, 0.1);
        }

        .whatsapp-link i {
            font-size: 20px;
            vertical-align: middle;
        }
        .badge {
            background-color: #e74c3c;
            color: #fff;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            margin-left: 6px;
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
            background-color: #007bff;
        }

        .news-badge.info {
            background-color: #17a2b8;
        }

        .news-badge.secondary {
            background-color: #6c757d;
        }

        .news-badge.success {
            background-color: #28a745;
        }

        .news-badge.danger {
            background-color: #dc3545;
        }

        .news-badge.warning {
            background-color: #ffc107;
        }

        .news-badge.default {
            background-color: #6c757d;
        }
        .news-category {
            background-color: #f8f9fa;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <header class="fixed-header">
        <div class="header-container">
            <div class="logo-container">
                <img src="{{ asset('public/assets/images/WhatsApp_Image_2025-05-07_at_15.38.23_8fbe4e5e-removebg-preview.png') }}" alt="Riphah Logo" class="logo-img" style="background:#1d4179">
                <span class="logo-text"></span>
            </div>
            <menu>
                <div class="menu-toggle" id="mobile-menu">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
                <ul class="nav-menu" id="nav-menu">
                    <li class="nav-item"><a href="#riphah-values" class="nav-link">Riphah Values</a></li>
                    <li class="nav-item"><a href="#partner-marquee-section" class="nav-link">Partner Universities</a></li>
                    <li class="nav-item"><a href="#testimonials" class="nav-link">Testimonials</a></li>
                    <li class="nav-item"><a href="#virtual-tour" class="nav-link">Virtual Campus Tour</a></li>
                    <li class="nav-item"><a href="#facilities" class="nav-link">Facilities</a></li>
                    <li class="nav-item"><a href="#documents" class="nav-link">Documents</a></li>
                    <li class="nav-item"><a href="#news-blogs" class="nav-link">News & Blogs</a></li>
                    <li class="nav-item" style="margin-top: 10px;"><a href="{{ route('login') }}" class="login-btn">Login</a></li>
                </ul>
            </menu>
        </div>
    </header>
    <section class="hero-slider position-relative">
        <div class="slider">
            <div class="slide active">
                <img src="{{ asset('public/assets/images/banner/DSC09398.JPG') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('public/assets/images/banner/ggc2.png') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('public/assets/images/banner/WhatsApp Image 2025-04-14 at 16.24.29_1ae0dcdb.jpg') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('public/assets/images/banner/WhatsApp Image 2025-04-14 at 16.24.29_fe42c9a1.jpg') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('public/assets/images/banner/WhatsApp Image 2025-04-14 at 16.24.30_483be31c.jpg') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('public/assets/images/banner/WhatsApp Image 2025-04-14 at 16.24.30_90390c8e.jpg') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('public/assets/images/banner/WhatsApp Image 2025-04-14 at 16.24.30_c0cf984c.jpg') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('public/assets/images/banner/WhatsApp Image 2025-04-14 at 16.24.31_de13da01.jpg') }}" alt="">
            </div>
    
            <div class="slider-dots">
                <span class="dot active" data-slide="0"></span>
                <span class="dot" data-slide="1"></span>
                <span class="dot" data-slide="2"></span>
                <span class="dot" data-slide="3"></span>
                <span class="dot" data-slide="4"></span>
                <span class="dot" data-slide="5"></span>
                <span class="dot" data-slide="6"></span>
                <span class="dot" data-slide="7"></span>
            </div>
        </div>
        <div class="slider-overlay-content text-left">
            <h1 class="main-heading">International Student Exchange Program</h1>
            <p class="sub-heading">Your Global Journey Begins Here – Discover New Cultures with Riphah Exchange.</p>
            <a href="{{ route('login')}}" class="btn btn-primary mt-3">Apply Now</a>
        </div>
    </section>
    
    <!-- Partner Universities Marquee Section -->
    <section id="partner-marquee-section" class="partner-marquee wow animate__fadeIn" data-wow-duration="9s" data-wow-delay="0.9s">
        <div class="container-fluid px-0">
            <div class="partner-marquee-header text-center mb-4 wow animate__fadeInDown" data-wow-delay="0.9s">
                <h2 class="section-title partner-marquee-title">Our Partner Universities</h2>
                <p class="partner-marquee-subtitle">Collaborating with prestigious institutions worldwide</p>
            </div>

            <div class="partner-marquee-container">
                <div class="partner-marquee-track">
                    @foreach ($partnerunilogo as $partner_logo)
                        @if($partner_logo->university_logo)
                            <div class="partner-marquee-item wow animate__zoomIn" data-wow-delay="{{ $loop->index * 0.1 }}s">
                                <div class="partner-marquee-logo-card">
                                    <div class="partner-marquee-logo-container">
                                        <img src="{{ asset('public/uploads/signeduniversitieslogo/' . $partner_logo->university_logo) }}" 
                                            alt="{{ $partner_logo->university_name }}" 
                                            class="partner-marquee-logo"
                                            loading="lazy">
                                    </div>
                                    <div class="partner-marquee-reflection"></div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                    {{-- Duplicate for smooth loop --}}
                    @foreach ($partnerunilogo as $partner_logo)
                        @if($partner_logo->university_logo)
                            <div class="partner-marquee-item wow animate__zoomIn" data-wow-delay="{{ $loop->index * 0.1 }}s">
                                <div class="partner-marquee-logo-card">
                                    <div class="partner-marquee-logo-container">
                                        <img src="{{ asset('public/uploads/signeduniversitieslogo/' . $partner_logo->university_logo) }}" 
                                            alt="{{ $partner_logo->university_name }}" 
                                            class="partner-marquee-logo"
                                            loading="lazy">
                                    </div>
                                    <div class="partner-marquee-reflection"></div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section id="riphah-values" class="values-section">
        <div class="values-overlay">
            <h2 class="section-title wow animate__fadeInDown">Our Core Values</h2>
            <p class="section-subtitle wow animate__fadeIn" data-wow-delay="0.2s">Guiding Principles That Define Riphah International University</p>
            
            <div class="values-grid">
                <!-- Value 1 -->
                <div class="value-card wow animate__fadeInLeft" data-wow-delay="0.3s">
                    <div class="value-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="value-title">Academic Excellence</h3>
                    <p class="value-description">Commitment to highest standards of teaching, learning and research</p>
                    <div class="value-wave"></div>
                </div>
                
                <!-- Value 2 -->
                <div class="value-card wow animate__fadeInUp" data-wow-delay="0.4s">
                    <div class="value-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3 class="value-title">Islamic Ethics</h3>
                    <p class="value-description">Promoting integrity, honesty and moral values in all endeavors</p>
                    <div class="value-wave"></div>
                </div>
                
                <!-- Value 3 -->
                <div class="value-card wow animate__fadeInRight" data-wow-delay="0.5s">
                    <div class="value-icon">
                        <i class="fas fa-globe-asia"></i>
                    </div>
                    <h3 class="value-title">Social Responsibility</h3>
                    <p class="value-description">Developing solutions for community challenges through education</p>
                    <div class="value-wave"></div>
                </div>
                
                <!-- Value 4 -->
                <div class="value-card wow animate__fadeInLeft" data-wow-delay="0.6s">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3 class="value-title">Innovation</h3>
                    <p class="value-description">Encouraging creative thinking and cutting-edge research</p>
                    <div class="value-wave"></div>
                </div>
                
                <!-- Value 5 -->
                <div class="value-card wow animate__fadeInUp" data-wow-delay="0.7s">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="value-title">Inclusivity</h3>
                    <p class="value-description">Welcoming diversity and fostering an environment of respect</p>
                    <div class="value-wave"></div>
                </div>
                
                <!-- Value 6 -->
                <div class="value-card wow animate__fadeInRight" data-wow-delay="0.8s">
                    <div class="value-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="value-title">Service to Humanity</h3>
                    <p class="value-description">Dedication to improving lives through knowledge and action</p>
                    <div class="value-wave"></div>
                </div>
            </div>
        </div>
    </section>
    <section id="testimonials" class="section wow animate__fadeIn" data-wow-delay="0.2s">
        <h2 class="section-title wow animate__fadeInUp" style="color: #2c3e50">Student Testimonials</h2>
        <div class="testimonials-slider wow animate__fadeInUp" data-wow-delay="0.3s">
            <div class="video-slider">
                <div class="video-container">
                    <iframe id="testimonial-video" src="https://www.youtube.com/embed/PDQ5GFBbBBo?rel=0" allowfullscreen></iframe>
                </div>
                <div class="slider-nav">
                    <div class="slider-dot active" data-video="https://www.youtube.com/embed/PDQ5GFBbBBo"></div>
                    <div class="slider-dot" data-video="https://www.youtube.com/embed/bUqHndZXluo"></div>
                    <div class="slider-dot" data-video="https://www.youtube.com/embed/DajG_kl7oLw"></div>
                    <div class="slider-dot" data-video="https://www.youtube.com/embed/R7EtgXAYdxE"></div>
                </div>
            </div>
        </div>
    </section>
    <section id="virtual-tour" class="virtual-tour-section wow animate__fadeIn" data-wow-delay="0.3s">
        <h2 class="section-title wow animate__fadeInUp" style="color: #2c3e50">Virtual Campus Tour</h2>
        <div class="tour-grid">
            <div class="tour-card wow animate__fadeInLeft" data-wow-delay="0.4s">
                <div class="tour-video-container">
                    <iframe src="https://www.riphah.edu.pk/vt/Ripha%20gulberg%20final%202022/" allowfullscreen></iframe>
                </div>
                <div class="tour-content">
                    <h3 class="tour-title">Gulberg Campus</h3>
                    <p class="tour-description">Explore our main campus located in the heart of Islamabad</p>
                    <a href="https://www.riphah.edu.pk/vt/Ripha%20gulberg%20final%202022/" class="tour-btn" target="_blank">View Tour</a>
                </div>
            </div>
            
            <div class="tour-card wow animate__fadeInRight" data-wow-delay="0.4s">
                <div class="tour-video-container">
                    <iframe src="https://www.riphah.edu.pk/vt/Ripha%20University%20virtual%20tours/raiwind%20campus/" allowfullscreen></iframe>
                </div>
                <div class="tour-content">
                    <h3 class="tour-title">Raiwind Campus</h3>
                    <p class="tour-description">Discover our beautiful campus in Raiwind</p>
                    <a href="https://www.riphah.edu.pk/vt/Ripha%20University%20virtual%20tours/raiwind%20campus/" class="tour-btn" target="_blank">View Tour</a>
                </div>
            </div>
        </div>
    </section>
    <section id="facilities" class="facilities-section wow animate__fadeIn" data-wow-delay="0.4s">
        <h2 class="section-title wow animate__fadeInUp" style="color: #2c3e50">Our Facilities</h2>
        <div class="row">
            <div class="col-md-6 wow animate__fadeInLeft" data-wow-delay="0.5s">
                <div class="facility-card">
                    <div class="facility-video-container">
                        <iframe src="https://www.youtube.com/embed/vXtYpBa5tMA?rel=0" allowfullscreen></iframe>
                    </div>
                    <div class="facility-content">
                        <h3 class="facility-title">Female Hostel</h3>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 wow animate__fadeInRight" data-wow-delay="0.5s">
                <div class="facility-card">
                    <div class="facility-video-container">
                        <iframe src="https://www.youtube.com/embed/tZ-vpbLhq6U?rel=0" allowfullscreen></iframe>
                    </div>
                    <div class="facility-content">
                        <h3 class="facility-title">Male Hostel</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="documents" class="documents-section wow animate__fadeIn" data-wow-delay="0.5s">
        <h2 class="section-title wow animate__fadeInUp" style="color: #2c3e50">Important Documents</h2>
        <div class="documents-grid">
            <div class="document-card wow animate__fadeInUp" data-wow-delay="0.6s">
                <div class="document-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="document-content">
                    <h3 class="document-title">Cost of Living</h3>
                    <p class="document-description">Detailed breakdown of living expenses for students</p>
                    <a href="{{ asset('public/assets/documents/cost-of-living.pdf') }}" class="document-btn" target="_blank">View Details</a>
                </div>
            </div>
            
            <div class="document-card wow animate__fadeInUp" data-wow-delay="0.7s">
                <div class="document-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="document-content">
                    <h3 class="document-title">Admissions Guidelines (International)</h3>
                    <p class="document-description">Complete guide for international students</p>
                    <a href="{{ asset('public/assets/documents/admissions-international.pdf') }}" class="document-btn" target="_blank">View Details</a>
                </div>
            </div>
            
            <div class="document-card wow animate__fadeInUp" data-wow-delay="0.8s">
                <div class="document-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="document-content">
                    <h3 class="document-title">Academic Guidelines</h3>
                    <p class="document-description">Riphah International University Exchange Students</p>
                    <a href="{{ asset('public/assets/documents/Exchange_Academic Guidelines_Cleaned_notes.docx') }}" class="document-btn" target="_blank">View Details</a>
                </div>
            </div>
        </div>
    </section>
    <!-- News and Blogs Section -->
<section id="news-blogs" class="news-section wow animate__fadeIn" data-wow-delay="0.6s">
    <div class="container">
        <h2 class="section-title wow animate__fadeInUp" style="color: #2c3e50">News & Announcements</h2>
        <p class="section-subtitle text-center mb-5 wow animate__fadeIn" data-wow-delay="0.3s">Stay updated with the latest from Riphah and HEC</p>
        
        <div class="news-tabs">
            <div class="tabs-header">
                <button class="tab-btn active" data-tab="university">
                    University News 
                    @if(!empty($newsCounts['university']))
                        <span class="badge">{{ $newsCounts['university'] }}</span>
                    @endif
                </button>
            
                <button class="tab-btn" data-tab="hec">
                    HEC Notices 
                    @if(!empty($newsCounts['hec']))
                        <span class="badge">{{ $newsCounts['hec'] }}</span>
                    @endif
                </button>
            
                <button class="tab-btn" data-tab="scholarships">
                    Scholarships 
                    @if(!empty($newsCounts['scholarship']))
                        <span class="badge">{{ $newsCounts['scholarship'] }}</span>
                    @endif
                </button>
            
                <button class="tab-btn" data-tab="events">
                    Events 
                    @if(!empty($newsCounts['events']))
                        <span class="badge">{{ $newsCounts['events'] }}</span>
                    @endif
                </button>
            </div>
            
            <div class="tabs-content">
                <div class="tab-pane active" id="university">
                    <div class="news-grid">
                        @if($news['university'] ?? [])
                        @foreach($news['university'] ?? [] as $item)
                            <div class="news-card wow animate__fadeInUp" data-wow-delay="0.4s">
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
                                        <span class="news-category">University News</span>
                                        <span class="news-date">{{ \Carbon\Carbon::parse($item->date)->format('F d, Y') }}</span>
                                    </div>
                                    <h3 class="news-title">{{ $item->title }}</h3>
                                    <p class="news-excerpt">{{ Str::limit($item->excerpt, 100) }}</p>
                                    <a href="{{ route('showallnews') }}" class="news-link">{{ $item->action_text }} <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        @endforeach
                        @else
                            <div style="padding: 150px 0px;">
                                <h4 style="text-align: center;color: #63717eb3;padding-left: 110px;">No data found.</h4>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="tab-pane" id="hec">
                    <div class="news-grid">
                        @if($news['hec'] ?? [])
                            @foreach($news['hec'] as $hec_item)
                                <div class="news-card wow animate__fadeInUp" data-wow-delay="0.4s">
                                    <div class="news-image">
                                        <img src="{{ asset('public/uploads/news&blogs/'.$hec_item->image) }}" alt="{{ $hec_item->title }}">
                                        @if($hec_item->badge_text)
                                            <div class="news-badge {{ $hec_item->badge_color ?? 'default' }}">
                                                {{ $hec_item->badge_text }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="news-content">
                                        <div class="news-meta">
                                            <span class="news-category">HEC Notice</span>
                                            <span class="news-date">{{ \Carbon\Carbon::parse($hec_item->date)->format('F d, Y') }}</span>
                                        </div>
                                        <h3 class="news-title">{{ $hec_item->title }}</h3>
                                        <p class="news-excerpt">{{ Str::limit($hec_item->excerpt, 100) }}</p>
                                        <a href="{{ route('showallnews') }}" class="news-link">{{ $hec_item->action_text }} <i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div style="padding: 150px 0px;">
                                <h4 style="text-align: center;color: #63717eb3;padding-left: 110px;">No data found.</h4>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Scholarships Tab -->
                <div class="tab-pane" id="scholarships">
                    <div class="news-grid">
                        @if($news['scholarship'] ?? [])
                            @foreach ($news['scholarship'] as $scholarship_item)
                                <div class="news-card wow animate__fadeInUp" data-wow-delay="0.4s">
                                    <div class="news-image">
                                        <img src="{{ asset('public/uploads/news&blogs/'.$scholarship_item->image) }}" alt="{{ $scholarship_item->title }}">
                                        @if($scholarship_item->badge_text)
                                            <div class="news-badge {{ $scholarship_item->badge_color ?? 'default' }}">
                                                {{ $scholarship_item->badge_text }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="news-content">
                                        <div class="news-meta">
                                            <span class="news-category">{{ ucfirst($scholarship_item->category) }}</span>
                                            <span class="news-date">{{ \Carbon\Carbon::parse($scholarship_item->date)->format('F d, Y') }}</span>
                                        </div>
                                        <h3 class="news-title">{{ $scholarship_item->title }}</h3>
                                        <p class="news-excerpt">{{ Str::limit($scholarship_item->excerpt, 100) }}</p>
                                        <a href="{{ route('showallnews') }}" class="news-link">{{ $scholarship_item->action_text }} <i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div style="padding: 150px 0px;">
                                <h4 style="text-align: center;color: #63717eb3;padding-left: 110px;">No data found.</h4>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Events Tab -->
                <div class="tab-pane" id="events">
                    <div class="news-grid">
                        @if($news['event'] ?? [])
                            @foreach ($news['event'] as $event_item)
                                <div class="news-card wow animate__fadeInUp" data-wow-delay="0.4s">
                                    <div class="news-image">
                                        <img src="{{ asset('public/uploads/news&blogs/'.$event_item->image) }}" alt="{{ $event_item->title }}">
                                        @if($event_item->badge_text)
                                            <div class="news-badge {{ $event_item->badge_color ?? 'default' }}">
                                                {{ $event_item->badge_text }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="news-content">
                                        <div class="news-meta">
                                            <span class="news-category">{{ ucfirst($event_item->category) }}</span>
                                            <span class="news-date">{{ \Carbon\Carbon::parse($event_item->date)->format('F d, Y') }}</span>
                                        </div>
                                        <h3 class="news-title">{{ $event_item->title }}</h3>
                                        <p class="news-excerpt">{{ Str::limit($event_item->excerpt, 100) }}</p>
                                        <a href="{{ route('showallnews') }}" class="news-link">{{ $event_item->action_text }} <i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div style="padding: 150px 0px;">
                                <h4 style="text-align: center;color: #63717eb3;padding-left: 110px;">No data found.</h4>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4 wow animate__fadeIn" data-wow-delay="0.7s">
            <a href="{{ route('showallnews')}}" class="view-all-btn">View All News & Announcements <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
    <footer class="footer wow animate__fadeIn mt-5" data-wow-delay="0.6s">
        <div class="footer-container">
            <div class="footer-brand">
                <img src="{{ asset('public/assets/images/Group-367-300x88.webp') }}" alt="Riphah Logo" class="footer-logo">
                <p class="footer-mission">"Promoting excellence in education, research, and community service with Islamic values."</p>
                <div class="social-icons">
                    <a href="https://www.facebook.com/RiphahUniversity" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/riphah" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.youtube.com/channel/UCZFC5laoDddv9S1u3Vzu8Og" class="social-icon" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-links-container">
                <div class="footer-links-col">
                    <h3 class="footer-heading">Quick Links</h3>
                    <ul class="footer-links-list">
                        <li><a href="https://riphah.edu.pk/about-oirc/" class="footer-link">About Us</a></li>
                        <li><a href="https://riphah.edu.pk/program-cdc-time-live-talk/" class="footer-link">Programs</a></li>
                        <li><a href="https://riphah.edu.pk/admission/" class="footer-link">Admissions</a></li>
                        <li><a href="https://riphah.edu.pk/research-areas-dell/" class="footer-link">Research</a></li>
                        <li><a href="https://riphah.edu.pk/news-and-announcement-eng/" class="footer-link">News & Events</a></li>
                    </ul>
                </div>
                
                <div class="footer-links-col">
                    <h3 class="footer-heading">Resources</h3>
                    <ul class="footer-links-list">
                        <li><a href="https://riphah.edu.pk/academic-calendar/" class="footer-link">Academic Calendar</a></li>
                        <li><a href="https://riphah.edu.pk/library" class="footer-link">Library</a></li>
                        <li><a href="https://riphah.rozee.pk/" class="footer-link">Careers</a></li>
                        <li><a href="https://riphah.edu.pk/alumni-comments/" class="footer-link">Alumni</a></li>
                        <li><a href="https://riphah.edu.pk/faqs/" class="footer-link">FAQs</a></li>
                    </ul>
                </div>
                
                <div class="footer-links-col">
                    <h3 class="footer-heading">Contact Us</h3>
                    <ul class="footer-contact-list">
                        <li>
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Islamabad Campus</strong>
                                    <p>Street 41 7th Ave, G-7/4, Islamabad, 44000</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Lahore Campus</strong>
                                    <p>13 km Raiwind Rd, Chamru Pur, Lahore, 54000</p>
                                </div>
                            </div>
                        </li>
                        <li><i class="fas fa-phone"></i> +92 51 111 510 510</li>
                        <li><i class="fas fa-envelope"></i> info@riphah.edu.pk</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 8:00 AM - 4:00 PM</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-bottom-container">
                <p class="copyright">© 2025 Riphah International University. All Rights Reserved.</p>
                <div class="footer-legal">
                    <a href="https://rio.riphah.edu.pk/privacy-policy" class="legal-link">Privacy Policy</a>
                    <a href="#" class="legal-link">Terms of Service</a>
                    <a href="https://riphah.edu.pk/accessibility" class="legal-link">Accessibility</a>
                </div>
            </div>
        </div>
    </footer>
    <div class="whatsapp-container">
        <div class="wa__btn_popup_txt">
            <span><strong>Need Help?</strong></span>
            <span class="whatsapp-close"><i class="fas fa-times"></i></span>
        </div>
        <div class="whatsapp-button">
            <i class="fab fa-whatsapp"></i>
        </div>
        <div class="whatsapp-popup">
            <div class="popup-header">
                <span>Start a Conversation</span>
                <span class="close-popup"><i class="fas fa-times"></i></span>
            </div>
            <div class="mb-2" style="font-size: 11px; color:#a5abb7; font-weight:500; padding: 0 3px;" >The team typically replies in a few minutes.</div>
            <div class="popup-content">
                <a href="https://wa.me/923086510344" target="_blank" class="whatsapp-link">
                    <svg width="48px" height="48px" class="nta-whatsapp-default-avatar" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                        <path style="fill:#EDEDED;" d="M0,512l35.31-128C12.359,344.276,0,300.138,0,254.234C0,114.759,114.759,0,255.117,0
                        S512,114.759,512,254.234S395.476,512,255.117,512c-44.138,0-86.51-14.124-124.469-35.31L0,512z"></path>
                        <path style="fill:#55CD6C;" d="M137.71,430.786l7.945,4.414c32.662,20.303,70.621,32.662,110.345,32.662
                        c115.641,0,211.862-96.221,211.862-213.628S371.641,44.138,255.117,44.138S44.138,137.71,44.138,254.234
                        c0,40.607,11.476,80.331,32.662,113.876l5.297,7.945l-20.303,74.152L137.71,430.786z"></path>
                        <path style="fill:#FEFEFE;" d="M187.145,135.945l-16.772-0.883c-5.297,0-10.593,1.766-14.124,5.297
                        c-7.945,7.062-21.186,20.303-24.717,37.959c-6.179,26.483,3.531,58.262,26.483,90.041s67.09,82.979,144.772,105.048
                        c24.717,7.062,44.138,2.648,60.028-7.062c12.359-7.945,20.303-20.303,22.952-33.545l2.648-12.359
                        c0.883-3.531-0.883-7.945-4.414-9.71l-55.614-25.6c-3.531-1.766-7.945-0.883-10.593,2.648l-22.069,28.248
                        c-1.766,1.766-4.414,2.648-7.062,1.766c-15.007-5.297-65.324-26.483-92.69-79.448c-0.883-2.648-0.883-5.297,0.883-7.062
                        l21.186-23.834c1.766-2.648,2.648-6.179,1.766-8.828l-25.6-57.379C193.324,138.593,190.676,135.945,187.145,135.945"></path>
                    </svg>
                    <span class="text-dark">RIO Office</span><i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </div>
    <script src="{{asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{asset('public/assets/js/jquery.min.js') }}"></script>
    <script src="{{asset('public/assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{asset('public/assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{asset('public/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <script src="{{asset('public/assets/js/wow/wow.min.js') }}"></script>
    <script>
        new WOW().init();
    </script>
    <script>
        $(document).ready(function() {
            $('.slider-dot').click(function() {
                $('.slider-dot').removeClass('active');
                $(this).addClass('active');
                var videoUrl = $(this).data('video');
                $('#testimonial-video').attr('src', videoUrl);
            });
        
            $('a[href*="#"]').on('click', function(e) {
                $('#mobile-menu').removeClass('active');
                $('#nav-menu').removeClass('active');
                document.body.classList.remove('no-scroll');
                if ($(this.hash).length) {
                    e.preventDefault();
                    $('html, body').animate(
                        {
                            scrollTop: $(this.hash).offset().top - 70,
                        },
                        500,
                        'linear'
                    );
                }
            });
            $(window).scroll(function() {
                if ($(this).scrollTop() > 300) {
                    $('#backToTop').addClass('active');
                } else {
                    $('#backToTop').removeClass('active');
                }
            });
            
            $('#backToTop').click(function() {
                $('html, body').animate({scrollTop: 0}, 'smooth');
                return false;
            });
            $('#mobile-menu').click(function(e) {
                e.stopPropagation();
                $(this).toggleClass('active');
                $('#nav-menu').toggleClass('active');
                $('body').toggleClass('no-scroll');
            });
            $('.nav-link, .login-btn').click(function() {
                $('#mobile-menu').removeClass('active');
                $('#nav-menu').removeClass('active');
                $('body').removeClass('no-scroll');
            });
            $(document).click(function(e) {
                if (!$(e.target).closest('#nav-menu, #mobile-menu').length) {
                    $('#mobile-menu').removeClass('active');
                    $('#nav-menu').removeClass('active');
                    $('body').removeClass('no-scroll');
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new WOW({
                boxClass: 'wow',
                animateClass: 'animate__animated',
                offset: 100,
                mobile: true,
                live: true,
                scrollContainer: null
            }).init();
            let lastScroll = 0;
            let scrollTimeout;
            const header = document.querySelector('.fixed-header');

            window.addEventListener('scroll', function () {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(function () {
                    const currentScroll = window.pageYOffset;

                    if (currentScroll <= 0) {
                        header.classList.remove('hide');
                        return;
                    }

                    if (currentScroll > lastScroll && !header.classList.contains('hide')) {
                        header.classList.add('hide');
                    } else if (currentScroll < lastScroll && header.classList.contains('hide')) {
                        header.classList.remove('hide');
                    }

                    lastScroll = currentScroll;
                }, 100);
            });
        });
    </script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        const prevArrow = document.querySelector('.prev-arrow');
        const nextArrow = document.querySelector('.next-arrow');
        const slider = document.querySelector('.slider');

        let currentSlide = 0;
        let slideInterval;
        const slideDuration = 3000; // 3 seconds

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            currentSlide = (index + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');

            resetSlideTimer();
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function startSlideTimer() {
            slideInterval = setInterval(nextSlide, slideDuration);
        }

        function resetSlideTimer() {
            clearInterval(slideInterval);
            startSlideTimer();
        }

        // Dot click events
        dots.forEach(dot => {
            dot.addEventListener('click', function () {
                const slideIndex = parseInt(this.getAttribute('data-slide'));
                showSlide(slideIndex);
            });
        });
        if (nextArrow) nextArrow.addEventListener('click', nextSlide);
        if (prevArrow) prevArrow.addEventListener('click', prevSlide);

       
        if (slider) {
            slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
            slider.addEventListener('mouseleave', startSlideTimer);
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') {
                prevSlide();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
            }
        });

        function initSlider() {
            showSlide(0);
        }

        initSlider();
    });
</script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const whatsappContainer = document.querySelector('.whatsapp-container');
            const whatsappButton = document.querySelector('.whatsapp-button');
            const whatsappPopup = document.querySelector('.whatsapp-popup');
            const closePopup = document.querySelector('.close-popup');
            const hoverClose = document.querySelector('.whatsapp-close');
            
            whatsappButton.addEventListener('click', function(e) {
                e.stopPropagation();
                whatsappPopup.classList.toggle('active');
            });
            
            closePopup.addEventListener('click', function(e) {
                e.stopPropagation();
                whatsappPopup.classList.remove('active');
            });
            
            hoverClose.addEventListener('click', function(e) {
                e.stopPropagation();
                const popup = this.closest('.wa__btn_popup_txt');
                popup.style.transform = 'translateX(20px)';
                popup.style.opacity = '0';
            });
            
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.whatsapp-container')) {
                    whatsappPopup.classList.remove('active');
                }
            });
            
            if (window.innerWidth <= 768) {
                let tapped = false;
                whatsappButton.addEventListener('click', function(e) {
                    if (!tapped) {
                        tapped = true;
                        setTimeout(() => { tapped = false; }, 300);
                        return;
                    }
                    e.preventDefault();
                    whatsappContainer.classList.toggle('mobile-hover');
                });
            }
        });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabPanes = document.querySelectorAll('.tab-pane');
        
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tabBtns.forEach(b => b.classList.remove('active'));
                tabPanes.forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
        if (!document.querySelector('.tab-btn.active')) {
            tabBtns[0].classList.add('active');
            tabPanes[0].classList.add('active');
        }
    });

</script>
</body>
</html>