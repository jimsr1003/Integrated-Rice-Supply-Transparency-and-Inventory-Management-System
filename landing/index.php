<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (is_logged_in()) {
    header('Location: ' . url('dashboard/'));
    exit;
}

$title = 'Welcome to KAMALIG';
$pageClass = 'landing-page';
include __DIR__ . '/../includes/header.php';
?>
<div class="nav">
    <div class="wrap nav__row">
        <a class="nav__brand" href="<?php echo htmlspecialchars(url('landing/')); ?>">
            <span class="nav__mark"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2C12 2 6 7 6 13a6 6 0 0012 0c0-6-6-11-6-11z" stroke="#FAFAF7" stroke-width="1.6"/></svg></span>
            KAMALIG
        </a>
        <div class="nav__links">
            <a href="#modules">Modules</a>
            <a href="#how-it-works">How it works</a>
            <a href="#audiences">Who it's for</a>
        </div>
        <a href="<?php echo htmlspecialchars(url('register/')); ?>" class="nav__cta">Register Now</a>
    </div>
</div>

<header class="hero">
    <div class="wrap hero__grid">
        <div>
            <span class="eyebrow"><span class="eyebrow__dot"></span>Local &amp; imported, one source of truth</span>
            <h1>Every sack, <em>accounted for.</em></h1>
            <p>KAMALIG gives suppliers, farmers, and importers one shared view of rice stock, pricing, and origin — so sourcing decisions stop depending on who you can reach by phone today.</p>
            <div class="hero__actions">
                <a href="<?php echo htmlspecialchars(url('register/')); ?>" class="btn btn--primary">Request supplier access</a>
                <a href="#how-it-works" class="btn btn--ghost">See how it works</a>
            </div>
        </div>

        <div class="hero__panel">
            <div class="hero__panel-label">Live stock snapshot</div>
            <div class="hero__panel-title">Nueva Ecija region</div>

            <div class="stat-row">
                <span class="stat-row__label">Dinorado <span class="badge badge--local">LOCAL</span></span>
                <span class="stat-row__value">₱46 / kg</span>
            </div>
            <div class="stat-row">
                <span class="stat-row__label">Jasmine <span class="badge badge--imported">IMPORTED · TH</span></span>
                <span class="stat-row__value">₱52 / kg</span>
            </div>
            <div class="stat-row">
                <span class="stat-row__label">Sinandomeng <span class="badge badge--local">LOCAL</span></span>
                <span class="stat-row__value">₱44 / kg</span>
            </div>
            <div class="stat-row">
                <span class="stat-row__label">IR64 <span class="badge badge--imported">IMPORTED · VN</span></span>
                <span class="stat-row__value">₱41 / kg</span>
            </div>
        </div>
    </div>
</header>

<div class="ticker" aria-hidden="true">
    <div class="ticker__track">
        <span class="ticker__item"><span class="tag">DINORADO · LOCAL</span> Nueva Ecija <span class="price">₱46/kg</span> · 1,240 sacks</span>
        <span class="ticker__item"><span class="tag">JASMINE · IMPORTED</span> Thailand <span class="price">₱52/kg</span> · 860 sacks</span>
        <span class="ticker__item"><span class="tag">SINANDOMENG · LOCAL</span> Iloilo <span class="price">₱44/kg</span> · 2,015 sacks</span>
        <span class="ticker__item"><span class="tag">IR64 · IMPORTED</span> Vietnam <span class="price">₱41/kg</span> · 3,400 sacks</span>
        <span class="ticker__item"><span class="tag">MILAGROSA · LOCAL</span> Bulacan <span class="price">₱48/kg</span> · 640 sacks</span>
        <span class="ticker__item"><span class="tag">DINORADO · LOCAL</span> Nueva Ecija <span class="price">₱46/kg</span> · 1,240 sacks</span>
        <span class="ticker__item"><span class="tag">JASMINE · IMPORTED</span> Thailand <span class="price">₱52/kg</span> · 860 sacks</span>
        <span class="ticker__item"><span class="tag">SINANDOMENG · LOCAL</span> Iloilo <span class="price">₱44/kg</span> · 2,015 sacks</span>
        <span class="ticker__item"><span class="tag">IR64 · IMPORTED</span> Vietnam <span class="price">₱41/kg</span> · 3,400 sacks</span>
        <span class="ticker__item"><span class="tag">MILAGROSA · LOCAL</span> Bulacan <span class="price">₱48/kg</span> · 640 sacks</span>
    </div>
</div>

<section class="problem">
    <div class="wrap">
        <h2>Right now, checking stock means driving there — and the numbers are still old by the time you arrive.</h2>
        <div class="problem-stats">
            <div class="problem-stat">
                <div class="problem-stat__num">3+</div>
                <div class="problem-stat__label">site visits, calls, or trips per sourcing decision</div>
            </div>
            <div class="problem-stat">
                <div class="problem-stat__num">0</div>
                <div class="problem-stat__label">shared record of local vs. imported stock</div>
            </div>
            <div class="problem-stat">
                <div class="problem-stat__num">100%</div>
                <div class="problem-stat__label">manual — permits, receipts, and prices, checked by hand</div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="modules">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">What's inside</span>
            <h2>Nine modules, one platform</h2>
            <p>Every piece a sourcing decision touches — from verifying who you're buying from, to tracking the request through to completion.</p>
        </div>
        <div class="modules-grid">
            <div class="module-card"><div class="module-card__num">01</div><h3>Verified accounts</h3><p>Suppliers, farmers, and importers register and get approved before they can list or request stock.</p></div>
            <div class="module-card"><div class="module-card__num">02</div><h3>Document &amp; OCR check</h3><p>Permits and receipts are scanned and read automatically, so nothing is retyped by hand.</p></div>
            <div class="module-card"><div class="module-card__num">03</div><h3>Stock &amp; inventory</h3><p>Farmers and importers keep listings current — quantity, price, variety, and origin, always up to date.</p></div>
            <div class="module-card"><div class="module-card__num">04</div><h3>Search &amp; compare</h3><p>Filter local against imported, sort by price or quantity, and compare listings side by side.</p></div>
            <div class="module-card"><div class="module-card__num">05</div><h3>Procurement requests</h3><p>Suppliers request stock directly; farmers and importers accept, reject, or counter.</p></div>
            <div class="module-card"><div class="module-card__num">06</div><h3>Alerts &amp; notifications</h3><p>Price changes, new stock matching your saved varieties, and request updates, delivered as they happen.</p></div>
            <div class="module-card"><div class="module-card__num">07</div><h3>Assistant</h3><p>Ask about stock, pricing, or how to submit a request, and get an answer pulled straight from live data.</p></div>
            <div class="module-card"><div class="module-card__num">08</div><h3>Admin oversight</h3><p>Approvals, verifications, and a full log of every action, kept for regulatory review.</p></div>
            <div class="module-card"><div class="module-card__num">09</div><h3>Reports</h3><p>Stock and price trends across regions and varieties, exportable for audits and planning.</p></div>
        </div>
    </div>
</section>

<section class="section section--tight" id="how-it-works" style="background:var(--paper);">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">The process</span>
            <h2>From registration to completed order</h2>
        </div>
        <div class="steps">
            <div class="step"><div class="step__num">01</div><h3>Register &amp; get verified</h3><p>Sign up, upload your permit, and get approved by an admin before you can transact.</p><div class="step__line"></div></div>
            <div class="step"><div class="step__num">02</div><h3>Browse or list stock</h3><p>Farmers and importers list rice; suppliers filter local versus imported by variety, price, and origin.</p><div class="step__line"></div></div>
            <div class="step"><div class="step__num">03</div><h3>Compare &amp; request</h3><p>Put listings side by side, then send a procurement request with the quantity you need.</p><div class="step__line"></div></div>
            <div class="step"><div class="step__num">04</div><h3>Track to completion</h3><p>Follow the request from pending to accepted to completed, with alerts at every change.</p><div class="step__line"></div></div>
        </div>
    </div>
</section>

<section class="section" id="audiences">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">Built for three sides of the same trade</span>
            <h2>Who it's for</h2>
        </div>
        <div class="audiences">
            <div class="audience-card audience-card--dark">
                <h3>Farmers &amp; producer groups</h3>
                <p>List what you have, once, and let verified suppliers find you.</p>
                <ul>
                    <li>Post local stock with variety, quantity, and price</li>
                    <li>See requests as they come in, not as phone calls</li>
                    <li>Get paid for what you actually have on hand</li>
                </ul>
            </div>
            <div class="audience-card">
                <h3>Importers</h3>
                <p>Show origin and compliance up front, so buyers trust the listing.</p>
                <ul>
                    <li>Attach permits and country of origin per shipment</li>
                    <li>Update stock as containers clear customs</li>
                    <li>Reach suppliers without a broker in between</li>
                </ul>
            </div>
            <div class="audience-card">
                <h3>Suppliers &amp; procurement officers</h3>
                <p>Compare local and imported options without leaving your desk.</p>
                <ul>
                    <li>Filter by variety, price, quantity, and origin</li>
                    <li>Compare up to three listings side by side</li>
                    <li>Track every request until it's fulfilled</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section cta" id="request">
    <div class="wrap">
        <h2>Ready to see your stock the way everyone else does?</h2>
        <p>Registration takes a few minutes. Verification is handled by an admin before you go live.</p>
        <div class="hero__actions">
            <a href="<?php echo htmlspecialchars(url('register/')); ?>" class="btn btn--primary">Request supplier access</a>
            <a href="#" class="btn btn--ghost">Talk to admin team</a>
        </div>
    </div>
</section>

<footer>
    <div class="wrap footer__row">
        <div>
            <a href="<?php echo htmlspecialchars(url('landing/')); ?>" class="footer__brand">KAMALIG</a>
            <p class="footer__meta">An integrated rice supply transparency and inventory management platform for local and imported stock.</p>
        </div>
        <div class="footer__cols">
            <div class="footer__col">
                <h4>Platform</h4>
                <a href="#modules">Modules</a>
                <a href="#how-it-works">How it works</a>
                <a href="#audiences">Who it's for</a>
            </div>
            <div class="footer__col">
                <h4>Roles</h4>
                <a href="#audiences">Farmers</a>
                <a href="#audiences">Importers</a>
                <a href="#audiences">Suppliers</a>
            </div>
        </div>
    </div>
</footer>

<script>
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('is-visible'); });
    }, { threshold: 0.15 });
    document.querySelectorAll('.module-card, .step').forEach(el => io.observe(el));
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

