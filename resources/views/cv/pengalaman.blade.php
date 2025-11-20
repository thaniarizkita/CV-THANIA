@extends('layouts.app')

@section('title', 'Pengalaman')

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

    .experience-container {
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

    .experience-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    .experience-card {
        background: rgba(255, 255, 255, 0.9);
        padding: 1.8rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-left: 4px solid #e57272;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        opacity: 0;
        transform: translateY(20px);
    }

    .experience-card.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .experience-card::before {
        content: '\f0b1';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        top: -15px;
        right: -15px;
        font-size: 6rem;
        opacity: 0.03;
        color: #7a5a38;
    }

    .experience-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .experience-card:nth-child(2n) {
        border-left-color: #f4d35e;
    }

    .experience-card:nth-child(3n) {
        border-left-color: #6a8caf;
    }

    .experience-card:nth-child(4n) {
        border-left-color: #81ae51;
    }

    .exp-header {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.2rem;
    }

    .exp-icon {
        font-size: 2.2rem;
        color: #7a5a38;
        transition: transform 0.3s ease;
        flex-shrink: 0;
    }

    .experience-card:hover .exp-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .exp-title {
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        font-size: 1.4rem;
        color: #3a2419;
        font-weight: bold;
        margin-bottom: 0.3rem;
        line-height: 1.3;
    }

    .exp-organization {
        font-size: 1.1rem;
        color: #6a8caf;
        font-weight: 600;
        line-height: 1.3;
    }

    .exp-year {
        display: inline-block;
        background: #e57272;
        color: white;
        padding: 0.4rem 1rem;
        border-radius: 15px;
        font-weight: bold;
        margin-bottom: 1rem;
        font-size: 0.85rem;
        box-shadow: 0 2px 6px rgba(229, 114, 114, 0.3);
    }

    .experience-card:nth-child(2n) .exp-year {
        background: #f4d35e;
        color: #3a2419;
    }

    .experience-card:nth-child(3n) .exp-year {
        background: #6a8caf;
    }

    .experience-card:nth-child(4n) .exp-year {
        background: #81ae51;
    }

    .exp-description {
        color: #5a4a3a;
        line-height: 1.6;
        font-size: 0.95rem;
        background: rgba(255, 255, 255, 0.5);
        padding: 1rem;
        border-radius: 8px;
        border-left: 3px solid #b29e8c;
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
        .experience-grid {
            grid-template-columns: 1fr;
            gap: 1.2rem;
        }

        .experience-container {
            padding: 1.5rem;
        }

        .page-title {
            font-size: 2.2rem;
        }

        .floating-element {
            display: none;
        }

        .exp-header {
            gap: 0.8rem;
        }

        .exp-icon {
            font-size: 1.8rem;
        }

        .exp-title {
            font-size: 1.3rem;
        }

        .exp-organization {
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .clipboard {
            padding: 1rem;
        }

        .experience-container {
            padding: 1rem;
        }

        .experience-card {
            padding: 1.5rem;
        }

        .exp-title {
            font-size: 1.2rem;
        }

        .exp-organization {
            font-size: 0.95rem;
        }

        .page-title {
            font-size: 2rem;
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
    <div class="tag">Experience</div>

    <div class="page-header">
        <h1 class="page-title"><i class="fas fa-briefcase"></i> Pengalaman</h1>
        <p class="page-subtitle">Perjalanan Profesional & Organisasi</p>
    </div>

    @if($biodata && $biodata->pengalaman->count() > 0)
    <div class="experience-container">
        <div class="corner-decoration corner-tl"></div>
        <div class="corner-decoration corner-tr"></div>
        <div class="corner-decoration corner-bl"></div>
        <div class="corner-decoration corner-br"></div>

        <div class="experience-grid">
            @foreach($biodata->pengalaman as $exp)
            <div class="experience-card">
                <div class="exp-header">
                    <div class="exp-icon">
                        @php
                            $posisi = strtolower($exp->posisi);
                            $icons = [
                                'manager' => 'fas fa-user-tie',
                                'lead' => 'fas fa-chess-queen',
                                'developer' => 'fas fa-code',
                                'designer' => 'fas fa-palette',
                                'analyst' => 'fas fa-chart-line',
                                'coordinator' => 'fas fa-users',
                                'volunteer' => 'fas fa-hands-helping',
                                'trainer' => 'fas fa-chalkboard-teacher',
                                'writer' => 'fas fa-pen-fancy',
                                'researcher' => 'fas fa-microscope'
                            ];
                            
                            $icon = 'fas fa-briefcase';
                            foreach ($icons as $key => $value) {
                                if (str_contains($posisi, $key)) {
                                    $icon = $value;
                                    break;
                                }
                            }
                        @endphp
                        <i class="{{ $icon }}"></i>
                    </div>
                    <div>
                        <h3 class="exp-title">{{ $exp->posisi }}</h3>
                        <p class="exp-organization">{{ $exp->organisasi }}</p>
                    </div>
                </div>
                <span class="exp-year">{{ $exp->tahun }}</span>
                @if($exp->deskripsi)
                <p class="exp-description">{{ $exp->deskripsi }}</p>
                @endif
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
        <p style="font-size: 1.2rem; color: #7a5a38; margin-bottom: 1.5rem;">Belum ada data pengalaman.</p>
        <a href="{{ url('/') }}" class="back-button">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Scroll animation for experience cards
    document.addEventListener('DOMContentLoaded', function() {
        const experienceCards = document.querySelectorAll('.experience-card');
        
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

        experienceCards.forEach(card => {
            observer.observe(card);
        });
    });
</script>
@endsection