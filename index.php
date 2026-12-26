<?php
$students = [
    ["PU-2081-0142", "Aarav Shrestha", "BBA", "Management", "4th Year", "Active", "AS", "#dcefe9"],
    ["PU-2081-0118", "Prakriti Gurung", "BSc CSIT", "Science & Technology", "3rd Year", "Active", "PG", "#eee5f7"],
    ["PU-2081-0096", "Nischal Karki", "BPH", "Health Sciences", "2nd Year", "Active", "NK", "#fce9df"],
    ["PU-2081-0081", "Samikshya Thapa", "BE Civil", "Engineering", "4th Year", "Pending", "ST", "#e3eafa"],
    ["PU-2081-0064", "Sujan Adhikari", "BBA", "Management", "1st Year", "Active", "SA", "#f9e8ef"],
    ["PU-2081-0049", "Aayusha Bhandari", "BSc CSIT", "Science & Technology", "2nd Year", "Active", "AB", "#e8eee1"],
    ["PU-2081-0035", "Bibek Poudel", "BE Civil", "Engineering", "3rd Year", "Inactive", "BP", "#f5eadc"],
];
$totalStudents = 2486;
$activeStudents = 2314;
$pendingStudents = 86;
$departments = 8;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7f8">
    <title>Students | Pokhara University</title>
    <style>
        :root {
            --ink: #172a35;
            --muted: #82909a;
            --line: #e9eef0;
            --canvas: #f5f7f8;
            --green: #176f5b;
            --green-dark: #105544;
            --green-light: #e7f3ef;
            --white: #fff;
            --shadow: 0 8px 26px rgba(28, 54, 65, .045);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--canvas);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }
        button, input, select { font: inherit; }
        button { cursor: pointer; }
        .app { display: flex; min-height: 100vh; }
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 4;
            display: flex;
            width: 246px;
            flex-direction: column;
            padding: 27px 17px 18px;
            background: #fff;
            border-right: 1px solid var(--line);
        }
        .brand { display: flex; align-items: center; gap: 11px; padding: 0 10px 31px; }
        .brand-mark {
            display: grid;
            width: 39px;
            height: 39px;
            place-items: center;
            border-radius: 12px;
            color: #fff;
            background: var(--green);
            font-family: Georgia, serif;
            font-size: 19px;
            font-weight: 700;
        }
        .brand-name { font-size: 14px; font-weight: 750; letter-spacing: -.3px; }
        .brand-sub { margin-top: 3px; color: var(--muted); font-size: 10px; letter-spacing: .5px; }
        .nav-label { padding: 7px 12px 10px; color: #a0aab0; font-size: 10px; font-weight: 700; letter-spacing: 1.1px; text-transform: uppercase; }
        .nav { display: grid; gap: 5px; }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 43px;
            padding: 0 12px;
            border-radius: 9px;
            color: #71808a;
            font-size: 12px;
            font-weight: 550;
            text-decoration: none;
        }
        .nav-link svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 1.8; }
        .nav-link.active { color: var(--green); background: var(--green-light); font-weight: 700; }
        .nav-link:hover:not(.active) { background: #f7f9fa; color: var(--ink); }
        .nav-count { margin-left: auto; padding: 2px 7px; border-radius: 20px; background: #f1f3f4; color: #74828a; font-size: 10px; }
        .sidebar-bottom { margin-top: auto; }
        .help-card { padding: 15px; border: 1px solid var(--line); border-radius: 12px; background: #fbfcfc; }
        .help-card strong { display: block; margin-bottom: 5px; font-size: 12px; }
        .help-card p { margin: 0 0 11px; color: var(--muted); font-size: 11px; line-height: 1.5; }
        .help-card a { color: var(--green); font-size: 11px; font-weight: 700; text-decoration: none; }
        .profile { display: flex; align-items: center; gap: 10px; padding: 17px 7px 0; margin-top: 17px; border-top: 1px solid var(--line); }
        .profile-avatar { display: grid; width: 34px; height: 34px; place-items: center; border-radius: 50%; background: #e8eee8; color: var(--green); font-size: 11px; font-weight: 700; }
        .profile-name { font-size: 11px; font-weight: 700; }
        .profile-role { margin-top: 3px; color: var(--muted); font-size: 10px; }
        .main { width: calc(100% - 246px); margin-left: 246px; }
        .topbar {
            display: flex;
            height: 72px;
            align-items: center;
            justify-content: space-between;
            padding: 0 39px;
            border-bottom: 1px solid var(--line);
            background: rgba(255,255,255,.86);
        }
        .crumb { color: #9aa5ab; font-size: 11px; }
        .crumb strong { color: #485963; font-weight: 600; }
        .top-actions { display: flex; align-items: center; gap: 17px; }
        .session-tag { display: flex; align-items: center; gap: 7px; color: #697981; font-size: 11px; }
        .session-tag:before { width: 7px; height: 7px; border-radius: 50%; background: #48ad83; content: ""; }
        .icon-button { position: relative; display: grid; width: 35px; height: 35px; place-items: center; border: 1px solid var(--line); border-radius: 9px; background: #fff; color: #60717a; }
        .icon-button svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 1.8; }
        .notification-dot { position: absolute; top: 7px; right: 7px; width: 6px; height: 6px; border-radius: 50%; background: #e78d62; box-shadow: 0 0 0 2px #fff; }
        .content { width: min(1280px, 100%); padding: 34px 39px 48px; margin: 0 auto; }
        .dashboard-view { display: none; }
        .dashboard-view.active { display: block; }
        .dashboard-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .dashboard-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
        .info-card { padding: 18px; border: 1px solid var(--line); border-radius: 11px; background: #fff; box-shadow: var(--shadow); }
        .info-card h3 { margin: 0; font-size: 12px; }
        .info-card p { margin: 7px 0 14px; color: var(--muted); font-size: 11px; line-height: 1.5; }
        .info-number { margin: 9px 0 4px; font-size: 23px; font-weight: 750; letter-spacing: -.6px; }
        .action-link { display: inline-flex; min-height: 30px; align-items: center; padding: 0 10px; border: 1px solid #dcebe5; border-radius: 7px; background: #f5faf7; color: var(--green); font-size: 10px; font-weight: 700; text-decoration: none; }
        .action-link:hover { background: var(--green-light); }
        .action-button { min-height: 30px; padding: 0 10px; border: 1px solid var(--line); border-radius: 7px; background: #fff; color: #60717a; font-size: 10px; font-weight: 650; }
        .action-button:hover { border-color: #b7d5ca; color: var(--green); }
        .action-button.danger { border-color: #f0dfdc; color: #a45b50; }
        .data-table { width: 100%; }
        .data-table th:first-child, .data-table td:first-child { padding-left: 19px; }
        .table-actions-cell { display: flex; gap: 6px; }
        .report-controls { display: flex; align-items: flex-end; gap: 12px; padding: 19px; }
        .report-controls .field { width: 220px; }
        .report-note { padding: 0 19px 19px; color: var(--muted); font-size: 11px; }
        .settings-form { display: grid; gap: 15px; padding: 19px; }
        .setting-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 14px; border-bottom: 1px solid #f0f2f3; }
        .setting-row:last-of-type { border-bottom: 0; }
        .setting-row strong { display: block; color: #43565f; font-size: 11px; }
        .setting-row span { display: block; margin-top: 4px; color: var(--muted); font-size: 10px; }
        .setting-row input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--green); }
        .toast { position: fixed; right: 22px; bottom: 22px; z-index: 20; max-width: min(360px, calc(100vw - 32px)); padding: 12px 16px; border-radius: 9px; background: #173a32; box-shadow: 0 8px 25px rgba(13,40,34,.2); color: #fff; font-size: 12px; opacity: 0; pointer-events: none; transform: translateY(8px); transition: opacity .2s, transform .2s; }
        .toast.visible { opacity: 1; transform: translateY(0); }
        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 25px; }
        .eyebrow { margin-bottom: 7px; color: var(--green); font-size: 10px; font-weight: 750; letter-spacing: 1.35px; text-transform: uppercase; }
        h1 { margin: 0; font-size: 26px; letter-spacing: -.9px; line-height: 1.2; }
        .subtitle { margin: 7px 0 0; color: var(--muted); font-size: 12px; }
        .primary-button {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 15px;
            border: 0;
            border-radius: 8px;
            background: var(--green);
            box-shadow: 0 4px 10px rgba(23,111,91,.13);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            transition: background .15s, transform .15s;
        }
        .primary-button:hover { transform: translateY(-1px); background: var(--green-dark); }
        .primary-button svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 15px; margin-bottom: 22px; }
        .stat-card { min-height: 117px; padding: 17px 18px; border: 1px solid var(--line); border-radius: 11px; background: var(--white); box-shadow: var(--shadow); }
        .stat-top { display: flex; align-items: center; justify-content: space-between; }
        .stat-label { color: #76848b; font-size: 11px; font-weight: 550; }
        .stat-icon { display: grid; width: 30px; height: 30px; place-items: center; border-radius: 8px; background: #eff6f3; color: var(--green); }
        .stat-icon svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 1.8; }
        .stat-value { margin-top: 11px; font-size: 24px; font-weight: 750; letter-spacing: -.8px; }
        .stat-foot { margin-top: 3px; color: #96a1a7; font-size: 10px; }
        .stat-foot .positive { color: #379773; font-weight: 650; }
        .overview { display: grid; grid-template-columns: minmax(0, 1.65fr) minmax(260px, .9fr); gap: 16px; margin-bottom: 22px; }
        .panel { border: 1px solid var(--line); border-radius: 11px; background: #fff; box-shadow: var(--shadow); }
        .panel-heading { display: flex; align-items: center; justify-content: space-between; padding: 17px 19px 0; }
        .panel-title { font-size: 12px; font-weight: 750; }
        .panel-note { margin-top: 4px; color: var(--muted); font-size: 10px; }
        .select-small { padding: 6px 9px; border: 1px solid var(--line); border-radius: 6px; background: #fff; color: #697981; font-size: 10px; }
        .chart-wrap { height: 143px; padding: 10px 18px 14px; }
        .chart { display: flex; height: 100%; align-items: flex-end; justify-content: space-around; gap: 14px; border-bottom: 1px solid #edf0f1; background: repeating-linear-gradient(to bottom, transparent 0, transparent 34px, #f1f4f4 35px, transparent 36px); }
        .bar-group { display: flex; height: 100%; flex: 1; align-items: flex-end; justify-content: center; gap: 4px; }
        .bar-group[hidden], .chart-labels span[hidden] { display: none; }
        .bar { width: min(14px, 24%); min-height: 5px; border-radius: 4px 4px 0 0; background: #c9e2d9; }
        .bar.primary { background: #287e68; }
        .chart-labels { display: flex; justify-content: space-around; padding: 8px 18px 0; color: #9aa5ab; font-size: 9px; }
        .department-panel { padding-bottom: 15px; }
        .department-list { display: grid; gap: 13px; padding: 17px 19px 0; }
        .dept-row { display: grid; grid-template-columns: 1fr auto; gap: 7px 12px; align-items: center; }
        .dept-name { color: #56666e; font-size: 10px; }
        .dept-count { color: #56666e; font-size: 10px; font-weight: 700; }
        .progress { grid-column: 1 / -1; height: 5px; overflow: hidden; border-radius: 6px; background: #f0f3f3; }
        .progress span { display: block; height: 100%; border-radius: inherit; background: #4a9b81; }
        .table-panel { overflow: hidden; }
        .table-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 17px 19px; }
        .table-title { font-size: 13px; font-weight: 750; }
        .table-subtitle { margin-top: 4px; color: var(--muted); font-size: 10px; }
        .table-actions { display: flex; align-items: center; gap: 9px; }
        .search-box { display: flex; width: 205px; height: 34px; align-items: center; gap: 7px; padding: 0 10px; border: 1px solid var(--line); border-radius: 7px; background: #fff; color: #8c999f; }
        .search-box svg { width: 14px; height: 14px; flex: 0 0 auto; stroke: currentColor; fill: none; stroke-width: 1.8; }
        .search-box input { width: 100%; min-width: 0; border: 0; outline: 0; color: var(--ink); font-size: 10px; }
        .search-box input::placeholder { color: #a5afb4; }
        .filter-select { height: 34px; padding: 0 9px; border: 1px solid var(--line); border-radius: 7px; background: #fff; color: #6d7c83; font-size: 10px; }
        .table-scroll { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        thead { background: #fafbfb; }
        th { height: 36px; border-top: 1px solid #f0f2f3; border-bottom: 1px solid #f0f2f3; color: #96a1a7; font-size: 9px; font-weight: 650; letter-spacing: .5px; text-transform: uppercase; white-space: nowrap; }
        th, td { padding: 0 15px; }
        th:first-child, td:first-child { padding-left: 20px; }
        td { height: 58px; border-bottom: 1px solid #f0f2f3; color: #586970; font-size: 10px; white-space: nowrap; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #fcfdfd; }
        .student-cell { display: flex; align-items: center; gap: 9px; }
        .student-avatar { display: grid; width: 31px; height: 31px; flex: 0 0 auto; place-items: center; border-radius: 50%; font-size: 9px; font-weight: 700; }
        .student-name { color: #30434d; font-size: 10px; font-weight: 700; }
        .student-id { margin-top: 3px; color: #9ba6ab; font-size: 9px; }
        .status { display: inline-flex; align-items: center; gap: 5px; padding: 5px 8px; border-radius: 20px; font-size: 9px; font-weight: 650; }
        .status:before { width: 5px; height: 5px; border-radius: 50%; background: currentColor; content: ""; }
        .status-active { background: #eaf5ef; color: #378462; }
        .status-pending { background: #fff5e7; color: #b57c28; }
        .status-inactive { background: #f0f2f3; color: #818d93; }
        .row-menu { border: 0; background: transparent; color: #94a0a6; font-size: 18px; line-height: 1; }
        .table-footer { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 19px; border-top: 1px solid var(--line); color: #8b989e; font-size: 10px; }
        .pagination { display: flex; gap: 5px; }
        .page-button { min-width: 27px; height: 27px; border: 1px solid var(--line); border-radius: 6px; background: #fff; color: #738188; font-size: 10px; }
        .page-button.current { border-color: var(--green); background: var(--green); color: white; }
        .empty-row { height: 85px; color: #8b989e; text-align: center; }
        .modal-backdrop { position: fixed; inset: 0; z-index: 10; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(21, 38, 45, .38); }
        .modal-backdrop.open { display: flex; }
        .modal { width: min(470px, 100%); padding: 24px; border-radius: 14px; background: #fff; box-shadow: 0 20px 70px rgba(16, 40, 48, .2); }
        .modal-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 19px; }
        .modal-header h2 { margin: 0; font-size: 18px; letter-spacing: -.4px; }
        .modal-header p { margin: 5px 0 0; color: var(--muted); font-size: 11px; }
        .close-button { width: 29px; height: 29px; border: 1px solid var(--line); border-radius: 7px; background: white; color: #75848b; font-size: 17px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; }
        .field { display: grid; gap: 6px; }
        .field.full { grid-column: 1 / -1; }
        .field label { color: #53636b; font-size: 10px; font-weight: 650; }
        .field input, .field select { width: 100%; height: 37px; padding: 0 10px; border: 1px solid var(--line); border-radius: 7px; outline: 0; background: #fff; color: #33464f; font-size: 11px; }
        .field input:focus, .field select:focus { border-color: #6aa28f; box-shadow: 0 0 0 3px rgba(23,111,91,.08); }
        .modal-footer { display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px; }
        .secondary-button { min-height: 38px; padding: 0 13px; border: 1px solid var(--line); border-radius: 7px; background: #fff; color: #63737b; font-size: 11px; font-weight: 650; }
        .mobile-menu { display: none; }
        @media (max-width: 1050px) {
            .sidebar { width: 215px; }
            .main { width: calc(100% - 215px); margin-left: 215px; }
            .topbar { padding-right: 26px; padding-left: 26px; }
            .content { padding-right: 26px; padding-left: 26px; }
            .stats { gap: 10px; }
            .stat-card { padding: 15px; }
            .overview { grid-template-columns: 1fr 1fr; }
            .dashboard-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 760px) {
            .sidebar { width: 66px; align-items: center; padding: 18px 8px; }
            .brand { padding: 0 0 26px; }
            .brand-text, .nav-label, .nav-link span, .nav-count, .help-card, .profile-info { display: none; }
            .nav { width: 100%; }
            .nav-link { justify-content: center; padding: 0; }
            .nav-link svg { width: 19px; height: 19px; }
            .profile { justify-content: center; width: 100%; padding: 15px 0 0; }
            .main { width: calc(100% - 66px); margin-left: 66px; }
            .topbar { height: 60px; padding: 0 18px; }
            .content { padding: 26px 18px 35px; }
            .session-tag { display: none; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .overview { grid-template-columns: 1fr; }
            .dashboard-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 520px) {
            .page-heading { align-items: flex-start; }
            h1 { font-size: 23px; }
            .page-heading .primary-button { min-height: 36px; padding: 0 10px; font-size: 10px; }
            .page-heading .primary-button svg { width: 13px; }
            .stats { gap: 9px; }
            .stat-card { min-height: 106px; padding: 12px; }
            .stat-label { font-size: 10px; }
            .stat-value { font-size: 21px; }
            .table-toolbar { align-items: flex-start; flex-direction: column; }
            .table-actions { width: 100%; flex-wrap: wrap; }
            .search-box { width: 100%; flex: 1 1 100%; }
            .filter-select { max-width: none; flex: 1 1 calc(50% - 5px); }
            .table-footer { align-items: flex-start; flex-direction: column; }
            .form-grid { grid-template-columns: 1fr; }
            .field.full { grid-column: auto; }
            .dashboard-cards { grid-template-columns: 1fr; }
            .report-controls { align-items: stretch; flex-direction: column; }
            .report-controls .field { width: 100%; }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">P</div>
            <div class="brand-text">
                <div class="brand-name">Pokhara University</div>
                <div class="brand-sub">STUDENT PORTAL</div>
            </div>
        </div>
        <div class="nav-label">Workspace</div>
        <nav class="nav" aria-label="Main navigation">
            <a class="nav-link active" href="#overview" aria-current="page"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg><span>Overview</span></a>
            <a class="nav-link" href="#students"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg><span>Students</span><span class="nav-count">2.4k</span></a>
            <a class="nav-link" href="#departments"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h.01M15 9h.01M9 13h.01M15 13h.01M10 21v-4h4v4"/></svg><span>Departments</span></a>
            <a class="nav-link" href="#programs"><svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg><span>Programs</span></a>
            <a class="nav-link" href="#reports"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-5 5"/></svg><span>Reports</span></a>
        </nav>
        <div class="nav-label" style="margin-top:24px">Administration</div>
        <nav class="nav" aria-label="Administration">
            <a class="nav-link" href="#enrollment"><svg viewBox="0 0 24 24"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg><span>Enrollment</span></a>
            <a class="nav-link" href="#settings"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 1 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 1 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V4a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 1 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2.9z"/></svg><span>Settings</span></a>
        </nav>
        <div class="sidebar-bottom">
            <div class="help-card">
                <strong>Need a hand?</strong>
                <p>Update your academic session and notification preferences.</p>
                <a href="#settings">Open settings →</a>
            </div>
            <div class="profile">
                <div class="profile-avatar">AD</div>
                <div class="profile-info">
                    <div class="profile-name">Admin User</div>
                    <div class="profile-role">University Admin</div>
                </div>
            </div>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="crumb">University <span style="padding:0 7px;color:#c0c8cc">/</span> <strong id="breadcrumb-current">Overview</strong></div>
            <div class="top-actions">
                <div class="session-tag">Academic Session 2082/83</div>
                <button class="icon-button" id="notifications-button" type="button" aria-label="Notifications">
                    <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                    <span class="notification-dot"></span>
                </button>
            </div>
        </header>

        <section class="content dashboard-view active" id="overview" data-dashboard="overview">
            <div class="page-heading">
                <div>
                    <div class="eyebrow">Pokhara University · <span id="overview-session">2082/83</span></div>
                    <h1>University overview</h1>
                    <p class="subtitle">A quick look at student activity and academic operations.</p>
                </div>
                <a class="primary-button" href="#students" style="text-decoration:none">Open student directory</a>
            </div>
            <div class="stats">
                <article class="stat-card">
                    <div class="stat-top"><div class="stat-label">Total students</div><div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg></div></div>
                    <div class="stat-value" id="overview-total"><?= number_format($totalStudents) ?></div><div class="stat-foot"><span class="positive">↗ 8.2%</span> from last academic year</div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><div class="stat-label">Currently active</div><div class="stat-icon"><svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg></div></div>
                    <div class="stat-value" id="overview-active"><?= number_format($activeStudents) ?></div><div class="stat-foot">Enrolled and in good standing</div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><div class="stat-label">Applications pending</div><div class="stat-icon" style="background:#fff5e8;color:#bc812d"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div></div>
                    <div class="stat-value" id="overview-pending"><?= number_format($pendingStudents) ?></div><div class="stat-foot">Ready for admin review</div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><div class="stat-label">Faculties</div><div class="stat-icon" style="background:#eef0f8;color:#6b72a6"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14"/></svg></div></div>
                    <div class="stat-value">4</div><div class="stat-foot">Managing 8 academic departments</div>
                </article>
            </div>
            <div class="dashboard-grid">
                <article class="panel">
                    <div class="panel-heading"><div><div class="panel-title">Quick actions</div><div class="panel-note">Go directly to common tasks</div></div></div>
                    <div class="dashboard-cards" style="padding:16px">
                        <div class="info-card"><h3>Review applications</h3><p>Approve or decline pending student applications.</p><a class="action-link" href="#enrollment">Open enrollment queue</a></div>
                        <div class="info-card"><h3>Browse students</h3><p>Search student records and filter by status or faculty.</p><a class="action-link" href="#students">View directory</a></div>
                        <div class="info-card"><h3>Export a report</h3><p>Download the student register as a CSV spreadsheet.</p><a class="action-link" href="#reports">Open reports</a></div>
                    </div>
                </article>
                <article class="panel">
                    <div class="panel-heading"><div><div class="panel-title">Enrollment trend</div><div class="panel-note">Student intake across recent academic years</div></div></div>
                    <div class="chart-wrap">
                        <div class="chart" aria-label="Enrollment trend bar chart">
                            <div class="bar-group"><div class="bar" style="height:34%"></div><div class="bar primary" style="height:46%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:43%"></div><div class="bar primary" style="height:53%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:48%"></div><div class="bar primary" style="height:66%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:55%"></div><div class="bar primary" style="height:62%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:52%"></div><div class="bar primary" style="height:78%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:61%"></div><div class="bar primary" style="height:88%"></div></div>
                        </div>
                        <div class="chart-labels"><span>2077/78</span><span>2078/79</span><span>2079/80</span><span>2080/81</span><span>2081/82</span><span>2082/83</span></div>
                    </div>
                </article>
            </div>
        </section>

        <section class="content dashboard-view" id="students" data-dashboard="students">
            <div class="page-heading">
                <div>
                    <div class="eyebrow">People &amp; academics</div>
                    <h1>Student management</h1>
                    <p class="subtitle">Manage student records across Pokhara University.</p>
                </div>
                <button class="primary-button" id="open-modal" type="button">
                    <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                    Add student
                </button>
            </div>

            <div class="stats">
                <article class="stat-card">
                    <div class="stat-top"><div class="stat-label">Total students</div><div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg></div></div>
                    <div class="stat-value" id="total-count"><?= number_format($totalStudents) ?></div>
                    <div class="stat-foot"><span class="positive">↗ 8.2%</span> <span>from last academic year</span></div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><div class="stat-label">Active students</div><div class="stat-icon"><svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg></div></div>
                    <div class="stat-value" id="active-count"><?= number_format($activeStudents) ?></div>
                    <div class="stat-foot"><span>Currently enrolled</span></div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><div class="stat-label">Pending review</div><div class="stat-icon" style="background:#fff5e8;color:#bc812d"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div></div>
                    <div class="stat-value" id="pending-count"><?= number_format($pendingStudents) ?></div>
                    <div class="stat-foot"><span>Applications to review</span></div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><div class="stat-label">Departments</div><div class="stat-icon" style="background:#eef0f8;color:#6b72a6"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h.01M15 9h.01M9 13h.01M15 13h.01"/></svg></div></div>
                    <div class="stat-value"><?= $departments ?></div>
                    <div class="stat-foot"><span>Across 4 faculties</span></div>
                </article>
            </div>

            <div class="overview">
                <article class="panel">
                    <div class="panel-heading">
                        <div><div class="panel-title">Enrollment overview</div><div class="panel-note">Student intake by academic year</div></div>
                        <select class="select-small" id="enrollment-period" aria-label="Enrollment period"><option value="6">Last 6 years</option><option value="3">Last 3 years</option><option value="2">Last 2 years</option></select>
                    </div>
                    <div class="chart-wrap">
                        <div class="chart" aria-label="Enrollment trend bar chart">
                            <div class="bar-group"><div class="bar" style="height:34%"></div><div class="bar primary" style="height:46%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:43%"></div><div class="bar primary" style="height:53%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:48%"></div><div class="bar primary" style="height:66%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:55%"></div><div class="bar primary" style="height:62%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:52%"></div><div class="bar primary" style="height:78%"></div></div>
                            <div class="bar-group"><div class="bar" style="height:61%"></div><div class="bar primary" style="height:88%"></div></div>
                        </div>
                        <div class="chart-labels"><span>2077/78</span><span>2078/79</span><span>2079/80</span><span>2080/81</span><span>2081/82</span><span>2082/83</span></div>
                    </div>
                </article>
                <article class="panel department-panel" id="faculty-summary">
                    <div class="panel-heading">
                        <div><div class="panel-title">Students by faculty</div><div class="panel-note">Current distribution</div></div>
                        <a href="#departments" style="color:#287e68;font-size:10px;font-weight:700;text-decoration:none">View all</a>
                    </div>
                    <div class="department-list">
                        <div class="dept-row"><span class="dept-name">Management Studies</span><span class="dept-count">824</span><div class="progress"><span style="width:78%"></span></div></div>
                        <div class="dept-row"><span class="dept-name">Science &amp; Technology</span><span class="dept-count">692</span><div class="progress"><span style="width:66%"></span></div></div>
                        <div class="dept-row"><span class="dept-name">Engineering</span><span class="dept-count">518</span><div class="progress"><span style="width:50%"></span></div></div>
                        <div class="dept-row"><span class="dept-name">Health Sciences</span><span class="dept-count">452</span><div class="progress"><span style="width:43%"></span></div></div>
                    </div>
                </article>
            </div>

            <section class="panel table-panel">
                <div class="table-toolbar">
                    <div>
                        <div class="table-title">Student directory</div>
                        <div class="table-subtitle">A list of students enrolled at the university</div>
                    </div>
                    <div class="table-actions">
                        <label class="search-box">
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                            <input id="student-search" type="search" placeholder="Search students..." aria-label="Search students">
                        </label>
                        <select id="status-filter" class="filter-select" aria-label="Filter by status">
                            <option value="">All statuses</option>
                            <option value="Active">Active</option>
                            <option value="Pending">Pending</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <select id="faculty-filter" class="filter-select" aria-label="Filter by faculty">
                            <option value="">All faculties</option>
                            <option>Management</option>
                            <option>Science &amp; Technology</option>
                            <option>Engineering</option>
                            <option>Health Sciences</option>
                        </select>
                        <select id="program-filter" class="filter-select" aria-label="Filter by program">
                            <option value="">All programs</option>
                            <option>BBA</option>
                            <option>BSc CSIT</option>
                            <option>BE Civil</option>
                            <option>BPH</option>
                            <option>BCA</option>
                        </select>
                    </div>
                </div>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Student</th><th>Program</th><th>Faculty</th><th>Year</th><th>Status</th><th aria-label="Actions"></th></tr></thead>
                        <tbody id="student-rows">
                        <?php foreach ($students as $student): ?>
                            <tr data-id="<?= htmlspecialchars($student[0], ENT_QUOTES, 'UTF-8') ?>" data-faculty="<?= htmlspecialchars($student[3], ENT_QUOTES, 'UTF-8') ?>" data-program="<?= htmlspecialchars($student[2], ENT_QUOTES, 'UTF-8') ?>" data-status="<?= htmlspecialchars($student[5], ENT_QUOTES, 'UTF-8') ?>">
                                <td><div class="student-cell">
                                    <div class="student-avatar" style="background:<?= htmlspecialchars($student[7], ENT_QUOTES, 'UTF-8') ?>;color:#536a68"><?= htmlspecialchars($student[6], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div><div class="student-name"><?= htmlspecialchars($student[1], ENT_QUOTES, 'UTF-8') ?></div><div class="student-id"><?= htmlspecialchars($student[0], ENT_QUOTES, 'UTF-8') ?></div></div>
                                </div></td>
                                <td><?= htmlspecialchars($student[2], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student[3], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student[4], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="status status-<?= strtolower(htmlspecialchars($student[5], ENT_QUOTES, 'UTF-8')) ?>"><?= htmlspecialchars($student[5], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><button class="row-menu" type="button" aria-label="More actions">···</button></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="table-footer">
                    <span id="results-count">Showing <?= count($students) ?> demo records · <?= number_format($totalStudents) ?> students total</span>
                    <div class="pagination" id="pagination" aria-label="Pagination"></div>
                </div>
            </section>
        </section>

        <section class="content dashboard-view" id="departments" data-dashboard="departments">
            <div class="page-heading">
                <div><div class="eyebrow">Academic structure</div><h1>Faculties &amp; departments</h1><p class="subtitle">Explore enrollment by faculty and open a filtered student list.</p></div>
                <a class="primary-button" href="#students" style="text-decoration:none">All students</a>
            </div>
            <div class="dashboard-cards">
                <article class="info-card"><h3>Management</h3><div class="info-number">824</div><p>Management Studies · Business programs</p><button class="action-button" type="button" data-open-students data-faculty="Management">View students</button></article>
                <article class="info-card"><h3>Science &amp; Technology</h3><div class="info-number">692</div><p>Computing, information and applied sciences</p><button class="action-button" type="button" data-open-students data-faculty="Science &amp; Technology">View students</button></article>
                <article class="info-card"><h3>Engineering</h3><div class="info-number">518</div><p>Engineering and infrastructure programs</p><button class="action-button" type="button" data-open-students data-faculty="Engineering">View students</button></article>
                <article class="info-card"><h3>Health Sciences</h3><div class="info-number">452</div><p>Public health and clinical programs</p><button class="action-button" type="button" data-open-students data-faculty="Health Sciences">View students</button></article>
            </div>
            <article class="panel">
                <div class="panel-heading"><div><div class="panel-title">Faculty directory</div><div class="panel-note">Student totals shown are sample dashboard figures</div></div></div>
                <div class="table-scroll">
                    <table class="data-table"><thead><tr><th>Faculty</th><th>Departments</th><th>Students</th><th>Enrollment share</th><th>Action</th></tr></thead>
                        <tbody>
                            <tr><td>Management</td><td>2</td><td>824</td><td>33%</td><td><button class="action-button" type="button" data-open-students data-faculty="Management">Open roster</button></td></tr>
                            <tr><td>Science &amp; Technology</td><td>2</td><td>692</td><td>28%</td><td><button class="action-button" type="button" data-open-students data-faculty="Science &amp; Technology">Open roster</button></td></tr>
                            <tr><td>Engineering</td><td>2</td><td>518</td><td>21%</td><td><button class="action-button" type="button" data-open-students data-faculty="Engineering">Open roster</button></td></tr>
                            <tr><td>Health Sciences</td><td>2</td><td>452</td><td>18%</td><td><button class="action-button" type="button" data-open-students data-faculty="Health Sciences">Open roster</button></td></tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>

        <section class="content dashboard-view" id="programs" data-dashboard="programs">
            <div class="page-heading">
                <div><div class="eyebrow">Academic catalog</div><h1>Programs</h1><p class="subtitle">Browse available programs and open their student rosters.</p></div>
                <button class="primary-button" id="program-export" type="button">Export program list</button>
            </div>
            <article class="panel">
                <div class="table-toolbar"><div><div class="table-title">Program directory</div><div class="table-subtitle">Select a roster action to see matching student records</div></div>
                    <label class="search-box"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><input id="program-search" type="search" placeholder="Search programs..." aria-label="Search programs"></label>
                </div>
                <div class="table-scroll">
                    <table class="data-table"><thead><tr><th>Program</th><th>Faculty</th><th>Duration</th><th>Sample roster</th><th>Action</th></tr></thead>
                        <tbody id="program-rows">
                            <tr data-program-name="BBA" data-program-faculty="Management"><td>BBA</td><td>Management</td><td>4 years</td><td>2 students</td><td><button class="action-button" type="button" data-open-program="BBA">View roster</button></td></tr>
                            <tr data-program-name="BSc CSIT" data-program-faculty="Science &amp; Technology"><td>BSc CSIT</td><td>Science &amp; Technology</td><td>4 years</td><td>2 students</td><td><button class="action-button" type="button" data-open-program="BSc CSIT">View roster</button></td></tr>
                            <tr data-program-name="BE Civil" data-program-faculty="Engineering"><td>BE Civil</td><td>Engineering</td><td>4 years</td><td>2 students</td><td><button class="action-button" type="button" data-open-program="BE Civil">View roster</button></td></tr>
                            <tr data-program-name="BPH" data-program-faculty="Health Sciences"><td>BPH</td><td>Health Sciences</td><td>4 years</td><td>1 student</td><td><button class="action-button" type="button" data-open-program="BPH">View roster</button></td></tr>
                            <tr data-program-name="BCA" data-program-faculty="Science &amp; Technology"><td>BCA</td><td>Science &amp; Technology</td><td>4 years</td><td>Not in sample</td><td><button class="action-button" type="button" data-open-program="BCA">View roster</button></td></tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>

        <section class="content dashboard-view" id="reports" data-dashboard="reports">
            <div class="page-heading">
                <div><div class="eyebrow">Data &amp; insights</div><h1>Reports</h1><p class="subtitle">Create a downloadable CSV from the student records currently in this demo.</p></div>
            </div>
            <article class="panel">
                <div class="panel-heading"><div><div class="panel-title">Student register export</div><div class="panel-note">Choose a status to export all or a filtered sample roster.</div></div></div>
                <div class="report-controls">
                    <div class="field"><label for="report-status">Student status</label><select id="report-status"><option value="">All statuses</option><option>Active</option><option>Pending</option><option>Inactive</option></select></div>
                    <button class="primary-button" id="download-report" type="button">Download CSV</button>
                </div>
                <div class="report-note">The export includes student ID, name, program, faculty, year, and current status. This prototype uses sample records stored in the page.</div>
            </article>
            <div class="dashboard-cards" style="margin-top:16px">
                <article class="info-card"><h3>Student data</h3><div class="info-number">CSV</div><p>Download a spreadsheet-compatible roster.</p><button class="action-button" type="button" data-export-report>Export all students</button></article>
                <article class="info-card"><h3>Enrollment queue</h3><div class="info-number" id="report-pending-count"><?= number_format($pendingStudents) ?></div><p>Pending records awaiting review.</p><a class="action-link" href="#enrollment">Review applications</a></article>
                <article class="info-card"><h3>Academic year</h3><div class="info-number">2082/83</div><p>Current dashboard reporting period.</p><button class="action-button" type="button" id="report-summary">Download summary</button></article>
            </div>
        </section>

        <section class="content dashboard-view" id="enrollment" data-dashboard="enrollment">
            <div class="page-heading">
                <div><div class="eyebrow">Admissions</div><h1>Enrollment review</h1><p class="subtitle">Approve applications to activate students, or decline them.</p></div>
                <span class="status status-pending"><span id="queue-count"><?= count(array_filter($students, function ($student) { return $student[5] === 'Pending'; })) ?></span>&nbsp; awaiting review</span>
            </div>
            <article class="panel table-panel">
                <div class="table-toolbar"><div><div class="table-title">Pending applications</div><div class="table-subtitle">Approving or declining updates the student directory. This prototype lists sample applications only.</div></div></div>
                <div class="table-scroll">
                    <table class="data-table"><thead><tr><th>Student</th><th>Program</th><th>Faculty</th><th>Year</th><th>Decision</th></tr></thead>
                        <tbody id="enrollment-rows">
                        <?php foreach ($students as $student): ?>
                            <?php if ($student[5] === 'Pending'): ?>
                            <tr data-queue-id="<?= htmlspecialchars($student[0], ENT_QUOTES, 'UTF-8') ?>"><td><div class="student-name"><?= htmlspecialchars($student[1], ENT_QUOTES, 'UTF-8') ?></div><div class="student-id"><?= htmlspecialchars($student[0], ENT_QUOTES, 'UTF-8') ?></div></td><td><?= htmlspecialchars($student[2], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student[3], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student[4], ENT_QUOTES, 'UTF-8') ?></td><td><div class="table-actions-cell"><button class="action-button" type="button" data-decision="approve">Approve</button><button class="action-button danger" type="button" data-decision="decline">Decline</button></div></td></tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>

        <section class="content dashboard-view" id="settings" data-dashboard="settings">
            <div class="page-heading">
                <div><div class="eyebrow">Workspace preferences</div><h1>Settings</h1><p class="subtitle">Manage local dashboard preferences for this browser.</p></div>
            </div>
            <article class="panel" style="max-width:720px">
                <div class="panel-heading"><div><div class="panel-title">Preferences</div><div class="panel-note">These prototype settings are saved in this browser only.</div></div></div>
                <form class="settings-form" id="settings-form">
                    <label class="setting-row"><div><strong>Enrollment notifications</strong><span>Show a notification when opening the pending application queue.</span></div><input type="checkbox" id="setting-notifications" checked></label>
                    <label class="setting-row"><div><strong>Academic session</strong><span>Session displayed in the dashboard header.</span></div><select class="select-small" id="setting-session"><option>2082/83</option><option>2081/82</option><option>2080/81</option></select></label>
                    <div><button class="primary-button" type="submit">Save preferences</button><span id="settings-message" style="margin-left:10px;color:#378462;font-size:11px" role="status"></span></div>
                </form>
            </article>
        </section>
    </main>
</div>

<div class="modal-backdrop" id="student-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <form class="modal" id="student-form">
        <div class="modal-header">
            <div><h2 id="modal-title">Add a student</h2><p>Enter the new student's enrollment details.</p></div>
            <button class="close-button" id="close-modal" type="button" aria-label="Close dialog">×</button>
        </div>
        <div class="form-grid">
            <div class="field full"><label for="full-name">Full name</label><input id="full-name" name="name" required placeholder="e.g. Anisha Sharma"></div>
            <div class="field"><label for="student-id">Student ID</label><input id="student-id" name="id" required placeholder="e.g. PU-2082-0150"></div>
            <div class="field"><label for="program">Program</label><select id="program" name="program" required><option value="">Select program</option><option>BBA</option><option>BSc CSIT</option><option>BE Civil</option><option>BPH</option><option>BCA</option><option>Other</option></select></div>
            <div class="field"><label for="faculty">Faculty</label><select id="faculty" name="faculty" required><option value="">Select faculty</option><option>Management</option><option>Science &amp; Technology</option><option>Engineering</option><option>Health Sciences</option></select></div>
            <div class="field"><label for="year">Year</label><select id="year" name="year" required><option value="">Select year</option><option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option></select></div>
        </div>
        <div class="modal-footer">
            <button class="secondary-button" id="cancel-modal" type="button">Cancel</button>
            <button class="primary-button" type="submit">Add student</button>
        </div>
    </form>
</div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script>
    (function () {
        const modal = document.getElementById("student-modal");
        const form = document.getElementById("student-form");
        const rows = document.getElementById("student-rows");
        const search = document.getElementById("student-search");
        const filter = document.getElementById("status-filter");
        const facultyFilter = document.getElementById("faculty-filter");
        const programFilter = document.getElementById("program-filter");
        const totalCount = document.getElementById("total-count");
        const activeCountElement = document.getElementById("active-count");
        const pendingCountElement = document.getElementById("pending-count");
        const resultsCount = document.getElementById("results-count");
        const currentTotal = <?= $totalStudents ?>;
        const pageSize = 5;
        let addedCount = 0;
        let activeCount = <?= $activeStudents ?>;
        let pendingCount = <?= $pendingStudents ?>;
        let currentPage = 1;
        let toastTimer;

        function showToast(message) {
            const toast = document.getElementById("toast");
            toast.textContent = message;
            toast.classList.add("visible");
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(function () { toast.classList.remove("visible"); }, 2800);
        }

        function setDashboard(name) {
            const view = document.querySelector('[data-dashboard="' + name + '"]');
            const target = view ? name : "overview";
            document.querySelectorAll(".dashboard-view").forEach(function (item) {
                const active = item.dataset.dashboard === target;
                item.classList.toggle("active", active);
                item.setAttribute("aria-hidden", active ? "false" : "true");
            });
            document.querySelectorAll(".nav-link").forEach(function (link) {
                const active = link.getAttribute("href") === "#" + target;
                link.classList.toggle("active", active);
                if (active) link.setAttribute("aria-current", "page");
                else link.removeAttribute("aria-current");
            });
            document.getElementById("breadcrumb-current").textContent =
                document.querySelector('.nav-link[href="#' + target + '"] span:not(.nav-count)').textContent;
            if (target === "enrollment" && document.getElementById("setting-notifications").checked && pendingCount > 0) {
                showToast(pendingCount.toLocaleString() + " applications are awaiting review.");
            }
        }

        function navigateToStudents(faculty, program) {
            search.value = "";
            filter.value = "";
            facultyFilter.value = faculty || "";
            programFilter.value = program || "";
            currentPage = 1;
            if (window.location.hash === "#students") setDashboard("students");
            else window.location.hash = "students";
            filterRows();
        }

        function updateTotals() {
            const total = currentTotal + addedCount;
            totalCount.textContent = total.toLocaleString();
            document.getElementById("overview-total").textContent = total.toLocaleString();
            activeCountElement.textContent = activeCount.toLocaleString();
            document.getElementById("overview-active").textContent = activeCount.toLocaleString();
            pendingCountElement.textContent = pendingCount.toLocaleString();
            document.getElementById("overview-pending").textContent = pendingCount.toLocaleString();
            document.getElementById("queue-count").textContent = pendingCount.toLocaleString();
            document.getElementById("report-pending-count").textContent = pendingCount.toLocaleString();
            document.querySelector(".nav-count").textContent = total >= 1000
                ? (total / 1000).toFixed(1) + "k"
                : total.toLocaleString();
        }

        function renderPagination(matchingRows) {
            const pagination = document.getElementById("pagination");
            const pageCount = Math.max(1, Math.ceil(matchingRows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            pagination.replaceChildren();

            function addPageButton(label, page, disabled, current, ariaLabel) {
                const button = document.createElement("button");
                button.className = "page-button" + (current ? " current" : "");
                button.type = "button";
                button.textContent = label;
                button.disabled = disabled;
                if (ariaLabel) button.setAttribute("aria-label", ariaLabel);
                if (current) button.setAttribute("aria-current", "page");
                button.addEventListener("click", function () {
                    currentPage = page;
                    filterRows();
                });
                pagination.append(button);
            }

            addPageButton("‹", Math.max(1, currentPage - 1), currentPage === 1, false, "Previous page");
            for (let page = 1; page <= pageCount; page++) {
                addPageButton(String(page), page, false, page === currentPage);
            }
            addPageButton("›", Math.min(pageCount, currentPage + 1), currentPage === pageCount, false, "Next page");
        }

        function setChartPeriod(yearCount) {
            document.querySelectorAll(".chart").forEach(function (chart) {
                const groups = Array.from(chart.querySelectorAll(".bar-group"));
                const labels = Array.from(chart.parentElement.querySelectorAll(".chart-labels span"));
                const firstVisible = Math.max(0, groups.length - yearCount);
                groups.forEach(function (group, index) { group.hidden = index < firstVisible; });
                labels.forEach(function (label, index) { label.hidden = index < firstVisible; });
            });
        }

        function setModal(open) {
            modal.classList.toggle("open", open);
            if (open) document.getElementById("full-name").focus();
        }
        function filterRows() {
            const query = search.value.trim().toLowerCase();
            const status = filter.value;
            const allRows = Array.from(rows.querySelectorAll("tr[data-id]"));
            const matchingRows = allRows.filter(function (row) {
                const matches = row.textContent.toLowerCase().includes(query)
                    && (!status || row.dataset.status === status)
                    && (!facultyFilter.value || row.dataset.faculty === facultyFilter.value)
                    && (!programFilter.value || row.dataset.program === programFilter.value);
                return matches;
            });
            currentPage = Math.min(currentPage, Math.max(1, Math.ceil(matchingRows.length / pageSize)));
            const startIndex = (currentPage - 1) * pageSize;
            const pageRows = new Set(matchingRows.slice(startIndex, startIndex + pageSize));
            allRows.forEach(function (row) { row.hidden = !pageRows.has(row); });
            let emptyRow = document.getElementById("empty-table-row");
            if (matchingRows.length === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement("tr");
                    emptyRow.id = "empty-table-row";
                    emptyRow.innerHTML = '<td class="empty-row" colspan="6">No students match these filters.</td>';
                    rows.append(emptyRow);
                }
                emptyRow.hidden = false;
            } else if (emptyRow) {
                emptyRow.hidden = true;
            }
            const first = matchingRows.length ? startIndex + 1 : 0;
            const last = Math.min(startIndex + pageSize, matchingRows.length);
            resultsCount.textContent = "Showing " + first + "–" + last + " of " + matchingRows.length
                + " demo records · " + (currentTotal + addedCount).toLocaleString() + " students total";
            renderPagination(matchingRows);
        }

        function setStudentStatus(studentId, newStatus) {
            const row = Array.from(rows.querySelectorAll("tr[data-id]")).find(function (item) {
                return item.dataset.id === studentId;
            });
            if (!row) return false;
            const oldStatus = row.dataset.status;
            if (oldStatus === newStatus) return true;
            if (oldStatus === "Active") activeCount--;
            if (oldStatus === "Pending") pendingCount--;
            if (newStatus === "Active") activeCount++;
            if (newStatus === "Pending") pendingCount++;
            row.dataset.status = newStatus;
            const badge = row.querySelector(".status");
            badge.className = "status status-" + newStatus.toLowerCase();
            badge.textContent = newStatus;
            updateTotals();
            filterRows();
            return true;
        }

        function csvValue(value) {
            return '"' + String(value).replace(/"/g, '""') + '"';
        }

        function downloadFile(filename, content, mimeType) {
            const blob = new Blob([content], { type: mimeType });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.href = url;
            link.download = filename;
            document.body.append(link);
            link.click();
            link.remove();
            window.setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
        }

        function exportStudents(statusFilter) {
            const headers = ["Student ID", "Student name", "Program", "Faculty", "Year", "Status"];
            const dataRows = Array.from(rows.querySelectorAll("tr[data-id]")).filter(function (row) {
                return !statusFilter || row.dataset.status === statusFilter;
            }).map(function (row) {
                return [
                    row.dataset.id,
                    row.querySelector(".student-name").textContent,
                    row.cells[1].textContent.trim(),
                    row.cells[2].textContent.trim(),
                    row.cells[3].textContent.trim(),
                    row.dataset.status
                ];
            });
            if (dataRows.length === 0) {
                showToast("There are no demo records for that status.");
                return;
            }
            const csv = [headers, ...dataRows].map(function (record) {
                return record.map(csvValue).join(",");
            }).join("\r\n");
            downloadFile("pokhara-university-students.csv", "\uFEFF" + csv, "text/csv;charset=utf-8");
            showToast(dataRows.length + " demo student records exported.");
        }

        document.getElementById("open-modal").addEventListener("click", function () { setModal(true); });
        document.getElementById("close-modal").addEventListener("click", function () { setModal(false); });
        document.getElementById("cancel-modal").addEventListener("click", function () { setModal(false); });
        modal.addEventListener("click", function (event) {
            if (event.target === modal) setModal(false);
        });
        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && modal.classList.contains("open")) setModal(false);
        });
        search.addEventListener("input", function () {
            currentPage = 1;
            filterRows();
        });
        [filter, facultyFilter, programFilter].forEach(function (control) {
            control.addEventListener("change", function () {
                currentPage = 1;
                filterRows();
            });
        });
        document.getElementById("student-id").addEventListener("input", function () {
            this.setCustomValidity("");
        });

        window.addEventListener("hashchange", function () {
            setDashboard(window.location.hash.slice(1) || "overview");
        });
        document.querySelectorAll(".nav-link, .dashboard-view a[href^='#']").forEach(function (link) {
            link.addEventListener("click", function () {
                const destination = this.getAttribute("href").slice(1);
                if (document.querySelector('[data-dashboard="' + destination + '"]')) {
                    window.setTimeout(function () { setDashboard(destination); }, 0);
                }
            });
        });
        setDashboard(window.location.hash.slice(1) || "overview");
        filterRows();

        document.querySelectorAll("[data-open-students]").forEach(function (button) {
            button.addEventListener("click", function () {
                navigateToStudents(this.dataset.faculty || "", "");
            });
        });
        document.querySelectorAll("[data-open-program]").forEach(function (button) {
            button.addEventListener("click", function () {
                navigateToStudents("", this.dataset.openProgram);
            });
        });
        document.getElementById("program-search").addEventListener("input", function () {
            const query = this.value.trim().toLowerCase();
            document.querySelectorAll("#program-rows tr").forEach(function (row) {
                row.hidden = !row.textContent.toLowerCase().includes(query);
            });
        });
        document.getElementById("program-export").addEventListener("click", function () {
            const records = Array.from(document.querySelectorAll("#program-rows tr:not([hidden])")).map(function (row) {
                return Array.from(row.cells).slice(0, 4).map(function (cell) { return cell.textContent.trim(); });
            });
            const csv = [["Program", "Faculty", "Duration", "Sample roster"], ...records]
                .map(function (record) { return record.map(csvValue).join(","); }).join("\r\n");
            downloadFile("pokhara-university-programs.csv", "\uFEFF" + csv, "text/csv;charset=utf-8");
            showToast(records.length + " programs exported.");
        });
        const chartPeriod = document.getElementById("enrollment-period");
        chartPeriod.addEventListener("change", function () {
            setChartPeriod(Number(chartPeriod.value));
        });
        setChartPeriod(Number(chartPeriod.value));
        document.getElementById("download-report").addEventListener("click", function () {
            exportStudents(document.getElementById("report-status").value);
        });
        document.querySelectorAll("[data-export-report]").forEach(function (button) {
            button.addEventListener("click", function () { exportStudents(""); });
        });
        document.getElementById("report-summary").addEventListener("click", function () {
            const summary = [
                ["Pokhara University student summary", "Academic session " + sessionSetting.value],
                ["Total students", currentTotal + addedCount],
                ["Active students", activeCount],
                ["Pending review", pendingCount],
                ["Sample records included", rows.querySelectorAll("tr[data-id]").length]
            ].map(function (record) { return record.map(csvValue).join(","); }).join("\r\n");
            downloadFile("pokhara-university-summary.csv", "\uFEFF" + summary, "text/csv;charset=utf-8");
            showToast("Summary report downloaded.");
        });
        document.getElementById("enrollment-rows").addEventListener("click", function (event) {
            const button = event.target.closest("[data-decision]");
            if (!button) return;
            const queueRow = button.closest("tr[data-queue-id]");
            const newStatus = button.dataset.decision === "approve" ? "Active" : "Inactive";
            if (setStudentStatus(queueRow.dataset.queueId, newStatus)) {
                queueRow.remove();
                if (document.getElementById("enrollment-rows").querySelectorAll("tr").length === 0) {
                    const emptyQueue = document.createElement("tr");
                    emptyQueue.innerHTML = '<td class="empty-row" colspan="5">No sample applications remain in this queue.</td>';
                    document.getElementById("enrollment-rows").append(emptyQueue);
                }
                showToast(newStatus === "Active" ? "Application approved and student activated." : "Application declined.");
            } else {
                showToast("Could not find that student record.");
            }
        });
        document.getElementById("student-rows").addEventListener("click", function (event) {
            const button = event.target.closest(".row-menu");
            if (!button) return;
            const row = button.closest("tr[data-id]");
            showToast(row.querySelector(".student-name").textContent + " · " + row.dataset.id + " · " + row.dataset.status);
        });
        document.getElementById("notifications-button").addEventListener("click", function () {
            if (window.location.hash === "#enrollment") setDashboard("enrollment");
            else window.location.hash = "enrollment";
        });

        const settingsForm = document.getElementById("settings-form");
        const notificationsSetting = document.getElementById("setting-notifications");
        const sessionSetting = document.getElementById("setting-session");
        try {
            const savedSettings = JSON.parse(window.localStorage.getItem("pu-dashboard-settings") || "{}");
            if (typeof savedSettings.notifications === "boolean") notificationsSetting.checked = savedSettings.notifications;
            if (["2082/83", "2081/82", "2080/81"].includes(savedSettings.session)) sessionSetting.value = savedSettings.session;
        } catch (error) {
            showToast("Saved preferences could not be read in this browser.");
        }
        document.querySelector(".session-tag").textContent = "Academic Session " + sessionSetting.value;
        document.getElementById("overview-session").textContent = sessionSetting.value;
        settingsForm.addEventListener("submit", function (event) {
            event.preventDefault();
            try {
                window.localStorage.setItem("pu-dashboard-settings", JSON.stringify({
                    notifications: notificationsSetting.checked,
                    session: sessionSetting.value
                }));
                document.querySelector(".session-tag").textContent = "Academic Session " + sessionSetting.value;
                document.getElementById("overview-session").textContent = sessionSetting.value;
                document.getElementById("settings-message").textContent = "Preferences saved.";
            } catch (error) {
                document.getElementById("settings-message").textContent = "Could not save preferences in this browser.";
            }
        });

        form.addEventListener("submit", function (event) {
            event.preventDefault();
            if (!form.reportValidity()) return;
            const data = new FormData(form);
            const name = data.get("name").trim();
            const id = data.get("id").trim();
            if (Array.from(rows.querySelectorAll(".student-id")).some(function (cell) {
                return cell.textContent.toLowerCase() === id.toLowerCase();
            })) {
                document.getElementById("student-id").setCustomValidity("This student ID already exists.");
                document.getElementById("student-id").reportValidity();
                return;
            }
            document.getElementById("student-id").setCustomValidity("");
            const faculty = data.get("faculty");
            const program = data.get("program");
            const initials = name.split(/\s+/).slice(0, 2).map(function (part) { return part.charAt(0); }).join("").toUpperCase();
            const row = document.createElement("tr");
            row.dataset.id = id;
            row.dataset.faculty = faculty;
            row.dataset.program = program;
            row.dataset.status = "Active";
            const firstCell = document.createElement("td");
            const studentCell = document.createElement("div");
            studentCell.className = "student-cell";
            const avatar = document.createElement("div");
            avatar.className = "student-avatar";
            avatar.style.background = "#e7f3ef";
            avatar.style.color = "#536a68";
            avatar.textContent = initials;
            const identity = document.createElement("div");
            const studentName = document.createElement("div");
            studentName.className = "student-name";
            studentName.textContent = name;
            const studentId = document.createElement("div");
            studentId.className = "student-id";
            studentId.textContent = id;
            identity.append(studentName, studentId);
            studentCell.append(avatar, identity);
            firstCell.append(studentCell);
            row.append(firstCell);
            [program, faculty, data.get("year")].forEach(function (value) {
                const cell = document.createElement("td");
                cell.textContent = value;
                row.append(cell);
            });
            const statusCell = document.createElement("td");
            const statusBadge = document.createElement("span");
            statusBadge.className = "status status-active";
            statusBadge.textContent = "Active";
            statusCell.append(statusBadge);
            row.append(statusCell);
            const actionCell = document.createElement("td");
            const actionButton = document.createElement("button");
            actionButton.className = "row-menu";
            actionButton.type = "button";
            actionButton.setAttribute("aria-label", "More actions");
            actionButton.textContent = "···";
            actionCell.append(actionButton);
            row.append(actionCell);
            rows.prepend(row);
            addedCount++;
            activeCount++;
            updateTotals();
            form.reset();
            setModal(false);
            currentPage = 1;
            filterRows();
            showToast("Student added to the demo directory.");
        });
    }());
</script>
</body>
</html>
