<style>
    /* Memakai variabel warna dari layouts/app.blade.php (--navy, --gold, --border, --muted, --text) */

    .kp { max-width: 1250px; margin: 0 auto; }

    /* Header & tab */
    .kp-head { display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 18px; }
    .kp-head h1 { font-size: 27px; font-weight: 800; color: var(--navy); margin-bottom: 6px; }
    .kp-head p { font-size: 13px; color: var(--muted); max-width: 460px; line-height: 1.7; }

    .kp-tabs { display: inline-flex; gap: 4px; padding: 5px; background: #EDF2F8; border-radius: 12px; flex-wrap: wrap; }
    .kp-tab { display: flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 9px; font-size: 13px; font-weight: 700; color: #65748A; transition: 0.2s; }
    .kp-tab:hover { color: var(--navy); }
    .kp-tab.active { background: #fff; color: var(--navy); box-shadow: 0 2px 8px rgba(23, 54, 93, 0.08); }
    .kp-tab-count { font-size: 11px; font-weight: 800; background: #DCE4EF; color: var(--navy); padding: 2px 8px; border-radius: 20px; }
    .kp-tab.active .kp-tab-count { background: var(--gold); }

    /* Grid kartu */
    .kp-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 26px; }
    .kp-card { background: #fff; border: 1px solid var(--border); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; transition: 0.25s; }
    .kp-card:hover { border-color: var(--gold); box-shadow: 0 10px 25px rgba(23, 54, 93, 0.08); }
    .kp-card-top { background: linear-gradient(120deg, var(--navy), #244C78); color: #fff; padding: 18px 20px 20px; }
    .kp-game { display: flex; justify-content: space-between; align-items: center; gap: 10px; font-size: 12px; font-weight: 600; color: #C9D6E6; margin-bottom: 10px; }
    .kp-card-top h3 { font-size: 18px; font-weight: 800; line-height: 1.35; }
    .kp-card-body { padding: 18px 20px 20px; display: flex; flex-direction: column; gap: 18px; flex: 1; }

    /* Status */
    .kp-status { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
    .kp-status.live { background: rgba(244, 185, 66, 0.18); color: var(--gold); }
    .kp-status.open { background: rgba(255, 255, 255, 0.16); color: #fff; }
    .kp-status.done { background: rgba(255, 255, 255, 0.12); color: #C9D6E6; }
    .kp-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    @media (prefers-reduced-motion: no-preference) {
        .kp-status.live .kp-dot { animation: kp-pulse 1.8s ease-out infinite; }
    }
    @keyframes kp-pulse {
        0%   { box-shadow: 0 0 0 0 rgba(244, 185, 66, 0.7); }
        100% { box-shadow: 0 0 0 8px rgba(244, 185, 66, 0); }
    }

    /* Chip */
    .kp-chips { display: flex; gap: 8px; flex-wrap: wrap; }
    .kp-chip { font-size: 11px; font-weight: 700; padding: 5px 10px; border-radius: 20px; background: #EDF2F8; color: var(--navy); }
    .kp-chip.gold { background: #FFF4D9; color: #A87512; }

    /* Tanggal */
    .kp-date { display: flex; align-items: center; gap: 14px; }
    .kp-date-tile { width: 52px; height: 56px; border-radius: 12px; background: #FFF4D9; display: flex; flex-direction: column; align-items: center; justify-content: center; flex-shrink: 0; }
    .kp-date-tile strong { font-size: 20px; font-weight: 800; color: var(--navy); line-height: 1; }
    .kp-date-tile span { font-size: 11px; font-weight: 700; color: #A87512; margin-top: 3px; }
    .kp-date-text strong { display: block; font-size: 13px; font-weight: 700; color: var(--text); }
    .kp-date-text small { font-size: 12px; color: var(--muted); }

    /* Kuota */
    .kp-quota-row { display: flex; justify-content: space-between; font-size: 12px; color: var(--muted); margin-bottom: 8px; }
    .kp-quota-row strong { color: var(--navy); font-weight: 800; }
    .kp-bar { height: 7px; background: #EDF2F8; border-radius: 10px; overflow: hidden; }
    .kp-bar > span { display: block; height: 100%; background: var(--gold); border-radius: 10px; }
    .kp-bar.full > span { background: var(--navy); }

    /* Footer kartu & tombol */
    .kp-foot { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: auto; padding-top: 16px; border-top: 1px solid var(--border); }
    .kp-price small { display: block; font-size: 11px; color: var(--muted); }
    .kp-price strong { font-size: 15px; font-weight: 800; color: var(--navy); }
    .kp-btn { display: inline-block; padding: 11px 18px; border-radius: 9px; font-size: 13px; font-weight: 700; background: var(--navy); color: #fff; transition: 0.2s; border: 0; cursor: pointer; font-family: inherit; }
    .kp-btn:hover { background: var(--navy-dark); color: var(--gold); }
    .kp-btn.gold { background: var(--gold); color: var(--navy); }
    .kp-btn.gold:hover { background: #E8AA2F; color: var(--navy); }
    .kp-tab:focus-visible, .kp-btn:focus-visible, .kp-back:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }

    /* Kosong */
    .kp-empty { grid-column: 1 / -1; background: #fff; border: 1px dashed #C9D6E6; border-radius: 14px; padding: 52px 24px; text-align: center; }
    .kp-empty h3 { font-size: 16px; font-weight: 800; color: var(--navy); margin-bottom: 8px; }
    .kp-empty p { font-size: 13px; color: var(--muted); line-height: 1.7; margin-bottom: 18px; }

    /* Halaman detail */
    .kp-hero { background: linear-gradient(120deg, var(--navy), #244C78); color: #fff; padding: 32px 34px 36px; border-radius: 16px; margin-bottom: 22px; }
    .kp-back { display: inline-block; font-size: 13px; font-weight: 600; color: #C9D6E6; margin-bottom: 22px; }
    .kp-back:hover { color: var(--gold); }
    .kp-hero .kp-game { font-size: 13px; margin-bottom: 14px; }
    .kp-hero h1 { font-size: clamp(24px, 3vw, 34px); font-weight: 800; line-height: 1.25; max-width: 760px; }

    .kp-facts { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 22px; }
    .kp-fact { background: #fff; border: 1px solid var(--border); border-radius: 13px; padding: 18px 20px; }
    .kp-fact small { display: block; font-size: 12px; color: var(--muted); margin-bottom: 8px; }
    .kp-fact strong { display: block; font-size: 15px; font-weight: 800; color: var(--navy); line-height: 1.4; }
    .kp-fact .kp-bar { margin-top: 10px; }

    .kp-notice { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; padding: 16px 20px; border-radius: 12px; margin-bottom: 22px; font-size: 13px; line-height: 1.7; }
    .kp-notice.info { background: #EDF2F8; color: #34495F; }
    .kp-notice.cta { background: #FFF4D9; color: #7A560F; }

    .kp-section-title { font-size: 18px; font-weight: 800; color: var(--navy); margin: 30px 0 16px; }

    .kp-podium { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .kp-place { background: #fff; border: 1px solid var(--border); border-radius: 13px; padding: 18px 20px; }
    .kp-place small { display: block; font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; }
    .kp-place strong { font-size: 16px; font-weight: 800; color: var(--navy); }
    .kp-place.first { background: #FFF4D9; border-color: var(--gold); }
    .kp-place.first small { color: #A87512; }

    .kp-match { background: #fff; border: 1px solid var(--border); border-radius: 13px; padding: 16px 20px; margin-bottom: 12px; }
    .kp-match-meta { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 12px; color: var(--muted); margin-bottom: 14px; }
    .kp-match-main { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 16px; }
    .kp-side { font-size: 14px; font-weight: 600; color: var(--text); }
    .kp-side.right { text-align: right; }
    .kp-side.winner { color: var(--navy); font-weight: 800; }
    .kp-side.tbd { color: var(--muted); font-style: italic; font-weight: 500; }
    .kp-win { display: inline-block; margin: 0 8px; font-size: 10px; font-weight: 800; background: var(--gold); color: var(--navy); padding: 2px 8px; border-radius: 10px; }
    .kp-score { min-width: 90px; text-align: center; font-size: 22px; font-weight: 800; color: var(--navy); letter-spacing: 1px; }
    .kp-score.vs { font-size: 13px; font-weight: 700; color: var(--muted); letter-spacing: 0; }

    @media (max-width: 1000px) {
        .kp-grid { grid-template-columns: repeat(2, 1fr); }
        .kp-facts { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .kp-grid { grid-template-columns: 1fr; }
        .kp-tabs { width: 100%; }
        .kp-tab { flex: 1; justify-content: center; padding: 10px 8px; font-size: 12px; }
        .kp-hero { padding: 24px 20px 28px; }
        .kp-podium { grid-template-columns: 1fr; }
        .kp-match-main { grid-template-columns: 1fr; gap: 8px; text-align: center; }
        .kp-side.right { text-align: center; }
    }
</style>
