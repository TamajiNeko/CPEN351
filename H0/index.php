<?php
require_once __DIR__ . '/db.php';

$error = '';
$products = [];
$categories = [];

$pdo = getDBConnection();
if (!$pdo) {
    $error = 'Database connection failed: ' . ($db_connection_error ?: 'Could not connect to MySQL server.');
} else {
    try {
        $stmt = $pdo->query(
            'SELECT id, product_code, product_name, category, quantity_per_unit, list_price
             FROM products
             WHERE discontinued = 0
             ORDER BY category, product_name'
        );
        $products = $stmt->fetchAll();

        foreach ($products as $p) {
            if (!empty($p['category']) && !in_array($p['category'], $categories, true)) {
                $categories[] = $p['category'];
            }
        }
        sort($categories);
    } catch (PDOException $e) {
        $error = 'Query failed: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Northwind Traders — Specialty Pantry</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #FAFAFA;
            --surface: #FFFFFF;
            --subtle: #F2F2F3;
            --ink: #18181B;
            --muted: #666870;
            --accent: #18181B;
            --accent-ink: #FFFFFF;
            --accent-hover: #323238;
            --border: #E4E4E7;
            --danger: #B91C1C;
        }

        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                --bg: #131314;
                --surface: #1E1F20;
                --subtle: #282A2C;
                --ink: #E3E3E3;
                --muted: #C4C7C5;
                --accent: #E3E3E3;
                --accent-ink: #131314;
                --accent-hover: #FFFFFF;
                --border: #333537;
                --danger: #F2B8B5;
            }
        }

        :root[data-theme="dark"] {
            --bg: #131314;
            --surface: #1E1F20;
            --subtle: #282A2C;
            --ink: #E3E3E3;
            --muted: #C4C7C5;
            --accent: #E3E3E3;
            --accent-ink: #131314;
            --accent-hover: #FFFFFF;
            --border: #333537;
            --danger: #F2B8B5;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Header */
        header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 24px;
            font-weight: 600;
            color: var(--ink);
            letter-spacing: -0.02em;
            text-decoration: none;
        }

        .brand-sub {
            font-size: 13px;
            color: var(--muted);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .search-input {
            padding: 9px 14px;
            border: 1px solid var(--border);
            border-radius: 0;
            font-size: 14px;
            width: 260px;
            background: var(--bg);
            color: var(--ink);
            outline: none;
            transition: border-color 0.15s;
        }

        .search-input:focus {
            border-color: var(--accent);
            background: var(--surface);
        }

        .theme-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: 0;
            background: var(--bg);
            color: var(--ink);
            cursor: pointer;
            transition: border-color 0.15s, background 0.15s;
        }

        .theme-btn:hover {
            border-color: var(--accent);
            background: var(--surface);
        }

        .cart-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: var(--accent-ink);
            border: none;
            border-radius: 0;
            padding: 9px 16px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }

        .cart-btn:hover {
            background: var(--accent-hover);
        }

        .cart-count {
            background: var(--accent-ink);
            color: var(--accent);
            padding: 1px 7px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        /* Main */
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 24px 64px;
        }

        .catalog-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .catalog-title {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 32px;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .catalog-meta {
            font-size: 14px;
            color: var(--muted);
        }

        /* Category Filters */
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 28px;
        }

        .filter-pill {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--ink);
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
        }

        .filter-pill:hover {
            border-color: var(--accent);
        }

        .filter-pill.active {
            background: var(--accent);
            color: var(--accent-ink);
            border-color: var(--accent);
        }

        /* Product Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 20px;
        }

        .empty-state {
            padding: 48px 0;
            text-align: center;
            color: var(--muted);
            font-size: 15px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            display: block;
            background: var(--bg);
        }

        .card-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
            flex: 1;
        }

        .card-top {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .card-category {
            display: inline-block;
            width: fit-content;
            padding: 2px 10px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--subtle);
            font-size: 11px;
            font-weight: 600;
            color: var(--ink);
        }

        .card-title {
            font-size: 17px;
            font-weight: 600;
            color: var(--ink);
            line-height: 1.3;
        }

        .card-unit {
            font-size: 13px;
            color: var(--muted);
        }

        .card-sku {
            font-size: 12px;
            color: var(--muted);
        }

        .card-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
        }

        .card-action {
            height: 34px;
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .inline-confirm {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
        }

        .inline-confirm .cancel-btn,
        .inline-confirm .confirm-btn {
            height: 34px;
            padding: 0 10px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .cancel-btn {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
            border-radius: 0;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: color 0.15s, border-color 0.15s;
        }

        .cancel-btn:hover {
            color: var(--ink);
            border-color: var(--ink);
        }

        /* Add-to-Cart Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 60;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-backdrop.open {
            display: flex;
        }

        .modal {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 0;
            width: 100%;
            max-width: 380px;
            padding: 24px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.28);
        }

        .modal-product {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .modal-img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            background: var(--bg);
            flex-shrink: 0;
        }

        .modal-title {
            font-size: 17px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 4px;
        }

        .modal-price {
            font-size: 14px;
            color: var(--muted);
        }

        .modal-amount-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
        }

        .modal-total {
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .price {
            font-size: 18px;
            font-weight: 700;
            color: var(--ink);
        }

        .add-btn {
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            background: var(--bg);
            color: var(--ink);
            border: 1px solid var(--border);
            border-radius: 0;
            padding: 0 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .add-btn:hover {
            background: var(--accent);
            color: var(--accent-ink);
            border-color: var(--accent);
        }

        .confirm-btn {
            background: var(--accent);
            color: var(--accent-ink);
            border: 1px solid var(--accent);
            border-radius: 0;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }

        .confirm-btn:hover {
            background: var(--accent-hover);
        }

        /* Cart Drawer */
        .drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(28, 36, 32, 0.45);
            z-index: 40;
            display: none;
        }

        .drawer-backdrop.open {
            display: block;
        }

        .drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            max-width: 400px;
            background: var(--surface);
            z-index: 50;
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform 0.2s ease-out;
            box-shadow: -8px 0 24px rgba(0, 0, 0, 0.12);
        }

        .drawer.open {
            transform: translateX(0);
        }

        .drawer-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .drawer-title {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 20px;
            font-weight: 600;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 22px;
            color: var(--muted);
            cursor: pointer;
            padding: 4px 8px;
        }

        .drawer-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .cart-empty {
            color: var(--muted);
            font-size: 14px;
            text-align: center;
            margin-top: 40px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .cart-item-thumb {
            width: 48px;
            height: 48px;
            border-radius: 0;
            object-fit: cover;
            flex-shrink: 0;
            background: var(--bg);
        }

        .cart-item-info {
            flex: 1;
            min-width: 0;
        }

        .cart-item-name {
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cart-item-price {
            font-size: 13px;
            color: var(--muted);
        }

        .qty-controls {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .qty-btn {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0;
            border: 1px solid var(--border);
            background: var(--bg);
            color: var(--ink);
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: border-color 0.15s, background 0.15s;
        }

        .qty-btn:hover {
            border-color: var(--accent);
            background: var(--surface);
        }

        .qty-val {
            min-width: 22px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            color: var(--ink);
        }

        .remove-btn {
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            border-radius: 0;
        }

        .remove-btn:hover {
            color: var(--danger);
        }

        .drawer-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .clear-cart-btn {
            background: none;
            border: 1px solid var(--border);
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 0;
            cursor: pointer;
        }

        .clear-cart-btn:hover {
            color: var(--danger);
            border-color: var(--danger);
        }

        .order-success {
            background: var(--subtle);
            color: var(--ink);
            border: 1px solid var(--accent);
            border-radius: 0;
            padding: 16px;
            font-size: 14px;
            text-align: center;
            margin-top: 24px;
        }

        .drawer-footer {
            padding: 20px 24px;
            border-top: 1px solid var(--border);
            background: var(--bg);
        }

        .subtotal-row {
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .checkout-btn {
            width: 100%;
            background: var(--accent);
            color: var(--accent-ink);
            border: none;
            border-radius: 0;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .checkout-btn:hover {
            background: var(--accent-hover);
        }

        .checkout-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .alert-error {
            background: #FEE2E2;
            color: var(--danger);
            padding: 14px 18px;
            border-radius: 0;
            margin-bottom: 24px;
            font-size: 14px;
        }

        @media (max-width: 640px) {
            .header-inner {
                flex-direction: column;
                align-items: stretch;
            }
            .search-input {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="header-inner">
        <div class="brand">
            <a href="index.php" class="brand-title">Northwind Traders</a>
            <span class="brand-sub">Specialty pantry &amp; wholesale provisions</span>
        </div>
        <div class="header-actions">
            <input type="search" id="searchInput" class="search-input" placeholder="Search products..." aria-label="Search products">
            <button type="button" id="themeToggle" class="theme-btn" aria-label="Toggle dark mode" title="Toggle theme">
                <svg id="iconSun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                    <circle cx="12" cy="12" r="4"></circle>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                </svg>
                <svg id="iconMoon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </button>
            <button type="button" id="openCartBtn" class="cart-btn">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span>Cart</span>
                <span id="cartCount" class="cart-count">0</span>
            </button>
        </div>
    </div>
</header>

<main>
    <div class="catalog-header">
        <div>
            <h1 class="catalog-title">Pantry Catalog</h1>
            <p class="catalog-meta" id="resultCount"><?= count($products) ?> products available</p>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php else: ?>
        <div class="filters" id="categoryFilters">
            <button type="button" class="filter-pill active" data-category="all">All</button>
            <?php foreach ($categories as $cat): ?>
                <button type="button" class="filter-pill" data-category="<?= htmlspecialchars($cat) ?>">
                    <?= htmlspecialchars($cat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="grid" id="productGrid">
            <?php foreach ($products as $p):
                $slug = trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower((string)$p['category'])), '-');
                $displayName = preg_replace('/^Northwind Traders\s+/i', '', (string)$p['product_name']);
            ?>
                <article class="card"
                         data-id="<?= (int)$p['id'] ?>"
                         data-name="<?= htmlspecialchars(strtolower($displayName)) ?>"
                         data-category="<?= htmlspecialchars((string)$p['category']) ?>">
                    <img class="card-img"
                         src="images/products/<?= (int)$p['id'] ?>.jpg"
                         onerror="this.onerror=null;this.src='images/<?= htmlspecialchars($slug) ?>.svg';"
                         alt="<?= htmlspecialchars($displayName) ?>"
                         loading="lazy">
                    <div class="card-body">
                        <div class="card-top">
                            <span class="card-category"><?= htmlspecialchars((string)$p['category']) ?></span>
                            <h2 class="card-title"><?= htmlspecialchars($displayName) ?></h2>
                            <?php if (!empty($p['quantity_per_unit'])): ?>
                                <span class="card-unit"><?= htmlspecialchars((string)$p['quantity_per_unit']) ?></span>
                            <?php endif; ?>
                            <span class="card-sku">SKU: <?= htmlspecialchars((string)$p['product_code']) ?></span>
                        </div>
                        <div class="card-bottom">
                            <span class="price">$<?= number_format((float)$p['list_price'], 2) ?></span>
                            <div class="card-action"
                                 data-id="<?= (int)$p['id'] ?>"
                                 data-name="<?= htmlspecialchars($displayName, ENT_QUOTES) ?>"
                                 data-price="<?= (float)$p['list_price'] ?>"
                                 data-img="images/products/<?= (int)$p['id'] ?>.jpg"
                                 data-fallback="images/<?= htmlspecialchars($slug) ?>.svg">
                                <button type="button" class="add-btn" onclick="askCardConfirm(this)">
                                    Add to cart
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p id="emptyState" class="empty-state" style="display: <?= empty($products) ? 'block' : 'none' ?>;">No products found.</p>
    <?php endif; ?>
</main>

<!-- Cart Drawer -->
<div class="drawer-backdrop" id="drawerBackdrop"></div>
<aside class="drawer" id="cartDrawer" aria-label="Shopping Cart">
    <div class="drawer-header">
        <h2 class="drawer-title">Your Cart</h2>
        <div class="drawer-actions">
            <button type="button" id="clearCartBtn" class="clear-cart-btn" style="display:none;">Clear</button>
            <button type="button" class="close-btn" id="closeCartBtn" aria-label="Close cart">&times;</button>
        </div>
    </div>
    <div class="drawer-body" id="cartItems">
        <p class="cart-empty">Your cart is empty.</p>
    </div>
    <div class="drawer-footer">
        <div class="subtotal-row">
            <span>Subtotal</span>
            <span id="cartSubtotal">$0.00</span>
        </div>
        <button type="button" id="checkoutBtn" class="checkout-btn" disabled>Place Order</button>
    </div>
</aside>

<script>
    // Theme switcher (defaults to device preference, toggles light/dark)
    const themeToggle = document.getElementById('themeToggle');
    const iconSun = document.getElementById('iconSun');
    const iconMoon = document.getElementById('iconMoon');
    const systemDarkQuery = window.matchMedia('(prefers-color-scheme: dark)');

    function getEffectiveTheme() {
        const stored = localStorage.getItem('nw_theme');
        if (stored === 'light' || stored === 'dark') return stored;
        return systemDarkQuery.matches ? 'dark' : 'light';
    }

    function applyTheme(mode) {
        document.documentElement.setAttribute('data-theme', mode);
        const isDark = mode === 'dark';
        iconSun.style.display = isDark ? 'block' : 'none';
        iconMoon.style.display = isDark ? 'none' : 'block';
    }

    applyTheme(getEffectiveTheme());

    systemDarkQuery.addEventListener('change', () => {
        if (!localStorage.getItem('nw_theme')) {
            applyTheme(getEffectiveTheme());
        }
    });

    themeToggle.addEventListener('click', () => {
        const next = getEffectiveTheme() === 'dark' ? 'light' : 'dark';
        localStorage.setItem('nw_theme', next);
        applyTheme(next);
    });

    const searchInput = document.getElementById('searchInput');
    const filterButtons = document.querySelectorAll('#categoryFilters .filter-pill');
    const cards = document.querySelectorAll('.card');
    const resultCount = document.getElementById('resultCount');

    let activeCategory = 'all';

    function filterProducts() {
        const query = searchInput.value.trim().toLowerCase();
        let visible = 0;

        cards.forEach(card => {
            const matchesCat = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesQuery = !query || card.dataset.name.includes(query);
            const show = matchesCat && matchesQuery;
            card.style.display = show ? 'flex' : 'none';
            if (show) visible++;
        });

        resultCount.textContent = `${visible} product${visible === 1 ? '' : 's'} available`;
        const emptyState = document.getElementById('emptyState');
        if (emptyState) {
            emptyState.style.display = visible === 0 ? 'block' : 'none';
        }
    }

    searchInput.addEventListener('input', filterProducts);

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeCategory = btn.dataset.category;
            filterProducts();
        });
    });

    // Cart state
    let cart = JSON.parse(localStorage.getItem('nw_cart') || '[]');

    const cartDrawer = document.getElementById('cartDrawer');
    const drawerBackdrop = document.getElementById('drawerBackdrop');
    const openCartBtn = document.getElementById('openCartBtn');
    const closeCartBtn = document.getElementById('closeCartBtn');
    const clearCartBtn = document.getElementById('clearCartBtn');
    const cartItemsEl = document.getElementById('cartItems');
    const cartCountEl = document.getElementById('cartCount');
    const cartSubtotalEl = document.getElementById('cartSubtotal');
    const checkoutBtn = document.getElementById('checkoutBtn');

    function toggleCart(open) {
        cartDrawer.classList.toggle('open', open);
        drawerBackdrop.classList.toggle('open', open);
    }

    openCartBtn.addEventListener('click', () => toggleCart(true));
    closeCartBtn.addEventListener('click', () => toggleCart(false));
    drawerBackdrop.addEventListener('click', () => toggleCart(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && cartDrawer.classList.contains('open')) {
            toggleCart(false);
        }
    });

    clearCartBtn.addEventListener('click', () => {
        cart = [];
        saveCart();
    });

    function saveCart() {
        localStorage.setItem('nw_cart', JSON.stringify(cart));
        renderCart();
    }

    function resetCardAction(slot, flashAdded = false) {
        slot.innerHTML = `
            <button type="button" class="add-btn" onclick="askCardConfirm(this)">
                ${flashAdded ? 'Added' : 'Add to cart'}
            </button>
        `;
        if (flashAdded) {
            const btn = slot.querySelector('.add-btn');
            setTimeout(() => {
                if (btn && btn.isConnected) btn.textContent = 'Add to cart';
            }, 700);
        }
    }

    window.askCardConfirm = function(btn) {
        const slot = btn.closest('.card-action');
        slot.innerHTML = `
            <div class="inline-confirm">
                <button type="button" class="cancel-btn" onclick="cancelCardConfirm(this)">Cancel</button>
                <button type="button" class="confirm-btn" onclick="confirmCardAdd(this)">Confirm</button>
            </div>
        `;
    };

    window.cancelCardConfirm = function(btn) {
        resetCardAction(btn.closest('.card-action'), false);
    };

    window.confirmCardAdd = function(btn) {
        const slot = btn.closest('.card-action');
        const id = Number(slot.dataset.id);
        const name = slot.dataset.name;
        const price = Number(slot.dataset.price);
        const img = slot.dataset.img;
        const fallback = slot.dataset.fallback;

        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ id, name, price, img, fallback, qty: 1 });
        }

        resetCardAction(slot, true);
        saveCart();
    };

    window.updateQty = function(id, delta) {
        const item = cart.find(i => i.id === id);
        if (!item) return;
        item.qty += delta;
        if (item.qty <= 0) {
            cart = cart.filter(i => i.id !== id);
        }
        saveCart();
    };

    window.removeFromCart = function(id) {
        cart = cart.filter(i => i.id !== id);
        saveCart();
    };

    function renderCart() {
        const totalQty = cart.reduce((sum, i) => sum + i.qty, 0);
        const subtotal = cart.reduce((sum, i) => sum + i.price * i.qty, 0);

        cartCountEl.textContent = totalQty;
        cartSubtotalEl.textContent = `$${subtotal.toFixed(2)}`;
        checkoutBtn.disabled = cart.length === 0;
        clearCartBtn.style.display = cart.length > 0 ? 'inline-block' : 'none';

        if (cart.length === 0) {
            cartItemsEl.innerHTML = '<p class="cart-empty">Your cart is empty.</p>';
            return;
        }

        cartItemsEl.innerHTML = cart.map(item => {
            const thumb = item.img || `images/products/${item.id}.jpg`;
            const fb = item.fallback || '';
            const lineTotal = (item.price * item.qty).toFixed(2);
            return `
                <div class="cart-item">
                    <img class="cart-item-thumb" src="${thumb}" ${fb ? `onerror="this.onerror=null;this.src='${fb}';"` : ''} alt="">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">$${item.price.toFixed(2)} &times; ${item.qty} = <strong>$${lineTotal}</strong></div>
                    </div>
                    <div class="qty-controls">
                        <button type="button" class="qty-btn" onclick="updateQty(${item.id}, -1)" aria-label="Decrease quantity">&minus;</button>
                        <span class="qty-val">${item.qty}</span>
                        <button type="button" class="qty-btn" onclick="updateQty(${item.id}, 1)" aria-label="Increase quantity">+</button>
                        <button type="button" class="remove-btn" onclick="removeFromCart(${item.id})" aria-label="Remove item" title="Remove">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                <path d="M10 11v6M14 11v6"></path>
                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    checkoutBtn.addEventListener('click', () => {
        const count = cartCountEl.textContent;
        const total = cartSubtotalEl.textContent;
        cart = [];
        saveCart();
        cartItemsEl.innerHTML = `
            <div class="order-success">
                <strong>Order confirmed!</strong><br>
                Placed order for ${count} item(s) totaling ${total}.<br>
                Thank you for shopping with Northwind Traders.
            </div>
        `;
    });

    renderCart();
</script>

</body>
</html>
