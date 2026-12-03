
<style>
    body.htse-admin { margin: 0; background: #f3f6fb; font-family: Inter, "Segoe UI", sans-serif; color: #172033; overflow-x: hidden; }
    body.htse-admin .hx-app { min-height: 100vh; }
    .hx-side { position: fixed; inset: 0 auto 0 0; width: 248px; background: #0c1b3a; color: #d5def0; display: flex; flex-direction: column; z-index: 40; }
    .hx-brand { display: flex; gap: 12px; align-items: center; padding: 22px 20px 16px; }
    .hx-logo { width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(180deg, #3b82f6, #1d4ed8); display: grid; place-items: center; color: #fff; flex: none; }
    .hx-brand strong { display: block; color: #fff; font-size: 20px; letter-spacing: .4px; line-height: 1; }
    .hx-brand span { color: #8ea0c3; font-size: 11px; }
    .hx-nav { flex: 1; overflow: auto; padding: 6px 12px 16px; }
    .hx-nav a, .hx-nav button.hx-parent { width: 100%; display: flex; align-items: center; gap: 12px; color: #d5def0; background: transparent; border: 0; text-align: left; text-decoration: none; border-radius: 12px; padding: 11px 12px; font-size: 14px; font-weight: 500; }
    .hx-nav a:hover, .hx-nav button.hx-parent:hover { background: rgba(255,255,255,.06); color: #fff; }
    .hx-nav a.is-active { background: #2f6bff; color: #fff; box-shadow: 0 8px 16px rgba(47,107,255,.35); }
    .hx-nav .hx-sub { display: none; margin: 2px 0 8px 18px; }
    .hx-group.open .hx-sub { display: block; }
    .hx-sub a { padding: 8px 12px; font-size: 13.5px; color: #b7c4dc; }
    .hx-caret { margin-left: auto; width: 8px; height: 8px; border-right: 2px solid #8ea0c3; border-bottom: 2px solid #8ea0c3; transform: rotate(45deg); }
    .hx-group.open .hx-caret { transform: rotate(225deg); }
    .hx-label { color: #7f90b2; font-size: 12px; font-weight: 700; letter-spacing: .4px; padding: 14px 12px 6px; }
    .hx-logout { margin: 12px; }
    .hx-logout button { width: 100%; border: 0; background: #ff3b30; color: #fff; border-radius: 12px; padding: 12px 14px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .hx-main { margin-left: 248px; min-height: 100vh; min-width: 0; }
    .hx-backdrop { display: none; }
    .hx-top { height: 74px; background: #fff; display: flex; align-items: center; gap: 16px; padding: 0 22px; position: sticky; top: 0; z-index: 30; box-shadow: 0 1px 0 #e7edf6; }
    .hx-icon-btn { width: 38px; height: 38px; border: 0; background: transparent; border-radius: 10px; color: #31415f; display: grid; place-items: center; }
    .hx-icon-btn:hover { background: #f3f6fb; }
    .hx-search { flex: 1; max-width: 640px; margin: 0 auto; position: relative; }
    .hx-search input { width: 100%; border: 0; background: #f4f7fb; border-radius: 999px; padding: 12px 16px 12px 42px; outline: none; }
    .hx-search svg { position: absolute; left: 16px; top: 12px; color: #8aa0c2; }
    .hx-top-right { margin-left: auto; display: flex; align-items: center; gap: 8px; }
    .hx-drop { position: relative; }
    .hx-drop summary { list-style: none; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .hx-drop summary::-webkit-details-marker { display: none; }
    .hx-menu { display: none; position: absolute; right: 0; top: calc(100% + 8px); background: #fff; min-width: 240px; border-radius: 14px; box-shadow: 0 16px 40px rgba(16, 34, 71, .16); padding: 8px; z-index: 50; }
    .hx-drop[open] .hx-menu { display: block; }
    .hx-menu a { display: block; padding: 10px 12px; border-radius: 10px; color: #172033; text-decoration: none; font-size: 14px; }
    .hx-menu a:hover { background: #f3f6fb; }
    .hx-bell { position: relative; }
    .hx-badge { position: absolute; top: -4px; right: -4px; background: #ff3b30; color: #fff; border-radius: 999px; min-width: 18px; height: 18px; font-size: 11px; display: grid; place-items: center; padding: 0 4px; }
    .hx-avatar { width: 36px; height: 36px; border-radius: 50%; background: #dbe7ff; color: #1d4ed8; display: grid; place-items: center; font-weight: 800; }
    .hx-hello { font-size: 14px; color: #172033; }
    .hx-hello b { color: #172033; }
    .hx-content { padding: 22px 24px 40px; min-width: 0; max-width: 100%; }
    .hx-content .container-fluid { padding-left: 0; padding-right: 0; max-width: 100%; }
    .hx-content img, .hx-content svg, .hx-content canvas { max-width: 100%; }
    .hx-content .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .hx-menu small { display: block; color: #172033; }
    body.htse-admin .hx-content {
        color: #111;
        --bs-body-color: #111;
        --bs-heading-color: #111;
        --bs-secondary-color: #111;
        --bs-table-color: #111;
        --bs-table-striped-color: #111;
        --bs-table-hover-color: #111;
    }
    body.htse-admin .hx-content .table,
    body.htse-admin .hx-content .table > :not(caption) > * > *,
    body.htse-admin .hx-content th,
    body.htse-admin .hx-content td,
    body.htse-admin .hx-content p,
    body.htse-admin .hx-content label,
    body.htse-admin .hx-content li,
    body.htse-admin .hx-content .text-muted,
    body.htse-admin .hx-content .form-control,
    body.htse-admin .hx-content .form-select {
        color: #111 !important;
    }
    body.htse-admin .btn-success,
    body.htse-admin a.btn-success,
    body.htse-admin button.btn-success {
        background-color: #157a3a !important;
        border-color: #0f5c2b !important;
        color: #fff !important;
    }
    body.htse-admin .btn-success:hover,
    body.htse-admin .btn-success:focus {
        background-color: #0f5c2b !important;
        border-color: #0b4520 !important;
        color: #fff !important;
    }
    body.htse-admin .hx-content .hx-actions a * ,
    body.htse-admin .hx-quick .hx-card-head,
    body.htse-admin .hx-quick .hx-card-head h3,
    body.htse-admin .hx-activity .hx-card-head,
    body.htse-admin .hx-activity .hx-card-head h3,
    body.htse-admin .hx-activity .hx-card-head a,
    body.htse-admin .hx-download,
    body.htse-admin .hx-content .hx-bubble,
    body.htse-admin .hx-content .hx-bubble * {
        color: #fff !important;
    }
    body.htse-admin .hx-content .mt-5 { margin-top: 0 !important; }
    body.htse-admin .hx-content .py-5,
    body.htse-admin .hx-content .py-4 { padding-top: 0 !important; }
    .hx-page-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin: 0 0 14px; }
    .hx-page-head h1, .hx-page-head h2, .hx-page-head h3 { margin: 0 !important; text-align: left !important; color: #111; }
    .hx-page-head .hx-list-search, .hx-page-head .hx-head-search { width: min(340px, 100%); min-width: 200px; margin: 0; }
    @media (max-width: 700px) {
        .hx-page-head { flex-wrap: wrap; }
        .hx-page-head .hx-list-search, .hx-page-head .hx-head-search { width: 100%; }
    }
    .hx-list { background: #fff; border-radius: 18px; padding: 16px; margin: 0 0 22px; box-shadow: 0 10px 28px rgba(16, 34, 71, .07); }
    .hx-list-cards { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 14px; }
    .hx-list-card { position: relative; text-align: left; border: 0; border-radius: 18px; padding: 14px 68px 14px 16px; cursor: pointer; box-shadow: 0 10px 22px rgba(20,40,80,.08); }
    .hx-list-card::after { content: ""; position: absolute; right: 14px; top: 50%; width: 42px; height: 42px; margin-top: -21px; border-radius: 14px; background: var(--ink, #2563eb); }
    .hx-list-card:nth-child(1) { background: linear-gradient(145deg, #dbeafe, #eff6ff); --ink: #2563eb; }
    .hx-list-card:nth-child(2) { background: linear-gradient(145deg, #dcfce7, #f0fdf4); --ink: #157a3a; }
    .hx-list-card:nth-child(3) { background: linear-gradient(145deg, #ffedd5, #fff7ed); --ink: #ea580c; }
    .hx-list-card:nth-child(4) { background: linear-gradient(145deg, #ede9fe, #f5f3ff); --ink: #7c3aed; }
    .hx-list-card.is-on { box-shadow: 0 0 0 2px var(--ink, #2563eb), 0 10px 22px rgba(20,40,80,.1); }
    .hx-list-card:hover { transform: translateY(-2px); }
    .hx-list-card span, .hx-list-card small, .hx-list-card b { display: block; color: #111; }
    .hx-list-card span { font-size: 13px; font-weight: 700; }
    .hx-list-card b { font-size: 28px; line-height: 1.1; margin-top: 4px; }
    .hx-list-card small { font-size: 12px; font-weight: 600; margin-top: 2px; }
    .hx-list-bar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 12px; }
    .hx-list-count { color: #111; font-size: 14px; }
    .hx-list-search { border: 1px solid #d5e0ef; background: #f7f9fc; color: #111; border-radius: 999px; padding: 8px 14px; min-width: 220px; }
    body.htse-admin .hx-list .table { margin-bottom: 0; background: #fff; }
    body.htse-admin .hx-list .table thead th { background: #e8eeff !important; color: #111 !important; }
    @media (max-width: 900px) { .hx-list-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 560px) { .hx-list-cards { grid-template-columns: 1fr; } .hx-list-search { width: 100%; } }
    @media (max-width: 1100px) {
        .hx-top { height: auto; min-height: 64px; flex-wrap: wrap; padding: 10px 14px; }
        .hx-search { order: 3; flex: 1 1 100%; max-width: none; margin: 0; }
        .hx-content { padding: 16px 14px 32px; }
    }
    @media (max-width: 860px) {
        .hx-side { transform: translateX(-105%); transition: transform .2s ease; }
        body.htse-admin.hx-open .hx-side { transform: none; }
        body.htse-admin.hx-open .hx-backdrop { display: block; position: fixed; inset: 0; background: rgba(8, 16, 36, .45); z-index: 35; }
        .hx-main { margin-left: 0; }
        .hx-hello span { display: none; }
        .hx-menu { max-width: calc(100vw - 24px); }
    }
</style>
