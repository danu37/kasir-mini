<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Kasir Mini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0 }

        :root {
            --red: #D32F2F;
            --red-dark: #B71C1C;
            --red-light: #FFEBEE;
            --red-mid: #EF5350;
            --orange: #FF6F00;
            --bg: #FFF5F5;
            --text: #1A1A1A;
            --muted: #757575;
            --border: #FFE0E0;
            --sidebar-w: 220px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg); color: var(--text);
            min-height: 100vh; display: flex
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: linear-gradient(160deg, #C62828 0%, #D32F2F 40%, #E53935 100%);
            min-height: 100vh; display: flex; flex-direction: column;
            position: relative; overflow: hidden; flex-shrink: 0
        }
        .sidebar::before {
            content: ''; position: absolute; top: -40px; right: -40px;
            width: 160px; height: 160px; background: rgba(255,255,255,0.07); border-radius: 50%
        }
        .sidebar::after {
            content: ''; position: absolute; bottom: -60px; left: -30px;
            width: 180px; height: 180px; background: rgba(0,0,0,0.08); border-radius: 50%
        }
        .sidebar-logo {
            padding: 24px 20px 20px; display: flex; align-items: center; gap: 12px;
            position: relative; z-index: 1
        }
        .logo-icon {
            width: 40px; height: 40px; background: rgba(255,255,255,0.15);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(255,255,255,0.25)
        }
        .logo-icon i { font-size: 20px; color: #fff }
        .logo-text { color: #fff }
        .logo-text h2 { font-size: 15px; font-weight: 700; line-height: 1 }
        .logo-text span { font-size: 11px; opacity: 0.75; font-weight: 400 }
        .sidebar-divider { height: 1px; background: rgba(255,255,255,0.15); margin: 0 20px 16px }
        .sidebar-section {
            font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;
            color: rgba(255,255,255,0.5); padding: 0 20px 8px; position: relative; z-index: 1
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px; padding: 10px 20px;
            color: rgba(255,255,255,0.75); font-size: 13.5px; font-weight: 500;
            cursor: pointer; transition: all 0.2s; position: relative; z-index: 1;
            border: none; background: none; width: 100%; text-align: left; text-decoration: none
        }
        .nav-item i { font-size: 18px; width: 20px; text-align: center }
        .nav-item:hover { color: #fff; background: rgba(255,255,255,0.1) }
        .nav-item.active { color: #fff; background: rgba(255,255,255,0.18); border-right: 3px solid rgba(255,255,255,0.8) }
        .nav-badge {
            margin-left: auto; background: rgba(255,255,255,0.25);
            color: #fff; font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 10px
        }
        .sidebar-bottom {
            margin-top: auto; padding: 16px 20px; position: relative; z-index: 1;
            border-top: 1px solid rgba(255,255,255,0.15)
        }
        .user-card { display: flex; align-items: center; gap: 10px }
        .avatar-sm {
            width: 34px; height: 34px; border-radius: 50%; background: rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: #fff;
            border: 1.5px solid rgba(255,255,255,0.35); flex-shrink: 0
        }
        .user-info { flex: 1; min-width: 0 }
        .user-name { font-size: 13px; font-weight: 600; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis }
        .user-role { font-size: 11px; color: rgba(255,255,255,0.6) }
        .logout-btn {
            width: 28px; height: 28px; background: rgba(255,255,255,0.12); border: none;
            border-radius: 7px; display: flex; align-items: center; justify-content: center;
            cursor: pointer; flex-shrink: 0
        }
        .logout-btn i { font-size: 15px; color: rgba(255,255,255,0.8) }

        /* ── MAIN ── */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden }
        .topbar {
            background: #fff; padding: 14px 28px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--border)
        }
        .topbar-left h1 { font-size: 18px; font-weight: 700; color: var(--text) }
        .topbar-left p { font-size: 12.5px; color: var(--muted); margin-top: 1px }
        .topbar-right { display: flex; align-items: center; gap: 10px }
        .topbar-search {
            display: flex; align-items: center; gap: 8px; background: #FFF5F5;
            border: 1px solid var(--border); border-radius: 8px; padding: 7px 12px;
            font-size: 13px; color: var(--muted)
        }
        .topbar-search i { font-size: 16px }
        .notif-btn {
            width: 36px; height: 36px; background: #FFF5F5; border: 1px solid var(--border);
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
            cursor: pointer; position: relative
        }
        .notif-btn i { font-size: 18px; color: var(--red) }
        .notif-dot {
            position: absolute; top: 7px; right: 7px; width: 7px; height: 7px;
            background: #FF6F00; border-radius: 50%; border: 1.5px solid #fff
        }
        .topbar-divider { width: 1px; height: 28px; background: var(--border); flex-shrink: 0 }
        .topbar-profile {
            display: flex; align-items: center; gap: 9px; padding: 5px 10px 5px 6px;
            background: var(--red-light); border: 1px solid var(--border); border-radius: 10px
        }
        .topbar-avatar {
            width: 30px; height: 30px; border-radius: 50%;
            background: linear-gradient(135deg, #C62828, #E53935);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #fff;
            border: 1.5px solid rgba(211,47,47,0.25); flex-shrink: 0
        }
        .topbar-profile-info { display: flex; flex-direction: column; gap: 1px }
        .topbar-profile-name { font-size: 12.5px; font-weight: 700; color: var(--text) }
        .topbar-profile-role { font-size: 10.5px; color: var(--muted) }

        .content { flex: 1; padding: 28px; overflow-y: auto }

        /* ══════════════════════════════
           HERO CARD
        ══════════════════════════════ */
        .profile-hero {
            background: #fff; border-radius: 20px;
            border: 1px solid var(--border); overflow: hidden;
            margin-bottom: 20px;
            animation: fadeUp 0.4s ease both
        }
        .hero-banner {
            height: 130px;
            background: linear-gradient(135deg, #B71C1C 0%, #D32F2F 30%, #E53935 60%, #FF6F00 100%);
            position: relative; overflow: hidden
        }
        .banner-circle {
            position: absolute; border-radius: 50%;
            background: rgba(255,255,255,0.08)
        }
        .banner-circle:nth-child(1) { width:220px;height:220px;top:-80px;right:50px }
        .banner-circle:nth-child(2) { width:120px;height:120px;top:10px;right:220px }
        .banner-circle:nth-child(3) { width:90px;height:90px;top:-30px;left:50px }
        .banner-circle:nth-child(4) { width:350px;height:350px;bottom:-200px;right:-80px;background:rgba(255,111,0,0.1) }

        .edit-banner-btn {
            position: absolute; top: 12px; right: 14px;
            display: flex; align-items: center; gap: 5px;
            background: rgba(0,0,0,0.28); backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.2); color: #fff;
            border-radius: 8px; padding: 6px 12px;
            font-size: 12px; font-weight: 500; cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.2s
        }
        .edit-banner-btn i { font-size: 14px }
        .edit-banner-btn:hover { background: rgba(0,0,0,0.45) }

        .hero-body {
            padding: 0 28px 22px;
            display: flex; align-items: flex-end; gap: 22px; position: relative
        }

        .profile-avatar-wrap { position: relative; flex-shrink: 0; margin-top: -46px }
        .profile-avatar {
            width: 92px; height: 92px; border-radius: 50%;
            background: linear-gradient(135deg, #C62828 0%, #EF5350 50%, #FF6F00 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 34px; font-weight: 800; color: #fff;
            border: 4px solid #fff;
            box-shadow: 0 6px 24px rgba(211,47,47,0.35)
        }
        .avatar-online {
            position: absolute; bottom: 5px; right: 5px;
            width: 17px; height: 17px; background: #2E7D32;
            border-radius: 50%; border: 3px solid #fff
        }
        .avatar-cam {
            position: absolute; top: 1px; right: 1px;
            width: 26px; height: 26px; background: var(--red);
            border-radius: 50%; border: 2px solid #fff;
            display: flex; align-items: center; justify-content: center; cursor: pointer
        }
        .avatar-cam i { font-size: 12px; color: #fff }

        .hero-info { flex: 1; padding-top: 14px }
        .hero-name { font-size: 22px; font-weight: 800; color: var(--text); line-height: 1; margin-bottom: 6px }
        .hero-meta { display: flex; align-items: center; gap: 16px; flex-wrap: wrap }
        .hero-meta-item {
            display: flex; align-items: center; gap: 5px;
            font-size: 12.5px; color: var(--muted); font-weight: 500
        }
        .hero-meta-item i { font-size: 15px; color: var(--red) }
        .hero-badges { display: flex; gap: 7px; margin-top: 10px }
        .hero-badge {
            display: flex; align-items: center; gap: 5px;
            padding: 4px 12px; border-radius: 20px;
            font-size: 11.5px; font-weight: 700
        }
        .hero-badge i { font-size: 13px }
        .badge-red { background: var(--red-light); color: var(--red) }
        .badge-green { background: #E8F5E9; color: #2E7D32 }
        .badge-blue { background: #E3F2FD; color: #1565C0 }

        .hero-actions { display: flex; gap: 8px; padding-top: 16px; flex-shrink: 0 }

        .btn-primary {
            display: flex; align-items: center; gap: 7px;
            padding: 9px 20px; border-radius: 10px;
            background: var(--red); color: #fff; font-size: 13px; font-weight: 600;
            border: none; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.2s
        }
        .btn-primary i { font-size: 16px }
        .btn-primary:hover { background: var(--red-dark); transform: translateY(-1px) }
        .btn-ghost {
            display: flex; align-items: center; gap: 7px;
            padding: 9px 18px; border-radius: 10px; background: #fff;
            color: var(--text); font-size: 13px; font-weight: 600;
            border: 1.5px solid var(--border); cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.2s
        }
        .btn-ghost i { font-size: 16px; color: var(--red) }
        .btn-ghost:hover { background: var(--red-light); border-color: #EF9A9A }

        /* STAT STRIP */
        .stat-strip {
            display: grid; grid-template-columns: repeat(4, 1fr);
            border-top: 1px solid var(--border)
        }
        .strip-item {
            padding: 16px 20px; border-right: 1px solid var(--border); text-align: center
        }
        .strip-item:last-child { border-right: none }
        .strip-val { font-size: 20px; font-weight: 800; color: var(--red) }
        .strip-label { font-size: 11.5px; color: var(--muted); font-weight: 500; margin-top: 2px }

        /* ── GRID ── */
        .profile-grid {
            display: grid; grid-template-columns: 1fr 1.65fr;
            gap: 18px; align-items: start
        }
        .left-col { display: flex; flex-direction: column; gap: 16px }
        .right-col { display: flex; flex-direction: column; gap: 16px }

        /* ── CARD ── */
        .card {
            background: #fff; border-radius: 16px;
            border: 1px solid var(--border); overflow: hidden
        }
        .card-header {
            padding: 15px 20px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--border)
        }
        .card-header-left { display: flex; align-items: center; gap: 10px }
        .card-hicon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center
        }
        .card-hicon i { font-size: 17px }
        .hi-red { background: #FFEBEE } .hi-red i { color: var(--red) }
        .hi-orange { background: #FFF3E0 } .hi-orange i { color: #E65100 }
        .hi-green { background: #E8F5E9 } .hi-green i { color: #2E7D32 }
        .hi-blue { background: #E3F2FD } .hi-blue i { color: #1565C0 }
        .hi-purple { background: #F3E5F5 } .hi-purple i { color: #6A1B9A }
        .card-title { font-size: 14px; font-weight: 700; color: var(--text) }
        .card-edit-btn {
            display: flex; align-items: center; gap: 5px;
            padding: 5px 11px; border-radius: 7px; font-size: 12px; font-weight: 600;
            cursor: pointer; border: none; font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.2s
        }
        .card-edit-btn i { font-size: 13px }
        .ceb-red { background: var(--red-light); color: var(--red) }
        .ceb-red:hover { background: #FFCDD2 }
        .ceb-danger { background: #FFEBEE; color: #C62828 }
        .ceb-danger:hover { background: #FFCDD2 }

        /* INFO ROWS */
        .info-list { padding: 4px 0 }
        .info-row {
            display: flex; align-items: center; gap: 14px;
            padding: 12px 20px; border-bottom: 1px solid var(--border)
        }
        .info-row:last-child { border-bottom: none }
        .info-icon {
            width: 34px; height: 34px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0
        }
        .info-icon i { font-size: 17px }
        .ii-red { background: #FFEBEE } .ii-red i { color: var(--red) }
        .ii-orange { background: #FFF3E0 } .ii-orange i { color: #E65100 }
        .ii-green { background: #E8F5E9 } .ii-green i { color: #2E7D32 }
        .ii-blue { background: #E3F2FD } .ii-blue i { color: #1565C0 }
        .ii-purple { background: #F3E5F5 } .ii-purple i { color: #6A1B9A }
        .info-label { font-size: 11px; color: var(--muted); font-weight: 500 }
        .info-value { font-size: 13.5px; font-weight: 600; color: var(--text); margin-top: 1px }

        /* PERMISSIONS */
        .perm-list { padding: 10px 16px; display: flex; flex-direction: column; gap: 8px }
        .perm-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 13px; border-radius: 10px;
            border: 1.5px solid var(--border); background: #FFFAFA; transition: all 0.2s
        }
        .perm-icon {
            width: 30px; height: 30px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0
        }
        .perm-icon i { font-size: 16px }
        .perm-name { font-size: 13px; font-weight: 600; color: var(--text); flex: 1 }
        .perm-sub { font-size: 11px; color: var(--muted) }
        .toggle { position: relative; display: inline-block; width: 40px; height: 22px; flex-shrink: 0 }
        .toggle input { opacity: 0; width: 0; height: 0 }
        .toggle-slider {
            position: absolute; cursor: pointer; inset: 0;
            background: #FFD0D0; border-radius: 22px; transition: 0.3s
        }
        .toggle-slider::before {
            content: ''; position: absolute; height: 16px; width: 16px;
            left: 3px; bottom: 3px; background: #fff; border-radius: 50%; transition: 0.3s;
            box-shadow: 0 1px 4px rgba(0,0,0,0.2)
        }
        .toggle input:checked + .toggle-slider { background: var(--red) }
        .toggle input:checked + .toggle-slider::before { transform: translateX(18px) }

        /* ACHIEVEMENTS */
        .achieve-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 9px; padding: 14px
        }
        .achieve-item {
            display: flex; flex-direction: column; align-items: center;
            padding: 14px 8px 12px; border-radius: 12px;
            border: 1.5px solid var(--border); background: #FFFAFA;
            text-align: center; position: relative; overflow: hidden;
            transition: all 0.25s; cursor: default
        }
        .achieve-item:hover { transform: translateY(-2px); border-color: #EF9A9A; background: var(--red-light) }
        .achieve-item.unlocked { border-color: #FFD54F; background: #FFFDE7 }
        .achieve-item.unlocked:hover { background: #FFF9C4 }
        .achieve-emoji { font-size: 24px; margin-bottom: 7px }
        .achieve-name { font-size: 11px; font-weight: 700; color: var(--text); line-height: 1.25 }
        .achieve-desc { font-size: 10px; color: var(--muted); margin-top: 3px }
        .achieve-lock { position: absolute; top: 6px; right: 6px; font-size: 11px; opacity: 0.3 }
        .achieve-star { position: absolute; top: 6px; left: 6px; font-size: 10px; color: #F9A825 }

        /* FORM */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; padding: 18px }
        .form-group { display: flex; flex-direction: column; gap: 5px }
        .form-group.full { grid-column: 1 / -1 }
        .form-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px }
        .form-input {
            padding: 9px 13px; border-radius: 9px;
            border: 1.5px solid var(--border); background: #FFFAFA;
            font-size: 13px; color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif; outline: none; transition: border-color 0.2s
        }
        .form-input:focus { border-color: var(--red); background: #fff }
        .form-input::placeholder { color: #C8B0B0 }
        textarea.form-input { resize: vertical; min-height: 80px }
        .form-footer {
            padding: 13px 18px; border-top: 1px solid var(--border);
            display: flex; justify-content: flex-end; gap: 8px
        }
        .btn-cancel {
            padding: 9px 18px; border-radius: 9px; background: #fff; color: var(--muted);
            font-size: 13px; font-weight: 600; border: 1.5px solid var(--border);
            cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif
        }
        .btn-save {
            display: flex; align-items: center; gap: 6px;
            padding: 9px 22px; border-radius: 9px; background: var(--red);
            color: #fff; font-size: 13px; font-weight: 600;
            border: none; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.2s
        }
        .btn-save i { font-size: 15px }
        .btn-save:hover { background: var(--red-dark) }

        /* SECURITY */
        .security-list { padding: 4px 0 }
        .sec-item {
            display: flex; align-items: center; gap: 13px;
            padding: 13px 20px; border-bottom: 1px solid var(--border)
        }
        .sec-item:last-child { border-bottom: none }
        .sec-icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0
        }
        .sec-icon i { font-size: 18px }
        .sec-info { flex: 1 }
        .sec-name { font-size: 13px; font-weight: 600; color: var(--text) }
        .sec-desc { font-size: 11.5px; color: var(--muted); margin-top: 1px }
        .sec-badge {
            font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 6px
        }
        .sec-on { background: #E8F5E9; color: #2E7D32 }
        .sec-off { background: #FFEBEE; color: #C62828 }
        .sec-btn {
            padding: 6px 13px; border-radius: 8px; font-size: 12px; font-weight: 600;
            border: 1.5px solid var(--border); background: #fff; color: var(--text);
            cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.2s
        }
        .sec-btn:hover { background: var(--red-light); color: var(--red); border-color: #EF9A9A }

        /* SESSIONS */
        .session-list { padding: 4px 0 }
        .session-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 20px; border-bottom: 1px solid var(--border)
        }
        .session-item:last-child { border-bottom: none }
        .session-dev {
            width: 36px; height: 36px; border-radius: 9px;
            background: #FFF5F5; border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0
        }
        .session-dev i { font-size: 18px; color: var(--red) }
        .session-info { flex: 1 }
        .session-name { font-size: 13px; font-weight: 600; color: var(--text) }
        .session-meta { font-size: 11px; color: var(--muted); margin-top: 2px }
        .session-cur {
            font-size: 10px; font-weight: 700; padding: 2px 8px;
            border-radius: 5px; background: #E8F5E9; color: #2E7D32
        }
        .session-kill {
            width: 28px; height: 28px; border-radius: 7px; background: #FFEBEE;
            border: none; cursor: pointer; display: flex; align-items: center; justify-content: center
        }
        .session-kill i { font-size: 15px; color: var(--red) }

        /* TIMELINE */
        .timeline { padding: 14px 20px; display: flex; flex-direction: column; gap: 0 }
        .tl-item { display: flex; gap: 13px; padding-bottom: 18px; position: relative }
        .tl-item:last-child { padding-bottom: 0 }
        .tl-item:not(:last-child)::before {
            content: ''; position: absolute; left: 15px; top: 32px;
            width: 2px; bottom: 0; background: var(--border)
        }
        .tl-dot {
            width: 32px; height: 32px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; position: relative; z-index: 1;
            border: 2.5px solid #fff; box-shadow: 0 0 0 1px var(--border)
        }
        .tl-dot i { font-size: 15px }
        .tl-g { background: #E8F5E9 } .tl-g i { color: #2E7D32 }
        .tl-r { background: #FFEBEE } .tl-r i { color: #D32F2F }
        .tl-o { background: #FFF3E0 } .tl-o i { color: #E65100 }
        .tl-b { background: #E3F2FD } .tl-b i { color: #1565C0 }
        .tl-p { background: #F3E5F5 } .tl-p i { color: #6A1B9A }
        .tl-body { flex: 1 }
        .tl-title { font-size: 13px; font-weight: 600; color: var(--text) }
        .tl-desc { font-size: 12px; color: var(--muted); margin-top: 2px }
        .tl-time {
            display: inline-block; margin-top: 4px;
            font-size: 10.5px; color: var(--muted);
            background: #FFF5F5; border: 1px solid var(--border);
            padding: 2px 8px; border-radius: 20px
        }

        /* PROGRESS */
        .progress-section { padding: 14px 20px }
        .prog-item { margin-bottom: 13px }
        .prog-item:last-child { margin-bottom: 0 }
        .prog-header { display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 5px }
        .prog-name { font-weight: 600; color: var(--text) }
        .prog-val { font-weight: 700; color: var(--red) }
        .prog-track { height: 7px; background: #FFF0F0; border-radius: 6px; overflow: hidden }
        .prog-fill { height: 100%; border-radius: 6px; background: linear-gradient(90deg, #E53935, #FF8F00) }

        /* Animations */
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(14px) }
            to   { opacity:1; transform: translateY(0) }
        }
        .profile-hero { animation: fadeUp 0.35s ease both }
        .left-col > *:nth-child(1) { animation: fadeUp 0.35s 0.05s ease both }
        .left-col > *:nth-child(2) { animation: fadeUp 0.35s 0.10s ease both }
        .left-col > *:nth-child(3) { animation: fadeUp 0.35s 0.15s ease both }
        .right-col > *:nth-child(1) { animation: fadeUp 0.35s 0.07s ease both }
        .right-col > *:nth-child(2) { animation: fadeUp 0.35s 0.12s ease both }
        .right-col > *:nth-child(3) { animation: fadeUp 0.35s 0.17s ease both }
        .right-col > *:nth-child(4) { animation: fadeUp 0.35s 0.22s ease both }
    </style>
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="ti ti-building-store"></i></div>
        <div class="logo-text"><h2>Kasir Mini</h2><span>Sistem Point of Sale</span></div>
    </div>
    <div class="sidebar-divider"></div>
    <div class="sidebar-section">Menu Utama</div>
    <a class="nav-item" href="index.php"><i class="ti ti-layout-dashboard"></i>Dashboard</a>
    <a class="nav-item" href="kasir.php"><i class="ti ti-cash-register"></i>Kasir <span class="nav-badge">Live</span></a>
    <a class="nav-item" href="barang.php"><i class="ti ti-packages"></i>Barang</a>
    <a class="nav-item" href="transaksi.php"><i class="ti ti-receipt"></i>Transaksi</a>
    <a class="nav-item" href="tampil-transaksi.php"><i class="ti ti-history"></i>Riwayat</a>
    <div style="margin-top:12px"></div>
    <div class="sidebar-section">Laporan</div>
    <a class="nav-item" href="penjualan.php"><i class="ti ti-chart-bar"></i>Penjualan</a>
    <a class="nav-item" href="statistik.php"><i class="ti ti-report-analytics"></i>Statistik</a>
    <div class="sidebar-bottom">
        <div class="user-card">
            <div class="avatar-sm">AD</div>
            <div class="user-info">
                <div class="user-name">Administrator</div>
                <div class="user-role">Super Admin</div>
            </div>
            <button class="logout-btn" onclick="window.location='logout.php'"><i class="ti ti-logout"></i></button>
        </div>
    </div>
</div>

<!-- ══ MAIN ══ -->
<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Profil Saya</h1>
            <p>Kelola informasi akun & preferensi keamanan</p>
        </div>
        <div class="topbar-right">
            <div class="topbar-search"><i class="ti ti-search"></i>Cari...</div>
            <div class="notif-btn"><i class="ti ti-bell"></i><div class="notif-dot"></div></div>
            <div class="topbar-divider"></div>
            <div class="topbar-profile">
                <div class="topbar-avatar">AD</div>
                <div class="topbar-profile-info">
                    <span class="topbar-profile-name">Administrator</span>
                    <span class="topbar-profile-role">Super Admin</span>
                </div>
            </div>
        </div>
    </div>

    <div class="content">

        <!-- ══ HERO ══ -->
        <div class="profile-hero">
            <div class="hero-banner">
                <div class="banner-circle"></div><div class="banner-circle"></div>
                <div class="banner-circle"></div><div class="banner-circle"></div>
                <button class="edit-banner-btn"><i class="ti ti-camera"></i>Ubah Sampul</button>
            </div>
            <div class="hero-body">
                <div class="profile-avatar-wrap">
                    <div class="profile-avatar">AD<div class="avatar-online"></div></div>
                    <div class="avatar-cam"><i class="ti ti-camera"></i></div>
                </div>
                <div class="hero-info">
                    <div class="hero-name">Administrator</div>
                    <div class="hero-meta">
                        <div class="hero-meta-item"><i class="ti ti-shield-check"></i>Super Admin</div>
                        <div class="hero-meta-item"><i class="ti ti-map-pin"></i>Jakarta, Indonesia</div>
                        <div class="hero-meta-item"><i class="ti ti-calendar"></i>Bergabung Mar 2023</div>
                        <div class="hero-meta-item"><i class="ti ti-circle-check" style="color:#2E7D32"></i><span style="color:#2E7D32;font-weight:600">Online</span></div>
                    </div>
                    <div class="hero-badges">
                        <div class="hero-badge badge-red"><i class="ti ti-crown"></i>Super Admin</div>
                        <div class="hero-badge badge-green"><i class="ti ti-check"></i>Terverifikasi</div>
                        <div class="hero-badge badge-blue"><i class="ti ti-star"></i>2 Tahun</div>
                    </div>
                </div>
                <div class="hero-actions">
                    <button class="btn-primary"><i class="ti ti-edit"></i>Edit Profil</button>
                    <button class="btn-ghost"><i class="ti ti-share"></i>Bagikan</button>
                </div>
            </div>
            <div class="stat-strip">
                <div class="strip-item"><div class="strip-val">2.847</div><div class="strip-label">Transaksi Diproses</div></div>
                <div class="strip-item"><div class="strip-val">Rp 84,6 Jt</div><div class="strip-label">Penjualan Bulan Ini</div></div>
                <div class="strip-item"><div class="strip-val">342</div><div class="strip-label">Produk Dikelola</div></div>
                <div class="strip-item"><div class="strip-val">98,2%</div><div class="strip-label">Tingkat Keberhasilan</div></div>
            </div>
        </div>

        <!-- ══ GRID ══ -->
        <div class="profile-grid">

            <!-- LEFT -->
            <div class="left-col">

                <!-- Info Pribadi -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-hicon hi-red"><i class="ti ti-user-circle"></i></div>
                            <span class="card-title">Informasi Pribadi</span>
                        </div>
                        <button class="card-edit-btn ceb-red"><i class="ti ti-pencil"></i>Edit</button>
                    </div>
                    <div class="info-list">
                        <div class="info-row">
                            <div class="info-icon ii-red"><i class="ti ti-user"></i></div>
                            <div><div class="info-label">Nama Lengkap</div><div class="info-value">Administrator Kasir</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon ii-orange"><i class="ti ti-mail"></i></div>
                            <div><div class="info-label">Email</div><div class="info-value">admin@kasirimini.id</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon ii-green"><i class="ti ti-phone"></i></div>
                            <div><div class="info-label">No. Telepon</div><div class="info-value">+62 812-3456-7890</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon ii-blue"><i class="ti ti-map-pin"></i></div>
                            <div><div class="info-label">Alamat</div><div class="info-value">Jl. Sudirman No.12, Jakarta</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon ii-purple"><i class="ti ti-calendar"></i></div>
                            <div><div class="info-label">Tanggal Bergabung</div><div class="info-value">15 Maret 2023</div></div>
                        </div>
                    </div>
                </div>

                <!-- Hak Akses -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-hicon hi-orange"><i class="ti ti-shield"></i></div>
                            <span class="card-title">Hak Akses</span>
                        </div>
                    </div>
                    <div class="perm-list">
                        <div class="perm-item"><div class="perm-icon ii-red"><i class="ti ti-layout-dashboard"></i></div><div><div class="perm-name">Dashboard</div><div class="perm-sub">Lihat ringkasan</div></div><label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
                        <div class="perm-item"><div class="perm-icon ii-orange"><i class="ti ti-cash-register"></i></div><div><div class="perm-name">Kasir</div><div class="perm-sub">Proses transaksi</div></div><label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
                        <div class="perm-item"><div class="perm-icon ii-green"><i class="ti ti-packages"></i></div><div><div class="perm-name">Barang</div><div class="perm-sub">Kelola produk</div></div><label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
                        <div class="perm-item"><div class="perm-icon ii-blue"><i class="ti ti-report-analytics"></i></div><div><div class="perm-name">Laporan</div><div class="perm-sub">Lihat statistik</div></div><label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
                        <div class="perm-item"><div class="perm-icon ii-purple"><i class="ti ti-settings"></i></div><div><div class="perm-name">Pengaturan</div><div class="perm-sub">Konfigurasi sistem</div></div><label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
                    </div>
                </div>

                <!-- Pencapaian -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-hicon hi-orange"><i class="ti ti-award"></i></div>
                            <span class="card-title">Pencapaian</span>
                        </div>
                        <span style="font-size:12px;color:var(--muted);font-weight:600">5 / 8</span>
                    </div>
                    <div class="achieve-grid">
                        <div class="achieve-item unlocked"><div class="achieve-star">★</div><div class="achieve-emoji">🏆</div><div class="achieve-name">Admin Pertama</div><div class="achieve-desc">Akun pertama</div></div>
                        <div class="achieve-item unlocked"><div class="achieve-star">★</div><div class="achieve-emoji">💰</div><div class="achieve-name">Penjualan 50 Jt</div><div class="achieve-desc">Capai Rp 50 Juta</div></div>
                        <div class="achieve-item unlocked"><div class="achieve-star">★</div><div class="achieve-emoji">🚀</div><div class="achieve-name">1000 Transaksi</div><div class="achieve-desc">Proses 1000 trx</div></div>
                        <div class="achieve-item unlocked"><div class="achieve-star">★</div><div class="achieve-emoji">⭐</div><div class="achieve-name">2 Tahun Aktif</div><div class="achieve-desc">Loyal 2 tahun</div></div>
                        <div class="achieve-item unlocked"><div class="achieve-star">★</div><div class="achieve-emoji">📦</div><div class="achieve-name">300+ Produk</div><div class="achieve-desc">Kelola 300 item</div></div>
                        <div class="achieve-item"><div class="achieve-emoji" style="filter:grayscale(1);opacity:.35">💎</div><div class="achieve-name" style="color:var(--muted)">100 Juta</div><div class="achieve-desc">Capai Rp 100 Jt</div><div class="achieve-lock">🔒</div></div>
                        <div class="achieve-item"><div class="achieve-emoji" style="filter:grayscale(1);opacity:.35">🎯</div><div class="achieve-name" style="color:var(--muted)">Zero Batal</div><div class="achieve-desc">0 batal sebulan</div><div class="achieve-lock">🔒</div></div>
                        <div class="achieve-item"><div class="achieve-emoji" style="filter:grayscale(1);opacity:.35">👑</div><div class="achieve-name" style="color:var(--muted)">Master Kasir</div><div class="achieve-desc">5000 transaksi</div><div class="achieve-lock">🔒</div></div>
                    </div>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="right-col">

                <!-- Form Edit -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-hicon hi-red"><i class="ti ti-edit"></i></div>
                            <span class="card-title">Edit Informasi Akun</span>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nama Depan</label>
                            <input class="form-input" type="text" value="Administrator">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Belakang</label>
                            <input class="form-input" type="text" value="Kasir">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input class="form-input" type="text" value="admin">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input class="form-input" type="email" value="admin@kasirimini.id">
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. Telepon</label>
                            <input class="form-input" type="text" value="+62 812-3456-7890">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Role / Jabatan</label>
                            <select class="form-input">
                                <option selected>Super Admin</option>
                                <option>Admin</option>
                                <option>Kasir</option>
                                <option>Manajer</option>
                            </select>
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Alamat</label>
                            <input class="form-input" type="text" value="Jl. Sudirman No.12, Jakarta Pusat">
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Bio / Catatan</label>
                            <textarea class="form-input">Administrator utama sistem Kasir Mini. Bertanggung jawab atas semua operasional toko dan laporan keuangan.</textarea>
                        </div>
                    </div>
                    <div class="form-footer">
                        <button class="btn-cancel">Batal</button>
                        <button class="btn-save" id="saveBtn"><i class="ti ti-device-floppy"></i>Simpan Perubahan</button>
                    </div>
                </div>

                <!-- Keamanan -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-hicon hi-green"><i class="ti ti-lock"></i></div>
                            <span class="card-title">Keamanan Akun</span>
                        </div>
                    </div>
                    <div class="security-list">
                        <div class="sec-item">
                            <div class="sec-icon ii-red"><i class="ti ti-key"></i></div>
                            <div class="sec-info">
                                <div class="sec-name">Password</div>
                                <div class="sec-desc">Terakhir diubah 3 bulan lalu</div>
                            </div>
                            <button class="sec-btn">Ubah Password</button>
                        </div>
                        <div class="sec-item">
                            <div class="sec-icon ii-blue"><i class="ti ti-shield-check"></i></div>
                            <div class="sec-info">
                                <div class="sec-name">Autentikasi 2 Langkah (2FA)</div>
                                <div class="sec-desc">Google Authenticator aktif</div>
                            </div>
                            <span class="sec-badge sec-on">Aktif</span>
                            <button class="sec-btn" style="margin-left:8px">Kelola</button>
                        </div>
                        <div class="sec-item">
                            <div class="sec-icon ii-orange"><i class="ti ti-mail"></i></div>
                            <div class="sec-info">
                                <div class="sec-name">Verifikasi Email</div>
                                <div class="sec-desc">admin@kasirimini.id sudah terverifikasi</div>
                            </div>
                            <span class="sec-badge sec-on">Terverifikasi</span>
                        </div>
                        <div class="sec-item">
                            <div class="sec-icon ii-purple"><i class="ti ti-history"></i></div>
                            <div class="sec-info">
                                <div class="sec-name">Log Aktivitas Login</div>
                                <div class="sec-desc">Pantau semua login masuk</div>
                            </div>
                            <button class="sec-btn">Lihat Log</button>
                        </div>
                    </div>
                </div>

                <!-- Sesi Aktif -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-hicon hi-blue"><i class="ti ti-device-laptop"></i></div>
                            <span class="card-title">Sesi Aktif</span>
                        </div>
                        <button class="card-edit-btn ceb-danger"><i class="ti ti-logout"></i>Keluar Semua</button>
                    </div>
                    <div class="session-list">
                        <div class="session-item">
                            <div class="session-dev"><i class="ti ti-device-laptop"></i></div>
                            <div class="session-info">
                                <div class="session-name">Chrome · Windows 11</div>
                                <div class="session-meta">Jakarta, ID · IP 103.28.x.x · Aktif sekarang</div>
                            </div>
                            <span class="session-cur">Ini Kamu</span>
                        </div>
                        <div class="session-item" id="sess2">
                            <div class="session-dev"><i class="ti ti-device-mobile"></i></div>
                            <div class="session-info">
                                <div class="session-name">Chrome · Android</div>
                                <div class="session-meta">Jakarta, ID · IP 103.28.x.x · 2 jam lalu</div>
                            </div>
                            <button class="session-kill" onclick="removeSession('sess2')"><i class="ti ti-x"></i></button>
                        </div>
                        <div class="session-item" id="sess3">
                            <div class="session-dev"><i class="ti ti-device-tablet"></i></div>
                            <div class="session-info">
                                <div class="session-name">Safari · iPad OS</div>
                                <div class="session-meta">Surabaya, ID · IP 180.252.x.x · Kemarin 14:30</div>
                            </div>
                            <button class="session-kill" onclick="removeSession('sess3')"><i class="ti ti-x"></i></button>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-hicon hi-purple"><i class="ti ti-activity"></i></div>
                            <span class="card-title">Aktivitas Terbaru</span>
                        </div>
                        <a href="#" style="font-size:12px;color:var(--red);font-weight:600;text-decoration:none;display:flex;align-items:center;gap:3px">Semua <i class="ti ti-arrow-right" style="font-size:14px"></i></a>
                    </div>
                    <div class="timeline">
                        <div class="tl-item">
                            <div class="tl-dot tl-g"><i class="ti ti-check"></i></div>
                            <div class="tl-body">
                                <div class="tl-title">Transaksi berhasil — #TRX-2025050128</div>
                                <div class="tl-desc">5 item · Rp 15.000 · Tunai</div>
                                <div class="tl-time">2 menit lalu</div>
                            </div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot tl-b"><i class="ti ti-plus"></i></div>
                            <div class="tl-body">
                                <div class="tl-title">Barang baru ditambahkan</div>
                                <div class="tl-desc">Teh Botol Sosro · Stok: 50 pcs</div>
                                <div class="tl-time">15 menit lalu</div>
                            </div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot tl-o"><i class="ti ti-alert-triangle"></i></div>
                            <div class="tl-body">
                                <div class="tl-title">Stok hampir habis</div>
                                <div class="tl-desc">Gula Pasir 1kg · Sisa 3 pcs</div>
                                <div class="tl-time">32 menit lalu</div>
                            </div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot tl-r"><i class="ti ti-x"></i></div>
                            <div class="tl-body">
                                <div class="tl-title">Transaksi dibatalkan</div>
                                <div class="tl-desc">#TRX-2025050125 · Mie Sedaap 8 pcs</div>
                                <div class="tl-time">1 jam lalu</div>
                            </div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot tl-p"><i class="ti ti-login"></i></div>
                            <div class="tl-body">
                                <div class="tl-title">Login dari perangkat baru</div>
                                <div class="tl-desc">Chrome · Android · Jakarta</div>
                                <div class="tl-time">2 jam lalu</div>
                            </div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot tl-g"><i class="ti ti-edit"></i></div>
                            <div class="tl-body">
                                <div class="tl-title">Harga produk diperbarui</div>
                                <div class="tl-desc">Indomie Goreng: Rp 3.000 → Rp 3.500</div>
                                <div class="tl-time">Kemarin, 16:20</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function removeSession(id) {
    const el = document.getElementById(id);
    el.style.transition = 'all 0.3s';
    el.style.opacity = '0';
    el.style.transform = 'translateX(12px)';
    setTimeout(() => el.remove(), 300);
}

document.getElementById('saveBtn').addEventListener('click', function() {
    this.innerHTML = '<i class="ti ti-check"></i>Tersimpan!';
    this.style.background = '#2E7D32';
    setTimeout(() => {
        this.innerHTML = '<i class="ti ti-device-floppy"></i>Simpan Perubahan';
        this.style.background = '';
    }, 2200);
});

document.querySelectorAll('.toggle input').forEach(t => {
    t.addEventListener('change', function() {
        const item = this.closest('.perm-item');
        item.style.transition = 'border-color 0.3s, background 0.3s';
        item.style.borderColor = this.checked ? '#FFCDD2' : '#E0E0E0';
        item.style.background  = this.checked ? '#FFFAFA' : '#FAFAFA';
    });
});
</script>

</body>
</html>