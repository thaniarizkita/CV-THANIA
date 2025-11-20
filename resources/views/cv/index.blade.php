@extends('layouts.app')

@section('title', 'Home - CV')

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

    .hero-section {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 3rem;
        align-items: start;
        margin-bottom: 3rem;
    }

    .profile-card {
        background: #fff8e7;
        padding: 2.5rem 2rem;
        border-radius: 15px;
        box-shadow: 
            6px 6px 15px #cfbfa6cc,
            0 0 0 10px rgba(255, 248, 231, 0.5);
        text-align: center;
        position: relative;
        border: 3px solid #7a5a38;
        overflow: hidden;
    }

    /* Corner Decorations */
    .corner-decoration {
        position: absolute;
        width: 30px;
        height: 30px;
        z-index: 1;
    }
    .corner-tl {
        top: -3px;
        left: -3px;
        border-top: 8px solid #e57272;
        border-left: 8px solid #e57272;
        border-top-left-radius: 8px;
    }
    .corner-tr {
        top: -3px;
        right: -3px;
        border-top: 8px solid #f4d35e;
        border-right: 8px solid #f4d35e;
        border-top-right-radius: 8px;
    }
    .corner-bl {
        bottom: -3px;
        left: -3px;
        border-bottom: 8px solid #6a8caf;
        border-left: 8px solid #6a8caf;
        border-bottom-left-radius: 8px;
    }
    .corner-br {
        bottom: -3px;
        right: -3px;
        border-bottom: 8px solid #81ae51;
        border-right: 8px solid #81ae51;
        border-bottom-right-radius: 8px;
    }

    .profile-photo {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #e57272;
        margin-bottom: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .profile-photo:hover {
        transform: scale(1.05);
    }

    .profile-name {
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        font-size: 2.2rem;
        color: #3a2419;
        margin-bottom: 0.5rem;
        font-weight: bold;
        position: relative;
        display: inline-block;
    }

    .profile-name::after {
        content: "";
        position: absolute;
        bottom: -5px;
        left: 10%;
        width: 80%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #f4d35e, transparent);
    }

    .profile-title {
        font-size: 1.3rem;
        color: #7a5a38;
        margin-bottom: 1.5rem;
        font-weight: 600;
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 0.8rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .social-links a {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        background: #6a8caf;
        color: white;
        text-decoration: none;
        border-radius: 15px;
        font-size: 0.8rem;
        transition: all 0.3s;
        font-weight: 600;
        border: 1px solid transparent;
        min-width: 80px;
        justify-content: center;
    }

    .social-links a:hover {
        background: #5a7c9f;
        transform: translateY(-2px);
        box-shadow: 0 3px 8px rgba(106, 140, 175, 0.3);
        border-color: rgba(255, 255, 255, 0.2);
    }

    .social-links a:nth-child(2) {
        background: #81ae51;
    }

    .social-links a:nth-child(2):hover {
        background: #719e41;
    }

    .social-links a:nth-child(3) {
        background: #b29e8c;
    }

    .social-links a:nth-child(3):hover {
        background: #a28e7c;
    }

    .about-section {
        background: #fff8e7;
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 
            6px 6px 15px #cfbfa6cc,
            0 0 0 10px rgba(255, 248, 231, 0.5);
        border: 3px solid #7a5a38;
        position: relative;
        overflow: hidden;
    }

    .section-title {
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        font-size: 2.5rem;
        color: #3a2419;
        margin-bottom: 1.5rem;
        font-weight: bold;
        position: relative;
        display: inline-block;
    }

    .section-title::after {
        content: "✨";
        position: absolute;
        right: -35px;
        top: 0;
        font-size: 1.8rem;
        animation: sparkle 2s infinite;
    }

    @keyframes sparkle {
        0%, 100% { opacity: 0.7; transform: scale(1); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    .about-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #5a4a3a;
        margin-bottom: 1.5rem;
        background: rgba(255, 255, 255, 0.7);
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.2rem;
        margin-top: 1.5rem;
    }

    .info-item {
        background: rgba(255, 255, 255, 0.8);
        padding: 1.2rem;
        border-radius: 10px;
        border-left: 4px solid #e57272;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .info-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    .info-item:nth-child(2) {
        border-left-color: #f4d35e;
    }

    .info-item:nth-child(3) {
        border-left-color: #6a8caf;
    }

    .info-item:nth-child(4) {
        border-left-color: #81ae51;
    }

    .info-label {
        font-weight: bold;
        color: #7a5a38;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-value {
        color: #3a2419;
        font-weight: 500;
    }

    .contact-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        padding: 1.2rem 2.5rem;
        background: #f4d35e;
        border: 3px solid #765338;
        color: #3a2419;
        text-decoration: none;
        border-radius: 30px;
        font-size: 1.3rem;
        font-weight: bold;
        margin-top: 2rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .contact-btn::before {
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

    .contact-btn:hover {
        background: #e9c91f;
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .contact-btn:hover::before {
        left: 100%;
    }

    .quick-links {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-top: 3rem;
    }

    .quick-link-card {
        background: #fff8e7;
        padding: 2.5rem 2rem;
        border-radius: 15px;
        text-align: center;
        box-shadow: 
            6px 6px 15px #cfbfa6cc,
            0 0 0 10px rgba(255, 248, 231, 0.5);
        transition: all 0.3s;
        text-decoration: none;
        color: inherit;
        border: 3px solid #7a5a38;
        position: relative;
        overflow: hidden;
    }

    .quick-link-card:hover {
        transform: translateY(-10px);
        box-shadow: 
            0 15px 30px rgba(0,0,0,0.15),
            0 0 0 10px rgba(255, 248, 231, 0.5);
    }

    .quick-link-icon {
        font-size: 3.5rem;
        margin-bottom: 1.5rem;
        transition: transform 0.3s ease;
    }

    .quick-link-card:hover .quick-link-icon {
        transform: scale(1.2);
    }

    .quick-link-title {
        font-family: 'Fredoka One', cursive, Arial, sans-serif;
        font-size: 1.5rem;
        font-weight: bold;
        color: #3a2419;
        position: relative;
    }

    .quick-link-title::after {
        content: "";
        position: absolute;
        bottom: -8px;
        left: 25%;
        width: 50%;
        height: 3px;
        background: #f4d35e;
        transition: width 0.3s ease;
    }

    .quick-link-card:hover .quick-link-title::after {
        width: 80%;
    }

    /* Professional Icons */
    .icon-email::before { content: "📧"; }
    .icon-phone::before { content: "📱"; }
    .icon-address::before { content: "📍"; }
    .icon-status::before { content: "💼"; }
    .icon-github::before { content: "🔗"; }
    .icon-linkedin::before { content: "💼"; }
    .icon-instagram::before { content: "📸"; }
    .icon-education::before { content: "🎓"; }
    .icon-experience::before { content: "💼"; }
    .icon-skills::before { content: "⭐"; }
    .icon-portfolio::before { content: "🎨"; }
    .icon-contact::before { content: "📩"; }

    @media (max-width: 768px) {
        .hero-section {
            grid-template-columns: 1fr;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .quick-links {
            grid-template-columns: repeat(2, 1fr);
        }

        .floating-element {
            display: none;
        }

        .section-title::after {
            display: none;
        }

        .social-links {
            gap: 0.6rem;
        }

        .social-links a {
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
            min-width: 70px;
        }
    }

    @media (max-width: 480px) {
        .quick-links {
            grid-template-columns: 1fr;
        }

        .social-links {
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }

        .social-links a {
            width: auto;
            min-width: 65px;
            padding: 0.4rem 0.7rem;
            font-size: 0.7rem;
        }

        .profile-card {
            padding: 2rem 1.5rem;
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
    <div class="tag">2023-2024</div>

    @if($biodata)
    <div class="hero-section">
        <div class="profile-card">
            <div class="corner-decoration corner-tl"></div>
            <div class="corner-decoration corner-tr"></div>
            <div class="corner-decoration corner-bl"></div>
            <div class="corner-decoration corner-br"></div>
            
            @if($biodata->foto && file_exists(public_path('storage/' . $biodata->foto)))
                <img src="{{ asset('storage/' . $biodata->foto) }}" 
                 alt="Profile Photo" class="profile-photo">
            @else
                <img src="https://via.placeholder.com/200" 
                alt="Profile Photo" class="profile-photo">
            @endif
            <h2 class="profile-name">{{ $biodata->nama }}</h2>
            <p class="profile-title">Web Development & Graphic Designer</p>
            
            <div class="social-links">
                @if($biodata->github)
                <a href="{{ $biodata->github }}" target="_blank" class="icon-github">GitHub</a>
                @endif
                @if($biodata->linkedin)
                <a href="{{ $biodata->linkedin }}" target="_blank" class="icon-linkedin">LinkedIn</a>
                @endif
                @if($biodata->instagram)
                <a href="{{ $biodata->instagram }}" target="_blank" class="icon-instagram">Instagram</a>
                @endif
            </div>
        </div>

        <div class="about-section">
            <div class="corner-decoration corner-tl"></div>
            <div class="corner-decoration corner-tr"></div>
            <div class="corner-decoration corner-bl"></div>
            <div class="corner-decoration corner-br"></div>
            
            <h2 class="section-title">✨ Hei, I'm {{ explode(' ', $biodata->nama)[0] }}!</h2>
            <p class="about-text">{{ $biodata->tentang_saya }}</p>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label icon-email">Email</div>
                    <div class="info-value">{{ $biodata->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label icon-phone">Telepon</div>
                    <div class="info-value">{{ $biodata->telepon }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label icon-address">Alamat</div>
                    <div class="info-value">{{ $biodata->alamat }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label icon-status">Status</div>
                    <div class="info-value">Available for Work</div>
                </div>
            </div>

            <a href="mailto:{{ $biodata->email }}" class="contact-btn icon-contact">Kontak Saya</a>
        </div>
    </div>

    <div class="quick-links">
        <a href="{{ route('cv.pendidikan') }}" class="quick-link-card">
            <div class="corner-decoration corner-tl"></div>
            <div class="corner-decoration corner-tr"></div>
            <div class="corner-decoration corner-bl"></div>
            <div class="corner-decoration corner-br"></div>
            <div class="quick-link-icon icon-education"></div>
            <div class="quick-link-title">Pendidikan</div>
        </a>
        <a href="{{ route('cv.pengalaman') }}" class="quick-link-card">
            <div class="corner-decoration corner-tl"></div>
            <div class="corner-decoration corner-tr"></div>
            <div class="corner-decoration corner-bl"></div>
            <div class="corner-decoration corner-br"></div>
            <div class="quick-link-icon icon-experience"></div>
            <div class="quick-link-title">Pengalaman</div>
        </a>
        <a href="{{ route('cv.keahlian') }}" class="quick-link-card">
            <div class="corner-decoration corner-tl"></div>
            <div class="corner-decoration corner-tr"></div>
            <div class="corner-decoration corner-bl"></div>
            <div class="corner-decoration corner-br"></div>
            <div class="quick-link-icon icon-skills"></div>
            <div class="quick-link-title">Keahlian</div>
        </a>
        <a href="{{ route('cv.portofolio') }}" class="quick-link-card">
            <div class="corner-decoration corner-tl"></div>
            <div class="corner-decoration corner-tr"></div>
            <div class="corner-decoration corner-bl"></div>
            <div class="corner-decoration corner-br"></div>
            <div class="quick-link-icon icon-portfolio"></div>
            <div class="quick-link-title">Portofolio</div>
        </a>
    </div>
    @else
    <div style="text-align: center; padding: 3rem; background: #fff8e7; border-radius: 15px; border: 3px solid #7a5a38; position: relative;">
        <div class="corner-decoration corner-tl"></div>
        <div class="corner-decoration corner-tr"></div>
        <div class="corner-decoration corner-bl"></div>
        <div class="corner-decoration corner-br"></div>
        <p style="font-size: 1.5rem; color: #7a5a38;">Data belum tersedia. Silakan isi database terlebih dahulu.</p>
    </div>
    @endif
</div>
@endsection