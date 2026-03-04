<?php
include 'includes/config.php';

$queryBerita = mysqli_query($conn, "SELECT id FROM news WHERE status='publish'");
$totalBerita = $queryBerita ? mysqli_num_rows($queryBerita) : 0;

$queryKategori = mysqli_query($conn, "SELECT id FROM categories");
$totalKategori = $queryKategori ? mysqli_num_rows($queryKategori) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Portal Diskominfosantik</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --blue: #5B8DEF;
            --blue-dark: #3D6FD6;
            --blue-mid: #7AA7F7;
            --blue-light: #EBF1FD;
            --blue-pale: #F0F5FF;
            --navy: #1A2E50;
            --navy-mid: #243D6A;
            --white: #FFFFFF;
            --gray-light: #F4F7FC;
            --gray-border: #D9E4F5;
            --text-body: #4E6188;
            --text-light: #8FA3C8;
            --dot-color: #C5D8F5;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Nunito Sans', sans-serif;
            color: var(--navy);
            background: var(--white);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--gray-border);
            box-shadow: 0 2px 12px rgba(91,141,239,0.06);
        }

        .navbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px;
            height: 74px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 32px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--navy);
            font-size: 14.5px;
            font-weight: 700;
            transition: color 0.25s;
            position: relative;
            padding-bottom: 3px;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--blue);
            border-radius: 2px;
            transition: width 0.3s;
        }

        .nav-links a:hover { color: var(--blue); }
        .nav-links a:hover::after { width: 100%; }

        /* Login Admin Button */
        .nav-btn-wrap { position: relative; }

        /* Garis biru di atas tombol — hanya muncul saat hover */
        .nav-btn-wrap::after {
            content: '';
            position: absolute;
            top: -6px;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--blue-mid);
            border-radius: 2px 2px 0 0;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-btn-wrap:hover::after { transform: scaleX(1); }

        .nav-btn {
            background: var(--blue);
            color: white;
            padding: 12px 28px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 800;
            font-family: 'Nunito Sans', sans-serif;
            letter-spacing: 0.2px;
            transition: all 0.25s;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }

        /* Shine sweep */
        .nav-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.45s ease;
        }

        .nav-btn:hover::before { left: 140%; }

        .nav-btn:hover {
            background: var(--blue-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(91,141,239,0.35);
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
        }

        .hamburger span {
            width: 24px;
            height: 2.5px;
            background: var(--navy);
            border-radius: 2px;
            transition: all 0.3s;
            display: block;
        }

        .hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }

        .nav-mobile {
            display: none;
            flex-direction: column;
            background: white;
            border-top: 1px solid var(--gray-border);
            padding: 24px 40px;
            gap: 18px;
        }

        .nav-mobile.open { display: flex; }

        .nav-mobile a {
            text-decoration: none;
            color: var(--navy);
            font-size: 16px;
            font-weight: 700;
            transition: color 0.2s;
        }

        .nav-mobile a:hover { color: var(--blue); }

        /* ===== HERO ===== */
        .hero {
            background: var(--white);
            min-height: calc(100vh - 74px);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-deco-tl {
            position: absolute;
            top: 60px; left: 60px;
            width: 80px; height: 80px;
            border: 3px solid var(--blue);
            border-radius: 4px;
            transform: rotate(20deg);
            opacity: 0.2;
        }

        .hero-deco-bl {
            position: absolute;
            bottom: 60px; left: 80px;
            width: 120px; height: 120px;
            background: var(--blue);
            border-radius: 50%;
            opacity: 0.07;
        }

        .hero-dots {
            position: absolute;
            bottom: 40px; right: 120px;
            display: grid;
            grid-template-columns: repeat(8, 10px);
            gap: 8px;
            z-index: 0;
        }

        .hero-dots span {
            width: 4px; height: 4px;
            background: var(--dot-color);
            border-radius: 50%;
            display: block;
        }

        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 2;
            width: 100%;
        }

        .hero-text h1 {
            font-size: 58px;
            font-weight: 900;
            color: var(--navy);
            line-height: 1.1;
            margin-bottom: 22px;
            letter-spacing: -1.5px;
            font-family: 'Lora', serif;
        }

        .hero-text p {
            font-size: 16px;
            color: var(--text-body);
            line-height: 1.75;
            margin-bottom: 36px;
            max-width: 420px;
        }

        .hero-actions { display: flex; align-items: center; gap: 28px; }

        .hero-btn-primary {
            background: var(--blue);
            color: white;
            padding: 14px 34px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.25s;
            display: inline-block;
            font-family: 'Lora', serif;
        }

        .hero-btn-primary:hover {
            background: var(--blue-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(91,141,239,0.35);
        }

        .hero-mini-stats { display: flex; gap: 16px; margin-top: 28px; }

        .hero-mini-stat {
            background: var(--blue-pale);
            border: 1.5px solid var(--gray-border);
            border-radius: 10px;
            padding: 12px 20px;
            text-align: center;
        }

        .hero-mini-stat strong {
            display: block;
            font-size: 24px;
            font-weight: 900;
            color: var(--navy);
            font-family: 'Lora', serif;
            line-height: 1;
        }

        .hero-mini-stat span {
            font-size: 11px;
            color: var(--text-light);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .hero-visual { display: flex; justify-content: center; align-items: center; }

        .hero-circle-frame {
            width: 500px; height: 500px;
            border-radius: 50%;
            overflow: hidden;
            background: linear-gradient(135deg, #A8C4F5 0%, #5B8DEF 100%);
            box-shadow: 0 30px 80px rgba(91,141,239,0.22);
        }

        .hero-circle-frame img {
            width: 100%; height: 100%;
            object-fit: contain;
            display: block;
            padding: 40px;
            background: #c8d0dc;
        }

        /* ===== SECTION BASE ===== */
        .section-label {
            display: inline-block;
            font-size: 12px;
            font-weight: 800;
            color: var(--blue);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 40px;
            font-weight: 900;
            color: var(--navy);
            line-height: 1.15;
            letter-spacing: -1px;
            margin-bottom: 14px;
            font-family: 'Lora', serif;
        }

        .section-sub {
            font-size: 16px;
            color: var(--text-body);
            line-height: 1.7;
            max-width: 520px;
        }

        /* ===== SERVICES ===== */
        .services { background: var(--gray-light); padding: 90px 0; }

        .services-inner { max-width: 1200px; margin: 0 auto; padding: 0 40px; }

        .services-head { text-align: center; margin-bottom: 50px; }
        .services-head .section-sub { margin: 0 auto; }

        .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }

        .service-card {
            background: white;
            border-radius: 16px;
            padding: 38px 30px;
            text-decoration: none;
            border: 1.5px solid var(--gray-border);
            transition: all 0.3s;
            display: block;
            position: relative;
            overflow: hidden;
        }

        .service-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue), var(--blue-mid));
            transform: scaleX(0);
            transition: transform 0.3s;
            transform-origin: left;
        }

        .service-card:hover {
            border-color: var(--blue);
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(91,141,239,0.12);
        }

        .service-card:hover::after { transform: scaleX(1); }

        .service-icon {
            width: 70px; height: 70px;
            background: var(--blue-light);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 22px;
        }

        .service-icon img { width: 40px; height: 40px; object-fit: contain; }

        .service-card h3 { font-size: 19px; font-weight: 800; color: var(--navy); margin-bottom: 10px; font-family: 'Lora', serif; }
        .service-card p { font-size: 14px; color: var(--text-body); line-height: 1.65; margin: 0; }

        /* ===== ABOUT ===== */
        .about { padding: 100px 0; background: white; }

        .about-inner {
            max-width: 1200px; margin: 0 auto; padding: 0 40px;
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 80px; align-items: center;
        }

        .about-visual { position: relative; padding: 20px 20px 60px 0; }

        .about-card-main {
            background: linear-gradient(135deg, var(--blue) 0%, var(--blue-dark) 100%);
            border-radius: 20px; padding: 46px 36px; color: white;
            position: relative; z-index: 2;
            box-shadow: 0 20px 60px rgba(91,141,239,0.28);
        }

        .about-card-deco {
            position: absolute; top: 0; right: 0; left: 20px; bottom: 40px;
            background: rgba(91,141,239,0.1);
            border-radius: 20px; border: 1.5px solid rgba(91,141,239,0.2);
            z-index: 1;
        }

        .about-lembaga-icon {
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
        }

        .about-lembaga-icon img { width: 48px; height: 48px; object-fit: contain; }

        .about-card-main h3 { font-size: 26px; font-weight: 900; margin-bottom: 4px; font-family: 'Lora', serif; }
        .about-card-main .sub { font-size: 12px; opacity: 0.8; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 28px; }

        .about-stat-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        .about-stat-box { background: rgba(255,255,255,0.15); border-radius: 12px; padding: 18px; text-align: center; }
        .about-stat-box h4 { font-size: 32px; font-weight: 900; line-height: 1; margin-bottom: 4px; font-family: 'Lora', serif; }
        .about-stat-box p { font-size: 11.5px; opacity: 0.85; margin: 0; font-weight: 600; }

        .about-text p { font-size: 16px; color: var(--text-body); line-height: 1.8; margin-bottom: 16px; }

        .about-quote {
            border-left: 4px solid var(--blue);
            background: var(--blue-light);
            padding: 20px 24px;
            border-radius: 0 12px 12px 0;
            margin-top: 24px;
        }

        .about-quote p { font-style: italic; color: var(--navy-mid); margin: 0; font-size: 15px; }

        /* ===== VISION MISI ===== */
        .vision { background: var(--gray-light); padding: 100px 0; }
        .vision-inner { max-width: 1200px; margin: 0 auto; padding: 0 40px; }
        .vision-head { margin-bottom: 50px; }
        .vision-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; }

        .visi-card {
            background: linear-gradient(135deg, #1E3A5F 0%, #0D2137 100%);
            border-radius: 20px; padding: 52px 44px; color: white;
            position: relative; overflow: hidden;
            min-height: 460px; display: flex; flex-direction: column; justify-content: center;
        }

        .visi-card::before {
            content: ''; position: absolute; top: -60px; right: -60px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(91,141,239,0.18), transparent 70%);
            border-radius: 50%;
        }

        .visi-card::after {
            content: ''; position: absolute; bottom: -40px; left: -40px;
            width: 150px; height: 150px;
            background: radial-gradient(circle, rgba(122,167,247,0.12), transparent 70%);
            border-radius: 50%;
        }

        .visi-label { font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: var(--blue-mid); margin-bottom: 10px; }
        .visi-card h3 { font-size: 36px; font-weight: 900; margin-bottom: 20px; font-family: 'Lora', serif; position: relative; z-index: 1; }
        .visi-card p { font-size: 16px; opacity: 0.9; line-height: 1.75; position: relative; z-index: 1; }

        .visi-icon-wrap {
            width: 90px; height: 90px;
            background: rgba(91,141,239,0.25);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 26px; position: relative; z-index: 1;
        }

        .visi-icon-wrap img { width: 52px; height: 52px; object-fit: contain; }

        .misi-card { background: white; border-radius: 20px; padding: 46px 40px; border: 1.5px solid var(--gray-border); }

        .misi-header { display: flex; align-items: center; gap: 16px; margin-bottom: 28px; }

        .misi-icon-wrap {
            width: 70px; height: 70px; background: var(--blue-light);
            border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        .misi-icon-wrap img { width: 42px; height: 42px; object-fit: contain; }

        .misi-title-group small { font-size: 11.5px; font-weight: 800; color: var(--blue); text-transform: uppercase; letter-spacing: 1.5px; }
        .misi-title-group h3 { font-size: 28px; font-weight: 900; color: var(--navy); font-family: 'Lora', serif; }

        .misi-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }

        .misi-list li {
            display: flex; align-items: flex-start; gap: 12px;
            font-size: 14.5px; color: var(--text-body);
            background: var(--gray-light); padding: 14px 16px;
            border-radius: 10px; line-height: 1.55; transition: all 0.25s;
        }

        .misi-list li:hover { background: var(--blue-light); color: var(--navy); }

        .misi-num {
            width: 26px; height: 26px; background: var(--blue); color: white;
            border-radius: 6px; display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 800; flex-shrink: 0; margin-top: 1px;
        }

        /* ===== FUNCTIONS ===== */
        .functions { padding: 100px 0; background: white; }
        .functions-inner { max-width: 1200px; margin: 0 auto; padding: 0 40px; }
        .functions-head { margin-bottom: 50px; }

        .tugas-banner {
            background: linear-gradient(135deg, var(--blue) 0%, var(--blue-dark) 100%);
            border-radius: 20px; padding: 44px 48px; color: white;
            display: flex; align-items: center; gap: 32px; margin-bottom: 32px;
        }

        .tugas-icon {
            width: 90px; height: 90px; background: rgba(255,255,255,0.2);
            border-radius: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        .tugas-icon img { width: 54px; height: 54px; object-fit: contain; }
        .tugas-banner h3 { font-size: 28px; font-weight: 900; margin-bottom: 8px; font-family: 'Lora', serif; }
        .tugas-banner p { font-size: 15.5px; opacity: 0.95; line-height: 1.7; }

        .fungsi-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }

        .fungsi-card {
            background: white; border: 1.5px solid var(--gray-border);
            border-radius: 14px; overflow: hidden; transition: all 0.3s;
        }

        .fungsi-card:hover { border-color: var(--blue); transform: translateY(-4px); box-shadow: 0 14px 40px rgba(91,141,239,0.1); }

        .fungsi-top { background: var(--blue-light); padding: 22px 26px; display: flex; align-items: center; gap: 14px; }

        .fungsi-num {
            width: 40px; height: 40px; background: var(--blue); color: white;
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
            font-size: 18px; font-weight: 900; flex-shrink: 0; font-family: 'Lora', serif;
        }

        .fungsi-top h4 { font-size: 16px; font-weight: 800; color: var(--navy); font-family: 'Lora', serif; }
        .fungsi-body { padding: 22px 26px; }
        .fungsi-body p { font-size: 14px; color: var(--text-body); line-height: 1.7; margin: 0; }

        /* ===== HISTORY ===== */
        .history { background: var(--gray-light); padding: 100px 0; }
        .history-inner { max-width: 1200px; margin: 0 auto; padding: 0 40px; }

        .history-intro { display: flex; align-items: center; gap: 36px; margin-bottom: 56px; }

        .history-icon-circle {
            width: 110px; height: 110px;
            background: linear-gradient(135deg, var(--blue), var(--blue-dark));
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; box-shadow: 0 12px 36px rgba(91,141,239,0.28);
        }

        .history-icon-circle img { width: 62px; height: 62px; object-fit: contain; }

        .timeline { display: flex; flex-direction: column; gap: 20px; }

        .timeline-item {
            background: white; border-radius: 14px;
            padding: 32px 36px 32px 56px;
            border: 1.5px solid var(--gray-border);
            transition: all 0.3s; position: relative;
        }

        .timeline-item::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0;
            width: 5px; background: var(--blue);
            border-radius: 4px 0 0 4px;
            transform: scaleY(0); transition: transform 0.3s; transform-origin: top;
        }

        .timeline-item:hover { border-color: var(--blue); box-shadow: 0 10px 30px rgba(91,141,239,0.10); transform: translateX(6px); }
        .timeline-item:hover::before { transform: scaleY(1); }

        .tl-badge {
            display: inline-block; background: var(--blue); color: white;
            font-size: 11.5px; font-weight: 800; text-transform: uppercase;
            letter-spacing: 1px; padding: 5px 14px; border-radius: 20px; margin-bottom: 12px;
        }

        .timeline-item p { font-size: 15px; color: var(--text-body); line-height: 1.75; margin: 0; }

        /* ===== FOOTER ===== */
        .footer { background: var(--navy); color: white; padding: 70px 0 32px; }
        .footer-inner { max-width: 1200px; margin: 0 auto; padding: 0 40px; }
        .footer-top { display: grid; grid-template-columns: 1.4fr 1fr; gap: 80px; margin-bottom: 50px; }

        .footer-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }

        .footer-brand-icon {
            width: 44px; height: 44px; background: var(--blue);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
        }

        .footer-brand-icon img { width: 26px; height: 26px; object-fit: contain; filter: brightness(0) invert(1); }
        .footer-brand-text strong { display: block; font-size: 15px; font-weight: 900; font-family: 'Lora', serif; }
        .footer-brand-text span { font-size: 11px; opacity: 0.6; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600; }

        .footer-desc { font-size: 14px; line-height: 1.7; opacity: 0.7; max-width: 340px; }

        .footer-contacts { margin-top: 24px; display: flex; flex-direction: column; gap: 12px; }

        .footer-contact-item { display: flex; align-items: flex-start; gap: 10px; font-size: 13.5px; opacity: 0.8; }

        .footer-contact-icon {
            width: 32px; height: 32px; background: rgba(255,255,255,0.08);
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: -2px;
        }

        .footer-h { font-size: 16px; font-weight: 800; margin-bottom: 18px; font-family: 'Lora', serif; }
        .footer-hours-list { display: flex; flex-direction: column; gap: 10px; }

        .footer-hours-row {
            display: flex; justify-content: space-between;
            font-size: 13.5px; opacity: 0.75;
            padding-bottom: 10px; border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .footer-hours-row:last-child { border-bottom: none; }
        .footer-hours-row strong { opacity: 1; font-weight: 700; color: var(--blue-mid); }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px; text-align: center; font-size: 13px; opacity: 0.55;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .hero-inner, .about-inner, .vision-grid, .footer-top { grid-template-columns: 1fr; gap: 50px; }
            .hero-circle-frame { width: 360px; height: 360px; }
            .services-grid, .fungsi-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .nav-links, .nav-btn-wrap { display: none; }
            .hamburger { display: flex; }
            .hero-text h1 { font-size: 38px; }
            .hero-circle-frame { width: 280px; height: 280px; }
            .navbar-inner, .services-inner, .about-inner, .vision-inner,
            .functions-inner, .history-inner, .footer-inner { padding: 0 20px; }
            .hero-inner { padding: 40px 20px; }
            .section-title { font-size: 30px; }
            .tugas-banner { flex-direction: column; text-align: center; padding: 36px 28px; }
            .history-intro { flex-direction: column; text-align: center; }
            .footer-top { grid-template-columns: 1fr; gap: 40px; }
            .hero-mini-stats { flex-wrap: wrap; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="navbar-inner">
            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="berita.php">Berita</a></li>
                <li><a href="galeri.php">Galeri</a></li>
            </ul>
            <div class="nav-btn-wrap">
                <a href="admin/login.php" class="nav-btn">Login Admin</a>
            </div>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
        <nav class="nav-mobile" id="navMobile">
            <a href="index.php">Beranda</a>
            <a href="berita.php">Berita</a>
            <a href="galeri.php">Galeri</a>
            <a href="admin/login.php">Login Admin</a>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-deco-tl"></div>
        <div class="hero-deco-bl"></div>
        <div class="hero-dots">
            <?php for($i=0;$i<48;$i++) echo '<span></span>'; ?>
        </div>
        <div class="hero-inner">
            <div class="hero-text">
                <h1>Portal Resmi Diskominfosantik Kabupaten Bekasi</h1>
                <p>Pusat informasi digital dan layanan publik. Terdepan dalam transformasi digital pemerintahan untuk masyarakat Kabupaten Bekasi yang lebih maju.</p>
                <div class="hero-actions">
                    <a href="#services" class="hero-btn-primary">Jelajahi Layanan</a>
                </div>
                <div class="hero-mini-stats">
                    <div class="hero-mini-stat">
                        <strong><?= $totalBerita; ?></strong>
                        <span>Berita</span>
                    </div>
                    <div class="hero-mini-stat">
                        <strong><?= $totalKategori; ?></strong>
                        <span>Kategori</span>
                    </div>
                    <div class="hero-mini-stat">
                        <strong>24/7</strong>
                        <span>Online</span>
                    </div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-circle-frame">
                    <img src="disko.png" alt="Portal Diskominfosantik"
                         onerror="this.parentElement.style.background='linear-gradient(135deg,#C8D8F8,#A8C4F5)'">
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="services" id="services">
        <div class="services-inner">
            <div class="services-head">
                <span class="section-label">Layanan Digital</span>
                <h2 class="section-title">Akses Cepat Informasi</h2>
                <p class="section-sub">Berbagai layanan dan informasi yang dapat diakses dengan mudah oleh seluruh masyarakat Kabupaten Bekasi.</p>
            </div>
            <div class="services-grid">
                <a href="berita.php" class="service-card">
                    <div class="service-icon">
                        <img src="berita.png" alt="Berita" onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%235B8DEF\' stroke-width=\'2\'><path d=\'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z\'/><polyline points=\'14 2 14 8 20 8\'/></svg>'">
                    </div>
                    <h3>Berita Terkini</h3>
                    <p>Informasi dan berita terbaru seputar Kabupaten Bekasi yang selalu diperbarui.</p>
                </a>
                <a href="pengumuman.php" class="service-card">
                    <div class="service-icon">
                        <img src="pengumuman.png" alt="Pengumuman" onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%235B8DEF\' stroke-width=\'2\'><path d=\'M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0\'/></svg>'">
                    </div>
                    <h3>Pengumuman Resmi</h3>
                    <p>Pengumuman resmi dari pemerintah daerah Kabupaten Bekasi untuk masyarakat.</p>
                </a>
                <a href="galeri.php" class="service-card">
                    <div class="service-icon">
                        <img src="galeri.png" alt="Galeri" onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%235B8DEF\' stroke-width=\'2\'><rect x=\'3\' y=\'3\' width=\'18\' height=\'18\' rx=\'2\'/><circle cx=\'8.5\' cy=\'8.5\' r=\'1.5\'/><polyline points=\'21 15 16 10 5 21\'/></svg>'">
                    </div>
                    <h3>Galeri Foto</h3>
                    <p>Dokumentasi kegiatan dan momen penting di lingkungan Diskominfosantik.</p>
                </a>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about">
        <div class="about-inner">
            <div class="about-visual">
                <div class="about-card-deco"></div>
                <div class="about-card-main">
                    <div class="about-lembaga-icon">
                        <img src="lembaga.png" alt="Lembaga" onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'white\' stroke-width=\'2\'><path d=\'M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z\'/><polyline points=\'9 22 9 12 15 12 15 22\'/></svg>'">
                    </div>
                    <h3>Diskominfosantik</h3>
                    <p class="sub">Kabupaten Bekasi</p>
                    <div class="about-stat-row">
                        <div class="about-stat-box"><h4>2020</h4><p>Tahun Dibentuk</p></div>
                        <div class="about-stat-box"><h4>100+</h4><p>Pegawai Aktif</p></div>
                    </div>
                </div>
            </div>
            <div class="about-text">
                <span class="section-label">Tentang Kami</span>
                <h2 class="section-title">Profil Lembaga</h2>
                <p><strong>Dinas Komunikasi, Informatika, Statistik dan Persandian (Diskominfosantik)</strong> Kabupaten Bekasi merupakan unsur pelaksana Pemerintah Daerah di bidang komunikasi, informatika, statistik dan persandian.</p>
                <p>Diskominfosantik mempunyai tugas membantu Bupati melaksanakan urusan pemerintahan yang menjadi kewenangan daerah dan tugas pembantuan di bidang komunikasi, informatika, statistik dan persandian.</p>
                <div class="about-quote">
                    <p>"Dalam melaksanakan tugas, Diskominfosantik menyelenggarakan fungsi perumusan kebijakan, pelaksanaan kebijakan, evaluasi dan pelaporan, serta pelaksanaan administrasi dinas sesuai tugas dan fungsinya."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- VISION MISI -->
    <section class="vision" id="vision">
        <div class="vision-inner">
            <div class="vision-head">
                <span class="section-label">Komitmen Kami</span>
                <h2 class="section-title">Visi &amp; Misi</h2>
                <p class="section-sub">Komitmen kami dalam melayani dan memajukan masyarakat Kabupaten Bekasi melalui transformasi digital.</p>
            </div>
            <div class="vision-grid">
                <div class="visi-card">
                    <div class="visi-icon-wrap">
                        <img src="visi.png" alt="Visi" onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'white\' stroke-width=\'2\'><circle cx=\'12\' cy=\'12\' r=\'10\'/><circle cx=\'12\' cy=\'12\' r=\'3\'/></svg>'">
                    </div>
                    <p class="visi-label">Visi Kami</p>
                    <h3>Visi</h3>
                    <p>Terwujudnya transformasi digital pemerintahan yang optimal untuk meningkatkan kualitas pelayanan publik dan kesejahteraan masyarakat Kabupaten Bekasi yang maju dan berdaya saing.</p>
                </div>
                <div class="misi-card">
                    <div class="misi-header">
                        <div class="misi-icon-wrap">
                            <img src="misi.png" alt="Misi" onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%235B8DEF\' stroke-width=\'2\'><polyline points=\'9 11 12 14 22 4\'/><path d=\'M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11\'/></svg>'">
                        </div>
                        <div class="misi-title-group">
                            <small>Target Kami</small>
                            <h3>Misi</h3>
                        </div>
                    </div>
                    <ul class="misi-list">
                        <li><span class="misi-num">1</span>Meningkatkan infrastruktur teknologi informasi</li>
                        <li><span class="misi-num">2</span>Mengembangkan sistem informasi terintegrasi</li>
                        <li><span class="misi-num">3</span>Meningkatkan literasi digital masyarakat</li>
                        <li><span class="misi-num">4</span>Menjamin keamanan informasi pemerintahan</li>
                        <li><span class="misi-num">5</span>Meningkatkan pelayanan publik berbasis digital</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- FUNCTIONS -->
    <section class="functions" id="functions">
        <div class="functions-inner">
            <div class="functions-head">
                <span class="section-label">Struktur Organisasi</span>
                <h2 class="section-title">Tugas &amp; Fungsi</h2>
                <p class="section-sub">Tugas pokok dan fungsi utama dalam menjalankan organisasi pemerintahan Kabupaten Bekasi.</p>
            </div>
            <div class="tugas-banner">
                <div class="tugas-icon">
                    <img src="tugas.png" alt="Tugas" onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'white\' stroke-width=\'2\'><path d=\'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2\'/><circle cx=\'9\' cy=\'7\' r=\'4\'/><path d=\'M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75\'/></svg>'">
                </div>
                <div>
                    <h3>Tugas Pokok</h3>
                    <p>Membantu Bupati melaksanakan urusan pemerintahan yang menjadi kewenangan daerah dan tugas pembantuan di bidang komunikasi, informatika, statistik dan persandian sesuai peraturan perundang-undangan yang berlaku.</p>
                </div>
            </div>
            <div class="fungsi-grid">
                <div class="fungsi-card">
                    <div class="fungsi-top"><div class="fungsi-num">1</div><h4>Perumusan Kebijakan</h4></div>
                    <div class="fungsi-body"><p>Menyusun dan merumuskan kebijakan teknis di bidang komunikasi, informatika, statistik dan persandian yang sesuai dengan kebutuhan daerah.</p></div>
                </div>
                <div class="fungsi-card">
                    <div class="fungsi-top"><div class="fungsi-num">2</div><h4>Pelaksanaan Kebijakan</h4></div>
                    <div class="fungsi-body"><p>Melaksanakan kebijakan sesuai peraturan perundang-undangan untuk mewujudkan transformasi digital pemerintahan yang efektif.</p></div>
                </div>
                <div class="fungsi-card">
                    <div class="fungsi-top"><div class="fungsi-num">3</div><h4>Evaluasi &amp; Pelaporan</h4></div>
                    <div class="fungsi-body"><p>Melakukan evaluasi dan pelaporan terhadap pelaksanaan tugas dan fungsi secara berkala untuk meningkatkan kualitas layanan.</p></div>
                </div>
                <div class="fungsi-card">
                    <div class="fungsi-top"><div class="fungsi-num">4</div><h4>Administrasi Dinas</h4></div>
                    <div class="fungsi-body"><p>Melaksanakan administrasi dinas dan fungsi lain yang diberikan oleh Bupati sesuai dengan tugas dan fungsinya secara optimal.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- HISTORY -->
    <section class="history" id="history">
        <div class="history-inner">
            <div class="history-intro">
                <div class="history-icon-circle">
                    <img src="sejarah.png" alt="Sejarah" onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'white\' stroke-width=\'2\'><circle cx=\'12\' cy=\'12\' r=\'10\'/><polyline points=\'12 6 12 12 16 14\'/></svg>'">
                </div>
                <div>
                    <span class="section-label">Perjalanan Kami</span>
                    <h2 class="section-title">Sejarah Lembaga</h2>
                    <p class="section-sub">Perjalanan transformasi digital dalam pemerintahan Kabupaten Bekasi.</p>
                </div>
            </div>
            <div class="timeline">
                <div class="timeline-item">
                    <span class="tl-badge">Pembentukan</span>
                    <p>Dinas Komunikasi, Informatika, Statistik dan Persandian Kabupaten Bekasi dibentuk berdasarkan Peraturan Daerah Kabupaten Bekasi tentang Pembentukan dan Susunan Perangkat Daerah sebagai respons terhadap kebutuhan transformasi digital dalam pemerintahan.</p>
                </div>
                <div class="timeline-item">
                    <span class="tl-badge">Reorganisasi</span>
                    <p>Sebelumnya, fungsi-fungsi teknologi informasi dan komunikasi tersebar di beberapa dinas yang berbeda. Melalui kebijakan reorganisasi, berbagai fungsi tersebut diintegrasikan untuk menciptakan sinergi yang lebih baik dalam pengelolaan TIK di lingkungan Pemerintah Kabupaten Bekasi.</p>
                </div>
                <div class="timeline-item">
                    <span class="tl-badge">Tujuan Strategis</span>
                    <p>Pembentukan Diskominfosantik merupakan langkah strategis untuk mempercepat transformasi digital pemerintahan, meningkatkan kualitas pelayanan publik berbasis teknologi informasi, serta memastikan keamanan data dan informasi pemerintahan di era digital.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer" id="footer">
        <div class="footer-inner">
            <div class="footer-top">
                <div>
                    <div class="footer-brand">
                        <div class="footer-brand-icon">
                            <img src="pengumuman.png" alt="Logo" onerror="this.style.display='none'">
                        </div>
                        <div class="footer-brand-text">
                            <strong>Diskominfosantik</strong>
                            <span>Kabupaten Bekasi</span>
                        </div>
                    </div>
                    <p class="footer-desc">Portal resmi Dinas Komunikasi, Informatika, Statistik dan Persandian Kabupaten Bekasi. Melayani masyarakat dengan informasi yang akurat dan transparan.</p>
                    <div class="footer-contacts">
                        <div class="footer-contact-item">
                            <div class="footer-contact-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <span>Sukamahi, Kec. Cikarang Pusat, Kabupaten Bekasi, Jawa Barat 17530</span>
                        </div>
                        <div class="footer-contact-item">
                            <div class="footer-contact-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 8.83 19.79 19.79 0 01.03 2.18 2 2 0 012 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.91a16 16 0 006.18 6.18l1.28-1.28a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            </div>
                            <span>0895-3425-04298</span>
                        </div>
                        <div class="footer-contact-item">
                            <div class="footer-contact-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="rgba(255,255,255,0.7)"/></svg>
                            </div>
                            <span>@bekasikab_diskominfosantik</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="footer-h">Jam Layanan</h4>
                    <div class="footer-hours-list">
                        <div class="footer-hours-row"><span>Senin – Jumat</span><strong>08.00 – 16.00</strong></div>
                        <div class="footer-hours-row"><span>Sabtu – Minggu</span><strong style="color:#f87171;">Tutup</strong></div>
                        <div class="footer-hours-row"><span>Hari Libur Nasional</span><strong style="color:#f87171;">Tutup</strong></div>
                        <div class="footer-hours-row"><span>Portal Online</span><strong>24 / 7</strong></div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y'); ?> Diskominfosantik Kabupaten Bekasi. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navMobile = document.getElementById('navMobile');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('open');
            navMobile.classList.toggle('open');
        });

        navMobile.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                hamburger.classList.remove('open');
                navMobile.classList.remove('open');
            });
        });

        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const target = document.querySelector(a.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>