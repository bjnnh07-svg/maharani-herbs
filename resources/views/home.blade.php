<!DOCTYPE html>
<html lang="en" id="htmlLang">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maharani Karonese Herbs — Nature. Heritage. Wellness.</title>

    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --bg-cream: #F8FAF7;
        --bg-soft-green: #EBF2EC;
        --forest-dark: #163324;
        --forest-mid: #28543D;
        --forest-light: #4A7C59;
        --gold-earth: #B88B4A;
        --border-sage: #CFE0D3;
        --text-main: #1C2E24;
        --text-body: #3A4F43;
        --card-radius: 26px;
        --card-shadow: 0 14px 40px rgba(22, 51, 36, 0.07);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        scroll-behavior: smooth;
    }

    html {
        font-size: 19px;
    }

    body {
        background-color: var(--bg-cream);
        color: var(--text-main);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.05rem;
        line-height: 1.8;
        overflow-x: hidden;
    }

    h1, h2, h3, h4 {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        color: var(--forest-dark);
    }

    /* ================= 1. STICKY NAVBAR ================= */
    .navbar-sticky {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.97);
        backdrop-filter: blur(12px);
        border-bottom: 1.5px solid var(--border-sage);
        box-shadow: 0 6px 24px rgba(22, 51, 36, 0.07);
    }

    .navbar-inner {
        width: 94%;
        max-width: 1640px;
        margin: 0 auto;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .brand-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        flex-shrink: 0;
    }

    .logo-circle {
        width: 74px;
        height: 74px;
        border-radius: 50%;
        border: 2px solid var(--forest-mid);
        background: var(--bg-soft-green);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        transition: transform 0.4s ease;
    }

    .brand-wrap:hover .logo-circle {
        transform: scale(1.06);
    }

    .logo-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .brand-name strong {
        display: block;
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.15rem;
        line-height: 1.02;
        color: var(--forest-dark);
    }

    .brand-name span {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 2.2px;
        color: var(--gold-earth);
        font-weight: 700;
    }

    .nav-right-group {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .nav-menu-box {
        display: flex;
        list-style: none;
        gap: 4px;
        background: var(--bg-soft-green);
        padding: 10px 14px;
        border-radius: 50px;
        border: 1.5px solid var(--border-sage);
        flex-wrap: wrap;
        justify-content: center;
    }

    .nav-menu-box a {
        text-decoration: none;
        color: var(--forest-dark);
        font-size: 0.96rem;
        font-weight: 600;
        padding: 10px 15px;
        border-radius: 30px;
        transition: all 0.3s ease;
        display: inline-block;
        white-space: nowrap;
    }

    .nav-menu-box a:hover {
        background: var(--forest-dark);
        color: #FFFFFF;
    }

    .lang-switcher {
        display: inline-flex;
        align-items: center;
        background: var(--bg-soft-green);
        border: 1.5px solid var(--border-sage);
        border-radius: 50px;
        padding: 6px;
        gap: 4px;
        flex-shrink: 0;
    }

    .lang-btn {
        border: none;
        background: transparent;
        padding: 9px 15px;
        border-radius: 30px;
        font-family: inherit;
        font-size: 0.92rem;
        font-weight: 700;
        cursor: pointer;
        color: var(--forest-dark);
        transition: all 0.3s ease;
    }

    .lang-btn.active {
        background: var(--forest-dark);
        color: #FFFFFF;
    }

    /* ================= BUTTONS & COMMON ================= */
    .btn-forest {
        display: inline-block;
        background: var(--forest-dark);
        color: #FFFFFF;
        text-decoration: none;
        padding: 18px 38px;
        border-radius: 12px;
        font-size: 1.08rem;
        font-weight: 600;
        letter-spacing: 0.4px;
        border: none;
        cursor: pointer;
        transition: all 0.35s ease;
    }

    .btn-forest:hover {
        background: var(--forest-mid);
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(22, 51, 36, 0.22);
    }

    .btn-outline-forest {
        display: inline-block;
        background: transparent;
        color: var(--forest-dark);
        text-decoration: none;
        padding: 16px 34px;
        border-radius: 12px;
        font-size: 1.05rem;
        font-weight: 700;
        border: 2px solid var(--forest-dark);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-outline-forest:hover {
        background: var(--forest-dark);
        color: #FFFFFF;
    }

    .btn-gold {
        display: inline-block;
        background: var(--gold-earth);
        color: #FFFFFF;
        padding: 18px 36px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 1.05rem;
        transition: all 0.3s ease;
    }

    .btn-gold:hover {
        background: #a2773b;
        transform: translateY(-2px);
    }

    .main-container {
        width: 92%;
        max-width: 1600px;
        margin: 0 auto;
        padding: 95px 0;
    }

    .section-block {
        margin-bottom: 120px;
    }

    .section-header {
        text-align: center;
        max-width: 960px;
        margin: 0 auto 60px;
    }

    .section-header span {
        display: block;
        font-size: 0.98rem;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--gold-earth);
        margin-bottom: 10px;
    }

    .section-header h2 {
        font-size: 3.75rem;
        line-height: 1.15;
        margin-bottom: 16px;
    }

    .section-header p {
        font-size: 1.15rem;
        color: var(--text-body);
    }

    /* ================= 2. HERO BANNER ================= */
    .hero-banner {
        min-height: 820px;
        display: flex;
        align-items: center;
        background:
            linear-gradient(
                to right,
                rgba(248, 250, 247, 0.97) 0%,
                rgba(248, 250, 247, 0.88) 54%,
                rgba(22, 51, 36, 0.22) 100%
            ),
            url('https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=2000&q=85')
            center/cover no-repeat;
        border-bottom: 1.5px solid var(--border-sage);
        padding: 110px 25px;
    }

    .hero-container {
        width: 92%;
        max-width: 1560px;
        margin: 0 auto;
    }

    .hero-box {
        max-width: 960px;
    }

    .hero-badge {
        display: inline-block;
        background: var(--bg-soft-green);
        color: var(--forest-mid);
        border: 1.5px solid var(--border-sage);
        padding: 12px 26px;
        border-radius: 50px;
        font-size: 0.95rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 22px;
    }

    .hero-headline-tag {
        font-family: 'Cormorant Garamond', serif;
        font-style: italic;
        font-size: 2.35rem;
        color: var(--gold-earth);
        margin-bottom: 10px;
    }

    .hero-box h1 {
        font-size: clamp(3.8rem, 6vw, 5.6rem);
        line-height: 1.1;
        margin-bottom: 24px;
    }

    .hero-box p {
        font-size: 1.28rem;
        color: var(--text-body);
        margin-bottom: 36px;
        line-height: 1.82;
    }

    .hero-btn-group {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
    }

    /* ================= 3. PHILOSOPHY + BRAND STORY + VISION/MISSION/FOUNDER PILLS ================= */
    .philosophy-banner {
        position: relative;
        min-height: 640px;
        border-radius: var(--card-radius);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 95px 60px 210px;
        background:
            linear-gradient(to bottom, rgba(16, 36, 25, 0.78), rgba(22, 51, 36, 0.90)),
            url('https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=1900&q=85')
            center/cover no-repeat;
        box-shadow: 0 20px 50px rgba(22, 51, 36, 0.16);
        border: 1.5px solid var(--border-sage);
    }

    .philosophy-hashtag {
        display: inline-block;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #F4EFE6;
        padding: 8px 24px;
        border-radius: 50px;
        font-size: 0.96rem;
        font-weight: 600;
        letter-spacing: 1.5px;
        margin-bottom: 18px;
    }

    .philosophy-banner h2 {
        font-style: italic;
        font-size: clamp(3.1rem, 4.6vw, 4.6rem);
        color: #FFFFFF;
        margin-bottom: 22px;
        max-width: 1020px;
        line-height: 1.15;
    }

    .philosophy-story-wrap {
        max-width: 960px;
        margin: 0 auto 36px;
    }

    .philosophy-story-wrap p {
        font-size: 1.18rem;
        color: #F0F5F1;
        margin-bottom: 16px;
        line-height: 1.85;
    }

    .story-pills-bar {
        display: flex;
        justify-content: center;
        gap: 16px;
        flex-wrap: wrap;
        position: relative;
        z-index: 6;
    }

    .story-pill-btn {
        background: rgba(255, 255, 255, 0.14);
        color: #FFFFFF;
        border: 1.5px solid rgba(255, 255, 255, 0.45);
        padding: 13px 32px;
        border-radius: 50px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 0.6px;
        cursor: pointer;
        transition: all 0.35s ease;
        backdrop-filter: blur(8px);
    }

    .story-pill-btn:hover,
    .story-pill-btn.active {
        background: var(--gold-earth);
        border-color: var(--gold-earth);
        color: #FFFFFF;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
    }

    .story-drawer-container {
        width: 94%;
        max-width: 1480px;
        margin: -140px auto 34px;
        position: relative;
        z-index: 6;
    }

    .story-drawer-panel {
        display: none;
        background: #FFFFFF;
        border: 1.5px solid var(--border-sage);
        border-radius: var(--card-radius);
        padding: 48px 54px;
        box-shadow: 0 22px 54px rgba(22, 51, 36, 0.14);
        animation: fadeSlideDown 0.4s ease;
    }

    .story-drawer-panel.active {
        display: block;
    }

    @keyframes fadeSlideDown {
        from { opacity: 0; transform: translateY(-12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .drawer-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1.5px solid var(--border-sage);
        padding-bottom: 18px;
        margin-bottom: 30px;
        gap: 16px;
    }

    .drawer-badge {
        display: inline-block;
        background: var(--bg-soft-green);
        color: var(--forest-mid);
        border: 1px solid var(--border-sage);
        padding: 8px 22px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.6px;
    }

    .drawer-close-btn {
        background: var(--bg-soft-green);
        border: 1px solid var(--border-sage);
        color: var(--forest-dark);
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .drawer-close-btn:hover {
        background: var(--forest-dark);
        color: #FFFFFF;
    }

    .drawer-split-grid {
        display: grid;
        grid-template-columns: 1.25fr 0.75fr;
        gap: 44px;
        align-items: center;
    }

    .drawer-text-side h3 {
        font-size: 2.55rem;
        line-height: 1.18;
        margin-bottom: 18px;
    }

    .drawer-text-side p {
        color: var(--text-body);
        font-size: 1.12rem;
        line-height: 1.85;
        margin-bottom: 16px;
    }

    .mission-numbered-list {
        list-style: none;
        display: grid;
        gap: 14px;
    }

    .mission-numbered-list li {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        background: var(--bg-cream);
        border: 1px solid var(--border-sage);
        padding: 16px 20px;
        border-radius: 16px;
        font-size: 1.04rem;
        color: var(--text-body);
    }

    .mission-num {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--forest-dark);
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.92rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
    }

    .heritage-portrait-card {
        background: var(--bg-soft-green);
        border: 1.5px solid var(--border-sage);
        border-radius: 22px;
        padding: 22px;
        text-align: center;
        box-shadow: var(--card-shadow);
    }

    .heritage-portrait-frame {
        border-radius: 16px;
        overflow: hidden;
        border: 2px solid var(--gold-earth);
        background: #1C3527;
        aspect-ratio: 4 / 4.4;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .heritage-portrait-frame svg,
    .heritage-portrait-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .heritage-portrait-caption {
        margin-top: 14px;
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--forest-dark);
    }

    .heritage-portrait-sub {
        font-size: 0.88rem;
        color: var(--gold-earth);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.4px;
    }

    .philosophy-cards-grid {
        width: 94%;
        max-width: 1480px;
        margin: -135px auto 0;
        position: relative;
        z-index: 5;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 28px;
        transition: margin-top 0.35s ease;
    }

    .philosophy-cards-grid.drawer-open {
        margin-top: 0;
    }

    .philosophy-card {
        background: rgba(248, 250, 247, 0.98);
        border: 1.5px solid var(--border-sage);
        border-radius: var(--card-radius);
        padding: 42px 28px;
        text-align: center;
        box-shadow: var(--card-shadow);
        transition: all 0.4s ease;
    }

    .philosophy-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 24px 48px rgba(22, 51, 36, 0.16);
        border-color: var(--forest-mid);
        background: #FFFFFF;
    }

    .phil-icon-box {
        width: 62px;
        height: 62px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: var(--bg-soft-green);
        border: 1.5px solid var(--border-sage);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--forest-dark);
    }

    .philosophy-card h3 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.85rem;
        font-weight: 700;
        margin-bottom: 12px;
        color: var(--forest-dark);
    }

    .philosophy-card p {
        font-size: 1.02rem;
        color: var(--text-body);
    }

    /* ================= 4. PRODUCTS & CATEGORY FILTER ================= */
    .category-tabs {
        display: flex;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 50px;
    }

    .cat-btn {
        background: #FFFFFF;
        color: var(--forest-dark);
        border: 1.5px solid var(--border-sage);
        padding: 14px 28px;
        border-radius: 50px;
        font-family: inherit;
        font-size: 1.02rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .cat-btn:hover,
    .cat-btn.active {
        background: var(--forest-dark);
        color: #FFFFFF;
        border-color: var(--forest-dark);
    }

    .product-split-card {
        display: grid;
        grid-template-columns: 0.85fr 1.25fr;
        background: #FFFFFF;
        border-radius: var(--card-radius);
        overflow: hidden;
        border: 1.5px solid var(--border-sage);
        box-shadow: var(--card-shadow);
        margin-bottom: 42px;
        min-height: 450px;
        transition: all 0.4s ease;
    }

    .product-split-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 24px 52px rgba(22, 51, 36, 0.14);
        border-color: var(--forest-light);
    }

 .product-img-left {
    position: relative;
    min-height: 380px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 35px;
    background: #FFFFFF;
}

.product-img-left img {
    width: 100%;
    height: 100%;
    max-height: 420px;
    object-fit: contain;
    object-position: center;
    transition: transform 0.75s ease;
}

    .product-split-card:hover .product-img-left img {
        transform: scale(1.07);
    }

    .product-img-left::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.45) 70%, #FFFFFF 100%);
        pointer-events: none;
    }

    .product-info-right {
        padding: 50px 58px 50px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .product-cat-badge {
        display: inline-block;
        width: fit-content;
        background: var(--bg-soft-green);
        color: var(--forest-mid);
        border: 1px solid var(--border-sage);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.84rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
    }

    .product-info-right h3 {
        font-size: 2.5rem;
        line-height: 1.18;
        margin-bottom: 14px;
    }

    .product-info-right p {
        font-size: 1.1rem;
        color: var(--text-body);
        margin-bottom: 20px;
    }

    .product-meta-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 22px;
    }

    .meta-pill {
        background: var(--bg-cream);
        border: 1px solid var(--border-sage);
        padding: 7px 15px;
        border-radius: 50px;
        font-size: 0.92rem;
        font-weight: 600;
        color: var(--forest-dark);
    }

    .product-price {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.15rem;
        font-weight: 700;
        color: var(--forest-dark);
        margin-bottom: 22px;
    }

    .product-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    /* ================= MODAL (PRODUCT SPECS & INQUIRY) ================= */
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(16, 36, 25, 0.78);
        backdrop-filter: blur(6px);
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .modal-backdrop.open {
        display: flex;
    }

    .modal-box {
        background: #FFFFFF;
        border-radius: var(--card-radius);
        max-width: 1120px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        border: 2px solid var(--border-sage);
        box-shadow: 0 28px 70px rgba(0, 0, 0, 0.35);
        position: relative;
    }

    .modal-close {
        position: sticky;
        top: 18px;
        float: right;
        margin: 18px 22px 0 0;
        background: var(--forest-dark);
        color: #FFFFFF;
        border: none;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        font-size: 1.4rem;
        cursor: pointer;
        z-index: 10;
    }

    .modal-content-grid {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 36px;
        padding: 40px 46px 46px;
        clear: both;
    }

    .modal-img img {
        width: 100%;
        border-radius: 18px;
        border: 1.5px solid var(--border-sage);
        object-fit: cover;
        max-height: 480px;
    }

    .spec-row {
        padding: 12px 0;
        border-bottom: 1px solid var(--border-sage);
    }

    .spec-row strong {
        display: block;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--gold-earth);
        margin-bottom: 4px;
    }

    /* Harga lebih dari satu ukuran */
    .variant-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .variant-row {
        display: flex;
        align-items: center;
        gap: 16px;
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--forest-dark);
        line-height: 1.2;
    }

    .variant-row span {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.92rem;
        font-weight: 600;
        background: var(--bg-cream);
        border: 1px solid var(--border-sage);
        padding: 4px 14px;
        border-radius: 50px;
        min-width: 86px;
        text-align: center;
    }

    /* Komposisi: tampilkan baris baru (daftar bahan) */
    #m-ingredients {
        white-space: pre-line;
        display: block;
    }

    /* ================= 5. BOTANICAL HERITAGE & INGREDIENTS ================= */
    .heritage-vertical-stack {
        display: flex;
        flex-direction: column;
        gap: 28px;
    }

    .heritage-unified-card {
        background: #FFFFFF;
        border: 1.5px solid var(--border-sage);
        border-radius: var(--card-radius);
        padding: 42px 48px;
        box-shadow: var(--card-shadow);
        display: grid;
        grid-template-columns: 0.36fr 0.64fr;
        gap: 38px;
        align-items: center;
        transition: all 0.35s ease;
    }

    .heritage-unified-card:hover {
        transform: translateY(-5px);
        border-color: var(--forest-mid);
        box-shadow: 0 22px 46px rgba(22, 51, 36, 0.12);
    }

    .heritage-card-left {
        border-right: 1.5px solid var(--border-sage);
        padding-right: 32px;
    }

    .heritage-card-tag {
        display: inline-block;
        background: var(--bg-soft-green);
        color: var(--forest-mid);
        border: 1px solid var(--border-sage);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.4px;
        margin-bottom: 12px;
    }

    .heritage-card-left h3 {
        font-size: 2.25rem;
        line-height: 1.15;
        margin-bottom: 6px;
    }

    .ingredient-latin {
        display: block;
        font-style: italic;
        font-size: 0.96rem;
        color: var(--gold-earth);
        font-weight: 600;
    }

    .heritage-card-right p {
        color: var(--text-body);
        font-size: 1.08rem;
        line-height: 1.82;
        margin-bottom: 12px;
    }

    .heritage-card-right p:last-child {
        margin-bottom: 0;
    }

    /* ================= 6. WHOLESALE & B2B ================= */
    .b2b-banner {
        background: var(--forest-dark);
        color: #FFFFFF;
        border-radius: var(--card-radius);
        padding: 70px 60px;
        box-shadow: 0 22px 54px rgba(22, 51, 36, 0.18);
        border: 1.5px solid var(--border-sage);
    }

    .b2b-banner h2 {
        color: #FFFFFF;
        font-size: 3.6rem;
        margin-bottom: 16px;
    }

    .b2b-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin: 42px 0;
    }

    .b2b-item {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 20px;
        padding: 30px 26px;
    }

    .b2b-item h3 {
        color: #FFFFFF;
        font-size: 1.9rem;
        margin-bottom: 10px;
    }

    .b2b-item p {
        color: #E2ECE4;
        font-size: 1rem;
    }

    /* ================= 7. QUALITY & SUSTAINABILITY ================= */
    .qs-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 32px;
    }

    .info-panel {
        background: #FFFFFF;
        border: 1.5px solid var(--border-sage);
        border-radius: var(--card-radius);
        padding: 48px;
        box-shadow: var(--card-shadow);
    }

    .info-panel h3 {
        font-size: 2.4rem;
        margin-bottom: 16px;
    }

    .qs-list {
        list-style: none;
        margin-top: 18px;
    }

    .qs-list li {
        padding: 14px 0;
        border-bottom: 1px solid var(--border-sage);
        font-size: 1.04rem;
        color: var(--text-body);
    }

    .qs-list li:last-child {
        border-bottom: none;
    }

    .qs-list li strong {
        color: var(--forest-dark);
    }

    /* ================= 8. CONTACT US (KARTU TERPISAH) ================= */
    .contact-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .contact-card {
        display: block;
        text-decoration: none;
        color: inherit;
        text-align: center;
        background: #FFFFFF;
        border: 1.5px solid var(--border-sage);
        border-radius: var(--card-radius);
        padding: 40px 26px;
        box-shadow: var(--card-shadow);
        transition: all 0.35s ease;
    }

    .contact-card:hover {
        transform: translateY(-8px);
        border-color: var(--forest-mid);
        box-shadow: 0 22px 46px rgba(22, 51, 36, 0.14);
    }

    .contact-card h3 {
        font-size: 1.8rem;
        margin-bottom: 8px;
    }

    .contact-card p {
        color: var(--text-body);
        font-size: 1.02rem;
        word-break: break-word;
    }

    .contact-card .map-hint {
        font-size: 0.85rem;
        color: var(--gold-earth);
        font-weight: 700;
        margin-top: 6px;
    }

    /* ================= TOMBOL BULAT NGAMBANG ================= */
    .fab-stack {
        position: fixed;
        right: 22px;
        bottom: 22px;
        z-index: 1500;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .fab {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        border: none;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.28);
        transition: all 0.3s ease;
    }

    .fab:hover {
        transform: scale(1.1);
    }

    .fab-inquiry {
        background: var(--forest-dark);
    }

    .fab-wa {
        background: #25D366;
    }

    /* ================= FORM ================= */
    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 1rem;
        font-weight: 600;
        color: var(--forest-dark);
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 15px 18px;
        border: 1.5px solid var(--border-sage);
        border-radius: 12px;
        font-family: inherit;
        font-size: 1rem;
        background: var(--bg-cream);
        color: var(--text-main);
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--forest-mid);
        background: #FFFFFF;
    }

    .alert-box {
        background: var(--bg-soft-green);
        border: 1.5px solid var(--forest-mid);
        color: var(--forest-dark);
        padding: 16px 22px;
        border-radius: 12px;
        margin-bottom: 24px;
        font-weight: 600;
        text-align: center;
    }

    /* ================= REVIEWS ================= */
    .review-bottom-section {
        background: var(--bg-soft-green);
        border-top: 1.5px solid var(--border-sage);
        padding: 90px 20px;
    }

    .review-wrapper {
        width: 92%;
        max-width: 1320px;
        margin: 0 auto;
    }

    .review-list-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
        gap: 24px;
        margin-bottom: 48px;
    }

    .single-review {
        background: #FFFFFF;
        border: 1.5px solid var(--border-sage);
        border-radius: var(--card-radius);
        padding: 32px;
        box-shadow: var(--card-shadow);
    }

    .review-stars {
        color: var(--gold-earth);
        font-size: 1.3rem;
        margin-bottom: 8px;
    }

    .review-form-card {
        background: #FFFFFF;
        border: 1.5px solid var(--border-sage);
        border-radius: var(--card-radius);
        padding: 50px 56px;
        box-shadow: var(--card-shadow);
    }

    footer {
        background: var(--forest-dark);
        color: #E2ECE4;
        text-align: center;
        padding: 38px 20px;
        font-size: 1rem;
    }

    @media (max-width: 1200px) {
        .navbar-inner {
            flex-direction: column;
        }
        .philosophy-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .contact-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .drawer-split-grid,
        .heritage-unified-card,
        .b2b-grid,
        .qs-grid,
        .product-split-card,
        .modal-content-grid {
            grid-template-columns: 1fr;
        }
        .heritage-card-left {
            border-right: none;
            border-bottom: 1.5px solid var(--border-sage);
            padding-right: 0;
            padding-bottom: 18px;
        }
        .product-img-left::after {
            display: none;
        }
    }

    @media (max-width: 680px) {
        html { font-size: 16px; }
        .philosophy-cards-grid,
        .contact-cards-grid,
        .form-grid-2 {
            grid-template-columns: 1fr;
        }
        .philosophy-banner,
        .story-drawer-panel,
        .heritage-unified-card,
        .b2b-banner,
        .info-panel,
        .review-form-card {
            padding: 30px 22px;
        }
        .fab { width: 56px; height: 56px; }
    }
</style>
</head>
<body>

    <!-- ================= NAVIGATION MENU ================= -->
    <header class="navbar-sticky">
        <div class="navbar-inner">
            <a href="#home" class="brand-wrap">
                <div class="logo-circle">
                    <img src="{{ asset('images/logo.png') }}" alt="Maharani Karonese Herbs Logo" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=\'font-family:Cormorant Garamond,serif;font-weight:700;font-size:1.9rem;color:#163324;\'>M</span>';">
                </div>
                <div class="brand-name">
                    <strong>Maharani</strong>
                    <span>Karonese Herbs</span>
                </div>
            </a>

            <div class="nav-right-group">
                <ul class="nav-menu-box">
                    <li><a href="#home" data-i18n="nav_home">Home</a></li>
                    <li><a href="#philosophy" data-i18n="nav_about">Philosophy & Story</a></li>
                    <li><a href="#products" data-i18n="nav_products">Products</a></li>
                    <li><a href="#heritage" data-i18n="nav_heritage">Botanical Heritage</a></li>
                    <li><a href="#wholesale" data-i18n="nav_b2b">Wholesale & B2B</a></li>
                    <li><a href="#quality" data-i18n="nav_quality">Quality & Sustainability</a></li>
                    <li><a href="#contact" data-i18n="nav_contact">Contact</a></li>
                </ul>

                <div class="lang-switcher" aria-label="Language Switcher">
                    <button type="button" class="lang-btn active" id="btn-en" onclick="setLanguage('en')">EN</button>
                    <button type="button" class="lang-btn" id="btn-id" onclick="setLanguage('id')">ID</button>
                </div>
            </div>
        </div>
    </header>

    <!-- ================= 1. HOME (HERO BANNER) ================= -->
    <section id="home" class="hero-banner">
        <div class="hero-container">
            <div class="hero-box">
                <span class="hero-badge" data-i18n="hero_badge">North Sumatra Botanical Wellness & Export</span>
                <div class="hero-headline-tag" data-i18n="hero_tagline">Nature. Heritage. Wellness.</div>
                <h1>Maharani Karonese Herbs</h1>
                <p data-i18n="hero_intro">Born from the misty highlands of Tanah Karo, North Sumatra, Maharani Karonese Herbs crafts authentic botanical wellness oils, traditional bath rituals, aromatherapy, and export-grade indigenous spices—uniting ancestral Karonese wisdom with international quality standards.</p>
                <div class="hero-btn-group">
                    <a href="#products" class="btn-forest" data-i18n="cta_explore">Explore Products</a>
                    <a href="#wholesale" class="btn-outline-forest" data-i18n="cta_b2b">Wholesale & B2B Partnership</a>
                </div>
            </div>
        </div>
    </section>

    <main class="main-container">

        <!-- ================= 2. PHILOSOPHY, BRAND STORY, VISION/MISSION/FOUNDER PILLS & 4 CORE VALUE CARDS ================= -->
        <section id="philosophy" class="section-block">
            <div class="philosophy-banner">
                <span class="philosophy-hashtag">#maharanibotanicalwellness</span>
                <h4 data-i18n="phil_title">Our Brand Story & Botanical Philosophy</h4>

                <div class="philosophy-story-wrap">
                    <p data-i18n="brand_story_p1">Maharani Karonese Herbs was established in Medan, North Sumatra, with a clear purpose: to elevate traditional Karonese herbal remedies and native spices onto the global wellness stage.</p>
                    <p data-i18n-html="brand_story_p2">Guided by our philosophy—<strong>“Local Roots. Global Standard.”</strong>—we bridge centuries-old Karonese ethnobotanical wisdom with clean, traceable, and export-ready production.</p>
                </div>

                <div class="story-pills-bar" role="tablist" aria-label="Brand Pillars">
                    <button type="button" class="story-pill-btn" id="pill-vision" onclick="toggleStoryDrawer('vision')" data-i18n="pill_vision">Vision</button>
                    <button type="button" class="story-pill-btn" id="pill-mission" onclick="toggleStoryDrawer('mission')" data-i18n="pill_mission">Mission</button>
                    <button type="button" class="story-pill-btn" id="pill-founder" onclick="toggleStoryDrawer('founder')" data-i18n="pill_founder">Founder Story</button>
                </div>
            </div>

            <div class="story-drawer-container">

                <!-- PANEL 1: VISION -->
                <div id="drawer-vision" class="story-drawer-panel">
                    <div class="drawer-header-row">
                        <span class="drawer-badge" data-i18n="vision_badge">Our Vision</span>
                        <button type="button" class="drawer-close-btn" onclick="closeStoryDrawers()" data-i18n="btn_close_panel">Close ✕</button>
                    </div>
                    <div class="drawer-split-grid">
                        <div class="drawer-text-side">
                            <h3 data-i18n="vision_heading">Transforming Traditional Botanical Wisdom into Modern Global Wellness</h3>
                            <p style="font-size: 1.24rem; color: var(--forest-dark); font-weight: 500;" data-i18n="vision_full_text">
                                To become a globally recognized Indonesian botanical wellness brand, preserving traditional herbal heritage, utilizing natural resources sustainably, and transforming traditional botanical wisdom into innovative wellness experiences for modern living.
                            </p>
                        </div>
                        <div class="heritage-portrait-card">
                            <div class="heritage-portrait-frame">
                                <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=800&q=85" alt="Botanical Wellness Vision">
                            </div>
                            <div class="heritage-portrait-caption" data-i18n="vision_cap">Local Roots. Global Standard.</div>
                            <div class="heritage-portrait-sub" data-i18n="vision_sub">Tanah Karo — Worldwide</div>
                        </div>
                    </div>
                </div>

                <!-- PANEL 2: MISSION (6 POINTS) -->
                <div id="drawer-mission" class="story-drawer-panel">
                    <div class="drawer-header-row">
                        <span class="drawer-badge" data-i18n="mission_badge">Our Mission</span>
                        <button type="button" class="drawer-close-btn" onclick="closeStoryDrawers()" data-i18n="btn_close_panel">Close ✕</button>
                    </div>
                    <div class="drawer-split-grid">
                        <div class="drawer-text-side">
                            <h3 data-i18n="mission_heading">Six Pillars of Our Botanical Commitment</h3>
                            <ul class="mission-numbered-list">
                                <li><span class="mission-num">1</span><span data-i18n="mis_1">Develop high-quality botanical wellness products inspired by North Sumatra’s rich herbal heritage, particularly the traditional wisdom of the Karo people.</span></li>
                                <li><span class="mission-num">2</span><span data-i18n="mis_2">Preserve, introduce, and elevate the value of indigenous Indonesian botanical knowledge through responsible innovation, research, and product development.</span></li>
                                <li><span class="mission-num">3</span><span data-i18n="mis_3">Empower local communities, smallholder farmers, and botanical suppliers through sustainable supply chains and meaningful economic opportunities.</span></li>
                                <li><span class="mission-num">4</span><span data-i18n="mis_4">Deliver natural wellness products that unite traditional wisdom, strict quality standards, modern lifestyle needs, and responsible sourcing.</span></li>
                                <li><span class="mission-num">5</span><span data-i18n="mis_5">Expand the global reach of Indonesian botanical wellness products through strategic partnerships, market development, and international export opportunities.</span></li>
                                <li><span class="mission-num">6</span><span data-i18n="mis_6">Foster a more harmonious relationship between nature, culture, and holistic well-being through our products and brand experience.</span></li>
                            </ul>
                        </div>
                        <div class="heritage-portrait-card">
                            <div class="heritage-portrait-frame">
                                <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=800&q=85" alt="North Sumatra Botanical Craft">
                            </div>
                            <div class="heritage-portrait-caption" data-i18n="mission_cap">Sustainable Botanical Value Chain</div>
                            <div class="heritage-portrait-sub" data-i18n="mission_sub">Community & Innovation</div>
                        </div>
                    </div>
                </div>

                <!-- PANEL 3: FOUNDER STORY -->
                <div id="drawer-founder" class="story-drawer-panel">
                    <div class="drawer-header-row">
                        <span class="drawer-badge" data-i18n="founder_badge">Founder Story</span>
                        <button type="button" class="drawer-close-btn" onclick="closeStoryDrawers()" data-i18n="btn_close_panel">Close ✕</button>
                    </div>
                    <div class="drawer-split-grid">
                        <div class="drawer-text-side">
                            <h3 data-i18n="founder_title">Handcrafted Legacy by Ibu Hj. Rosanna Sebayang</h3>
                            <p data-i18n="founder_desc1">Inspired by ancestral Karonese healing traditions passed down through generations in Tanah Karo, Ibu Hj. Rosanna Sebayang began formulating small-batch herbal oils using pure virgin green coconut oil and 60 native roots and spices.</p>
                            <p data-i18n="founder_desc2">What began as a trusted family botanical remedy in Medan has blossomed into Maharani Karonese Herbs—honoring Karo elders’ herbal knowledge, empowering North Sumatran farmers, and bringing authentic Indonesian botanical care to the global stage.</p>
                        </div>

                        <div class="heritage-portrait-card">
                            <div class="heritage-portrait-frame">
                                <svg viewBox="0 0 400 440" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Artistic Portrait Illustration of Karonese Elder">
                                    <defs>
                                        <linearGradient id="bgCanvas" x1="0" y1="0" x2="1" y2="1">
                                            <stop offset="0%" stop-color="#274736"/>
                                            <stop offset="55%" stop-color="#1A3527"/>
                                            <stop offset="100%" stop-color="#3E2E1E"/>
                                        </linearGradient>
                                        <radialGradient id="haloGold" cx="50%" cy="38%" r="48%">
                                            <stop offset="0%" stop-color="#E7C88B" stop-opacity="0.55"/>
                                            <stop offset="70%" stop-color="#B88B4A" stop-opacity="0.16"/>
                                            <stop offset="100%" stop-color="#1A3527" stop-opacity="0"/>
                                        </radialGradient>
                                        <linearGradient id="skinTone" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#D9A77C"/>
                                            <stop offset="100%" stop-color="#B77E54"/>
                                        </linearGradient>
                                        <linearGradient id="uisRed" x1="0" y1="0" x2="1" y2="1">
                                            <stop offset="0%" stop-color="#8B1E24"/>
                                            <stop offset="50%" stop-color="#6B141A"/>
                                            <stop offset="100%" stop-color="#3D0B0E"/>
                                        </linearGradient>
                                        <linearGradient id="uisGold" x1="0" y1="0" x2="1" y2="0">
                                            <stop offset="0%" stop-color="#C89B4B"/>
                                            <stop offset="50%" stop-color="#F2D492"/>
                                            <stop offset="100%" stop-color="#B38236"/>
                                        </linearGradient>
                                    </defs>

                                    <rect width="400" height="440" fill="url(#bgCanvas)"/>
                                    <circle cx="200" cy="175" r="170" fill="url(#haloGold)"/>

                                    <path d="M35 360 C55 280, 95 240, 120 205 C95 255, 80 305, 72 375 Z" fill="#2F5943" opacity="0.55"/>
                                    <path d="M365 360 C345 280, 305 240, 280 205 C305 255, 320 305, 328 375 Z" fill="#2F5943" opacity="0.55"/>
                                    <path d="M22 290 C50 245, 82 225, 105 215 C80 242, 62 270, 50 310 Z" fill="#4A7C59" opacity="0.4"/>
                                    <path d="M378 290 C350 245, 318 225, 295 215 C320 242, 338 270, 350 310 Z" fill="#4A7C59" opacity="0.4"/>

                                    <path d="M62 440 C68 345, 118 308, 200 308 C282 308, 332 345, 338 440 Z" fill="#1F3B2C"/>
                                    <path d="M85 440 C98 355, 145 322, 200 322 C255 322, 302 355, 315 440 Z" fill="url(#uisRed)"/>
                                    <path d="M110 385 L130 370 L150 385 L170 370 L190 385 L210 370 L230 385 L250 370 L270 385 L290 370" fill="none" stroke="url(#uisGold)" stroke-width="3.2"/>
                                    <path d="M98 412 L120 397 L142 412 L164 397 L186 412 L208 397 L230 412 L252 397 L274 412 L298 397" fill="none" stroke="url(#uisGold)" stroke-width="2.5" opacity="0.85"/>

                                    <path d="M174 265 L174 322 L226 322 L226 265 Z" fill="url(#skinTone)"/>
                                    <path d="M164 316 Q200 346 236 316" fill="none" stroke="url(#uisGold)" stroke-width="5" stroke-linecap="round"/>
                                    <circle cx="200" cy="333" r="6" fill="#F2D492"/>

                                    <path d="M144 175 C144 122, 256 122, 256 175 C256 234, 232 276, 200 276 C168 276, 144 234, 144 175 Z" fill="url(#skinTone)"/>

                                    <path d="M164 184 Q177 177 190 184" fill="none" stroke="#5A3921" stroke-width="2.6" stroke-linecap="round"/>
                                    <path d="M210 184 Q223 177 236 184" fill="none" stroke="#5A3921" stroke-width="2.6" stroke-linecap="round"/>
                                    <path d="M167 195 Q177 189 187 195 Q177 200 167 195 Z" fill="#2B1B10"/>
                                    <path d="M213 195 Q223 189 233 195 Q223 200 213 195 Z" fill="#2B1B10"/>
                                    <path d="M200 194 L196 221 Q200 225 205 222" fill="none" stroke="#8C5836" stroke-width="2.3" stroke-linecap="round"/>
                                    <path d="M181 241 Q200 254 219 241" fill="none" stroke="#7A3A2E" stroke-width="2.8" stroke-linecap="round"/>

                                    <path d="M138 175 C135 120, 165 92, 200 92 C235 92, 265 120, 262 175 C252 146, 228 134, 200 134 C172 134, 148 146, 138 175 Z" fill="#2A2623"/>
                                    <path d="M116 146 C122 82, 162 54, 200 54 C238 54, 278 82, 284 146 C262 122, 232 112, 200 112 C168 112, 138 122, 116 146 Z" fill="url(#uisRed)" stroke="url(#uisGold)" stroke-width="3"/>
                                    <path d="M134 95 Q200 62 266 95" fill="none" stroke="url(#uisGold)" stroke-width="3.5"/>
                                    <path d="M126 118 Q200 88 274 118" fill="none" stroke="#F2D492" stroke-width="2" stroke-dasharray="6 5"/>
                                    <circle cx="136" cy="212" r="10" fill="none" stroke="url(#uisGold)" stroke-width="3.5"/>
                                    <circle cx="264" cy="212" r="10" fill="none" stroke="url(#uisGold)" stroke-width="3.5"/>

                                    <rect x="10" y="10" width="380" height="420" rx="12" fill="none" stroke="url(#uisGold)" stroke-width="2" opacity="0.65"/>
                                </svg>
                            </div>
                            <div class="heritage-portrait-caption">Ibu Hj. Rosanna Sebayang</div>
                            <div class="heritage-portrait-sub" data-i18n="founder_cap_sub">Karonese Botanical Heritage</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- 4 PHILOSOPHY CARDS -->
            <div class="philosophy-cards-grid" id="philosophyCardsGrid">
                <div class="philosophy-card">
                    <div class="phil-icon-box">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                    </div>
                    <h3 data-i18n="val1_t">Authenticity</h3>
                    <p data-i18n="val1_d">True to Karo botanical wisdom—formulated from genuine 60-spice recipes and indigenous plants preserved across generations.</p>
                </div>

                <div class="philosophy-card">
                    <div class="phil-icon-box">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <h3 data-i18n="val2_t">Purity & Quality</h3>
                    <p data-i18n="val2_d">Zero harmful chemicals, strict hygienic extraction, moisture-controlled drying, and standardized export-grade quality control.</p>
                </div>

                <div class="philosophy-card">
                    <div class="phil-icon-box">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                    </div>
                    <h3 data-i18n="val3_t">Sustainability</h3>
                    <p data-i18n="val3_d">Ethical sourcing directly from North Sumatran smallholder farmers paired with eco-conscious, biodegradable packaging.</p>
                </div>

                <div class="philosophy-card">
                    <div class="phil-icon-box">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 data-i18n="val4_t">Partnership Integrity</h3>
                    <p data-i18n="val4_d">Transparent, reliable collaboration ready for retail stockists, luxury spas, private label OEM, and global B2B distributors.</p>
                </div>
            </div>
        </section>

        <!-- ================= 3. PRODUCTS ================= -->
        <section id="products" class="section-block">
            <div class="section-header">
                <span data-i18n="prod_sub">Featured Products & Full Specifications</span>
                <h2 data-i18n="prod_title">Botanical Wellness & Spice Collection</h2>
                <p data-i18n-html="prod_lead">Explore our four specialized product lines. Click <strong>“View Full Specifications”</strong> on any product to inspect ingredients, benefits, directions for use, packaging, and B2B inquiry options.</p>
            </div>

            <div class="category-tabs">
                <button type="button" class="cat-btn active" onclick="filterProducts('all', this)" data-i18n="cat_all">All Products (14)</button>
                <button type="button" class="cat-btn" onclick="filterProducts('Herbal Oil & Body Care', this)" data-i18n="cat_oil">Herbal Oil & Body Care</button>
                <button type="button" class="cat-btn" onclick="filterProducts('Botanical Bath & Self-Care', this)" data-i18n="cat_bath">Botanical Bath & Self-Care</button>
                <button type="button" class="cat-btn" onclick="filterProducts('Aromatherapy', this)" data-i18n="cat_aroma">Aromatherapy</button>
                <button type="button" class="cat-btn" onclick="filterProducts('Botanical Ingredients', this)" data-i18n="cat_ing">Botanical Ingredients</button>
            </div>

            @foreach($products as $product)
            <div class="product-split-card js-product-card"
                 data-category="{{ $product->category }}"
                 data-product-key="{{ $product->name }}">
                <div class="product-img-left">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                </div>
                <div class="product-info-right">
                    <span class="product-cat-badge js-card-cat">{{ $product->category }}</span>
                    <h3 class="js-card-name">{{ $product->name }}</h3>
                    <p class="js-card-desc">{{ $product->description }}</p>

                    <div class="product-meta-pills">
                        <span class="meta-pill js-card-weight">{{ $product->net_weight ?? '100 ml / 100 g' }}</span>
                        <span class="meta-pill" data-i18n="pill_natural">100% Natural Botanical</span>
                        <span class="meta-pill" data-i18n="pill_b2b">Retail & B2B Ready</span>
                    </div>

                    <div class="product-price js-card-price">{{ $product->price }}</div>

                    <div class="product-actions">
                        <button type="button"
                                class="btn-forest"
                                data-i18n="btn_specs"
                                onclick='openProductModal(@json($product))'>
                            View Full Specifications
                        </button>
                        <button type="button"
                                class="btn-outline-forest"
                                data-i18n="btn_inquiry"
                                onclick="inquireProduct('{{ addslashes($product->name) }}')">
                            Product Inquiry
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </section>

        <!-- ================= 4. BOTANICAL HERITAGE & OUR INGREDIENTS ================= -->
        <section id="heritage" class="section-block">
            <div class="section-header">
                <span data-i18n="her_sub">Ethnobotanical Legacy of North Sumatra</span>
                <h2 data-i18n="her_title">Botanical Heritage & Our Ingredients</h2>
                <p data-i18n="her_lead">Discover the indigenous plants, volcanic highland ecosystems, and centuries-old Karonese healing traditions behind every formulation.</p>
            </div>

            <div class="heritage-vertical-stack">
                <div class="heritage-unified-card">
                    <div class="heritage-card-left">
                        <span class="heritage-card-tag" data-i18n="her_tag1">Cultural Legacy</span>
                        <h3 data-i18n="her_c1_t">Karo Herbal Heritage</h3>
                        <span class="ingredient-latin">Oukup & Erpangir Ku Lau</span>
                    </div>
                    <div class="heritage-card-right">
                        <p data-i18n-html="her_c1_p1">For centuries, the Karo people of North Sumatra’s Bukit Barisan highlands have practiced holistic botanical wellness—most notably <em>Oukup</em> (traditional herbal steam therapy) and <em>Erpangir Ku Lau</em> (aromatic herbal bathing rituals).</p>
                        <p data-i18n="her_c1_p2">Drawing from this living ethnobotanical archive, Maharani Karonese Herbs preserves authentic plant combinations—uniting warming rhizomes, aromatic leaves, and wild forest fruits into modern self-care formulations.</p>
                    </div>
                </div>

                <div class="heritage-unified-card">
                    <div class="heritage-card-left">
                        <span class="heritage-card-tag" data-i18n="her_tag2">Volcanic Terroir</span>
                        <h3 data-i18n="her_c2_t">North Sumatra Botanicals</h3>
                        <span class="ingredient-latin">Tanah Karo & Deli Serdang</span>
                    </div>
                    <div class="heritage-card-right">
                        <p data-i18n="her_c2_p1">North Sumatra’s mineral-rich volcanic soil and tropical highland microclimate cultivate extraordinarily potent essential oils and aromatic spices.</p>
                        <p data-i18n="her_c2_p2">We source directly from Karo, Deli Serdang, and surrounding Sumatran farming communities, ensuring traceable origin, peak active phytonutrients, and sustainable harvesting.</p>
                    </div>
                </div>

                <div class="heritage-unified-card">
                    <div class="heritage-card-left">
                        <span class="heritage-card-tag" data-i18n="ing_tag">Key Botanical 01</span>
                        <h3 data-i18n="ing1_t">Cekala & Kincung</h3>
                        <span class="ingredient-latin">Etlingera elatior (Torch Ginger)</span>
                    </div>
                    <div class="heritage-card-right">
                        <p data-i18n-html="ing1_d"><strong>Origin:</strong> Karo Highlands, North Sumatra.<br><strong>Characteristics & Use:</strong> Tangy, floral-citrus fruit and blossom dried at low temperatures to preserve volatile aromatics for culinary seasoning and botanical extracts.</p>
                    </div>
                </div>

                <div class="heritage-unified-card">
                    <div class="heritage-card-left">
                        <span class="heritage-card-tag" data-i18n="ing_tag2">Key Botanical 02</span>
                        <h3 data-i18n="ing2_t">60 Karonese Spices</h3>
                        <span class="ingredient-latin">Zingiberaceae & Aromatic Roots</span>
                    </div>
                    <div class="heritage-card-right">
                        <p data-i18n-html="ing2_d"><strong>Origin:</strong> North Sumatran Highland Forests.<br><strong>Characteristics & Use:</strong> Synergy of red ginger, galangal, turmeric, clove, nutmeg, and wild roots infused into green coconut oil for warming body care.</p>
                    </div>
                </div>

                <div class="heritage-unified-card">
                    <div class="heritage-card-left">
                        <span class="heritage-card-tag" data-i18n="ing_tag3">Key Botanical 03</span>
                        <h3 data-i18n="ing3_t">Serai Wangi</h3>
                        <span class="ingredient-latin">Cymbopogon nardus (Citronella)</span>
                    </div>
                    <div class="heritage-card-right">
                        <p data-i18n-html="ing3_d"><strong>Origin:</strong> North Sumatra Plantations.<br><strong>Characteristics & Use:</strong> Steam-distilled for crisp, uplifting essential oil used in our reed diffusers, natural soaps, and Aroma Purun activators.</p>
                    </div>
                </div>

                <div class="heritage-unified-card">
                    <div class="heritage-card-left">
                        <span class="heritage-card-tag" data-i18n="ing_tag4">Key Botanical 04</span>
                        <h3 data-i18n="ing4_t">Kemiri & Kelapa Hijau</h3>
                        <span class="ingredient-latin">Aleurites moluccanus & Cocos nucifera</span>
                    </div>
                    <div class="heritage-card-right">
                        <p data-i18n-html="ing4_d"><strong>Origin:</strong> Sumatran Smallholder Groves.<br><strong>Characteristics & Use:</strong> Nutrient-dense cold-processed candlenut and virgin green coconut oils serving as deeply nourishing hair and skin carriers.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 5. WHOLESALE & B2B ================= -->
        <section id="wholesale" class="section-block">
            <div class="b2b-banner">
                <span style="text-transform: uppercase; letter-spacing: 2.5px; color: #E2ECE4; font-weight: 700; font-size: 0.92rem;" data-i18n="b2b_eyebrow">Global Trade & Partnership Program</span>
                <h2 data-i18n="b2b_title">Wholesale, Distributor & Export B2B</h2>
                <p style="font-size: 1.18rem; color: #E2ECE4; max-width: 920px;" data-i18n="b2b_lead">Partner with Maharani Karonese Herbs to bring authentic Indonesian botanical wellness and North Sumatran spices to spas, wellness boutiques, specialty retailers, and international markets.</p>

                <div class="b2b-grid">
                    <div class="b2b-item">
                        <h3 data-i18n="b2b1_t">Wholesale & Retail Supply</h3>
                        <p data-i18n="b2b1_d">Competitive tiered wholesale pricing for wellness stores, pharmacies, hotels, and spa chains across Indonesia and overseas.</p>
                    </div>
                    <div class="b2b-item">
                        <h3 data-i18n="b2b2_t">Distributor & Export</h3>
                        <p data-i18n="b2b2_d">Exclusive regional/country distributor partnerships with complete export documentation support (COA, MSDS, Phytosanitary, COO).</p>
                    </div>
                    <div class="b2b-item">
                        <h3 data-i18n="b2b3_t">Bulk Ingredients & OEM</h3>
                        <p data-i18n="b2b3_d">Bulk dried Cekala, Bunga Kincung, Cekala Powder, Citronella Oil, and Private Label / OEM formulation customization.</p>
                    </div>
                </div>

                <div style="background: rgba(255,255,255,0.1); padding: 22px 28px; border-radius: 16px; margin-bottom: 32px; font-size: 1.02rem;" data-i18n-html="b2b_moq">
                    <strong>MOQ Information:</strong> Retail Wholesale starts from <strong>24 units/SKU</strong> • Private Label / OEM starts from <strong>250 units/SKU</strong> • Bulk Botanical Ingredients start from <strong>5 kg – 25 kg</strong>.
                </div>

                <div style="display: flex; gap: 18px; flex-wrap: wrap;">
                    <button type="button" class="btn-gold" onclick="selectInquiryType('Wholesale Catalogue Request')" data-i18n="b2b_btn1">Request a Wholesale Catalogue</button>
                    <button type="button" class="btn-forest" style="border: 1.5px solid #FFFFFF;" onclick="selectInquiryType('B2B / Export Quotation')" data-i18n="b2b_btn2">Request a Quotation</button>
                </div>
            </div>
        </section>

        <!-- ================= 6. QUALITY & SUSTAINABILITY ================= -->
        <section id="quality" class="section-block">
            <div class="section-header">
                <span data-i18n="qs_sub">Standards & Responsibility</span>
                <h2 data-i18n="qs_title">Quality, Production & Sustainability</h2>
                <p data-i18n="qs_lead">Every batch reflects disciplined manufacturing standards and deep commitment to North Sumatran farming communities.</p>
            </div>

            <div class="qs-grid">
                <div class="info-panel">
                    <h3 data-i18n="q_title">Quality & Production Standards</h3>
                    <ul class="qs-list">
                        <li data-i18n-html="q_1"><strong>Product Development:</strong> Research-backed traditional Karo formulations refined for stability, safety, and sensory excellence.</li>
                        <li data-i18n-html="q_2"><strong>Production Process:</strong> Low-heat herbal maceration, steam distillation, and hygienic dehydration to retain active botanical compounds.</li>
                        <li data-i18n-html="q_3"><strong>Quality Control & Handling:</strong> Multi-stage raw material sorting, moisture testing (<10% for dried spices), and sterile bottling.</li>
                        <li data-i18n-html="q_4"><strong>Packaging & Traceability:</strong> UV-protective amber glass/PET bottles, moisture-barrier kraft pouches, and batch-level origin tracking.</li>
                        <li data-i18n-html="q_5"><strong>Certifications & Licenses:</strong> Registered Indonesian UMKM/NIB business entity with Halal & P-IRT/BPOM compliance pathways and export lab testing support.</li>
                    </ul>
                </div>

                <div class="info-panel">
                    <h3 data-i18n="s_title">Sustainability & Community Impact</h3>
                    <ul class="qs-list">
                        <li data-i18n-html="s_1"><strong>Local Botanical Sourcing:</strong> Direct partnerships with spice growers and herbal collectors across Tanah Karo and North Sumatra.</li>
                        <li data-i18n-html="s_2"><strong>Supporting Local Producers:</strong> Fair-trade farm-gate pricing and long-term purchasing commitments for smallholder families.</li>
                        <li data-i18n-html="s_3"><strong>Community Empowerment:</strong> Creating local employment in botanical sorting, traditional weaving (Purun boxes), and artisanal packaging.</li>
                        <li data-i18n-html="s_4"><strong>Cultural Preservation:</strong> Documenting and sustaining Karonese herbal heritage (Oukup, Erpangir, Cekala) for future generations.</li>
                        <li data-i18n-html="s_5"><strong>Responsible Sourcing:</strong> Wild-harvested roots and forest botanicals collected using regenerative, non-destructive harvesting practices.</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- ================= 7. CONTACT US (TERPISAH) ================= -->
        <section id="contact">
            <div class="section-header">
                <span data-i18n="con_sub">Connect With Our Team</span>
                <h2 data-i18n="con_title">Contact Us</h2>
                <p data-i18n="con_lead">Reach out for product inquiries, wholesale catalogues, distributor partnerships, or international export quotations.</p>
            </div>

            <div class="contact-cards-grid">
                <a class="contact-card" href="https://wa.me/6282277587959" target="_blank" rel="noopener">
                    <div class="phil-icon-box">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.7-5.2A8.5 8.5 0 1 1 21 11.5z"/></svg>
                    </div>
                    <h3>WhatsApp</h3>
                    <p>+62 822-7758-7959</p>
                </a>

                <a class="contact-card" href="mailto:maharanikaroneseherbs@gmail.com">
                    <div class="phil-icon-box">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                    </div>
                    <h3 data-i18n="con_email_lbl">Business Email</h3>
                    <p>maharanikaroneseherbs@gmail.com</p>
                </a>

                <a class="contact-card" href="https://instagram.com/maharanikaroneseherbs" target="_blank" rel="noopener">
                    <div class="phil-icon-box">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                    </div>
                    <h3>Instagram</h3>
                    <p>&#64;maharanikaroneseherbs</p>
                </a>

                <a class="contact-card" href="https://maps.app.goo.gl/ArUmYh2Y2cLvzAXm6" target="_blank" rel="noopener">
                    <div class="phil-icon-box">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3 data-i18n="con_addr_lbl">Address</h3>
                    <p data-i18n="con_addr_val">Medan, North Sumatra, Indonesia</p>
                    <p class="map-hint" data-i18n="con_map_hint">Open in Google Maps ↗</p>
                </a>
            </div>
        </section>

    </main>

    <!-- ================= VISITOR REVIEWS SECTION ================= -->
    <section id="review" class="review-bottom-section">
        <div class="review-wrapper">
            <div class="section-header">
                <span data-i18n="rev_sub">Customer & Partner Testimonials</span>
                <h2 data-i18n="rev_title">Product & Website Reviews</h2>
            </div>

            <div class="review-list-cards">
                @foreach($reviews as $review)
                <div class="single-review">
                    <div class="review-stars">
                        @for($i = 0; $i < $review->rating; $i++) ★ @endfor
                    </div>
                    <p>"{{ $review->comment }}"</p>
                    <strong>— {{ $review->visitor_name }}</strong>
                </div>
                @endforeach
            </div>

            <div class="review-form-card">
                <h3 style="font-size: 2.3rem; margin-bottom: 22px; text-align: center;" data-i18n="rev_form_t">Share Your Review</h3>

                @if(session('success'))
                    <div class="alert-box">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('review.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="visitor_name" data-i18n="rev_name_lbl">Your Name</label>
                        <input type="text" id="visitor_name" name="visitor_name" placeholder="Enter your name..." data-i18n-ph="rev_name_ph" required>
                    </div>

                    <div class="form-group">
                        <label for="rating" data-i18n="rev_rate_lbl">Rating</label>
                        <select id="rating" name="rating" required>
                            <option value="5" data-i18n="rev_opt5">★★★★★ (5/5 - Exceptional Quality & Natural Aroma)</option>
                            <option value="4" data-i18n="rev_opt4">★★★★☆ (4/5 - Very Good)</option>
                            <option value="3" data-i18n="rev_opt3">★★★☆☆ (3/5 - Good)</option>
                            <option value="2" data-i18n="rev_opt2">★★☆☆☆ (2/5 - Fair)</option>
                            <option value="1" data-i18n="rev_opt1">★☆☆☆☆ (1/5 - Poor)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="comment" data-i18n="rev_com_lbl">Comment</label>
                        <textarea id="comment" name="comment" rows="3" placeholder="Share your experience with Maharani Karonese Herbs..." data-i18n-ph="rev_com_ph" required></textarea>
                    </div>

                    <button type="submit" class="btn-forest" style="width: 100%;" data-i18n="rev_submit">Submit Review</button>
                </form>
            </div>
        </div>
    </section>

    <footer>
        © {{ date('Y') }} PT MAHARANI NUSANTARA KREATIF
    </footer>

    <!-- ================= TOMBOL BULAT NGAMBANG ================= -->
    <div class="fab-stack">
        <button type="button" class="fab fab-inquiry" onclick="openInquiryModal()" title="Send Business Inquiry" aria-label="Send Business Inquiry">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4 20-7z"/><path d="M22 2 11 13"/></svg>
        </button>
        <a id="con-wa-btn" class="fab fab-wa" href="https://wa.me/6282277587959" target="_blank" rel="noopener" title="Chat via WhatsApp" aria-label="Chat via WhatsApp">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor"><path d="M20.5 3.5A11.8 11.8 0 0 0 12 0C5.4 0 .1 5.3.1 11.9c0 2.1.5 4.1 1.6 5.9L0 24l6.4-1.7a11.9 11.9 0 0 0 5.6 1.4c6.6 0 11.9-5.3 11.9-11.9 0-3.2-1.2-6.2-3.4-8.3zM12 21.7c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.8 1 1-3.7-.2-.4a9.800 9.800 0 0 1-1.500-5.200c0-5.400 4.400-9.800 9.900-9.800 2.600 0 5.100 1 6.900 2.900a9.700 9.700 0 0 1 2.900 6.900c0 5.400-4.400 9.900-9.800 9.900zm5.400-7.400c-.3-.1-1.800-.9-2-1-.3-.1-.5-.1-.7.1l-1 1.200c-.2.200-.4.200-.7.100-1.800-.9-3-1.600-4.200-3.600-.3-.5.3-.5.900-1.600.1-.2 0-.4 0-.5l-.9-2.200c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.300-1 1-1 2.500s1.100 2.900 1.200 3.100c.1.200 2.100 3.200 5.100 4.500 1.900.8 2.600.9 3.600.7.600-.1 1.800-.7 2-1.400.3-.7.300-1.300.2-1.400-.1-.2-.3-.2-.6-.4z"/></svg>
        </a>
    </div>

    <!-- ================= INQUIRY MODAL (FORM KIRIM PERMINTAAN BISNIS) ================= -->
    <div id="inquiryModal" class="modal-backdrop" onclick="if(event.target === this) closeInquiryModal()">
        <div class="modal-box" style="max-width: 860px;">
            <button type="button" class="modal-close" onclick="closeInquiryModal()" aria-label="Close">×</button>
            <div style="padding: 20px 46px 46px; clear: both;">
                <h3 style="font-size: 2.3rem; margin-bottom: 10px;" data-i18n="inq_heading">Send a Business or Product Inquiry</h3>
                <p style="color: var(--text-body); margin-bottom: 24px;" data-i18n="inq_sub">Select your inquiry category below and our team will reply promptly.</p>

                @if(session('inquiry_success'))
                    <div class="alert-box">
                        {{ session('inquiry_success') }}
                    </div>
                @endif

                <form action="{{ route('inquiry.store') }}" method="POST">
                    @csrf
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="inquiry_type" data-i18n="inq_type_lbl">Inquiry Type *</label>
                            <select id="inquiry_type" name="inquiry_type" required>
                                <option value="General / Product Inquiry" data-i18n="inq_opt1">General / Product Inquiry</option>
                                <option value="Wholesale Inquiry" data-i18n="inq_opt2">Wholesale Inquiry</option>
                                <option value="Wholesale Catalogue Request" data-i18n="inq_opt3">Request a Wholesale Catalogue</option>
                                <option value="Distributor Inquiry" data-i18n="inq_opt4">Distributor Partnership Inquiry</option>
                                <option value="Export Inquiry" data-i18n="inq_opt5">International Export Inquiry</option>
                                <option value="B2B / Export Quotation" data-i18n="inq_opt6">Request a Quotation (Bulk / OEM)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="full_name" data-i18n="inq_name_lbl">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" placeholder="Your full name..." data-i18n-ph="inq_name_ph" required>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="company_name" data-i18n="inq_comp_lbl">Company / Store Name</label>
                            <input type="text" id="company_name" name="company_name" placeholder="Company or retail brand..." data-i18n-ph="inq_comp_ph">
                        </div>

                        <div class="form-group">
                            <label for="country" data-i18n="inq_country_lbl">Country / City</label>
                            <input type="text" id="country" name="country" placeholder="e.g., Indonesia, Singapore, Malaysia..." data-i18n-ph="inq_country_ph">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="email" data-i18n="inq_email_lbl">Business Email *</label>
                            <input type="email" id="email" name="email" placeholder="name@company.com" required>
                        </div>

                        <div class="form-group">
                            <label for="whatsapp" data-i18n="inq_wa_lbl">WhatsApp / Phone Number</label>
                            <input type="text" id="whatsapp" name="whatsapp" placeholder="+62...">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="product_interest" data-i18n="inq_prod_lbl">Product(s) of Interest</label>
                        <input type="text" id="product_interest" name="product_interest" placeholder="e.g., Maharani Herbal Care Oil, Dried Cekala, Reed Diffuser..." data-i18n-ph="inq_prod_ph">
                    </div>

                    <div class="form-group">
                        <label for="message" data-i18n="inq_msg_lbl">Message / Quantity Requirements *</label>
                        <textarea id="message" name="message" rows="3" placeholder="Tell us about your order volume, partnership goals, or questions..." data-i18n-ph="inq_msg_ph" required></textarea>
                    </div>

                    <button type="submit" class="btn-forest" style="width: 100%;" data-i18n="inq_submit">Submit Inquiry</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= PRODUCT FULL SPECIFICATION MODAL ================= -->
    <div id="productModal" class="modal-backdrop" onclick="if(event.target === this) closeProductModal()">
        <div class="modal-box">
            <button type="button" class="modal-close" onclick="closeProductModal()" aria-label="Close">×</button>
            <div class="modal-content-grid">
                <div class="modal-img">
                    <img id="m-image" src="" alt="Product Image">
                    <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 12px;">
                        <a id="m-wa-btn" href="#" target="_blank" class="btn-forest" style="text-align: center;" data-i18n="m_wa_btn">Order Retail via WhatsApp</a>
                        <button type="button" id="m-b2b-btn" class="btn-gold" style="width: 100%;" data-i18n="m_b2b_btn">Send Wholesale / B2B Inquiry</button>
                    </div>
                </div>
                <div>
                    <span id="m-category" class="product-cat-badge">Category</span>
                    <h2 id="m-name" style="font-size: 2.6rem; line-height: 1.15; margin-bottom: 10px;">Product Name</h2>
                    <div id="m-price" class="product-price" style="margin-bottom: 16px;">Rp 0</div>


                    <div class="spec-row" id="m-ing-row">
                        <strong data-i18n="m_lbl_ing">Product Description</strong>
                        <span id="m-ingredients"></span>
                    </div>
                    <div class="spec-row">
                        <strong data-i18n="m_lbl_ben">Product Benefits</strong>
                        <span id="m-benefits"></span>
                    </div>
                    <div class="spec-row">
                        <strong data-i18n="m_lbl_dir">Directions for Use</strong>
                        <span id="m-directions"></span>
                    </div>
                    <div class="spec-row">
                        <strong data-i18n="m_lbl_size">Product Size / Net Weight</strong>
                        <span id="m-weight"></span>
                    </div>
                    <div class="spec-row">
                        <strong data-i18n="m_lbl_pack">Packaging Information</strong>
                        <span id="m-packaging"></span>
                    </div>
                    <div class="spec-row" style="border-bottom: none;">
                        <strong data-i18n="m_lbl_spec">Product Specifications</strong>
                        <span id="m-specs"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentLang = 'en';

        // Interactive Drawer Controller (Vision / Mission / Founder Story)
        function toggleStoryDrawer(type) {
            const targetPanel = document.getElementById('drawer-' + type);
            const targetPill = document.getElementById('pill-' + type);
            const isAlreadyOpen = targetPanel.classList.contains('active');

            closeStoryDrawers();

            if (!isAlreadyOpen) {
                targetPanel.classList.add('active');
                targetPill.classList.add('active');
                document.getElementById('philosophyCardsGrid').classList.add('drawer-open');
            }
        }

        function closeStoryDrawers() {
            document.querySelectorAll('.story-drawer-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.story-pill-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('philosophyCardsGrid').classList.remove('drawer-open');
        }

        // Complete Bilingual Dictionary (EN & ID)
        const uiTranslations = {
            en: {
                nav_home: "Home",
                nav_about: "Philosophy & Story",
                nav_products: "Products",
                nav_heritage: "Botanical Heritage",
                nav_b2b: "Wholesale & B2B",
                nav_quality: "Quality & Sustainability",
                nav_contact: "Contact",
                hero_badge: "North Sumatra Botanical Wellness & Export",
                hero_tagline: "Nature. Heritage. Wellness.",
                hero_intro: "Born from the misty highlands of Tanah Karo, North Sumatra, Maharani Karonese Herbs crafts authentic botanical wellness oils, traditional bath rituals, aromatherapy, and export-grade indigenous spices—uniting ancestral Karonese wisdom with international quality standards.",
                cta_explore: "Explore Products",
                cta_b2b: "Wholesale & B2B Partnership",

                phil_title: "Our Brand Story & Botanical Philosophy",
                brand_story_p1: "Maharani Karonese Herbs was established in Medan, North Sumatra, with a clear purpose: to elevate traditional Karonese herbal remedies and native spices onto the global wellness stage.",
                brand_story_p2: "Guided by our philosophy—<strong>“Local Roots. Global Standard.”</strong>—we bridge centuries-old Karonese ethnobotanical wisdom with clean, traceable, and export-ready production.",

                pill_vision: "Vision",
                pill_mission: "Mission",
                pill_founder: "Founder Story",
                btn_close_panel: "Close ✕",

                vision_badge: "Our Vision",
                vision_heading: "Transforming Traditional Botanical Wisdom into Modern Global Wellness",
                vision_full_text: "To become a globally recognized Indonesian botanical wellness brand, preserving traditional herbal heritage, utilizing natural resources sustainably, and transforming traditional botanical wisdom into innovative wellness experiences for modern living.",
                vision_cap: "Local Roots. Global Standard.",
                vision_sub: "Tanah Karo — Worldwide",

                mission_badge: "Our Mission",
                mission_heading: "Six Pillars of Our Botanical Commitment",
                mis_1: "Develop high-quality botanical wellness products inspired by North Sumatra’s rich herbal heritage, particularly the traditional wisdom of the Karo people.",
                mis_2: "Preserve, introduce, and elevate the value of indigenous Indonesian botanical knowledge through responsible innovation, research, and product development.",
                mis_3: "Empower local communities, smallholder farmers, and botanical suppliers through sustainable supply chains and meaningful economic opportunities.",
                mis_4: "Deliver natural wellness products that unite traditional wisdom, strict quality standards, modern lifestyle needs, and responsible sourcing.",
                mis_5: "Expand the global reach of Indonesian botanical wellness products through strategic partnerships, market development, and international export opportunities.",
                mis_6: "Foster a more harmonious relationship between nature, culture, and holistic well-being through our products and brand experience.",
                mission_cap: "Sustainable Botanical Value Chain",
                mission_sub: "Community & Innovation",

                founder_badge: "Founder Story",
                founder_title: "Handcrafted Legacy by Ibu Hj. Rosanna Sebayang",
                founder_desc1: "Inspired by ancestral Karonese healing traditions passed down through generations in Tanah Karo, Ibu Hj. Rosanna Sebayang began formulating small-batch herbal oils using pure virgin green coconut oil and 60 native roots and spices.",
                founder_desc2: "What began as a trusted family botanical remedy in Medan has blossomed into Maharani Karonese Herbs—honoring Karo elders’ herbal knowledge, empowering North Sumatran farmers, and bringing authentic Indonesian botanical care to the global stage.",
                founder_cap_sub: "Karonese Botanical Heritage",

                val1_t: "Authenticity",
                val1_d: "True to Karo botanical wisdom—formulated from genuine 60-spice recipes and indigenous plants preserved across generations.",
                val2_t: "Purity & Quality",
                val2_d: "Zero harmful chemicals, strict hygienic extraction, moisture-controlled drying, and standardized export-grade quality control.",
                val3_t: "Sustainability",
                val3_d: "Ethical sourcing directly from North Sumatran smallholder farmers paired with eco-conscious, biodegradable packaging.",
                val4_t: "Partnership Integrity",
                val4_d: "Transparent, reliable collaboration ready for retail stockists, luxury spas, private label OEM, and global B2B distributors.",

                prod_sub: "Featured Products & Full Specifications",
                prod_title: "Botanical Wellness & Spice Collection",
                prod_lead: "Explore our four specialized product lines. Click <strong>“View Full Specifications”</strong> on any product to inspect ingredients, benefits, directions for use, packaging, and B2B inquiry options.",
                cat_all: "All Products (14)",
                cat_oil: "Herbal Oil & Body Care",
                cat_bath: "Botanical Bath & Self-Care",
                cat_aroma: "Aromatherapy",
                cat_ing: "Botanical Ingredients",
                pill_natural: "100% Natural Botanical",
                pill_b2b: "Retail & B2B Ready",
                btn_specs: "View Full Specifications",
                btn_inquiry: "Product Inquiry",

                her_sub: "Ethnobotanical Legacy of North Sumatra",
                her_title: "Botanical Heritage & Our Ingredients",
                her_lead: "Discover the indigenous plants, volcanic highland ecosystems, and centuries-old Karonese healing traditions behind every formulation.",
                her_tag1: "Cultural Legacy",
                her_c1_t: "Karo Herbal Heritage",
                her_c1_p1: "For centuries, the Karo people of North Sumatra’s Bukit Barisan highlands have practiced holistic botanical wellness—most notably <em>Oukup</em> (traditional herbal steam therapy) and <em>Erpangir Ku Lau</em> (aromatic herbal bathing rituals).",
                her_c1_p2: "Drawing from this living ethnobotanical archive, Maharani Karonese Herbs preserves authentic plant combinations—uniting warming rhizomes, aromatic leaves, and wild forest fruits into modern self-care formulations.",
                her_tag2: "Volcanic Terroir",
                her_c2_t: "North Sumatra Botanicals",
                her_c2_p1: "North Sumatra’s mineral-rich volcanic soil and tropical highland microclimate cultivate extraordinarily potent essential oils and aromatic spices.",
                her_c2_p2: "We source directly from Karo, Deli Serdang, and surrounding Sumatran farming communities, ensuring traceable origin, peak active phytonutrients, and sustainable harvesting.",
                ing_tag: "Key Botanical 01",
                ing1_t: "Cekala & Kincung",
                ing1_d: "<strong>Origin:</strong> Karo Highlands, North Sumatra.<br><strong>Characteristics & Use:</strong> Tangy, floral-citrus fruit and blossom dried at low temperatures to preserve volatile aromatics for culinary seasoning and botanical extracts.",
                ing_tag2: "Key Botanical 02",
                ing2_t: "60 Karonese Spices",
                ing2_d: "<strong>Origin:</strong> North Sumatran Highland Forests.<br><strong>Characteristics & Use:</strong> Synergy of red ginger, galangal, turmeric, clove, nutmeg, and wild roots infused into green coconut oil for warming body care.",
                ing_tag3: "Key Botanical 03",
                ing3_t: "Serai Wangi",
                ing3_d: "<strong>Origin:</strong> North Sumatra Plantations.<br><strong>Characteristics & Use:</strong> Steam-distilled for crisp, uplifting essential oil used in our reed diffusers, natural soaps, and Aroma Purun activators.",
                ing_tag4: "Key Botanical 04",
                ing4_t: "Kemiri & Kelapa Hijau",
                ing4_d: "<strong>Origin:</strong> Sumatran Smallholder Groves.<br><strong>Characteristics & Use:</strong> Nutrient-dense cold-processed candlenut and virgin green coconut oils serving as deeply nourishing hair and skin carriers.",

                b2b_eyebrow: "Global Trade & Partnership Program",
                b2b_title: "Wholesale, Distributor & Export B2B",
                b2b_lead: "Partner with Maharani Karonese Herbs to bring authentic Indonesian botanical wellness and North Sumatran spices to spas, wellness boutiques, specialty retailers, and international markets.",
                b2b1_t: "Wholesale & Retail Supply",
                b2b1_d: "Competitive tiered wholesale pricing for wellness stores, pharmacies, hotels, and spa chains across Indonesia and overseas.",
                b2b2_t: "Distributor & Export",
                b2b2_d: "Exclusive regional/country distributor partnerships with complete export documentation support (COA, MSDS, Phytosanitary, COO).",
                b2b3_t: "Bulk Ingredients & OEM",
                b2b3_d: "Bulk dried Cekala, Bunga Kincung, Cekala Powder, Citronella Oil, and Private Label / OEM formulation customization.",
                b2b_moq: "<strong>MOQ Information:</strong> Retail Wholesale starts from <strong>24 units/SKU</strong> • Private Label / OEM starts from <strong>250 units/SKU</strong> • Bulk Botanical Ingredients start from <strong>5 kg – 25 kg</strong>.",
                b2b_btn1: "Request a Wholesale Catalogue",
                b2b_btn2: "Request a Quotation",

                qs_sub: "Standards & Responsibility",
                qs_title: "Quality, Production & Sustainability",
                qs_lead: "Every batch reflects disciplined manufacturing standards and deep commitment to North Sumatran farming communities.",
                q_title: "Quality & Production Standards",
                q_1: "<strong>Product Development:</strong> Research-backed traditional Karo formulations refined for stability, safety, and sensory excellence.",
                q_2: "<strong>Production Process:</strong> Low-heat herbal maceration, steam distillation, and hygienic dehydration to retain active botanical compounds.",
                q_3: "<strong>Quality Control & Handling:</strong> Multi-stage raw material sorting, moisture testing (<10% for dried spices), and sterile bottling.",
                q_4: "<strong>Packaging & Traceability:</strong> UV-protective amber glass/PET bottles, moisture-barrier kraft pouches, and batch-level origin tracking.",
                q_5: "<strong>Certifications & Licenses:</strong> Registered Indonesian UMKM/NIB business entity with Halal & P-IRT/BPOM compliance pathways and export lab testing support.",
                s_title: "Sustainability & Community Impact",
                s_1: "<strong>Local Botanical Sourcing:</strong> Direct partnerships with spice growers and herbal collectors across Tanah Karo and North Sumatra.",
                s_2: "<strong>Supporting Local Producers:</strong> Fair-trade farm-gate pricing and long-term purchasing commitments for smallholder families.",
                s_3: "<strong>Community Empowerment:</strong> Creating local employment in botanical sorting, traditional weaving (Purun boxes), and artisanal packaging.",
                s_4: "<strong>Cultural Preservation:</strong> Documenting and sustaining Karonese herbal heritage (Oukup, Erpangir, Cekala) for future generations.",
                s_5: "<strong>Responsible Sourcing:</strong> Wild-harvested roots and forest botanicals collected using regenerative, non-destructive harvesting practices.",

                con_sub: "Connect With Our Team",
                con_title: "Contact Us",
                con_lead: "Reach out for product inquiries, wholesale catalogues, distributor partnerships, or international export quotations.",
                con_email_lbl: "Business Email",
                con_addr_lbl: "Address",
                con_addr_val: "Medan, North Sumatra, Indonesia",
                con_map_hint: "Open in Google Maps ↗",
                inq_heading: "Send a Business or Product Inquiry",
                inq_sub: "Select your inquiry category below and our team will reply promptly.",
                inq_type_lbl: "Inquiry Type *",
                inq_opt1: "General / Product Inquiry",
                inq_opt2: "Wholesale Inquiry",
                inq_opt3: "Request a Wholesale Catalogue",
                inq_opt4: "Distributor Partnership Inquiry",
                inq_opt5: "International Export Inquiry",
                inq_opt6: "Request a Quotation (Bulk / OEM)",
                inq_name_lbl: "Full Name *",
                inq_name_ph: "Your full name...",
                inq_comp_lbl: "Company / Store Name",
                inq_comp_ph: "Company or retail brand...",
                inq_country_lbl: "Country / City",
                inq_country_ph: "e.g., Indonesia, Singapore, Malaysia...",
                inq_email_lbl: "Business Email *",
                inq_wa_lbl: "WhatsApp / Phone Number",
                inq_prod_lbl: "Product(s) of Interest",
                inq_prod_ph: "e.g., Maharani Herbal Care Oil, Dried Cekala, Reed Diffuser...",
                inq_msg_lbl: "Message / Quantity Requirements *",
                inq_msg_ph: "Tell us about your order volume, partnership goals, or questions...",
                inq_submit: "Submit Inquiry",
                rev_sub: "Customer & Partner Testimonials",
                rev_title: "Product & Website Reviews",
                rev_form_t: "Share Your Review",
                rev_name_lbl: "Your Name",
                rev_name_ph: "Enter your name...",
                rev_rate_lbl: "Rating",
                rev_opt5: "★★★★★ (5/5 - Exceptional Quality & Natural Aroma)",
                rev_opt4: "★★★★☆ (4/5 - Very Good)",
                rev_opt3: "★★★☆☆ (3/5 - Good)",
                rev_opt2: "★★☆☆☆ (2/5 - Fair)",
                rev_opt1: "★☆☆☆☆ (1/5 - Poor)",
                rev_com_lbl: "Comment",
                rev_com_ph: "Share your experience with Maharani Karonese Herbs...",
                rev_submit: "Submit Review",
                m_wa_btn: "Order Retail via WhatsApp",
                m_b2b_btn: "Send Wholesale / B2B Inquiry",
                m_lbl_ing: "Product Description",
                m_lbl_ben: "Product Benefits",
                m_lbl_dir: "Directions for Use",
                m_lbl_size: "Product Size / Net Weight",
                m_lbl_pack: "Packaging Information",
                m_lbl_spec: "Product Specifications"
            },
            id: {
                nav_home: "Beranda",
                nav_about: "Filosofi & Kisah",
                nav_products: "Produk",
                nav_heritage: "Warisan Botani",
                nav_b2b: "Grosir & B2B",
                nav_quality: "Kualitas & Keberlanjutan",
                nav_contact: "Kontak",
                hero_badge: "Wellness Botani & Ekspor Sumatera Utara",
                hero_tagline: "Alam. Warisan. Kesehatan.",
                hero_intro: "Lahir dari dataran tinggi Tanah Karo, Sumatera Utara, Maharani Karonese Herbs meracik minyak herbal autentik, ritual mandi tradisional, aromaterapi, dan rempah khas berkualitas ekspor—memadukan kearifan leluhur Karo dengan standar mutu internasional.",
                cta_explore: "Jelajahi Produk",
                cta_b2b: "Kemitraan Grosir & B2B",

                phil_title: "Kisah Merek & Filosofi Botani Kami",
                brand_story_p1: "Maharani Karonese Herbs didirikan di Medan, Sumatera Utara, dengan tujuan mulia: mengangkat pengobatan herbal tradisional Karo dan rempah asli Nusantara ke panggung kesehatan global.",
                brand_story_p2: "Dipandu oleh filosofi kami—<strong>“Akar Lokal. Standar Global.”</strong>—kami menjembatani kearifan etnobotani Karo yang telah teruji berabad-abad dengan produksi yang higienis, terlacak, dan siap ekspor.",

                pill_vision: "Visi",
                pill_mission: "Misi",
                pill_founder: "Kisah Pendiri",
                btn_close_panel: "Tutup ✕",

                vision_badge: "Visi Kami",
                vision_heading: "Mengubah Kearifan Botanikal Tradisional Menjadi Pengalaman Wellness Modern",
                vision_full_text: "Menjadi brand botanical wellness Indonesia yang dikenal secara global, melestarikan warisan herbal tradisional, memanfaatkan sumber daya alam secara berkelanjutan, serta mengubah kearifan botanikal tradisional menjadi pengalaman wellness inovatif untuk kehidupan modern.",
                vision_cap: "Akar Lokal. Standar Global.",
                vision_sub: "Tanah Karo — Mancanegara",

                mission_badge: "Misi Kami",
                mission_heading: "Enam Pilar Komitmen Botani Kami",
                mis_1: "Mengembangkan produk botanical wellness berkualitas yang terinspirasi dari kekayaan warisan herbal Sumatera Utara, khususnya kearifan tradisional masyarakat Karo.",
                mis_2: "Melestarikan, memperkenalkan, dan meningkatkan nilai pengetahuan botanikal asli Indonesia melalui inovasi, penelitian, dan pengembangan produk yang bertanggung jawab.",
                mis_3: "Memberdayakan masyarakat lokal, petani, dan pemasok botanikal melalui rantai pasok berkelanjutan serta penciptaan peluang ekonomi yang bermakna.",
                mis_4: "Menghadirkan produk wellness alami yang memadukan kearifan tradisional, standar kualitas, kebutuhan gaya hidup modern, dan pengadaan bahan yang bertanggung jawab.",
                mis_5: "Memperluas jangkauan produk botanical wellness Indonesia melalui kemitraan strategis, pengembangan pasar, dan peluang internasional.",
                mis_6: "Membangun hubungan yang lebih harmonis antara alam, budaya, dan kesejahteraan holistik melalui produk dan pengalaman brand kami.",
                mission_cap: "Rantai Nilai Botani Berkelanjutan",
                mission_sub: "Komunitas & Inovasi",

                founder_badge: "Kisah Pendiri",
                founder_title: "Warisan Racikan Tangan oleh Ibu Hj. Rosanna Sebayang",
                founder_desc1: "Terinspirasi oleh tradisi pengobatan leluhur Karo yang diwariskan turun-temurun di Tanah Karo, Ibu Hj. Rosanna Sebayang mulai meracik minyak herbal skala kecil menggunakan minyak kelapa hijau murni serta 60 jenis akar dan rempah asli.",
                founder_desc2: "Berawal dari ramuan keluarga tepercaya di Medan, kini tumbuh menjadi Maharani Karonese Herbs—menghormati pengetahuan herbal para tetuah Karo, memberdayakan petani Sumatera Utara, dan menghadirkan perawatan botani autentik Indonesia ke panggung global.",
                founder_cap_sub: "Warisan Botani Leluhur Karo",

                val1_t: "Keaslian",
                val1_d: "Setia pada kearifan botani Tanah Karo—diracik dari resep autentik 60 rempah dan tanaman asli yang diwariskan lintas generasi.",
                val2_t: "Kemurnian & Kualitas",
                val2_d: "Bebas bahan kimia berbahaya dengan ekstraksi higienis ketat, pengeringan terkontrol, dan standar mutu siap ekspor.",
                val3_t: "Keberlanjutan",
                val3_d: "Pengadaan bahan yang etis langsung dari petani kecil Sumatera Utara serta kemasan ramah lingkungan yang dapat terurai alami.",
                val4_t: "Integritas Kemitraan",
                val4_d: "Kolaborasi transparan dan tepercaya bagi toko ritel, spa mewah, layanan maklon/OEM, serta distributor B2B internasional.",

                prod_sub: "Produk Unggulan & Spesifikasi Lengkap",
                prod_title: "Koleksi Kesehatan Botani & Rempah",
                prod_lead: "Jelajahi empat lini produk khusus kami. Klik <strong>“Lihat Spesifikasi Lengkap”</strong> pada setiap produk untuk melihat komposisi bahan, manfaat, cara pakai, kemasan, dan opsi permintaan B2B.",
                cat_all: "Semua Produk (14)",
                cat_oil: "Minyak Herbal & Perawatan Tubuh",
                cat_bath: "Mandi Botani & Perawatan Diri",
                cat_aroma: "Aromaterapi",
                cat_ing: "Bahan Baku Botani",
                pill_natural: "100% Botani Alami",
                pill_b2b: "Siap Ritel & B2B",
                btn_specs: "Lihat Spesifikasi Lengkap",
                btn_inquiry: "Tanya Produk",

                her_sub: "Warisan Etnobotani Sumatera Utara",
                her_title: "Warisan Botani & Bahan Baku Kami",
                her_lead: "Kenali tanaman asli, ekosistem pegunungan vulkanik, dan tradisi penyembuhan Karo berusia ratusan tahun di balik setiap racikan kami.",
                her_tag1: "Warisan Budaya",
                her_c1_t: "Warisan Herbal Karo",
                her_c1_p1: "Selama berabad-abad, masyarakat Karo di dataran tinggi Bukit Barisan Sumatera Utara mempraktikkan kesehatan botani holistik—terutama <em>Oukup</em> (terapi uap herbal tradisional) dan <em>Erpangir Ku Lau</em> (ritual mandi rempah aromatik).",
                her_c1_p2: "Mengambil inspirasi dari kekayaan etnobotani yang hidup ini, Maharani Karonese Herbs menjaga kombinasi tanaman autentik—memadukan rimpang penghangat, dedaunan aromatik, dan buah hutan alami ke dalam perawatan diri modern.",
                her_tag2: "Terroir Vulkanik",
                her_c2_t: "Sumber Daya Botani Sumatera Utara",
                her_c2_p1: "Tanah vulkanik kaya mineral dan iklim mikro dataran tinggi tropis Sumatera Utara menghasilkan minyak atsiri dan rempah aromatik dengan khasiat luar biasa.",
                her_c2_p2: "Kami bermitra langsung dengan petani di Karo, Deli Serdang, dan sekitarnya untuk menjamin kejelasan asal-usul, kandungan fitonutrien terbaik, serta panen yang berkelanjutan.",
                ing_tag: "Botani Utama 01",
                ing1_t: "Cekala & Kincung",
                ing1_d: "<strong>Asal:</strong> Dataran Tinggi Karo, Sumatera Utara.<br><strong>Karakteristik & Kegunaan:</strong> Buah dan bunga kecombrang beraroma segar-sitrun yang dikeringkan pada suhu rendah untuk menjaga aroma alami bagi bumbu kuliner dan ekstrak botani.",
                ing_tag2: "Botani Utama 02",
                ing2_t: "60 Rempah Pilihan Karo",
                ing2_d: "<strong>Asal:</strong> Hutan Dataran Tinggi Sumatera Utara.<br><strong>Karakteristik & Kegunaan:</strong> Sinergi jahe merah, lengkuas, kunyit, cengkeh, pala, dan akar hutan yang diinfus ke dalam minyak kelapa hijau untuk kehangatan tubuh.",
                ing_tag3: "Botani Utama 03",
                ing3_t: "Serai Wangi",
                ing3_d: "<strong>Asal:</strong> Perkebunan Sumatera Utara.<br><strong>Karakteristik & Kegunaan:</strong> Disuling dengan uap menghasilkan minyak atsiri segar yang digunakan pada diffuser rotan, sabun alami, dan aktivator Aroma Purun.",
                ing_tag4: "Botani Utama 04",
                ing4_t: "Kemiri & Kelapa Hijau",
                ing4_d: "<strong>Asal:</strong> Kebun Petani Sumatera.<br><strong>Karakteristik & Kegunaan:</strong> Minyak kemiri olahan dingin dan minyak kelapa hijau murni yang kaya nutrisi sebagai dasar perawatan rambut dan kulit.",

                b2b_eyebrow: "Program Perdagangan Global & Kemitraan",
                b2b_title: "Grosir, Distributor & Ekspor B2B",
                b2b_lead: "Bermitralah dengan Maharani Karonese Herbs untuk menghadirkan produk kesehatan botani asli Indonesia dan rempah Sumatera Utara ke spa, butik kesehatan, ritel khusus, dan pasar internasional.",
                b2b1_t: "Pasokan Grosir & Ritel",
                b2b1_d: "Harga grosir berjenjang yang kompetitif untuk toko kesehatan, apotek, hotel, dan jaringan spa di Indonesia maupun mancanegara.",
                b2b2_t: "Distributor & Ekspor",
                b2b2_d: "Kemitraan distributor eksklusif wilayah/negara dengan dukungan dokumen ekspor lengkap (COA, MSDS, Phytosanitary, COO).",
                b2b3_t: "Bahan Baku Curah & OEM",
                b2b3_d: "Pasokan curah Cekala kering, Bunga Kincung, Cekala Bubuk, Minyak Serai Wangi, serta kustomisasi merek sendiri (Private Label / OEM).",
                b2b_moq: "<strong>Informasi MOQ:</strong> Grosir Ritel mulai dari <strong>24 unit/SKU</strong> • Private Label / OEM mulai dari <strong>250 unit/SKU</strong> • Bahan Baku Botani Curah mulai dari <strong>5 kg – 25 kg</strong>.",
                b2b_btn1: "Minta Katalog Grosir",
                b2b_btn2: "Minta Penawaran Harga",

                qs_sub: "Standar & Tanggung Jawab",
                qs_title: "Kualitas, Produksi & Keberlanjutan",
                qs_lead: "Setiap batch mencerminkan standar manufaktur yang disiplin dan komitmen mendalam terhadap komunitas petani Sumatera Utara.",
                q_title: "Standar Kualitas & Produksi",
                q_1: "<strong>Pengembangan Produk:</strong> Formulasi tradisional Karo berbasis riset yang disempurnakan untuk stabilitas, keamanan, dan kenyamanan sensori.",
                q_2: "<strong>Proses Produksi:</strong> Maserasi herbal suhu rendah, penyulingan uap, dan pengeringan higienis untuk mempertahankan senyawa aktif botani.",
                q_3: "<strong>Kontrol Kualitas & Penanganan:</strong> Sortasi bahan baku bertahap, uji kadar air (<10% untuk rempah kering), dan pengemasan botol steril.",
                q_4: "<strong>Kemasan & Ketertelusuran:</strong> Botol kaca/PET amber pelindung UV, kantong kraft kedap udara, serta pelacakan asal bahan per batch.",
                q_5: "<strong>Sertifikasi & Perizinan:</strong> Badan usaha resmi terdaftar (NIB/UMKM) dengan jalur kepatuhan Halal, P-IRT/BPOM, dan dukungan uji lab ekspor.",
                s_title: "Keberlanjutan & Dampak Komunitas",
                s_1: "<strong>Sumber Botani Lokal:</strong> Kemitraan langsung dengan petani rempah dan pengumpul herbal di Tanah Karo dan Sumatera Utara.",
                s_2: "<strong>Mendukung Produsen Lokal:</strong> Harga beli yang adil di tingkat petani dan komitmen pembelian jangka panjang bagi keluarga petani kecil.",
                s_3: "<strong>Pemberdayaan Masyarakat:</strong> Menciptakan lapangan kerja lokal dalam sortasi botani, kerajinan anyaman tradisional (kotak Purun), dan pengemasan.",
                s_4: "<strong>Pelestarian Budaya:</strong> Mendokumentasikan dan melestarikan warisan herbal Karo (Oukup, Erpangir, Cekala) untuk generasi mendatang.",
                s_5: "<strong>Pengadaan Bertanggung Jawab:</strong> Akar dan tanaman hutan dipanen menggunakan metode regeneratif yang tidak merusak ekosistem.",

                con_sub: "Terhubung Dengan Tim Kami",
                con_title: "Hubungi Kami",
                con_lead: "Hubungi kami untuk pertanyaan produk, katalog grosir, kemitraan distributor, atau penawaran ekspor internasional.",
                con_email_lbl: "Email Bisnis",
                con_addr_lbl: "Alamat",
                con_addr_val: "Medan, Sumatera Utara, Indonesia",
                con_map_hint: "Buka di Google Maps ↗",
                inq_heading: "Kirim Permintaan Bisnis atau Produk",
                inq_sub: "Pilih kategori permintaan Anda di bawah ini dan tim kami akan segera merespons.",
                inq_type_lbl: "Jenis Permintaan *",
                inq_opt1: "Pertanyaan Umum / Produk",
                inq_opt2: "Permintaan Grosir (Wholesale)",
                inq_opt3: "Minta Katalog Grosir",
                inq_opt4: "Permintaan Kemitraan Distributor",
                inq_opt5: "Permintaan Ekspor Internasional",
                inq_opt6: "Minta Penawaran Harga (Curah / OEM)",
                inq_name_lbl: "Nama Lengkap *",
                inq_name_ph: "Masukkan nama lengkap Anda...",
                inq_comp_lbl: "Nama Perusahaan / Toko",
                inq_comp_ph: "Nama perusahaan atau merek ritel...",
                inq_country_lbl: "Negara / Kota",
                inq_country_ph: "Contoh: Indonesia, Singapura, Malaysia...",
                inq_email_lbl: "Email Bisnis *",
                inq_wa_lbl: "Nomor WhatsApp / Telepon",
                inq_prod_lbl: "Produk yang Diminati",
                inq_prod_ph: "Contoh: Minyak Herbal Karo, Cekala Kering, Diffuser...",
                inq_msg_lbl: "Pesan / Kebutuhan Jumlah *",
                inq_msg_ph: "Ceritakan perkiraan jumlah pesanan, tujuan kemitraan, atau pertanyaan Anda...",
                inq_submit: "Kirim Permintaan",
                rev_sub: "Testimoni Pelanggan & Mitra",
                rev_title: "Review Produk & Website",
                rev_form_t: "Bagikan Ulasan Anda",
                rev_name_lbl: "Nama Anda",
                rev_name_ph: "Masukkan nama Anda...",
                rev_rate_lbl: "Penilaian",
                rev_opt5: "★★★★★ (5/5 - Kualitas Luar Biasa & Aroma Alami)",
                rev_opt4: "★★★★☆ (4/5 - Sangat Baik)",
                rev_opt3: "★★★☆☆ (3/5 - Baik)",
                rev_opt2: "★★☆☆☆ (2/5 - Cukup)",
                rev_opt1: "★☆☆☆☆ (1/5 - Kurang)",
                rev_com_lbl: "Komentar",
                rev_com_ph: "Bagikan pengalaman Anda menggunakan produk Maharani Karonese Herbs...",
                rev_submit: "Kirim Review",
                m_wa_btn: "Pesan Ritel via WhatsApp",
                m_b2b_btn: "Kirim Permintaan Grosir / B2B",
                m_lbl_ing: "Deskripsi Produk",
                m_lbl_ben: "Manfaat Produk",
                m_lbl_dir: "Cara Penggunaan",
                m_lbl_size: "Ukuran / Berat Bersih",
                m_lbl_pack: "Informasi Kemasan",
                m_lbl_spec: "Spesifikasi Produk"
            }
        };

        const categoryTranslationsID = {
            "Herbal Oil & Body Care": "Minyak Herbal & Perawatan Tubuh",
            "Botanical Bath & Self-Care": "Mandi Botani & Perawatan Diri",
            "Aromatherapy": "Aromaterapi",
            "Botanical Ingredients": "Bahan Baku Botani"
        };

        const productTranslationsID = {
            "Maharani Herbal Care Oil (100 ml)": {
                name: "Minyak Kesehatan Herbal Maharani ",
                description: "Minyak herbal tradisional Karo premium yang diracik dari minyak kelapa hijau murni dan diinfus dengan 60 jenis rempah pilihan Sumatera Utara serta minyak atsiri murni untuk kesehatan tubuh menyeluruh setiap hari.",
                ingredients: "Minyak Kelapa Hijau (Cocos Nucifera), Jahe Merah, Kunyit, Serai Wangi, Kencur, Cengkeh, serta 60 Ekstrak Rempah Tradisional Karo.",
                benefits: "Membantu meredakan pegal dan kelelahan otot, menghangatkan tubuh secara alami, memberikan efek relaksasi, menutrisi kulit, serta membantu pemulihan tubuh setelah beraktivitas.",
                directions: "Oleskan secukupnya pada bagian tubuh yang diinginkan dan pijat lembut dengan gerakan memutar hingga meresap. Hanya untuk pemakaian luar.",
                net_weight: "100 ml / 3.38 fl. oz",
                packaging_info: "Botol Pump PET Amber Gelap dengan Segel Keamanan & Label Standar Ekspor",
                specifications: "100% Bahan Alami • Tanpa Pewangi Sintetis • Bebas Paraben • Masa Simpan: 24 Bulan • Asal: Medan & Dataran Tinggi Karo, Indonesia"
            },
            "Maharani Herbal Care Oil – Dropper": {
                name: "Minyak Kesehatan Herbal  – Botol Tetes",
                description: "Formulasi khas 60 rempah Karo yang dikemas dalam botol pipet tetes higienis untuk aplikasi yang lebih terarah dan praktis dibawa bepergian.",
                ingredients: "Minyak Kelapa Hijau Murni, 60 Akar & Rempah Asli Karo, Minyak Atsiri Serai Wangi & Cengkeh Murni.",
                benefits: "Meredakan ketegangan pada pelipis, leher, dan persendian secara terarah; memberikan kehangatan botani yang menenangkan.",
                directions: "Teteskan 2–4 tetes ke ujung jari atau langsung pada area kulit yang membutuhkan, lalu pijat perlahan.",
                net_weight: "20 ml / 0.67 fl. oz",
                packaging_info: "Botol Kaca Amber Pelindung UV dengan Tutup Pipet Tetes",
                specifications: "100% Infusi Herbal Murni • Praktis Dibawa Bepergian • Masa Simpan: 24 Bulan • Buatan Sumatera Utara"
            },
            "Maharani Herbal Care Oil – Roll On": {
                name: "Minyak Kesehatan Herbal – Roll On ",
                description: "Varian roll-on praktis berukuran saku dari Maharani Herbal Care Oil dengan 60 rempah Karo, dirancang untuk pemakaian cepat tanpa tumpah saat perjalanan atau bekerja.",
                ingredients: "Minyak Kelapa Hijau Murni, 60 Ekstrak Botani Karo, Minyak Serai Wangi, Kayu Putih & Esens Rempah.",
                benefits: "Memberikan aroma menenangkan seketika, meredakan lelah perjalanan, mengurangi kaku otot ringan, dan menyegarkan pikiran.",
                directions: "Oleskan menggunakan roll-on pada pelipis, tengkuk, pergelangan tangan, atau area yang membutuhkan kehangatan.",
                net_weight: "10 ml / 0.33 fl. oz",
                packaging_info: "Botol Kaca Amber Roll-On dengan Tutup Hitam Anti-Bocor",
                specifications: "Ukuran Saku Praktis • Tanpa Pengawet Buatan • Masa Simpan: 24 Bulan"
            },
            "Karonese Massage Oil ": {
                name: "Minyak Pijat Karo",
                description: "Minyak pijat botani kaya nutrisi yang diformulasikan untuk relaksasi mendalam dan terapi spa. Memadukan minyak nabati perasan dingin dengan rempah penghangat khas Karo.",
                ingredients: "Minyak Kelapa Murni, Minyak Kemiri, Ekstrak Rimpang Jahe, Minyak Serai Wangi, serta Botani Sitrun & Lavender.",
                benefits: "Melemaskan otot tegang secara mendalam, menjaga kelembutan kulit, memberikan kehangatan tahan lama, dan menenangkan pikiran.",
                directions: "Hangatkan minyak secukupnya di telapak tangan lalu pijatkan ke seluruh tubuh dengan gerakan memanjang dan lembut.",
                net_weight: "250 ml / 8.45 fl. oz",
                packaging_info: "Botol Apothecary Amber 250 ml dengan Tutup Press-Top (Tersedia Kemasan Galon Spa)",
                specifications: "Kualitas Spa & Perhotelan • Tidak Lengket • Bebas Paraben & Minyak Mineral • Masa Simpan: 24 Bulan"
            },
            "Kemiri Oil (Candlenut Hair & Scalp Oil)": {
                name: "Minyak Kemiri Murni (Perawatan Rambut & Kulit Kepala)",
                description: "Diekstrak secara alami dari biji kemiri pilihan Sumatera Utara (Aleurites moluccanus) untuk menutrisi akar rambut, memperkuat helai rambut, dan mengembalikan kilau hitam alami.",
                ingredients: "100% Minyak Biji Kemiri Murni (Aleurites Moluccanus).",
                benefits: "Menutrisi folikel rambut, membantu mengurangi kerontokan dan rambut patah, melembapkan kulit kepala kering, serta memberi kilau alami.",
                directions: "Oleskan merata pada kulit kepala dan batang rambut 30–60 menit sebelum keramas, pijat lembut, lalu bilas hingga bersih.",
                net_weight: "100 ml / 3.38 fl. oz",
                packaging_info: "Botol Pump Hijau Gelap/Amber 100 ml untuk Menjaga Kesegaran Minyak",
                specifications: "Minyak Murni Bahan Tunggal • Olahan Dingin • Bebas Heksana • Masa Simpan: 18 Bulan"
            },
            "Tea Bath Erpangir (50 gr)": {
                name: "Rempah Mandi Herbal Erpangir ",
                description: "Seduhan mandi herbal autentik Karo yang diracik dari dedaunan aromatik kering, akar rempah, dan jeruk purut yang terinspirasi dari tradisi penyucian Erpangir Ku Lau.",
                ingredients: "Daun & Kulit Jeruk Purut (Citrus Hystrix), Serai, Daun Pandan, Kunyit, dan Rempah Aromatik Khas Karo.",
                benefits: "Menyegarkan tubuh yang lelah, menenangkan suasana hati melalui aromaterapi uap alami, menghaluskan kulit, dan memulihkan energi.",
                directions: "Seduh kantong herbal dalam 2–3 liter air mendidih selama 10–15 menit. Campurkan air seduhan ke dalam air hangat untuk berendam atau bilasan terakhir.",
                net_weight: "50 gr / 1.76 oz",
                packaging_info: "Standing Pouch Kraft Food-Grade dengan Klip Penutup & Pelindung Kelembapan",
                specifications: "100% Botani Kering Alami • Tanpa Pewarna Sintetis • Formula Warisan Tradisional Karo"
            },
            "Botanical Aroma Purun (Herbal Bath & Space Blend)": {
                name: "Pengharum Ruangan Purun",
                description: "Paduan artistik daun pandan kering, serai, kulit jeruk purut, kuncup mawar, dan bunga kenanga yang dilengkapi aktivator minyak atsiri serai wangi untuk ritual mandi atau pengharum ruangan.",
                ingredients: "Daun Pandan Kering, Serai, Kulit Jeruk Purut, Kuncup Mawar, Bunga Kenanga, Minyak Atsiri Serai Wangi Murni (20 ml).",
                benefits: "Menghilangkan bau tidak sedap secara alami, meredakan kelelahan mental, dan menciptakan suasana spa alami tanpa pengharum kimia.",
                directions: "Semprotkan 3–5 kali aktivator serai wangi ke atas rempah kering di dalam kotak anyaman purun atau campurkan rempah ke dalam air mandi hangat.",
                net_weight: "Campuran Botani + Botol Semprot Aktivator 20 ml",
                packaging_info: "Kotak Anyaman Purun Asli Sumatera Utara + Botol Mist 20 ml",
                specifications: "Kemasan Kerajinan Ramah Lingkungan • 100% Simplisia Alami • Terurai Secara Alami"
            },
            "Botanical Soap – Serai Wangi": {
                name: "Sabun Batang – Serai Wangi",
                description: "Sabun batang herbal alami proses dingin yang diperkaya minyak atsiri serai wangi Sumatera dan minyak nabati untuk membersihkan serta menyegarkan kulit secara lembut.",
                ingredients: "Minyak Kelapa, Minyak Sawit Lestari, Minyak Zaitun, Air, Natrium Hidroksida, Minyak Atsiri Serai Wangi Murni.",
                benefits: "Membersihkan kotoran dan minyak berlebih dengan lembut, menjaga kelembapan kulit, serta memberikan aroma herbal segar.",
                directions: "Busakan sabun pada tangan atau spons mandi yang basah, usapkan ke seluruh tubuh, lalu bilas dengan air hingga bersih.",
                net_weight: "100 gr / 3.52 oz",
                packaging_info: "Pembungkus Ramah Lingkungan dengan Label Kertas Botani",
                specifications: "Bebas Paraben • Bebas SLS/SLES • Tidak Diuji pada Hewan • Cocok untuk Mandi Sehari-hari"
            },
            "Botanical Reed Diffuser – Serai Wangi": {
                name: "Pengharum Ruangan – Serai Wangi (100 ml)",
                description: "Pengharum ruangan alami tanpa api berbahan minyak serai wangi Sumatera untuk menyegarkan ruangan secara terus-menerus, menenangkan pikiran, dan membantu mengusir nyamuk secara alami.",
                ingredients: "Minyak Atsiri Serai Wangi Murni (Cymbopogon Nardus), Pelarut Diffuser Nabati Ramah Lingkungan.",
                benefits: "Menenangkan pikiran, menyegarkan udara ruangan, membantu mengusir nyamuk secara alami, dan memberikan aroma tahan lama.",
                directions: "Masukkan 4–6 batang stik rotan ke dalam botol kaca amber. Balik posisi stik seminggu sekali untuk menyegarkan intensitas aroma.",
                net_weight: "100 ml / 3.38 fl. oz",
                packaging_info: "Botol Kaca Apothecary Amber + Stik Rotan Alami + Kotak Kemasan",
                specifications: "Bebas Phthalate • Aman untuk Rumah, Kantor, Hotel & Spa • Ketahanan: 4–6 Minggu"
            },
            "Maharani Aromatherapy Candle": {
                name: "Lilin Aroma Maharani ",
                description: "Lilin aromaterapi tuang tangan berbahan 100% lilin kedelai (soy wax) dan paduan minyak atsiri murni untuk menciptakan suasana hangat dan tenang saat beristirahat.",
                ingredients: "100% Lilin Kedelai Alami (Soy Wax), Paduan Minyak Atsiri Botani Murni, Sumbu Katun Bebas Timbal.",
                benefits: "Pembakaran bersih tanpa asap hitam; membantu relaksasi mendalam; memperindah suasana kamar tidur dan ruang spa.",
                directions: "Potong sumbu hingga 5 mm sebelum dinyalakan. Nyalakan selama 2–3 jam per sesi hingga permukaan lilin mencair merata.",
                net_weight: "150 gr / 5.29 oz",
                packaging_info: "Toples Kaca Amber dengan Tutup Ulir Logam Emas",
                specifications: "100% Soy Wax • Bebas Paraben & Parafin • Waktu Bakar: ±30–35 Jam • Buatan Tangan di Indonesia"
            },
            "Essential Oil – Serai Wangi (30 ml)": {
                name: "Minyak Pengharum – Serai Wangi (30 ml)",
                description: "Minyak atsiri murni hasil penyulingan uap dari tanaman serai wangi Sumatera Utara (Cymbopogon nardus), menghadirkan aroma sitrun-herbal yang segar dan membangkitkan semangat.",
                ingredients: "100% Minyak Atsiri Serai Wangi Murni (Cymbopogon Nardus).",
                benefits: "Meningkatkan suasana hati, menyegarkan udara melalui diffuser ultrasonik, pengusir serangga alami, serta mudah dicampur dengan minyak pijat.",
                directions: "Teteskan 5–8 tetes ke dalam aroma diffuser atau encerkan 1–2% dengan minyak pembawa (carrier oil) untuk pijat.",
                net_weight: "30 ml / 1.01 fl. oz",
                packaging_info: "Botol Kaca Amber Euro-Dropper dengan Tutup Pengaman",
                specifications: "100% Minyak Atsiri Murni • Tanpa Pengencer • Kualitas Teruji • Asal: Sumatera Utara"
            },
            "Cekala Kering (Dried Torch Ginger Fruit)": {
                name: "Cekala Kering (Buah Asam Cekala / Kecombrang)",
                description: "Rempah khas Sumatera Utara dari buah kecombrang kering (Etlingera elatior), terkenal dengan aroma khas dan rasa asam-segar alami untuk kuliner tradisional maupun industri makanan.",
                ingredients: "100% Buah Kecombrang / Asam Cekala Kering Murni (Etlingera Elatior).",
                benefits: "Memberikan cita rasa asam-aromatik autentik khas Karo pada sup, hidangan laut, saus, dan seduhan herbal dengan daya simpan panjang.",
                directions: "Rendam dalam air hangat selama 10 menit atau masukkan langsung saat memasak kuah, gulai, dan bumbu marinasi.",
                net_weight: "100 gr (Tersedia Karung Ekspor Curah 5 kg – 25 kg)",
                packaging_info: "Standing Pouch Kraft Foil Kedap Udara dengan Klip Penutup",
                specifications: "Kadar Air < 10% • 100% Alami • Tanpa Pengawet atau Bahan Tambahan • Asal: Dataran Tinggi Karo"
            },
            "Bunga Kincung Kering (Dried Torch Ginger Flower)": {
                name: "Bunga Kincung Kering (Bunga Kecombrang)",
                description: "Kuncup bunga kecombrang pilihan yang dipanen dan dikeringkan pada suhu rendah untuk menjaga aroma floral-sitrun bagi bumbu kuliner gourmet dan ekstraksi botani.",
                ingredients: "100% Kuncup Bunga Kecombrang Kering Murni (Etlingera Elatior).",
                benefits: "Kaya antioksidan alami dan minyak atsiri aromatik; memperkaya cita rasa masakan tradisional, teh herbal, dan campuran rempah.",
                directions: "Gunakan utuh atau diremahkan dalam masakan, bumbu tabur, atau seduhan herbal.",
                net_weight: "100 gr (Tersedia Pasokan Curah B2B)",
                packaging_info: "Standing Pouch Kraft Pengunci Aroma",
                specifications: "100% Simplisia Botani Murni • Bebas Aditif • Masa Simpan: 18 Bulan"
            },
            "Cekala Bubuk (Dried Torch Ginger Powder)": {
                name: "Cekala Bubuk (Bubuk Buah Asam Cekala)",
                description: "Bubuk rempah halus yang diolah dari buah cekala kering Sumatera Utara, menawarkan kepraktisan larut dan rasa asam-aromatik yang konsisten untuk dapur komersial maupun industri pangan.",
                ingredients: "100% Buah Asam Cekala Kering Giling Halus (Etlingera Elatior).",
                benefits: "Bumbu siap pakai tanpa ampas, penyebaran rasa merata, dan masa simpan lama.",
                directions: "Tambahkan 1–2 sendok teh langsung ke dalam bumbu marinasi, dry rub, sup, saus, atau formulasi makanan.",
                net_weight: "100 gr (Tersedia Kemasan Industri Curah)",
                packaging_info: "Pouch Kraft Tersegel Kedap Kelembapan",
                specifications: "Bubuk Halus • 100% Rempah Tunggal Murni • Tanpa Bahan Anti-Gumpal • Asal: Sumatera Utara"
            },
            // ===== TAMBAHAN: MAHARANI BOTANICAL COMPRESS =====
            // Ganti kunci di bawah ini dengan nama produk persis seperti di database jika berbeda
            "Maharani Botanical Compress": {
                name: "Kompres Botani Maharani",
                description: "Kompres botani terinspirasi metode Sembur tradisional Karo, memadukan bahan botanikal pilihan untuk kehangatan yang nyaman dan pengalaman relaksasi sebagai bagian dari ritual perawatan tubuh.",
                ingredients: "",
                benefits: "Memberikan kehangatan yang nyaman dan membantu relaksasi sebagai bagian dari ritual perawatan tubuh.",
                directions: "Gunakan sesuai petunjuk pada kemasan. Hanya untuk pemakaian luar.",
                net_weight: "-",
                packaging_info: "-",
                specifications: "100% Bahan Botani Alami • Terinspirasi Warisan Herbal Karo • Asal: Sumatera Utara, Indonesia"
            }
        };

        // ================= KOMPOSISI TERBARU (SPESIFIKASI LENGKAP) =================
        const herbalCareOil = {
            id: "Maharani Herbal Care Oil\n\nTerinspirasi dari warisan pengetahuan herbal masyarakat Karo, perpaduan botanikal ini menghadirkan kekayaan alam dan tradisi herbal Indonesia dalam produk minyak perawatan tubuh yang mendukung ritual wellness sehari-hari.\nNature. Heritage. Wellness.",
            en: "Maharani Herbal Care Oil\n\nInspired by the herbal knowledge heritage of the Karo people, this botanical blend brings the richness of nature and Indonesian herbal tradition into a body care oil that supports daily wellness rituals.\nNature. Heritage. Wellness."
        };

        const compositionOverrides = {
            "Maharani Herbal Care Oil (100 ml)": herbalCareOil,
            "Maharani Herbal Care Oil – Dropper": herbalCareOil,
            "Maharani Herbal Care Oil – Roll On": herbalCareOil,

            "Karonese Massage Oil (250 ml)": {
                id: "Maharani Massage Oil merupakan perpaduan minyak Karo tradisional, almond oil, olive oil, dan aromaterapi pilihan. Dirancang untuk memberikan kenyamanan saat pemijatan, membantu melembutkan kulit, serta menghadirkan sensasi relaksasi melalui perpaduan minyak botanikal dan aroma alami.\nTerinspirasi dari warisan herbal Karo dan dipadukan dengan minyak nabati pilihan untuk pengalaman perawatan tubuh yang menyatu dengan alam.",
                en: "Maharani Massage Oil is a blend of traditional Karo oil, almond oil, olive oil, and selected aromatherapy. Designed to provide comfort during massage, help soften the skin, and deliver a relaxing sensation through a combination of botanical oils and natural aromas.\nInspired by Karo herbal heritage and combined with selected plant-based oils for a body care experience in harmony with nature."
            },

            "Tea Bath Erpangir (50 gr)": {
                id: "Maharani Erpangir Tea Bath terinspirasi dari ritual mandi Erpangir masyarakat Karo yang berakar pada warisan budaya dan kearifan lokal. Diracik dari perpaduan herbal kering, dedaunan aromatik, rempah, dan bunga, produk ini menghadirkan pengalaman mandi yang menyegarkan dan menenangkan, menghubungkan alam, warisan budaya, dan perawatan diri yang penuh kesadaran.\n\nBahan Botanikal:\nSerai\nDaun Pandan\nJahe\nKulit Jeruk Purut\nDaun Sirih\nLengkuas\nKelopak Mawar\nBunga Kenanga\nBunga Melati\n\nTerinspirasi dari warisan botanikal Karo, produk ini membawa ritual mandi tradisional ke dalam pengalaman perawatan diri botanikal yang modern.\nNature. Heritage. Wellness.",
                en: "Maharani Erpangir Tea Bath is inspired by the traditional Erpangir bathing ritual of the Karo people, rooted in cultural heritage and indigenous wisdom. Crafted from a blend of dried herbs, aromatic leaves, spices, and flowers, it offers a refreshing and calming bathing experience that connects nature, cultural heritage, and mindful self-care.\n\nBotanical Ingredients:\nLemongrass\nPandan Leaves\nGinger\nKaffir Lime Peel\nBetel Leaves\nGalangal\nRose Petals\nYlang-Ylang Flowers\nJasmine Flowers\n\nInspired by Karo botanical heritage, it brings a traditional bathing ritual into a modern botanical self-care experience.\nNature. Heritage. Wellness."
            },

            "Botanical Aroma Purun (Herbal Bath & Space Blend)": {
                id: "Maharani Aroma Purun merupakan produk aromatik botanikal yang terinspirasi dari kekayaan tumbuhan aromatik Sumatera Utara. Diracik dari pandan, serai, kulit jeruk purut, mawar, dan kenanga, menghadirkan perpaduan aroma alami yang lembut, menyegarkan, dan menenangkan.\nDikemas dengan sentuhan purun, kerajinan alami yang mencerminkan kekayaan material dan budaya Nusantara, produk ini menghadirkan harmoni antara botanikal, tradisi, dan pengalaman aromatik untuk ruang Anda.",
                en: "Maharani Aroma Purun is a botanical aromatic product inspired by the rich aromatic plants of North Sumatra. Crafted from pandan, lemongrass, kaffir lime peel, rose, and ylang-ylang, it delivers a gentle, refreshing, and calming blend of natural aromas.\nPackaged with a touch of purun, a natural craft reflecting the material and cultural richness of the archipelago, this product brings harmony between botanicals, tradition, and aromatic experience to your space."
            },

            "Botanical Soap – Serai Wangi": {
                id: "Maharani Citronella Soap Bar merupakan sabun berbasis botanikal dengan aroma alami serai wangi yang memberikan sensasi menyegarkan saat mandi. Menghadirkan aroma khas citronella yang segar dan menenangkan, untuk melengkapi ritual perawatan kulit sehari-hari dengan sentuhan alam.\nTerinspirasi dari kekayaan botanikal Indonesia, sabun ini menghadirkan pengalaman mandi yang sederhana, menyegarkan, dan aromatik.",
                en: "Maharani Citronella Soap Bar is a botanical-based soap with the natural aroma of citronella that gives a refreshing sensation while bathing. It brings the distinctive, fresh, and calming scent of citronella to complement your daily skincare ritual with a touch of nature.\nInspired by Indonesia's botanical richness, this soap offers a simple, refreshing, and aromatic bathing experience."
            },

            "Botanical Reed Diffuser – Serai Wangi": {
                id: "Maharani Citronella Diffuser menggunakan minyak serai wangi murni dengan kandungan citronella sebesar 42%, menghadirkan aroma segar, khas, dan alami untuk ruang Anda. Aroma serai wangi dikenal luas dalam penggunaan aromatik dan menjadi pilihan untuk menciptakan suasana ruang yang menyegarkan dan nyaman.\nTerinspirasi dari kekayaan botanikal Indonesia, produk ini menghadirkan kesederhanaan bahan alami dalam pengalaman aromatik sehari-hari.",
                en: "Maharani Citronella Diffuser uses pure citronella oil with a 42% citronella content, bringing a fresh, distinctive, and natural aroma to your space. The scent of citronella is widely known in aromatic use and is a choice for creating a refreshing and comfortable atmosphere.\nInspired by Indonesia's botanical richness, this product brings the simplicity of natural ingredients into everyday aromatic experiences."
            },

            "Essential Oil – Serai Wangi (30 ml)": {
                id: "Maharani Citronella Essential Oil merupakan minyak esensial serai wangi dengan aroma segar, khas, dan alami. Dikenal dalam tradisi aromatik dan pemanfaatan botanikal, serai wangi menghadirkan karakter aroma yang menyegarkan untuk berbagai kebutuhan aromaterapi, perawatan aromatik, dan pengembangan produk berbasis botanikal.\nDiproduksi dengan mengangkat kekayaan tanaman aromatik Indonesia, menghadirkan esensi alam dalam pengalaman aromatik sehari-hari.",
                en: "Maharani Citronella Essential Oil is a citronella essential oil with a fresh, distinctive, and natural aroma. Known in aromatic traditions and botanical use, citronella offers a refreshing scent for various aromatherapy needs, aromatic care, and botanical-based product development.\nProduced by highlighting Indonesia's rich aromatic plants, it brings the essence of nature into everyday aromatic experiences."
            },

            "Cekala Kering (Dried Torch Ginger Fruit)": {
                id: "Maharani Cekala Kering merupakan bahan botanikal alami yang berasal dari buah cekala (Etlingera elatior), tanaman aromatik khas yang dikenal dalam tradisi kuliner dan pemanfaatan botanikal Sumatera Utara. Diproses melalui pengeringan untuk mempertahankan karakter alami bahan, cekala kering memiliki aroma khas dan berpotensi digunakan sebagai bahan kuliner, racikan herbal tradisional, serta pengembangan produk botanikal.\nBerasal dari kekayaan botanikal Sumatera Utara, cekala membawa nilai tradisi, identitas lokal, dan potensi bahan alami Indonesia.",
                en: "Maharani Cekala Kering is a natural botanical ingredient derived from the cekala fruit (Etlingera elatior), a distinctive aromatic plant known in the culinary and botanical traditions of North Sumatra. Processed through drying to preserve its natural character, dried cekala has a distinctive aroma and can be used as a culinary ingredient, in traditional herbal preparations, and in botanical product development.\nOriginating from the botanical richness of North Sumatra, cekala carries tradition, local identity, and the potential of Indonesian natural ingredients."
            },

            "Bunga Kincung Kering (Dried Torch Ginger Flower)": {
                id: "Maharani Bunga Kincung merupakan bahan botanikal alami yang berasal dari bunga kecombrang (Etlingera elatior), tanaman aromatik yang dikenal dalam tradisi kuliner dan pemanfaatan botanikal masyarakat Sumatera Utara. Diproses melalui pengeringan untuk mempertahankan karakter alami bahan, bunga kincung memiliki aroma khas dan dapat dimanfaatkan dalam aplikasi kuliner, racikan tradisional, serta pengembangan produk berbasis botanikal.\nMengangkat kekayaan tumbuhan lokal Sumatera Utara, bunga kincung merepresentasikan keunikan botanikal Indonesia, tradisi, dan potensi sumber daya alam.",
                en: "Maharani Bunga Kincung is a natural botanical ingredient derived from the torch ginger flower (Etlingera elatior), an aromatic plant known in the culinary and botanical traditions of North Sumatra. Processed through drying to preserve its natural character, bunga kincung has a distinctive aroma and can be used in culinary applications, traditional preparations, and botanical-based product development.\nHighlighting the richness of North Sumatra's local plants, bunga kincung represents Indonesia's botanical uniqueness, tradition, and natural resource potential."
            },

            "Cekala Bubuk (Dried Torch Ginger Powder)": {
                id: "Maharani Cekala Powder merupakan bubuk botanikal yang diolah dari buah cekala (Etlingera elatior), tanaman aromatik yang menjadi bagian dari kekayaan kuliner dan tradisi herbal Sumatera Utara. Diproses melalui pengeringan dan penghalusan, cekala bubuk mempertahankan karakter aroma khasnya dan menawarkan kemudahan penggunaan untuk berbagai aplikasi kuliner, racikan tradisional, serta pengembangan produk berbasis botanikal.\nMengangkat kekayaan botanikal lokal, cekala menghadirkan karakter bahan alami yang berakar pada tradisi dan identitas Sumatera Utara.",
                en: "Maharani Cekala Powder is a botanical powder processed from the cekala fruit (Etlingera elatior), an aromatic plant that is part of the culinary richness and herbal tradition of North Sumatra. Processed through drying and fine grinding, cekala powder retains its distinctive aroma and offers ease of use for various culinary applications, traditional preparations, and botanical-based product development.\nHighlighting local botanical richness, cekala presents the character of natural ingredients rooted in the tradition and identity of North Sumatra."
            }
        };

        const compressDescription = {
            id: "Maharani Botanical Compress terinspirasi dari praktik perawatan tubuh tradisional Karo, khususnya metode Sembur, pendekatan tradisional yang berakar pada penggunaan bahan botanikal dan pengetahuan herbal turun-temurun.\nBerangkat dari metode Sembur tradisional Karo, Maharani Botanical Compress memadukan bahan-bahan botanikal pilihan dalam bentuk kompres, dirancang untuk memberikan kehangatan yang nyaman dan pengalaman relaksasi sebagai bagian dari ritual perawatan tubuh.\nBerakar pada kearifan tradisional Karo dan kekayaan botanikal Sumatera Utara, Maharani Botanical Compress membawa inspirasi praktik herbal leluhur ke dalam pengalaman wellness modern.\nNature. Heritage. Wellness.",
            en: "Maharani Botanical Compress is inspired by traditional Karo body care practices, particularly the Sembur method, a traditional approach rooted in the use of botanical ingredients and generations of herbal knowledge.\nDrawing inspiration from the traditional Karo Sembur method, Maharani Botanical Compress brings together selected botanicals in a compress form, designed to provide a comforting warmth and relaxing experience as part of a body care ritual.\nRooted in Karo traditional wisdom and the botanical heritage of North Sumatra, Maharani Botanical Compress brings the inspiration of ancestral herbal practices into a modern wellness experience.\nNature. Heritage. Wellness."
        };

        // Cari deskripsi produk: cocok nama persis, atau nama yang mengandung "compress"/"kompres"
        function getComposition(key) {
            if (compositionOverrides[key]) return compositionOverrides[key];
            const k = (key || '').toLowerCase();
            if (k.includes('compress') || k.includes('kompres')) return compressDescription;
            return null;
        }

        // ================= PRODUK DENGAN LEBIH DARI SATU UKURAN / HARGA =================
        const productVariants = {
            erpangir: {
                match: k => k.includes('erpangir'),
                title: { en: "Tea Bath Erpangir", id: "Rempah Mandi Herbal Erpangir" },
                options: [
                    { size: "50 gr",  price: "Rp 65.000" },
                    { size: "200 gr", price: "Rp 150.000" }
                ]
            },
            massage: {
                match: k => k.includes('massage'),
                title: { en: "Massage Oil", id: "Minyak Pijat " },
                options: [
                    { size: "250 ml", price: "Rp 175.000" },
                    { size: "550 ml", price: "Rp 350.000" }
                ]
            }
        };

        function getVariants(key) {
            const k = (key || '').toLowerCase();
            for (const v of Object.values(productVariants)) {
                if (v.match(k)) return v;
            }
            return null;
        }

        function variantPriceHTML(v) {
            return '<div class="variant-list">' + v.options.map(o =>
                '<div class="variant-row"><span>' + o.size + '</span>' + o.price + '</div>'
            ).join('') + '</div>';
        }

        function variantSizes(v) {
            return v.options.map(o => o.size).join(' / ');
        }

        const originalProductsEN = {};
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.js-product-card').forEach(card => {
                const key = card.getAttribute('data-product-key');
                originalProductsEN[key] = {
                    category: card.querySelector('.js-card-cat').textContent.trim(),
                    name: card.querySelector('.js-card-name').textContent.trim(),
                    description: card.querySelector('.js-card-desc').textContent.trim(),
                    weight: card.querySelector('.js-card-weight').textContent.trim()
                };
            });

            const savedLang = localStorage.getItem('maharani_site_lang') || 'en';
            setLanguage(savedLang);
        });

        function filterProducts(category, btn) {
            document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.js-product-card').forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.style.display = 'grid';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function openProductModal(product) {
            const key = product.name;
            const isID = (currentLang === 'id' && productTranslationsID[key]);
            const tr = isID ? productTranslationsID[key] : null;

            const variants = getVariants(key);
            const displayName = variants ? variants.title[currentLang] : (tr ? tr.name : product.name);
            const displayCat = (currentLang === 'id' && categoryTranslationsID[product.category])
                ? categoryTranslationsID[product.category]
                : (product.category || 'Botanical Wellness');

            document.getElementById('m-image').src = product.image_url;
            document.getElementById('m-category').textContent = displayCat;
            document.getElementById('m-name').textContent = displayName;
            if (variants) {
                document.getElementById('m-price').innerHTML = variantPriceHTML(variants);
            } else {
                document.getElementById('m-price').textContent = product.price;
            }

            // Deskripsi produk (menggantikan komposisi); sembunyikan baris jika belum ada teksnya
            const comp = getComposition(key);
            const ingRow = document.getElementById('m-ing-row');
            if (comp) {
                document.getElementById('m-ingredients').textContent = comp[currentLang];
                ingRow.style.display = '';
            } else {
                document.getElementById('m-ingredients').textContent = '';
                ingRow.style.display = 'none';
            }

            document.getElementById('m-benefits').textContent = tr ? tr.benefits : (product.benefits || 'Supports natural relaxation and holistic daily care.');
            document.getElementById('m-directions').textContent = tr ? tr.directions : (product.directions || 'Apply or use as directed on packaging.');
            document.getElementById('m-weight').textContent = variants ? variantSizes(variants) : (tr ? tr.net_weight : (product.net_weight || '100 ml / 100 gr'));
            document.getElementById('m-packaging').textContent = tr ? tr.packaging_info : (product.packaging_info || 'Protective Export-Standard Packaging');
            document.getElementById('m-specs').textContent = tr ? tr.specifications : (product.specifications || '100% Natural • Paraben-Free • Origin: North Sumatra, Indonesia');

            const waMsg = currentLang === 'id'
                ? 'Halo Maharani Karonese Herbs, saya tertarik memesan / menanyakan produk: ' + displayName
                : 'Hello Maharani Karonese Herbs, I would like to inquire/order: ' + displayName;

            document.getElementById('m-wa-btn').href = 'https://wa.me/6282277587959?text=' + encodeURIComponent(waMsg);
            document.getElementById('m-b2b-btn').onclick = function() {
                closeProductModal();
                inquireProduct(key);
            };

            document.getElementById('productModal').classList.add('open');
        }

        function closeProductModal() {
            document.getElementById('productModal').classList.remove('open');
        }

        // ================= MODAL FORM INQUIRY =================
        function openInquiryModal() {
            document.getElementById('inquiryModal').classList.add('open');
        }

        function closeInquiryModal() {
            document.getElementById('inquiryModal').classList.remove('open');
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeInquiryModal();
                closeProductModal();
            }
        });

        function inquireProduct(productKey) {
            const variants = getVariants(productKey);
            const displayName = variants
                ? variants.title[currentLang]
                : ((currentLang === 'id' && productTranslationsID[productKey])
                    ? productTranslationsID[productKey].name
                    : productKey);
            document.getElementById('inquiry_type').value = 'General / Product Inquiry';
            document.getElementById('product_interest').value = displayName;
            openInquiryModal();
        }

        function selectInquiryType(type) {
            document.getElementById('inquiry_type').value = type;
            openInquiryModal();
        }

        function setLanguage(lang) {
            currentLang = lang;
            localStorage.setItem('maharani_site_lang', lang);
            document.getElementById('htmlLang').setAttribute('lang', lang);

            document.getElementById('btn-en').classList.toggle('active', lang === 'en');
            document.getElementById('btn-id').classList.toggle('active', lang === 'id');

            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (uiTranslations[lang] && uiTranslations[lang][key]) {
                    el.textContent = uiTranslations[lang][key];
                }
            });

            document.querySelectorAll('[data-i18n-html]').forEach(el => {
                const key = el.getAttribute('data-i18n-html');
                if (uiTranslations[lang] && uiTranslations[lang][key]) {
                    el.innerHTML = uiTranslations[lang][key];
                }
            });

            document.querySelectorAll('[data-i18n-ph]').forEach(el => {
                const key = el.getAttribute('data-i18n-ph');
                if (uiTranslations[lang] && uiTranslations[lang][key]) {
                    el.setAttribute('placeholder', uiTranslations[lang][key]);
                }
            });

            // Tombol WhatsApp ngambang ikut bahasa
            const conWaBtn = document.getElementById('con-wa-btn');
            if (conWaBtn) {
                conWaBtn.href = lang === 'id'
                    ? 'https://wa.me/6282277587959?text=' + encodeURIComponent('Halo Maharani Karonese Herbs, saya ingin berkonsultasi mengenai produk dan kemitraan B2B.')
                    : 'https://wa.me/6282277587959?text=' + encodeURIComponent('Hello Maharani Karonese Herbs, I would like to inquire about your products and B2B partnership.');
            }

            document.querySelectorAll('.js-product-card').forEach(card => {
                const key = card.getAttribute('data-product-key');
                const catEl = card.querySelector('.js-card-cat');
                const nameEl = card.querySelector('.js-card-name');
                const descEl = card.querySelector('.js-card-desc');
                const weightEl = card.querySelector('.js-card-weight');

                if (lang === 'id' && productTranslationsID[key]) {
                    const tr = productTranslationsID[key];
                    const origCat = originalProductsEN[key]?.category || '';
                    catEl.textContent = categoryTranslationsID[origCat] || origCat;
                    nameEl.textContent = tr.name;
                    descEl.textContent = tr.description;
                    weightEl.textContent = tr.net_weight;
                } else if (originalProductsEN[key]) {
                    const orig = originalProductsEN[key];
                    catEl.textContent = orig.category;
                    nameEl.textContent = orig.name;
                    descEl.textContent = orig.description;
                    weightEl.textContent = orig.weight;
                }

                // Produk dengan beberapa ukuran: judul, ukuran, dan harga
                const variants = getVariants(key);
                if (variants) {
                    nameEl.textContent = variants.title[lang];
                    weightEl.textContent = variantSizes(variants);
                    const priceEl = card.querySelector('.js-card-price');
                    if (priceEl) priceEl.innerHTML = variantPriceHTML(variants);
                }
            });
        }
    </script>

    {{-- Buka lagi modal inquiry setelah submit supaya notif sukses/error terlihat --}}
    @if(session('inquiry_success') || $errors->any())
    <script>document.addEventListener('DOMContentLoaded', openInquiryModal);</script>
    @endif

</body>
</html>
