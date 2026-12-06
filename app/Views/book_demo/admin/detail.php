<?php
$r = $record ?? [];
$ts = !empty($r['SystemDate']) ? strtotime($r['SystemDate']) : false;
$dtFull = $ts ? date('d M Y, h:i:s A', $ts) : '-';
$dtDate = $ts ? date('d M Y', $ts) : '-';
$dtTime = $ts ? date('h:i A', $ts) : '-';
$name = (string) ($r['FullName'] ?? 'Demo request');
$email = (string) ($r['Email'] ?? '');
$phone = (string) ($r['Phone'] ?? '');
$website = trim((string) ($r['Website'] ?? ''));
$country = (string) ($r['Country'] ?? '');
$reason = (string) ($r['Reason'] ?? '');
$event = (string) ($r['EventName'] ?? 'GITEX Global 2026');
$ip = (string) ($r['IpAddress'] ?? '');
$uid = (int) ($r['UID'] ?? 0);
$products = array_values(array_filter(array_map('trim', explode(',', (string) ($r['DemoProducts'] ?? '')))));

$initials = '';
$parts = preg_split('/\s+/', trim($name)) ?: [];
foreach (array_slice($parts, 0, 2) as $part) {
    $initials .= mb_strtoupper(mb_substr($part, 0, 1));
}
if ($initials === '') {
    $initials = '?';
}

$websiteHref = '';
if ($website !== '') {
    $websiteHref = preg_match('#^https?://#i', $website) ? $website : ('https://' . $website);
}

$waDigits = preg_replace('/\D+/', '', $phone);
$waHref = $waDigits !== '' ? ('https://wa.me/' . $waDigits) : '';
?>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.bd-view {
    --bd-ink: #0f3d2e;
    --bd-ink-soft: #1d4d3c;
    --bd-accent: #0E7C4A;
    --bd-accent-hover: #0a5f38;
    --bd-bright: #19A463;
    --bd-muted: #4a6f5f;
    --bd-subtle: #6b8a7c;
    --bd-line: #c9dcd1;
    --bd-line-soft: #e4efe8;
    --bd-surface: #ffffff;
    --bd-radius: 18px;
    --bd-shadow: 0 1px 2px rgba(15, 61, 46, 0.04), 0 12px 32px rgba(15, 61, 46, 0.08);
    --bd-ease: 220ms ease;
    --bd-font-h: 'Manrope', 'Source Sans 3', system-ui, sans-serif;
    --bd-font-b: 'Source Sans 3', system-ui, sans-serif;

    max-width: 920px;
    margin: 8px auto 32px;
    font-family: var(--bd-font-b);
    color: var(--bd-ink);
}

.bd-view h1, .bd-view h2, .bd-view h3 {
    font-family: var(--bd-font-h);
}

.bd-view *:focus-visible {
    outline: 3px solid var(--bd-bright);
    outline-offset: 2px;
}

.bd-view-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}

.bd-view-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 14px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.92rem;
    text-decoration: none;
    border: 1px solid transparent;
    transition: transform var(--bd-ease), box-shadow var(--bd-ease), background var(--bd-ease), color var(--bd-ease);
}

.bd-view-btn:hover { text-decoration: none; transform: translateY(-1px); }
.bd-view-btn svg { width: 16px; height: 16px; flex: none; }

.bd-view-btn-back {
    background: #fff;
    color: var(--bd-ink);
    border-color: var(--bd-line);
    box-shadow: 0 1px 2px rgba(15, 61, 46, 0.04);
}
.bd-view-btn-back:hover { color: var(--bd-ink); border-color: var(--bd-accent); background: #eef7f1; }

.bd-view-btn-wa {
    background: #0E7C4A;
    color: #ffffff !important;
    box-shadow: 0 8px 18px rgba(14, 124, 74, 0.28);
}
.bd-view-btn-wa svg {
    color: #ffffff !important;
    stroke: #ffffff;
}
.bd-view-btn-wa:hover {
    background: #0a5f38;
    color: #ffffff !important;
}
.bd-view-btn-wa:hover svg {
    color: #ffffff !important;
    stroke: #ffffff;
}

.bd-view-btn-mail {
    background: #fff;
    color: var(--bd-accent);
    border-color: var(--bd-line);
}
.bd-view-btn-mail:hover { color: var(--bd-accent-hover); background: #eef7f1; }

.bd-view-hero {
    position: relative;
    overflow: hidden;
    border-radius: 22px;
    padding: 24px;
    margin-bottom: 16px;
    color: #fff;
    border: 1px solid rgba(15, 61, 46, 0.12);
    background:
        radial-gradient(420px 180px at 100% -20%, rgba(25, 164, 99, 0.24), transparent 60%),
        radial-gradient(280px 140px at 0% 120%, rgba(14, 124, 74, 0.14), transparent 55%),
        linear-gradient(135deg, #0f3d2e 0%, #145c42 48%, #0E7C4A 100%);
    box-shadow: 0 14px 36px rgba(15, 61, 46, 0.22);
}

.bd-view-hero::after {
    content: '';
    position: absolute;
    right: -36px;
    top: -36px;
    width: 140px;
    height: 140px;
    border-radius: 50%;
    border: 16px solid rgba(255, 255, 255, 0.06);
    pointer-events: none;
}

.bd-view-hero-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-start;
    gap: 16px;
    flex-wrap: wrap;
}

.bd-view-avatar {
    width: 72px;
    height: 72px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: none;
    font-family: var(--bd-font-h);
    font-size: 1.45rem;
    font-weight: 800;
    color: var(--bd-ink);
    background: #fff;
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.16);
}

.bd-view-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin: 0 0 8px;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.18);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.bd-view-hero h1 {
    margin: 0;
    font-size: clamp(1.5rem, 2.6vw, 2rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.15;
}

.bd-view-hero-meta {
    margin-top: 8px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px 14px;
    color: rgba(255, 255, 255, 0.84);
    font-size: 0.95rem;
}

.bd-view-hero-meta span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.bd-view-hero-meta svg {
    width: 15px;
    height: 15px;
    opacity: 0.9;
}

.bd-view-grid {
    display: grid;
    grid-template-columns: 1.35fr 0.85fr;
    gap: 14px;
}

.bd-view-card {
    background: var(--bd-surface);
    border: 1px solid var(--bd-line-soft);
    border-radius: var(--bd-radius);
    box-shadow: var(--bd-shadow);
    overflow: hidden;
}

.bd-view-card-head {
    padding: 14px 18px;
    border-bottom: 1px solid var(--bd-line-soft);
    background: linear-gradient(180deg, rgba(242, 248, 244, 0.9), #fff);
}

.bd-view-card-head h2 {
    margin: 0;
    font-size: 0.98rem;
    font-weight: 800;
    color: var(--bd-ink);
}

.bd-view-card-head p {
    margin: 3px 0 0;
    color: var(--bd-subtle);
    font-size: 0.86rem;
}

.bd-view-card-body {
    padding: 8px 8px 12px;
}

.bd-view-row {
    display: grid;
    grid-template-columns: 120px 1fr;
    gap: 10px 14px;
    align-items: start;
    padding: 12px 12px;
    border-radius: 12px;
    transition: background var(--bd-ease);
}

.bd-view-row:hover {
    background: #f5faf7;
}

.bd-view-row dt {
    margin: 0;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--bd-subtle);
    padding-top: 3px;
}

.bd-view-row dd {
    margin: 0;
    color: var(--bd-ink-soft);
    font-weight: 600;
    word-break: break-word;
}

.bd-view-row a {
    color: var(--bd-accent);
    font-weight: 700;
    text-decoration: none;
}
.bd-view-row a:hover { text-decoration: underline; }

.bd-view-products {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.bd-view-product {
    display: inline-flex;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
}

.bd-view-product.is-ai {
    background: #0f3d2e;
    color: #8fe3b6;
    border-color: #0f3d2e;
}

.bd-view-chip {
    display: inline-flex;
    align-items: center;
    padding: 5px 11px;
    border-radius: 999px;
    background: #eef7f1;
    border: 1px solid var(--bd-line);
    color: var(--bd-ink);
    font-size: 13px;
    font-weight: 700;
}

.bd-side-stack {
    display: grid;
    gap: 14px;
}

.bd-side-stat {
    position: relative;
    overflow: hidden;
    padding: 16px 18px;
    border-radius: var(--bd-radius);
    border: 1px solid transparent;
    box-shadow: var(--bd-shadow);
}

.bd-side-stat.when {
    background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 55%, #BAE6FD 100%);
    border-color: rgba(3, 105, 161, 0.18);
}

.bd-side-stat.where {
    background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 55%, #FDE68A 100%);
    border-color: rgba(180, 83, 9, 0.18);
}

.bd-side-stat.event {
    background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 55%, #BBF7D0 100%);
    border-color: rgba(14, 124, 74, 0.18);
}

.bd-side-label {
    margin: 0;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--bd-subtle);
}

.bd-side-value {
    margin: 4px 0 0;
    font-family: var(--bd-font-h);
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--bd-ink);
    letter-spacing: -0.02em;
}

.bd-side-sub {
    margin: 2px 0 0;
    color: var(--bd-muted);
    font-size: 0.9rem;
    font-weight: 600;
}

.bd-view-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 4px;
}

@media (max-width: 767px) {
    .bd-view-grid { grid-template-columns: 1fr; }
    .bd-view-row { grid-template-columns: 1fr; gap: 4px; }
    .bd-view-hero { padding: 18px; }
    .bd-view-avatar { width: 60px; height: 60px; border-radius: 16px; font-size: 1.2rem; }
}

@media (prefers-reduced-motion: reduce) {
    .bd-view *, .bd-view *::before, .bd-view *::after {
        transition: none !important;
    }
}
</style>

<div class="bd-view">
    <div class="bd-view-nav">
        <a class="bd-view-btn bd-view-btn-back" href="<?= $path ?>book-demo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back to list
        </a>
        <div class="bd-view-actions">
            <?php if ($email !== '') { ?>
                <a class="bd-view-btn bd-view-btn-mail" href="mailto:<?= esc($email) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
                    Email
                </a>
            <?php } ?>
            <?php if ($waHref !== '') { ?>
                <a class="bd-view-btn bd-view-btn-wa" href="<?= esc($waHref) ?>" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 01-12.4 7.5L3 21l2.1-5.4A8.5 8.5 0 1121 11.5z"/></svg>
                    WhatsApp
                </a>
            <?php } ?>
        </div>
    </div>

    <section class="bd-view-hero" aria-labelledby="bd-view-title">
        <div class="bd-view-hero-top">
            <div class="bd-view-avatar" aria-hidden="true"><?= esc($initials) ?></div>
            <div style="min-width:0;flex:1">
                <p class="bd-view-kicker">
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/></svg>
                    Demo request #<?= $uid ?>
                </p>
                <h1 id="bd-view-title"><?= esc($name) ?></h1>
                <div class="bd-view-hero-meta">
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        <?= esc($dtFull) ?>
                    </span>
                    <?php if ($country !== '') { ?>
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 010 20M12 2a15.3 15.3 0 000 20"/></svg>
                            <?= esc($country) ?>
                        </span>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>

    <div class="bd-view-grid">
        <section class="bd-view-card" aria-labelledby="bd-contact-title">
            <div class="bd-view-card-head">
                <h2 id="bd-contact-title">Visitor details</h2>
                <p>Contact info and demo preferences</p>
            </div>
            <div class="bd-view-card-body">
                <dl>
                    <div class="bd-view-row">
                        <dt>Full name</dt>
                        <dd><?= esc($name) ?></dd>
                    </div>
                    <div class="bd-view-row">
                        <dt>Phone</dt>
                        <dd>
                            <?php if ($phone !== '') { ?>
                                <a href="tel:<?= esc(preg_replace('/\s+/', '', $phone)) ?>"><?= esc($phone) ?></a>
                            <?php } else { ?>-<?php } ?>
                        </dd>
                    </div>
                    <div class="bd-view-row">
                        <dt>Email</dt>
                        <dd>
                            <?php if ($email !== '') { ?>
                                <a href="mailto:<?= esc($email) ?>"><?= esc($email) ?></a>
                            <?php } else { ?>-<?php } ?>
                        </dd>
                    </div>
                    <div class="bd-view-row">
                        <dt>Website</dt>
                        <dd>
                            <?php if ($website !== '') { ?>
                                <a href="<?= esc($websiteHref) ?>" target="_blank" rel="noopener"><?= esc($website) ?></a>
                            <?php } else { ?>-<?php } ?>
                        </dd>
                    </div>
                    <div class="bd-view-row">
                        <dt>Country</dt>
                        <dd><span class="bd-view-chip"><?= esc($country !== '' ? $country : '-') ?></span></dd>
                    </div>
                    <div class="bd-view-row">
                        <dt>Demo for</dt>
                        <dd>
                            <div class="bd-view-products">
                                <?php if (empty($products)) { ?>
                                    <span class="bd-view-product">-</span>
                                <?php } else { ?>
                                    <?php foreach ($products as $product) {
                                        $isAi = stripos($product, 'IntelliSist') !== false;
                                        ?>
                                        <span class="bd-view-product<?= $isAi ? ' is-ai' : '' ?>"><?= esc($product) ?></span>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </dd>
                    </div>
                    <div class="bd-view-row">
                        <dt>Reason</dt>
                        <dd><?= esc($reason !== '' ? $reason : '-') ?></dd>
                    </div>
                    <div class="bd-view-row">
                        <dt>IP address</dt>
                        <dd><?= esc($ip !== '' ? $ip : '-') ?></dd>
                    </div>
                </dl>
            </div>
        </section>

        <aside class="bd-side-stack" aria-label="Submission summary">
            <div class="bd-side-stat when">
                <p class="bd-side-label">Submitted</p>
                <p class="bd-side-value"><?= esc($dtDate) ?></p>
                <p class="bd-side-sub"><?= esc($dtTime) ?></p>
            </div>
            <div class="bd-side-stat where">
                <p class="bd-side-label">Country</p>
                <p class="bd-side-value"><?= esc($country !== '' ? $country : '-') ?></p>
                <p class="bd-side-sub"><?= count($products) ?> product<?= count($products) === 1 ? '' : 's' ?> selected</p>
            </div>
            <div class="bd-side-stat event">
                <p class="bd-side-label">Event</p>
                <p class="bd-side-value"><?= esc($event !== '' ? $event : 'GITEX Global 2026') ?></p>
                <p class="bd-side-sub">Hall 44 · Stand H44-B20</p>
            </div>
        </aside>
    </div>
</div>
