<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>সোনার প্রাসাদ জুয়েলার্স | Sonar Prasad Jewellers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&family=Noto+Sans+Bengali:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Hind Siliguri', sans-serif; background-color: #0a0a0a; color: #fff; overflow-x: hidden; }
        .text-gold { color: #D4AF37 !important; }
        .bg-gold { background-color: #C9A227 !important; color: #000; }
        .btn-gold { background-color: #D4AF37; color: #000; font-weight: 700; border: 2px solid #D4AF37; transition: all 0.3s; }
        .btn-gold:hover { background-color: transparent; color: #D4AF37; }
        .btn-outline-gold { border: 2px solid #D4AF37; color: #D4AF37; font-weight: 700; transition: all 0.3s; }
        .btn-outline-gold:hover { background-color: #D4AF37; color: #000; }
        .navbar-brand { font-family: 'Noto Sans Bengali', sans-serif; font-size: 2.2rem; font-weight: 700; color: #D4AF37 !important; letter-spacing: 1px; }
        .nav-link { font-size: 1.1rem; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s; }
        .nav-link:hover { color: #D4AF37 !important; }
        .top-bar { background: #111; padding: 8px 0; border-bottom: 1px solid #333; font-size: 0.95rem; }
        .ticker-text { margin: 0; padding: 5px 0; }
        @keyframes superZoom { 0% { transform: scale(1.05) rotate(0deg); } 100% { transform: scale(1.2) rotate(1deg); } }
        @keyframes textReveal { 0% { opacity: 0; transform: translateY(60px) scale(0.9); filter: blur(15px); } 100% { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); } }
        .carousel-item { height: 90vh; min-height: 600px; overflow: hidden; position: relative; background-color: #000; }
        .carousel-bg { position: absolute; top: -10%; left: -10%; width: 120%; height: 120%; background: no-repeat center center; background-size: cover; transition: opacity 0.8s ease-in-out; }
        .carousel-item.active .carousel-bg { animation: superZoom 25s ease-out forwards; }
        .carousel-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle at center, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.85) 100%); z-index: 1; }
        .carousel-caption { bottom: 25%; z-index: 2; width: 80%; left: 10%; text-align: center; }
        .carousel-caption h1, .carousel-caption p, .carousel-caption a { opacity: 0; }
        .carousel-item.active .carousel-caption h1 { font-family: 'Noto Sans Bengali', sans-serif; font-size: 4.8rem; font-weight: 700; text-shadow: 2px 5px 15px rgba(0,0,0,0.9); animation: textReveal 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.4s; }
        .carousel-item.active .carousel-caption p { font-size: 1.8rem; text-shadow: 1px 3px 10px rgba(0,0,0,0.9); animation: textReveal 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.7s; color: #f8f9fa; }
        .carousel-item.active .carousel-caption a { animation: textReveal 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards 1s; }
        .section-title { font-family: 'Noto Sans Bengali', sans-serif; font-size: 2.5rem; font-weight: 700; margin-bottom: 2rem; position: relative; display: inline-block; }
        .section-title::after { content: ''; position: absolute; left: 50%; bottom: -15px; transform: translateX(-50%); width: 80px; height: 3px; background-color: #D4AF37; }
        .collection-card { background: #111; border: 1px solid #222; border-radius: 0; transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1); overflow: hidden; height: 100%; }
        .collection-card:hover { transform: translateY(-15px); box-shadow: 0 25px 50px rgba(212, 175, 55, 0.15); border-color: #D4AF37; z-index: 2; position: relative; }
        .collection-img-wrap { height: 300px; overflow: hidden; position: relative; }
        .collection-img-wrap::after { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.5)); transition: opacity 0.6s; opacity: 1; }
        .collection-card:hover .collection-img-wrap::after { opacity: 0; }
        .collection-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s cubic-bezier(0.16, 1, 0.3, 1); }
        .collection-card:hover .collection-img-wrap img { transform: scale(1.2); }
        .collection-body { padding: 30px 20px; text-align: center; }
        .feature-box { padding: 40px 20px; text-align: center; border: 1px solid #333; height: 100%; transition: all 0.4s; background: linear-gradient(145deg, #151515, #0a0a0a); }
        .feature-box:hover { border-color: #D4AF37; transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .feature-icon { font-size: 3.5rem; color: #D4AF37; margin-bottom: 25px; filter: drop-shadow(0 0 10px rgba(212,175,55,0.3)); }
        footer { background-color: #050505; border-top: 2px solid #D4AF37; padding-top: 60px; }
        .footer-heading { font-family: 'Noto Sans Bengali', sans-serif; color: #D4AF37; font-weight: 700; font-size: 1.5rem; margin-bottom: 1.5rem; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: 10px; }
        .footer-links a { color: #ccc; text-decoration: none; transition: all 0.3s; }
        .footer-links a:hover { color: #D4AF37; padding-left: 8px; letter-spacing: 0.5px; }
        .bottom-bar { background-color: #000; padding: 20px 0; margin-top: 40px; border-top: 1px solid #222; }
    </style>
</head>
<body>
    <div class="top-bar d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <marquee class="text-gold ticker-text fw-bold">
                        আজকের স্বর্ণের বাজার দর (প্রতি গ্রাম): ২২ ক্যারেট - ৳<?= number_format($goldRate['carat_22_per_gram'] ?? 0, 2) ?> | ২১ ক্যারেট - ৳<?= number_format($goldRate['carat_21_per_gram'] ?? 0, 2) ?> | ১৮ ক্যারেট - ৳<?= number_format($goldRate['carat_18_per_gram'] ?? 0, 2) ?>
                    </marquee>
                </div>
                <div class="col-md-4 text-end text-light">
                    <span>হেল্পলাইন: ০১৭০০-০০০০০০</span>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-black sticky-top border-bottom border-warning">
        <div class="container">
            <a class="navbar-brand" href="/gold">সোনার প্রাসাদ</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item mx-2"><a class="nav-link text-white" href="#">হোম</a></li>
                    <li class="nav-item mx-2"><a class="nav-link text-white" href="#collections">কালেকশন</a></li>
                    <li class="nav-item mx-2"><a class="nav-link text-white" href="#services">সেবাসমূহ</a></li>
                    <li class="nav-item mx-2"><a class="nav-link text-white" href="#about">আমাদের সম্পর্কে</a></li>
                    <li class="nav-item ms-lg-4 mt-3 mt-lg-0">
                        <a class="btn btn-outline-gold px-4 py-2" href="/gold/admin">এডমিন লগইন</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div id="heroCarousel" class="carousel slide carousel-fade shadow-lg" data-bs-ride="carousel" data-bs-pause="false" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="5"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="6"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="carousel-bg" style="background-image: url('https://images.unsplash.com/photo-1599643478514-4a4e09b5af90?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="carousel-overlay"></div>
                <div class="carousel-caption">
                    <h1 class="text-gold mb-3">ঐতিহ্য ও আভিজাত্যের ছোঁয়া</h1>
                    <p class="mb-4">বিবাহ, উৎসব বা বিনিয়োগের জন্য সেরা মানের খাঁটি স্বর্ণের সমাহার।</p>
                    <a href="#collections" class="btn btn-gold btn-lg px-5 py-3 shadow-lg">গহনা দেখুন</a>
                </div>
            </div>
            <div class="carousel-item">
                <div class="carousel-bg" style="background-image: url('https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="carousel-overlay"></div>
                <div class="carousel-caption">
                    <h1 class="text-gold mb-3">এক্সক্লুসিভ ব্রাইডাল কালেকশন</h1>
                    <p class="mb-4">জীবনের বিশেষ দিনটিকে আরও রাঙিয়ে তুলতে আমাদের বিশেষ আয়োজন।</p>
                    <a href="#collections" class="btn btn-outline-gold btn-lg px-5 py-3 text-white border-white">বিস্তারিত জানুন</a>
                </div>
            </div>
            <div class="carousel-item">
                <div class="carousel-bg" style="background-image: url('https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="carousel-overlay"></div>
                <div class="carousel-caption">
                    <h1 class="text-gold mb-3">নিরাপদ লকার সার্ভিস (KD/PD)</h1>
                    <p class="mb-4">আপনার মূল্যবান সম্পদের সর্বোচ্চ নিরাপত্তার নিশ্চয়তা দিচ্ছি আমরা।</p>
                    <a href="#services" class="btn btn-gold btn-lg px-5 py-3 shadow-lg">লকার বুক করুন</a>
                </div>
            </div>
            <div class="carousel-item">
                <div class="carousel-bg" style="background-image: url('https://images.unsplash.com/photo-1605100804763-247f67b2548e?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="carousel-overlay"></div>
                <div class="carousel-caption">
                    <h1 class="text-gold mb-3">রাজকীয় ডায়মন্ড রিং</h1>
                    <p class="mb-4">কনের সাজে আভিজাত্য ফুটিয়ে তুলতে নিখুঁত কারুকাজ।</p>
                    <a href="#collections" class="btn btn-gold btn-lg px-5 py-3 shadow-lg">কালেকশন দেখুন</a>
                </div>
            </div>
            <div class="carousel-item">
                <div class="carousel-bg" style="background-image: url('https://images.unsplash.com/photo-1515562141207-7a8efd38cd34?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="carousel-overlay"></div>
                <div class="carousel-caption">
                    <h1 class="text-gold mb-3">আধুনিক ডিজাইনের গহনা</h1>
                    <p class="mb-4">পরিশীলিত রুচির সাথে মানানসই ২২ ক্যারেট স্বর্ণের গহনা।</p>
                    <a href="#collections" class="btn btn-outline-gold btn-lg px-5 py-3 text-white border-white">অর্ডার করুন</a>
                </div>
            </div>
            <div class="carousel-item">
                <div class="carousel-bg" style="background-image: url('https://images.unsplash.com/photo-1589050080644-88981414e365?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="carousel-overlay"></div>
                <div class="carousel-caption">
                    <h1 class="text-gold mb-3">বিনিয়োগের সেরা মাধ্যম</h1>
                    <p class="mb-4">নির্ভেজাল স্বর্ণের বার এবং কয়েন সংগ্রহে রাখুন নিশ্চিন্তে।</p>
                    <a href="#services" class="btn btn-gold btn-lg px-5 py-3 shadow-lg">বিস্তারিত জানুন</a>
                </div>
            </div>
            <div class="carousel-item">
                <div class="carousel-bg" style="background-image: url('https://images.unsplash.com/photo-1599643477877-530eb83abc8e?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="carousel-overlay"></div>
                <div class="carousel-caption">
                    <h1 class="text-gold mb-3">কাস্টম অর্ডার ডিজাইন</h1>
                    <p class="mb-4">আপনার নিজস্ব ডিজাইনের গহনা তৈরি করে নিন আমাদের দক্ষ কারিগর দিয়ে।</p>
                    <a href="#footer" class="btn btn-outline-gold btn-lg px-5 py-3 text-white border-white">যোগাযোগ করুন</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" style="width: 3rem; height: 3rem;"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" style="width: 3rem; height: 3rem;"></span>
        </button>
    </div>
    <section id="collections" class="py-5 my-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title text-gold">আমাদের সেরা কালেকশন</h2>
                <p class="text-muted mt-3 fs-5">দেশি-বিদেশি কারিগরদের নিপুণ হাতের ছোঁয়ায় তৈরি ৯টি এক্সক্লুসিভ ক্যাটাগরি</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="collection-card">
                        <div class="collection-img-wrap">
                            <img src="https://images.unsplash.com/photo-1599643478514-4a4e09b5af90?auto=format&fit=crop&w=600&q=80" alt="Necklace">
                        </div>
                        <div class="collection-body">
                            <h4 class="text-gold fw-bold mb-2">নেকলেস কালেকশন</h4>
                            <p class="text-muted mb-4">২২ ও ২১ ক্যারেট স্বর্ণের আধুনিক ডিজাইন</p>
                            <a href="#" class="btn btn-outline-gold w-100">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="collection-card">
                        <div class="collection-img-wrap">
                            <img src="https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=600&q=80" alt="Rings">
                        </div>
                        <div class="collection-body">
                            <h4 class="text-gold fw-bold mb-2">আংটি কালেকশন</h4>
                            <p class="text-muted mb-4">দৈনন্দিন ব্যবহার ও স্পেশাল গিফটের জন্য</p>
                            <a href="#" class="btn btn-outline-gold w-100">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="collection-card">
                        <div class="collection-img-wrap">
                            <img src="https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80" alt="Gold Pieces">
                        </div>
                        <div class="collection-body">
                            <h4 class="text-gold fw-bold mb-2">সোনার চেইন</h4>
                            <p class="text-muted mb-4">হালকা ও ভারী ডিজাইনের অপূর্ব সমাহার</p>
                            <a href="#" class="btn btn-outline-gold w-100">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="collection-card">
                        <div class="collection-img-wrap">
                            <img src="https://images.unsplash.com/photo-1605100804763-247f67b2548e?auto=format&fit=crop&w=600&q=80" alt="Earrings">
                        </div>
                        <div class="collection-body">
                            <h4 class="text-gold fw-bold mb-2">কানের দুল</h4>
                            <p class="text-muted mb-4">ট্র্যাডিশনাল এবং মডার্ন ডিজাইনের মেলবন্ধন</p>
                            <a href="#" class="btn btn-outline-gold w-100">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="collection-card">
                        <div class="collection-img-wrap">
                            <img src="https://images.unsplash.com/photo-1515562141207-7a8efd38cd34?auto=format&fit=crop&w=600&q=80" alt="Diamond">
                        </div>
                        <div class="collection-body">
                            <h4 class="text-gold fw-bold mb-2">ডায়মন্ড কালেকশন</h4>
                            <p class="text-muted mb-4">আসল ডায়মন্ডের চমৎকার গহনা ও আংটি</p>
                            <a href="#" class="btn btn-outline-gold w-100">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="collection-card">
                        <div class="collection-img-wrap">
                            <img src="https://images.unsplash.com/photo-1573408301145-3f3640e7da3e?auto=format&fit=crop&w=600&q=80" alt="Bridal">
                        </div>
                        <div class="collection-body">
                            <h4 class="text-gold fw-bold mb-2">ব্রাইডাল সেট</h4>
                            <p class="text-muted mb-4">বিয়ের কনের জন্য সম্পূর্ণ এক্সক্লুসিভ প্যাকেজ</p>
                            <a href="#" class="btn btn-outline-gold w-100">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="collection-card">
                        <div class="collection-img-wrap">
                            <img src="https://images.unsplash.com/photo-1629224316810-9d8805b95e76?auto=format&fit=crop&w=600&q=80" alt="Bangles">
                        </div>
                        <div class="collection-body">
                            <h4 class="text-gold fw-bold mb-2">চুড়ি ও বালা</h4>
                            <p class="text-muted mb-4">ঐতিহ্যবাহী নকশার সোনার চুড়ি ও বালা</p>
                            <a href="#" class="btn btn-outline-gold w-100">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="collection-card">
                        <div class="collection-img-wrap">
                            <img src="https://images.unsplash.com/photo-1599643477877-530eb83abc8e?auto=format&fit=crop&w=600&q=80" alt="Pendant">
                        </div>
                        <div class="collection-body">
                            <h4 class="text-gold fw-bold mb-2">লকেট ও পেনডেন্ট</h4>
                            <p class="text-muted mb-4">প্রতিদিনের ব্যবহারের জন্য আকর্ষণীয় লকেট</p>
                            <a href="#" class="btn btn-outline-gold w-100">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="collection-card">
                        <div class="collection-img-wrap">
                            <img src="https://images.unsplash.com/photo-1589050080644-88981414e365?auto=format&fit=crop&w=600&q=80" alt="Gold Coins">
                        </div>
                        <div class="collection-body">
                            <h4 class="text-gold fw-bold mb-2">স্বর্ণের বার ও কয়েন</h4>
                            <p class="text-muted mb-4">নিরাপদ ভবিষ্যতের জন্য খাঁটি স্বর্ণে বিনিয়োগ</p>
                            <a href="#" class="btn btn-outline-gold w-100">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="services" class="py-5 bg-dark">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="section-title text-gold">কেন আমরা সেরা?</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box shadow">
                        <div class="feature-icon">💎</div>
                        <h4 class="text-gold fw-bold">১০০% খাঁটি স্বর্ণ</h4>
                        <p class="text-muted mt-3">আধুনিক মেশিনে পরীক্ষিত এবং হলমার্ক যুক্ত ২২, ২১ ও ১৮ ক্যারেটের গ্যারান্টি।</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box shadow">
                        <div class="feature-icon">🔐</div>
                        <h4 class="text-gold fw-bold">নিরাপদ লকার</h4>
                        <p class="text-muted mt-3">গ্রাহকদের সুবিধার জন্য আমাদের রয়েছে সিসিটিভি নিয়ন্ত্রিত অত্যাধুনিক লকার সার্ভিস।</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box shadow">
                        <div class="feature-icon">🤝</div>
                        <h4 class="text-gold fw-bold">আজীবন গ্যারান্টি</h4>
                        <p class="text-muted mt-3">স্বর্ণ পরিবর্তনের ক্ষেত্রে সর্বোচ্চ মূল্য এবং আজীবন সার্ভিসিং ওয়ারেন্টি।</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-5 my-4 position-relative" style="background-color: #050505; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('https://images.unsplash.com/photo-1515562141207-7a8efd38cd34?auto=format&fit=crop&w=1920&q=80') center/cover fixed; opacity: 0.25;"></div>
        <div class="container text-center py-5 position-relative" style="z-index: 2;">
            <h2 class="display-5 text-gold fw-bold mb-4">আপনার স্বপ্নের গহনা তৈরি করতে চান?</h2>
            <p class="lead text-light mb-5 w-75 mx-auto">আমাদের দক্ষ কারিগররা আপনার দেওয়া যেকোনো কাস্টম ডিজাইন নিখুঁতভাবে তৈরি করতে প্রস্তুত। আজই যোগাযোগ করুন।</p>
            <a href="#footer" class="btn btn-gold btn-lg px-5 py-3 shadow-lg">যোগাযোগ করুন</a>
        </div>
    </section>
    <footer id="footer">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <h3 class="navbar-brand mb-4 d-inline-block">সোনার প্রাসাদ</h3>
                    <p class="text-muted mt-3 pe-4">ঢাকার বুকে আপনার বিশ্বস্ত জুয়েলারী প্রতিষ্ঠান। সততা ও বিশ্বস্ততার সাথে আমরা দীর্ঘ বছর ধরে গ্রাহক সেবা দিয়ে আসছি।</p>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="footer-heading">প্রয়োজনীয় লিংক</h4>
                    <ul class="footer-links">
                        <li><a href="#">হোম পেজ</a></li>
                        <li><a href="#collections">নতুন কালেকশন</a></li>
                        <li><a href="#services">লকার সার্ভিস (KD/PD)</a></li>
                        <li><a href="#">আজকের স্বর্ণের দাম</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h4 class="footer-heading">যোগাযোগ</h4>
                    <ul class="footer-links text-muted">
                        <li class="mb-3"><strong class="text-gold">ঠিকানা:</strong> ১২২, নিউ মার্কেট সিটি কমপ্লেক্স, গ্রাউন্ড ফ্লোর, ঢাকা-১২০৫</li>
                        <li class="mb-3"><strong class="text-gold">মোবাইল:</strong> ০১৭০০-০০০০০০, ০১৮০০-০০০০০০</li>
                        <li class="mb-3"><strong class="text-gold">ইমেইল:</strong> info@sonarprasad.com</li>
                        <li class="mb-3"><strong class="text-gold">সময়সূচী:</strong> সকাল ১০:০০ - রাত ৮:০০ (মঙ্গলবার বন্ধ)</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="bottom-bar">
            <div class="container text-center text-muted">
                <p class="mb-0">&copy; <?= date('Y') ?> সোনার প্রাসাদ জুয়েলার্স। সর্বস্বত্ব সংরক্ষিত। | ডেভেলপমেন্ট: Ashik</p>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>