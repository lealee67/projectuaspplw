<style>
    /* Memakai variabel warna dari layouts/app.blade.php (--navy, --gold, --border, --muted, --text) */
    .vp { max-width: 1250px; margin: 0 auto; }
    .vp-head { margin-bottom: 20px; }
    .vp-head h1 { font-size: 27px; font-weight: 800; color: var(--navy); margin: 0 0 4px; }
    .vp-sub { font-size: 13px; color: var(--muted); margin: 0; max-width: 620px; line-height: 1.7; }

    .vp-alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; line-height: 1.7; }
    .vp-alert.ok { background: #DCFCE7; color: #15803D; }
    .vp-alert.err { background: #FEE4E2; color: #B42318; }
    .vp-alert.warn { background: #FFF8E6; color: #6B4E0F; border: 1px solid #F3DFA8; }
    .vp-alert ul { margin: 0; padding-left: 18px; }

    /* Tab status */
    .vp-tabs { display: inline-flex; gap: 4px; padding: 5px; background: #EDF2F8; border-radius: 12px; flex-wrap: wrap; margin-bottom: 18px; }
    .vp-tab { display: flex; align-items: center; gap: 8px; padding: 9px 15px; border-radius: 9px; font-size: 13px; font-weight: 700; color: #65748A; text-decoration: none; }
    .vp-tab:hover { color: var(--navy); }
    .vp-tab.active { background: #fff; color: var(--navy); box-shadow: 0 2px 8px rgba(23, 54, 93, 0.08); }
    .vp-tab-count { font-size: 11px; font-weight: 800; background: #DCE4EF; color: var(--navy); padding: 2px 8px; border-radius: 20px; }
    .vp-tab.active .vp-tab-count { background: var(--gold); }

    /* Kartu & tabel */
    .vp-card { background: #fff; border: 1px solid var(--border); border-radius: 12px; overflow: hidden; margin-bottom: 18px; }
    .vp-card-head { padding: 15px 20px 11px; border-bottom: 1px solid var(--border); }
    .vp-card-head h2 { font-size: 16px; font-weight: 800; color: var(--navy); margin: 0 0 2px; }
    .vp-card-head p { font-size: 12px; color: var(--muted); margin: 0; }
    .vp-card-body { padding: 18px 20px 20px; }
    .vp-table-wrap { overflow-x: auto; }
    .vp-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .vp-table th { background: #F4F6FA; color: #4A5A70; font-weight: 700; text-align: left; padding: 11px 16px; white-space: nowrap; }
    .vp-table td { padding: 13px 16px; border-top: 1px solid #EEF1F6; color: var(--text); vertical-align: middle; }
    .vp-table tbody tr:hover td { background: #FAFBFD; }
    .vp-muted { color: var(--muted); }
    .vp-small { display: block; font-size: 12px; color: var(--muted); margin-top: 2px; }
    .vp-empty { text-align: center; color: var(--muted); padding: 34px 16px !important; }
    .vp-strong { font-weight: 800; color: var(--navy); }

    /* Chip status */
    .vp-chip { display: inline-block; font-size: 12px; font-weight: 700; padding: 3px 11px; border-radius: 20px; white-space: nowrap; }
    .vp-chip.menunggu { background: #FFF5DE; color: #8A5E0A; }
    .vp-chip.diterima { background: #DCFCE7; color: #15803D; }
    .vp-chip.ditolak  { background: #FEE4E2; color: #B42318; }
    .vp-chip.ok  { background: #DCFCE7; color: #15803D; }
    .vp-chip.bad { background: #FEE4E2; color: #B42318; }

    /* Tombol */
    .vp-btn { display: inline-flex; align-items: center; justify-content: center; padding: 9px 18px; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; font-family: inherit; background: var(--navy); color: #fff; border: 1px solid var(--navy); }
    .vp-btn:hover { background: var(--navy-dark); color: var(--gold); }
    .vp-btn.sm { padding: 6px 13px; font-size: 12px; }
    .vp-btn.ghost { background: #fff; color: var(--navy); border-color: var(--border); }
    .vp-btn.ghost:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }
    .vp-btn.gold { background: var(--gold); color: var(--navy); border-color: var(--gold); }
    .vp-btn.gold:hover { background: #E8AA2F; color: var(--navy); }
    .vp-btn:disabled { background: #CBD5E1; border-color: #CBD5E1; color: #fff; cursor: not-allowed; }

    /* Halaman periksa */
    .vp-back { display: inline-flex; align-items: center; gap: 6px; background: #fff; color: var(--navy); border: 1px solid var(--border); border-radius: 9px; padding: 8px 14px; font-size: 13px; font-weight: 700; text-decoration: none; margin-bottom: 18px; }
    .vp-back:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }
    .vp-title-row { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
    .vp-title-row h1 { font-size: 24px; font-weight: 800; color: var(--navy); margin: 0 0 4px; }
    .vp-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 18px; align-items: start; }

    .vp-info { display: grid; grid-template-columns: 150px 1fr; row-gap: 11px; column-gap: 14px; font-size: 13px; margin: 0; }
    .vp-info dt { color: var(--muted); font-weight: 600; }
    .vp-info dd { margin: 0; color: var(--text); }

    /* Form keputusan */
    .vp-choice { display: flex; gap: 10px; margin-bottom: 4px; }
    .vp-choice label { cursor: pointer; flex: 1; }
    .vp-choice input { position: absolute; opacity: 0; pointer-events: none; }
    .vp-choice span { display: block; text-align: center; padding: 10px 14px; border: 1px solid var(--border); border-radius: 9px; font-size: 13px; font-weight: 700; color: #4A5A70; background: #fff; }
    .vp-choice input:checked + span.terima { background: #DCFCE7; border-color: #15803D; color: #15803D; }
    .vp-choice input:checked + span.tolak { background: #FEE4E2; border-color: #B42318; color: #B42318; }
    .vp-choice input:disabled + span { background: #F1F4F8; color: #A5AFBD; cursor: not-allowed; }
    .vp-choice input:focus-visible + span { outline: 2px solid var(--gold); outline-offset: 2px; }
    .vp-field { margin-top: 16px; }
    .vp-field label { display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .vp-field label small { font-weight: 600; color: var(--muted); }
    .vp-field textarea { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 9px; font-size: 13px; font-family: inherit; color: var(--text); resize: vertical; }
    .vp-field textarea:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(23, 54, 93, 0.1); }
    .vp-field textarea.invalid { border-color: #B42318; }
    .vp-error { color: #B42318; font-size: 12px; margin-top: 5px; }

    .vp-log { font-size: 13px; padding-bottom: 12px; margin-bottom: 12px; border-bottom: 1px solid #EEF1F6; }
    .vp-log:last-child { border-bottom: 0; margin-bottom: 0; padding-bottom: 0; }
    .vp-log-meta { color: var(--muted); font-size: 12px; margin-top: 3px; }

    @media (max-width: 900px) {
        .vp-grid { grid-template-columns: 1fr; }
        .vp-info { grid-template-columns: 1fr; row-gap: 2px; }
        .vp-info dd { margin-bottom: 10px; }
    }
</style>
