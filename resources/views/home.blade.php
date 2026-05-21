<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RentalMobil — Teman di Setiap Perjalanan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
/* ══════════════════════════════════════════════
   RESET & CSS VARIABLES
══════════════════════════════════════════════ */
*,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }

:root {
  --navy:        #0b1d3a;
  --navy2:       #132647;
  --navy3:       #1e3a6e;
  --gold:        #f5a623;
  --gold2:       #ffc04d;
  --gold3:       #d4891a;
  --white:       #ffffff;
  --gray:        #8a9bbf;
  --gray2:       #c8d4ec;
  --ff-head:     'Helvetica', Arial, sans-serif;
  --ff-body:     'Helvetica', Arial, sans-serif;
  --ease:        cubic-bezier(.16,1,.3,1);
}

html { scroll-behavior: smooth; }

body {
  font-family: var(--ff-body);
  background: var(--navy);
  color: var(--white);
  overflow-x: hidden;
}

a { text-decoration: none; color: inherit; }
img { display: block; width: 100%; object-fit: cover; }

/* noise texture */
body::before {
  content: '';
  position: fixed; inset: 0; z-index: 0; pointer-events: none;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  opacity: .5;
}

/* ══════════════════════════════════════════════
   NAVBAR
══════════════════════════════════════════════ */
nav {
  position: fixed; top: 0; left: 0; right: 0; z-index: 900;
  padding: 22px 64px;
  display: flex; align-items: center; justify-content: space-between;
  transition: all .4s var(--ease);
}
nav.scrolled {
  background: rgba(11,29,58,.94);
  backdrop-filter: blur(20px);
  padding: 14px 64px;
  border-bottom: 1px solid rgba(255,255,255,.06);
}

.nav-logo { display: flex; align-items: center; gap: 10px; }
.nav-logo-icon {
  width: 40px; height: 40px; border-radius: 10px;
  background: var(--gold);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; color: var(--navy); flex-shrink: 0;
}
.nav-logo-text {
  font-family: var(--ff-head); font-size: 18px; font-weight: 800; color: var(--white);
}
.nav-logo-text em { color: var(--gold); font-style: normal; }

.nav-links { display: flex; align-items: center; gap: 36px; }
.nav-links a {
  font-size: 13.5px; font-weight: 500; color: rgba(255,255,255,.65);
  position: relative; transition: color .2s;
}
.nav-links a::after {
  content: ''; position: absolute; bottom: -4px; left: 0; right: 0;
  height: 1.5px; background: var(--gold);
  transform: scaleX(0); transform-origin: left;
  transition: transform .25s var(--ease);
}
.nav-links a:hover { color: var(--white); }
.nav-links a:hover::after { transform: scaleX(1); }

.nav-cta { display: flex; align-items: center; gap: 12px; }

.btn-ghost {
  padding: 9px 20px; border-radius: 8px;
  font-size: 13px; font-weight: 600;
  color: rgba(255,255,255,.8);
  border: 1.5px solid rgba(255,255,255,.15);
  transition: all .2s;
}
.btn-ghost:hover { border-color: rgba(255,255,255,.4); color: var(--white); }

.btn-gold {
  padding: 10px 22px; border-radius: 8px;
  font-size: 13px; font-weight: 700;
  background: var(--gold); color: var(--navy);
  box-shadow: 0 4px 20px rgba(245,166,35,.3);
  transition: all .2s;
}
.btn-gold:hover {
  background: var(--gold2);
  transform: translateY(-1px);
  box-shadow: 0 8px 28px rgba(245,166,35,.4);
}

.hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; padding: 4px; }
.hamburger span { width: 24px; height: 2px; background: var(--white); border-radius: 2px; transition: all .3s; }

/* ══════════════════════════════════════════════
   HERO
══════════════════════════════════════════════ */
.hero {
  position: relative; min-height: 100vh;
  display: flex; flex-direction: column; justify-content: flex-end;
  padding: 0 64px 90px; overflow: hidden;
}
.hero-bg { position: absolute; inset: 0; z-index: 0; }
.hero-bg-color {
  position: absolute; inset: 0;
  background: linear-gradient(135deg, #0b1d3a 0%, #1a3c7a 100%);
}
.hero-bg-img {
  position: absolute; inset: 0;
  background: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1800&q=80') center/cover no-repeat;
  opacity: .28; mix-blend-mode: luminosity;
}
.hero-bg-grad {
  position: absolute; inset: 0;
  background: linear-gradient(180deg, rgba(11,29,58,.2) 0%, rgba(11,29,58,.45) 40%, rgba(11,29,58,.96) 100%);
}
.hero-orb { position: absolute; border-radius: 50%; pointer-events: none; z-index: 1; }
.hero-orb-1 {
  width: 600px; height: 600px; right: -120px; top: -80px;
  background: radial-gradient(circle, rgba(245,166,35,.13) 0%, transparent 70%);
}
.hero-orb-2 {
  width: 400px; height: 400px; left: 30%; bottom: 10%;
  background: radial-gradient(circle, rgba(42,74,138,.4) 0%, transparent 70%);
}

.hero-content {
  position: relative; z-index: 2;
  max-width: 680px; padding-top: 130px;
}

.hero-tag {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(245,166,35,.1); border: 1px solid rgba(245,166,35,.28);
  color: var(--gold); font-size: 11.5px; font-weight: 700;
  letter-spacing: .1em; text-transform: uppercase;
  padding: 6px 14px; border-radius: 20px; margin-bottom: 26px;
  animation: fadeUp .8s var(--ease) both;
}
.hero-tag-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--gold); }

.hero-h1 {
  font-family: var(--ff-head);
  font-size: clamp(44px, 6.5vw, 80px);
  font-weight: 800; line-height: .95; letter-spacing: -.025em;
  margin-bottom: 24px;
  animation: fadeUp .8s .1s var(--ease) both;
}
.hero-h1 em {
  font-style: normal; color: transparent;
  -webkit-text-stroke: 2px var(--gold);
}

.hero-sub {
  font-size: 15px; font-weight: 300;
  color: rgba(255,255,255,.62);
  line-height: 1.75; max-width: 460px; margin-bottom: 40px;
  animation: fadeUp .8s .2s var(--ease) both;
}

.hero-actions {
  display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
  animation: fadeUp .8s .3s var(--ease) both;
}

.btn-hero-primary {
  display: inline-flex; align-items: center; gap: 10px;
  padding: 15px 30px; border-radius: 12px;
  background: var(--gold); color: var(--navy);
  font-size: 14px; font-weight: 700;
  box-shadow: 0 8px 32px rgba(245,166,35,.35);
  transition: all .25s var(--ease);
}
.btn-hero-primary:hover {
  background: var(--gold2); transform: translateY(-2px);
  box-shadow: 0 14px 40px rgba(245,166,35,.45);
}

.btn-hero-outline {
  display: inline-flex; align-items: center; gap: 10px;
  padding: 15px 30px; border-radius: 12px;
  border: 1.5px solid rgba(255,255,255,.2);
  color: rgba(255,255,255,.82); font-size: 14px; font-weight: 500;
  transition: all .25s;
}
.btn-hero-outline:hover {
  border-color: rgba(255,255,255,.5); color: var(--white);
  background: rgba(255,255,255,.05);
}

/* stats pills */
.hero-stats {
  position: absolute; bottom: 90px; right: 64px; z-index: 2;
  display: flex; gap: 2px;
  animation: fadeUp .8s .4s var(--ease) both;
}
.stat-pill {
  background: rgba(255,255,255,.06);
  backdrop-filter: blur(14px);
  border: 1px solid rgba(255,255,255,.09);
  padding: 18px 26px; text-align: center;
  transition: background .2s;
}
.stat-pill:first-child { border-radius: 14px 0 0 14px; }
.stat-pill:last-child  { border-radius: 0 14px 14px 0; }
.stat-pill:hover { background: rgba(255,255,255,.11); }
.stat-pill-num {
  font-family: var(--ff-head); font-size: 22px; font-weight: 800; color: var(--gold);
}
.stat-pill-label { font-size: 10.5px; color: rgba(255,255,255,.45); margin-top: 4px; white-space: nowrap; }

/* ══════════════════════════════════════════════
   MARQUEE
══════════════════════════════════════════════ */
.marquee-wrap {
  background: var(--gold); padding: 13px 0;
  overflow: hidden; position: relative; z-index: 2;
}
.marquee-track {
  display: flex; gap: 48px; white-space: nowrap;
  animation: marquee 22s linear infinite;
}
.marquee-item {
  display: flex; align-items: center; gap: 10px; flex-shrink: 0;
  font-family: var(--ff-head); font-size: 13px; font-weight: 700; color: var(--navy);
}
.marquee-item i { font-size: 15px; }

/* ══════════════════════════════════════════════
   SHARED SECTION HELPERS
══════════════════════════════════════════════ */
section { position: relative; z-index: 1; }

.section-eyebrow {
  display: inline-flex; align-items: center; gap: 10px;
  color: var(--gold); font-size: 11.5px; font-weight: 700;
  letter-spacing: .12em; text-transform: uppercase; margin-bottom: 14px;
}
.section-eyebrow::before {
  content: ''; width: 24px; height: 2px; background: var(--gold); border-radius: 2px;
}

.section-h2 {
  font-family: var(--ff-head);
  font-size: clamp(30px, 3.8vw, 50px);
  font-weight: 800; line-height: 1.05; letter-spacing: -.02em;
}

.section-sub {
  font-size: 14.5px; color: rgba(255,255,255,.5);
  font-weight: 300; line-height: 1.75; max-width: 480px;
}

/* ══════════════════════════════════════════════
   HOW IT WORKS
══════════════════════════════════════════════ */
.how { padding: 120px 64px; background: var(--navy); }
.how-inner { max-width: 1200px; margin: 0 auto; }
.how-header { text-align: center; margin-bottom: 72px; }
.how-header .section-sub { margin: 16px auto 0; }

.how-grid {
  display: grid; grid-template-columns: repeat(4, 1fr); gap: 2px;
}
.how-step {
  background: rgba(255,255,255,.03);
  border: 1px solid rgba(255,255,255,.06);
  padding: 38px 30px; position: relative;
  transition: all .3s var(--ease);
}
.how-step:first-child { border-radius: 20px 0 0 20px; }
.how-step:last-child  { border-radius: 0 20px 20px 0; }
.how-step:hover { background: rgba(255,255,255,.06); transform: translateY(-4px); }

.how-num {
  font-family: var(--ff-head); font-size: 56px; font-weight: 800;
  color: rgba(245,166,35,.1); line-height: 1; margin-bottom: 18px;
}
.how-icon {
  width: 50px; height: 50px; border-radius: 13px;
  background: rgba(245,166,35,.12);
  display: flex; align-items: center; justify-content: center;
  font-size: 19px; color: var(--gold); margin-bottom: 18px;
}
.how-title { font-family: var(--ff-head); font-size: 16px; font-weight: 800; margin-bottom: 10px; }
.how-desc  { font-size: 13px; color: rgba(255,255,255,.48); line-height: 1.7; font-weight: 300; }

/* ══════════════════════════════════════════════
   FLEET
══════════════════════════════════════════════ */
.fleet { padding: 0 0 120px; background: var(--navy); }
.fleet-inner { max-width: 1200px; margin: 0 auto; padding: 0 64px; }
.fleet-header {
  display: flex; align-items: flex-end; justify-content: space-between;
  margin-bottom: 44px; flex-wrap: wrap; gap: 20px;
}
.fleet-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }

.car-card {
  border-radius: 20px; overflow: hidden;
  background: rgba(255,255,255,.04);
  border: 1px solid rgba(255,255,255,.07);
  transition: all .35s var(--ease);
  cursor: pointer;
}
.car-card:hover {
  transform: translateY(-8px);
  border-color: rgba(245,166,35,.25);
  box-shadow: 0 24px 60px rgba(0,0,0,.4);
}
.car-card:hover .car-img img { transform: scale(1.06); }

.car-img { height: 200px; overflow: hidden; position: relative; }
.car-img img { height: 100%; transition: transform .6s var(--ease); }
.car-img-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(180deg, transparent 40%, rgba(11,29,58,.8) 100%);
}
.car-badge {
  position: absolute; top: 14px; right: 14px;
  background: var(--gold); color: var(--navy);
  font-size: 10.5px; font-weight: 700; padding: 4px 10px; border-radius: 20px;
}
.car-badge-premium {
  position: absolute; top: 14px; right: 14px;
  background: var(--navy3); color: var(--gold2);
  font-size: 10.5px; font-weight: 700; padding: 4px 10px; border-radius: 20px;
}

.car-body { padding: 22px; }
.car-name  { font-family: var(--ff-head); font-size: 17px; font-weight: 800; margin-bottom: 3px; }
.car-brand { font-size: 12px; color: rgba(255,255,255,.42); font-weight: 500; margin-bottom: 14px; }

.car-specs { display: flex; gap: 14px; margin-bottom: 18px; flex-wrap: wrap; }
.car-spec  { display: flex; align-items: center; gap: 5px; font-size: 11.5px; color: rgba(255,255,255,.48); }
.car-spec i { color: var(--gold); font-size: 11px; }

.car-footer { display: flex; align-items: center; justify-content: space-between; }
.car-price  { font-family: var(--ff-head); font-size: 18px; font-weight: 800; color: var(--gold); }
.car-price span { font-size: 11px; font-weight: 400; color: rgba(255,255,255,.38); font-family: var(--ff-body); }

.btn-book {
  padding: 8px 16px; border-radius: 8px;
  background: rgba(245,166,35,.1); border: 1px solid rgba(245,166,35,.22);
  color: var(--gold); font-size: 12px; font-weight: 700;
  transition: all .2s;
}
.btn-book:hover { background: var(--gold); color: var(--navy); }

/* ══════════════════════════════════════════════
   WHY US
══════════════════════════════════════════════ */
.why {
  padding: 120px 64px;
  background: linear-gradient(180deg, var(--navy) 0%, var(--navy2) 100%);
  position: relative; overflow: hidden;
}
.why::before {
  content: ''; position: absolute;
  right: -200px; top: 50%; transform: translateY(-50%);
  width: 700px; height: 700px; border-radius: 50%;
  background: radial-gradient(circle, rgba(245,166,35,.06) 0%, transparent 70%);
  pointer-events: none;
}
.why-inner {
  max-width: 1200px; margin: 0 auto;
  display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;
}

.why-img-wrap { position: relative; }
.why-img-main {
  border-radius: 24px; overflow: hidden; height: 500px;
  box-shadow: 0 40px 80px rgba(0,0,0,.5);
}
.why-img-float {
  position: absolute; bottom: -28px; right: -28px;
  width: 200px; border-radius: 16px; overflow: hidden;
  border: 4px solid var(--navy2);
  box-shadow: 0 20px 40px rgba(0,0,0,.4);
}
.why-score {
  position: absolute; top: -20px; left: -20px;
  background: var(--gold); border-radius: 16px;
  padding: 18px 22px; text-align: center;
  box-shadow: 0 12px 32px rgba(245,166,35,.3);
}
.why-score-num   { font-family: var(--ff-head); font-size: 30px; font-weight: 800; color: var(--navy); }
.why-score-label { font-size: 10.5px; font-weight: 700; color: var(--navy); opacity: .7; margin-top: 2px; }

.why-list { display: flex; flex-direction: column; gap: 16px; margin-top: 36px; }
.why-item {
  display: flex; gap: 16px; align-items: flex-start;
  padding: 18px 20px; border-radius: 14px;
  border: 1px solid rgba(255,255,255,.06);
  background: rgba(255,255,255,.03);
  transition: all .25s;
}
.why-item:hover { border-color: rgba(245,166,35,.2); background: rgba(245,166,35,.04); }
.why-item-icon {
  width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0;
  background: rgba(245,166,35,.12);
  display: flex; align-items: center; justify-content: center;
  font-size: 17px; color: var(--gold);
}
.why-item-title { font-weight: 700; font-size: 14.5px; margin-bottom: 4px; }
.why-item-desc  { font-size: 13px; color: rgba(255,255,255,.48); line-height: 1.6; font-weight: 300; }

/* ══════════════════════════════════════════════
   TESTIMONIALS
══════════════════════════════════════════════ */
.testi { padding: 120px 64px; background: var(--navy); }
.testi-inner  { max-width: 1200px; margin: 0 auto; }
.testi-header { text-align: center; margin-bottom: 60px; }

.testi-grid {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;
}
.testi-card {
  background: rgba(255,255,255,.04);
  border: 1px solid rgba(255,255,255,.07);
  border-radius: 20px; padding: 30px;
  transition: all .3s var(--ease);
}
.testi-card:hover { transform: translateY(-4px); border-color: rgba(245,166,35,.2); }
.testi-card-featured {
  border-color: rgba(245,166,35,.25); background: rgba(245,166,35,.04);
}

.testi-stars   { display: flex; gap: 4px; margin-bottom: 14px; }
.testi-stars i { color: var(--gold); font-size: 12px; }

.testi-text {
  font-size: 13.5px; color: rgba(255,255,255,.68); line-height: 1.75;
  font-weight: 300; font-style: italic; margin-bottom: 22px;
}
.testi-author { display: flex; align-items: center; gap: 12px; }
.testi-avatar {
  width: 44px; height: 44px; border-radius: 50%; overflow: hidden; flex-shrink: 0;
  border: 2px solid rgba(245,166,35,.3);
}
.testi-name { font-weight: 700; font-size: 13.5px; }
.testi-loc  { font-size: 11.5px; color: rgba(255,255,255,.38); margin-top: 2px; }

/* ══════════════════════════════════════════════
   CTA STRIP
══════════════════════════════════════════════ */
.cta-strip {
  margin: 0 64px 120px; border-radius: 28px;
  overflow: hidden; position: relative;
}
.cta-strip-bg {
  position: absolute; inset: 0;
  background: url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1600&q=80') center/cover;
  opacity: .18;
}
.cta-strip-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(245,166,35,.92) 0%, rgba(212,137,26,.96) 100%);
}
.cta-content {
  position: relative; z-index: 2; padding: 76px 80px;
  display: flex; align-items: center; justify-content: space-between;
  gap: 40px; flex-wrap: wrap;
}
.cta-title {
  font-family: var(--ff-head);
  font-size: clamp(26px, 3.2vw, 42px);
  font-weight: 800; color: var(--navy); line-height: 1.1;
}
.cta-sub { font-size: 15px; color: rgba(11,29,58,.62); margin-top: 10px; }

.btn-cta {
  display: inline-flex; align-items: center; gap: 10px;
  padding: 17px 34px; border-radius: 12px;
  background: var(--navy); color: var(--white);
  font-size: 14.5px; font-weight: 700; flex-shrink: 0;
  box-shadow: 0 8px 32px rgba(0,0,0,.28);
  transition: all .25s var(--ease);
}
.btn-cta:hover {
  background: var(--navy2); transform: translateY(-2px);
  box-shadow: 0 14px 40px rgba(0,0,0,.38);
}

/* ══════════════════════════════════════════════
   FOOTER
══════════════════════════════════════════════ */
footer {
  background: rgba(0,0,0,.3);
  border-top: 1px solid rgba(255,255,255,.06);
  padding: 64px 64px 32px;
}
.footer-inner { max-width: 1200px; margin: 0 auto; }
.footer-grid {
  display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 48px; margin-bottom: 48px;
}
.footer-brand p {
  font-size: 13px; color: rgba(255,255,255,.38);
  line-height: 1.7; margin-top: 14px; font-weight: 300; max-width: 260px;
}
.footer-social { display: flex; gap: 10px; margin-top: 20px; }
.social-btn {
  width: 36px; height: 36px; border-radius: 8px;
  border: 1px solid rgba(255,255,255,.1);
  display: flex; align-items: center; justify-content: center;
  font-size: 14px; color: rgba(255,255,255,.45);
  transition: all .2s;
}
.social-btn:hover { border-color: var(--gold); color: var(--gold); background: rgba(245,166,35,.08); }

.footer-col-title {
  font-family: var(--ff-head); font-size: 13.5px; font-weight: 800;
  margin-bottom: 18px; color: rgba(255,255,255,.88);
}
.footer-links { display: flex; flex-direction: column; gap: 10px; }
.footer-links a {
  font-size: 13px; color: rgba(255,255,255,.38);
  transition: color .2s; font-weight: 300;
}
.footer-links a:hover { color: var(--gold); }
.footer-links a i { width: 16px; color: var(--gold); margin-right: 4px; }

.footer-bottom {
  display: flex; align-items: center; justify-content: space-between;
  padding-top: 24px; border-top: 1px solid rgba(255,255,255,.06);
  flex-wrap: wrap; gap: 12px;
}
.footer-copy  { font-size: 12px; color: rgba(255,255,255,.28); font-weight: 300; }
.footer-badge { font-size: 12px; color: rgba(255,255,255,.28); display: flex; align-items: center; gap: 4px; }
.footer-badge span { color: var(--gold); }

/* ══════════════════════════════════════════════
   SCROLL REVEAL
══════════════════════════════════════════════ */
.reveal {
  opacity: 0; transform: translateY(28px);
  transition: opacity .8s var(--ease), transform .8s var(--ease);
}
.reveal.visible { opacity: 1; transform: none; }

/* ══════════════════════════════════════════════
   KEYFRAMES
══════════════════════════════════════════════ */
@keyframes fadeUp  { from { opacity:0; transform:translateY(28px); } to { opacity:1; transform:none; } }
@keyframes marquee { from { transform:translateX(0); }  to { transform:translateX(-50%); } }
@keyframes float   { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-10px); } }

/* ══════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════ */
@media (max-width: 1024px) {
  nav, nav.scrolled          { padding: 16px 28px; }
  .nav-links                 { display: none; }
  .hamburger                 { display: flex; }
  .hero                      { padding: 0 28px 90px; }
  .hero-stats                { right: 28px; bottom: 110px; flex-wrap: wrap; }
  .how                       { padding: 80px 28px; }
  .how-grid                  { grid-template-columns: 1fr 1fr; }
  .fleet-inner               { padding: 0 28px; }
  .fleet-grid                { grid-template-columns: 1fr 1fr; }
  .why                       { padding: 80px 28px; }
  .why-inner                 { grid-template-columns: 1fr; }
  .why-img-main              { height: 320px; }
  .testi                     { padding: 80px 28px; }
  .testi-grid                { grid-template-columns: 1fr 1fr; }
  .cta-strip                 { margin: 0 28px 80px; }
  .cta-content               { padding: 48px 40px; }
  footer                     { padding: 48px 28px 24px; }
  .footer-grid               { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
  .how-grid   { grid-template-columns: 1fr; }
  .fleet-grid { grid-template-columns: 1fr; }
  .testi-grid { grid-template-columns: 1fr; }
  .hero-stats { display: none; }
  .footer-grid{ grid-template-columns: 1fr; }
  .cta-content{ padding: 40px 28px; }
  .hero-h1    { font-size: clamp(38px, 10vw, 56px); }
}
</style>
</head>
<body>

<!-- ═══════════════════════════ NAVBAR ═══════════════════════════ -->
<nav id="navbar">
  <a href="{{ route('home') }}" class="nav-logo">
    <div class="nav-logo-icon"><i class="fa-solid fa-car-side"></i></div>
    <div class="nav-logo-text">Rental<em>Mobil</em></div>
  </a>

  <div class="nav-links">
    <a href="#cara-kerja">Cara Kerja</a>
    <a href="#armada">Armada</a>
    <a href="#keunggulan">Keunggulan</a>
    <a href="#testimoni">Testimoni</a>
  </div>

  <div class="nav-cta">
    <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
    <a href="{{ url('/register') }}" class="btn-gold">Mulai Sewa</a>
  </div>

  <div class="hamburger">
    <span></span><span></span><span></span>
  </div>
</nav>

<!-- ═══════════════════════════ HERO ═══════════════════════════ -->
<section class="hero">
  <div class="hero-bg">
    <div class="hero-bg-color"></div>
    <div class="hero-bg-img"></div>
    <div class="hero-bg-grad"></div>
  </div>
  <div class="hero-orb hero-orb-1"></div>
  <div class="hero-orb hero-orb-2"></div>

  <div class="hero-content">
    <div class="hero-tag">
      <div class="hero-tag-dot"></div>
      Platform Rental Terpercaya #1
    </div>
    <h1 class="hero-h1">Sewa Mobil,<br><em>Bebas</em> Kemana<br>Saja.</h1>
    <p class="hero-sub">Armada premium, harga transparan, proses mudah. Dari kota ke pegunungan — kami siap menemani setiap perjalanan Anda.</p>
    <div class="hero-actions">
      <a href="{{ url('/daftar') }}" class="btn-hero-primary">
        <i class="fa-solid fa-key"></i> Sewa Sekarang
      </a>
      <a href="#armada" class="btn-hero-outline">
        <i class="fa-solid fa-car"></i> Lihat Armada
      </a>
    </div>
  </div>

  <div class="hero-stats">
    <div class="stat-pill">
      <div class="stat-pill-num">{{ $totalMobil ?? '50' }}+</div>
      <div class="stat-pill-label">Unit Armada</div>
    </div>
    <div class="stat-pill">
      <div class="stat-pill-num">{{ $totalPenyewa ?? '2K' }}+</div>
      <div class="stat-pill-label">Penyewa Aktif</div>
    </div>
    <div class="stat-pill">
      <div class="stat-pill-num">{{ $totalTransaksi ?? '8K' }}+</div>
      <div class="stat-pill-label">Transaksi</div>
    </div>
    <div class="stat-pill">
      <div class="stat-pill-num">4.9</div>
      <div class="stat-pill-label">Rating ⭐</div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ MARQUEE ═══════════════════════════ -->
<div class="marquee-wrap">
  <div class="marquee-track">
    @foreach(array_fill(0, 2, null) as $_)
      <div class="marquee-item"><i class="fa-solid fa-car-side"></i> Toyota Avanza</div>
      <div class="marquee-item"><i class="fa-solid fa-star"></i> Proses Cepat &amp; Mudah</div>
      <div class="marquee-item"><i class="fa-solid fa-car-side"></i> Honda CR-V</div>
      <div class="marquee-item"><i class="fa-solid fa-shield-halved"></i> Armada Terjamin</div>
      <div class="marquee-item"><i class="fa-solid fa-car-side"></i> Mitsubishi Xpander</div>
      <div class="marquee-item"><i class="fa-solid fa-headset"></i> Dukungan 24/7</div>
      <div class="marquee-item"><i class="fa-solid fa-car-side"></i> Daihatsu Terios</div>
      <div class="marquee-item"><i class="fa-solid fa-tag"></i> Harga Transparan</div>
    @endforeach
  </div>
</div>

<!-- ═══════════════════════════ HOW IT WORKS ═══════════════════════════ -->
<section class="how" id="cara-kerja">
  <div class="how-inner">
    <div class="how-header reveal">
      <div class="section-eyebrow">Cara Kerja</div>
      <h2 class="section-h2">Sewa dalam <span style="color:var(--gold)">4 Langkah</span> Mudah</h2>
      <p class="section-sub" style="margin:16px auto 0;">
        Dari pilih mobil hingga berkendara — semua selesai dalam hitungan menit.
      </p>
    </div>
    <div class="how-grid reveal">
      <div class="how-step">
        <div class="how-num">01</div>
        <div class="how-icon"><i class="fa-solid fa-user-plus"></i></div>
        <div class="how-title">Daftar Akun</div>
        <div class="how-desc">Buat akun penyewa gratis dalam 30 detik. Tidak perlu kartu kredit.</div>
      </div>
      <div class="how-step">
        <div class="how-num">02</div>
        <div class="how-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
        <div class="how-title">Pilih Kendaraan</div>
        <div class="how-desc">Jelajahi armada kami berdasarkan tipe, kapasitas, dan harga.</div>
      </div>
      <div class="how-step">
        <div class="how-num">03</div>
        <div class="how-icon"><i class="fa-solid fa-calendar-check"></i></div>
        <div class="how-title">Tentukan Jadwal</div>
        <div class="how-desc">Pilih tanggal sewa dan kembali. Estimasi biaya dihitung otomatis.</div>
      </div>
      <div class="how-step">
        <div class="how-num">04</div>
        <div class="how-icon"><i class="fa-solid fa-road"></i></div>
        <div class="how-title">Nikmati Perjalanan</div>
        <div class="how-desc">Konfirmasi &amp; langsung berkendara. Kembalikan tepat waktu.</div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ FLEET ═══════════════════════════ -->
<section class="fleet" id="armada">
  <div class="fleet-inner">
    <div class="fleet-header reveal">
      <div>
        <div class="section-eyebrow">Armada Kami</div>
        <h2 class="section-h2">Kendaraan <span style="color:var(--gold)">Pilihan</span></h2>
      </div>
      <div>
        <p class="section-sub">Terawat, bersih, dan siap antar Anda ke tujuan.</p>
        <a href="{{ route('login') }}" class="btn-book"
           style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:9px;margin-top:14px;">
          Lihat Semua <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>

    <div class="fleet-grid reveal">

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?auto=format&fit=crop&w=600&q=80" alt="Toyota Avanza">
          <div class="car-img-overlay"></div>
          <div class="car-badge">Tersedia</div>
        </div>
        <div class="car-body">
          <div class="car-name">Toyota Avanza</div>
          <div class="car-brand">Toyota · MPV</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 7 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Manual</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 350.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=600&q=80" alt="Honda CR-V">
          <div class="car-img-overlay"></div>
          <div class="car-badge">Tersedia</div>
        </div>
        <div class="car-body">
          <div class="car-name">Honda CR-V</div>
          <div class="car-brand">Honda · SUV</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 5 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Otomatis</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 550.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=600&q=80" alt="BMW 3 Series">
          <div class="car-img-overlay"></div>
          <div class="car-badge-premium">Premium</div>
        </div>
        <div class="car-body">
          <div class="car-name">BMW 3 Series</div>
          <div class="car-brand">BMW · Sedan</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 5 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Otomatis</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 1.200.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=600&q=80" alt="Daihatsu Terios">
          <div class="car-img-overlay"></div>
          <div class="car-badge">Tersedia</div>
        </div>
        <div class="car-body">
          <div class="car-name">Daihatsu Terios</div>
          <div class="car-brand">Daihatsu · SUV</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 7 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Manual</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 420.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=600&q=80" alt="Mitsubishi Xpander">
          <div class="car-img-overlay"></div>
          <div class="car-badge">Tersedia</div>
        </div>
        <div class="car-body">
          <div class="car-name">Mitsubishi Xpander</div>
          <div class="car-brand">Mitsubishi · MPV</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 7 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Otomatis</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 480.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <!-- Card CTA -->
      <div class="car-card" style="display:flex;flex-direction:column;align-items:center;justify-content:center;
           padding:40px;text-align:center;min-height:300px;
           background:linear-gradient(135deg,rgba(245,166,35,.1) 0%,rgba(245,166,35,.03) 100%);
           border-color:rgba(245,166,35,.18);">
        <div style="width:62px;height:62px;border-radius:50%;background:rgba(245,166,35,.14);
             display:flex;align-items:center;justify-content:center;
             font-size:24px;color:var(--gold);margin-bottom:18px;
             animation:float 3s ease-in-out infinite;">
          <i class="fa-solid fa-car-burst"></i>
        </div>
        <div style="font-family:var(--ff-head);font-size:19px;font-weight:800;margin-bottom:10px;">
          +{{ $totalMobil ?? '40' }} Unit Lainnya
        </div>
        <div style="font-size:13px;color:rgba(255,255,255,.45);margin-bottom:22px;line-height:1.6;">
          Daftar &amp; temukan armada lengkap untuk kebutuhan Anda.
        </div>
        <a href="{{ url('/daftar') }}" class="btn-gold"
           style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;font-size:13px;">
          <i class="fa-solid fa-arrow-right"></i> Jelajahi Semua
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════ WHY US ═══════════════════════════ -->
<section class="why" id="keunggulan">
  <div class="why-inner">

    <div class="why-img-wrap reveal">
      <div class="why-img-main">
        <img src="https://images.unsplash.com/photo-1560958089-b8a1929cea89?auto=format&fit=crop&w=800&q=80" alt="Keunggulan" style="height:100%;">
      </div>
      <div class="why-img-float">
        <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=400&q=80" alt="Berkendara" style="height:130px;">
      </div>
      <div class="why-score">
        <div class="why-score-num">4.9★</div>
        <div class="why-score-label">Rating Pengguna</div>
      </div>
    </div>

    <div class="reveal">
      <div class="section-eyebrow">Kenapa Kami</div>
      <h2 class="section-h2">Platform Yang Bisa<br>Anda <span style="color:var(--gold)">Percaya</span></h2>
      <p class="section-sub" style="margin-top:14px;">
        Sistem yang jujur, transparan, dan ramah pengguna — untuk penyewa maupun pengelola armada.
      </p>
      <div class="why-list">
        <div class="why-item">
          <div class="why-item-icon"><i class="fa-solid fa-shield-halved"></i></div>
          <div>
            <div class="why-item-title">Armada Terverifikasi</div>
            <div class="why-item-desc">Setiap kendaraan melewati pemeriksaan berkala. Laik jalan, bersih, dan siap pakai.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-item-icon"><i class="fa-solid fa-receipt"></i></div>
          <div>
            <div class="why-item-title">Harga Transparan</div>
            <div class="why-item-desc">Tidak ada biaya tersembunyi. Harga yang Anda lihat adalah yang Anda bayar.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-item-icon"><i class="fa-solid fa-bolt"></i></div>
          <div>
            <div class="why-item-title">Stok Real-Time</div>
            <div class="why-item-desc">Ketersediaan unit diperbarui otomatis setiap transaksi. Tidak ada double booking.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-item-icon"><i class="fa-solid fa-headset"></i></div>
          <div>
            <div class="why-item-title">Dukungan Penuh</div>
            <div class="why-item-desc">Tim kami siap membantu kapan saja melalui berbagai saluran komunikasi.</div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ═══════════════════════════ TESTIMONIALS ═══════════════════════════ -->
<section class="testi" id="testimoni">
  <div class="testi-inner">
    <div class="testi-header reveal">
      <div class="section-eyebrow" style="justify-content:center;">Testimoni</div>
      <h2 class="section-h2">Kata Mereka yang Sudah <span style="color:var(--gold)">Merasakan</span></h2>
    </div>
    <div class="testi-grid reveal">

      <div class="testi-card">
        <div class="testi-stars">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
        </div>
        <p class="testi-text">"Prosesnya gampang banget! Dari daftar sampai dapat kunci mobil cuma butuh beberapa menit. Mobilnya bersih dan terawat. Pasti balik lagi."</p>
        <div class="testi-author">
          <div class="testi-avatar">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="Budi">
          </div>
          <div>
            <div class="testi-name">Budi Santoso</div>
            <div class="testi-loc">Surabaya, Jawa Timur</div>
          </div>
        </div>
      </div>

      <div class="testi-card testi-card-featured">
        <div class="testi-stars">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
        </div>
        <p class="testi-text">"Sering sewa buat perjalanan keluarga. Armadanya lengkap, harganya masuk akal. Yang paling suka, kalkulasi biayanya jelas di awal."</p>
        <div class="testi-author">
          <div class="testi-avatar">
            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b606?auto=format&fit=crop&w=100&q=80" alt="Sari">
          </div>
          <div>
            <div class="testi-name">Sari Dewi</div>
            <div class="testi-loc">Malang, Jawa Timur</div>
          </div>
        </div>
      </div>

      <div class="testi-card">
        <div class="testi-stars">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
        </div>
        <p class="testi-text">"Pertama kali coba dan langsung terkesan. Tidak ribet, tidak ada kejutan biaya. Platform yang saya rekomendasikan untuk bisnis sewa mobil."</p>
        <div class="testi-author">
          <div class="testi-avatar">
            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=100&q=80" alt="Andi">
          </div>
          <div>
            <div class="testi-name">Andi Prasetyo</div>
            <div class="testi-loc">Ponorogo, Jawa Timur</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════ CTA ═══════════════════════════ -->
<div class="cta-strip reveal">
  <div class="cta-strip-bg"></div>
  <div class="cta-strip-overlay"></div>
  <div class="cta-content">
    <div>
      <h2 class="cta-title">Siap Memulai<br>Perjalanan Anda?</h2>
      <p class="cta-sub">Daftar gratis sekarang dan sewa mobil pertama Anda hari ini.</p>
    </div>
    <a href="{{ url('/daftar') }}" class="btn-cta">
      <i class="fa-solid fa-rocket"></i> Daftar Gratis Sekarang
    </a>
  </div>
</div>

<!-- ═══════════════════════════ FOOTER ═══════════════════════════ -->
<footer>
  <div class="footer-inner">
    <div class="footer-grid">

      <div class="footer-brand">
        <a href="{{ route('home') }}" class="nav-logo" style="margin-bottom:4px;">
          <div class="nav-logo-icon"><i class="fa-solid fa-car-side"></i></div>
          <div class="nav-logo-text">Rental<em>Mobil</em></div>
        </a>
        <p>Platform manajemen armada dan sewa kendaraan terpercaya. Solusi lengkap untuk pengelola dan penyewa.</p>
        <div class="footer-social">
          <a href="#" class="social-btn"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-whatsapp"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-tiktok"></i></a>
        </div>
      </div>

      <div>
        <div class="footer-col-title">Navigasi</div>
        <div class="footer-links">
          <a href="#cara-kerja">Cara Kerja</a>
          <a href="#armada">Armada</a>
          <a href="#keunggulan">Keunggulan</a>
          <a href="#testimoni">Testimoni</a>
        </div>
      </div>

      <div>
        <div class="footer-col-title">Akun</div>
        <div class="footer-links">
          <a href="{{ route('login') }}">Masuk</a>
          <a href="{{ url('/daftar') }}">Daftar</a>
          <a href="{{ route('profil') }}">Profil Saya</a>
          <a href="{{ route('penyewa.riwayat') }}">Riwayat Sewa</a>
        </div>
      </div>

      <div>
        <div class="footer-col-title">Kontak</div>
        <div class="footer-links">
          <a href="#"><i class="fa-solid fa-phone"></i> +62 812 3456 7890</a>
          <a href="#"><i class="fa-solid fa-envelope"></i> hello@rentalmobil.id</a>
          <a href="#"><i class="fa-solid fa-location-dot"></i> Ponorogo, Jawa Timur</a>
        </div>
      </div>

    </div>
    <div class="footer-bottom">
      <div class="footer-copy">© {{ date('Y') }} RentalMobil. Semua hak dilindungi.</div>
      <div class="footer-badge">Dibangun dengan <span>♥</span> untuk kemudahan berkendara</div>
    </div>
  </div>
</footer>

<!-- ═══════════════════════════ SCRIPTS ═══════════════════════════ -->
<script>
// Navbar scroll effect
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 40);
});

// Scroll reveal
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 100);
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.08 });

document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});
</script>
</body>
</html>