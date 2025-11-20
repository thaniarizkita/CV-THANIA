@extends('layouts.app')

@section('title', 'Pendidikan')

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
        max-width: 1000px;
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

    .timeline-container {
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

    .timeline {
        position: relative;
        padding: 1.5rem 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, #6a8caf, #5a7c9f);
        transform: translateX(-50%);
        border-radius: 2px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
        display: flex;
        justify-content: flex-end;
        width: 100%;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s ease;
    }

    .timeline-item.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .timeline-item:nth-child(even) {
        justify-content: flex-start;
    }

    .timeline-content {
        width: 42%;
        background: rgba(255, 255, 255, 0.9);
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        position: relative;
        border: 2px solid #e57272;
        transition: all 0.3s ease;
    }

    .timeline-item:hover .timeline-content {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.12);
    }

    .timeline-item:nth-child(even) .timeline-content {
        border-color: #f4d35e;
    }

    .timeline-item:nth-child(3n) .timeline-content {
        border-color: #6a8caf;
    }

    .timeline-item:nth-child(4n) .timeline-content {
        border-color: #81ae51;
    }

    .timeline-dot {
        position: absolute;
        left: 50%;
        top: 25px;
        width: 20px;
        height: 20px;
        background: #e57272;
        border: 3px solid white;
        border-radius: 50%;
        transform: translateX(-50%);
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        z-index: 10;
        transition: all 0.3s ease;
    }

    .timeline-item:hover .timeline-dot {
        transform: translateX(-50%) scale(1.15);
    }

    .timeline-item:nth-child(even) .timeline-dot {
        background: #f4d35e;
    }

    .timeline-item:nth-child(3n) .timeline-dot {
        background: #6a8caf;
    }

    .timeline-item:nth-child(4n) .timeline-dot {
        background: #81ae51;
    }

    .edu-icon {
        font-size: 1.8rem;
        margin-bottom: 0.8rem;
        color: #7a5a38;
        transition: transform 0.3s ease;
    }

    .timeline-item:hover .edu-icon {
        transform: scale(1.05) rotate(5deg);
    }

    .edu-title {
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        font-size: 1.4rem;
        color: #3a2419;
        font-weight: bold;
        margin-bottom: 0.4rem;
        line-height: 1.3;
    }

    .edu-subtitle {
        font-size: 1rem;
        color: #6a8caf;
        font-weight: 600;
        margin-bottom: 0.4rem;
        line-height: 1.3;
    }

    .edu-year {
        display: inline-block;
        background: #e57272;
        color: white;
        padding: 0.3rem 1rem;
        border-radius: 15px;
        font-weight: bold;
        margin-bottom: 0.8rem;
        font-size: 0.8rem;
        box-shadow: 0 2px 6px rgba(229, 114, 114, 0.3);
    }

    .timeline-item:nth-child(even) .edu-year {
        background: #f4d35e;
        color: #3a2419;
    }

    .timeline-item:nth-child(3n) .edu-year {
        background: #6a8caf;
    }

    .timeline-item:nth-child(4n) .edu-year {
        background: #81ae51;
    }

    .edu-description {
        color: #5a4a3a;
        line-height: 1.5;
        font-size: 0.9rem;
        background: rgba(255, 255, 255, 0.5);
        padding: 0.8rem;
        border-radius: 6px;
        border-left: 3px solid #b29e8c;
        margin-top: 0.5rem;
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
        .timeline::before {
            left: 25px;
        }

        .timeline-item,
        .timeline-item:nth-child(even) {
            justify-content: flex-end;
        }

        .timeline-content {
            width: calc(100% - 60px);
            margin-left: 50px;
            padding: 1.2rem;
        }

        .timeline-dot {
            left: 25px;
            top: 20px;
        }

        .timeline-container {
            padding: 1.5rem;
        }

        .page-title {
            font-size: 2.2rem;
        }

        .floating-element {
            display: none;
        }

        .edu-title {
            font-size: 1.3rem;
        }

        .edu-subtitle {
            font-size: 0.95rem;
        }
    }

    @media (max-width: 480px) {
        .clipboard {
            padding: 1rem;
        }

        .timeline-container {
            padding: 1rem;
        }

        .timeline-content {
            width: calc(100% - 50px);
            margin-left: 40px;
            padding: 1rem;
        }

        .edu-title {
            font-size: 1.2rem;
        }

        .edu-subtitle {
            font-size: 0.9rem;
        }

        .edu-icon {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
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
    <div class="tag">Education</div>

    <div class="page-header">
        <h1 class="page-title"><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</h1>
        <p class="page-subtitle">Perjalanan Akademik & Pengembangan Diri</p>
    </div>

    @if($biodata && $biodata->pendidikan->count() > 0)
    <div class="timeline-container">
        <div class="corner-decoration corner-tl"></div>
        <div class="corner-decoration corner-tr"></div>
        <div class="corner-decoration corner-bl"></div>
        <div class="corner-decoration corner-br"></div>

        <div class="timeline">
            @foreach($biodata->pendidikan as $pend)
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="edu-icon">
                        @php
                            $eduType = strtolower($pend->jenis_pendidikan ?? '');
                            if (str_contains($eduType, 'sma') || str_contains($eduType, 'smk')) {
                                echo '<i class="fas fa-school"></i>';
                            } elseif (str_contains($eduType, 'd3') || str_contains($eduType, 'diploma')) {
                                echo '<i class="fas fa-user-graduate"></i>';
                            } elseif (str_contains($eduType, 's1') || str_contains($eduType, 'sarjana')) {
                                echo '<i class="fas fa-university"></i>';
                            } elseif (str_contains($eduType, 's2') || str_contains($eduType, 'magister')) {
                                echo '<i class="fas fa-graduation-cap"></i>';
                            } else {
                                echo '<i class="fas fa-book-open"></i>';
                            }
                        @endphp
                    </div>
                    <h3 class="edu-title">{{ $pend->institusi }}</h3>
                    <p class="edu-subtitle">{{ $pend->jurusan }}</p>
                    <span class="edu-year">{{ $pend->tahun_mulai }} - {{ $pend->tahun_selesai ?? 'Sekarang' }}</span>
                    @if($pend->deskripsi)
                    <p class="edu-description">{{ $pend->deskripsi }}</p>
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
        <p style="font-size: 1.2rem; color: #7a5a38; margin-bottom: 1.5rem;">Belum ada data pendidikan.</p>
        <a href="{{ url('/') }}" class="back-button">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Scroll animation for timeline items
    document.addEventListener('DOMContentLoaded', function() {
        const timelineItems = document.querySelectorAll('.timeline-item');
        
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

        timelineItems.forEach(item => {
            observer.observe(item);
        });
    });
</script>
@endsection