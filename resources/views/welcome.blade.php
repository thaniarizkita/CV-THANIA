<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Welcome - Portfolio CV</title>
<style>
  /* Reset */
  * {
    margin:0; 
    padding:0; 
    box-sizing: border-box;
  }

  body {
    font-family: 'Comic Neue', Arial, sans-serif;
    background: linear-gradient(135deg, #f9f2e7 0%, #fbf7ec 100%);
    background-repeat: no-repeat;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #3a2419;
    padding: 2rem;
    position: relative;
    overflow: hidden;
  }

  /* Background Pattern yang Lebih Kaya */
  body::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
      radial-gradient(circle at 10% 20%, rgba(244, 211, 94, 0.15) 0%, transparent 20%),
      radial-gradient(circle at 90% 80%, rgba(106, 140, 175, 0.15) 0%, transparent 20%),
      radial-gradient(circle at 50% 20%, rgba(229, 114, 114, 0.1) 0%, transparent 20%),
      radial-gradient(circle at 10% 80%, rgba(178, 158, 140, 0.1) 0%, transparent 20%);
    pointer-events: none;
    z-index: 0;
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

  .welcome-container {
    position: relative;
    background: #fff8e7;
    border: 6px solid #7a5a38;
    border-radius: 1rem;
    width: 90vw;
    max-width: 480px;
    padding: 3rem 3rem 3rem 3rem;
    box-shadow: 
      6px 6px 15px #cfbfa6cc,
      0 0 0 10px rgba(255, 248, 231, 0.5),
      0 0 0 20px rgba(244, 211, 94, 0.1);
    text-align: center;
    z-index: 1;
    overflow: hidden;
  }

  /* Corner Decorations */
  .corner-decoration {
    position: absolute;
    width: 40px;
    height: 40px;
    z-index: -1;
  }
  .corner-tl {
    top: -5px;
    left: -5px;
    border-top: 10px solid #e57272;
    border-left: 10px solid #e57272;
    border-top-left-radius: 10px;
  }
  .corner-tr {
    top: -5px;
    right: -5px;
    border-top: 10px solid #f4d35e;
    border-right: 10px solid #f4d35e;
    border-top-right-radius: 10px;
  }
  .corner-bl {
    bottom: -5px;
    left: -5px;
    border-bottom: 10px solid #6a8caf;
    border-left: 10px solid #6a8caf;
    border-bottom-left-radius: 10px;
  }
  .corner-br {
    bottom: -5px;
    right: -5px;
    border-bottom: 10px solid #81ae51;
    border-right: 10px solid #81ae51;
    border-bottom-right-radius: 10px;
  }

  /* Label 2023-2024 */
  .label-green {
    position: absolute;
    top: 15px;
    right: 110px;
    background: #81ae51;
    color: #fff;
    font-weight: 700;
    padding: 5px 12px;
    font-size: 0.9rem;
    border-radius: 5px;
    font-family: 'Fredoka One', cursive, Arial, sans-serif;
    user-select: none;
    box-shadow: 2px 2px 0 #5a7d37;
    transform: rotate(-2deg);
    transition: transform 0.3s ease;
  }
  .label-green:hover {
    transform: rotate(0deg) scale(1.05);
  }

  /* Label tiket 2024 */
  .label-orange-ticket {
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
    transition: transform 0.3s ease;
  }
  .label-orange-ticket:hover {
    transform: rotate(0deg) scale(1.05);
  }

  /* Header Title Portfolio */
  .welcome-title {
    font-family: 'Fredoka One', cursive, Arial, sans-serif;
    font-size: 3.5rem;
    margin-bottom: 1rem;
    user-select: none;
    position: relative;
    display: inline-block;
  }
  .welcome-title::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 10%;
    width: 80%;
    height: 3px;
    background: linear-gradient(90deg, transparent, #f4d35e, transparent);
  }
  .welcome-title span {
    display: inline-block;
    padding: 0 8px;
    border-radius: 8px;
    color: #3a2419;
    user-select: none;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
  }
  .welcome-title span:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 10px rgba(0,0,0,0.1);
  }
  .letter-p { 
    background: #e57272; 
    color: white; 
    transform: rotate(-3deg);
  }
  .letter-o1 { 
    background: #f4d35e; 
    transform: rotate(2deg);
  }
  .letter-r { 
    background: #b29e8c; 
    color: white;
    transform: rotate(-1deg);
  }
  .letter-t { 
    background: #6a8caf; 
    color: white;
    transform: rotate(1deg);
  }
  .letter-f { 
    background: #81ae51; 
    color: white;
    transform: rotate(-2deg);
  }
  .letter-o2 { 
    background: #f4d35e; 
    transform: rotate(3deg);
  }
  .letter-l { 
    background: #e57272; 
    color: white;
    transform: rotate(-1deg);
  }
  .letter-i { 
    background: #b29e8c; 
    color: white;
    transform: rotate(2deg);
  }
  .letter-o3 { 
    background: #6a8caf; 
    color: white;
    transform: rotate(-2deg);
  }

  /* Subtitle Sticky Text - horizontal list */
  .subtitle-group {
    margin-bottom: 2rem;
    display: flex;
    justify-content: center;
    gap: 3rem;
    font-weight: 700;
    font-size: 0.95rem;
    font-family: 'Comic Neue', Arial, sans-serif;
    user-select: none;
    position: relative;
  }
  .subtitle {
    position: relative;
    transition: transform 0.3s ease;
  }
  .subtitle:hover {
    transform: translateY(-3px);
  }
  .subtitle.graphic {
    background: #fcdedeaa;
    border-radius: 16px;
    padding: 6px 20px;
    color: #3a2419;
    box-shadow: 1px 1px 4px #f9b2b2aa;
    cursor: default;
  }
  .subtitle.illu {
    background: #fff6b4aa;
    border-radius: 16px;
    padding: 6px 20px;
    color: #3a2419;
    box-shadow: 1px 1px 4px #fff8a7aa;
    cursor: default;
  }

  /* Intro Text */
  .intro {
    margin-bottom: 2.8rem;
    position: relative;
  }
  .intro h2 {
    font-family: 'Fredoka One', cursive, Arial, sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 0.6rem;
    position: relative;
    display: inline-block;
  }
  .intro h2::after {
    content: "✨";
    position: absolute;
    right: -30px;
    top: 0;
    font-size: 1.5rem;
    animation: sparkle 2s infinite;
  }
  @keyframes sparkle {
    0%, 100% { opacity: 0.7; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.2); }
  }
  .intro p {
    font-size: 1rem;
    line-height: 1.5;
    max-height: 6.5rem;
    position: relative;
    padding: 0 10px;
  }

  /* Contact */
  .contact {
    text-align: left;
    font-size: 0.9rem;
    max-width: 350px;
    margin: 0 auto 2rem;
    background: rgba(255, 255, 255, 0.7);
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
  }
  .contact p {
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: transform 0.2s ease;
  }
  .contact p:hover {
    transform: translateX(5px);
  }
  .contact > p span {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 22px;
    height: 22px;
    border-radius: 5px;
    color: white;
    font-size: 1.1rem;
    user-select: none;
    transition: transform 0.3s ease;
  }
  .contact p:hover span {
    transform: rotate(10deg) scale(1.1);
  }
  .icon-email { background: #ec6262; }
  .icon-phone { background: #f4d35e; color:#3a2419; }
  .icon-linkedin { background: #6a8caf; }
  .icon-instagram { background: #b29e8c; }

  /* Button */
  .btn-enter {
    display: inline-block;
    padding: 1rem 3rem;
    background: #f4d35e;
    border: 3px solid #765338;
    color: #3a2419;
    font-weight: 700;
    font-size: 1.3rem;
    border-radius: 30px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    user-select: none;
    position: relative;
    overflow: hidden;
    z-index: 1;
  }
  .btn-enter::before {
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
  .btn-enter:hover {
    background: #e9c91f;
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
  }
  .btn-enter:hover::before {
    left: 100%;
  }

  /* Responsive */
  @media (max-width: 480px) {
    .welcome-container {
      padding: 2rem 2rem 2.5rem 2rem;
      width: 95vw;
    }
    .welcome-title {
      font-size: 2.7rem;
    }
    .subtitle-group {
      gap: 2rem;
      font-size: 0.85rem;
    }
    .floating-element {
      display: none;
    }
  }
</style>
</head>
<body>

<div class="floating-element floating-1"></div>
<div class="floating-element floating-2"></div>
<div class="floating-element floating-3"></div>

<div class="welcome-container">
  <div class="corner-decoration corner-tl"></div>
  <div class="corner-decoration corner-tr"></div>
  <div class="corner-decoration corner-bl"></div>
  <div class="corner-decoration corner-br"></div>
  <div class="label-orange-ticket">2025</div>

  <h1 class="welcome-title">
    <span class="letter-p">C</span>
    <span class="letter-o1">U</span>
    <span class="letter-r">R</span>
    <span class="letter-t">I</span>
    <span class="letter-f">C</span>
    <span class="letter-o2">U</span>
    <span class="letter-l">L</span>
    <span class="letter-i">U</span>
    <span class="letter-o3">M</span>
  </h1>
    <span class="letter-p">V</span>
    <span class="letter-o1">I</span>
    <span class="letter-r">T</span>
    <span class="letter-t">A</span>
    <span class="letter-f">E</span>
  <div class="subtitle-group">
    <div class="subtitle graphic">WEB DEVELOPMENT</div>
    <div class="subtitle illu">GRAPHIC DESIGNER</div>
  </div>

  <div class="intro">
    <h2>Hey, I'm THAN</h2>
    <p>Selamat datang, mari jelajahi curiculum vitae saya!</p>
  </div>

  <a href="{{ route('cv.index') }}" class="btn-enter" aria-label="Lihat Curriculum Vitae">Lihat Curriculum Vitae</a>
</div>

</body>
</html>