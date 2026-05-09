@extends('layouts.app')

@section('content')
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --amber:#E8820C;--amber-light:#FFF4E6;--amber-pale:#FFFBF5;
  --ink:#1A1208;--ink-mid:#5C4A2A;--ink-soft:#A08C6E;
  --white:#FFFFFF;--surface:#FAFAF7;--border:#EDE8DF;
  --green:#0F7C4B;--red:#C0392B;--blue:#1A5DAB;
}
html{scroll-behavior:smooth}
body{font-family:'Sora',sans-serif;background:var(--surface);color:var(--ink);overflow-x:hidden}
h1,h2,h3{font-family:'Fraunces',serif}

nav{position:sticky;top:0;z-index:100;background:rgba(250,250,247,0.95);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 2rem;height:64px}
.nav-logo{display:flex;align-items:center;gap:10px;font-family:'Fraunces',serif;font-weight:700;font-size:20px;color:var(--ink)}
.nav-logo span{color:var(--amber)}
.nav-links{display:flex;gap:2rem;list-style:none}
.nav-links a{text-decoration:none;color:var(--ink-mid);font-size:14px;font-weight:500;transition:color .2s}
.nav-links a:hover{color:var(--amber)}
.nav-cta{display:flex;gap:10px}
.btn{padding:9px 20px;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;transition:all .2s;border:none;font-family:'Sora',sans-serif}
.btn-ghost{background:transparent;border:1.5px solid var(--border);color:var(--ink)}
.btn-ghost:hover{border-color:var(--amber);color:var(--amber)}
.btn-primary{background:var(--amber);color:#fff}
.btn-primary:hover{background:#D4720A}

.hero{position:relative;min-height:70vh;display:flex;align-items:center;overflow:hidden;padding:3rem 2rem 2rem}
.hero-bg{position:absolute;inset:0;background:#FFF9F0}
.hero-inner{max-width:1200px;margin:0 auto;width:100%;display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:center;position:relative;z-index:1}
.hero-badge{display:inline-flex;align-items:center;gap:8px;background:var(--white);border:1.5px solid var(--border);border-radius:100px;padding:6px 16px;font-size:12px;font-weight:600;color:var(--ink-mid);margin-bottom:1.5rem;text-transform:uppercase;letter-spacing:.05em}
.hero-badge .dot{width:7px;height:7px;background:var(--amber);border-radius:50%}
.hero h1{font-size:clamp(2.2rem,4vw,3.5rem);font-weight:900;line-height:1.05;letter-spacing:-.02em;margin-bottom:1.25rem;color:var(--ink)}
.hero h1 em{font-style:italic;color:var(--amber)}
.hero-sub{font-size:1.1rem;color:var(--ink-mid);line-height:1.7;max-width:480px;margin-bottom:2rem}
.hero-ctas{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:2.5rem}
.btn-hero{padding:14px 28px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;transition:all .2s;border:none;font-family:'Sora',sans-serif}
.btn-hero-primary{background:var(--amber);color:#fff}
.btn-hero-primary:hover{background:#D4720A}
.btn-hero-secondary{background:var(--white);color:var(--ink);border:1.5px solid var(--border)}
.btn-hero-secondary:hover{border-color:var(--amber);color:var(--amber)}
.hero-trust{display:flex;align-items:center;gap:1rem}
.trust-avatars{display:flex}
.trust-avatars span{width:32px;height:32px;border-radius:50%;border:2px solid #fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;margin-left:-8px}
.trust-avatars span:first-child{margin-left:0}
.trust-text{font-size:13px;color:var(--ink-mid)}
.trust-text strong{color:var(--ink);font-weight:600}
.hero-visual{position:relative;display:flex;justify-content:center;align-items:center}
.hero-float-cards{position:relative;width:360px;height:420px}
.float-card{position:absolute;background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1rem 1.2rem;box-shadow:0 4px 16px rgba(0,0,0,.07)}
.fc1{top:0;left:0;width:220px}
.fc2{top:80px;right:0;width:190px;animation-delay:-2s}
.fc3{bottom:0;left:30px;width:200px}
.fc-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--ink-soft);margin-bottom:6px}
.fc-title{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:4px}
.fc-meta{font-size:12px;color:var(--ink-mid)}
.fc-badge{display:inline-block;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:600;margin-top:8px}
.badge-full{background:#E8F5EE;color:#0F7C4B}
.badge-partial{background:#FFF4E6;color:#A05A0C}
.badge-urgent{background:#FEF0EF;color:#C0392B}
.fc-deadline{font-size:11px;color:var(--ink-soft);margin-top:4px}

.search-section{background:var(--white);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:2.5rem 2rem}
.search-inner{max-width:1000px;margin:0 auto}
.search-label{font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-soft);margin-bottom:1rem}
.search-row{display:grid;grid-template-columns:1fr 1fr 1fr 1fr auto;gap:10px;align-items:end}
.search-field{display:flex;flex-direction:column;gap:6px}
.search-field label{font-size:12px;font-weight:600;color:var(--ink-mid)}
.search-field select{padding:11px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:'Sora',sans-serif;color:var(--ink);background:var(--surface);appearance:none;cursor:pointer;transition:border-color .2s}
.search-field select:focus{outline:none;border-color:var(--amber)}
.search-btn{padding:12px 28px;background:var(--amber);color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:700;font-family:'Sora',sans-serif;cursor:pointer;transition:all .2s;white-space:nowrap}
.search-btn:hover{background:#D4720A;transform:translateY(-1px)}

.stats-section{padding:4rem 2rem;background:var(--surface)}
.stats-inner{max-width:1200px;margin:0 auto}
.section-tag{display:inline-block;padding:5px 14px;background:var(--amber-light);color:var(--amber);border-radius:100px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:1rem}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem;margin-top:3rem}
.stat-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.75rem;text-align:center;transition:all .3s}
.stat-card:hover{border-color:var(--amber);transform:translateY(-4px);box-shadow:0 12px 40px rgba(232,130,12,.1)}
.stat-num{font-family:'Fraunces',serif;font-size:2.8rem;font-weight:900;color:var(--amber);line-height:1}
.stat-label{font-size:14px;color:var(--ink-mid);margin-top:6px;font-weight:500}
.verified-badge{display:inline-flex;align-items:center;gap:6px;background:#E8F5EE;color:#0F7C4B;padding:5px 12px;border-radius:100px;font-size:12px;font-weight:700;margin-top:10px}

.section{padding:5rem 2rem}
.section-header{max-width:1200px;margin:0 auto 3rem;display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:1rem}
.section-title{font-size:clamp(1.8rem,3vw,2.5rem);font-weight:900;color:var(--ink);line-height:1.1}
.section-sub{font-size:15px;color:var(--ink-mid);margin-top:.5rem;max-width:500px}
.link-all{font-size:14px;font-weight:600;color:var(--amber);text-decoration:none;display:flex;align-items:center;gap:4px;transition:gap .2s}
.link-all:hover{gap:8px}
.cards-grid{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem}
.scholarship-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.5rem;transition:all .3s;cursor:pointer;position:relative;overflow:hidden}
.scholarship-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--amber);transform:scaleX(0);transition:transform .3s;transform-origin:left}
.scholarship-card:hover::before{transform:scaleX(1)}
.scholarship-card:hover{border-color:var(--amber);transform:translateY(-4px);box-shadow:0 16px 48px rgba(232,130,12,.1)}
.sc-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1rem}
.sc-flag{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px;background:var(--surface);border:1px solid var(--border)}
.sc-badges{display:flex;gap:6px;flex-wrap:wrap}
.sc-title{font-size:16px;font-weight:700;color:var(--ink);margin-bottom:.5rem;line-height:1.3}
.sc-country{font-size:13px;color:var(--ink-mid);margin-bottom:.75rem;display:flex;align-items:center;gap:5px}
.sc-divider{height:1px;background:var(--border);margin:1rem 0}
.sc-footer{display:flex;align-items:center;justify-content:space-between}
.sc-deadline{font-size:12px;font-weight:600}
.sc-deadline.urgent{color:var(--red)}
.sc-deadline.normal{color:var(--ink-mid)}
.sc-apply{padding:7px 16px;background:var(--amber);color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;font-family:'Sora',sans-serif}
.sc-apply:hover{background:#D4720A}
.heart-btn{position:absolute;top:1.2rem;right:1.2rem;background:none;border:none;cursor:pointer;color:var(--ink-soft);font-size:18px;transition:color .2s}
.heart-btn:hover{color:#E74C3C}

.uni-section{background:var(--white);padding:5rem 2rem}
.uni-grid{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem}
.uni-card{border:1px solid var(--border);border-radius:16px;overflow:hidden;transition:all .3s;cursor:pointer;background:var(--surface)}
.uni-card:hover{border-color:var(--amber);transform:translateY(-4px);box-shadow:0 16px 48px rgba(0,0,0,.07)}
.uni-cover{height:120px;display:flex;align-items:center;justify-content:center;font-size:40px;position:relative;overflow:hidden}
.uni-content{padding:1.2rem}
.uni-name{font-size:15px;font-weight:700;color:var(--ink);margin-bottom:4px}
.uni-meta{font-size:12px;color:var(--ink-mid);display:flex;align-items:center;gap:10px}
.uni-rank{background:var(--amber-light);color:var(--amber);padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700}

.countries-section{padding:5rem 2rem;background:var(--surface)}
.country-grid{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(2,1fr);gap:1rem}
.country-card{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:1.25rem;text-align:center;cursor:pointer;transition:all .3s}
.country-card:hover{border-color:var(--amber);transform:translateY(-3px);box-shadow:0 8px 24px rgba(232,130,12,.1)}
.country-flag{font-size:32px;margin-bottom:.5rem}
.country-name{font-size:13px;font-weight:600;color:var(--ink);margin-bottom:3px}
.country-count{font-size:11px;color:var(--ink-soft)}

.how-section{padding:5rem 2rem;background:var(--white)}
.steps-grid{max-width:1000px;margin:3rem auto 0;display:grid;grid-template-columns:repeat(3,1fr);gap:2rem;position:relative}
.steps-grid::before{content:'';position:absolute;top:36px;left:calc(16%);right:calc(16%);height:1.5px;background:repeating-linear-gradient(90deg,var(--amber) 0,var(--amber) 8px,transparent 8px,transparent 16px)}
.step{text-align:center}
.step-num{width:72px;height:72px;border-radius:50%;background:var(--amber-light);border:2px solid var(--amber);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-family:'Fraunces',serif;font-size:1.8rem;font-weight:900;color:var(--amber)}
.step h3{font-size:1.1rem;font-weight:700;margin-bottom:.5rem;color:var(--ink)}
.step p{font-size:13px;color:var(--ink-mid);line-height:1.6}

.why-section{padding:5rem 2rem;background:var(--surface)}
.why-grid{max-width:1200px;margin:3rem auto 0;display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem}
.why-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.75rem;transition:all .3s}
.why-card:hover{border-color:var(--amber);transform:translateY(-4px)}
.why-icon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:1rem}
.why-card h3{font-size:16px;font-weight:700;color:var(--ink);margin-bottom:.5rem}
.why-card p{font-size:13px;color:var(--ink-mid);line-height:1.6}

.cta-section{padding:6rem 2rem;background:var(--ink);position:relative;overflow:hidden;text-align:center}
.cta-bg{position:absolute;inset:0;background-image:radial-gradient(circle at 20% 50%,rgba(232,130,12,.15) 0%,transparent 50%),radial-gradient(circle at 80% 50%,rgba(232,130,12,.1) 0%,transparent 50%)}
.cta-content{position:relative;z-index:1;max-width:700px;margin:0 auto}
.cta-section h2{font-size:clamp(2rem,4vw,3.2rem);font-weight:900;color:var(--white);margin-bottom:1rem;line-height:1.1}
.cta-section h2 em{font-style:italic;color:var(--amber)}
.cta-section p{font-size:1.1rem;color:rgba(255,255,255,.65);margin-bottom:2.5rem}
.cta-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.btn-cta-primary{padding:16px 36px;background:var(--amber);color:#fff;border:none;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;transition:all .2s;font-family:'Sora',sans-serif}
.btn-cta-primary:hover{background:#D4720A;transform:translateY(-2px)}
.btn-cta-secondary{padding:16px 36px;background:transparent;color:#fff;border:1.5px solid rgba(255,255,255,.25);border-radius:12px;font-size:16px;font-weight:600;cursor:pointer;transition:all .2s;font-family:'Sora',sans-serif}
.btn-cta-secondary:hover{border-color:rgba(255,255,255,.5);background:rgba(255,255,255,.05)}

.fade-up{opacity:0;transform:translateY(28px);transition:opacity .6s ease,transform .6s ease}
.fade-up.visible{opacity:1;transform:none}
.text-center{text-align:center}

/* RTL Support */
[dir="rtl"] .nav-links { margin-right: auto; margin-left: 0; }
[dir="rtl"] .trust-avatars span { margin-right: -8px; margin-left: 0; }
[dir="rtl"] .trust-avatars span:first-child { margin-right: 0; }
[dir="rtl"] .hero-inner { grid-template-columns: 1fr 1fr; }
[dir="rtl"] .hero-visual { order: -1; }
[dir="rtl"] .search-row { direction: rtl; }
[dir="rtl"] .uni-meta { flex-direction: row-reverse; }
[dir="rtl"] .sc-country { flex-direction: row-reverse; }

/* ====== EXPLORE SECTION STYLES ====== */
.explore-section {
  padding: 5rem 2rem;
  background: linear-gradient(to bottom, var(--surface) 0%, var(--white) 50%, var(--surface) 100%);
  position: relative;
}

.explore-container {
  max-width: 1400px;
  margin: 0 auto;
}

.explore-header {
  margin-bottom: 3rem;
}

.explore-badge {
  display: inline-block;
  padding: 8px 20px;
  background: var(--amber-light);
  color: var(--amber);
  border-radius: 100px;
  font-size: 14px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  margin-bottom: 1rem;
}

.explore-title {
  font-size: clamp(2.2rem, 4vw, 3.2rem);
  font-weight: 900;
  color: var(--ink);
  line-height: 1.1;
  margin-bottom: 1rem;
  font-family: 'Fraunces', serif;
}

.explore-subtitle {
  font-size: 1.1rem;
  color: var(--ink-mid);
  line-height: 1.6;
  max-width: 600px;
  margin: 0 auto;
}

.gradient-separator {
  height: 2px;
  background: linear-gradient(90deg, transparent, var(--amber), transparent);
  margin: 3rem 0;
  border-radius: 2px;
}

.explore-grid {
  display: grid;
  gap: 3rem;
}

.explore-block {
  background: var(--white);
  border-radius: 24px;
  padding: 2.5rem;
  box-shadow: 0 8px 40px rgba(0, 0, 0, 0.06);
  border: 1px solid var(--border);
  transition: all 0.3s ease;
}

.explore-block:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 60px rgba(0, 0, 0, 0.08);
}

.block-header {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.block-icon {
  width: 48px;
  height: 48px;
  background: var(--amber-light);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  flex-shrink: 0;
}

.block-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 0.25rem;
  font-family: 'Fraunces', serif;
}

.block-subtitle {
  font-size: 14px;
  color: var(--ink-mid);
  margin: 0;
}

.block-link {
  margin-left: auto;
  color: var(--amber);
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  gap: 4px;
}

.block-link:hover {
  gap: 8px;
}

/* Country Grid Styles */
.country-grid {
  display: grid;
  gap: 1rem;
}

.country-card {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.25rem;
  background: var(--surface);
  border-radius: 16px;
  text-decoration: none;
  transition: all 0.3s ease;
  border: 1px solid transparent;
}

.country-card:hover {
  background: var(--white);
  border-color: var(--amber);
  transform: translateX(8px);
  box-shadow: 0 8px 24px rgba(232, 130, 12, 0.1);
}

.country-flag {
  font-size: 2rem;
  width: 56px;
  height: 56px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--white);
  border-radius: 12px;
  border: 1px solid var(--border);
  flex-shrink: 0;
}

.country-info {
  flex: 1;
}

.country-name {
  font-size: 16px;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 0.25rem;
}

.country-stats {
  font-size: 13px;
  color: var(--ink-mid);
  margin: 0;
  display: flex;
  gap: 1rem;
}

.country-stats span {
  background: var(--white);
  padding: 2px 8px;
  border-radius: 6px;
  border: 1px solid var(--border);
}

.country-arrow {
  color: var(--amber);
  font-size: 18px;
  font-weight: 700;
  opacity: 0;
  transform: translateX(-8px);
  transition: all 0.3s ease;
}

.country-card:hover .country-arrow {
  opacity: 1;
  transform: translateX(0);
}

/* Field Grid Styles */
.field-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.field-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  padding: 1.5rem 1rem;
  background: var(--surface);
  border-radius: 16px;
  text-decoration: none;
  transition: all 0.3s ease;
  border: 1px solid transparent;
}

.field-card:hover {
  background: var(--white);
  border-color: var(--amber);
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(232, 130, 12, 0.1);
}

.field-icon {
  font-size: 2rem;
  margin-bottom: 0.75rem;
  width: 64px;
  height: 64px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--white);
  border-radius: 16px;
  border: 1px solid var(--border);
  transition: all 0.3s ease;
}

.field-card:hover .field-icon {
  background: var(--amber-light);
  border-color: var(--amber);
  transform: scale(1.1);
}

.field-name {
  font-size: 15px;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 0.5rem;
}

.field-count {
  font-size: 13px;
  color: var(--ink-mid);
  margin: 0;
}

/* University List Styles */
.uni-list {
  display: grid;
  gap: 1rem;
}

.uni-list-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  background: var(--surface);
  border-radius: 12px;
  text-decoration: none;
  transition: all 0.3s ease;
  border: 1px solid transparent;
}

.uni-list-item:hover {
  background: var(--white);
  border-color: var(--amber);
  transform: translateX(8px);
  box-shadow: 0 8px 24px rgba(232, 130, 12, 0.1);
}

.uni-list-cover {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
}

.uni-list-info {
  flex: 1;
}

.uni-list-name {
  font-size: 15px;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 0.25rem;
}

.uni-list-meta {
  font-size: 13px;
  color: var(--ink-mid);
  margin: 0;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.uni-rank {
  background: var(--amber-light);
  color: var(--amber);
  padding: 2px 8px;
  border-radius: 6px;
  font-size: 11px;
  font-weight: 700;
}

.uni-list-arrow {
  color: var(--amber);
  font-size: 16px;
  font-weight: 700;
  opacity: 0;
  transform: translateX(-8px);
  transition: all 0.3s ease;
}

.uni-list-item:hover .uni-list-arrow {
  opacity: 1;
  transform: translateX(0);
}

/* ====== FEATURED SCHOLARSHIPS STYLES ====== */
.featured-scholarships {
  padding: 5rem 2rem;
  background: var(--white);
  position: relative;
}

.scholarships-container {
  max-width: 1400px;
  margin: 0 auto;
}

.scholarships-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 3rem;
  flex-wrap: wrap;
  gap: 1rem;
}

.header-content {
  flex: 1;
}

.scholarships-badge {
  display: inline-block;
  padding: 8px 20px;
  background: var(--amber-light);
  color: var(--amber);
  border-radius: 100px;
  font-size: 14px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  margin-bottom: 1rem;
}

.scholarships-title {
  font-size: clamp(2rem, 3.5vw, 2.8rem);
  font-weight: 900;
  color: var(--ink);
  line-height: 1.1;
  margin-bottom: 0.75rem;
  font-family: 'Fraunces', serif;
}

.scholarships-subtitle {
  font-size: 1.1rem;
  color: var(--ink-mid);
  line-height: 1.6;
  max-width: 500px;
  margin: 0;
}

.view-all-link {
  display: flex;
  align-items: center;
  gap: 8px;
  color: var(--amber);
  text-decoration: none;
  font-weight: 600;
  font-size: 15px;
  transition: all 0.3s ease;
  white-space: nowrap;
}

.view-all-link:hover {
  gap: 12px;
}

.arrow-icon {
  font-size: 18px;
  font-weight: 700;
  transition: transform 0.3s ease;
}

.view-all-link:hover .arrow-icon {
  transform: translateX(4px);
}

.scholarships-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
  gap: 2rem;
}

.scholarship-card {
  display: flex;
  flex-direction: column;
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 0;
  text-decoration: none;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
}

.scholarship-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
  border-color: var(--amber);
}

.card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.5rem 1.5rem 0 1.5rem;
  border-bottom: 1px solid var(--border);
  background: var(--surface);
  position: relative;
}

.country-flag {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  background: var(--white);
  border: 1px solid var(--border);
  flex-shrink: 0;
}

.funding-badges {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.funding-badge {
  padding: 6px 12px;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.02em;
}

.funding-badge.full {
  background: #E8F5EE;
  color: #0F7C4B;
}

.funding-badge.partial {
  background: #FFF4E6;
  color: #A05A0C;
}

.save-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 18px;
  color: var(--ink-soft);
  transition: all 0.2s ease;
  padding: 8px;
  border-radius: 8px;
}

.save-btn:hover {
  color: #E74C3C;
  background: rgba(231, 76, 60, 0.1);
}

.card-content {
  padding: 1.5rem;
  flex: 1;
}

.scholarship-title {
  font-size: 18px;
  font-weight: 700;
  color: var(--ink);
  line-height: 1.3;
  margin-bottom: 1rem;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.scholarship-meta {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.location-info,
.field-info {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.icon {
  font-size: 16px;
  flex-shrink: 0;
}

.text {
  font-size: 14px;
  color: var(--ink-mid);
  line-height: 1.4;
}

.card-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem 1.5rem 1.5rem;
  background: var(--surface);
  border-top: 1px solid var(--border);
}

.deadline-info {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.deadline-info.urgent .icon {
  color: var(--red);
}

.deadline-info.normal .icon {
  color: var(--ink-mid);
}

.apply-action {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: var(--amber);
  font-weight: 600;
  font-size: 14px;
  transition: all 0.3s ease;
}

.apply-arrow {
  font-size: 16px;
  font-weight: 700;
  opacity: 0;
  transform: translateX(-4px);
  transition: all 0.3s ease;
}

.scholarship-card:hover .apply-arrow {
  opacity: 1;
  transform: translateX(0);
}

/* RTL Support for Featured Scholarships */
[dir="rtl"] .scholarships-header {
  flex-direction: row-reverse;
}

[dir="rtl"] .view-all-link:hover .arrow-icon {
  transform: translateX(-4px);
}

[dir="rtl"] .apply-arrow {
  transform: translateX(4px);
}

[dir="rtl"] .scholarship-card:hover .apply-arrow {
  transform: translateX(0);
}

[dir="rtl"] .card-footer {
  flex-direction: row-reverse;
}

[dir="rtl"] .location-info,
[dir="rtl"] .field-info {
  flex-direction: row-reverse;
}

/* Responsive Design */
@media (max-width: 1024px) {
  .featured-scholarships {
    padding: 3rem 1rem;
  }
  
  .scholarships-grid {
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 1.5rem;
  }
  
  .scholarships-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }
  
  .view-all-link {
    align-self: flex-start;
  }
}

@media (max-width: 768px) {
  .featured-scholarships {
    padding: 2rem 0.75rem;
  }
  
  .scholarships-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .card-header {
    padding: 1rem 1rem 0 1rem;
  }
  
  .card-content {
    padding: 1rem;
  }
  
  .card-footer {
    padding: 0.75rem 1rem 1rem;
  }
  
  .scholarship-title {
    font-size: 16px;
  }
  
  .scholarships-title {
    font-size: 1.8rem;
  }
}

@media (max-width: 480px) {
  .featured-scholarships {
    padding: 1.5rem 0.5rem;
  }
  
  .card-header {
    flex-direction: column;
    gap: 0.75rem;
    align-items: flex-start;
  }
  
  .funding-badges {
    align-self: flex-start;
  }
  
  .card-footer {
    flex-direction: column;
    gap: 0.75rem;
    align-items: flex-start;
  }
  
  .deadline-info {
    justify-content: flex-start;
  }
  
  .apply-action {
    align-self: flex-start;
  }
}

/* RTL Support for Explore Section */
[dir="rtl"] .country-card:hover {
  transform: translateX(-8px);
}

[dir="rtl"] .uni-list-item:hover {
  transform: translateX(-8px);
}

[dir="rtl"] .country-arrow {
  transform: translateX(8px);
}

[dir="rtl"] .country-card:hover .country-arrow {
  transform: translateX(0);
}

[dir="rtl"] .uni-list-arrow {
  transform: translateX(8px);
}

[dir="rtl"] .uni-list-item:hover .uni-list-arrow {
  transform: translateX(0);
}

[dir="rtl"] .block-link {
  margin-left: 0;
  margin-right: auto;
}

[dir="rtl"] .country-stats {
  flex-direction: row-reverse;
}

[dir="rtl"] .uni-list-meta {
  flex-direction: row-reverse;
}

/* Responsive Design */
@media (max-width: 1024px) {
  .explore-section {
    padding: 3rem 1rem;
  }
  
  .explore-block {
    padding: 2rem;
  }
  
  .field-grid {
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  }
}

@media (max-width: 768px) {
  .explore-grid {
    gap: 2rem;
  }
  
  .explore-block {
    padding: 1.5rem;
  }
  
  .block-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }
  
  .block-link {
    margin-left: 0;
    margin-top: 0.5rem;
  }
  
  .field-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .country-stats {
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .country-stats span {
    display: inline-block;
  }
}

@media (max-width: 480px) {
  .explore-section {
    padding: 2rem 0.75rem;
  }
  
  .explore-title {
    font-size: 1.8rem;
  }
  
  .field-grid {
    grid-template-columns: 1fr;
  }
  
  .country-card {
    flex-direction: column;
    text-align: center;
    gap: 0.75rem;
  }
  
  .uni-list-item {
    flex-direction: column;
    text-align: center;
    gap: 0.75rem;
  }
  
  .uni-list-meta {
    flex-direction: column;
    gap: 0.25rem;
  }
}

</style>
</head>
<body>



<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-inner">
    <div class="hero-left fade-up" style="transition-delay:.1s">
      <div class="hero-badge"><span class="dot"></span> {{ \App\Helpers\TranslationHelper::translate('home.hero.badge') }}</div>
      <h1>{{ \App\Helpers\TranslationHelper::translate('home.hero.title_line1') }}<br><em>{{ \App\Helpers\TranslationHelper::translate('home.hero.title_line2') }}</em><br>{{ \App\Helpers\TranslationHelper::translate('home.hero.study_in_europe') }}</h1>
      <p class="hero-sub">{{ \App\Helpers\TranslationHelper::translate('home.hero.description') }}</p>
      <div class="hero-ctas">
        <a href="{{ route('scholarships.index') }}" class="btn-hero btn-hero-primary">{{ \App\Helpers\TranslationHelper::translate('scholarships.title') }} 🎓</a>
        <a href="{{ route('universities.index') }}" class="btn-hero btn-hero-secondary">{{ \App\Helpers\TranslationHelper::translate('universities.title') }} 🏛️</a>
      </div>
      <div class="hero-trust">
        <div class="trust-avatars">
          <span style="background:#E8820C">DE</span>
          <span style="background:#0F7C4B">FR</span>
          <span style="background:#1A5DAB">NL</span>
          <span style="background:#9B4DBB">SE</span>
          <span style="background:#C0392B">IT</span>
        </div>
        <div class="trust-text"><strong>{{ \App\Helpers\TranslationHelper::translate('home.trust.count') }}</strong> {{ \App\Helpers\TranslationHelper::translate('home.trust.title') }}</div>
      </div>
    </div>
    <div class="hero-visual fade-up" style="transition-delay:.3s">
      <div class="hero-float-cards">
        <div class="float-card fc1">
          <div class="fc-label">{{ \App\Helpers\TranslationHelper::translate('scholarships.trending') }}</div>
          <div class="fc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.daad_title') }}</div>
          <div class="fc-meta">{{ \App\Helpers\TranslationHelper::translate('countries.germany') }} · {{ \App\Helpers\TranslationHelper::translate('fields.engineering') }}</div>
          <span class="fc-badge badge-full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span>
          <div class="fc-deadline">{{ \App\Helpers\TranslationHelper::translate('scholarships.deadline_prefix') }} {{ \App\Helpers\TranslationHelper::translate('months.feb') }} 28</div>
        </div>
        <div class="float-card fc2">
          <div class="fc-label">{{ \App\Helpers\TranslationHelper::translate('scholarships.top_pick') }}</div>
          <div class="fc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.erasmus_title') }}</div>
          <div class="fc-meta">{{ \App\Helpers\TranslationHelper::translate('countries.eu_wide') }} · {{ \App\Helpers\TranslationHelper::translate('common.any_field') }}</div>
          <span class="fc-badge badge-full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span>
        </div>
        <div class="float-card fc3">
          <div class="fc-label">{{ \App\Helpers\TranslationHelper::translate('scholarships.new') }}</div>
          <div class="fc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.france_excellence') }}</div>
          <div class="fc-meta">{{ \App\Helpers\TranslationHelper::translate('countries.france') }} · {{ \App\Helpers\TranslationHelper::translate('fields.sciences') }}</div>
          <span class="fc-badge badge-partial">{{ \App\Helpers\TranslationHelper::translate('scholarships.partial_grant') }}</span>
          <div class="fc-deadline">{{ \App\Helpers\TranslationHelper::translate('scholarships.deadline_prefix') }} {{ \App\Helpers\TranslationHelper::translate('months.mar') }} 15</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="search-section fade-up">
  <div class="search-inner">
    <div class="search-label">{{ \App\Helpers\TranslationHelper::translate('home.advanced_search') }} 🔍 — {{ \App\Helpers\TranslationHelper::translate('home.find_opportunity') }}</div>
    <form action="{{ route('search') }}" method="GET" class="search-row">
      <div class="search-field">
        <label>{{ \App\Helpers\TranslationHelper::translate('countries.country') }}</label>
        <select name="country">
          <option value="">{{ \App\Helpers\TranslationHelper::translate('home.search.all_countries') }}</option>
          <option value="germany">{{ \App\Helpers\TranslationHelper::translate('countries.germany') }}</option>
          <option value="france">{{ \App\Helpers\TranslationHelper::translate('countries.france') }}</option>
          <option value="netherlands">{{ \App\Helpers\TranslationHelper::translate('countries.netherlands') }}</option>
          <option value="sweden">{{ \App\Helpers\TranslationHelper::translate('countries.sweden') }}</option>
          <option value="uk">{{ \App\Helpers\TranslationHelper::translate('countries.uk') }}</option>
          <option value="italy">{{ \App\Helpers\TranslationHelper::translate('countries.italy') }}</option>
          <option value="spain">{{ \App\Helpers\TranslationHelper::translate('countries.spain') }}</option>
        </select>
      </div>
      <div class="search-field">
        <label>{{ \App\Helpers\TranslationHelper::translate('fields.field_of_study') }}</label>
        <select name="field">
          <option value="">{{ \App\Helpers\TranslationHelper::translate('home.search.all_fields') }}</option>
          <option value="engineering">{{ \App\Helpers\TranslationHelper::translate('fields.engineering') }}</option>
          <option value="medicine">{{ \App\Helpers\TranslationHelper::translate('fields.medicine') }}</option>
          <option value="business">{{ \App\Helpers\TranslationHelper::translate('fields.business') }}</option>
          <option value="arts">{{ \App\Helpers\TranslationHelper::translate('fields.arts_humanities') }}</option>
          <option value="computer">{{ \App\Helpers\TranslationHelper::translate('fields.computer_science') }}</option>
          <option value="law">{{ \App\Helpers\TranslationHelper::translate('fields.law') }}</option>
        </select>
      </div>
      <div class="search-field">
        <label>{{ \App\Helpers\TranslationHelper::translate('scholarships.degree') }}</label>
        <select name="degree">
          <option value="">{{ \App\Helpers\TranslationHelper::translate('home.search.all_levels') }}</option>
          <option value="bachelor">{{ \App\Helpers\TranslationHelper::translate('scholarships.bachelor') }}</option>
          <option value="master">{{ \App\Helpers\TranslationHelper::translate('scholarships.master') }}</option>
          <option value="phd">{{ \App\Helpers\TranslationHelper::translate('scholarships.phd') }}</option>
          <option value="postdoc">{{ \App\Helpers\TranslationHelper::translate('scholarships.postdoc') }}</option>
        </select>
      </div>
      <div class="search-field">
        <label>{{ \App\Helpers\TranslationHelper::translate('scholarships.funding_type') }}</label>
        <select name="funding">
          <option value="">{{ \App\Helpers\TranslationHelper::translate('home.search.all_types') }}</option>
          <option value="full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</option>
          <option value="partial">{{ \App\Helpers\TranslationHelper::translate('scholarships.partial') }}</option>
          <option value="tuition">{{ \App\Helpers\TranslationHelper::translate('scholarships.tuition_only') }}</option>
          <option value="living">{{ \App\Helpers\TranslationHelper::translate('scholarships.living_allowance') }}</option>
        </select>
      </div>
      <button type="submit" class="search-btn">{{ \App\Helpers\TranslationHelper::translate('home.search.button') }} →</button>
    </div>
  </div>
</section>

<section class="stats-section fade-up">
  <div class="stats-inner">
    <div class="text-center">
      <span class="section-tag">{{ \App\Helpers\TranslationHelper::translate('home.platform_impact') }}</span>
      <h2 class="section-title" style="font-size:clamp(1.8rem,3vw,2.4rem)">{{ \App\Helpers\TranslationHelper::translate('home.trust.title') }}</h2>
    </div>
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-num">2,500+</div><div class="stat-label">{{ \App\Helpers\TranslationHelper::translate('home.stats.institutions') }}</div><div class="verified-badge">✓ {{ \App\Helpers\TranslationHelper::translate('common.verified') }}</div></div>
      <div class="stat-card"><div class="stat-num">15,000+</div><div class="stat-label">{{ \App\Helpers\TranslationHelper::translate('home.stats.scholarships') }}</div><div class="verified-badge">✓ {{ \App\Helpers\TranslationHelper::translate('common.live_data') }}</div></div>
      <div class="stat-card"><div class="stat-num">30+</div><div class="stat-label">{{ \App\Helpers\TranslationHelper::translate('home.stats.destinations') }}</div><div class="verified-badge">✓ {{ \App\Helpers\TranslationHelper::translate('common.covered') }}</div></div>
      <div class="stat-card"><div class="stat-num">50K+</div><div class="stat-label">{{ \App\Helpers\TranslationHelper::translate('home.stats.students') }}</div><div class="verified-badge">✓ {{ \App\Helpers\TranslationHelper::translate('common.trusted') }}</div></div>
    </div>
  </div>
</section>

<!-- ====== FEATURED SCHOLARSHIPS ====== -->
<section class="featured-scholarships fade-up">
  <div class="scholarships-container">
    <!-- Section Header -->
    <div class="scholarships-header">
      <div class="header-content">
        <span class="scholarships-badge">{{ \App\Helpers\TranslationHelper::translate('scholarships.hot_opportunities') }}</span>
        <h2 class="scholarships-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.featured_scholarships') }}</h2>
        <p class="scholarships-subtitle">{{ \App\Helpers\TranslationHelper::translate('scholarships.daily_updates') }}</p>
      </div>
      <a href="{{ route('scholarships.index') }}" class="view-all-link">
        {{ \App\Helpers\TranslationHelper::translate('common.view_all') }} {{ \App\Helpers\TranslationHelper::translate('scholarships.title') }}
        <span class="arrow-icon">→</span>
      </a>
    </div>

    <!-- Scholarships Grid -->
    <div class="scholarships-grid">
      @forelse($featuredScholarships ?? [] as $scholarship)
      <a href="{{ route('scholarships.show', $scholarship->slug) }}" class="scholarship-card">
        <!-- Card Header -->
        <div class="card-header">
          <div class="country-flag">
            {{ $scholarship->country_flag ?? '🇪🇺' }}
          </div>
          <div class="funding-badges">
            @if($scholarship->funding_type == 'full')
              <span class="funding-badge full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span>
            @else
              <span class="funding-badge partial">{{ \App\Helpers\TranslationHelper::translate('scholarships.partial') }}</span>
            @endif
          </div>
          <button class="save-btn" onclick="event.preventDefault()">♡</button>
        </div>

        <!-- Card Content -->
        <div class="card-content">
          <h3 class="scholarship-title">{{ $scholarship->{'title_' . app()->getLocale()} ?? $scholarship->title }}</h3>
          <div class="scholarship-meta">
            <div class="location-info">
              <span class="icon">📍</span>
              <span class="text">
                {{ is_object($scholarship->country) ? ($scholarship->country->{'name_' . app()->getLocale()} ?? $scholarship->country->name_en) : $scholarship->country }}
              </span>
            </div>
            <div class="field-info">
              <span class="icon">📚</span>
              <span class="text">{{ $scholarship->field }}</span>
            </div>
          </div>
        </div>

        <!-- Card Footer -->
        <div class="card-footer">
          <div class="deadline-info {{ $scholarship->urgent ? 'urgent' : 'normal' }}">
            <span class="icon">{{ $scholarship->urgent ? '🔥' : '📅' }}</span>
            <span class="text">
              {{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} {{ $scholarship->deadline }}
            </span>
          </div>
          <div class="apply-action">
            <span class="apply-text">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</span>
            <span class="apply-arrow">→</span>
          </div>
        </div>
      </a>
      @empty
      <!-- Default scholarship cards when no data -->
      <a href="#" class="scholarship-card">
        <div class="card-header">
          <div class="country-flag">🇩🇪</div>
          <div class="funding-badges">
            <span class="funding-badge full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span>
          </div>
          <button class="save-btn" onclick="event.preventDefault()">♡</button>
        </div>
        <div class="card-content">
          <h3 class="scholarship-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.daad_research') }}</h3>
          <div class="scholarship-meta">
            <div class="location-info">
              <span class="icon">📍</span>
              <span class="text">{{ \App\Helpers\TranslationHelper::translate('countries.germany') }}</span>
            </div>
            <div class="field-info">
              <span class="icon">📚</span>
              <span class="text">{{ \App\Helpers\TranslationHelper::translate('fields.engineering') }}</span>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <div class="deadline-info urgent">
            <span class="icon">�</span>
            <span class="text">{{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} {{ \App\Helpers\TranslationHelper::translate('months.feb') }} 28</span>
          </div>
          <div class="apply-action">
            <span class="apply-text">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</span>
            <span class="apply-arrow">→</span>
          </div>
        </div>
      </a>
      
      <a href="#" class="scholarship-card">
        <div class="card-header">
          <div class="country-flag">��</div>
          <div class="funding-badges">
            <span class="funding-badge full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span>
          </div>
          <button class="save-btn" onclick="event.preventDefault()">♡</button>
        </div>
        <div class="card-content">
          <h3 class="scholarship-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.erasmus_mundus') }}</h3>
          <div class="scholarship-meta">
            <div class="location-info">
              <span class="icon">📍</span>
              <span class="text">{{ \App\Helpers\TranslationHelper::translate('countries.eu_wide') }}</span>
            </div>
            <div class="field-info">
              <span class="icon">📚</span>
              <span class="text">{{ \App\Helpers\TranslationHelper::translate('common.any_field') }}</span>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <div class="deadline-info normal">
            <span class="icon">📅</span>
            <span class="text">{{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} {{ \App\Helpers\TranslationHelper::translate('months.mar') }} 20</span>
          </div>
          <div class="apply-action">
            <span class="apply-text">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</span>
            <span class="apply-arrow">→</span>
          </div>
        </div>
      </a>
      
      <a href="#" class="scholarship-card">
        <div class="card-header">
          <div class="country-flag">��</div>
          <div class="funding-badges">
            <span class="funding-badge partial">{{ \App\Helpers\TranslationHelper::translate('scholarships.partial') }}</span>
          </div>
          <button class="save-btn" onclick="event.preventDefault()">♡</button>
        </div>
        <div class="card-content">
          <h3 class="scholarship-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.holland_scholarship') }}</h3>
          <div class="scholarship-meta">
            <div class="location-info">
              <span class="icon">📍</span>
              <span class="text">{{ \App\Helpers\TranslationHelper::translate('countries.netherlands') }}</span>
            </div>
            <div class="field-info">
              <span class="icon">📚</span>
              <span class="text">{{ \App\Helpers\TranslationHelper::translate('scholarships.bachelors_masters') }}</span>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <div class="deadline-info normal">
            <span class="icon">📅</span>
            <span class="text">{{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} {{ \App\Helpers\TranslationHelper::translate('months.apr') }} 1</span>
          </div>
          <div class="apply-action">
            <span class="apply-text">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</span>
            <span class="apply-arrow">→</span>
          </div>
        </div>
      </a>
      @endforelse
    </div>
  </div>
</section>

<!-- ====== EXPLORE MORE OPPORTUNITIES ====== -->
<section class="explore-section fade-up">
  <div class="explore-container">
    <!-- Section Header -->
    <div class="explore-header text-center">
      <span class="explore-badge">{{ \App\Helpers\TranslationHelper::translate('explore.more_opportunities') ?? 'Explore More Opportunities' }}</span>
      <h2 class="explore-title">{{ \App\Helpers\TranslationHelper::translate('explore.find_your_path') ?? 'Find Your Perfect Path' }}</h2>
      <p class="explore-subtitle">{{ \App\Helpers\TranslationHelper::translate('explore.discover_by_country_field') ?? 'Discover opportunities by country, field of study, or top universities' }}</p>
    </div>

    <!-- Gradient Separator -->
    <div class="gradient-separator"></div>

    <!-- Main Content Grid -->
    <div class="explore-grid">
      
      <!-- Block 1: Explore by Country -->
      <div class="explore-block">
        <div class="block-header">
          <div class="block-icon">🌍</div>
          <div>
            <h3 class="block-title">{{ \App\Helpers\TranslationHelper::translate('explore.by_country') ?? 'Study by Country' }}</h3>
            <p class="block-subtitle">{{ \App\Helpers\TranslationHelper::translate('explore.popular_destinations') ?? 'Popular study destinations' }}</p>
          </div>
          <a href="{{ route('countries.index') }}" class="block-link">{{ \App\Helpers\TranslationHelper::translate('common.view_all') ?? 'View All' }} →</a>
        </div>
        
        <div class="country-grid">
          @forelse($featuredCountries ?? [] as $country)
          <a href="{{ route('countries.show', $country->slug) }}" class="country-card">
            <div class="country-flag">{{ $country->flag_emoji ?? '🇩🇪' }}</div>
            <div class="country-info">
              <h4 class="country-name">{{ $country->{'name_' . app()->getLocale()} ?? $country->name_en }}</h4>
              <p class="country-stats">
                <span>{{ $country->universities_count ?? '150+' }} {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span>
                <span>{{ $country->scholarships_count ?? '500+' }} {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span>
              </p>
            </div>
            <div class="country-arrow">→</div>
          </a>
          @empty
          <!-- Default countries when no data -->
          <a href="{{ route('countries.show', 'germany') }}" class="country-card">
            <div class="country-flag">🇩🇪</div>
            <div class="country-info">
              <h4 class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.germany') }}</h4>
              <p class="country-stats"><span>380+ {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span><span>1200+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span></p>
            </div>
            <div class="country-arrow">→</div>
          </a>
          <a href="{{ route('countries.show', 'france') }}" class="country-card">
            <div class="country-flag">🇫🇷</div>
            <div class="country-info">
              <h4 class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.france') }}</h4>
              <p class="country-stats"><span>250+ {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span><span>800+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span></p>
            </div>
            <div class="country-arrow">→</div>
          </a>
          <a href="{{ route('countries.show', 'netherlands') }}" class="country-card">
            <div class="country-flag">🇳🇱</div>
            <div class="country-info">
              <h4 class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.netherlands') }}</h4>
              <p class="country-stats"><span>120+ {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span><span>600+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span></p>
            </div>
            <div class="country-arrow">→</div>
          </a>
          <a href="{{ route('countries.show', 'sweden') }}" class="country-card">
            <div class="country-flag">🇸🇪</div>
            <div class="country-info">
              <h4 class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.sweden') }}</h4>
              <p class="country-stats"><span>50+ {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span><span>400+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span></p>
            </div>
            <div class="country-arrow">→</div>
          </a>
          @endforelse
        </div>
      </div>

      <!-- Block 2: Browse by Field -->
      <div class="explore-block">
        <div class="block-header">
          <div class="block-icon">📚</div>
          <div>
            <h3 class="block-title">{{ \App\Helpers\TranslationHelper::translate('explore.by_field') ?? 'Study by Field' }}</h3>
            <p class="block-subtitle">{{ \App\Helpers\TranslationHelper::translate('explore.popular_fields') ?? 'Popular fields of study' }}</p>
          </div>
        </div>
        
        <div class="field-grid">
          <a href="{{ route('scholarships.index', ['field' => 'engineering']) }}" class="field-card">
            <div class="field-icon">⚙️</div>
            <h4 class="field-name">{{ \App\Helpers\TranslationHelper::translate('fields.engineering') ?? 'Engineering' }}</h4>
            <p class="field-count">2000+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') ?? 'Scholarships' }}</p>
          </a>
          
          <a href="{{ route('scholarships.index', ['field' => 'medicine']) }}" class="field-card">
            <div class="field-icon">🏥</div>
            <h4 class="field-name">{{ \App\Helpers\TranslationHelper::translate('fields.medicine') ?? 'Medicine' }}</h4>
            <p class="field-count">1500+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') ?? 'Scholarships' }}</p>
          </a>
          
          <a href="{{ route('scholarships.index', ['field' => 'business']) }}" class="field-card">
            <div class="field-icon">💼</div>
            <h4 class="field-name">{{ \App\Helpers\TranslationHelper::translate('fields.business') ?? 'Business' }}</h4>
            <p class="field-count">1800+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') ?? 'Scholarships' }}</p>
          </a>
          
          <a href="{{ route('scholarships.index', ['field' => 'computer-science']) }}" class="field-card">
            <div class="field-icon">💻</div>
            <h4 class="field-name">{{ \App\Helpers\TranslationHelper::translate('fields.computer_science') ?? 'Computer Science' }}</h4>
            <p class="field-count">2200+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') ?? 'Scholarships' }}</p>
          </a>
          
          <a href="{{ route('scholarships.index', ['field' => 'arts']) }}" class="field-card">
            <div class="field-icon">🎨</div>
            <h4 class="field-name">{{ \App\Helpers\TranslationHelper::translate('fields.arts') }}</h4>
            <p class="field-count">800+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') ?? 'Scholarships' }}</p>
          </a>
          
          <a href="{{ route('scholarships.index', ['field' => 'law']) }}" class="field-card">
            <div class="field-icon">⚖️</div>
            <h4 class="field-name">{{ \App\Helpers\TranslationHelper::translate('fields.law') ?? 'Law' }}</h4>
            <p class="field-count">600+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') ?? 'Scholarships' }}</p>
          </a>
        </div>
      </div>

      <!-- Block 3: Top Universities -->
      <div class="explore-block">
        <div class="block-header">
          <div class="block-icon">🎓</div>
          <div>
            <h3 class="block-title">{{ \App\Helpers\TranslationHelper::translate('universities.top_universities') }}</h3>
            <p class="block-subtitle">{{ \App\Helpers\TranslationHelper::translate('universities.explore_verified') }}</p>
          </div>
          <a href="{{ route('universities.index') }}" class="block-link">{{ \App\Helpers\TranslationHelper::translate('universities.all_universities') }} →</a>
        </div>
        
        <div class="uni-list">
          @forelse($featuredUniversities ?? [] as $university)
          <a href="{{ route('universities.show', $university->slug) }}" class="uni-list-item">
            <div class="uni-list-cover" style="background:linear-gradient(135deg,#1a1208,#3d2b0f)">
              {{ $university->country_flag ?? '🇩🇪' }}
            </div>
            <div class="uni-list-info">
              <h4 class="uni-list-name">{{ $university->{'name_' . app()->getLocale()} ?? $university->name }}</h4>
              <p class="uni-list-meta">
                📍 {{ $university->city }}, {{ is_object($university->country) ? ($university->country->{'name_' . app()->getLocale()} ?? $university->country->name_en) : $university->country }}
                <span class="uni-rank">{{ \App\Helpers\TranslationHelper::translate('universities.qs_ranking') }} #{{ $university->qs_ranking }}</span>
              </p>
            </div>
            <div class="uni-list-arrow">→</div>
          </a>
          @empty
          <!-- Default universities when no data -->
          <a href="#" class="uni-list-item">
            <div class="uni-list-cover" style="background:linear-gradient(135deg,#1a1208,#3d2b0f)">🇩🇪</div>
            <div class="uni-list-info">
              <h4 class="uni-list-name">{{ \App\Helpers\TranslationHelper::translate('universities.technical_munich') }}</h4>
              <p class="uni-list-meta">📍 {{ \App\Helpers\TranslationHelper::translate('cities.munich') }}, {{ \App\Helpers\TranslationHelper::translate('countries.germany') }} <span class="uni-rank">{{ \App\Helpers\TranslationHelper::translate('universities.qs_ranking') }} #37</span></p>
            </div>
            <div class="uni-list-arrow">→</div>
          </a>
          <a href="#" class="uni-list-item">
            <div class="uni-list-cover" style="background:linear-gradient(135deg,#0a2d6e,#1a5dab)">🇬🇧</div>
            <div class="uni-list-info">
              <h4 class="uni-list-name">{{ \App\Helpers\TranslationHelper::translate('universities.edinburgh') }}</h4>
              <p class="uni-list-meta">📍 {{ \App\Helpers\TranslationHelper::translate('cities.edinburgh') }}, {{ \App\Helpers\TranslationHelper::translate('countries.uk') }} <span class="uni-rank">{{ \App\Helpers\TranslationHelper::translate('universities.qs_ranking') }} #22</span></p>
            </div>
            <div class="uni-list-arrow">→</div>
          </a>
          <a href="#" class="uni-list-item">
            <div class="uni-list-cover" style="background:linear-gradient(135deg,#0c1a0f,#1a4d2e)">🇳🇱</div>
            <div class="uni-list-info">
              <h4 class="uni-list-name">{{ \App\Helpers\TranslationHelper::translate('universities.delft_technology') }}</h4>
              <p class="uni-list-meta">📍 {{ \App\Helpers\TranslationHelper::translate('cities.delft') }}, {{ \App\Helpers\TranslationHelper::translate('countries.netherlands') }} <span class="uni-rank">{{ \App\Helpers\TranslationHelper::translate('universities.qs_ranking') }} #57</span></p>
            </div>
            <div class="uni-list-arrow">→</div>
          </a>
          @endforelse
        </div>
      </div>

    </div>
  </div>
</section>

<section class="countries-section fade-up">
  <div class="text-center" style="max-width:1200px;margin:0 auto 2.5rem">
    <span class="section-tag">{{ \App\Helpers\TranslationHelper::translate('countries.explore_europe') }}</span>
    <h2 class="section-title">{{ \App\Helpers\TranslationHelper::translate('countries.study_by_country') }}</h2>
  </div>
  <div class="country-grid">
    <a href="{{ route('countries.show', 'germany') }}" class="country-card">
      <div class="country-flag">🇩🇪</div>
      <div class="country-info">
        <h4 class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.germany') }}</h4>
        <p class="country-stats">
          <span>380+ {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span>
          <span>1,200+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span>
        </p>
      </div>
      <div class="country-arrow">→</div>
    </a>
    
    <a href="{{ route('countries.show', 'france') }}" class="country-card">
      <div class="country-flag">🇫🇷</div>
      <div class="country-info">
        <h4 class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.france') }}</h4>
        <p class="country-stats">
          <span>250+ {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span>
          <span>800+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span>
        </p>
      </div>
      <div class="country-arrow">→</div>
    </a>
    
    <a href="{{ route('countries.show', 'netherlands') }}" class="country-card">
      <div class="country-flag">🇳🇱</div>
      <div class="country-info">
        <h4 class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.netherlands') }}</h4>
        <p class="country-stats">
          <span>120+ {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span>
          <span>600+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span>
        </p>
      </div>
      <div class="country-arrow">→</div>
    </a>
    
    <a href="{{ route('countries.show', 'sweden') }}" class="country-card">
      <div class="country-flag">🇸🇪</div>
      <div class="country-info">
        <h4 class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.sweden') }}</h4>
        <p class="country-stats">
          <span>90+ {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span>
          <span>400+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span>
        </p>
      </div>
      <div class="country-arrow">→</div>
    </a>
    
    <a href="{{ route('countries.show', 'italy') }}" class="country-card">
      <div class="country-flag">🇮🇹</div>
      <div class="country-info">
        <h4 class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.italy') }}</h4>
        <p class="country-stats">
          <span>240+ {{ \App\Helpers\TranslationHelper::translate('universities.universities') }}</span>
          <span>1,400+ {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</span>
        </p>
      </div>
      <div class="country-arrow">→</div>
    </a>
  </div>
</section>

<section class="how-section fade-up" id="how">
  <div class="text-center" style="max-width:1200px;margin:0 auto">
    <span class="section-tag">{{ \App\Helpers\TranslationHelper::translate('home.simple_process') }}</span>
    <h2 class="section-title">{{ \App\Helpers\TranslationHelper::translate('home.how_it_works') }}</h2>
    <p style="color:var(--ink-mid);margin-top:.5rem">{{ \App\Helpers\TranslationHelper::translate('home.three_steps') }}</p>
  </div>
  <div class="steps-grid">
    <div class="step">
      <div class="step-num">1</div>
      <h3>{{ \App\Helpers\TranslationHelper::translate('home.step1.title') }}</h3>
      <p>{{ \App\Helpers\TranslationHelper::translate('home.step1.description') }}</p>
    </div>
    <div class="step">
      <div class="step-num">2</div>
      <h3>{{ \App\Helpers\TranslationHelper::translate('home.step2.title') }}</h3>
      <p>{{ \App\Helpers\TranslationHelper::translate('home.step2.description') }}</p>
    </div>
    <div class="step">
      <div class="step-num">3</div>
      <h3>{{ \App\Helpers\TranslationHelper::translate('home.step3.title') }}</h3>
      <p>{{ \App\Helpers\TranslationHelper::translate('home.step3.description') }}</p>
    </div>
  </div>
</section>

<section class="why-section fade-up">
  <div class="text-center" style="max-width:1200px;margin:0 auto 0">
    <span class="section-tag">{{ \App\Helpers\TranslationHelper::translate('home.why_edueurope') }}</span>
    <h2 class="section-title">{{ \App\Helpers\TranslationHelper::translate('home.why_choose.title') }}</h2>
  </div>
  <div class="why-grid">
    <div class="why-card">
      <div class="why-icon" style="background:#E8F5EE">✅</div>
      <h3>{{ \App\Helpers\TranslationHelper::translate('home.verified_data.title') }}</h3>
      <p>{{ \App\Helpers\TranslationHelper::translate('home.verified_data.description') }}</p>
    </div>
    <div class="why-card">
      <div class="why-icon" style="background:#FFF4E6">🎯</div>
      <h3>{{ \App\Helpers\TranslationHelper::translate('home.advanced_filtering.title') }}</h3>
      <p>{{ \App\Helpers\TranslationHelper::translate('home.advanced_filtering.description') }}</p>
    </div>
    <div class="why-card">
      <div class="why-icon" style="background:#EEF4FF">🆓</div>
      <h3>{{ \App\Helpers\TranslationHelper::translate('home.completely_free.title') }}</h3>
      <p>{{ \App\Helpers\TranslationHelper::translate('home.completely_free.description') }}</p>
    </div>
    <div class="why-card">
      <div class="why-icon" style="background:#F5E6FF">🌐</div>
      <h3>{{ \App\Helpers\TranslationHelper::translate('home.arabic_english.title') }}</h3>
      <p>{{ \App\Helpers\TranslationHelper::translate('home.arabic_english.description') }}</p>
    </div>
  </div>
</section>

<section class="cta-section fade-up">
  <div class="cta-bg"></div>
  <div class="cta-content">
    <span class="section-tag" style="background:rgba(232,130,12,.2);color:var(--amber)">{{ \App\Helpers\TranslationHelper::translate('home.start_today') }}</span>
    <h2 style="margin-top:1rem">{{ \App\Helpers\TranslationHelper::translate('home.hero.title_line1') }}<br><em>{{ \App\Helpers\TranslationHelper::translate('home.hero.title_line2') }}</em></h2>
    <p>{{ \App\Helpers\TranslationHelper::translate('home.join_students') }}</p>
    <div class="cta-btns">
      <button class="btn-cta-primary">{{ \App\Helpers\TranslationHelper::translate('home.find_scholarship') }}</button>
      <button class="btn-cta-secondary">{{ \App\Helpers\TranslationHelper::translate('home.watch_how') }}</button>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Reveal animations on scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { 
      if(e.isIntersecting) e.target.classList.add('visible') 
    });
  }, { threshold: 0.1 });
  
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

  // Heart button functionality
  document.querySelectorAll('.heart-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      this.textContent = this.textContent === '♡' ? '❤️' : '♡';
    });
  });
});
</script>
@endsection
