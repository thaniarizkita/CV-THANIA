@extends('layouts.app')

@section('title', 'Keahlian')

@section('styles')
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
        width: 80px;
        height: 80px;
        background: #e57272;
        top: 10%;
        left: 5%;
        animation: float 15s ease-in-out infinite;
    }
    .floating-2 {
        width: 60px;
        height: 60px;
        background: #f4d35e;
        bottom: 15%;
        right: 8%;
        animation: float 12s ease-in-out infinite reverse;
    }
    .floating-3 {
        width: 40px;
        height: 40px;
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
            transform: translateY(-15px) rotate(10deg);
        }
    }

    .clipboard {
        position: relative;
        z-index: 1;
        max-width: 900px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    .paperclip {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        width: 30px;
        height: 45px;
        background: #b29e8c;
        clip-path: polygon(0 0, 100% 0, 85% 15%, 15% 15%, 15% 85%, 85% 85%, 85% 15%, 100% 30%, 100% 100%, 0 100%, 0 30%, 15% 15%);
        z-index: 2;
    }

    .tag {
        position: absolute;
        top: 12px;
        right: 20px;
        background: #ec6262;
        color: #fff;
        font-weight: 700;
        font-size: 0.8rem;
        padding: 4px 10px;
        border-radius: 3px;
        clip-path: polygon(10% 0%, 90% 0%, 100% 38%, 100% 100%, 0% 100%, 0% 38%);
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        user-select: none;
        box-shadow: 1px 1px 0 #b84a4a;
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
        font-size: 2.5rem;
        color: #3a2419;
        font-weight: bold;
        margin-bottom: 0.3rem;
        position: relative;
        display: inline-block;
    }

    .page-title::after {
        content: "";
        position: absolute;
        bottom: -6px;
        left: 15%;
        width: 70%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #f4d35e, transparent);
    }

    .page-subtitle {
        font-size: 1rem;
        color: #7a5a38;
        margin-top: 1rem;
    }

    .skills-container {
        background: #fff8e7;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 
            4px 4px 12px #cfbfa6cc,
            0 0 0 8px rgba(255, 248, 231, 0.5);
        border: 2px solid #7a5a38;
        position: relative;
        overflow: hidden;
    }

    /* Corner Decorations */
    .corner-decoration {
        position: absolute;
        width: 20px;
        height: 20px;
        z-index: 1;
    }
    .corner-tl {
        top: -2px;
        left: -2px;
        border-top: 5px solid #e57272;
        border-left: 5px solid #e57272;
        border-top-left-radius: 5px;
    }
    .corner-tr {
        top: -2px;
        right: -2px;
        border-top: 5px solid #f4d35e;
        border-right: 5px solid #f4d35e;
        border-top-right-radius: 5px;
    }
    .corner-bl {
        bottom: -2px;
        left: -2px;
        border-bottom: 5px solid #6a8caf;
        border-left: 5px solid #6a8caf;
        border-bottom-left-radius: 5px;
    }
    .corner-br {
        bottom: -2px;
        right: -2px;
        border-bottom: 5px solid #81ae51;
        border-right: 5px solid #81ae51;
        border-bottom-right-radius: 5px;
    }

    .skill-item {
        margin-bottom: 1.5rem;
        background: rgba(255, 255, 255, 0.7);
        padding: 1.2rem;
        border-radius: 10px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .skill-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }

    .skill-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.8rem;
    }

    .skill-name {
        font-size: 1.1rem;
        color: #3a2419;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .skill-icon {
        font-size: 1.5rem;
        transition: transform 0.3s ease;
    }

    .skill-item:hover .skill-icon {
        transform: scale(1.1) rotate(8deg);
    }

    .skill-percentage {
        font-size: 1rem;
        color: #e57272;
        font-weight: bold;
        background: rgba(255, 255, 255, 0.8);
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        border: 1px solid #e57272;
    }

    .skill-bar-container {
        width: 100%;
        height: 20px;
        background: #f0f0f0;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #7a5a38;
    }

    .skill-bar {
        height: 100%;
        border-radius: 8px;
        transition: width 1.2s ease-in-out;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 10px;
        font-weight: bold;
        color: white;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        font-size: 0.8rem;
    }

    /* Different colors for skill bars */
    .skill-item:nth-child(1n) .skill-bar {
        background: linear-gradient(90deg, #e57272, #ec6262);
    }
    .skill-item:nth-child(2n) .skill-bar {
        background: linear-gradient(90deg, #f4d35e, #e9c91f);
    }
    .skill-item:nth-child(3n) .skill-bar {
        background: linear-gradient(90deg, #6a8caf, #5a7c9f);
    }
    .skill-item:nth-child(4n) .skill-bar {
        background: linear-gradient(90deg, #81ae51, #719e41);
    }
    .skill-item:nth-child(5n) .skill-bar {
        background: linear-gradient(90deg, #b29e8c, #a28e7c);
    }

    .skill-bar::after {
        content: '★';
        font-size: 0.9rem;
        margin-left: 3px;
        animation: sparkle 1.5s infinite;
    }

    @keyframes sparkle {
        0%, 100% { 
            opacity: 1; 
            transform: scale(1) rotate(0deg); 
        }
        50% { 
            opacity: 0.8; 
            transform: scale(1.2) rotate(180deg); 
        }
    }

    .skills-summary {
        margin-top: 2rem;
        text-align: center;
        padding: 1.8rem;
        background: linear-gradient(135deg, #6a8caf, #5a7c9f);
        border-radius: 12px;
        color: white;
        position: relative;
        overflow: hidden;
        border: 2px solid #5a7c9f;
    }

    .skills-summary::before {
        content: "";
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
        animation: shine 3s infinite;
    }

    @keyframes shine {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    .skills-summary h3 {
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        font-size: 1.6rem;
        margin-bottom: 0.8rem;
        position: relative;
        z-index: 1;
    }

    .skills-summary p {
        font-size: 0.95rem;
        opacity: 0.9;
        position: relative;
        z-index: 1;
        line-height: 1.4;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.7rem 1.5rem;
        background: #f4d35e;
        border: 2px solid #765338;
        color: #3a2419;
        text-decoration: none;
        border-radius: 20px;
        font-size: 0.95rem;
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
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .back-button:hover::before {
        left: 100%;
    }

    @media (max-width: 768px) {
        .skills-container {
            padding: 1.5rem;
        }

        .skill-header {
            flex-direction: column;
            gap: 0.8rem;
            align-items: flex-start;
        }

        .page-title {
            font-size: 2rem;
        }

        .floating-element {
            display: none;
        }

        .clipboard {
            padding: 1rem;
            max-width: 95%;
        }
    }

    @media (max-width: 480px) {
        .clipboard {
            padding: 0.8rem;
        }

        .skills-container {
            padding: 1rem;
        }

        .skill-item {
            padding: 1rem;
            margin-bottom: 1.2rem;
        }

        .skill-name {
            font-size: 1rem;
        }

        .skill-percentage {
            font-size: 0.9rem;
            padding: 0.2rem 0.6rem;
        }

        .skill-bar-container {
            height: 18px;
        }

        .page-title {
            font-size: 1.8rem;
        }

        .skills-summary {
            padding: 1.2rem;
        }

        .skills-summary h3 {
            font-size: 1.4rem;
        }

        .skills-summary p {
            font-size: 0.9rem;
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
    <div class="tag">Skills</div>

    <div class="page-header">
        <h1 class="page-title">⭐ Keahlian & Kompetensi</h1>
        <p class="page-subtitle">Kemampuan profesional yang terus dikembangkan</p>
    </div>

    @if($biodata && $biodata->keahlian->count() > 0)
    <div class="skills-container">
        <div class="corner-decoration corner-tl"></div>
        <div class="corner-decoration corner-tr"></div>
        <div class="corner-decoration corner-bl"></div>
        <div class="corner-decoration corner-br"></div>

        @foreach($biodata->keahlian as $skill)
        <div class="skill-item">
            <div class="skill-header">
                <span class="skill-name">
                    <span class="skill-icon">
                        @switch($loop->iteration % 5)
                            @case(1)🎨@break
                            @case(2)💻@break
                            @case(3)📱@break
                            @case(4)🎯@break
                            @default⭐@break
                        @endswitch
                    </span>
                    {{ $skill->nama_keahlian }}
                </span>
                <span class="skill-percentage">{{ $skill->level }}%</span>
            </div>
            <div class="skill-bar-container">
                <div class="skill-bar" style="width: {{ $skill->level }}%;">
                    <span style="font-size: 0.7rem;">{{ $skill->level }}%</span>
                </div>
            </div>
        </div>
        @endforeach

        <div class="skills-summary">
            <h3>🚀 Terus Berkembang & Belajar!</h3>
            <p>Selalu bersemangat untuk menguasai teknologi dan keterampilan baru dalam dunia desain dan pengembangan</p>
        </div>

        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ url('/') }}" class="back-button">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>
    @else
    <div style="text-align: center; padding: 2rem; background: #fff8e7; border-radius: 12px; border: 2px solid #7a5a38; position: relative;">
        <div class="corner-decoration corner-tl"></div>
        <div class="corner-decoration corner-tr"></div>
        <div class="corner-decoration corner-bl"></div>
        <div class="corner-decoration corner-br"></div>
        <p style="font-size: 1.2rem; color: #7a5a38; margin-bottom: 1.5rem;">Belum ada data keahlian.</p>
        <a href="{{ url('/') }}" class="back-button">
            ← Kembali ke Beranda
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Animate skill bars on page load
    window.addEventListener('load', function() {
        const skillBars = document.querySelectorAll('.skill-bar');
        skillBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.width = width;
            }, 100);
        });
    });

    // Add scroll animation for skill items
    document.addEventListener('DOMContentLoaded', function() {
        const skillItems = document.querySelectorAll('.skill-item');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });

        skillItems.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(15px)';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(item);
        });
    });
</script>
@endsection