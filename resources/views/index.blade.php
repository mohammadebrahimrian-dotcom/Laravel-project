
@extends('layouts.app')

@section('title', __('public.title'))

@push('styles')
<style>
*{margin:0;padding:0;box-sizing:border-box}

:root{
--primary-blue:#1e3a5f;
--secondary-blue:#2c2d82;
--accent-blue:#3182ce;
--light-blue:#ebf8ff;
--white:#fff;
--light-gray:#f7fafc;
--medium-gray:#e2e8f0;
--dark-gray:#4a5568;
--text-dark:#2d3748;
--success-green:#48bb78;
--warning-orange:#ed8936;
--danger-red:#f56565;
--spacing-xs:.5rem;
--spacing-sm:1rem;
--spacing-md:1.5rem;
--spacing-lg:2rem;
--spacing-xl:3rem;
--radius-sm:4px;
--radius-md:8px;
--radius-lg:12px;
--radius-xl:20px;
--shadow-sm:0 1px 3px rgba(0,0,0,.1);
--shadow-md:0 4px 6px rgba(0,0,0,.1);
--shadow-lg:0 10px 25px rgba(0,0,0,.15);
--transition:all .3s ease
}

html{scroll-behavior:smooth}

body{
font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
line-height:1.6;
color:var(--text-dark);
background:var(--light-gray);
font-size:18px
}

.container{
max-width:1200px;
margin:0 auto;
padding:0 var(--spacing-md)
}

/* Hero Section */
.hero{
background:linear-gradient(135deg,var(--primary-blue),var(--secondary-blue));
color:var(--white);
padding:var(--spacing-xl) 0;
text-align:center;
position:relative;
overflow:hidden
}

.hero::before{
content:'';
position:absolute;
top:0;left:0;right:0;bottom:0;
background:url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/></svg>');
background-size:100px 100px;
opacity:.3
}

.hero-content{
position:relative;
z-index:1;
max-width:1200px;
margin:0 auto
}

.hero-layout{display:grid;grid-template-columns:minmax(0,.9fr) minmax(420px,1.1fr);gap:clamp(2rem,5vw,5rem);align-items:center;text-align:start}
.hero-copy{max-width:620px}
.hero-visual{margin:0;position:relative;border:1px solid rgba(255,255,255,.22);border-radius:var(--radius-xl);overflow:hidden;background:rgba(255,255,255,.08);box-shadow:0 24px 60px rgba(0,0,0,.25)}
.hero-visual img{display:block;width:100%;height:auto;aspect-ratio:16/9;object-fit:cover}

.hero h1{
font-size:2.5rem;
margin-bottom:var(--spacing-md);
line-height:1.3
}

.hero p{
font-size:1.2rem;
margin-bottom:var(--spacing-lg);
opacity:.9
}

.hero-illustration{
background:rgba(255,255,255,.1);
border-radius:var(--radius-xl);
padding:var(--spacing-xl);
margin-top:var(--spacing-lg);
display:flex;
justify-content:center;
align-items:center;
gap:var(--spacing-lg);
flex-wrap:wrap
}

.illustration-item{
display:flex;
flex-direction:column;
align-items:center;
gap:var(--spacing-xs);
padding:var(--spacing-md);
background:rgba(255,255,255,.1);
border-radius:var(--radius-lg);
min-width:120px
}

.illustration-icon{font-size:2.5rem}
.illustration-icon .awcc-icon{width:1em;height:1em}
.illustration-text{font-size:.9rem;font-weight:500}

/* Sections */
.features,.customers-section,.simcards-section,.billing-section,
.modules-section,.objectives-section,.demo-section,
.testimonials-section,.faq-section{
padding:var(--spacing-xl) 0
}

.features,.simcards-section,.modules-section,.testimonials-section{
background:var(--white)
}

.customers-section,.billing-section,.demo-section,.faq-section{
background:var(--light-gray)
}

.section-title{
text-align:center;
margin-bottom:var(--spacing-xl)
}

.section-title h2{
font-size:2.5rem;
color:var(--primary-blue);
margin-bottom:var(--spacing-xs)
}

.section-title p{
color:var(--dark-gray);
font-size:1.3rem
}

/* Grids */
.features-grid,.customers-grid,.simcards-grid,.billing-grid,
.modules-grid,.objectives-grid,.demo-grid,.testimonials-grid{
display:grid;
gap:var(--spacing-md)
}

.features-grid,.billing-grid,.objectives-grid,.demo-grid,.testimonials-grid{
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:var(--spacing-lg)
}

.customers-grid{grid-template-columns:repeat(auto-fit,minmax(280px,1fr))}
.simcards-grid{grid-template-columns:repeat(auto-fit,minmax(250px,1fr))}
.modules-grid{grid-template-columns:repeat(auto-fit,minmax(180px,1fr))}

/* Cards */
.feature-card,.customer-card,.billing-card,.module-card,
.demo-box,.testimonial-card,.contact-card,.feature-detail{
background:var(--white);
padding:var(--spacing-md);
border-radius:var(--radius-lg);
box-shadow:var(--shadow-sm);
transition:var(--transition)
}

.feature-card{
background:var(--light-gray);
padding:var(--spacing-lg);
text-align:center;
border:2px solid transparent
}

.feature-card:hover,.demo-box:hover,.contact-card:hover,.feature-detail:hover{
transform:translateY(-5px);
box-shadow:var(--shadow-lg)
}

.feature-card:hover{border-color:var(--accent-blue)}

.customer-card{border-left:4px solid var(--accent-blue)}

.customer-card:hover,.billing-card:hover{
transform:translateY(-3px);
box-shadow:var(--shadow-md)
}

.simcard{
background:linear-gradient(135deg,var(--primary-blue),var(--secondary-blue));
color:var(--white);
padding:var(--spacing-md);
border-radius:var(--radius-lg);
position:relative;
overflow:hidden;
transition:var(--transition)
}

.simcard:hover{
transform:scale(1.02);
box-shadow:var(--shadow-lg)
}

.simcard::before{
content:'';
position:absolute;
top:-20px;
right:-20px;
width:80px;
height:80px;
background:rgba(255,255,255,.1);
border-radius:50%
}

/* Card Headers */
.simcard-header,.customer-header,.billing-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:var(--spacing-sm)
}

.billing-header{
margin-bottom:var(--spacing-md);
padding-bottom:var(--spacing-sm);
border-bottom:2px solid var(--medium-gray)
}

/* Icons */
.feature-icon,.module-icon,.contact-icon,.feature-detail-icon{
font-size:2.5rem;
margin-bottom:var(--spacing-sm)
}

.feature-detail-icon{font-size:3rem}

/* Headings and Text */
.feature-card h3,.module-card h3,.contact-card h3,.feature-detail h3{
color:var(--primary-blue);
margin-bottom:var(--spacing-xs)
}

.feature-card h3{font-size:1.3rem}
.module-card h3{font-size:1rem}

.feature-detail h3{
font-size:1.3rem;
margin-bottom:var(--spacing-sm)
}

.feature-card p,.contact-card p,.feature-detail p{
color:var(--dark-gray)
}

.feature-card p{font-size:.95rem}
.feature-detail p{margin-bottom:var(--spacing-sm)}

/* Customer Information */
.customer-name,.billing-customer{
font-size:1.4rem;
font-weight:600;
color:var(--primary-blue)
}

.customer-status,.billing-status,.simcard-status{
padding:4px 12px;
border-radius:var(--radius-xl);
font-size:1rem;
font-weight:600
}

.simcard-status{
padding:4px 10px;
font-size:.75rem
}

.status-active,.billing-status.paid{
background:#c6f6d5;
color:#22543d
}

.status-blocked,.billing-status.overdue{
background:#fed7d7;
color:#742a2a
}

.billing-status.pending{
background:#feebc8;
color:#744210
}

.simcard-status.active{background:var(--success-green)}
.simcard-status.inactive{background:var(--danger-red)}

.customer-info{
display:flex;
flex-direction:column;
gap:var(--spacing-xs)
}

.customer-info-item{
display:flex;
align-items:center;
gap:var(--spacing-xs);
color:var(--dark-gray);
font-size:1.1rem
}

.customer-info-item span:first-child{
font-weight:600;
color:var(--text-dark)
}

/* SIM Cards */
.simcard-icon{font-size:2rem}

.simcard-number{
font-size:1.1rem;
font-weight:600;
margin-bottom:var(--spacing-xs);
letter-spacing:1px
}

.simcard-owner{font-size:.9rem;opacity:.9}

/* Billing */
.billing-details{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:var(--spacing-sm)
}

.billing-item{
display:flex;
flex-direction:column;
gap:4px
}

.billing-label{
font-size:.85rem;
color:var(--dark-gray)
}

.billing-value{
font-size:1.1rem;
font-weight:600;
color:var(--text-dark)
}

.billing-value.amount{color:var(--primary-blue)}
.billing-value.balance{color:var(--success-green)}

/* Modules */
.module-card{
background:linear-gradient(135deg,var(--light-blue),var(--white));
border:2px solid var(--medium-gray);
text-align:center
}

.module-card:hover{
transform:translateY(-5px);
border-color:var(--accent-blue);
box-shadow:var(--shadow-md)
}

/* Objectives */
.objectives-section{
background:linear-gradient(135deg,var(--primary-blue),var(--secondary-blue));
color:var(--white)
}

.objective-card{
background:rgba(255,255,255,.1);
padding:var(--spacing-lg);
border-radius:var(--radius-lg);
backdrop-filter:blur(10px)
}

.objective-icon{
font-size:2.5rem;
margin-bottom:var(--spacing-sm)
}

.objective-card h3{
margin-bottom:var(--spacing-xs);
font-size:1.3rem
}

.objective-card p{
opacity:.9;
font-size:.95rem
}

/* Demo */
.demo-grid{margin-bottom:var(--spacing-lg)}

.demo-preview{
height:200px;
background:linear-gradient(135deg,var(--primary-blue),var(--secondary-blue));
display:flex;
align-items:center;
justify-content:center;
color:var(--white);
font-size:3rem
}

.demo-content{padding:var(--spacing-md)}

.demo-content h3{
color:var(--primary-blue);
margin-bottom:var(--spacing-xs)
}

.demo-content p{
color:var(--dark-gray);
font-size:.9rem
}

.demo-button{text-align:center}

/* Testimonials */
.testimonial-card{
background:var(--light-gray);
padding:var(--spacing-lg);
position:relative
}

.testimonial-card::before{
content:'"';
position:absolute;
top:10px;
left:20px;
font-size:4rem;
color:var(--accent-blue);
opacity:.3;
font-family:Georgia,serif
}

.testimonial-text{
font-style:italic;
color:var(--dark-gray);
margin-bottom:var(--spacing-md);
position:relative;
z-index:1
}

.testimonial-author{
display:flex;
align-items:center;
gap:var(--spacing-sm)
}

.author-avatar{
width:50px;
height:50px;
background:linear-gradient(135deg,var(--primary-blue),var(--secondary-blue));
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
color:var(--white);
font-size:1.5rem
}

.author-info h4{
color:var(--primary-blue);
font-size:1rem
}

.author-info p{
color:var(--dark-gray);
font-size:.85rem
}

/* FAQ */
.faq-list{max-width:800px;margin:0 auto}

.faq-item{
background:var(--white);
margin-bottom:var(--spacing-sm);
border-radius:var(--radius-md);
overflow:hidden;
box-shadow:var(--shadow-sm)
}

.faq-question{
padding:var(--spacing-md);
font-weight:600;
color:var(--primary-blue);
display:flex;
justify-content:space-between;
align-items:center;
cursor:pointer
}

.faq-question::after{
content:'+';
font-size:1.5rem;
color:var(--accent-blue)
}

.faq-answer{
padding:0 var(--spacing-md) var(--spacing-md);
color:var(--dark-gray);
line-height:1.7
}

/* Responsive */
@media(max-width:992px){
.hero-layout{grid-template-columns:1fr;text-align:center}
.hero-copy{margin-inline:auto}
.hero-visual{max-width:720px;margin-inline:auto}
.hero h1{font-size:2rem}
.hero p{font-size:1rem}
.section-title h2{font-size:1.75rem}
.features-grid,.customers-grid,.simcards-grid,.billing-grid,
.modules-grid,.objectives-grid,.demo-grid,.testimonials-grid{
grid-template-columns:repeat(auto-fit,minmax(250px,1fr))
}
}

@media(max-width:768px){
.hero{padding:var(--spacing-lg) 0}
.hero h1{font-size:1.75rem}
.hero-illustration{flex-direction:column}
.illustration-item{width:100%}
.features,.customers-section,.simcards-section,.billing-section,
.modules-section,.objectives-section,.demo-section,
.testimonials-section,.faq-section{
padding:var(--spacing-lg) 0
}
.section-title h2{font-size:1.5rem}
.features-grid,.customers-grid,.simcards-grid,.billing-grid,
.modules-grid,.objectives-grid,.demo-grid,.testimonials-grid{
grid-template-columns:1fr
}
.billing-details{grid-template-columns:1fr}
}

@media(max-width:480px){
.container{padding:0 var(--spacing-sm)}
.hero h1{font-size:1.5rem}
.feature-card,.customer-card,.billing-card,.contact-card,.feature-detail{
padding:var(--spacing-sm)
}
.customer-header,.billing-header{
flex-direction:column;
align-items:flex-start;
gap:var(--spacing-xs)
}
}

.text-center{text-align:center}
.text-left{text-align:left}
.text-right{text-align:right}
.mt-sm{margin-top:var(--spacing-sm)}
.mt-md{margin-top:var(--spacing-md)}
.mt-lg{margin-top:var(--spacing-lg)}
.mb-sm{margin-bottom:var(--spacing-sm)}
.mb-md{margin-bottom:var(--spacing-md)}
.mb-lg{margin-bottom:var(--spacing-lg)}
.hidden{display:none}
.visible{display:block}
.section-title-white h2{color:var(--white)}
.section-title-white p{color:rgba(255,255,255,.9)}
</style>
@endpush

@section('content')

<section class="hero">
<div class="container hero-content">
<div class="hero-layout">
<div class="hero-copy">
<h1>{{ __('public.hero_title') }}</h1>
<p>{{ __('public.hero_description') }}</p>
<div class="hero-illustration">
<div class="illustration-item"><span class="illustration-icon"><x-icon name="users" /></span><span class="illustration-text">{{ __('ui.customers') }}</span></div>
<div class="illustration-item"><span class="illustration-icon"><x-icon name="sim-card" /></span><span class="illustration-text">{{ __('ui.sim_cards') }}</span></div>
<div class="illustration-item"><span class="illustration-icon"><x-icon name="phone" /></span><span class="illustration-text">{{ __('public.applications') }}</span></div>
<div class="illustration-item"><span class="illustration-icon"><x-icon name="message-square" /></span><span class="illustration-text">{{ __('ui.contact_messages') }}</span></div>
<div class="illustration-item"><span class="illustration-icon"><x-icon name="globe" /></span><span class="illustration-text">{{ __('public.internet') }}</span></div>
<div class="illustration-item"><span class="illustration-icon"><x-icon name="receipt" /></span><span class="illustration-text">{{ __('public.bills') }}</span></div>
</div>
</div>
<figure class="hero-visual">
<img src="{{ asset('images/awcc-telecom-hero.webp') }}" width="1600" height="900" alt="{{ __('public.hero_title') }}" fetchpriority="high">
</figure>
</div>
</div>
</section>

<section class="features">
<div class="container">
<div class="section-title">
<h2>{{ __('public.core_features') }}</h2>
<p>{{ __('public.core_features_description') }}</p>
</div>
<div class="features-grid">
<div class="feature-card"><div class="feature-icon"><x-icon name="users" /></div><h3>{{ __('public.customer_management') }}</h3><p>{{ __('public.customer_management_description') }}</p></div>
<div class="feature-card"><div class="feature-icon"><x-icon name="sim-card" /></div><h3>{{ __('public.sim_management') }}</h3><p>{{ __('public.sim_management_description') }}</p></div>
<div class="feature-card"><div class="feature-icon"><x-icon name="activity" /></div><h3>{{ __('public.request_tracking') }}</h3><p>{{ __('public.request_tracking_description') }}</p></div>
<div class="feature-card"><div class="feature-icon"><x-icon name="mail" /></div><h3>{{ __('public.message_management') }}</h3><p>{{ __('public.message_management_description') }}</p></div>
<div class="feature-card"><div class="feature-icon"><x-icon name="globe" /></div><h3>{{ __('public.data_packages') }}</h3><p>{{ __('public.data_packages_description') }}</p></div>
<div class="feature-card"><div class="feature-icon"><x-icon name="circle-dollar-sign" /></div><h3>{{ __('public.billing_system') }}</h3><p>{{ __('public.billing_system_description') }}</p></div>
</div>
</div>
</section>

<section class="customers-section">
<div class="container">
<div class="section-title">
<h2>{{ __('public.recent_customers') }}</h2>
<p>{{ __('public.customer_list') }}</p>
</div>
<div class="customers-grid">
<div class="customer-card">
<div class="customer-header"><span class="customer-name">{{ __('ui.customer') }} 1</span><span class="customer-status status-active">{{ __('public.active') }}</span></div>
<div class="customer-info">
<div class="customer-info-item"><span>{{ __('public.phone_label') }}</span><span>0700••••56</span></div>
<div class="customer-info-item"><span>{{ __('public.balance_label') }}</span><span>1,500 افغانی</span></div>
</div>
</div>
<div class="customer-card">
<div class="customer-header"><span class="customer-name">{{ __('ui.customer') }} 2</span><span class="customer-status status-active">{{ __('public.active') }}</span></div>
<div class="customer-info">
<div class="customer-info-item"><span>{{ __('public.phone_label') }}</span><span>0700••••67</span></div>
<div class="customer-info-item"><span>{{ __('public.balance_label') }}</span><span>2,300 افغانی</span></div>
</div>
</div>
<div class="customer-card">
<div class="customer-header"><span class="customer-name">{{ __('ui.customer') }} 3</span><span class="customer-status status-blocked">{{ __('public.blocked') }}</span></div>
<div class="customer-info">
<div class="customer-info-item"><span>{{ __('public.phone_label') }}</span><span>0700••••78</span></div>
<div class="customer-info-item"><span>{{ __('public.balance_label') }}</span><span>0 افغانی</span></div>
</div>
</div>
</div>
</div>
</section>

<section class="simcards-section">
<div class="container">
<div class="section-title">
<h2>{{ __('public.sim_cards_title') }}</h2>
<p>{{ __('public.sim_cards_description') }}</p>
</div>
<div class="simcards-grid">
<div class="simcard"><div class="simcard-header"><span class="simcard-icon"><x-icon name="sim-card" /></span><span class="simcard-status active">{{ __('public.active') }}</span></div><div class="simcard-number">0700••••56</div><div class="simcard-owner">{{ __('ui.customer') }} 1</div></div>
<div class="simcard"><div class="simcard-header"><span class="simcard-icon"><x-icon name="sim-card" /></span><span class="simcard-status active">{{ __('public.active') }}</span></div><div class="simcard-number">0700••••67</div><div class="simcard-owner">{{ __('ui.customer') }} 2</div></div>
<div class="simcard"><div class="simcard-header"><span class="simcard-icon"><x-icon name="sim-card" /></span><span class="simcard-status inactive">{{ __('public.inactive') }}</span></div><div class="simcard-number">0700••••78</div><div class="simcard-owner">{{ __('ui.customer') }} 3</div></div>
<div class="simcard"><div class="simcard-header"><span class="simcard-icon"><x-icon name="sim-card" /></span><span class="simcard-status active">{{ __('public.active') }}</span></div><div class="simcard-number">0700••••89</div><div class="simcard-owner">{{ __('ui.customer') }} 4</div></div>
<div class="simcard"><div class="simcard-header"><span class="simcard-icon"><x-icon name="sim-card" /></span><span class="simcard-status active">{{ __('public.active') }}</span></div><div class="simcard-number">0700••••90</div><div class="simcard-owner">{{ __('ui.customer') }} 5</div></div>
<div class="simcard"><div class="simcard-header"><span class="simcard-icon"><x-icon name="sim-card" /></span><span class="simcard-status inactive">{{ __('public.inactive') }}</span></div><div class="simcard-number">0700••••01</div><div class="simcard-owner">{{ __('ui.customer') }} 6</div></div>
<div class="simcard"><div class="simcard-header"><span class="simcard-icon"><x-icon name="sim-card" /></span><span class="simcard-status active">{{ __('public.active') }}</span></div><div class="simcard-number">0700••••90</div><div class="simcard-owner">{{ __('ui.customer') }} 7</div></div>
<div class="simcard"><div class="simcard-header"><span class="simcard-icon"><x-icon name="sim-card" /></span><span class="simcard-status inactive">{{ __('public.inactive') }}</span></div><div class="simcard-number">0700••••01</div><div class="simcard-owner">{{ __('ui.customer') }} 8</div></div>
</div>
</div>
</section>

<section class="billing-section">
<div class="container">
<div class="section-title">
<h2>{{ __('public.billing_information') }}</h2>
<p>{{ __('public.customer_invoices') }}</p>
</div>
<div class="billing-grid">
<div class="billing-card">
<div class="billing-header"><span class="billing-customer">{{ __('ui.customer') }} 1</span><span class="billing-status paid">{{ __('public.paid') }}</span></div>
<div class="billing-details">
<div class="billing-item"><span class="billing-label">{{ __('public.amount_due') }}</span><span class="billing-value amount">1,500 افغانی</span></div>
<div class="billing-item"><span class="billing-label">{{ __('public.balance') }}</span><span class="billing-value balance">0 افغانی</span></div>
</div>
</div>
<div class="billing-card">
<div class="billing-header"><span class="billing-customer">{{ __('ui.customer') }} 2</span><span class="billing-status pending">{{ __('public.pending') }}</span></div>
<div class="billing-details">
<div class="billing-item"><span class="billing-label">{{ __('public.amount_due') }}</span><span class="billing-value amount">2,300 افغانی</span></div>
<div class="billing-item"><span class="billing-label">{{ __('public.balance') }}</span><span class="billing-value balance">2,300 افغانی</span></div>
</div>
</div>
<div class="billing-card">
<div class="billing-header"><span class="billing-customer">{{ __('ui.customer') }} 3</span><span class="billing-status overdue">{{ __('public.overdue') }}</span></div>
<div class="billing-details">
<div class="billing-item"><span class="billing-label">{{ __('public.amount_due') }}</span><span class="billing-value amount">500 افغانی</span></div>
<div class="billing-item"><span class="billing-label">{{ __('public.balance') }}</span><span class="billing-value balance">500 افغانی</span></div>
</div>
</div>
</div>
</div>
</section>

<section class="modules-section">
<div class="container">
<div class="section-title">
<h2>{{ __('public.system_modules') }}</h2>
<p>{{ __('public.main_system_parts') }}</p>
</div>
<div class="modules-grid">
<div class="module-card"><div class="module-icon"><x-icon name="users" /></div><h3>{{ __('public.customer_module') }}</h3></div>
<div class="module-card"><div class="module-icon"><x-icon name="sim-card" /></div><h3>{{ __('public.sim_module') }}</h3></div>
<div class="module-card"><div class="module-icon"><x-icon name="phone" /></div><h3>{{ __('public.voice_module') }}</h3></div>
<div class="module-card"><div class="module-icon"><x-icon name="mail" /></div><h3>{{ __('public.message_module') }}</h3></div>
<div class="module-card"><div class="module-icon"><x-icon name="globe" /></div><h3>{{ __('public.data_module') }}</h3></div>
<div class="module-card"><div class="module-icon"><x-icon name="receipt" /></div><h3>{{ __('public.billing_module') }}</h3></div>
</div>
</div>
</section>

<section class="objectives-section">
<div class="container">
<div class="section-title section-title-white">
<h2>{{ __('public.system_objectives') }}</h2>
<p>{{ __('public.our_objectives') }}</p>
</div>
<div class="objectives-grid">
<div class="objective-card"><div class="objective-icon"><x-icon name="monitor" /></div><h3>{{ __('public.service_automation') }}</h3><p>{{ __('public.service_automation_description') }}</p></div>
<div class="objective-card"><div class="objective-icon"><x-icon name="user-check" /></div><h3>{{ __('public.customer_experience') }}</h3><p>{{ __('public.customer_experience_description') }}</p></div>
<div class="objective-card"><div class="objective-icon"><x-icon name="chart-column" /></div><h3>{{ __('public.reporting_monitoring') }}</h3><p>{{ __('public.reporting_monitoring_description') }}</p></div>
</div>
</div>
</section>

<section class="demo-section">
<div class="container">
<div class="section-title">
<h2>{{ __('public.system_preview') }}</h2>
<p>{{ __('public.preview_description') }}</p>
</div>
<div class="demo-grid">
<div class="demo-box"><div class="demo-preview"><x-icon name="user" /></div><div class="demo-content"><h3>{{ __('public.customer_profile') }}</h3><p>{{ __('public.customer_profile_description') }}</p></div></div>
<div class="demo-box"><div class="demo-preview"><x-icon name="layout-dashboard" /></div><div class="demo-content"><h3>{{ __('public.admin_dashboard') }}</h3><p>{{ __('public.admin_dashboard_description') }}</p></div></div>
<div class="demo-box"><div class="demo-preview"><x-icon name="receipt" /></div><div class="demo-content"><h3>{{ __('public.billing_system') }}</h3><p>{{ __('public.billing_preview_description') }}</p></div></div>
</div>
<div class="demo-button"><a href="{{ url('/features') }}" class="btn btn-primary">{{ __('public.view_features') }}</a></div>
</div>
</section>

<section class="testimonials-section">
<div class="container">
<div class="section-title">
<h2>{{ __('public.customer_reviews') }}</h2>
<p>{{ __('public.customer_experiences') }}</p>
</div>
<div class="testimonials-grid">
<div class="testimonial-card">
<p class="testimonial-text">{{ __('public.testimonial_one') }}</p>
<div class="testimonial-author"><div class="author-avatar"><x-icon name="user" /></div><div class="author-info"><h4>{{ __('ui.customer') }} 1</h4><p>{{ __('public.customer_role') }}</p></div></div>
</div>
<div class="testimonial-card">
<p class="testimonial-text">{{ __('public.testimonial_two') }}</p>
<div class="testimonial-author"><div class="author-avatar"><x-icon name="user" /></div><div class="author-info"><h4>{{ __('ui.customer') }} 2</h4><p>{{ __('public.customer_role') }}</p></div></div>
</div>
<div class="testimonial-card">
<p class="testimonial-text">{{ __('public.testimonial_three') }}</p>
<div class="testimonial-author"><div class="author-avatar"><x-icon name="user" /></div><div class="author-info"><h4>{{ __('ui.customer') }} 3</h4><p>{{ __('public.company_manager') }}</p></div></div>
</div>
</div>
</div>
</section>

<section class="faq-section">
<div class="container">
<div class="section-title">
<h2>{{ __('public.faq_title') }}</h2>
<p>{{ __('public.faq_description') }}</p>
</div>
<div class="faq-list">
<div class="faq-item"><div class="faq-question">{{ __('public.faq_security_question') }}</div><div class="faq-answer">{{ __('public.faq_security_answer') }}</div></div>
<div class="faq-item"><div class="faq-question">{{ __('public.faq_subscription_question') }}</div><div class="faq-answer">{{ __('public.faq_subscription_answer') }}</div></div>
<div class="faq-item"><div class="faq-question">{{ __('public.faq_reliability_question') }}</div><div class="faq-answer">{{ __('public.faq_reliability_answer') }}</div></div>
</div>
</div>
</section>

@endsection
