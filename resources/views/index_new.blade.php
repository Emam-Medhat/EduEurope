@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() == 'ar' ? 'ar' : 'en' }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ \App\Helpers\TranslationHelper::translate('seo.default_title') }}</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,700;0,9..144,900;1,9..144,400&display=swap" rel="stylesheet">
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

nav{position:sticky;top:0;z-index:100;background:rgba(250,250,247,0.92);backdrop-filter:blur(12px);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 2rem;height:64px}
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
.btn-primary:hover{background:#D4720A;transform:translateY(-1px)}

.hero{position:relative;min-height:88vh;display:flex;align-items:center;overflow:hidden;padding:5rem 2rem 4rem}
.hero-bg{position:absolute;inset:0;background:linear-gradient(135deg,#FFF9F0 0%,#FFF4E0 40%,#FFF8F0 100%)}
.hero-grid{position:absolute;inset:0;background-image:linear-gradient(var(--border) 1px,transparent 1px),linear-gradient(90deg,var(--border) 1px,transparent 1px);background-size:60px 60px;opacity:.4}
.hero-blob1{position:absolute;top:-80px;right:-80px;width:500px;height:500px;background:radial-gradient(circle,rgba(232,130,12,.12) 0%,transparent 70%);border-radius:50%}
.hero-blob2{position:absolute;bottom:-100px;left:-50px;width:400px;height:400px;background:radial-gradient(circle,rgba(232,130,12,.08) 0%,transparent 70%);border-radius:50%}
.hero-inner{max-width:1200px;margin:0 auto;width:100%;display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;position:relative;z-index:1}
.hero-badge{display:inline-flex;align-items:center;gap:8px;background:var(--white);border:1.5px solid var(--border);border-radius:100px;padding:6px 16px;font-size:12px;font-weight:600;color:var(--ink-mid);margin-bottom:1.5rem;text-transform:uppercase;letter-spacing:.05em}
.hero-badge .dot{width:7px;height:7px;background:var(--amber);border-radius:50%;animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.6;transform:scale(1.3)}}
.hero h1{font-size:clamp(2.8rem,5vw,4.2rem);font-weight:900;line-height:1.05;letter-spacing:-.02em;margin-bottom:1.25rem;color:var(--ink)}
.hero h1 em{font-style:italic;color:var(--amber)}
.hero-sub{font-size:1.1rem;color:var(--ink-mid);line-height:1.7;max-width:480px;margin-bottom:2rem}
.hero-ctas{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:2.5rem}
.btn-hero{padding:14px 28px;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;transition:all .2s;border:none;font-family:'Sora',sans-serif}
.btn-hero-primary{background:var(--amber);color:#fff;box-shadow:0 4px 16px rgba(232,130,12,.3)}
.btn-hero-primary:hover{background:#D4720A;transform:translateY(-2px);box-shadow:0 8px 24px rgba(232,130,12,.35)}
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
.float-card{position:absolute;background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1rem 1.2rem;box-shadow:0 8px 32px rgba(0,0,0,.07);animation:float 4s ease-in-out infinite}
.float-card:nth-child(2){animation-delay:-1.5s}
.float-card:nth-child(3){animation-delay:-3s}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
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
.country-grid{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(6,1fr);gap:1rem}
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
</style>
</head>
<body>


<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-blob1"></div>
  <div class="hero-blob2"></div>
  <div class="hero-inner">
    <div class="hero-left fade-up" style="transition-delay:.1s">
      <div class="hero-badge"><span class="dot"></span> {{ \App\Helpers\TranslationHelper::translate('home.hero.badge') }}</div>
      <h1>{{ \App\Helpers\TranslationHelper::translate('home.hero.title_line1') }}<br><em>{{ \App\Helpers\TranslationHelper::translate('home.hero.title_line2') }}</em><br>{{ \App\Helpers\TranslationHelper::translate('home.hero.study_in_europe') ?? 'in Europe' }}</h1>
      <p class="hero-sub">{{ \App\Helpers\TranslationHelper::translate('home.hero.description') }}</p>
      <div class="hero-ctas">
        <button class="btn-hero btn-hero-primary">{{ \App\Helpers\TranslationHelper::translate('scholarships.title') }} 🎓</button>
        <button class="btn-hero btn-hero-secondary">{{ \App\Helpers\TranslationHelper::translate('universities.title') }} 🏛️</button>
      </div>
      <div class="hero-trust">
        <div class="trust-avatars">
          <span style="background:#E8820C">DE</span>
          <span style="background:#0F7C4B">FR</span>
          <span style="background:#1A5DAB">NL</span>
          <span style="background:#9B4DBB">SE</span>
          <span style="background:#C0392B">IT</span>
        </div>
        <div class="trust-text"><strong>50,000+</strong> {{ \App\Helpers\TranslationHelper::translate('home.trust.title') }}</div>
      </div>
    </div>
    <div class="hero-visual fade-up" style="transition-delay:.3s">
      <div class="hero-float-cards">
        <div class="float-card fc1">
          <div class="fc-label">{{ \App\Helpers\TranslationHelper::translate('scholarships.trending') ?? '🔥 Trending' }}</div>
          <div class="fc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.daad_title') ?? 'DAAD Scholarship 2025' }}</div>
          <div class="fc-meta">{{ \App\Helpers\TranslationHelper::translate('countries.germany') }} · {{ \App\Helpers\TranslationHelper::translate('fields.engineering') }}</div>
          <span class="fc-badge badge-full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span>
          <div class="fc-deadline">{{ \App\Helpers\TranslationHelper::translate('scholarships.deadline_prefix') }} Feb 28</div>
        </div>
        <div class="float-card fc2">
          <div class="fc-label">{{ \App\Helpers\TranslationHelper::translate('scholarships.top_pick') ?? '⭐ Top Pick' }}</div>
          <div class="fc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.erasmus_title') ?? 'Erasmus Mundus' }}</div>
          <div class="fc-meta">{{ \App\Helpers\TranslationHelper::translate('countries.eu_wide') }} · {{ \App\Helpers\TranslationHelper::translate('scholarships.any_field') }}</div>
          <span class="fc-badge badge-full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span>
        </div>
        <div class="float-card fc3">
          <div class="fc-label">{{ \App\Helpers\TranslationHelper::translate('scholarships.new') ?? '🆕 New' }}</div>
          <div class="fc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.france_excellence') ?? 'France Excellence' }}</div>
          <div class="fc-meta">{{ \App\Helpers\TranslationHelper::translate('countries.france') }} · {{ \App\Helpers\TranslationHelper::translate('fields.sciences') }}</div>
          <span class="fc-badge badge-partial">{{ \App\Helpers\TranslationHelper::translate('scholarships.partial_grant') }}</span>
          <div class="fc-deadline">{{ \App\Helpers\TranslationHelper::translate('scholarships.deadline_prefix') }} Mar 15</div>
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
          <option value="">{{ \App\Helpers\TranslationHelper::translate('search.all_countries') }}</option>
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
          <option value="">{{ \App\Helpers\TranslationHelper::translate('search.all_fields') }}</option>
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
          <option value="">{{ \App\Helpers\TranslationHelper::translate('search.all_levels') }}</option>
          <option value="bachelor">{{ \App\Helpers\TranslationHelper::translate('scholarships.bachelor') }}</option>
          <option value="master">{{ \App\Helpers\TranslationHelper::translate('scholarships.master') }}</option>
          <option value="phd">{{ \App\Helpers\TranslationHelper::translate('scholarships.phd') }}</option>
          <option value="postdoc">{{ \App\Helpers\TranslationHelper::translate('scholarships.postdoc') }}</option>
        </select>
      </div>
      <div class="search-field">
        <label>{{ \App\Helpers\TranslationHelper::translate('scholarships.funding_type') }}</label>
        <select name="funding">
          <option value="">{{ \App\Helpers\TranslationHelper::translate('search.all_types') }}</option>
          <option value="full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</option>
          <option value="partial">{{ \App\Helpers\TranslationHelper::translate('scholarships.partial') }}</option>
          <option value="tuition">{{ \App\Helpers\TranslationHelper::translate('scholarships.tuition_only') }}</option>
          <option value="living">{{ \App\Helpers\TranslationHelper::translate('scholarships.living_allowance') }}</option>
        </select>
      </div>
      <button type="submit" class="search-btn">{{ \App\Helpers\TranslationHelper::translate('search.button') }} →</button>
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

<section class="section fade-up">
  <div class="section-header">
    <div>
      <span class="section-tag">{{ \App\Helpers\TranslationHelper::translate('scholarships.hot_opportunities') }}</span>
      <h2 class="section-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.featured_scholarships') }}</h2>
      <p class="section-sub">{{ \App\Helpers\TranslationHelper::translate('scholarships.daily_updates') }}</p>
    </div>
    <a href="{{ route('scholarships.index') }}" class="link-all">{{ \App\Helpers\TranslationHelper::translate('common.view_all') }} {{ \App\Helpers\TranslationHelper::translate('scholarships.title') }} →</a>
  </div>
  <div class="cards-grid">
    @forelse($featuredScholarships ?? [] as $scholarship)
    <div class="scholarship-card">
      <button class="heart-btn">♡</button>
      <div class="sc-header">
        <div class="sc-flag">{{ $scholarship->country_flag ?? '🇪🇺' }}</div>
        <div class="sc-badges">
          @if($scholarship->funding_type == 'full')
            <span class="fc-badge badge-full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span>
          @else
            <span class="fc-badge badge-partial">{{ \App\Helpers\TranslationHelper::translate('scholarships.partial') }}</span>
          @endif
        </div>
      </div>
      <div class="sc-title">{{ $scholarship->title }}</div>
      <div class="sc-country">📍 {{ $scholarship->country }} · {{ $scholarship->field }}</div>
      <div class="sc-divider"></div>
      <div class="sc-footer">
        <div class="sc-deadline {{ $scholarship->urgent ? 'urgent' : 'normal' }}">
          {{ $scholarship->urgent ? '🔥' : '📅' }} {{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} {{ $scholarship->deadline }}
        </div>
        <a href="{{ route('scholarships.show', $scholarship->slug) }}" class="sc-apply">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</a>
      </div>
    </div>
    @empty
    <!-- Default scholarship cards when no data -->
    <div class="scholarship-card">
      <button class="heart-btn">♡</button>
      <div class="sc-header"><div class="sc-flag">🇩🇪</div><div class="sc-badges"><span class="fc-badge badge-full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span></div></div></div>
      <div class="sc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.daad_research') }}</div>
      <div class="sc-country">📍 {{ \App\Helpers\TranslationHelper::translate('countries.germany') }} · {{ \App\Helpers\TranslationHelper::translate('fields.engineering_sciences') }}</div>
      <div class="sc-divider"></div>
      <div class="sc-footer"><div class="sc-deadline urgent">🔥 {{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} Feb 28</div><a href="#" class="sc-apply">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</a></div>
    </div>
    <div class="scholarship-card">
      <button class="heart-btn">♡</button>
      <div class="sc-header"><div class="sc-flag">🇪🇺</div><div class="sc-badges"><span class="fc-badge badge-full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span></div></div></div>
      <div class="sc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.erasmus_mundus') }}</div>
      <div class="sc-country">📍 {{ \App\Helpers\TranslationHelper::translate('countries.eu_wide') }} · {{ \App\Helpers\TranslationHelper::translate('scholarships.any_field') }}</div>
      <div class="sc-divider"></div>
      <div class="sc-footer"><div class="sc-deadline normal">📅 {{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} Mar 20</div><a href="#" class="sc-apply">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</a></div>
    </div>
    <div class="scholarship-card">
      <button class="heart-btn">♡</button>
      <div class="sc-header"><div class="sc-flag">🇳🇱</div><div class="sc-badges"><span class="fc-badge badge-partial">{{ \App\Helpers\TranslationHelper::translate('scholarships.partial') }}</span></div></div></div>
      <div class="sc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.holland_scholarship') }}</div>
      <div class="sc-country">📍 {{ \App\Helpers\TranslationHelper::translate('countries.netherlands') }} · {{ \App\Helpers\TranslationHelper::translate('scholarships.bachelors_masters') }}</div>
      <div class="sc-divider"></div>
      <div class="sc-footer"><div class="sc-deadline normal">📅 {{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} Apr 1</div><a href="#" class="sc-apply">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</a></div>
    </div>
    <div class="scholarship-card">
      <button class="heart-btn">♡</button>
      <div class="sc-header"><div class="sc-flag">🇫🇷</div><div class="sc-badges"><span class="fc-badge badge-full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span></div></div></div>
      <div class="sc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.eiffel_excellence') }}</div>
      <div class="sc-country">📍 {{ \App\Helpers\TranslationHelper::translate('countries.france') }} · {{ \App\Helpers\TranslationHelper::translate('scholarships.masters_phd') }}</div>
      <div class="sc-divider"></div>
      <div class="sc-footer"><div class="sc-deadline urgent">🔥 {{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} Mar 5</div><a href="#" class="sc-apply">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</a></div>
    </div>
    <div class="scholarship-card">
      <button class="heart-btn">♡</button>
      <div class="sc-header"><div class="sc-flag">🇸🇪</div><div class="sc-badges"><span class="fc-badge badge-full">{{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}</span></div></div></div>
      <div class="sc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.swedish_institute') }}</div>
      <div class="sc-country">📍 {{ \App\Helpers\TranslationHelper::translate('countries.sweden') }} · {{ \App\Helpers\TranslationHelper::translate('scholarships.any_field') }}</div>
      <div class="sc-divider"></div>
      <div class="sc-footer"><div class="sc-deadline normal">📅 {{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} Apr 15</div><a href="#" class="sc-apply">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</a></div>
    </div>
    <div class="scholarship-card">
      <button class="heart-btn">♡</button>
      <div class="sc-header"><div class="sc-flag">🇮🇹</div><div class="sc-badges"><span class="fc-badge badge-partial">{{ \App\Helpers\TranslationHelper::translate('scholarships.partial') }}</span></div></div></div>
      <div class="sc-title">{{ \App\Helpers\TranslationHelper::translate('scholarships.italian_government') }}</div>
      <div class="sc-country">📍 {{ \App\Helpers\TranslationHelper::translate('countries.italy') }} · {{ \App\Helpers\TranslationHelper::translate('fields.arts_sciences_technology') }}</div>
      <div class="sc-divider"></div>
      <div class="sc-footer"><div class="sc-deadline normal">📅 {{ \App\Helpers\TranslationHelper::translate('scholarships.closes') }} May 10</div><a href="#" class="sc-apply">{{ \App\Helpers\TranslationHelper::translate('scholarships.apply') }}</a></div>
    </div>
    @endforelse
  </div>
</section>

<section class="uni-section fade-up">
  <div class="section-header">
    <div>
      <span class="section-tag">{{ \App\Helpers\TranslationHelper::translate('universities.world_class') }}</span>
      <h2 class="section-title">{{ \App\Helpers\TranslationHelper::translate('universities.top_universities') }}</h2>
      <p class="section-sub">{{ \App\Helpers\TranslationHelper::translate('universities.explore_verified') }}</p>
    </div>
    <a href="{{ route('universities.index') }}" class="link-all">{{ \App\Helpers\TranslationHelper::translate('common.all_universities') }} →</a>
  </div>
  <div class="uni-grid">
    @forelse($featuredUniversities ?? [] as $university)
    <div class="uni-card">
      <div class="uni-cover" style="background:linear-gradient(135deg,#1a1208,#3d2b0f)">{{ $university->country_flag ?? '🇩🇪' }}</div>
      <div class="uni-content">
        <div class="uni-name">{{ $university->name }}</div>
        <div class="uni-meta">📍 {{ $university->city }}, {{ $university->country }} <span class="uni-rank">QS #{{ $university->qs_ranking }}</span></div>
      </div>
    </div>
    @empty
    <!-- Default university cards when no data -->
    <div class="uni-card"><div class="uni-cover" style="background:linear-gradient(135deg,#1a1208,#3d2b0f)">🇩🇪</div><div class="uni-content"><div class="uni-name">{{ \App\Helpers\TranslationHelper::translate('universities.technical_munich') }}</div><div class="uni-meta">📍 Munich, {{ \App\Helpers\TranslationHelper::translate('countries.germany') }} <span class="uni-rank">QS #37</span></div></div></div>
    <div class="uni-card"><div class="uni-cover" style="background:linear-gradient(135deg,#0a2d6e,#1a5dab)">🇬🇧</div><div class="uni-content"><div class="uni-name">{{ \App\Helpers\TranslationHelper::translate('universities.edinburgh') }}</div><div class="uni-meta">📍 Edinburgh, {{ \App\Helpers\TranslationHelper::translate('countries.uk') }} <span class="uni-rank">QS #22</span></div></div></div>
    <div class="uni-card"><div class="uni-cover" style="background:linear-gradient(135deg,#0c1a0f,#1a4d2e)">🇳🇱</div><div class="uni-content"><div class="uni-name">{{ \App\Helpers\TranslationHelper::translate('universities.delft_technology') }}</div><div class="uni-meta">📍 Delft, {{ \App\Helpers\TranslationHelper::translate('countries.netherlands') }} <span class="uni-rank">QS #57</span></div></div></div>
    <div class="uni-card"><div class="uni-cover" style="background:linear-gradient(135deg,#1a0a0a,#6b1c1c)">🇫🇷</div><div class="uni-content"><div class="uni-name">{{ \App\Helpers\TranslationHelper::translate('universities.ecole_polytechnique') }}</div><div class="uni-meta">📍 Paris, {{ \App\Helpers\TranslationHelper::translate('countries.france') }} <span class="uni-rank">QS #61</span></div></div></div>
    <div class="uni-card"><div class="uni-cover" style="background:linear-gradient(135deg,#0a1a12,#0f5c3d)">🇸🇪</div><div class="uni-content"><div class="uni-name">{{ \App\Helpers\TranslationHelper::translate('universities.kth_royal') }}</div><div class="uni-meta">📍 Stockholm, {{ \App\Helpers\TranslationHelper::translate('countries.sweden') }} <span class="uni-rank">QS #89</span></div></div></div>
    <div class="uni-card"><div class="uni-cover" style="background:linear-gradient(135deg,#1a0a16,#5c1a7a)">🇧🇪</div><div class="uni-content"><div class="uni-name">{{ \App\Helpers\TranslationHelper::translate('universities.ku_leuven') }}</div><div class="uni-meta">📍 Leuven, {{ \App\Helpers\TranslationHelper::translate('countries.belgium') }} <span class="uni-rank">QS #74</span></div></div></div>
    @endforelse
  </div>
</section>

<section class="countries-section fade-up">
  <div class="text-center" style="max-width:1200px;margin:0 auto 2.5rem">
    <span class="section-tag">{{ \App\Helpers\TranslationHelper::translate('countries.explore_europe') }}</span>
    <h2 class="section-title">{{ \App\Helpers\TranslationHelper::translate('countries.study_by_country') }}</h2>
  </div>
  <div class="country-grid">
    <div class="country-card"><div class="country-flag">🇩🇪</div><div class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.germany') }}</div><div class="country-count">420 {{ \App\Helpers\TranslationHelper::translate('universities.universities') }} · 3,200 {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</div></div>
    <div class="country-card"><div class="country-flag">🇫🇷</div><div class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.france') }}</div><div class="country-count">360 {{ \App\Helpers\TranslationHelper::translate('universities.universities') }} · 2,800 {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</div></div>
    <div class="country-card"><div class="country-flag">🇬🇧</div><div class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.uk') }}</div><div class="country-count">310 {{ \App\Helpers\TranslationHelper::translate('universities.universities') }} · 2,100 {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</div></div>
    <div class="country-card"><div class="country-flag">🇳🇱</div><div class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.netherlands') }}</div><div class="country-count">80 {{ \App\Helpers\TranslationHelper::translate('universities.universities') }} · 900 {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</div></div>
    <div class="country-card"><div class="country-flag">🇸🇪</div><div class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.sweden') }}</div><div class="country-count">90 {{ \App\Helpers\TranslationHelper::translate('universities.universities') }} · 750 {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</div></div>
    <div class="country-card"><div class="country-flag">🇮🇹</div><div class="country-name">{{ \App\Helpers\TranslationHelper::translate('countries.italy') }}</div><div class="country-count">240 {{ \App\Helpers\TranslationHelper::translate('universities.universities') }} · 1,400 {{ \App\Helpers\TranslationHelper::translate('scholarships.scholarships') }}</div></div>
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
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible') });
}, { threshold: 0.1 });
document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

document.querySelectorAll('.heart-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    this.textContent = this.textContent === '♡' ? '❤️' : '♡';
  });
});
</script>
</body>
</html>
@endsection
