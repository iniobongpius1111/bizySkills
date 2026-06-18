<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BizySkills — Launch Your Tech Career</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
:root {
  --gold: #C9A84C;
  --gold-light: #E8C96A;
  --gold-dim: rgba(201,168,76,0.15);
  --dark: #0A0A0F;
  --dark-2: #111118;
  --dark-3: #1A1A24;
  --dark-4: #222230;
  --white: #F5F3EE;
  --grey: #9090A0;
  --accent-blue: #4C7EC9;
  --accent-teal: #4CC9B0;
  --accent-rose: #C94C7E;
  --accent-purple: #8B4CC9;
  --accent-orange: #C97A4C;
  --accent-green: #4CC96A;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body { font-family: 'DM Sans', sans-serif; background: var(--dark); color: var(--white); overflow-x: hidden; }

/* LOGO */
.logo-wrap { display: flex; align-items: center; gap: 10px; text-decoration: none; }
.logo-icon { width: 36px; height: 36px; flex-shrink: 0; }
.logo-wordmark { font-family: 'Playfair Display', serif; font-size: 1.55rem; font-weight: 900; letter-spacing: -0.5px; line-height: 1; }
.logo-wordmark .biz { color: var(--white); }
.logo-wordmark .skills { color: var(--gold); }
.footer-logo-wrap { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 1rem; text-decoration: none; }
.footer-logo-wrap .logo-wordmark { font-size: 1.4rem; }
.footer-logo-icon { width: 32px; height: 32px; border-radius: 7px; background: rgba(201,168,76,0.12); border: 1px solid rgba(201,168,76,0.4); display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; font-weight: 900; font-size: 1rem; color: #C9A84C; flex-shrink: 0; }

/* NAV */
nav { position: fixed; top: 0; width: 100%; z-index: 999; padding: 14px 5%; display: flex; align-items: center; justify-content: space-between; background: rgba(10,10,15,0.85); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(201,168,76,0.12); }
.nav-links { display: flex; gap: 2.2rem; list-style: none; }
.nav-links a { text-decoration: none; color: var(--grey); font-size: 0.9rem; font-weight: 500; letter-spacing: 0.3px; transition: color 0.2s; }
.nav-links a:hover { color: var(--gold); }
.nav-cta { background: var(--gold); color: var(--dark); padding: 10px 24px; border-radius: 4px; font-weight: 700; font-size: 0.88rem; text-decoration: none; letter-spacing: 0.5px; transition: background 0.2s, transform 0.2s; }
.nav-cta:hover { background: var(--gold-light); transform: translateY(-1px); }

/* HERO */
#hero { min-height: 100vh; padding: 130px 5% 80px; display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; position: relative; overflow: hidden; }
.hero-bg { position: absolute; inset: 0; z-index: 0; background: radial-gradient(ellipse at 70% 50%, rgba(201,168,76,0.08) 0%, transparent 60%), radial-gradient(ellipse at 10% 80%, rgba(76,126,201,0.07) 0%, transparent 50%); }
.hero-grid-lines { position: absolute; inset: 0; z-index: 0; background-image: linear-gradient(rgba(201,168,76,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(201,168,76,0.04) 1px, transparent 1px); background-size: 60px 60px; }
.hero-content { position: relative; z-index: 2; }
.hero-badge { display: inline-flex; align-items: center; gap: 8px; background: var(--gold-dim); border: 1px solid rgba(201,168,76,0.3); padding: 7px 16px; border-radius: 40px; font-size: 0.8rem; font-weight: 600; color: var(--gold); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1.6rem; animation: fadeSlideUp 0.6s ease both; }
.hero-badge::before { content: '●'; font-size: 0.55rem; animation: pulse 1.5s infinite; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.3} }
h1 { font-family: 'Playfair Display', serif; font-size: clamp(2.4rem, 4.5vw, 3.8rem); font-weight: 900; line-height: 1.1; color: var(--white); margin-bottom: 1.4rem; animation: fadeSlideUp 0.7s 0.1s ease both; }
h1 .highlight { color: var(--gold); position: relative; }
h1 .highlight::after { content: ''; position: absolute; bottom: 2px; left: 0; right: 0; height: 3px; background: var(--gold); opacity: 0.3; border-radius: 2px; }
.hero-sub { font-size: 1.08rem; color: var(--grey); line-height: 1.75; max-width: 520px; margin-bottom: 2.4rem; animation: fadeSlideUp 0.7s 0.2s ease both; }
.hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 2.8rem; animation: fadeSlideUp 0.7s 0.3s ease both; }
.btn-primary { background: var(--gold); color: var(--dark); padding: 14px 32px; border-radius: 4px; font-weight: 700; font-size: 0.95rem; text-decoration: none; letter-spacing: 0.5px; transition: all 0.25s; box-shadow: 0 8px 30px rgba(201,168,76,0.35); }
.btn-primary:hover { background: var(--gold-light); transform: translateY(-2px); box-shadow: 0 12px 40px rgba(201,168,76,0.45); }
.btn-secondary { background: transparent; color: var(--white); padding: 14px 32px; border-radius: 4px; font-weight: 600; font-size: 0.95rem; text-decoration: none; border: 1px solid rgba(255,255,255,0.2); transition: all 0.25s; }
.btn-secondary:hover { border-color: var(--gold); color: var(--gold); }
.hero-proof { display: flex; gap: 2rem; flex-wrap: wrap; animation: fadeSlideUp 0.7s 0.4s ease both; }
.proof-item { display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: var(--grey); }
.hero-visual { position: relative; z-index: 2; animation: fadeSlideUp 0.8s 0.2s ease both; }
.hero-card-main { background: var(--dark-3); border: 1px solid rgba(201,168,76,0.2); border-radius: 16px; padding: 2.4rem; position: relative; overflow: hidden; }
.hero-card-main::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--gold), var(--accent-blue), var(--gold)); }
.hero-card-title { font-family: 'Space Mono', monospace; font-size: 0.7rem; color: var(--gold); letter-spacing: 2px; text-transform: uppercase; margin-bottom: 1.4rem; }
.course-list { list-style: none; }
.course-list li { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem; }
.course-list li:last-child { border-bottom: none; }
.course-dot { width: 8px; height: 8px; border-radius: 50%; margin-right: 12px; flex-shrink: 0; }
.course-name { display: flex; align-items: center; flex: 1; }
.course-price { color: var(--gold); font-weight: 700; font-family: 'Space Mono', monospace; font-size: 0.8rem; }
.hero-float-badge { position: absolute; bottom: -20px; right: -10px; background: var(--dark-4); border: 1px solid rgba(201,168,76,0.3); border-radius: 12px; padding: 14px 20px; text-align: center; animation: float 4s ease-in-out infinite; }
@keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
.hero-float-badge .big { font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:900; color:var(--gold); }
.hero-float-badge .small { font-size:0.72rem; color:var(--grey); }
@keyframes fadeSlideUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }

/* STATS */
#stats { padding: 60px 5%; background: var(--dark-2); border-top: 1px solid rgba(201,168,76,0.1); border-bottom: 1px solid rgba(201,168,76,0.1); }
.stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 2rem; text-align: center; }
.stat-item { padding: 1.5rem; }
.stat-num { font-family: 'Playfair Display', serif; font-size: 2.8rem; font-weight: 900; color: var(--gold); line-height: 1; }
.stat-label { font-size: 0.88rem; color: var(--grey); margin-top: 6px; }

/* COURSES */
#courses { padding: 100px 5%; }
.section-eyebrow { font-family: 'Space Mono', monospace; font-size: 0.7rem; letter-spacing: 3px; text-transform: uppercase; color: var(--gold); margin-bottom: 1rem; }
.section-title { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 3.5vw, 2.8rem); font-weight: 900; margin-bottom: 1rem; line-height: 1.15; }
.section-sub { font-size: 1rem; color: var(--grey); max-width: 560px; line-height: 1.7; margin-bottom: 3.5rem; }
.courses-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.5rem; }
.course-card { background: var(--dark-3); border: 1px solid rgba(255,255,255,0.07); border-radius: 14px; padding: 0; overflow: hidden; transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s; }
.course-card:hover { transform: translateY(-6px); border-color: rgba(201,168,76,0.35); box-shadow: 0 20px 50px rgba(0,0,0,0.4); }
.course-card-top { height: 5px; display: block; }
.course-card-body { padding: 1.8rem; }
.course-tag { display: inline-block; font-size: 0.7rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; padding: 4px 12px; border-radius: 30px; margin-bottom: 1rem; }
.course-card h3 { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; margin-bottom: 0.7rem; line-height: 1.3; }
.course-card p { font-size: 0.88rem; color: var(--grey); line-height: 1.7; margin-bottom: 1.4rem; }
.course-features { list-style: none; margin-bottom: 1.6rem; }
.course-features li { font-size: 0.83rem; color: var(--grey); padding: 5px 0; display: flex; align-items: center; gap: 8px; }
.course-features li::before { content: '✓'; color: var(--gold); font-weight: 700; flex-shrink: 0; }
.course-footer { display: flex; align-items: center; justify-content: space-between; border-top: 1px solid rgba(255,255,255,0.07); padding-top: 1.2rem; margin-top: 0.5rem; }
.course-price-display .amount { font-family: 'Space Mono', monospace; font-size: 1.2rem; font-weight: 700; }
.course-price-display .duration { font-size: 0.75rem; color: var(--grey); }
.course-enroll { text-decoration: none; padding: 9px 18px; border-radius: 5px; font-size: 0.82rem; font-weight: 700; transition: all 0.2s; }

/* SERVICES */
#services { padding: 100px 5%; background: var(--dark-2); }
.services-intro { max-width: 600px; margin-bottom: 3.5rem; }
.services-grid { display: grid; grid-template-columns: repeat(6,1fr); gap: 1rem; }
.service-col { background: var(--dark-3); border-radius: 14px; overflow: hidden; border: 1px solid rgba(255,255,255,0.06); transition: transform 0.3s, border-color 0.3s; display: flex; flex-direction: column; }
.service-col:hover { transform: translateY(-5px); }
.service-col-header { padding: 1.5rem 1.2rem 1.2rem; position: relative; }
.service-col-header::after { content: ''; position: absolute; bottom: 0; left: 1.2rem; right: 1.2rem; height: 1px; background: rgba(255,255,255,0.07); }
.service-icon { font-size: 1.6rem; margin-bottom: 0.8rem; display: block; }
.service-col h3 { font-family: 'Playfair Display', serif; font-size: 0.95rem; font-weight: 700; line-height: 1.3; margin-bottom: 0.5rem; }
.service-badge { font-size: 0.62rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 3px 8px; border-radius: 3px; display: inline-block; margin-bottom: 0.6rem; }
.service-col-body { padding: 1.2rem; flex: 1; }
.service-col ul { list-style: none; }
.service-col ul li { font-size: 0.77rem; color: var(--grey); padding: 4px 0; display: flex; align-items: flex-start; gap: 6px; line-height: 1.4; }
.service-col ul li::before { content: '→'; font-size: 0.65rem; flex-shrink: 0; margin-top: 2px; }
.service-price { padding: 1rem 1.2rem; border-top: 1px solid rgba(255,255,255,0.06); }
.service-price .price-amt { font-family: 'Space Mono', monospace; font-size: 1rem; font-weight: 700; display: block; }
.service-price .price-period { font-size: 0.7rem; color: var(--grey); }
.service-enroll-btn { display: block; text-align: center; text-decoration: none; padding: 9px; margin: 0 1.2rem 1.2rem; border-radius: 5px; font-size: 0.77rem; font-weight: 700; transition: all 0.2s; }

/* WHY */
#why { padding: 100px 5%; display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center; }
.why-content .section-sub { max-width: 100%; }
.why-points { display: flex; flex-direction: column; gap: 1.5rem; margin-top: 2rem; }
.why-point { display: flex; gap: 1.2rem; align-items: flex-start; padding: 1.4rem; background: var(--dark-3); border-radius: 12px; border: 1px solid rgba(255,255,255,0.06); transition: border-color 0.2s; }
.why-point:hover { border-color: rgba(201,168,76,0.3); }
.why-point-icon { width: 44px; height: 44px; border-radius: 10px; background: var(--gold-dim); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; border: 1px solid rgba(201,168,76,0.25); }
.why-point-text h4 { font-size: 0.95rem; font-weight: 700; margin-bottom: 4px; }
.why-point-text p { font-size: 0.83rem; color: var(--grey); line-height: 1.6; }
.t-card { background: var(--dark-3); border: 1px solid rgba(201,168,76,0.18); border-radius: 14px; padding: 1.8rem; margin-bottom: 1.2rem; }
.t-card:last-child { margin-bottom: 0; }
.t-quote { font-size: 0.9rem; line-height: 1.7; color: var(--grey); margin-bottom: 1rem; font-style: italic; }
.t-author { display: flex; align-items: center; gap: 10px; }
.t-avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--gold), var(--accent-blue)); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; color: var(--dark); }
.t-name { font-weight: 700; font-size: 0.85rem; }
.t-role { font-size: 0.75rem; color: var(--grey); }
.stars { color: var(--gold); font-size: 0.8rem; margin-bottom: 0.5rem; }

/* PROCESS */
#process { padding: 100px 5%; background: var(--dark-2); text-align: center; }
.process-header { max-width: 600px; margin: 0 auto 4rem; }
.process-steps { display: grid; grid-template-columns: repeat(5,1fr); gap: 1rem; position: relative; }
.process-steps::before { content: ''; position: absolute; top: 30px; left: 10%; right: 10%; height: 1px; background: linear-gradient(90deg, transparent, var(--gold), transparent); z-index: 0; }
.process-step { position: relative; z-index: 1; padding: 0 0.5rem; }
.step-num { width: 60px; height: 60px; border-radius: 50%; background: var(--dark-3); border: 2px solid var(--gold); display: flex; align-items: center; justify-content: center; font-family: 'Space Mono', monospace; font-weight: 700; color: var(--gold); font-size: 0.9rem; margin: 0 auto 1rem; }
.process-step h4 { font-size: 0.88rem; font-weight: 700; margin-bottom: 0.5rem; }
.process-step p { font-size: 0.78rem; color: var(--grey); line-height: 1.6; }

/* FAQ */
#faq { padding: 100px 5%; }
.faq-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; }
.faq-header { position: sticky; top: 120px; align-self: start; }
.faq-items { display: flex; flex-direction: column; gap: 0.8rem; }
.faq-item { background: var(--dark-3); border: 1px solid rgba(255,255,255,0.06); border-radius: 10px; overflow: hidden; }
.faq-q { width: 100%; background: none; border: none; color: var(--white); text-align: left; padding: 1.2rem 1.4rem; display: flex; justify-content: space-between; align-items: center; cursor: pointer; font-size: 0.9rem; font-weight: 600; font-family: 'DM Sans', sans-serif; gap: 1rem; }
.faq-arrow { color: var(--gold); font-size: 1.1rem; transition: transform 0.3s; flex-shrink: 0; }
.faq-item.open .faq-arrow { transform: rotate(45deg); }
.faq-a { max-height: 0; overflow: hidden; transition: max-height 0.35s ease, padding 0.35s ease; padding: 0 1.4rem; font-size: 0.88rem; color: var(--grey); line-height: 1.75; }
.faq-item.open .faq-a { max-height: 300px; padding-bottom: 1.2rem; }

/* CTA */
#cta-banner { padding: 100px 5%; background: var(--dark-3); border-top: 1px solid rgba(201,168,76,0.15); border-bottom: 1px solid rgba(201,168,76,0.15); text-align: center; position: relative; overflow: hidden; }
#cta-banner::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at center, rgba(201,168,76,0.06) 0%, transparent 65%); }
#cta-banner .section-title { position: relative; z-index: 1; max-width: 700px; margin: 0 auto 1rem; }
#cta-banner .section-sub { position: relative; z-index: 1; margin: 0 auto 2.5rem; text-align: center; }
.cta-btns { display: flex; gap: 1rem; justify-content: center; position: relative; z-index: 1; }
.cohort-note { margin-top: 1.5rem; font-size: 0.83rem; color: var(--grey); position: relative; z-index: 1; }
.cohort-note strong { color: var(--gold); }

/* FOOTER */
footer { background: var(--dark-2); padding: 70px 5% 30px; border-top: 1px solid rgba(255,255,255,0.06); }
.footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; padding-bottom: 3rem; border-bottom: 1px solid rgba(255,255,255,0.06); }
.footer-brand p { font-size: 0.85rem; color: var(--grey); line-height: 1.7; max-width: 300px; }
.footer-socials { display: flex; gap: 0.7rem; margin-top: 1.4rem; }
.social-btn { width: 36px; height: 36px; border-radius: 8px; background: var(--dark-4); border: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 0.85rem; color: var(--grey); transition: all 0.2s; }
.social-btn:hover { border-color: var(--gold); color: var(--gold); }
.footer-col h4 { font-size: 0.82rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: var(--gold); margin-bottom: 1.2rem; }
.footer-col ul { list-style: none; }
.footer-col ul li { margin-bottom: 0.65rem; }
.footer-col ul a { font-size: 0.85rem; color: var(--grey); text-decoration: none; transition: color 0.2s; }
.footer-col ul a:hover { color: var(--white); }
.footer-bottom { padding-top: 1.8rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.8rem; color: var(--grey); flex-wrap: wrap; gap: 1rem; }
.footer-bottom a { color: var(--grey); text-decoration: none; }
.footer-bottom a:hover { color: var(--gold); }

/* RESPONSIVE */
@media (max-width: 1100px) { .services-grid { grid-template-columns: repeat(3,1fr); } .courses-grid { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 900px) { #hero { grid-template-columns: 1fr; } .hero-visual { display: none; } .stats-grid { grid-template-columns: repeat(2,1fr); } .courses-grid { grid-template-columns: 1fr; } .services-grid { grid-template-columns: repeat(2,1fr); } #why { grid-template-columns: 1fr; } .process-steps { grid-template-columns: repeat(3,1fr); } .process-steps::before { display: none; } .faq-grid { grid-template-columns: 1fr; } .faq-header { position: static; } .footer-grid { grid-template-columns: 1fr 1fr; } nav .nav-links { display: none; } }
@media (max-width: 600px) { .services-grid { grid-template-columns: 1fr; } .stats-grid { grid-template-columns: 1fr 1fr; } .footer-grid { grid-template-columns: 1fr; } .process-steps { grid-template-columns: 1fr 1fr; } }
</style>
</head>
<body>

<nav>
  <a href="#" class="logo-wrap">
    <svg class="logo-icon" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect width="36" height="36" rx="8" fill="#C9A84C" fill-opacity="0.12"/>
      <rect x="1" y="1" width="34" height="34" rx="7" fill="none" stroke="#C9A84C" stroke-width="1" stroke-opacity="0.4"/>
      <rect x="7" y="14" width="22" height="14" rx="2.5" fill="none" stroke="#C9A84C" stroke-width="1.8"/>
      <path d="M13 14v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" stroke="#C9A84C" stroke-width="1.8" stroke-linecap="round"/>
      <path d="M20 17l-4 5h3.5l-1.5 5 4-5.5H18.5L20 17z" fill="#C9A84C"/>
    </svg>
    <div class="logo-wordmark"><span class="biz">Bizy</span><span class="skills">Skills</span></div>
  </a>
  <ul class="nav-links">
    <li><a href="#courses">Courses</a></li>
    <li><a href="#services">Services</a></li>
    <li><a href="#why">Why Us</a></li>
    <li><a href="#process">Process</a></li>
    <li><a href="#faq">FAQ</a></li>
  </ul>
  <a href="#cta-banner" class="nav-cta">Enroll Now</a>
</nav>

<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid-lines"></div>
  <div class="hero-content">
    <div class="hero-badge">🎓 Next Cohort Starting Soon</div>
    <h1>Launch Your Career in<br><span class="highlight">Digital Marketing,</span><br>Web Development<br>&amp; Project Management</h1>
    <p class="hero-sub">Learn practical, job-ready skills through hands-on training, real-world projects, mentorship, and industry-recognized certifications. Join 1,500+ alumni who are building high-income careers in tech and business.</p>
    <div class="hero-btns">
      <a href="#courses" class="btn-primary">Enroll Now →</a>
      <a href="#courses" class="btn-secondary">View Courses</a>
    </div>
    <div class="hero-proof">
      <div class="proof-item"><span>⭐</span> 1,500+ Students Trained</div>
      <div class="proof-item"><span>✅</span> 92% Completion Rate</div>
      <div class="proof-item"><span>🎯</span> Expert Mentors</div>
      <div class="proof-item"><span>💼</span> Career Support</div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-card-main">
      <div class="hero-card-title">// Available Programmes</div>
      <ul class="course-list">
        <li><span class="course-name"><span class="course-dot" style="background:#C9A84C"></span>Digital Marketing Full Stack</span><span class="course-price">₦180</span></li>
        <li><span class="course-name"><span class="course-dot" style="background:#4C7EC9"></span>Web Development Full Stack</span><span class="course-price">₦200,000</span></li>
        <li><span class="course-name"><span class="course-dot" style="background:#4CC9B0"></span>Project Management Full Stack</span><span class="course-price">₦200,000</span></li>
        <li><span class="course-name"><span class="course-dot" style="background:#8B4CC9"></span>CRM &amp; Automation</span><span class="course-price">₦450,000</span></li>
        <li><span class="course-name"><span class="course-dot" style="background:#C94C7E"></span>Video Content Creation</span><span class="course-price">₦300,000</span></li>
        <li><span class="course-name"><span class="course-dot" style="background:#C97A4C"></span>Content Management Full Stack</span><span class="course-price">₦300,000</span></li>
      </ul>
    </div>
    <div class="hero-float-badge"><div class="big">1,500+</div><div class="small">Alumni Placed</div></div>
  </div>
</section>

<section id="stats">
  <div class="stats-grid">
    <div class="stat-item"><div class="stat-num">1,500+</div><div class="stat-label">Students Trained</div></div>
    <div class="stat-item"><div class="stat-num">92%</div><div class="stat-label">Course Completion Rate</div></div>
    <div class="stat-item"><div class="stat-num">6</div><div class="stat-label">Specialist Programmes</div></div>
    <div class="stat-item"><div class="stat-num">100%</div><div class="stat-label">Practical Training</div></div>
  </div>
</section>

<section id="courses">
  <div class="section-eyebrow">Our Programmes</div>
  <h2 class="section-title">Full Stack Training for <br>Every Career Path</h2>
  <p class="section-sub">Each programme is built for practical outcomes — live sessions, real projects, and career mentorship included.</p>
  <div class="courses-grid">
    <div class="course-card">
      <span class="course-card-top" style="background:linear-gradient(90deg,#C9A84C,#E8C96A)"></span>
      <div class="course-card-body">
        <span class="course-tag" style="background:rgba(201,168,76,0.15);color:#C9A84C;">Full Stack · 3 Months</span>
        <h3>Digital Marketing Full Stack</h3>
        <p>Master every pillar of modern digital marketing — from SEO to paid ads, email campaigns, and analytics dashboards.</p>
        <ul class="course-features">
          <li>SEO &amp; SEM Strategy (Full Stack)</li><li>Social Media Marketing &amp; Management</li><li>Google Ads &amp; Meta Ads</li><li>Email Marketing Automation</li><li>Analytics &amp; Reporting</li><li>Content Strategy &amp; Copywriting</li><li>E-commerce Marketing</li>
        </ul>
        <div class="course-footer">
          <div class="course-price-display"><span class="amount" style="color:#C9A84C">₦180,000</span><div class="duration">3-month programme</div></div>
          <a href="{{ route('enrollment.create') }}" class="course-enroll" style="background:rgba(201,168,76,0.15);color:#C9A84C;">Enroll →</a>
        </div>
      </div>
    </div>
    <div class="course-card">
      <span class="course-card-top" style="background:linear-gradient(90deg,#4C7EC9,#6A9EE8)"></span>
      <div class="course-card-body">
        <span class="course-tag" style="background:rgba(76,126,201,0.15);color:#4C7EC9;">Full Stack · 6 Months</span>
        <h3>Web Development Full Stack</h3>
        <p>Build modern, responsive web applications from front-end to back-end with industry-standard tools and frameworks.</p>
        <ul class="course-features">
          <li>HTML5, CSS3 &amp; Responsive Design</li><li>JavaScript (ES6+) &amp; React Full Stack</li><li>Node.js &amp; Backend Development</li><li>Database Design (SQL &amp; NoSQL)</li><li>REST APIs &amp; Full Stack Integration</li><li>Git, Version Control &amp; Deployment</li><li>Portfolio Projects &amp; Code Reviews</li>
        </ul>
        <div class="course-footer">
          <div class="course-price-display"><span class="amount" style="color:#4C7EC9">₦200,000</span><div class="duration">6-month programme</div></div>
          <a href="{{ route('enrollment.create') }}"  style="background:rgba(76,126,201,0.15);color:#4C7EC9;">Enroll →</a>
        </div>
      </div>
    </div>
    <div class="course-card">
      <span class="course-card-top" style="background:linear-gradient(90deg,#4CC9B0,#6AE8D0)"></span>
      <div class="course-card-body">
        <span class="course-tag" style="background:rgba(76,201,176,0.15);color:#4CC9B0;">Full Stack · Flexible</span>
        <h3>Project Management Full Stack</h3>
        <p>Become a certified project manager ready to lead cross-functional teams, manage timelines, and deliver results.</p>
        <ul class="course-features">
          <li>Agile &amp; Scrum Methodologies</li><li>PMP Exam Preparation</li><li>Risk Management Full Stack</li><li>Stakeholder Communication</li><li>Jira, Trello &amp; Monday.com</li><li>Budget &amp; Resource Management</li><li>Team Leadership &amp; Delegation</li>
        </ul>
        <div class="course-footer">
          <div class="course-price-display"><span class="amount" style="color:#4CC9B0">₦200,000</span><div class="duration">Flexible duration</div></div>
          <a href="{{ route('enrollment.create') }}" class="course-enroll" style="background:rgba(76,201,176,0.15);color:#4CC9B0;">Enroll →</a>
        </div>
      </div>
    </div>
    <div class="course-card">
      <span class="course-card-top" style="background:linear-gradient(90deg,#8B4CC9,#AB6AE8)"></span>
      <div class="course-card-body">
        <span class="course-tag" style="background:rgba(139,76,201,0.15);color:#8B4CC9;">Advanced · 6 Months</span>
        <h3>CRM &amp; Automation</h3>
        <p>Automate business processes and build powerful CRM systems that drive revenue, retain customers, and scale operations.</p>
        <ul class="course-features">
          <li>HubSpot &amp; Salesforce Full Stack</li><li>Marketing Automation Workflows</li><li>Zapier &amp; Make (Integromat)</li><li>Lead Generation Systems</li><li>Customer Journey Mapping</li><li>CRM Data Analytics &amp; Reporting</li><li>AI-Powered Automation Tools</li>
        </ul>
        <div class="course-footer">
          <div class="course-price-display"><span class="amount" style="color:#8B4CC9">₦450,000</span><div class="duration">6-month programme</div></div>
          <a href="{{ route('enrollment.create') }}" class="course-enroll" style="background:rgba(139,76,201,0.15);color:#8B4CC9;">Enroll →</a>
        </div>
      </div>
    </div>
    <div class="course-card">
      <span class="course-card-top" style="background:linear-gradient(90deg,#C94C7E,#E86A9E)"></span>
      <div class="course-card-body">
        <span class="course-tag" style="background:rgba(201,76,126,0.15);color:#C94C7E;">Creative · Flexible</span>
        <h3>Video Creation &amp; Production</h3>
        <p>Create compelling video content for brands, social media, YouTube, and corporate communications that converts and engages.</p>
        <ul class="course-features">
          <li>Pre-Production &amp; Scriptwriting</li><li>Camera Operation &amp; Lighting</li><li>Adobe Premiere Pro Full Stack</li><li>After Effects &amp; Motion Graphics</li><li>YouTube &amp; Reels Strategy</li><li>Brand Video Production</li><li>Audio Engineering &amp; Sound Design</li>
        </ul>
        <div class="course-footer">
          <div class="course-price-display"><span class="amount" style="color:#C94C7E">₦300,000</span><div class="duration">Flexible duration</div></div>
          <a href="{{ route('enrollment.create') }}" class="course-enroll" style="background:rgba(201,76,126,0.15);color:#C94C7E;">Enroll →</a>
        </div>
      </div>
    </div>
    <div class="course-card">
      <span class="course-card-top" style="background:linear-gradient(90deg,#C97A4C,#E89A6A)"></span>
      <div class="course-card-body">
        <span class="course-tag" style="background:rgba(201,122,76,0.15);color:#C97A4C;">Full Stack · Flexible</span>
        <h3>Content Management Full Stack</h3>
        <p>Build and manage content ecosystems that attract audiences, drive SEO, and support long-term brand authority.</p>
        <ul class="course-features">
          <li>WordPress Full Stack Development</li><li>Content Strategy &amp; Planning</li><li>Blog, Podcast &amp; Newsletter Systems</li><li>SEO Content Optimisation</li><li>Social Media Content Calendars</li><li>AI Content Tools Full Stack</li><li>Analytics &amp; Performance Tracking</li>
        </ul>
        <div class="course-footer">
          <div class="course-price-display"><span class="amount" style="color:#C97A4C">₦300,000</span><div class="duration">Flexible duration</div></div>
          <a href="{{ route('enrollment.create') }}" class="course-enroll" style="background:rgba(201,122,76,0.15);color:#C97A4C;">Enroll →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="services">
  <div class="services-intro">
    <div class="section-eyebrow">What You'll Master</div>
    <h2 class="section-title">Six Pillars of <br>Modern Tech Careers</h2>
    <p class="section-sub">Every programme covers end-to-end skills so you graduate as a complete professional — not just a beginner.</p>
  </div>
  <div class="services-grid">
    <div class="service-col" style="border-color:rgba(201,168,76,0.2)">
      <div class="service-col-header" style="background:linear-gradient(135deg,rgba(201,168,76,0.08),transparent)"><span class="service-icon">📈</span><span class="service-badge" style="background:rgba(201,168,76,0.15);color:#C9A84C;">Full Stack</span><h3>Digital Marketing</h3></div>
      <div class="service-col-body"><ul><li>SEO Full Stack Mastery</li><li>Google &amp; Meta Ads</li><li>Email Marketing Systems</li><li>Social Media Strategy</li><li>Brand Identity &amp; Voice</li><li>Conversion Optimization</li><li>Marketing Analytics</li></ul></div>
      <div class="service-price"><span class="price-amt" style="color:#C9A84C">₦180,000</span><span class="price-period">3-month full programme</span></div>
      <a href="{{ route('enrollment.create') }}" class="service-enroll-btn" style="background:rgba(201,168,76,0.15);color:#C9A84C;">Enroll Now</a>
    </div>
    <div class="service-col" style="border-color:rgba(76,126,201,0.2)">
      <div class="service-col-header" style="background:linear-gradient(135deg,rgba(76,126,201,0.08),transparent)"><span class="service-icon">💻</span><span class="service-badge" style="background:rgba(76,126,201,0.15);color:#4C7EC9;">Full Stack</span><h3>Web Development</h3></div>
      <div class="service-col-body"><ul><li>HTML, CSS &amp; JavaScript</li><li>React Full Stack Apps</li><li>Node.js &amp; APIs</li><li>Database Architecture</li><li>Cloud Deployment</li><li>UI/UX Best Practices</li><li>Portfolio Development</li></ul></div>
      <div class="service-price"><span class="price-amt" style="color:#4C7EC9">₦200,000</span><span class="price-period">6-month full programme</span></div>
      <a href="{{ route('enrollment.create') }}" class="service-enroll-btn" style="background:rgba(76,126,201,0.15);color:#4C7EC9;">Enroll Now</a>
    </div>
    <div class="service-col" style="border-color:rgba(76,201,176,0.2)">
      <div class="service-col-header" style="background:linear-gradient(135deg,rgba(76,201,176,0.08),transparent)"><span class="service-icon">📋</span><span class="service-badge" style="background:rgba(76,201,176,0.15);color:#4CC9B0;">Full Stack</span><h3>Project Management</h3></div>
      <div class="service-col-body"><ul><li>Agile &amp; Scrum Full Stack</li><li>PMP Certification Prep</li><li>Risk &amp; Budget Control</li><li>Team Leadership</li><li>Stakeholder Management</li><li>PM Tools Mastery</li><li>Real Project Simulations</li></ul></div>
      <div class="service-price"><span class="price-amt" style="color:#4CC9B0">₦200,000</span><span class="price-period">Full programme</span></div>
      <a href="{{ route('enrollment.create') }}" class="service-enroll-btn" style="background:rgba(76,201,176,0.15);color:#4CC9B0;">Enroll Now</a>
    </div>
    <div class="service-col" style="border-color:rgba(139,76,201,0.2)">
      <div class="service-col-header" style="background:linear-gradient(135deg,rgba(139,76,201,0.08),transparent)"><span class="service-icon">⚙️</span><span class="service-badge" style="background:rgba(139,76,201,0.15);color:#8B4CC9;">Advanced</span><h3>CRM &amp; Automation</h3></div>
      <div class="service-col-body"><ul><li>HubSpot Full Stack</li><li>Salesforce CRM</li><li>Zapier &amp; Make Workflows</li><li>Lead Scoring Systems</li><li>Email Automation</li><li>Customer Journey Design</li><li>AI-Powered CRM Tools</li></ul></div>
      <div class="service-price"><span class="price-amt" style="color:#8B4CC9">₦450,000</span><span class="price-period">6-month programme</span></div>
      <a href="{{ route('enrollment.create') }}" class="service-enroll-btn" style="background:rgba(139,76,201,0.15);color:#8B4CC9;">Enroll Now</a>
    </div>
    <div class="service-col" style="border-color:rgba(201,76,126,0.2)">
      <div class="service-col-header" style="background:linear-gradient(135deg,rgba(201,76,126,0.08),transparent)"><span class="service-icon">🎬</span><span class="service-badge" style="background:rgba(201,76,126,0.15);color:#C94C7E;">Creative</span><h3>Video Creation</h3></div>
      <div class="service-col-body"><ul><li>Script &amp; Storyboarding</li><li>Camera &amp; Lighting Setup</li><li>Premiere Pro Full Stack</li><li>After Effects &amp; Motion</li><li>YouTube Channel Strategy</li><li>Reels &amp; Shorts Production</li><li>Corporate Video Output</li></ul></div>
      <div class="service-price"><span class="price-amt" style="color:#C94C7E">₦300,000</span><span class="price-period">Full programme</span></div>
      <a href="{{ route('enrollment.create') }}" class="service-enroll-btn" style="background:rgba(201,76,126,0.15);color:#C94C7E;">Enroll Now</a>
    </div>
    <div class="service-col" style="border-color:rgba(201,122,76,0.2)">
      <div class="service-col-header" style="background:linear-gradient(135deg,rgba(201,122,76,0.08),transparent)"><span class="service-icon">📝</span><span class="service-badge" style="background:rgba(201,122,76,0.15);color:#C97A4C;">Full Stack</span><h3>Content Management</h3></div>
      <div class="service-col-body"><ul><li>WordPress Full Stack</li><li>Editorial Planning</li><li>SEO Content Writing</li><li>Blog &amp; Podcast Systems</li><li>AI Content Tools</li><li>Analytics &amp; Reporting</li><li>Social Media Calendars</li></ul></div>
      <div class="service-price"><span class="price-amt" style="color:#C97A4C">₦300,000</span><span class="price-period">Full programme</span></div>
      <a href="{{ route('enrollment.create') }}" class="service-enroll-btn" style="background:rgba(201,122,76,0.15);color:#C97A4C;">Enroll Now</a>
    </div>
  </div>
</section>

<section id="why">
  <div class="why-content">
    <div class="section-eyebrow">Why BizySkills</div>
    <h2 class="section-title">Training Built for Real-World Results</h2>
    <p class="section-sub">We don't teach theory. We build careers — through live instruction, real client projects, and a network that opens doors.</p>
    <div class="why-points">
      <div class="why-point"><div class="why-point-icon">🎯</div><div class="why-point-text"><h4>Industry-Focused Curriculum</h4><p>Every module is designed with employers in mind. Learn what's actually used in top agencies, startups, and enterprises today.</p></div></div>
      <div class="why-point"><div class="why-point-icon">👨‍🏫</div><div class="why-point-text"><h4>Expert Mentors, Not Just Tutors</h4><p>All instructors are active practitioners with 5+ years of industry experience. Real insights, not recycled slides.</p></div></div>
      <div class="why-point"><div class="why-point-icon">💼</div><div class="why-point-text"><h4>Career Support &amp; Placement</h4><p>CV reviews, interview prep, portfolio building, and employer introductions — we don't stop at the certificate.</p></div></div>
      <div class="why-point"><div class="why-point-icon">🔄</div><div class="why-point-text"><h4>Flexible Learning Options</h4><p>Weekend and evening classes available. Learn without pausing your current job or commitments.</p></div></div>
    </div>
  </div>
  <div class="why-visual">
    <div class="testimonial-stack">
      <div class="t-card"><div class="stars">★★★★★</div><p class="t-quote">"BizySkills' Web Development programme completely transformed my career. Within 3 months of graduating, I landed a full-stack developer role paying 3× my previous salary."</p><div class="t-author"><div class="t-avatar">AO</div><div><div class="t-name">Adaeze Okonkwo</div><div class="t-role">Full Stack Developer · Class of 2024</div></div></div></div>
      <div class="t-card"><div class="stars">★★★★★</div><p class="t-quote">"The Digital Marketing Full Stack course gave me everything I needed to launch my own agency. The ROI has been incredible — I paid back my course fees within 6 weeks of graduating."</p><div class="t-author"><div class="t-avatar">KE</div><div><div class="t-name">Kelechi Emeka</div><div class="t-role">Marketing Agency Founder · Class of 2023</div></div></div></div>
      <div class="t-card"><div class="stars">★★★★★</div><p class="t-quote">"CRM &amp; Automation opened doors I didn't even know existed. I'm now automating entire sales pipelines for enterprise clients — skills I never thought I'd have."</p><div class="t-author"><div class="t-avatar">TJ</div><div><div class="t-name">Tunde James</div><div class="t-role">CRM Consultant · Class of 2024</div></div></div></div>
    </div>
  </div>
</section>

<section id="process">
  <div class="process-header">
    <div class="section-eyebrow">How It Works</div>
    <h2 class="section-title">Your Path from <br>Beginner to Career-Ready</h2>
  </div>
  <div class="process-steps">
    <div class="process-step"><div class="step-num">01</div><h4>Choose Your Programme</h4><p>Browse the 6 full stack programmes and pick the one aligned to your career goals.</p></div>
    <div class="process-step"><div class="step-num">02</div><h4>Apply &amp; Enroll</h4><p>Complete a short application form. Flexible payment plans available to all accepted students.</p></div>
    <div class="process-step"><div class="step-num">03</div><h4>Learn &amp; Build</h4><p>Attend live classes, work on real projects, and get weekly feedback from expert mentors.</p></div>
    <div class="process-step"><div class="step-num">04</div><h4>Get Certified</h4><p>Complete your programme and earn an industry-recognised BizySkills certificate.</p></div>
    <div class="process-step"><div class="step-num">05</div><h4>Launch Your Career</h4><p>Access our career support team, alumni network, and employer introductions.</p></div>
  </div>
</section>

<section id="faq">
  <div class="faq-grid">
    <div class="faq-header">
      <div class="section-eyebrow">FAQ</div>
      <h2 class="section-title">Common Questions</h2>
      <p class="section-sub">Everything you need to know before enrolling. Still have questions? <a href="#cta-banner" style="color:var(--gold);">Contact us</a>.</p>
    </div>
    <div class="faq-items">
      <div class="faq-item open"><button class="faq-q" onclick="toggleFAQ(this)">Do I need prior experience to enroll?<span class="faq-arrow">+</span></button><div class="faq-a">No prior experience is required for most programmes. Our Digital Marketing, Web Development, and Content Management courses start from the fundamentals. For CRM &amp; Automation, basic computer literacy is recommended.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFAQ(this)">Are classes online or in-person?<span class="faq-arrow">+</span></button><div class="faq-a">We offer both online (live virtual) and in-person options depending on the programme and cohort. Recordings are available for all live sessions so you never miss a lesson.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFAQ(this)">Can I pay in installments?<span class="faq-arrow">+</span></button><div class="faq-a">Yes. Flexible payment plans are available for all programmes. You can split payments into 2 or 3 installments. Speak to our admissions team for your preferred plan.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFAQ(this)">What certificate will I receive?<span class="faq-arrow">+</span></button><div class="faq-a">Upon successful completion of your programme, you will receive a BizySkills certificate of completion. Certain programmes also prepare you for external certifications such as Google, HubSpot, and PMP.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFAQ(this)">How long are the programmes?<span class="faq-arrow">+</span></button><div class="faq-a">Programmes range from 3 to 6 months depending on the track. Digital Marketing is 3 months; Web Development and CRM &amp; Automation are 6 months. Other programmes have flexible scheduling options.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFAQ(this)">Is there career support after graduation?<span class="faq-arrow">+</span></button><div class="faq-a">Absolutely. Every graduate gets access to our Career Support programme which includes CV reviews, LinkedIn profile optimisation, mock interviews, portfolio reviews, and employer introductions through our hiring partner network.</div></div>
    </div>
  </div>
</section>

<section id="cta-banner">
  <h2 class="section-title">Ready to Build Your <span style="color:var(--gold)">Tech Career?</span></h2>
  <p class="section-sub">Join the next BizySkills cohort and gain the full stack skills that employers are hiring for right now. Flexible payments available.</p>
  <div class="cta-btns">
    <a href="#courses" class="btn-primary">Enroll Now →</a>
    <a href="#courses" class="btn-secondary">Browse All Courses</a>
  </div>
  <p class="cohort-note">🗓 <strong>Next cohort starts soon.</strong> Limited seats available — secure yours today.</p>
</section>

<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <a href="#" class="footer-logo-wrap">
        <div class="footer-logo-icon">B</div>
        <div class="logo-wordmark"><span class="biz">Bizy</span><span class="skills">Skills</span></div>
      </a>
      <p>BizySkills is Lagos's premier training hub for Digital Marketing, Web Development, Project Management, CRM, Video Production, and Content Management.</p>
      <div class="footer-socials">
        <a class="social-btn" href="#">𝕏</a>
        <a class="social-btn" href="#">in</a>
        <a class="social-btn" href="#">f</a>
        <a class="social-btn" href="#">▶</a>
        <a class="social-btn" href="#">📸</a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Programmes</h4>
      <ul>
        <li><a href="#courses">Digital Marketing</a></li><li><a href="#courses">Web Development</a></li><li><a href="#courses">Project Management</a></li><li><a href="#courses">CRM &amp; Automation</a></li><li><a href="#courses">Video Creation</a></li><li><a href="#courses">Content Management</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <ul>
        <li><a href="#">About BizySkills</a></li><li><a href="#">Our Instructors</a></li><li><a href="#">Success Stories</a></li><li><a href="#">Blog &amp; Resources</a></li><li><a href="#">Careers</a></li><li><a href="#">Contact Us</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Support</h4>
      <ul>
        <li><a href="#faq">FAQ</a></li><li><a href="#">Payment Plans</a></li><li><a href="#">Admissions Process</a></li><li><a href="#">Terms &amp; Conditions</a></li><li><a href="#">Privacy Policy</a></li><li><a href="#">Refund Policy</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2025 BizySkills. All rights reserved.</span>
    <span>Built for ambitious professionals in Lagos, Nigeria 🇳🇬</span>
  </div>
</footer>

<script>
function toggleFAQ(btn) {
  const item = btn.closest('.faq-item');
  const isOpen = item.classList.contains('open');
  document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
  if (!isOpen) item.classList.add('open');
}
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.style.opacity = '1'; e.target.style.transform = 'translateY(0)'; } });
}, { threshold: 0.15 });
document.querySelectorAll('.course-card, .service-col, .why-point, .process-step, .t-card').forEach(el => {
  el.style.opacity = '0'; el.style.transform = 'translateY(20px)'; el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
  observer.observe(el);
});
document.querySelectorAll('.services-grid .service-col, .courses-grid .course-card').forEach((el, i) => { el.style.transitionDelay = (i * 0.08) + 's'; });
</script>
</body>
</html>