@extends('layouts.app')

@section('title', 'Portofolio')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body {
        background: linear-gradient(135deg, #f9f2e7 0%, #fbf7ec 100%);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
        font-family: 'Comic Neue', Arial, sans-serif;
        color: #3a2419;
    }

    /* Floating Elements */
    .floating-element {
        position: absolute;
        border-radius: 50%;
        opacity: 0.1;
        z-index: 0;
    }
    .floating-1 {
        width: 120px;
        height: 120px;
        background: #e57272;
        top: 10%;
        left: 5%;
        animation: float 15s ease-in-out infinite;
    }
    .floating-2 {
        width: 80px;
        height: 80px;
        background: #f4d35e;
        bottom: 15%;
        right: 8%;
        animation: float 12s ease-in-out infinite reverse;
    }
    .floating-3 {
        width: 60px;
        height: 60px;
        background: #6a8caf;
        top: 60%;
        left: 10%;
        animation: float 18s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        50% {
            transform: translateY(-20px) rotate(10deg);
        }
    }

    .clipboard {
        position: relative;
        z-index: 1;
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }

    .paperclip {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 60px;
        background: #b29e8c;
        clip-path: polygon(0 0, 100% 0, 85% 15%, 15% 15%, 15% 85%, 85% 85%, 85% 15%, 100% 30%, 100% 100%, 0 100%, 0 30%, 15% 15%);
        z-index: 2;
    }

    .tag {
        position: absolute;
        top: 15px;
        right: 25px;
        background: #ec6262;
        color: #fff;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 6px 14px;
        border-radius: 3px;
        clip-path: polygon(10% 0%, 90% 0%, 100% 38%, 100% 100%, 0% 100%, 0% 38%);
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        user-select: none;
        box-shadow: 2px 2px 0 #b84a4a;
        transform: rotate(2deg);
        z-index: 3;
    }

    .page-header {
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
    }

    .page-title {
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        font-size: 2.8rem;
        color: #3a2419;
        font-weight: bold;
        margin-bottom: 0.5rem;
        position: relative;
        display: inline-block;
    }

    .page-title::after {
        content: "";
        position: absolute;
        bottom: -8px;
        left: 15%;
        width: 70%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #f4d35e, transparent);
    }

    .page-subtitle {
        font-size: 1.1rem;
        color: #7a5a38;
        margin-top: 1rem;
    }

    .portfolio-container {
        background: #fff8e7;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 
            6px 6px 15px #cfbfa6cc,
            0 0 0 10px rgba(255, 248, 231, 0.5);
        border: 3px solid #7a5a38;
        position: relative;
        overflow: hidden;
    }

    /* Corner Decorations */
    .corner-decoration {
        position: absolute;
        width: 25px;
        height: 25px;
        z-index: 1;
    }
    .corner-tl {
        top: -3px;
        left: -3px;
        border-top: 6px solid #e57272;
        border-left: 6px solid #e57272;
        border-top-left-radius: 6px;
    }
    .corner-tr {
        top: -3px;
        right: -3px;
        border-top: 6px solid #f4d35e;
        border-right: 6px solid #f4d35e;
        border-top-right-radius: 6px;
    }
    .corner-bl {
        bottom: -3px;
        left: -3px;
        border-bottom: 6px solid #6a8caf;
        border-left: 6px solid #6a8caf;
        border-bottom-left-radius: 6px;
    }
    .corner-br {
        bottom: -3px;
        right: -3px;
        border-bottom: 6px solid #81ae51;
        border-right: 6px solid #81ae51;
        border-bottom-right-radius: 6px;
    }

    .github-link {
        text-align: center;
        margin-bottom: 2rem;
    }

    .github-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        padding: 1rem 2.5rem;
        background: #6a8caf;
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-size: 1.2rem;
        font-weight: bold;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(106, 140, 175, 0.3);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .github-btn::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
        z-index: -1;
    }

    .github-btn:hover {
        background: #5a7c9f;
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(106, 140, 175, 0.4);
    }

    .github-btn:hover::before {
        left: 100%;
    }

    .portfolio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 1.8rem;
        margin-top: 1.5rem;
    }

    .portfolio-card {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        position: relative;
        opacity: 0;
        transform: translateY(20px);
        border: 2px solid #e57272;
    }

    .portfolio-card.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .portfolio-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .portfolio-card:nth-child(2n) {
        border-color: #f4d35e;
    }

    .portfolio-card:nth-child(3n) {
        border-color: #6a8caf;
    }

    .portfolio-card:nth-child(4n) {
        border-color: #81ae51;
    }

    .portfolio-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: linear-gradient(135deg, #e57272, #ec6262);
        transition: transform 0.3s ease;
    }

    .portfolio-card:hover .portfolio-image {
        transform: scale(1.05);
    }

    .portfolio-card:nth-child(2n) .portfolio-image {
        background: linear-gradient(135deg, #f4d35e, #e9c91f);
    }

    .portfolio-card:nth-child(3n) .portfolio-image {
        background: linear-gradient(135deg, #6a8caf, #5a7c9f);
    }

    .portfolio-card:nth-child(4n) .portfolio-image {
        background: linear-gradient(135deg, #81ae51, #719e41);
    }

    .portfolio-content {
        padding: 1.5rem;
    }

    .portfolio-title {
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        font-size: 1.4rem;
        color: #3a2419;
        font-weight: bold;
        margin-bottom: 0.8rem;
        line-height: 1.3;
    }

    .portfolio-description {
        color: #5a4a3a;
        line-height: 1.5;
        font-size: 0.95rem;
        margin-bottom: 1.2rem;
        background: rgba(255, 255, 255, 0.5);
        padding: 0.8rem;
        border-radius: 6px;
        border-left: 3px solid #b29e8c;
    }

    .portfolio-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.7rem 1.5rem;
        background: #e57272;
        color: white;
        text-decoration: none;
        border-radius: 20px;
        font-weight: bold;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 6px rgba(229, 114, 114, 0.3);
    }

    .portfolio-card:nth-child(2n) .portfolio-link {
        background: #f4d35e;
        color: #3a2419;
    }

    .portfolio-card:nth-child(3n) .portfolio-link {
        background: #6a8caf;
    }

    .portfolio-card:nth-child(4n) .portfolio-link {
        background: #81ae51;
    }

    .portfolio-link:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .portfolio-tag {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #e57272;
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-weight: bold;
        font-size: 0.8rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .portfolio-card:nth-child(2n) .portfolio-tag {
        background: #f4d35e;
        color: #3a2419;
    }

    .portfolio-card:nth-child(3n) .portfolio-tag {
        background: #6a8caf;
    }

    .portfolio-card:nth-child(4n) .portfolio-tag {
        background: #81ae51;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1.5rem;
        background: #f4d35e;
        border: 2px solid #765338;
        color: #3a2419;
        text-decoration: none;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: bold;
        margin-top: 1.5rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .back-button::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
        z-index: -1;
    }

    .back-button:hover {
        background: #e9c91f;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .back-button:hover::before {
        left: 100%;
    }

    @media (max-width: 768px) {
        .portfolio-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .portfolio-container {
            padding: 1.5rem;
        }

        .page-title {
            font-size: 2.2rem;
        }

        .floating-element {
            display: none;
        }

        .portfolio-image {
            height: 180px;
        }

        .portfolio-content {
            padding: 1.2rem;
        }

        .portfolio-title {
            font-size: 1.3rem;
        }
    }

    @media (max-width: 480px) {
        .clipboard {
            padding: 1rem;
        }

        .portfolio-container {
            padding: 1rem;
        }

        .portfolio-card {
            margin: 0 0.5rem;
        }

        .portfolio-image {
            height: 160px;
        }

        .portfolio-content {
            padding: 1rem;
        }

        .portfolio-title {
            font-size: 1.2rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .github-btn {
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
        }
    }
</style>
@endsection

@section('content')
<div class="floating-element floating-1"></div>
<div class="floating-element floating-2"></div>
<div class="floating-element floating-3"></div>

<div class="clipboard">
    <div class="paperclip"></div>
    <div class="tag">Portfolio</div>

    <div class="page-header">
        <h1 class="page-title"><i class="fas fa-palette"></i> Portofolio</h1>
        <p class="page-subtitle">Karya & Project Terbaik</p>
    </div>

    @if($biodata && $biodata->portofolio->count() > 0)
    <div class="portfolio-container">
        <div class="corner-decoration corner-tl"></div>
        <div class="corner-decoration corner-tr"></div>
        <div class="corner-decoration corner-bl"></div>
        <div class="corner-decoration corner-br"></div>

        @if($biodata->github)
        <div class="github-link">
            <a href="{{ $biodata->github }}" target="_blank" class="github-btn">
                <i class="fab fa-github"></i> Lihat GitHub Saya
            </a>
        </div>
        @endif

        <div class="portfolio-grid">
            @foreach($biodata->portofolio as $index => $porto)
            <div class="portfolio-card">
                <div class="portfolio-tag">Project {{ $index + 1 }}</div>
                @if($porto->gambar)
                <img src="{{ asset('storage/' . $porto->gambar) }}" alt="{{ $porto->judul }}" class="portfolio-image">
                @else
                <div class="portfolio-image"></div>
                @endif
                <div class="portfolio-content">
                    <h3 class="portfolio-title">{{ $porto->judul }}</h3>
                    <p class="portfolio-description">{{ $porto->deskripsi }}</p>
                    @if($porto->link)
                    <a href="{{ $porto->link }}" target="_blank" class="portfolio-link">
                        <i class="fas fa-external-link-alt"></i> Lihat Project
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ url('/') }}" class="back-button">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
    @else
    <div style="text-align: center; padding: 2rem; background: #fff8e7; border-radius: 12px; border: 2px solid #7a5a38; position: relative;">
        <div class="corner-decoration corner-tl"></div>
        <div class="corner-decoration corner-tr"></div>
        <div class="corner-decoration corner-bl"></div>
        <div class="corner-decoration corner-br"></div>
        <p style="font-size: 1.2rem; color: #7a5a38; margin-bottom: 1.5rem;">Belum ada data portofolio.</p>
        @if($biodata && $biodata->github)
        <div style="margin-bottom: 1.5rem;">
            <a href="{{ $biodata->github }}" target="_blank" class="github-btn">
                <i class="fab fa-github"></i> Lihat GitHub Saya
            </a>
        </div>
        @endif
        <a href="{{ url('/') }}" class="back-button">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Scroll animation for portfolio cards
    document.addEventListener('DOMContentLoaded', function() {
        const portfolioCards = document.querySelectorAll('.portfolio-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px'
        });

        portfolioCards.forEach(card => {
            observer.observe(card);
        });
    });
</script>
@endsection