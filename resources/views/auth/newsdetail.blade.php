<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $newsdetails->title }} | Riphah International University</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('public/assets/images/header.jpeg') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            line-height: 1.8;
        }
        
        .news-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 80px 0 40px;
            margin-bottom: 40px;
        }
        
        .back-btn {
            color: white;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            transition: var(--transition);
        }
        
        .back-btn:hover {
            color: rgba(255, 255, 255, 0.8);
            transform: translateX(-3px);
        }
        
        .news-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.3;
        }
        
        .news-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .news-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .news-image {
            border-radius: var(--border-radius);
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
        }
        
        .news-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: var(--transition);
        }
        
        .news-image:hover img {
            transform: scale(1.02);
        }
        
        .news-badge {
            background-color: var(--accent-color);
            color: white;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
        }
        
        .news-content {
            background-color: var(--white);
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: var(--box-shadow);
        }
        
        .news-excerpt {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 30px;
            font-weight: 500;
            border-left: 4px solid var(--accent-color);
            padding-left: 20px;
        }
        
        .news-body {
            font-size: 1.1rem;
        }
        
        .news-body p {
            margin-bottom: 1.5rem;
        }
        
        .news-body img {
            max-width: 100%;
            height: auto;
            border-radius: var(--border-radius);
            margin: 30px 0;
            box-shadow: var(--box-shadow);
        }
        
        .share-buttons {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .share-buttons h5 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .share-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            color: white;
            margin-right: 10px;
            transition: var(--transition);
        }
        
        .share-btn:hover {
            transform: translateY(-3px);
        }
        
        .facebook { background-color: #3b5998; }
        .twitter { background-color: #1da1f2; }
        .linkedin { background-color: #0077b5; }
        .whatsapp { background-color: #25d366; }
        
        @media (max-width: 768px) {
            .news-title {
                font-size: 2rem;
            }
            
            .news-content {
                padding: 25px;
            }
            
            .news-header {
                padding: 60px 0 30px;
            }
        }
        
        @media (max-width: 576px) {
            .news-title {
                font-size: 1.8rem;
            }
            
            .news-meta {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

<!-- News Header -->
<header class="news-header">
    <div class="container">
        <a href="{{ route('showallnews') }}" class="back-btn">
            <i class="fas fa-arrow-left me-2"></i> Back to All News
        </a>
        <h1 class="news-title">{{ $newsdetails->title }}</h1>
        <div class="news-meta">
            <div class="news-meta-item">
                <i class="far fa-calendar-alt"></i>
                <span>{{ \Carbon\Carbon::parse($newsdetails->publish_date)->format('F d, Y') }}</span>
            </div>
            <div class="news-meta-item">
                <i class="far fa-folder"></i>
                <span>{{ ucfirst($newsdetails->category) }}</span>
            </div>
            <div class="news-meta-item">
                <i class="far fa-eye"></i>
                <span>1,245 Views</span>
            </div>
        </div>
    </div>
</header>

<!-- News Content -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="news-image">
                <img src="{{ asset('public/uploads/news&blogs/'.$newsdetails->image) }}" class="img-fluid" alt="{{ $newsdetails->title }}">
            </div>
            
            @if($newsdetails->badge_text)
                <span class="news-badge">{{ $newsdetails->badge_text }}</span>
            @endif
            
            <div class="news-content">
                <div class="news-excerpt">
                    {{ $newsdetails->excerpt }}
                </div>
                
                <div class="news-body">
                    {!! nl2br(e($newsdetails->content)) !!}
                </div>
                
                <div class="share-buttons">
                    <h5>Share this news:</h5>
                    <a href="#" class="share-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="share-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="share-btn linkedin">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="share-btn whatsapp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5>Riphah International University</h5>
                <p>Committed to providing quality education with an Islamic perspective.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white">Home</a></li>
                    <li><a href="#" class="text-white">News</a></li>
                    <li><a href="#" class="text-white">Admissions</a></li>
                    <li><a href="#" class="text-white">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Contact Us</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-map-marker-alt me-2"></i> Sector I-14, Islamabad</li>
                    <li><i class="fas fa-phone me-2"></i> +92 51 111 510 510</li>
                    <li><i class="fas fa-envelope me-2"></i> info@riphah.edu.pk</li>
                </ul>
            </div>
        </div>
        <hr class="my-4 bg-light">
        <div class="text-center">
            <p class="mb-0">&copy; 2025 Riphah International University. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Social sharing functions
    document.querySelector('.share-btn.facebook').addEventListener('click', function() {
        window.open('https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(window.location.href), 'facebook-share-dialog', 'width=626,height=436');
        return false;
    });
    
    document.querySelector('.share-btn.twitter').addEventListener('click', function() {
        window.open('https://twitter.com/intent/tweet?text='+encodeURIComponent(document.title)+'&url='+encodeURIComponent(window.location.href), 'twitter-share-dialog', 'width=626,height=436');
        return false;
    });
    
    document.querySelector('.share-btn.linkedin').addEventListener('click', function() {
        window.open('https://www.linkedin.com/shareArticle?mini=true&url='+encodeURIComponent(window.location.href)+'&title='+encodeURIComponent(document.title), 'linkedin-share-dialog', 'width=626,height=436');
        return false;
    });
    
    document.querySelector('.share-btn.whatsapp').addEventListener('click', function() {
        window.open('https://wa.me/?text='+encodeURIComponent(document.title + ' ' + window.location.href), 'whatsapp-share-dialog', 'width=626,height=436');
        return false;
    });
</script>
</body>
</html>