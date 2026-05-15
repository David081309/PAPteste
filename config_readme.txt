* {
    box-sizing: border-box;
}

:root {
    --bg: #f5f1e8;
    --bg-soft: #faf7f1;
    --surface: rgba(255, 252, 247, 0.96);
    --surface-2: #fffdfa;
    --border: #e5ddd0;
    --text: #241f17;
    --text-soft: #6f685d;
    --nav: #14253d;
    --nav-2: #1c3557;
    --primary: #c67d16;
    --primary-2: #e5a02a;
    --primary-soft: #f9ead1;
    --shadow-lg: 0 20px 55px rgba(39, 31, 20, 0.10);
    --shadow-sm: 0 10px 28px rgba(39, 31, 20, 0.06);
    --radius-xl: 28px;
    --radius-lg: 22px;
    --radius-md: 16px;
    --container: 1160px;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    color: var(--text);
    background: linear-gradient(180deg, var(--bg-soft) 0%, var(--bg) 100%);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

a {
    color: inherit;
}

.site-wrap {
    width: min(var(--container), calc(100% - 32px));
    margin: 0 auto;
}

.site-topbar {
    background: linear-gradient(135deg, var(--nav) 0%, var(--nav-2) 100%);
    box-shadow: 0 10px 32px rgba(20, 37, 61, 0.18);
}

.topbar-inner {
    min-height: 84px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;
    flex-wrap: wrap;
}

.brand-logo {
    color: #fffdf8;
    text-decoration: none;
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: 0.2px;
}

.main-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
}

.main-nav a {
    color: #edf2f7;
    text-decoration: none;
    padding: 10px 14px;
    border-radius: 999px;
    font-size: 0.96rem;
    font-weight: 700;
    transition: 0.18s ease;
}

.main-nav a:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
}

main.site-wrap {
    flex: 1;
    display: block;
    padding-top: 26px;
    padding-bottom: 34px;
}

.hero-panel,
.section-card,
.auth-card,
.form-shell,
.contact-container,
.product-card,
.review-card,
.admin-card,
.info-grid article {
    background: var(--surface);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-lg);
}

.hero-panel {
    margin: 10px auto 24px;
    padding: 38px;
    border-radius: var(--radius-xl);
    display: grid;
    grid-template-columns: 1.08fr 0.92fr;
    gap: 34px;
    align-items: center;
}

.hero-copy h1 {
    margin: 0 0 18px;
    font-size: clamp(2.5rem, 4.4vw, 5rem);
    line-height: 1.02;
    max-width: 10ch;
    letter-spacing: -1.2px;
}

.hero-copy p {
    margin: 0;
    max-width: 58ch;
    color: var(--text-soft);
    line-height: 1.82;
    font-size: 1.05rem;
}

.mini-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 18px;
    padding: 9px 14px;
    border-radius: 999px;
    background: var(--primary-soft);
    color: #8f5710;
    font-size: 0.92rem;
    font-weight: 800;
}

.hero-actions,
.page-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    margin-top: 24px;
}

.btn-primary,
.btn-secondary {
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    padding: 14px 22px;
    border-radius: 999px;
    font-weight: 800;
    font-size: 0.98rem;
    cursor: pointer;
    transition: 0.18s ease;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-2) 100%);
    color: #22170b;
    box-shadow: 0 10px 24px rgba(198, 125, 22, 0.22);
}

.btn-primary:hover {
    transform: translateY(-2px);
    filter: brightness(0.97);
}

.btn-secondary {
    background: #203758;
    color: #ffffff;
    box-shadow: 0 10px 24px rgba(32, 55, 88, 0.15);
}

.btn-secondary:hover {
    transform: translateY(-2px);
    background: #2a446a;
}

.hero-visual {
    min-height: 360px;
    border-radius: 26px;
    background: linear-gradient(145deg, #e8dcc6 0%, #f5efe4 100%);
    border: 1px solid #e4d8c8;
    position: relative;
    overflow: hidden;
}

.hero-visual::before {
    content: "";
    position: absolute;
    inset: 26px;
    border-radius: 24px;
    background: linear-gradient(145deg, #152740 0%, #25456b 55%, #355b87 100%);
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
}

.hero-visual::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    right: 42px;
    top: 42px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255,255,255,0.24) 0%, rgba(255,255,255,0.06) 42%, rgba(255,255,255,0) 72%);
}

.hero-metrics,
.info-grid,
.products-grid,
.reviews-grid,
.admin-grid,
.footer-grid {
    display: grid;
    gap: 20px;
}

.hero-metrics {
    margin-top: 26px;
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.hero-metrics div {
    background: #fffcf7;
    border: 1px solid #e9e0d3;
    border-radius: 18px;
    padding: 18px;
}

.hero-metrics strong {
    display: block;
    margin-bottom: 6px;
    font-size: 1.45rem;
}

.section-card,
.form-shell,
.contact-container,
.auth-card {
    margin: 0 auto 24px;
    padding: 32px;
    border-radius: var(--radius-xl);
    max-width: 100%;
}

.section-title {
    margin: 0 0 18px;
    font-size: clamp(1.9rem, 3vw, 2.7rem);
    line-height: 1.1;
}

.info-grid,
.products-grid,
.reviews-grid,
.admin-grid {
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
}

.info-grid article,
.product-card,
.review-card,
.admin-card {
    padding: 24px;
    border-radius: 22px;
}

.info-grid article h3,
.product-card h3,
.review-card h3,
.admin-card h3 {
    margin: 0 0 10px;
    font-size: 1.18rem;
}

.info-grid article p,
.product-card p,
.review-card p,
.admin-card p,
.section-card p,
.form-shell p,
.contact-container p,
.auth-card p {
    color: var(--text-soft);
    line-height: 1.76;
}

.price {
    margin: 14px 0 10px;
    font-size: 1.4rem;
    font-weight: 800;
    color: #a86a12;
}

.small-text {
    color: #71695c;
    font-size: 0.95rem;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 800;
}

.form-control,
.form-select,
textarea {
    width: 100%;
    border: 1px solid #ddd4c7;
    background: #fffdf9;
    color: var(--text);
    border-radius: 16px;
    padding: 14px 16px;
    font: inherit;
    transition: 0.18s ease;
}

.form-control:focus,
.form-select:focus,
textarea:focus {
    outline: none;
    border-color: #c67d16;
    box-shadow: 0 0 0 4px rgba(198, 125, 22, 0.12);
    background: #ffffff;
}

textarea {
    min-height: 140px;
    resize: vertical;
}

.alert-error,
.alert-success {
    padding: 14px 16px;
    border-radius: 16px;
    margin-bottom: 18px;
    font-weight: 700;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
}

.alert-success {
    background: #dcfce7;
    color: #166534;
}

.contact-page .contact-container,
.auth-page .auth-card {
    max-width: 820px;
    margin: 24px auto;
}

.user-badge {
    display: inline-flex;
    align-items: center;
    padding: 10px 14px;
    border-radius: 999px;
    background: #f5eadb;
    color: #8b5a17;
    font-weight: 800;
    margin-bottom: 16px;
}

.rating {
    color: #c67d16;
    font-size: 1.14rem;
    margin-bottom: 10px;
}

.table-wrap {
    overflow-x: auto;
    border: 1px solid #e2d9cd;
    border-radius: 18px;
}

.simple-table {
    width: 100%;
    min-width: 720px;
    border-collapse: collapse;
    background: #fffdfa;
}

.simple-table th,
.simple-table td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #efe7dc;
}

.simple-table th {
    background: #fbf7f1;
}

.site-footer {
    margin-top: auto;
    padding: 40px 0;
    background: linear-gradient(135deg, #14253d 0%, #1f3a5f 100%);
    color: #edf2f7;
}

.footer-grid {
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
}

.site-footer h3,
.site-footer h4,
.site-footer p {
    margin-top: 0;
}

@media (max-width: 980px) {
    .hero-panel {
        grid-template-columns: 1fr;
    }

    .hero-copy h1 {
        max-width: none;
    }
}

@media (max-width: 720px) {
    .site-wrap {
        width: min(var(--container), calc(100% - 20px));
    }

    .brand-logo {
        font-size: 1.55rem;
    }

    .main-nav a {
        padding: 8px 10px;
        font-size: 0.92rem;
    }

    .hero-panel,
    .section-card,
    .form-shell,
    .contact-container,
    .auth-card {
        padding: 22px;
        border-radius: 22px;
    }

    .hero-metrics {
        grid-template-columns: 1fr;
    }
}