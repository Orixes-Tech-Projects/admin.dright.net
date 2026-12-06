<link rel="stylesheet" href="<?= $template ?>vendors/dataTable/datatables.min.css" type="text/css">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.bd-page {
    --bd-ink: #0f3d2e;
    --bd-ink-soft: #1d4d3c;
    --bd-accent: #0E7C4A;
    --bd-accent-hover: #0a5f38;
    --bd-bright: #19A463;
    --bd-bg: #F2F8F4;
    --bd-surface: #ffffff;
    --bd-muted: #4a6f5f;
    --bd-subtle: #6b8a7c;
    --bd-line: #c9dcd1;
    --bd-line-soft: #e4efe8;
    --bd-amber: #B45309;
    --bd-amber-soft: #FFFBEB;
    --bd-blue: #0369A1;
    --bd-blue-soft: #E0F2FE;
    --bd-danger: #B42318;
    --bd-radius: 16px;
    --bd-radius-sm: 10px;
    --bd-shadow: 0 1px 2px rgba(15, 61, 46, 0.04), 0 10px 28px rgba(15, 61, 46, 0.07);
    --bd-shadow-hover: 0 8px 28px rgba(15, 61, 46, 0.12);
    --bd-ease: 220ms ease;
    --bd-font-h: 'Manrope', 'Source Sans 3', system-ui, sans-serif;
    --bd-font-b: 'Source Sans 3', system-ui, sans-serif;

    font-family: var(--bd-font-b);
    color: var(--bd-ink);
    font-size: 15px;
    line-height: 1.5;
    padding: 8px 4px 28px;
}

.bd-page h1, .bd-page h2, .bd-page h3, .bd-page h4,
.bd-page .bd-stat-value {
    font-family: var(--bd-font-h);
}

.bd-page *:focus-visible {
    outline: 3px solid var(--bd-bright);
    outline-offset: 2px;
}

/* Hero */
.bd-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
    margin: 8px 0 20px;
    padding: 28px 28px;
    min-height: 160px;
    border-radius: 20px;
    border: 1px solid rgba(15, 61, 46, 0.12);
    background:
        radial-gradient(420px 180px at 100% -20%, rgba(25, 164, 99, 0.22), transparent 60%),
        radial-gradient(280px 140px at 0% 120%, rgba(14, 124, 74, 0.12), transparent 55%),
        linear-gradient(135deg, #0f3d2e 0%, #145c42 48%, #0E7C4A 100%);
    box-shadow: 0 14px 36px rgba(15, 61, 46, 0.22);
    color: #fff;
}

.bd-hero::after {
    content: '';
    position: absolute;
    right: -40px;
    top: -40px;
    width: 160px;
    height: 160px;
    border-radius: 50%;
    border: 18px solid rgba(255, 255, 255, 0.06);
    pointer-events: none;
}

.bd-hero-copy {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.bd-kicker {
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

.bd-hero h1 {
    margin: 0;
    font-size: clamp(1.45rem, 2.4vw, 1.9rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.2;
}


.bd-hero-actions {
    position: relative;
    z-index: 1;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.bd-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;
    padding: 0 16px;
    border-radius: var(--bd-radius-sm);
    font-weight: 700;
    font-size: 0.92rem;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: transform var(--bd-ease), box-shadow var(--bd-ease), background var(--bd-ease), color var(--bd-ease);
}

.bd-btn:hover { text-decoration: none; transform: translateY(-1px); }
.bd-btn:active { transform: translateY(0); }

.bd-btn-light {
    background: #fff;
    color: var(--bd-ink);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}
.bd-btn-light:hover { color: var(--bd-ink); box-shadow: 0 12px 24px rgba(0, 0, 0, 0.16); }

.bd-btn-ghost {
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.28);
}
.bd-btn-ghost:hover { background: rgba(255, 255, 255, 0.18); color: #fff; }

.bd-btn-primary {
    background: var(--bd-accent);
    color: #fff;
    box-shadow: 0 8px 18px rgba(14, 124, 74, 0.28);
}
.bd-btn-primary:hover { background: var(--bd-accent-hover); color: #fff; }

.bd-btn-excel {
    background: #107C41;
    color: #fff !important;
    box-shadow: 0 8px 18px rgba(16, 124, 65, 0.28);
}
.bd-btn-excel:hover { background: #0b5c30; color: #fff !important; }

.bd-btn-pdf {
    background: #B42318;
    color: #fff !important;
    box-shadow: 0 8px 18px rgba(180, 35, 24, 0.28);
}
.bd-btn-pdf:hover { background: #912018; color: #fff !important; }

/* Stats */
.bd-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 18px;
}

.bd-stat {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    min-height: 108px;
    border-radius: 18px;
    border: 1px solid transparent;
    box-shadow: var(--bd-shadow);
    transition: transform var(--bd-ease), box-shadow var(--bd-ease);
}

.bd-stat:hover {
    transform: translateY(-3px);
    box-shadow: var(--bd-shadow-hover);
}

.bd-stat::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 5px;
    border-radius: 18px 0 0 18px;
    background: linear-gradient(180deg, var(--tile-a), var(--tile-b));
}

.bd-stat::after {
    content: '';
    position: absolute;
    right: -20px; bottom: -24px;
    width: 90px; height: 90px;
    border-radius: 50%;
    background: radial-gradient(circle, var(--tile-b) 0%, transparent 70%);
    opacity: 0.45;
    z-index: 0;
    pointer-events: none;
}

.bd-stat-inner {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 14px;
    height: 100%;
    padding: 18px 18px 18px 20px;
}

.bd-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.72);
    color: var(--tile-a);
    flex: none;
    box-shadow: inset 0 0 0 1px rgba(15, 61, 46, 0.06);
}

.bd-stat-icon svg { width: 22px; height: 22px; }

.bd-stat-label {
    margin: 0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--bd-subtle);
}

.bd-stat-value {
    margin: 2px 0 0;
    font-size: 1.85rem;
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.1;
    color: var(--bd-ink);
}

.bd-stat.total {
    --tile-a: #0E7C4A;
    --tile-b: #86EFAC;
    background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 55%, #BBF7D0 100%);
    border-color: rgba(14, 124, 74, 0.18);
}

.bd-stat.today {
    --tile-a: #0369A1;
    --tile-b: #7DD3FC;
    background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 55%, #BAE6FD 100%);
    border-color: rgba(3, 105, 161, 0.18);
}

.bd-stat.countries {
    --tile-a: #B45309;
    --tile-b: #FCD34D;
    background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 55%, #FDE68A 100%);
    border-color: rgba(180, 83, 9, 0.18);
}

/* Panel */
.bd-panel {
    background: var(--bd-surface);
    border: 2px solid var(--bd-line);
    border-radius: var(--bd-radius);
    box-shadow: var(--bd-shadow);
    overflow: hidden;
}

.bd-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 14px 18px;
    border-bottom: 2px solid var(--bd-line);
    background: linear-gradient(180deg, #f7fbf8 0%, #ffffff 100%);
}

.bd-panel-head h2 {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--bd-ink);
}

.bd-filter-toggle {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 40px;
    padding: 0 14px;
    border-radius: 10px;
    border: 2px solid var(--bd-ink);
    background: #fff;
    color: var(--bd-ink);
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(15, 61, 46, 0.06);
    transition: background var(--bd-ease), border-color var(--bd-ease), color var(--bd-ease), box-shadow var(--bd-ease);
}

.bd-filter-toggle:hover,
.bd-filter-toggle[aria-expanded="true"] {
    background: var(--bd-ink);
    border-color: var(--bd-ink);
    color: #fff;
    box-shadow: 0 6px 14px rgba(15, 61, 46, 0.18);
}

.bd-filter-toggle svg {
    width: 16px;
    height: 16px;
    transition: transform var(--bd-ease);
}

.bd-filter-toggle[aria-expanded="true"] svg.bd-chevron {
    transform: rotate(180deg);
}

.bd-filters {
    display: none;
    grid-template-columns: 1.6fr 1fr 1fr 1fr auto auto;
    gap: 10px;
    padding: 14px 18px 16px;
    border-bottom: 1px solid var(--bd-line-soft);
    background:
        linear-gradient(180deg, rgba(242, 248, 244, 0.85), rgba(255, 255, 255, 0.9));
}

.bd-filters.is-open {
    display: grid;
}

.bd-field {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}

.bd-field label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--bd-subtle);
    margin: 0;
}

.bd-field .form-control,
.bd-filters .form-control {
    min-height: 42px;
    border: 1.5px solid var(--bd-line);
    border-radius: 10px;
    background: #fff;
    color: var(--bd-ink);
    font-size: 14px;
    box-shadow: none;
    transition: border-color var(--bd-ease), box-shadow var(--bd-ease);
}

.bd-field .form-control:focus,
.bd-filters .form-control:focus {
    border-color: var(--bd-accent);
    box-shadow: 0 0 0 3px rgba(25, 164, 99, 0.18);
}

.bd-filter-actions {
    display: flex;
    align-items: flex-end;
    gap: 8px;
}

.bd-table-wrap {
    padding: 8px 10px 14px;
}

.bd-page #BookDemoTable {
    width: 100% !important;
    border-collapse: separate !important;
    border-spacing: 0 8px !important;
    margin: 0 !important;
}

.bd-page #BookDemoTable thead th {
    border: 0 !important;
    background: transparent !important;
    color: var(--bd-subtle);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 8px 12px !important;
    white-space: nowrap;
}

.bd-page #BookDemoTable tbody tr {
    background: #fff;
    box-shadow: 0 1px 0 rgba(15, 61, 46, 0.04);
    transition: transform var(--bd-ease), box-shadow var(--bd-ease);
}

.bd-page #BookDemoTable tbody tr:hover {
    box-shadow: 0 8px 22px rgba(15, 61, 46, 0.08);
}

.bd-page #BookDemoTable tbody td {
    border-top: 1px solid var(--bd-line-soft) !important;
    border-bottom: 1px solid var(--bd-line-soft) !important;
    background: #fff;
    padding: 14px 12px !important;
    vertical-align: middle !important;
    color: var(--bd-ink-soft);
}

.bd-page #BookDemoTable tbody td:first-child {
    border-left: 1px solid var(--bd-line-soft) !important;
    border-radius: 12px 0 0 12px;
}

.bd-page #BookDemoTable tbody td:last-child {
    border-right: 1px solid var(--bd-line-soft) !important;
    border-radius: 0 12px 12px 0;
}

.bd-page .dataTables_wrapper .dataTables_info,
.bd-page .dataTables_wrapper .dataTables_paginate {
    padding: 8px 10px 4px;
    color: var(--bd-muted);
}

.bd-page .dataTables_wrapper .paginate_button {
    border-radius: 8px !important;
    border: 1px solid transparent !important;
}

.bd-page .dataTables_wrapper .paginate_button.current {
    background: var(--bd-ink) !important;
    color: #fff !important;
    border-color: var(--bd-ink) !important;
}

.bd-page .dataTables_processing {
    background: rgba(255, 255, 255, 0.92) !important;
    border: 1px solid var(--bd-line) !important;
    border-radius: 12px !important;
    color: var(--bd-ink) !important;
    box-shadow: var(--bd-shadow) !important;
}

/* Cell content */
.bd-person {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 160px;
}

.bd-avatar {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: none;
    font-family: var(--bd-font-h);
    font-weight: 800;
    font-size: 13px;
    color: #fff;
    background: linear-gradient(135deg, #145c42, #19A463);
    box-shadow: 0 4px 10px rgba(14, 124, 74, 0.25);
}

.bd-person-name {
    font-weight: 700;
    color: var(--bd-ink);
    line-height: 1.25;
}

.bd-person-meta {
    font-size: 12px;
    color: var(--bd-subtle);
}

.bd-contact a {
    color: var(--bd-accent);
    font-weight: 600;
    text-decoration: none;
}
.bd-contact a:hover { text-decoration: underline; }
.bd-contact-sub { font-size: 12px; color: var(--bd-subtle); margin-top: 2px; }

.bd-chip {
    display: inline-flex;
    align-items: center;
    max-width: 100%;
    padding: 4px 10px;
    border-radius: 999px;
    background: #eef7f1;
    border: 1px solid var(--bd-line);
    color: var(--bd-ink);
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bd-products {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    max-width: 220px;
}

.bd-product {
    display: inline-flex;
    padding: 3px 8px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.01em;
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
}

.bd-product.is-ai {
    background: #0f3d2e;
    color: #8fe3b6;
    border-color: #0f3d2e;
}

.bd-reason {
    display: block;
    max-width: 180px;
    font-size: 13px;
    font-weight: 600;
    color: var(--bd-ink-soft);
    line-height: 1.35;
}

.bd-datetime {
    min-width: 118px;
}
.bd-datetime .d {
    font-weight: 700;
    color: var(--bd-ink);
    font-size: 13px;
}
.bd-datetime .t {
    font-size: 12px;
    color: var(--bd-subtle);
}

.bd-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    justify-content: flex-end;
}

.bd-icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 36px;
    padding: 0 12px;
    border-radius: 5px;
    border: none;
    font-family: var(--bd-font-h);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.01em;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(15, 61, 46, 0.10);
    transition: transform var(--bd-ease), box-shadow var(--bd-ease), background var(--bd-ease), color var(--bd-ease), filter var(--bd-ease);
}

.bd-icon-btn.view {
    background: linear-gradient(135deg, #0E7C4A 0%, #19A463 100%);
    color: #ffffff !important;
}

.bd-icon-btn.view span,
.bd-icon-btn.view svg {
    color: #ffffff !important;
    stroke: #ffffff;
}

.bd-icon-btn.view:hover,
.bd-icon-btn.view:hover span,
.bd-icon-btn.view:hover svg {
    color: #ffffff !important;
    stroke: #ffffff;
    text-decoration: none;
}

.bd-icon-btn.view:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 16px rgba(14, 124, 74, 0.28);
    filter: brightness(1.04);
}

.bd-icon-btn.danger {
    background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);
    color: #ffffff !important;
}

.bd-icon-btn.danger span,
.bd-icon-btn.danger svg {
    color: #ffffff !important;
    stroke: #ffffff;
}

.bd-icon-btn.danger:hover,
.bd-icon-btn.danger:hover span,
.bd-icon-btn.danger:hover svg {
    color: #ffffff !important;
    stroke: #ffffff;
    text-decoration: none;
}

.bd-icon-btn.danger:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 16px rgba(220, 38, 38, 0.28);
    filter: brightness(1.04);
}

.bd-icon-btn:active {
    transform: translateY(0);
}

.bd-icon-btn svg { width: 14px; height: 14px; flex: none; }

.bd-empty {
    text-align: center;
    padding: 36px 16px;
    color: var(--bd-muted);
}

@media (max-width: 1199px) {
    .bd-filters {
        grid-template-columns: 1fr 1fr 1fr;
    }
    .bd-filter-actions {
        grid-column: 1 / -1;
        justify-content: flex-end;
    }
}

@media (max-width: 991px) {
    .bd-stats { grid-template-columns: 1fr; }
}

@media (max-width: 767px) {
    .bd-filters { grid-template-columns: 1fr 1fr; }
    .bd-hero { padding: 18px; }
    .bd-page #BookDemoTable tbody td { padding: 12px 10px !important; }
}

@media (max-width: 575px) {
    .bd-filters { grid-template-columns: 1fr; }
}

@media (prefers-reduced-motion: reduce) {
    .bd-page *, .bd-page *::before, .bd-page *::after {
        transition: none !important;
        animation: none !important;
    }
}
</style>

<div class="bd-page">
    <section class="bd-hero" aria-labelledby="bd-page-title">
        <div class="bd-hero-copy">
            <p class="bd-kicker">
                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/></svg>
                GITEX Global 2026
            </p>
            <h1 id="bd-page-title">Book Demo Requests</h1>
        </div>
        <div class="bd-hero-actions">
            <button type="button" class="bd-btn bd-btn-excel" onclick="ExportBookDemo('excel')" title="Download Excel">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h2l1.5 3L13 13h2l-2.5 5L15 23h-2l-1.5-3L10 23H8l2.5-5L8 13z"/></svg>
                Excel
            </button>
            <button type="button" class="bd-btn bd-btn-pdf" onclick="ExportBookDemo('pdf')" title="Download PDF">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M9 15h6M9 11h6M9 19h4"/></svg>
                PDF
            </button>
            <?php if (!empty($can_link)) { ?>
                <a class="bd-btn bd-btn-light" href="<?= $path ?>book-demo/link">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
                    Secure Link / QR
                </a>
            <?php } ?>
            <button type="button" class="bd-btn bd-btn-ghost" onclick="ReloadBookDemoTable()">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M23 4v6h-6M1 20v-6h6"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>
                Refresh
            </button>
        </div>
    </section>

    <section class="bd-stats" aria-label="Request summary">
        <article class="bd-stat total">
            <div class="bd-stat-inner">
                <div class="bd-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                </div>
                <div>
                    <p class="bd-stat-label">Total requests</p>
                    <p class="bd-stat-value"><?= (int) ($stats['total'] ?? 0) ?></p>
                </div>
            </div>
        </article>
        <article class="bd-stat today">
            <div class="bd-stat-inner">
                <div class="bd-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <div>
                    <p class="bd-stat-label">Received today</p>
                    <p class="bd-stat-value"><?= (int) ($stats['today'] ?? 0) ?></p>
                </div>
            </div>
        </article>
        <article class="bd-stat countries">
            <div class="bd-stat-inner">
                <div class="bd-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 010 20M12 2a15.3 15.3 0 000 20"/></svg>
                </div>
                <div>
                    <p class="bd-stat-label">Countries</p>
                    <p class="bd-stat-value"><?= (int) ($stats['countries'] ?? 0) ?></p>
                </div>
            </div>
        </article>
    </section>

    <section class="bd-panel" aria-labelledby="bd-list-title">
        <div class="bd-panel-head">
            <h2 id="bd-list-title">Incoming leads</h2>
            <button type="button" class="bd-filter-toggle" id="bdFilterToggle" aria-expanded="false" aria-controls="bdFiltersPanel">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/></svg>
                Filters
                <svg class="bd-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
            </button>
        </div>

        <div class="bd-filters" id="bdFiltersPanel">
            <div class="bd-field" style="grid-column: span 1;">
                <label for="bdKeyword">Search</label>
                <input type="text" id="bdKeyword" class="form-control" placeholder="Name, email, phone, product…">
            </div>
            <div class="bd-field">
                <label for="bdCountry">Country</label>
                <input type="text" id="bdCountry" class="form-control" placeholder="e.g. UAE">
            </div>
            <div class="bd-field">
                <label for="bdFrom">From</label>
                <input type="date" id="bdFrom" class="form-control">
            </div>
            <div class="bd-field">
                <label for="bdTo">To</label>
                <input type="date" id="bdTo" class="form-control">
            </div>
            <div class="bd-filter-actions">
                <button type="button" class="bd-btn bd-btn-primary" onclick="ReloadBookDemoTable()">Apply</button>
                <button type="button" class="bd-btn bd-btn-ghost" style="background:#eef7f1;color:var(--bd-ink);border:1px solid var(--bd-line);" onclick="ClearBookDemoFilters()">Clear</button>
            </div>
        </div>

        <div class="bd-table-wrap table-responsive">
            <table class="table" id="BookDemoTable" style="width:100%">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Visitor</th>
                    <th>Contact</th>
                    <th>Country</th>
                    <th>Demo for</th>
                    <th>Reason</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
                </thead>
            </table>
        </div>
    </section>
</div>

<script src="<?= $template ?>vendors/dataTable/datatables.min.js"></script>
<script>
var BookDemoDT = null;

function ReloadBookDemoTable() {
    if (BookDemoDT) BookDemoDT.ajax.reload();
}

function BookDemoFilterQuery() {
    var q = [];
    var keyword = $('#bdKeyword').val();
    var country = $('#bdCountry').val();
    var from = $('#bdFrom').val();
    var to = $('#bdTo').val();
    if (keyword) q.push('keyword=' + encodeURIComponent(keyword));
    if (country) q.push('country=' + encodeURIComponent(country));
    if (from) q.push('from=' + encodeURIComponent(from));
    if (to) q.push('to=' + encodeURIComponent(to));
    return q.length ? ('?' + q.join('&')) : '';
}

function ExportBookDemo(type) {
    var base = '<?= $path ?>book-demo/' + (type === 'pdf' ? 'export-pdf' : 'export-excel');
    var url = base + BookDemoFilterQuery();
    if (type === 'pdf') {
        window.open(url, '_blank');
    } else {
        window.location.href = url;
    }
}

function ClearBookDemoFilters() {
    $('#bdKeyword').val('');
    $('#bdCountry').val('');
    $('#bdFrom').val('');
    $('#bdTo').val('');
    ReloadBookDemoTable();
}

function DeleteBookDemo(uid) {
    if (!confirm('Delete this demo request?')) return;
    $.post('<?= $path ?>book-demo/delete', {UID: uid}, function (resp) {
        try { resp = (typeof resp === 'string') ? JSON.parse(resp) : resp; } catch (e) { resp = {}; }
        if (resp.status === 'success') {
            ReloadBookDemoTable();
        } else {
            alert(resp.message || 'Could not delete');
        }
    });
}

$(function () {
    $('#bdFilterToggle').on('click', function () {
        var open = $('#bdFiltersPanel').toggleClass('is-open').hasClass('is-open');
        $(this).attr('aria-expanded', open ? 'true' : 'false');
    });

    BookDemoDT = $('#BookDemoTable').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        order: [],
        pageLength: 10,
        language: {
            processing: 'Loading requests…',
            emptyTable: '<div class="bd-empty">No demo requests yet. Share your secure link to start collecting leads.</div>',
            zeroRecords: '<div class="bd-empty">No matching requests for these filters.</div>',
            info: 'Showing _START_–_END_ of _TOTAL_',
            infoEmpty: 'No records',
            paginate: { previous: 'Prev', next: 'Next' }
        },
        ajax: {
            url: '<?= $path ?>book-demo/datatable',
            type: 'POST',
            data: function (d) {
                d.keyword = $('#bdKeyword').val();
                d.country = $('#bdCountry').val();
                d.from = $('#bdFrom').val();
                d.to = $('#bdTo').val();
            }
        },
        columns: [
            {orderable: false, width: '40px'},
            {orderable: false},
            {orderable: false},
            {orderable: false},
            {orderable: false},
            {orderable: false},
            {orderable: false},
            {orderable: false, className: 'text-right'}
        ]
    });

    $('#bdKeyword, #bdCountry').on('keyup', function (e) {
        if (e.key === 'Enter') ReloadBookDemoTable();
    });
});
</script>
