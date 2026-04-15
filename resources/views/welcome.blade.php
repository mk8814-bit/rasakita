@extends('layouts.app')
@section('title', 'Selamat Datang di RasaKita')

@php
    // Get random menus for dynamic display or use fallback images if no menu exists
    $heroMenu = \App\Models\Menu::inRandomOrder()->first();
    $heroImg = $heroMenu && $heroMenu->image ? (Str::startsWith($heroMenu->image, 'http') ? $heroMenu->image : asset('storage/' . $heroMenu->image)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80';
    
    $makanan = \App\Models\Menu::whereHas('category', function($q) { $q->where('name', 'Makanan'); })->inRandomOrder()->first();
    $minuman = \App\Models\Menu::whereHas('category', function($q) { $q->where('name', 'Minuman'); })->inRandomOrder()->first();
    $snack = \App\Models\Menu::whereHas('category', function($q) { $q->where('name', 'Snack'); })->inRandomOrder()->first();

    $previewCategories = [
        ['name' => 'Makanan Utama', 'menu' => $makanan, 'fallback' => 'https://images.unsplash.com/photo-1569058242253-1df26b0ae149?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60'],
        ['name' => 'Minuman Segar', 'menu' => $minuman, 'fallback' => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60'],
        ['name' => 'Cemilan Tambahan', 'menu' => $snack, 'fallback' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60']
    ];

    // Fetch latest reviews with masked names
    $latestReviews = \App\Models\Review::with(['user', 'menu.category'])
        ->latest()
        ->take(6)
        ->get()
        ->map(function($review) {
            $name = $review->user->name;
            if (strlen($name) > 2) {
                $review->masked_name = substr($name, 0, 2) . str_repeat('*', min(strlen($name) - 2, 5));
            } else {
                $review->masked_name = $name . '***';
            }
            return $review;
        });

    $foodReviews = $latestReviews->filter(fn($r) => $r->menu->category->name == 'Makanan')->take(2);
    $drinkReviews = $latestReviews->filter(fn($r) => $r->menu->category->name == 'Minuman')->take(2);
    $snackReviews = $latestReviews->filter(fn($r) => $r->menu->category->name == 'Snack')->take(2);
@endphp

@section('content')
<style>
    /* Scoped Landing Page CSS */
    html {
        scroll-behavior: smooth;
    }
    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }
    .landing-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--cream);
        color: var(--text-primary);
        overflow-x: hidden;
        min-height: 100vh;
    }
    .landing-navbar {
        position: fixed;
        top: 0; left: 0; width: 100%;
        padding: 20px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 1000;
        transition: var(--transition);
        background: transparent;
    }
    .landing-navbar.scrolled {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: var(--shadow-sm);
        padding: 15px 5%;
    }
    .landing-brand {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--terracotta) 0%, var(--terracotta-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .hero-section {
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 5%;
        background: linear-gradient(135deg, var(--cream) 0%, var(--cream-dark) 100%);
        position: relative;
        overflow: hidden;
    }
    .hero-content {
        max-width: 50%;
        z-index: 2;
        padding-left: 5%;
    }
    .hero-content h1 {
        font-size: 4rem;
        line-height: 1.2;
        margin-bottom: 20px;
        color: var(--text-primary);
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 1s ease forwards;
        animation-delay: 0.2s;
    }
    .hero-content h1 span {
        color: var(--terracotta);
    }
    .hero-content p {
        font-size: 1.2rem;
        color: var(--text-secondary);
        margin-bottom: 30px;
        line-height: 1.6;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 1s ease forwards;
        animation-delay: 0.4s;
    }
    .hero-content .cta-group {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 1s ease forwards;
        animation-delay: 0.6s;
    }
    .hero-image {
        width: 45%;
        height: 60%;
        background: url('{{ $heroImg }}') center/cover;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-xl);
        position: relative;
        z-index: 2;
        animation: float 6s ease-in-out infinite, fadeUp 1s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }
    .hero-image::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(0deg, rgba(92, 61, 46, 0.4) 0%, transparent 100%);
        border-radius: var(--radius-xl);
    }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }
    .hero-decoration {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(198, 123, 92, 0.15) 0%, transparent 70%);
    }
    .dec-1 { width: 600px; height: 600px; top: -100px; right: -100px; }
    .dec-2 { width: 400px; height: 400px; bottom: -50px; left: -50px; }
    
    .features-section {
        padding: 100px 10%;
        background: var(--white);
        text-align: center;
        position: relative;
    }
    .features-section h2 {
        font-size: 2.5rem;
        margin-bottom: 50px;
        color: var(--brown-dark);
    }
    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }
    .feature-card {
        padding: 40px 30px;
        background: var(--cream);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        opacity: 0;
        transform: translateY(60px);
        border: 1px solid rgba(198, 123, 92, 0.1);
    }
    .feature-card.visible {
        opacity: 1;
        transform: translateY(0);
    }
    .feature-card:hover {
        transform: translateY(-15px);
        box-shadow: var(--shadow-xl);
        border-color: var(--terracotta-soft);
    }
    .feature-icon {
        font-size: 3.5rem;
        color: var(--terracotta);
        margin-bottom: 25px;
        transition: transform 0.3s ease;
    }
    .feature-card:hover .feature-icon {
        transform: scale(1.1);
    }
    .feature-card h3 {
        font-size: 1.4rem;
        color: var(--text-primary);
        margin-bottom: 15px;
    }
    .feature-card p {
        color: var(--text-secondary);
        line-height: 1.6;
    }
    
    .menu-preview-section {
        padding: 100px 10%;
        background: var(--cream);
        text-align: center;
    }
    .menu-preview-section h2 {
        font-size: 2.5rem;
        margin-bottom: 20px;
        color: var(--brown-dark);
    }
    .menu-preview-section p.subtitle {
        color: var(--text-secondary);
        font-size: 1.1rem;
        margin-bottom: 50px;
    }
    .scroll-anim-horizontal {
        opacity: 0;
        transform: translateX(-50px);
        transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .scroll-anim-horizontal.visible {
        opacity: 1;
        transform: translateX(0);
    }
    
    .menu-card {
        padding: 20px;
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        opacity: 0;
        transform: translateY(60px);
        border: 1px solid rgba(198, 123, 92, 0.1);
        overflow: hidden;
    }
    .menu-card.visible {
        opacity: 1;
        transform: translateY(0);
    }
    .menu-card:hover {
        transform: translateY(-15px);
        box-shadow: var(--shadow-xl);
        border-color: var(--terracotta-soft);
    }
    .menu-card img {
        transition: transform 0.5s ease;
    }
    .menu-card:hover img {
        transform: scale(1.05);
    }
    
    /* Modal Login Styles */
    .login-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(62, 40, 32, 0.7);
        backdrop-filter: blur(8px);
        z-index: 2000;
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    .login-modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }
    .login-modal-container {
        position: relative;
        width: 100%;
        max-width: 440px;
        transform: scale(0.9) translateY(30px);
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        padding: 20px;
    }
    .login-modal-overlay.active .login-modal-container {
        transform: scale(1) translateY(0);
    }
    .close-modal-btn {
        position: absolute;
        top: 30px;
        right: 30px;
        background: var(--white);
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        color: var(--terracotta);
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }
    .close-modal-btn:hover {
        transform: scale(1.1) rotate(90deg);
        background: var(--terracotta);
        color: var(--white);
    }
    .landing-wrapper .auth-card {
        margin: 0 auto;
        animation: none;
        box-shadow: 0 25px 60px rgba(92, 61, 46, 0.2);
    }

    @media (max-width: 992px) {
        .hero-section {
            flex-direction: column;
            text-align: center;
            justify-content: center;
            padding-top: 120px;
        }
        .hero-content {
            max-width: 100%;
            padding-left: 0;
            margin-bottom: 40px;
        }
        .hero-image {
            width: 90%;
            height: 300px;
            animation: none;
            opacity: 1;
            transform: none;
        }
        .features-grid {
            grid-template-columns: 1fr;
        }
        .hero-content h1 { font-size: 3rem; }
    }

    /* Landing Footer CSS */
    .landing-footer {
        background: var(--brown-dark);
        color: var(--cream);
        padding: 60px 10%;
        text-align: center;
    }
    .footer-brand {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 20px;
        background: linear-gradient(135deg, var(--terracotta-light) 0%, var(--terracotta-soft) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .footer-socials {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 40px;
    }
    .footer-social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
        color: var(--white);
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .footer-social-link:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    .footer-social-link.wa:hover {
        background: #25D366; 
        border-color: #25D366;
    }
    .footer-social-link.ig:hover {
        background: #E1306C;
        border-color: #E1306C;
    }
    .footer-social-link.maps:hover {
        background: #4285F4;
        border-color: #4285F4;
    }

    /* Reviews Section CSS */
    .reviews-section {
        padding: 100px 10%;
        background: var(--white);
        position: relative;
    }
    .reviews-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-top: 50px;
    }

    @media (max-width: 992px) {
        .reviews-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .reviews-container {
            grid-template-columns: 1fr;
        }
    }
    .review-card {
        background: var(--cream);
        padding: 30px;
        border-radius: var(--radius-lg);
        border: 1px solid rgba(198, 123, 92, 0.1);
        transition: all 0.3s ease;
        position: relative;
        text-align: left;
    }
    .review-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
        border-color: var(--terracotta-soft);
    }
    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .review-user {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .user-avatar {
        width: 40px;
        height: 40px;
        background: var(--terracotta-soft);
        color: var(--terracotta-dark);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    .masked-name {
        font-weight: 600;
        color: var(--text-primary);
    }
    .review-rating {
        color: #ffc107;
        font-size: 0.9rem;
    }
    .review-menu-info {
        font-size: 0.85rem;
        color: var(--terracotta);
        margin-bottom: 10px;
        font-weight: 500;
    }
    .review-content {
        color: var(--text-secondary);
        font-style: italic;
        line-height: 1.6;
    }
    .category-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .badge-makanan { background: #ffe9e3; color: #e65100; }
    .badge-minuman { background: #e3f2fd; color: #0d47a1; }
    .badge-snack { background: #f1f8e9; color: #33691e; }
    .footer-bottom {
        font-size: 0.9rem;
        color: rgba(255,255,255,0.5);
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 30px;
    }
</style>

<div class="landing-wrapper">
    <!-- Navbar -->
    <nav class="landing-navbar" id="navbar">
        <div class="landing-brand">
            <i class="fas fa-utensils"></i> {{ $global_settings['restaurant_name'] ?? 'RasaKita' }}
        </div>
        <div>
            @auth
                <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="btn btn-primary" style="width: auto; padding: 10px 24px;">Dashboard <i class="fas fa-tachometer-alt" style="margin-left: 6px;"></i></a>
            @else
                <a href="#login-form" class="btn btn-primary" style="width: auto; padding: 10px 24px;">Masuk <i class="fas fa-sign-in-alt" style="margin-left: 6px;"></i></a>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-decoration dec-1"></div>
        <div class="hero-decoration dec-2"></div>
        <div class="hero-content">
            <h1>Cita Rasa <span>Nusantara</span> dalam Genggaman</h1>
            <p>Sistem manajemen pemesanan kuliner yang memudahkan Anda untuk menikmati hidangan istimewa dari restoran kami. Cepat, mudah, dan pastinya lezat.</p>
            <div class="cta-group">
                <a href="#login-form" class="btn btn-primary" style="width: auto; padding: 16px 32px; font-size: 1.1rem; box-shadow: 0 8px 25px rgba(198,123,92,0.4);">
                    Pesan Sekarang <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </a>
            </div>
        </div>
        <div class="hero-image"></div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <h2>Kenapa Memilih Kami?</h2>
        <div class="features-grid">
            <div class="feature-card scroll-anim">
                <i class="fas fa-bolt feature-icon"></i>
                <h3>Layanan Cepat</h3>
                <p>Kami memprioritaskan pesanan Anda agar segera disiapkan dan dilayani dengan efisien, memastikan Anda dapat menikmati hidangan tanpa menunggu lama.</p>
            </div>
            <div class="feature-card scroll-anim" style="transition-delay: 0.2s;">
                <i class="fas fa-leaf feature-icon"></i>
                <h3>Bahan Berkualitas</h3>
                <p>Kami hanya menggunakan bahan-bahan segar berkualitas tinggi dan rempah pilihan untuk menjamin mutu hidangan.</p>
            </div>
            <div class="feature-card scroll-anim" style="transition-delay: 0.4s;">
                <i class="fas fa-star feature-icon"></i>
                <h3>Cita Rasa Otentik</h3>
                <p>Diramu oleh koki profesional berpengalaman, setiap hidangan kami menawarkan kekayaan rasa nusantara yang otentik dan lezat.</p>
            </div>
        </div>
    </section>

    <!-- Menu Showcase preview (Visual only) -->
    <section class="menu-preview-section">
        <h2 class="scroll-anim-horizontal">Eksplorasi Menu Kami</h2>
        <p class="subtitle scroll-anim-horizontal" style="transition-delay: 0.2s;">Berbagai pilihan menu menarik menanti Anda. Mulai dari makanan berat hingga cemilan manis.</p>
        
        <div class="features-grid" style="margin-top: 40px;">
            @foreach($previewCategories as $index => $cat)
                @php
                    $menu = $cat['menu'];
                    $imgUrl = ($menu && $menu->image) ? (Str::startsWith($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image)) : $cat['fallback'];
                @endphp
                <div class="menu-card scroll-anim" style="transition-delay: 0.{{ $index * 2 + 3 }}s;">
                    <div style="border-radius: var(--radius-md); overflow: hidden;">
                        <img src="{{ $imgUrl }}" alt="{{ $cat['name'] }}" style="width: 100%; height: 200px; object-fit: cover; display: block;">
                    </div>
                    <h3 style="margin-top: 20px; color: var(--text-primary);">{{ $cat['name'] }}</h3>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="reviews-section">
        <div class="container">
            <h2 class="scroll-anim" style="text-align: center; font-size: 2.5rem; color: var(--brown-dark); margin-bottom: 10px;">Apa Kata Pelanggan?</h2>
            <p class="scroll-anim" style="text-align: center; color: var(--text-secondary); margin-bottom: 50px;">Ulasan jujur dari mereka yang telah mencicipi kelezatan hidangan kami.</p>

            <div class="reviews-container">
                @forelse($latestReviews as $index => $review)
                    <div class="review-card scroll-anim" style="transition-delay: 0.{{ $index * 1 + 2 }}s;">
                        <span class="category-badge badge-{{ strtolower($review->menu->category->name) }}">
                            {{ $review->menu->category->name }}
                        </span>
                        <div class="review-header">
                            <div class="review-user">
                                <div class="user-avatar" style="width: 40px; height: 40px; background: var(--terracotta-soft); color: var(--terracotta-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; overflow: hidden;">
                                    @if($review->user->avatar)
                                        <img src="{{ asset('storage/' . $review->user->avatar) }}" alt="{{ $review->user->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    @endif
                                </div>
                                <span class="masked-name">{{ $review->masked_name }}</span>
                            </div>
                            <div class="review-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star" style="{{ $i <= $review->rating ? 'color: #ffc107;' : 'color: #e0e0e0;' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <div class="review-menu-info">
                            Menu: {{ $review->menu->name }}
                        </div>
                        <p class="review-content">
                            "{{ $review->comment ?? 'Sangat memuaskan!' }}"
                        </p>
                    </div>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-secondary);">
                        <i class="fas fa-comment-slash" style="font-size: 3rem; opacity: 0.3; margin-bottom: 20px; display: block;"></i>
                        Belum ada ulasan untuk saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    <!-- Footer Section -->
    <footer class="landing-footer">
        <div class="footer-brand">
            <i class="fas fa-utensils"></i> {{ $global_settings['restaurant_name'] ?? 'RasaKita' }}
        </div>
        <p style="max-width: 500px; margin: 0 auto 30px auto; color: rgba(255,255,255,0.7); line-height: 1.6;">
            Sistem manajemen pemesanan masakan berkualitas. Cepat, lezat, dan selalu memuaskan pelanggan.
        </p>
        
        <div class="footer-socials">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $global_settings['restaurant_phone'] ?? '628127000727') }}" target="_blank" class="footer-social-link wa" title="Hubungi Kami via WhatsApp">
                <i class="fab fa-whatsapp" style="font-size: 1.5rem;"></i>
            </a>
            <a href="https://instagram.com/betaakitchen" target="_blank" class="footer-social-link ig" title="Kunjungi Instagram Kami">
                <i class="fab fa-instagram" style="font-size: 1.5rem;"></i>
            </a>
            <a href="https://www.google.com/maps/search/Ruko+Bumi+Riau+Makmur+Blok+A+No.6+Batam+Kepulauan+Riau" target="_blank" class="footer-social-link maps" title="Kunjungi Lokasi Kami di Google Maps">
                <i class="fas fa-map-marker-alt" style="font-size: 1.3rem;"></i>
            </a>
        </div>
        
        <div class="footer-bottom">
            &copy; {{ date('Y') }} {{ $global_settings['restaurant_name'] ?? 'RasaKita' }}. Hak cipta dilindungi undang-undang.
        </div>
    </footer>

    <!-- Login Modal Overlay -->
    <div class="login-modal-overlay" id="login-modal">
        <div class="login-modal-container">
            <button class="close-modal-btn" id="close-modal-btn">&times;</button>
            <div class="auth-card">
                <div class="auth-logo">
                    <h1><i class="fas fa-utensils"></i> Masuk</h1>
                    <p>Silakan login untuk mulai memesan</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email Anda"
                                value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Masukkan password" required>
                        </div>
                    </div>

                    <div class="remember-row">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="padding: 14px 28px; font-size: 1.05rem;">
                        <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="auth-footer">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.15,
            rootMargin: "0px 0px -50px 0px"
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    // Stop observing once visible if you only want it to animate once
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-anim, .scroll-anim-horizontal').forEach(el => {
            observer.observe(el);
        });
        
        // Modal Logic
        const loginModal = document.getElementById('login-modal');
        const closeModalBtn = document.getElementById('close-modal-btn');
        const emailInput = document.getElementById('email');
        const loginFormAnchors = document.querySelectorAll('a[href="#login-form"]');
        
        const openModal = () => {
            loginModal.classList.add('active');
            setTimeout(() => { if(emailInput) emailInput.focus(); }, 400);
        };

        const closeModal = () => {
            loginModal.classList.remove('active');
        };

        loginFormAnchors.forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                openModal();
            });
        });

        if(closeModalBtn) closeModalBtn.addEventListener('click', closeModal);

        // Close on outside click
        if(loginModal) {
            loginModal.addEventListener('click', function(e) {
                if (e.target === loginModal) {
                    closeModal();
                }
            });
        }

        // Open modal automatically if there are errors or success messages
        @if($errors->any() || session('success'))
            openModal();
        @endif
    });
</script>
@endsection
