@extends('layouts.app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=DM+Sans:wght@300;400;500&display=swap');

:root {
    --ink: #0f0e0c;
    --cream: #f5f0e8;
    --gold: #c9a84c;
    --muted: #7a7060;
    --warm-white: #faf8f4;
}

* { margin: 0; padding: 0; box-sizing: border-box; }

/* ── HERO ─────────────────────────────────────────── */
.hero {
    height: 90vh;
    background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') center/cover no-repeat;
    position: relative;
    display: flex;
    align-items: center;
    overflow: hidden;
}

/* Dark gradient — heavier at bottom for text legibility */
.hero-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(to bottom,
            rgba(10,9,7,0.35) 0%,
            rgba(10,9,7,0.15) 40%,
            rgba(10,9,7,0.72) 100%);
}

/* Faint diagonal rule — editorial detail */
.hero-overlay::after {
    content: '';
    position: absolute;
    inset: 0;
    background: repeating-linear-gradient(
        -55deg,
        transparent,
        transparent 120px,
        rgba(255,255,255,0.018) 120px,
        rgba(255,255,255,0.018) 121px
    );
}

.hero-content {
    position: relative;
    z-index: 2;
    color: #fff;
    width: 100%;
    padding: 0 8vw;
    padding-bottom: 6vh;
    align-self: flex-end;                /* pin to bottom portion */
    animation: fadeUp 1s ease both;
}

/* Thin gold rule above heading */
.hero-content::before {
    content: '';
    display: block;
    width: 56px;
    height: 2px;
    background: var(--gold);
    margin-bottom: 20px;
}

.hero-content h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.8rem, 6vw, 5.5rem);
    font-weight: 900;
    font-style: italic;
    line-height: 1.05;
    letter-spacing: -0.5px;
    margin-bottom: 14px;
    text-shadow: 0 2px 24px rgba(0,0,0,0.3);
}

.hero-content p {
    font-family: 'DM Sans', sans-serif;
    font-size: clamp(0.95rem, 1.6vw, 1.15rem);
    font-weight: 300;
    letter-spacing: 0.04em;
    color: rgba(255,255,255,0.82);
    margin-bottom: 28px;
}

.btn-hero {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.82rem;
    font-weight: 500;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #fff;
    border: 1.5px solid rgba(255,255,255,0.55);
    padding: 13px 28px;
    text-decoration: none;
    transition: background 0.25s, border-color 0.25s, color 0.25s;
    position: relative;
    overflow: hidden;
}

.btn-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gold);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
    z-index: -1;
}

.btn-hero:hover { border-color: var(--gold); color: var(--ink); }
.btn-hero:hover::before { transform: scaleX(1); }

/* Arrow icon */
.btn-hero span.arrow {
    font-size: 1rem;
    transition: transform 0.25s;
}
.btn-hero:hover .arrow { transform: translateX(5px); }

/* Issue number stamp — decorative right-side element */
.hero-stamp {
    position: absolute;
    right: 7vw;
    bottom: 8vh;
    z-index: 2;
    text-align: right;
    animation: fadeUp 1.2s 0.2s ease both;
}

.hero-stamp .vol {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.68rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--gold);
}

.hero-stamp .big-num {
    font-family: 'Playfair Display', serif;
    font-size: 4.5rem;
    font-weight: 900;
    color: rgba(255,255,255,0.08);
    line-height: 1;
    user-select: none;
}

/* ── SECTION BAWAH ────────────────────────────────── */
.section-bawah {
    background: var(--warm-white);
    padding: 80px 8vw;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: center;
    position: relative;
}

/* Vertical gold rule divider */
.section-bawah::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    height: 50%;
    width: 1px;
    background: linear-gradient(to bottom, transparent, var(--gold), transparent);
}

.section-left {
    animation: fadeUp 0.9s 0.1s ease both;
}

.section-tag {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.7rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--gold);
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}

.section-tag::before {
    content: '';
    width: 32px;
    height: 1px;
    background: var(--gold);
}

.section-bawah h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 3vw, 2.6rem);
    font-weight: 700;
    color: var(--ink);
    line-height: 1.2;
    margin-bottom: 18px;
}

.section-bawah p {
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    color: var(--muted);
    line-height: 1.8;
}

.section-right {
    display: flex;
    flex-direction: column;
    gap: 20px;
    animation: fadeUp 0.9s 0.25s ease both;
}

/* Outline card button */
.btn-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 28px;
    border: 1.5px solid #ddd8cc;
    background: transparent;
    text-decoration: none;
    transition: border-color 0.25s, background 0.25s, transform 0.2s;
    position: relative;
    overflow: hidden;
}

.btn-card::after {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--cream);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.28s ease;
    z-index: 0;
}

.btn-card:hover { border-color: var(--gold); transform: translateX(4px); }
.btn-card:hover::after { transform: scaleX(1); }

.btn-card-inner { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; width: 100%; }

.btn-card-label {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.78rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--muted);
}

.btn-card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--ink);
    display: block;
    margin-top: 4px;
}

.btn-card-arrow {
    font-size: 1.4rem;
    color: var(--gold);
    transition: transform 0.25s;
}

.btn-card:hover .btn-card-arrow { transform: translateX(6px); }

/* ── KEYFRAMES ────────────────────────────────────── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ───────────────────────────────────── */
@media (max-width: 768px) {
    .section-bawah {
        grid-template-columns: 1fr;
        gap: 48px;
        padding: 60px 6vw;
    }
    .section-bawah::before { display: none; }
    .hero-stamp { display: none; }
}
</style>

<!-- ══ HERO ══════════════════════════════════════ -->
<div class="hero">

    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h1>My Book Library</h1>
        <p>Temukan koleksi buku terbaik untuk kamu</p>

        <a href="{{ route('books.index') }}" class="btn-hero">
            Lihat Buku <span class="arrow">→</span>
        </a>
    </div>

    <div class="hero-stamp">
        <div class="vol">Collection</div>
        <div class="big-num">I</div>
    </div>

</div>

<!-- ══ SECTION BAWAH ══════════════════════════════ -->
<div class="section-bawah">

    <div class="section-left">
        <div class="section-tag">Perpustakaan Digital</div>
        <h2>Selamat Datang di Perpustakaan</h2>
        <p>
            Temukan buku favoritmu di koleksi kami. Klik menu untuk melihat daftar lengkap.
        </p>
    </div>

    <div class="section-right">

        <a href="{{ route('books.index') }}" class="btn-card">
            <div class="btn-card-inner">
                <div>
                    <span class="btn-card-label">Jelajahi</span>
                    <span class="btn-card-title">Lihat Buku</span>
                </div>
                <span class="btn-card-arrow">→</span>
            </div>
        </a>

        <a href="{{ route('categories.index') }}" class="btn-card">
            <div class="btn-card-inner">
                <div>
                    <span class="btn-card-label">Jelajahi</span>
                    <span class="btn-card-title">Lihat Kategori</span>
                </div>
                <span class="btn-card-arrow">→</span>
            </div>
        </a>

    </div>

</div>

@endsection