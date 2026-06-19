<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Abyakta Digital — AI Image Tools</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --maroon-deep:    #4A0E1A;
        --maroon-core:    #7B1D2E;
        --maroon-bright:  #A0263A;
        --maroon-vivid:   #C23050;
        --maroon-glow:    #E84070;
        --maroon-blush:   #F5A0B5;
        --maroon-light:   #FDEEF2;
        --cream:          #FFF8F0;
        --cream-warm:     #FFF1E6;
        --gold:           #F0B44A;
        --gold-light:     #FAD88A;
        --white:          #FFFFFF;
        --text-dark:      #1A0810;
        --text-mid:       #5C2233;
        --text-soft:      #9E6070;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--cream);
        color: var(--text-dark);
        overflow-x: hidden;
    }

    /* ── NAVBAR ── */
    nav {
        position: fixed; top: 0; left: 0; right: 0; z-index: 100;
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.2rem 6%;
        background: rgba(74, 14, 26, 0.92);
        backdrop-filter: blur(18px);
        border-bottom: 1px solid rgba(255,255,255,0.08);
        z-index: 999;
    }
    .logo {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem; font-weight: 900;
        color: var(--white);
        letter-spacing: -0.5px;
    }
    .logo span { color: var(--gold); }
    .nav-links {
        display: flex; gap: 2.4rem; list-style: none;
    }
    .nav-links a {
        font-size: 0.92rem; font-weight: 400; letter-spacing: 0.03em;
        color: rgba(255,255,255,0.75);
        text-decoration: none; transition: color 0.2s;
    }
    .nav-links a:hover { color: var(--gold); }
    .nav-cta {
        background: var(--gold);
        color: var(--maroon-deep) !important;
        font-weight: 600 !important;
        padding: 0.5rem 1.4rem;
        border-radius: 100px;
        transition: background 0.2s, transform 0.2s !important;
    }
    .nav-cta:hover { background: var(--gold-light) !important; transform: translateY(-1px); }

    /* TOGGLE */
        .menu-toggle {
        display: none;
        font-size: 1.8rem;
        color: white;
        cursor: pointer;
        position: relative;
        z-index: 1000;
        }
    /* ── HERO ── */
    .hero {
        min-height: 100vh;
        background:
        radial-gradient(ellipse 80% 60% at 70% 50%, rgba(162,38,58,0.28) 0%, transparent 70%),
        radial-gradient(ellipse 50% 80% at 10% 80%, rgba(240,180,74,0.12) 0%, transparent 60%),
        linear-gradient(160deg, var(--maroon-deep) 0%, #6A1527 40%, #3D0B16 100%);
        display: flex; align-items: center;
        padding: 6rem 6% 4rem;
        position: relative; overflow: hidden;
    }
    .hero::before {
        content: '';
        position: absolute; inset: 0;
        background-image:
        radial-gradient(circle at 20% 20%, rgba(255,255,255,0.04) 1px, transparent 1px),
        radial-gradient(circle at 80% 80%, rgba(255,255,255,0.03) 1px, transparent 1px);
        background-size: 60px 60px, 90px 90px;
        pointer-events: none;
    }
    .hero-content { position: relative; max-width: 56%; }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: rgba(240,180,74,0.15);
        border: 1px solid rgba(240,180,74,0.4);
        color: var(--gold-light);
        font-size: 0.8rem; font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase;
        padding: 0.35rem 1rem; border-radius: 100px;
        margin-bottom: 1.8rem;
    }
    .hero-badge::before { content: '✦'; font-size: 0.7rem; }
    h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(3rem, 5.5vw, 5rem);
        font-weight: 900; line-height: 1.08;
        color: var(--white);
        margin-bottom: 1.4rem;
    }
    h1 em {
        font-style: normal;
        color: var(--gold);
        display: block;
    }
    .hero-sub {
        font-size: 1.1rem; font-weight: 300; line-height: 1.75;
        color: rgba(255,255,255,0.65);
        max-width: 480px; margin-bottom: 2.8rem;
    }
    .hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; }
    .btn-primary {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: linear-gradient(135deg, var(--gold) 0%, #E8993A 100%);
        color: var(--maroon-deep);
        font-size: 0.97rem; font-weight: 600;
        padding: 0.85rem 2rem; border-radius: 100px;
        text-decoration: none; border: none; cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 4px 24px rgba(240,180,74,0.35);
    }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(240,180,74,0.45); }
    .btn-secondary {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: transparent;
        color: var(--white);
        font-size: 0.97rem; font-weight: 400;
        padding: 0.85rem 2rem; border-radius: 100px;
        text-decoration: none; border: 1px solid rgba(255,255,255,0.25);
        cursor: pointer; transition: border-color 0.2s, background 0.2s;
    }
    .btn-secondary:hover { border-color: rgba(255,255,255,0.6); background: rgba(255,255,255,0.06); }

    .hero-visual {
        position: absolute; right: 4%; top: 50%; transform: translateY(-50%);
        width: 38%; max-width: 520px;
    }
    .upload-card {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.14);
        border-radius: 24px;
        padding: 2.5rem;
        backdrop-filter: blur(12px);
    }
    .upload-zone {
        border: 2px dashed rgba(240,180,74,0.5);
        border-radius: 16px;
        padding: 3rem 2rem;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
    }
    .upload-zone:hover { border-color: var(--gold); background: rgba(240,180,74,0.05); }
    .upload-icon {
        width: 64px; height: 64px; margin: 0 auto 1rem;
        background: linear-gradient(135deg, rgba(162,38,58,0.6), rgba(74,14,26,0.8));
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem;
    }
    .upload-zone p { color: rgba(255,255,255,0.6); font-size: 0.9rem; line-height: 1.6; }
    .upload-zone strong { color: var(--gold); font-weight: 500; }
    .upload-formats {
        display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;
        margin-top: 1.2rem;
    }
    .fmt-tag {
        font-size: 0.7rem; font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase;
        color: rgba(255,255,255,0.5);
        background: rgba(255,255,255,0.07);
        padding: 0.25rem 0.6rem; border-radius: 6px;
    }
    .hero-stats {
        display: flex; gap: 0; margin-top: 1.8rem;
        border-top: 1px solid rgba(255,255,255,0.08);
        padding-top: 1.4rem;
    }
    .stat-item {
        flex: 1; text-align: center;
        padding: 0 1rem;
        border-right: 1px solid rgba(255,255,255,0.08);
    }
    .stat-item:last-child { border-right: none; }
    .stat-num { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--gold); }
    .stat-lbl { font-size: 0.75rem; color: rgba(255,255,255,0.45); margin-top: 0.2rem; }

    /* ── SECTION BASE ── */
    section { padding: 6rem 6%; }
    .section-label {
        font-size: 0.78rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase;
        color: var(--maroon-vivid); margin-bottom: 0.8rem;
    }
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 3.5vw, 3rem);
        font-weight: 700; line-height: 1.2;
        color: var(--maroon-deep); margin-bottom: 1rem;
    }
    .section-desc {
        font-size: 1.05rem; font-weight: 300; line-height: 1.8;
        color: var(--text-soft); max-width: 520px;
    }

    /* ── FEATURES ── */
    .features-section { background: var(--white); }
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem; margin-top: 3.5rem;
    }
    .feature-card {
        background: var(--cream);
        border: 1px solid rgba(162,38,58,0.1);
        border-radius: 20px; padding: 2rem;
        transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
        position: relative; overflow: hidden;
    }
    .feature-card::before {
        content: ''; position: absolute;
        top: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, var(--maroon-vivid), var(--gold));
        opacity: 0; transition: opacity 0.25s;
    }
    .feature-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(123,29,46,0.12); border-color: rgba(162,38,58,0.25); }
    .feature-card:hover::before { opacity: 1; }
    .feature-icon {
        width: 52px; height: 52px;
        background: linear-gradient(135deg, var(--maroon-vivid), var(--maroon-deep));
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; margin-bottom: 1.4rem;
    }
    .feature-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.25rem; font-weight: 700;
        color: var(--maroon-deep); margin-bottom: 0.6rem;
    }
    .feature-card p {
        font-size: 0.92rem; line-height: 1.7; color: var(--text-soft); font-weight: 300;
    }
    .feature-tag {
        display: inline-block;
        margin-top: 1.2rem;
        font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase;
        color: var(--maroon-vivid);
        background: rgba(194,48,80,0.08);
        padding: 0.25rem 0.75rem; border-radius: 100px;
    }

    /* ── HOW IT WORKS ── */
    .how-section {
        background: linear-gradient(170deg, var(--maroon-deep) 0%, #5C1220 100%);
        position: relative; overflow: hidden;
    }
    .how-section::before {
        content: '';
        position: absolute; top: -40%; right: -10%;
        width: 700px; height: 700px;
        background: radial-gradient(circle, rgba(194,48,80,0.2) 0%, transparent 65%);
        pointer-events: none;
    }
    .how-section .section-title { color: var(--white); }
    .how-section .section-label { color: var(--gold); }
    .how-section .section-desc { color: rgba(255,255,255,0.55); }
    .steps-row {
        display: flex; gap: 0; margin-top: 4rem;
        position: relative;
    }
    .steps-row::before {
        content: '';
        position: absolute; top: 32px; left: 10%; right: 10%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(240,180,74,0.4), rgba(240,180,74,0.4), transparent);
    }
    .step {
        flex: 1; text-align: center; padding: 0 1.5rem;
        position: relative;
    }
    .step-num {
        width: 64px; height: 64px; border-radius: 50%;
        background: linear-gradient(135deg, var(--gold) 0%, #D8903A 100%);
        display: flex; align-items: center; justify-content: center;
        font-family: 'Playfair Display', serif;
        font-size: 1.4rem; font-weight: 900; color: var(--maroon-deep);
        margin: 0 auto 1.6rem;
        position: relative; z-index: 1;
        box-shadow: 0 4px 20px rgba(240,180,74,0.3);
    }
    .step h4 {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem; font-weight: 700; color: var(--white);
        margin-bottom: 0.6rem;
    }
    .step p { font-size: 0.88rem; line-height: 1.7; color: rgba(255,255,255,0.5); font-weight: 300; }

    /* ── PRICING ── */
    .pricing-section { background: var(--cream-warm); }
    .pricing-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem; margin-top: 3.5rem;
        max-width: 960px;
    }
    .price-card {
        background: var(--white);
        border: 1.5px solid rgba(162,38,58,0.12);
        border-radius: 24px; padding: 2.4rem 2rem;
        position: relative; transition: transform 0.25s;
    }
    .price-card:hover { transform: translateY(-4px); }
    .price-card.featured {
        background: linear-gradient(170deg, var(--maroon-core) 0%, var(--maroon-deep) 100%);
        border-color: transparent;
        box-shadow: 0 16px 48px rgba(123,29,46,0.3);
    }
    .popular-badge {
        position: absolute; top: -14px; left: 50%; transform: translateX(-50%);
        background: var(--gold);
        color: var(--maroon-deep);
        font-size: 0.7rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;
        padding: 0.3rem 1.2rem; border-radius: 100px;
        white-space: nowrap;
    }
    .plan-name {
        font-size: 0.8rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase;
        color: var(--text-soft); margin-bottom: 0.8rem;
    }
    .price-card.featured .plan-name { color: rgba(255,255,255,0.55); }
    .plan-price {
        font-family: 'Playfair Display', serif;
        font-size: 3rem; font-weight: 900; line-height: 1;
        color: var(--maroon-deep); margin-bottom: 0.4rem;
    }
    .price-card.featured .plan-price { color: var(--white); }
    .plan-price sup { font-size: 1.4rem; vertical-align: super; }
    .plan-period { font-size: 0.85rem; color: var(--text-soft); margin-bottom: 1.8rem; }
    .price-card.featured .plan-period { color: rgba(255,255,255,0.45); }
    .plan-features { list-style: none; margin-bottom: 2rem; }
    .plan-features li {
        font-size: 0.9rem; padding: 0.5rem 0;
        border-bottom: 1px solid rgba(162,38,58,0.06);
        color: var(--text-mid);
        display: flex; align-items: center; gap: 0.6rem;
    }
    .price-card.featured .plan-features li { color: rgba(255,255,255,0.75); border-bottom-color: rgba(255,255,255,0.08); }
    .plan-features li::before { content: '✓'; color: var(--maroon-vivid); font-weight: 700; }
    .price-card.featured .plan-features li::before { color: var(--gold); }
    .btn-plan {
        display: block; text-align: center;
        padding: 0.85rem; border-radius: 100px;
        font-size: 0.92rem; font-weight: 600;
        text-decoration: none; cursor: pointer;
        border: 2px solid var(--maroon-vivid); color: var(--maroon-vivid);
        transition: background 0.2s, color 0.2s;
    }
    .btn-plan:hover { background: var(--maroon-vivid); color: var(--white); }
    .price-card.featured .btn-plan {
        background: var(--gold); border-color: var(--gold); color: var(--maroon-deep);
    }
    .price-card.featured .btn-plan:hover { background: var(--gold-light); border-color: var(--gold-light); }

    /* ── TESTIMONIALS ── */
    .testimonials-section { background: var(--white); }
    .testi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem; margin-top: 3rem;
    }
    .testi-card {
        background: var(--cream);
        border: 1px solid rgba(162,38,58,0.1);
        border-radius: 20px; padding: 1.8rem;
        position: relative;
    }
    .quote-mark {
        font-family: 'Playfair Display', serif;
        font-size: 4rem; line-height: 1;
        color: var(--maroon-blush);
        position: absolute; top: 1rem; right: 1.5rem;
    }
    .testi-text {
        font-size: 0.95rem; line-height: 1.75; color: var(--text-mid);
        font-weight: 300; margin-bottom: 1.4rem;
    }
    .testi-author { display: flex; align-items: center; gap: 0.8rem; }
    .avatar {
        width: 40px; height: 40px; border-radius: 50%;
        background: linear-gradient(135deg, var(--maroon-vivid), var(--maroon-deep));
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem; font-weight: 600; color: var(--white);
        flex-shrink: 0;
    }
    .author-name { font-size: 0.9rem; font-weight: 600; color: var(--maroon-deep); }
    .author-role { font-size: 0.78rem; color: var(--text-soft); }
    .stars { color: var(--gold); font-size: 0.85rem; letter-spacing: 1px; margin-bottom: 0.8rem; }

    /* ── CTA BANNER ── */
    .cta-section {
        background: linear-gradient(135deg, var(--maroon-vivid) 0%, var(--maroon-deep) 100%);
        text-align: center; padding: 7rem 6%;
        position: relative; overflow: hidden;
    }
    .cta-section::before {
        content: '';
        position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%);
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(240,180,74,0.12) 0%, transparent 65%);
        pointer-events: none;
    }
    .cta-section h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 900; color: var(--white);
        margin-bottom: 1rem; position: relative;
    }
    .cta-section p {
        font-size: 1.05rem; color: rgba(255,255,255,0.65);
        font-weight: 300; margin-bottom: 2.5rem; position: relative;
    }

    /* ── FOOTER ── */
    footer {
        background: var(--maroon-deep);
        color: rgba(255,255,255,0.5);
        padding: 3.5rem 6% 2rem;
    }
    .footer-top {
        display: flex; justify-content: space-between; align-items: flex-start;
        flex-wrap: wrap; gap: 2.5rem; padding-bottom: 2.5rem;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        margin-bottom: 2rem;
    }
    .footer-brand .logo { font-size: 1.3rem; display: block; margin-bottom: 0.8rem; }
    .footer-brand p { font-size: 0.85rem; line-height: 1.7; max-width: 220px; }
    .footer-links h5 {
        font-size: 0.78rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;
        color: rgba(255,255,255,0.75); margin-bottom: 1rem;
    }
    .footer-links ul { list-style: none; }
    .footer-links li { margin-bottom: 0.55rem; }
    .footer-links a { color: rgba(255,255,255,0.45); text-decoration: none; font-size: 0.88rem; transition: color 0.2s; }
    .footer-links a:hover { color: var(--gold); }
    .footer-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
    .footer-bottom p { font-size: 0.8rem; }
    .socials { display: flex; gap: 0.8rem; }
    .social-btn {
        width: 34px; height: 34px;
        background: rgba(255,255,255,0.07);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.9rem; cursor: pointer;
        transition: background 0.2s;
        text-decoration: none; color: rgba(255,255,255,0.6);
    }
    .social-btn:hover { background: rgba(240,180,74,0.2); color: var(--gold); }

    @media (max-width: 860px) {
        .hero-visual { display: none; }
        .hero-content { max-width: 100%; }
        .steps-row { flex-direction: column; gap: 2rem; }
        .steps-row::before { display: none; }
    }

    /* MOBILE */
    @media (max-width: 768px) {

        .menu-toggle {
            display: block;
        }

        .nav-links {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;

            display: flex; /* ⬅️ penting (kadang hilang) */
            flex-direction: column;

            background: rgba(74, 14, 26, 0.98);
            z-index: 998;

            padding: 2rem 0;

            transform: translateY(-20px);
            opacity: 0;
            visibility: hidden; /* ⬅️ tambah ini */

            transition: all 0.3s ease;
            text-align: center;
        }

        .nav-links.active {
            transform: translateY(0);
            opacity: 1;
            visibility: visible; /* ⬅️ penting */
        }
        .nav-links li {
            width: 100%;
        }

        .nav-links a {
            display: block;
            width: 100%;
        }
        .nav-cta {
            display: inline-block;
            margin-top: 0.5rem;
        }
    }

    /* file upload */
    .upload-zone.dragover {
        border: 2px dashed #00c853;
        background: #f1fff5;
    }

    .upload-section {
        padding: 80px 20px;
        background: #f9fafb;
        text-align: center;
    }

    .upload-container {
        max-width: 800px;
        margin: auto;
    }

    .upload-title {
        font-size: 32px;
        margin-bottom: 10px;
    }

    .upload-desc {
        color: #666;
        margin-bottom: 30px;
    }

    .upload-zone {
        border: 2px dashed #ccc;
        padding: 50px;
        border-radius: 15px;
        cursor: pointer;
        transition: 0.3s;
        background: white;
    }

    .upload-zone:hover {
        border-color: #00c853;
        background: #f8fff9;
    }

    .upload-zone.dragover {
        border-color: #00c853;
        background: #e8f5e9;
    }

    .upload-icon {
        font-size: 50px;
        margin-bottom: 10px;
    }

    .loading-text {
        margin-top: 20px;
        color: #00c853;
        font-weight: bold;
    }

    .result-box {
        margin-top: 30px;
        display: none;
    }

    #preview {
        max-width: 100%;
        border-radius: 10px;
        margin-bottom: 15px;
    }

    #downloadBtn {
        display: inline-block;
        padding: 12px 20px;
        background: #00c853;
        color: white;
        border-radius: 8px;
        text-decoration: none;
    }

    /* select */
    .mode-wrapper {
    margin-bottom: 20px;
    }

    .mode-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    }

    .mode-select {
    width: 100%;
    padding: 10px;
    border-radius: 10px;
    border: 2px solid #ddd;
    font-size: 14px;
    transition: 0.3s;
    }

    .mode-select:focus {
    border-color: #6366f1;
    outline: none;
    }

    .mode-select.error {
    border-color: red;
    background: #fff5f5;
    }

    .mode-error {
    color: red;
    font-size: 13px;
    margin-top: 5px;
    }

    .mode-desc {
    font-size: 13px;
    margin-top: 5px;
    color: #555;
    transition: 0.3s;
    }

    .logout-btn{
        border:none;
        cursor:pointer;
        font-family:inherit;
        font-size:0.92rem;
        line-height:normal;
    }

</style>

</head>
<body>

<!-- NAVBAR -->
{{-- <nav>
  <a href="{{ route('web_beranda') }}" style="text-decoration: none"><div class="logo">Abyakta Digital</div></a>

  <div class="menu-toggle" id="menu-toggle">☰</div>

  <ul class="nav-links" id="nav-links">
    <li><a href="#">Beranda</a></li>
    <li><a href="#">Riwayat</a></li>
    <li><a href="#">Statistik</a></li>
    <li><a href="{{ route('login') }}" class="nav-cta">Mulai Gratis</a></li>
  </ul>
</nav> --}}

<nav>
    <a href="{{ route('web_beranda') }}"
       style="text-decoration:none">

        <div class="logo">
            Abyakta Digital
        </div>

    </a>

    <div class="menu-toggle" id="menu-toggle">
        ☰
    </div>

    <ul class="nav-links" id="nav-links">

        <li>
            <a href="{{ route('web_beranda') }}">
                Beranda
            </a>
        </li>

        @auth

            <li>
                <a href="{{ route('remove_bg_ai') }}">
                    Remove BG
                </a>
            </li>

            <li>
                <a href="{{ route('riwayat') }}">
                    Riwayat
                </a>
            </li>

            <li>
                <a href="{{ route('statistik') }}">
                    Statistik
                </a>
            </li>

            <li>
                <a href="{{ route('logout') }}" class="nav-cta">
                    👤 {{ Auth::user()->name }}
                </a>
            </li>
        @endauth


        @guest

            <li><a href="{{ route('login') }}" class="nav-cta">Mulai Gratis</a></li>

        @endguest

    </ul>
</nav>

    @yield('content')


<!-- FOOTER -->
<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <div class="logo">Snap<span>Clear</span></div>
      <p>Platform AI terdepan untuk pemrosesan gambar profesional — cepat, mudah, dan akurat.</p>
    </div>
    <div class="footer-links">
      <h5>Produk</h5>
      <ul>
        <li><a href="#">Remove Background</a></li>
        <li><a href="#">Perbaiki Foto</a></li>
        <li><a href="#">Ganti Background</a></li>
        <li><a href="#">Editor Gambar</a></li>
        <li><a href="#">API & Integrasi</a></li>
      </ul>
    </div>
    <div class="footer-links">
      <h5>Perusahaan</h5>
      <ul>
        <li><a href="#">Tentang Kami</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Karier</a></li>
        <li><a href="#">Kemitraan</a></li>
      </ul>
    </div>
    <div class="footer-links">
      <h5>Dukungan</h5>
      <ul>
        <li><a href="#">Pusat Bantuan</a></li>
        <li><a href="#">Dokumentasi API</a></li>
        <li><a href="#">Status Sistem</a></li>
        <li><a href="#">Hubungi Kami</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2025 Abyakta Digital. Hak cipta dilindungi.</p>
    <div class="socials">
      <a href="#" class="social-btn">𝕏</a>
      <a href="#" class="social-btn">in</a>
      <a href="#" class="social-btn">📷</a>
    </div>
  </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('menu-toggle');
        const navLinks = document.getElementById('nav-links');

        // toggle buka/tutup
        toggle.addEventListener('click', function (e) {
            e.stopPropagation(); // ⬅️ biar tidak langsung ketutup
            navLinks.classList.toggle('active');
        });

        // klik di luar menu
        document.addEventListener('click', function (e) {
            const isClickInsideMenu = navLinks.contains(e.target);
            const isClickToggle = toggle.contains(e.target);

            if (!isClickInsideMenu && !isClickToggle) {
            navLinks.classList.remove('active');
            }
        });
        document.querySelectorAll('#nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });
    });
</>
</body>
</html>
