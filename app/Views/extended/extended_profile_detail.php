<?php

$ExtendedModel = new \App\Models\ExtendedModel();
$profile = $HospitalData[0];
$profileName = trim((string)($profile['FullName'] ?? ''));
$nameParts = preg_split('/\s+/', $profileName) ?: [];
$initials = strtoupper(
    substr($nameParts[0] ?? 'P', 0, 1) .
    substr($nameParts[1] ?? ($nameParts[0] ?? 'R'), 0, 1)
);
$profileStatus = strtolower((string)($profile['Status'] ?? ''));
$isActive = ($profileStatus === 'active');
$userCount = is_array($HospitalAdminUsers) ? count($HospitalAdminUsers) : 0;
$settingsCount = is_array($HospitalAdminSettings) ? count($HospitalAdminSettings) : 0;
$email = trim((string)($profile['Email'] ?? ''));
$contact = trim((string)($profile['ContactNo'] ?? ''));
$dbName = (string)($profile['DatabaseName'] ?? '');
$subDomain = trim((string)($profile['SubDomainUrl'] ?? ''));

?>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    .epd-page {
        --epd-primary: #0F766E;
        --epd-primary-hover: #0D9488;
        --epd-primary-soft: #F0FDFA;
        --epd-primary-ink: #134E4A;
        --epd-accent: #0891B2;
        --epd-cta: #16A34A;
        --epd-cta-hover: #15803D;
        --epd-bg: #F8FAFC;
        --epd-surface: #FFFFFF;
        --epd-ink: #0F172A;
        --epd-text: #1E293B;
        --epd-muted: #64748B;
        --epd-line: #E2E8F0;
        --epd-line-soft: #CCFBF1;
        --epd-danger: #DC2626;
        --epd-amber: #D97706;
        --epd-radius: 14px;
        --epd-radius-sm: 10px;
        --epd-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 10px 28px rgba(15, 118, 110, 0.08);
        --epd-ease: 220ms ease;
        --epd-font-heading: 'Lexend', 'Source Sans 3', system-ui, sans-serif;
        --epd-font-body: 'Source Sans 3', system-ui, sans-serif;

        font-family: var(--epd-font-body);
        color: var(--epd-text);
        font-size: 15px;
        line-height: 1.5;
        padding-bottom: 28px;
    }

    .epd-page h1,
    .epd-page h2,
    .epd-page h3,
    .epd-page h4,
    .epd-page h5,
    .epd-page h6 {
        font-family: var(--epd-font-heading);
        color: var(--epd-ink);
    }

    .epd-page *:focus-visible {
        outline: 2px solid var(--epd-accent);
        outline-offset: 2px;
    }

    .epd-page .card {
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .epd-page .card > .card-body {
        display: none !important;
    }

    .epd-hero {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding: 22px 24px;
        border-radius: 18px;
        background:
            linear-gradient(135deg, rgba(15, 118, 110, 0.12) 0%, rgba(240, 253, 250, 0.96) 40%, #fff 100%),
            var(--epd-surface);
        border: 1px solid var(--epd-line-soft);
        box-shadow: var(--epd-shadow);
        position: relative;
        overflow: hidden;
        animation: epdFadeUp 420ms ease both;
    }

    .epd-hero::after {
        content: "";
        position: absolute;
        right: -40px;
        top: -40px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(8, 145, 178, 0.16), transparent 70%);
        pointer-events: none;
    }

    .epd-hero-main {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
        position: relative;
        z-index: 1;
    }

    .epd-avatar {
        width: 72px;
        height: 72px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-family: var(--epd-font-heading);
        font-size: 1.45rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #fff;
        background: linear-gradient(145deg, #0F766E 0%, #0891B2 100%);
        box-shadow: 0 10px 24px rgba(15, 118, 110, 0.28);
    }

    .epd-kicker {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0 0 6px;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(15, 118, 110, 0.1);
        color: var(--epd-primary-ink);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .epd-hero h1 {
        margin: 0 0 8px;
        font-size: clamp(1.35rem, 2.2vw, 1.75rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .epd-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .epd-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        max-width: 100%;
        padding: 6px 12px;
        border-radius: 999px;
        background: #fff;
        border: 1px solid #CBD5E1;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: border-color var(--epd-ease), color var(--epd-ease), background var(--epd-ease);
    }

    .epd-chip i {
        color: var(--epd-primary);
        font-size: 12px;
    }

    .epd-chip span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    a.epd-chip:hover {
        color: var(--epd-primary-ink);
        border-color: var(--epd-line-soft);
        background: #fff;
        text-decoration: none;
    }

    .epd-hero-side {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
        position: relative;
        z-index: 1;
    }

    .epd-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .epd-status.is-active {
        background: #DCFCE7;
        color: #166534;
    }

    .epd-status.is-blocked {
        background: #FEE2E2;
        color: #991B1B;
    }

    .epd-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
    }

    .epd-status.is-blocked .epd-status-dot {
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }

    .epd-stats {
        display: flex;
        gap: 10px;
    }

    .epd-stat {
        min-width: 88px;
        padding: 10px 14px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid var(--epd-line);
        text-align: center;
    }

    .epd-stat strong {
        display: block;
        font-family: var(--epd-font-heading);
        font-size: 1.15rem;
        color: var(--epd-ink);
        line-height: 1.1;
    }

    .epd-stat span {
        font-size: 11px;
        font-weight: 600;
        color: var(--epd-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .epd-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .epd-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 8px 14px;
        border-radius: 10px;
        border: 1px solid transparent;
        font-family: var(--epd-font-heading);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: transform var(--epd-ease), box-shadow var(--epd-ease), background var(--epd-ease), border-color var(--epd-ease), color var(--epd-ease);
        text-decoration: none !important;
    }

    .epd-btn:hover {
        transform: translateY(-1px);
    }

    .epd-btn-ghost {
        background: #fff;
        color: var(--epd-primary-ink);
        border-color: var(--epd-line);
    }

    .epd-btn-ghost:hover {
        border-color: var(--epd-primary);
        color: var(--epd-primary);
        box-shadow: 0 6px 16px rgba(15, 118, 110, 0.1);
    }

    .epd-btn-primary {
        background: linear-gradient(135deg, var(--epd-primary), var(--epd-accent));
        color: #fff !important;
        box-shadow: 0 8px 18px rgba(15, 118, 110, 0.25);
    }

    .epd-btn-primary:hover {
        background: linear-gradient(135deg, var(--epd-primary-hover), #0E7490);
        color: #fff !important;
        box-shadow: 0 10px 22px rgba(15, 118, 110, 0.3);
    }

    .epd-btn-success {
        background: linear-gradient(135deg, var(--epd-cta), #22C55E);
        color: #fff !important;
        box-shadow: 0 8px 18px rgba(22, 163, 74, 0.25);
        min-width: 140px;
    }

    .epd-btn-success:hover {
        background: linear-gradient(135deg, var(--epd-cta-hover), #16A34A);
        color: #fff !important;
    }

    .epd-shell {
        border-radius: var(--epd-radius);
        background: var(--epd-surface);
        border: 1px solid var(--epd-line);
        box-shadow: var(--epd-shadow);
        overflow: hidden;
        animation: epdFadeUp 520ms ease both;
    }

    .epd-tabs {
        display: flex;
        gap: 6px;
        padding: 12px;
        margin: 0;
        list-style: none;
        background: linear-gradient(180deg, #F8FAFC 0%, #fff 100%);
        border-bottom: 1px solid var(--epd-line);
    }

    .epd-tabs .nav-item {
        margin: 0;
    }

    .epd-tabs .nav-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 42px;
        padding: 8px 16px;
        border-radius: 11px;
        border: 1px solid transparent;
        color: var(--epd-muted) !important;
        font-family: var(--epd-font-heading);
        font-size: 13px;
        font-weight: 600;
        background: transparent;
        transition: all var(--epd-ease);
    }

    .epd-tabs .nav-link i {
        font-size: 13px;
    }

    .epd-tabs .nav-link:hover {
        color: var(--epd-primary-ink) !important;
        background: var(--epd-primary-soft);
        border-color: var(--epd-line-soft);
    }

    .epd-tabs .nav-link.active {
        color: #fff !important;
        background: linear-gradient(135deg, var(--epd-primary), var(--epd-accent));
        border-color: transparent;
        box-shadow: 0 8px 18px rgba(15, 118, 110, 0.22);
    }

    .epd-tab-body {
        padding: 22px 22px 18px;
    }

    .epd-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--epd-line);
    }

    .epd-panel-head h3 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .epd-panel-head p {
        margin: 4px 0 0;
        color: #475569;
        font-size: 13px;
    }

    .epd-settings-grid {
        display: block;
        border: 1px solid var(--epd-line);
        border-radius: 12px;
        background: #fff;
        overflow: hidden;
    }

    /* Kill Bootstrap row/col layout inside settings */
    .epd-page #AdminSettingsForm .form-group.row {
        display: grid !important;
        grid-template-columns: minmax(180px, 260px) minmax(0, 1fr) !important;
        align-items: center !important;
        column-gap: 16px !important;
        row-gap: 8px !important;
        float: none !important;
        clear: both !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 10px 16px !important;
        border: 0 !important;
        border-bottom: 1px solid #F1F5F9 !important;
        border-radius: 0 !important;
        background: #fff !important;
        box-shadow: none !important;
        min-height: 0 !important;
    }

    .epd-page #AdminSettingsForm .form-group.row:nth-child(even) {
        background: #F8FAFC !important;
    }

    .epd-page #AdminSettingsForm .form-group.row:last-child {
        border-bottom: 0 !important;
    }

    .epd-page #AdminSettingsForm .form-group.row:hover {
        background: #F0FDFA !important;
    }

    .epd-page #AdminSettingsForm .form-group.row::before,
    .epd-page #AdminSettingsForm .form-group.row::after {
        display: none !important;
        content: none !important;
    }

    .epd-page #AdminSettingsForm .form-group.row > [class*="col-"],
    .epd-page #AdminSettingsForm .form-group.row > label,
    .epd-page #AdminSettingsForm .form-group.row > div {
        float: none !important;
        position: static !important;
        left: auto !important;
        right: auto !important;
        top: auto !important;
        bottom: auto !important;
        width: auto !important;
        max-width: none !important;
        min-height: 0 !important;
        flex: none !important;
        flex-basis: auto !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .epd-page #AdminSettingsForm .form-group.row > label.form-control-label,
    .epd-page #AdminSettingsForm .form-group.row > label {
        grid-column: 1 !important;
        align-self: center !important;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 1.35 !important;
        font-family: var(--epd-font-heading);
        font-size: 13px !important;
        font-weight: 600 !important;
        letter-spacing: 0;
        color: var(--epd-ink) !important;
        text-align: left !important;
        white-space: normal !important;
        word-break: break-word;
    }

    .epd-page #AdminSettingsForm .form-group.row > div {
        grid-column: 2 !important;
        display: block !important;
        min-width: 0 !important;
        overflow: visible !important;
    }

    .epd-page #AdminSettingsForm .form-control,
    .epd-page #AdminSettingsForm select.form-control,
    .epd-page #AdminSettingsForm textarea.form-control,
    .epd-page #AdminSettingsForm input.form-control {
        display: block !important;
        width: 100% !important;
        max-width: 520px !important;
        height: 38px !important;
        min-height: 38px !important;
        margin: 0 !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 8px !important;
        background: #fff !important;
        color: var(--epd-ink) !important;
        padding: 7px 12px !important;
        box-shadow: none !important;
        transition: border-color var(--epd-ease), box-shadow var(--epd-ease);
        font-size: 14px !important;
        line-height: 1.4 !important;
    }

    .epd-page #AdminSettingsForm select.form-control {
        padding-right: 32px !important;
    }

    .epd-page #AdminSettingsForm textarea.form-control {
        height: auto !important;
        min-height: 88px !important;
        max-width: 100% !important;
        resize: vertical;
    }

    .epd-page #AdminSettingsForm input[type="file"].form-control {
        height: auto !important;
        min-height: 38px !important;
        max-width: 520px !important;
        float: none !important;
        width: 100% !important;
    }

    .epd-page #AdminSettingsForm .form-group.row img {
        float: none !important;
        display: block;
        margin-top: 8px;
        max-height: 64px;
    }

    .epd-page #AdminSettingsForm .form-control:hover,
    .epd-page #AdminSettingsForm select.form-control:hover {
        border-color: #94A3B8 !important;
    }

    .epd-page #AdminSettingsForm .form-control[readonly],
    .epd-page #AdminSettingsForm input.form-control[readonly] {
        background: #F1F5F9 !important;
        border-color: #E2E8F0 !important;
        color: #475569 !important;
        cursor: not-allowed;
        box-shadow: none !important;
    }

    .epd-page #AdminSettingsForm .form-group.row.is-readonly-id:hover {
        background: #F8FAFC !important;
    }

    .epd-page #AdminSettingsForm .form-control:focus,
    .epd-page #AdminSettingsForm select.form-control:focus,
    .epd-page #AdminSettingsForm textarea.form-control:focus {
        border-color: var(--epd-accent) !important;
        box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.16) !important;
        outline: none !important;
        background: #fff !important;
    }

    .epd-page #AdminSettingsForm .form-control::placeholder {
        color: #94A3B8;
    }

    .epd-page #AdminSettingsForm small.red {
        display: block;
        margin-top: 6px;
        color: var(--epd-amber);
        font-size: 12px;
    }

    .epd-page #AdminSettingsForm .radio.radio-inline {
        display: inline-flex !important;
        align-items: center;
        float: none !important;
        margin: 0 8px 6px 0 !important;
        padding: 0 !important;
    }

    .epd-page #AdminSettingsForm .radio.radio-inline label {
        display: inline-flex !important;
        align-items: center;
        gap: 7px;
        min-height: 34px;
        margin: 0 !important;
        padding: 5px 12px !important;
        border-radius: 8px;
        border: 1px solid var(--epd-line);
        background: #fff;
        color: var(--epd-muted);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all var(--epd-ease);
        white-space: nowrap;
    }

    .epd-page #AdminSettingsForm .radio.radio-inline input[type="radio"] {
        width: 14px;
        height: 14px;
        margin: 0 !important;
        flex-shrink: 0;
        accent-color: var(--epd-primary);
    }

    .epd-page #AdminSettingsForm .radio.radio-inline label:has(input:checked),
    .epd-page #AdminSettingsForm .radio.radio-inline label.is-checked {
        color: var(--epd-primary-ink);
        background: var(--epd-primary-soft);
        border-color: #5EEAD4;
        box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.08);
    }

    @media (max-width: 767px) {
        .epd-page #AdminSettingsForm .form-group.row {
            grid-template-columns: 1fr !important;
            align-items: start !important;
            padding: 12px 14px !important;
        }

        .epd-page #AdminSettingsForm .form-group.row > label.form-control-label,
        .epd-page #AdminSettingsForm .form-group.row > label {
            grid-column: 1 !important;
            margin-bottom: 2px !important;
        }

        .epd-page #AdminSettingsForm .form-group.row > div {
            grid-column: 1 !important;
        }

        .epd-page #AdminSettingsForm .form-control,
        .epd-page #AdminSettingsForm select.form-control,
        .epd-page #AdminSettingsForm textarea.form-control {
            max-width: 100% !important;
        }
    }

    .epd-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid var(--epd-line);
    }

    .epd-form-footer #AdminSettingResponse {
        flex: 1 1 220px;
        min-width: 0;
    }

    .epd-form-footer .alert {
        margin: 0;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .epd-users-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .epd-users-toolbar h3 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .epd-users-toolbar p {
        margin: 4px 0 0;
        color: var(--epd-muted);
        font-size: 13px;
    }

    .epd-table-wrap {
        border: 1px solid var(--epd-line);
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }

    .epd-page #UsersList {
        margin: 0;
        border: 0;
    }

    .epd-page #UsersList thead th {
        border-top: 0;
        border-bottom: 1px solid var(--epd-line);
        background: #F8FAFC;
        color: var(--epd-muted);
        font-family: var(--epd-font-heading);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 12px 14px;
        white-space: nowrap;
    }

    .epd-page #UsersList tbody td {
        padding: 13px 14px;
        vertical-align: middle;
        border-color: #F1F5F9;
        color: var(--epd-text);
        font-size: 14px;
    }

    .epd-page #UsersList tbody tr:hover {
        background: #F0FDFA;
    }

    .epd-user-name {
        font-weight: 600;
        color: var(--epd-ink);
    }

    .epd-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid var(--epd-line);
        background: #fff;
        color: var(--epd-primary) !important;
        transition: all var(--epd-ease);
    }

    .epd-edit-btn:hover {
        background: var(--epd-primary);
        border-color: var(--epd-primary);
        color: #fff !important;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.2);
        text-decoration: none;
    }

    @keyframes epdFadeUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 991px) {
        .epd-hero-side {
            align-items: flex-start;
            width: 100%;
        }

        .epd-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 575px) {
        .epd-hero {
            padding: 18px;
        }

        .epd-hero-main {
            align-items: flex-start;
        }

        .epd-avatar {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            font-size: 1.15rem;
        }

        .epd-tab-body {
            padding: 16px;
        }

        .epd-stats {
            width: 100%;
        }

        .epd-stat {
            flex: 1;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .epd-hero,
        .epd-shell,
        .epd-btn {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="row epd-page">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Extended Profile</h6>
            </div>

            <div class="epd-hero">
                <div class="epd-hero-main">
                    <div class="epd-avatar" aria-hidden="true"><?= htmlspecialchars($initials) ?></div>
                    <div>
                        <p class="epd-kicker"><i class="fa fa-hospital-o"></i> Extended Profile</p>
                        <h1><?= htmlspecialchars($profileName) ?></h1>
                        <div class="epd-meta">
                            <?php if ($email !== '') { ?>
                                <a class="epd-chip" href="mailto:<?= htmlspecialchars($email) ?>">
                                    <i class="fa fa-envelope-o"></i>
                                    <span><?= htmlspecialchars($email) ?></span>
                                </a>
                            <?php } ?>
                            <?php if ($contact !== '') { ?>
                                <a class="epd-chip" href="tel:<?= htmlspecialchars($contact) ?>">
                                    <i class="fa fa-phone"></i>
                                    <span><?= htmlspecialchars($contact) ?></span>
                                </a>
                            <?php } ?>
                            <?php if ($dbName !== '') { ?>
                                <span class="epd-chip">
                                    <i class="fa fa-database"></i>
                                    <span><?= htmlspecialchars($dbName) ?></span>
                                </span>
                            <?php } ?>
                            <?php if ($subDomain !== '') { ?>
                                <span class="epd-chip">
                                    <i class="fa fa-globe"></i>
                                    <span><?= htmlspecialchars($subDomain) ?></span>
                                </span>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <div class="epd-hero-side">
                    <span class="epd-status <?= $isActive ? 'is-active' : 'is-blocked' ?>">
                        <span class="epd-status-dot"></span>
                        <?= $isActive ? 'Active' : (($profileStatus !== '') ? ucfirst($profileStatus) : 'Unknown') ?>
                    </span>
                    <div class="epd-stats">
                        <div class="epd-stat">
                            <strong><?= (int)$settingsCount ?></strong>
                            <span>Settings</span>
                        </div>
                        <div class="epd-stat">
                            <strong><?= (int)$userCount ?></strong>
                            <span>Users</span>
                        </div>
                    </div>
                    <div class="epd-actions">
                        <a href="<?= $path ?>extended" class="epd-btn epd-btn-ghost">
                            <i class="fa fa-arrow-left"></i> Back to List
                        </a>
                        <a href="<?= $path ?>extended/update-profile/<?= (int)$UID ?>" class="epd-btn epd-btn-primary">
                            <i class="fa fa-pencil"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>

            <div class="epd-shell">
                <ul class="nav nav-tabs epd-tabs mb-0" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="profile-tab" data-toggle="tab" href="#profile-tab-content" role="tab" aria-controls="profile-tab-content" aria-selected="true">
                            <i class="fa fa-sliders"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="discount-tab" data-toggle="tab" href="#discount-tab-content" role="tab" aria-controls="discount-tab-content" aria-selected="false">
                            <i class="fa fa-users"></i> Users
                        </a>
                    </li>
                </ul>

                <div class="tab-content epd-tab-body">
                    <div class="tab-pane fade show active" id="profile-tab-content" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="epd-panel-head">
                            <div>
                                <h3>Admin Settings</h3>
                                <p>Configure hospital application preferences and operational values.</p>
                            </div>
                            <button type="button" class="epd-btn epd-btn-ghost" onclick="UpdateAdminSettings();" title="Refresh / Save settings">
                                <i class="fa fa-repeat"></i> Sync
                            </button>
                        </div>

                        <form class="validate" role="form" enctype="multipart/form-data" onsubmit="UpdateAdminSettings(); return false;" id="AdminSettingsForm" name="AdminSettingsForm">
                            <input type="hidden" name="DBName" id="DBName" value="<?= htmlspecialchars($dbName) ?>">
                            <div class="epd-settings-grid">
                                <?php
                                $specialized_mode = array();
                                $specialized_mode['general'] = 'General';
                                $specialized_mode['cancer'] = 'Cancer Hospital';
                                $specialized_mode['general_pharmacy'] = 'General Pharmacy';
                                if (count($HospitalAdminSettings) > 0) {
                                    foreach ($HospitalAdminSettings as $record) {

                                        switch ($record['Key']) {
                                            case 'app_version':
                                                echo '<div class="form-group row">
                                                            <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                            <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                                <select id="' . $record['Key'] . '" name="' . $record['Key'] . '" class="form-control">
                                                                        <option ' . (($record["Description"] == '') ? 'selected' : '') . ' value="">Select Version</option>
                                                                        <option ' . (($record["Description"] == 'ClinTa-Pharmacy') ? 'selected' : '') . ' value="ClinTa-Pharmacy">ClinTa Pharmacy</option>
                                                                        <option ' . (($record["Description"] == 'ClinTa-Extended') ? 'selected' : '') . ' value="ClinTa-Extended">ClinTa Extended</option>
                                                                        <option ' . (($record["Description"] == 'ClinTa-Laris') ? 'selected' : '') . ' value="ClinTa-Laris">ClinTa Laris</option>
                                                                        <option ' . (($record["Description"] == 'ClinTa-Insite') ? 'selected' : '') . ' value="ClinTa-Insite">ClinTa Insite</option>
                                                                </select>
                                                            </div>
                                                      </div>';
                                                break;
                                            case 'store_manager_ui':
                                                // Managed only on hospital Admin Settings page — preserve value on portal save.
                                                $storeUiPreserve = (isset($record['Description']) && $record['Description'] !== '') ? $record['Description'] : 'classic';
                                                echo '<input type="hidden" name="' . htmlspecialchars($record['Key']) . '" value="' . htmlspecialchars($storeUiPreserve) . '" />';
                                                break;
                                            case 'lab_services':
                                                if ($HospitalData[0]['DatabaseName'] != '') {
                                                    $serviceGroup = $ExtendedModel->GetExtendedLookupsDataByDBOrID($HospitalData[0]['DatabaseName'], 'service_group');
                                                    echo '<div class="form-group row">
                                                            <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                            <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                                    <select id="' . $record['Key'] . '" name="' . $record['Key'] . '" class="form-control">
                                                                    <option value="">Select Group</option>';
                                                    foreach ($serviceGroup as $value) {
                                                        echo '<option value=' . $value['UID'] . ' ' . (($value["UID"] == $record["Description"]) ? "Selected" : "") . ' >' . $value['Name'] . '</option>';
                                                    }
                                                    echo '</select>
                                                             </div>
                                                        </div>';
                                                }
                                                break;
                                            case 'radiology_service':
                                                if ($HospitalData[0]['DatabaseName'] != '') {
                                                    $serviceGroup = $ExtendedModel->GetExtendedLookupsDataByDBOrID($HospitalData[0]['DatabaseName'], 'service_group');
                                                    echo '<div class="form-group row">
                                                                <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                                <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                                        <select id="' . $record['Key'] . '" name="' . $record['Key'] . '" class="form-control">
                                                                        <option value="">Select Group</option>';
                                                    foreach ($serviceGroup as $value) {
                                                        echo '<option value=' . $value['UID'] . ' ' . (($value["UID"] == $record["Description"]) ? "Selected" : "") . ' >' . $value['Name'] . '</option>';
                                                    }
                                                    echo '</select>
                                                                  </div>
                                                              </div>';
                                                }
                                                break;
                                            case 'ot_services':
                                                if ($HospitalData[0]['DatabaseName'] != '') {

                                                    $serviceGroup = $ExtendedModel->GetExtendedLookupsDataByDBOrID($HospitalData[0]['DatabaseName'], 'service_group');
                                                    echo '<div class="form-group row">
                                                            <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                            <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                                    <select id="' . $record['Key'] . '" name="' . $record['Key'] . '" class="form-control">
                                                                        <option value="">Select Group</option>';
                                                    foreach ($serviceGroup as $value) {
                                                        echo '<option value=' . $value['UID'] . ' ' . (($value["UID"] == $record["Description"]) ? "Selected" : "") . ' >' . $value['Name'] . '</option>';
                                                    }
                                                    echo '</select>
                                                                  </div>
                                                               </div>';
                                                }
                                                break;
                                            case 'pharma_prescription':
                                                echo '<div class="form-group row">
                                                            <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                          <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                                <div class="radio radio-inline">
                                                                    <label>
                                                                        <input ' . (("1" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="1" >
                                                                      Yes
                                                                    </label>
                                                                </div>
                                                                 <div class="radio radio-inline">
                                                                    <label>
                                                                        <input ' . (("0" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="0" >
                                                                      No
                                                                    </label>
                                                                </div>
                                                          </div>
                                                      </div>';
                                                break;
                                            case 'invoice_signature':
                                                echo '<div class="form-group row">
                                                        <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                      <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                            <div class="radio radio-inline">
                                                                <label>
                                                                    <input ' . (("1" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="1" >
                                                                  Yes
                                                                </label>
                                                            </div>
                                                             <div class="radio radio-inline">
                                                                <label>
                                                                    <input ' . (("0" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="0" >
                                                                  No
                                                                </label>
                                                            </div>
                                                      </div>
                                                  </div>';
                                                break;
                                            case 'application_mode':
                                                echo '<div class="form-group row">
                                                        <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                      <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                            <div class="radio radio-inline">
                                                                <label>
                                                                    <input ' . (("Online" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="Online" >
                                                                  Online
                                                                </label>
                                                            </div>
                                                             <div class="radio radio-inline">
                                                                <label>
                                                                    <input ' . (("Offline" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="Offline" >
                                                                  Offline
                                                                </label>
                                                            </div>
                                                      </div>
                                                  </div>';
                                                break;
                                            case 'pharmacy_setup':
                                                echo '<div class="form-group row">
                                                            <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                          <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                                <div class="radio radio-inline">
                                                                    <label>
                                                                        <input ' . ((1 == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="1" >
                                                                      Internal
                                                                    </label>
                                                                </div>
                                                                 <div class="radio radio-inline">
                                                                    <label>
                                                                        <input ' . ((2 == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="2" >
                                                                      External
                                                                    </label>
                                                                </div>
                                                          </div>
                                                      </div>';
                                                break;
                                            case 'drug_category':
                                                if ($HospitalData[0]['DatabaseName'] != '') {
                                                    $Category = $ExtendedModel->GetExtendedProductCategoriesByDBName($HospitalData[0]['DatabaseName']);
                                                    echo '<div class="form-group row">
                                                        <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                        <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                        <select id="' . $record['Key'] . '" name="' . $record['Key'] . '" class="form-control">
                                                            <option value="">Select Category</option>';
                                                    foreach ($Category as $C) {
                                                        echo '<option value=' . $C['UID'] . ' ' . (($C['UID'] == $record['Description']) ? "Selected" : " ") . '>' . $C['Title'] . '</option>';
                                                    }
                                                    echo '</select>
                                                         </div>
                                                      </div>';
                                                }
                                                break;
                                            case 'specialized_mode':
                                                echo '<div class="form-group row">
                                                    <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                    <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                    <select multiple="multiple"  id="' . $record['Key'] . '" name="' . $record['Key'] . '[]" class="form-control">
                                                        <option value=" ">Select Mode</option>';
                                                $options = explode(",", $record['Description']);
                                                foreach ($specialized_mode as $sm => $sv) {
                                                    echo '<option value=' . $sm . ' ' . ((in_array($sm, $options)) ? "selected" : " ") . ' >' . $sv . '</option>';
                                                }
                                                echo '</select>
                                                  </div>
                                                  </div>';
                                                break;
                                            case 'application_setup':
                                                echo '<div class="form-group row">
                                                            <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                          <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                                <div class="radio radio-inline">
                                                                    <label>
                                                                        <input ' . (("Cloud" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="Cloud" >
                                                                     Cloud
                                                                    </label>
                                                                </div>
                                                                 <div class="radio radio-inline">
                                                                    <label>
                                                                        <input ' . (("IN-House" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="IN-House" >
                                                                      In House
                                                                    </label>
                                                                </div>
                                                          </div>
                                                      </div>';
                                                break;
                                            case 'sms_notification':
                                                echo '<div class="form-group row">
                                                 <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                  <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                      <select id="' . $record['Key'] . '" name="' . $record['Key'] . '" class="form-control">
                                                        <option value="" ' . (($record["Description"] == '') ? 'selected' : '') . '>Please Select</option>
                                                        <option value="Yes" ' . (($record["Description"] == 'Yes') ? 'selected' : '') . '>Yes</option>
                                                        <option value="No" ' . (($record["Description"] == 'No') ? 'selected' : '') . '>No</option>
                                                      </select>
                                                  </div>
                                                 </div>';
                                                break;
                                            case 'sms_notification_number':
                                                echo '<div class="form-group row">
                                                 <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                  <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                      <input  value="' . $record['Description'] . '" type="text" maxlength="11" id="' . $record['Key'] . '" name="' . $record['Key'] . '"  class="form-control input-sm validate[custom[integer], minSize[11]]" />
                                                  </div>
                                                 </div>';
                                                break;
                                            case 'profile_logo':
                                                echo '<div class="form-group row">
                                                      <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                      <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                          <input   type="file" id="' . $record['Key'] . '" name="' . $record['Key'] . '"  class="form-control input-sm" style="width: 50%;float: left;"/>
                                                          <img src="" height="80" style="float: right;">
                                                      </div>
                                                  </div>';
                                                break;
                                            case 'pdf_header':
                                            case 'pdf_header_pharmacy':
                                            case 'pdf_footer_pharmacy':
                                                echo '<div class="form-group row">
                                                      <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                      <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                          <textarea rows="4" type="text" id="' . $record['Key'] . '" name="' . $record['Key'] . '" placeholder="Please enter your value" class="form-control">' . $record['Description'] . '</textarea>
                                                          <small class="red">This content will appear in PDF same as enter maximum of four lines.</small>
                                                      </div>
                                                  </div>';
                                                break;
                                            case 'prescription_pharmacist':
                                            case 'opd_service_fee_editable':
                                                echo '<div class="form-group row">
                                                    <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                  <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                        <div class="radio radio-inline">
                                                            <label>
                                                                <input ' . (("1" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="1" >
                                                              Yes
                                                            </label>
                                                        </div>
                                                         <div class="radio radio-inline">
                                                            <label>
                                                                <input ' . (("0" == $record["Description"]) ? "checked='checked'" : " ") . ' type="radio" id="' . $record['Key'] . '" name="' . $record['Key'] . '" value="0" >
                                                              No
                                                            </label>
                                                        </div>
                                                  </div>
                                              </div>';
                                                break;
                                            case 'pharmacy_printer':
                                                echo '<div class="form-group row">
                                                    <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                    <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                        <select id="' . $record['Key'] . '" name="' . $record['Key'] . '" class="form-control">
                                                            <option value="" ' . (($record['Description'] == '') ? 'selected' : '') . '>Select Pharmacy Printer Setup</option>
                                                            <option value="Thermal" ' . (($record['Description'] == 'Thermal') ? 'selected' : '') . '>Thermal</option>
                                                            <option ' . (($record['Description'] == 'A4') ? 'selected' : '') . ' value="A4" >A4</option>
                                                        </select>
                                                    </div>
                                                  </div>';
                                                break;
                                            default:
                                                $settingValue = trim((string)($record['Description'] ?? ''));
                                                // Lock fields that store database integer IDs (single or comma-separated)
                                                $isIntegerId = ($settingValue !== '' && preg_match('/^\d+(?:\s*,\s*\d+)*$/', $settingValue));
                                                $readonlyAttr = $isIntegerId ? ' readonly="readonly"' : '';
                                                $readonlyClass = $isIntegerId ? ' is-readonly-id' : '';
                                                echo '<div class="form-group row' . $readonlyClass . '">
                                                          <label class="col-sm-3 col-md-4 col-lg-2 col-xs-3 form-control-label">' . $record['Name'] . '</label>
                                                          <div class="col-sm-9 col-md-8 col-lg-6 col-xs-9">
                                                          <input type="text" id="' . $record['Key'] . '" name="' . $record['Key'] . '" placeholder="Please enter your value" value="' . htmlspecialchars($settingValue) . '" class="form-control input-sm"' . $readonlyAttr . ' />
                                                          </div>
                                                      </div>';
                                                break;
                                        }
                                    }
                                } ?>
                            </div>

                            <div class="epd-form-footer">
                                <div id="AdminSettingResponse"></div>
                                <button type="button" onclick="UpdateAdminSettings();" class="epd-btn epd-btn-success">
                                    <i class="fa fa-check"></i> Update Settings
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="discount-tab-content" role="tabpanel" aria-labelledby="discount-tab">
                        <div class="epd-users-toolbar">
                            <div>
                                <h3>Admin Users</h3>
                                <p>
                                    Users from database
                                    <strong><?= htmlspecialchars($dbName !== '' ? $dbName : 'N/A') ?></strong>
                                    · <?= (int)$userCount ?> account<?= ((int)$userCount === 1) ? '' : 's' ?>
                                </p>
                            </div>
                            <a onclick="AddNewUserModal('<?= htmlspecialchars($dbName) ?>');" title="Add New Admin User" class="epd-btn epd-btn-primary" href="javascript:void(0);">
                                <i class="fa fa-plus"></i> Add User
                            </a>
                        </div>
                        <div class="epd-table-wrap table-responsive">
                            <table id="UsersList" class="table table-hover">
                                <thead>
                                <tr>
                                    <th width="70">#</th>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Mobile No</th>
                                    <th width="90">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $cnt = 0;
                                if (!empty($HospitalAdminUsers) && is_array($HospitalAdminUsers)) {
                                    foreach ($HospitalAdminUsers as $HAU) {
                                        $cnt++;
                                        $fullName = trim((string)($HAU['FullName'] ?? ''));
                                        $userName = trim((string)($HAU['Username'] ?? ''));
                                        $userEmail = trim((string)($HAU['Email'] ?? ''));
                                        $mobileNo = trim((string)($HAU['MobileNo'] ?? ''));
                                        $userId = (int)($HAU['UID'] ?? 0);
                                        echo '<tr>
            <td>' . $cnt . '</td>
            <td><span class="epd-user-name">' . htmlspecialchars($fullName !== '' ? $fullName : '—') . '</span></td>
            <td>' . htmlspecialchars($userName !== '' ? $userName : '—') . '</td>
            <td>' . htmlspecialchars($userEmail !== '' ? $userEmail : '—') . '</td>
            <td>' . htmlspecialchars($mobileNo !== '' ? $mobileNo : '—') . '</td>
            <td>
                <a title="Edit User" href="javascript:void(0);" onclick="ExtendedEditUserModal(\'' . htmlspecialchars($dbName, ENT_QUOTES) . '\', ' . $userId . ');" class="epd-edit-btn"><span class="fa fa-pencil"></span></a>
            </td>
          </tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="6" class="text-center text-muted" style="padding:28px;">No admin users found in this database.</td></tr>';
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php echo view("extended/modal/add_user"); ?>
    <?php echo view("extended/modal/update_user"); ?>
    <script type="text/javascript">
        function syncAdminSettingRadios() {
            $("#AdminSettingsForm .radio.radio-inline label").each(function () {
                $(this).toggleClass("is-checked", $(this).find('input[type="radio"]').is(":checked"));
            });
        }

        $(function () {
            syncAdminSettingRadios();
            $("#AdminSettingsForm").on("change", 'input[type="radio"]', syncAdminSettingRadios);
        });

        function AddNewUserModal(dbname) {

            $("#AddNewUserModal form#AddNewUserForm input#DBName").val(dbname);

            $('#AddNewUserModal').modal('show');

        }

        function ExtendedEditUserModal(DBNAME, UID) {

            $("#updateNewUserModal form#EditUserForm input#id").val(UID);
            $("#updateNewUserModal form#EditUserForm input#DBName").val(DBNAME);

            rslt = AjaxResponse("extended/get_record", "dbname=" + DBNAME + "&uid=" + UID);
            if (rslt != '') {

                $("#updateNewUserModal form#EditUserForm input#name").val(rslt.record.FullName);
                $("#updateNewUserModal form#EditUserForm input#user_name").val(rslt.record.Username);
                $("#updateNewUserModal form#EditUserForm input#email").val(rslt.record.Email);
                $("#updateNewUserModal form#EditUserForm input#contactno").val(rslt.record.MobileNo);
                $("#updateNewUserModal form#EditUserForm select#usertype").val(rslt.record.AccessLevel);
                if (rslt.BranchID == 0) {
                    $("#updateNewUserModal form#EditUserForm select#branch").val('');
                    $("#updateNewUserModal form#EditUserForm div#branchdiv").css('display', 'none');
                } else {
                    $("#updateNewUserModal form#EditUserForm select#branch").val(rslt.record.BranchID);
                    $("#updateNewUserModal form#EditUserForm div#branchdiv").css('display', '');
                }
            }

            $('#updateNewUserModal').modal('show');

        }

        function AssignAllExtendedAccessToUser(DBNAME, UID) {

            rslt = ajaxRequest("form_process/assign_extended_access_to_user", "dbname=" + DBNAME + "&id=" + UID);
            if (rslt.status == 'success') {
                window.location.href = location.href;
            }

        }

        function UpdateAdminSettings() {

            var formData = new window.FormData($("form#AdminSettingsForm")[0]);
            var rslt = AjaxUploadResponse("extended/update_extended_admin_settings", formData);
            if (rslt.status == 'success') {

                $("div#AdminSettingResponse").html('<div class="alert alert-success ks-solid ks-active-border" role="alert">' + rslt.msg + '</div>');
                setTimeout(function () {
                    window.location = location.href;
                }, 1000);

            } else {

                $("div#AdminSettingResponse").html('<div class="alert alert-danger ks-solid ks-active-border" role="alert">' + rslt.msg + '</div>');
            }
        }
    </script>
</div>
