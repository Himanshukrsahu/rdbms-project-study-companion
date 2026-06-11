<?php require_once __DIR__ . '/auth_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lucifer Coaching – Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<style>
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
:root {
  --bg:      #080808;
  --surface: #0f0b0b;
  --card:    #130f0f;
  --card2:   #161010;
  --red:     #b01020;
  --red-h:   #d01428;
  --gold:    #c9a84c;
  --gold-l:  #e8c870;
  --text:    #f0e4cc;
  --muted:   #6a5a4a;
  --border:  #241414;
  --green:   #4caf6e;
  --purple:  #7c6acd;
  --blue:    #4a90d9;
  --sw: 220px;
}
html,body { height:100%; background:var(--bg); font-family:'Raleway',sans-serif; color:var(--text); overflow:hidden; }

/* ── App shell ── */
.app { display:flex; height:100vh; }

/* ════════════════════════════════
   SIDEBAR
════════════════════════════════ */
.sidebar {
  width:var(--sw); flex-shrink:0;
  background:var(--surface);
  border-right:1px solid var(--border);
  display:flex; flex-direction:column;
  animation:sideIn .5s ease;
}
@keyframes sideIn { from{transform:translateX(-24px);opacity:0} to{transform:translateX(0);opacity:1} }

.sb-logo {
  padding:22px 18px 16px;
  border-bottom:1px solid var(--border);
}
.sb-flame { font-size:26px; margin-bottom:4px; filter:drop-shadow(0 0 10px rgba(176,16,32,.6)); }
.sb-name  { font-family:'Cinzel',serif; font-size:14px; font-weight:700; color:var(--gold); letter-spacing:1.5px; text-transform:uppercase; }
.sb-sub   { font-size:9px; color:var(--muted); letter-spacing:3px; text-transform:uppercase; margin-top:2px; }

.sb-nav { flex:1; padding:12px 8px; overflow-y:auto; }
.sb-nav::-webkit-scrollbar { width:2px; }
.sb-section { font-size:9px; color:var(--muted); text-transform:uppercase; letter-spacing:2px; padding:10px 10px 4px; }

.nav-item {
  display:flex; align-items:center; gap:10px;
  padding:10px 10px; border-radius:9px;
  cursor:pointer; margin-bottom:2px;
  font-size:12px; color:var(--muted);
  transition:all .15s; text-decoration:none;
  position:relative;
}
.nav-item:hover { background:#1e1010; color:var(--text); }
.nav-item.active {
  background:linear-gradient(90deg,#2e0c0c,#1a0808);
  color:var(--text); border-left:2px solid var(--red);
}
.nav-icon { width:16px; height:16px; flex-shrink:0; opacity:.6; }
.nav-item.active .nav-icon { opacity:1; }
.nav-badge { margin-left:auto; background:var(--red); color:#fff; font-size:9px; padding:1px 6px; border-radius:10px; }
.nav-item.active .nav-badge { background:#5a0010; }

.sb-user {
  padding:14px; border-top:1px solid var(--border);
  display:flex; align-items:center; gap:10px;
}
.u-av {
  width:32px; height:32px; border-radius:50%;
  background:linear-gradient(135deg,var(--red),#700010);
  display:flex; align-items:center; justify-content:center;
  font-size:11px; font-weight:600; color:#fff; flex-shrink:0;
}
.u-nm  { font-size:12px; font-weight:500; color:var(--text); }
.u-rl  { font-size:9px; color:var(--muted); }
.sb-logout {
  margin-left:auto; background:none; border:none;
  color:var(--muted); cursor:pointer; padding:4px;
  transition:color .2s;
}
.sb-logout:hover { color:var(--red); }

/* ════════════════════════════════
   MAIN CONTENT
════════════════════════════════ */
.main { flex:1; overflow-y:auto; display:flex; flex-direction:column; }
.main::-webkit-scrollbar { width:4px; }
.main::-webkit-scrollbar-thumb { background:var(--border); }

/* Top header bar */
.topbar {
  background:var(--surface);
  border-bottom:1px solid var(--border);
  padding:0 28px;
  height:60px;
  display:flex; align-items:center; justify-content:space-between;
  flex-shrink:0;
  animation:fadeDown .5s ease .1s both;
}
@keyframes fadeDown { from{opacity:0;transform:translateY(-12px)} to{opacity:1;transform:translateY(0)} }
/* .tb-left{} */
.tb-greeting { font-family:'Cinzel',serif; font-size:16px; font-weight:600; color:var(--text); }
.tb-greeting span { color:var(--gold); }
.tb-date { font-size:11px; color:var(--muted); margin-top:2px; }
.tb-right { display:flex; align-items:center; gap:10px; }
.tb-btn {
  padding:7px 16px; border-radius:8px;
  font-family:'Raleway',sans-serif; font-size:11px; font-weight:600;
  text-transform:uppercase; letter-spacing:.5px; cursor:pointer;
  border:1px solid var(--border); transition:all .2s;
}
.tb-btn.ghost { background:none; color:var(--muted); }
.tb-btn.ghost:hover { border-color:var(--red); color:var(--text); }
.tb-btn.primary { background:var(--red); color:#fff; border-color:var(--red); }
.tb-btn.primary:hover { background:var(--red-h); }
.notif-btn {
  width:34px; height:34px; border-radius:8px;
  background:none; border:1px solid var(--border);
  color:var(--muted); cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  position:relative; transition:all .2s;
}
.notif-btn:hover { border-color:var(--red); color:var(--text); }
.notif-dot {
  position:absolute; top:6px; right:6px;
  width:6px; height:6px; border-radius:50%; background:var(--red);
}

/* Content wrapper */
.content { padding:24px 28px; flex:1; }

/* ── Streak banner ── */
.streak-bar {
  background:linear-gradient(90deg,#1a0808,#110606);
  border:1px solid var(--border);
  border-left:3px solid var(--gold);
  border-radius:10px; padding:12px 18px;
  display:flex; align-items:center; gap:14px;
  margin-bottom:20px;
  animation:fadeUp .5s ease .2s both;
}
@keyframes fadeUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
.streak-fire { font-size:22px; }
.streak-text { flex:1; }
.streak-title { font-size:13px; font-weight:600; color:var(--gold); }
.streak-sub   { font-size:11px; color:var(--muted); margin-top:1px; }
.streak-days  { display:flex; gap:5px; }
.s-day {
  width:26px; height:26px; border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  font-size:9px; font-weight:600;
}

/* ── Stats grid ── */
.stats-grid {
  display:grid; grid-template-columns:repeat(4,1fr);
  gap:12px; margin-bottom:20px;
  animation:fadeUp .5s ease .25s both;
}
.stat-card {
  background:var(--card);
  border:1px solid var(--border);
  border-radius:12px; padding:16px;
  position:relative; overflow:hidden;
  transition:border-color .2s;
}
.stat-card:hover { border-color:#3a1818; }
.stat-accent { width:32px; height:3px; border-radius:2px; margin-bottom:10px; }
.stat-label { font-size:10px; color:var(--muted); text-transform:uppercase; letter-spacing:.8px; margin-bottom:6px; }
.stat-val   { font-size:26px; font-weight:500; color:var(--text); line-height:1; font-family:'Cinzel',serif; }
.stat-change { font-size:10px; margin-top:5px; display:flex; align-items:center; gap:4px; }
.stat-change.up   { color:var(--green); }
.stat-change.down { color:var(--red-h); }
.stat-bg-icon {
  position:absolute; right:-6px; bottom:-8px;
  font-size:48px; opacity:.06; pointer-events:none;
}

/* ── Main grid ── */
.main-grid {
  display:grid; grid-template-columns:1.5fr 1fr;
  gap:16px; margin-bottom:16px;
  animation:fadeUp .5s ease .3s both;
}
.card {
  background:var(--card);
  border:1px solid var(--border);
  border-radius:12px; padding:18px;
}
.card-title {
  font-family:'Cinzel',serif;
  font-size:11px; font-weight:600;
  color:var(--gold); text-transform:uppercase;
  letter-spacing:1px; margin-bottom:14px;
  display:flex; align-items:center; justify-content:space-between;
}
.card-link { font-size:10px; color:var(--muted); text-decoration:none; font-family:'Raleway',sans-serif; font-weight:400; }
.card-link:hover { color:var(--red); }

/* Subject progress */
.subj-row { margin-bottom:12px; }
.subj-top { display:flex; justify-content:space-between; margin-bottom:5px; }
.subj-name { font-size:12px; color:var(--text); }
.subj-pct  { font-size:12px; color:var(--muted); }
.bar-bg { background:#1e1010; border-radius:4px; height:6px; }
.bar-fill { height:6px; border-radius:4px; transition:width .8s ease; }

/* ── Bottom grid ── */
.bottom-grid {
  display:grid; grid-template-columns:1fr 1fr 1fr;
  gap:16px;
  animation:fadeUp .5s ease .35s both;
}

/* Tasks */
.task-item {
  display:flex; align-items:center; gap:9px;
  padding:8px 0; border-bottom:1px solid var(--border);
}
.task-item:last-child { border-bottom:none; }
.task-check {
  width:16px; height:16px; border-radius:4px;
  border:1px solid var(--border); flex-shrink:0;
  cursor:pointer; display:flex; align-items:center; justify-content:center;
  transition:all .15s;
}
.task-check.done { background:var(--green); border-color:var(--green); }
.task-name { font-size:12px; color:var(--text); flex:1; }
.task-name.done { text-decoration:line-through; color:var(--muted); }
.task-tag {
  font-size:9px; padding:2px 8px; border-radius:8px; font-weight:600;
}

/* Pomodoro */
.pomo-wrap { text-align:center; }
.pomo-ring {
  width:100px; height:100px;
  border-radius:50%;
  border:4px solid var(--border);
  border-top-color:var(--red);
  margin:0 auto 10px;
  position:relative;
  transition:border-top-color .3s;
}
.pomo-ring.running { animation:spin 2s linear infinite; }
@keyframes spin { to{transform:rotate(360deg)} }
.pomo-time {
  position:absolute; top:50%; left:50%;
  transform:translate(-50%,-50%);
  font-family:'Cinzel',serif; font-size:20px; font-weight:600;
  color:var(--text);
  /* counter-rotate so text stays upright */
  animation:none;
}
.pomo-ring.running .pomo-time { animation:counter-spin 2s linear infinite; }
@keyframes counter-spin { to{transform:translate(-50%,-50%) rotate(-360deg)} }
.pomo-status { font-size:11px; color:var(--muted); margin-bottom:10px; }
.pomo-btns { display:flex; gap:8px; justify-content:center; }
.pomo-btn {
  padding:7px 18px; border-radius:20px;
  font-family:'Raleway',sans-serif; font-size:11px; font-weight:600;
  cursor:pointer; border:none; text-transform:uppercase; letter-spacing:.5px;
  transition:all .2s;
}
.pomo-btn.start { background:var(--red); color:#fff; }
.pomo-btn.start:hover { background:var(--red-h); }
.pomo-btn.reset { background:#1e1010; color:var(--muted); border:1px solid var(--border); }
.pomo-streak { display:flex; gap:5px; justify-content:center; margin-top:12px; }
.ps-dot { width:22px; height:22px; border-radius:50%; font-size:9px; display:flex; align-items:center; justify-content:center; font-weight:600; }

/* Recent activity */
.act-item {
  display:flex; align-items:flex-start; gap:10px;
  padding:8px 0; border-bottom:1px solid var(--border);
}
.act-item:last-child { border-bottom:none; }
.act-icon {
  width:28px; height:28px; border-radius:7px;
  display:flex; align-items:center; justify-content:center;
  font-size:13px; flex-shrink:0;
}
.act-text { flex:1; }
.act-title { font-size:12px; color:var(--text); line-height:1.3; }
.act-time  { font-size:10px; color:var(--muted); margin-top:2px; }

/* ── Chart ── */
.chart-wrap { position:relative; height:160px; }

/* ── Quick actions ── */
.qa-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:16px; animation:fadeUp .5s ease .4s both; }
.qa-btn {
  background:var(--card); border:1px solid var(--border);
  border-radius:10px; padding:12px 14px;
  display:flex; align-items:center; gap:10px;
  cursor:pointer; text-decoration:none;
  transition:border-color .2s, background .2s;
}
.qa-btn:hover { border-color:var(--red); background:var(--card2); }
.qa-icon { font-size:20px; }
.qa-label { font-size:12px; font-weight:500; color:var(--text); }
.qa-sub   { font-size:10px; color:var(--muted); margin-top:1px; }

/* ── Toast ── */
.toast {
  position:fixed; bottom:20px; right:20px; z-index:999;
  background:var(--card); border:1px solid var(--border);
  border-left:3px solid var(--red);
  padding:11px 18px; border-radius:9px;
  font-size:12px; color:var(--text);
  transform:translateY(60px); opacity:0; transition:all .3s;
}
.toast.show { transform:translateY(0); opacity:1; }
.toast.ok   { border-left-color:var(--green); }
</style>
</head>
<body>
<div class="app">

  <!-- ════ SIDEBAR ════ -->
  <div class="sidebar">
    <div class="sb-logo">
      <div class="sb-flame">🔥</div>
      <div class="sb-name">Lucifer Coaching</div>
      <div class="sb-sub">Study Companion</div>
    </div>

    <div class="sb-nav">
      <div class="sb-section">Main</div>

      <a href="dashboard.html" class="nav-item active">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="#b01020" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        Dashboard
      </a>
      <a href="notes.html" class="nav-item">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Notes
      </a>
      <a href="flashcards.html" class="nav-item">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        Flashcards
      </a>
      <a href="quiz.html" class="nav-item">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Quizzes
        <span class="nav-badge">2</span>
      </a>

      <div class="sb-section">Study</div>

      <a href="planner.html" class="nav-item">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        Planner
      </a>
      <a href="progress.html" class="nav-item">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        Progress
      </a>
      <a href="groups.html" class="nav-item">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Study Groups
      </a>
      <a href="resources.html" class="nav-item">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        Resources
      </a>

      <div class="sb-section">Account</div>
      <a href="profile.html" class="nav-item">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Profile
      </a>
      <a href="settings.html" class="nav-item">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
        Settings
      </a>
    </div>

    <div class="sb-user">
      <div class="u-av" id="userAvatar">LK</div>
      <div>
        <div class="u-nm" id="userName">Lucifer K.</div>
        <div class="u-rl" id="userRole">Pro Student</div>
      </div>
      <button class="sb-logout" onclick="logout()" title="Logout">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      </button>
    </div>
  </div>

  <!-- ════ MAIN ════ -->
  <div class="main">

    <!-- Topbar -->
    <div class="topbar">
      <div class="tb-left">
        <div class="tb-greeting">Good <span id="timeOfDay">evening</span>, <span id="greetName">Lucifer</span> 🔥</div>
        <div class="tb-date" id="currentDate"></div>
      </div>
      <div class="tb-right">
        <button class="notif-btn" title="Notifications">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <span class="notif-dot"></span>
        </button>
        <a href="notes.html" class="tb-btn ghost">+ New Note</a>
        <button class="tb-btn primary" onclick="startSession()">Start Session</button>
      </div>
    </div>

    <div class="content">

      <!-- Streak banner -->
      <div class="streak-bar">
        <div class="streak-fire">🔥</div>
        <div class="streak-text">
          <div class="streak-title">7-Day Streak Active!</div>
          <div class="streak-sub">Keep it up — you're on fire this week</div>
        </div>
        <div class="streak-days" id="streakDays"></div>
      </div>

      <!-- Quick actions -->
      <div class="qa-grid">
        <a href="notes.html" class="qa-btn">
          <div class="qa-icon">📝</div>
          <div><div class="qa-label">Notes</div><div class="qa-sub">4 subjects · 12 notes</div></div>
        </a>
        <a href="flashcards.html" class="qa-btn">
          <div class="qa-icon">🃏</div>
          <div><div class="qa-label">Flashcards</div><div class="qa-sub">124 cards · 3 decks</div></div>
        </a>
        <a href="quiz.html" class="qa-btn">
          <div class="qa-icon">🎯</div>
          <div><div class="qa-label">Quizzes</div><div class="qa-sub">2 pending · Last: 87%</div></div>
        </a>
        <a href="planner.html" class="qa-btn">
          <div class="qa-icon">📅</div>
          <div><div class="qa-label">Planner</div><div class="qa-sub">3 tasks due today</div></div>
        </a>
      </div>

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-accent" style="background:var(--red)"></div>
          <div class="stat-label">Study Hours</div>
          <div class="stat-val" id="statHours">42</div>
          <div class="stat-change up">▲ 3.2h this week</div>
          <div class="stat-bg-icon">⏱</div>
        </div>
        <div class="stat-card">
          <div class="stat-accent" style="background:var(--gold)"></div>
          <div class="stat-label">Avg Quiz Score</div>
          <div class="stat-val" id="statScore">87%</div>
          <div class="stat-change up">▲ 4% from last</div>
          <div class="stat-bg-icon">🎯</div>
        </div>
        <div class="stat-card">
          <div class="stat-accent" style="background:var(--green)"></div>
          <div class="stat-label">Tasks Done</div>
          <div class="stat-val" id="statTasks">18</div>
          <div class="stat-change down">▼ 3 still pending</div>
          <div class="stat-bg-icon">✅</div>
        </div>
        <div class="stat-card">
          <div class="stat-accent" style="background:var(--purple)"></div>
          <div class="stat-label">Cards Mastered</div>
          <div class="stat-val" id="statCards">124</div>
          <div class="stat-change up">▲ 12 new today</div>
          <div class="stat-bg-icon">🃏</div>
        </div>
      </div>

      <!-- Main grid -->
      <div class="main-grid">
        <!-- Subject progress + chart -->
        <div class="card">
          <div class="card-title">
            Subject Progress
            <a href="progress.html" class="card-link">View all →</a>
          </div>
          <div id="subjectBars"></div>
          <div style="margin-top:16px;">
            <div class="card-title" style="margin-bottom:10px;">Weekly Study Hours</div>
            <div class="chart-wrap"><canvas id="weekChart"></canvas></div>
          </div>
        </div>

        <!-- Right col: Pomodoro + tasks -->
        <div style="display:flex;flex-direction:column;gap:14px;">

          <!-- Pomodoro -->
          <div class="card">
            <div class="card-title">Pomodoro Timer</div>
            <div class="pomo-wrap">
              <div class="pomo-ring" id="pomoRing">
                <div class="pomo-time" id="pomoTime">25:00</div>
              </div>
              <div class="pomo-status" id="pomoStatus">Focus Session · Session 1/4</div>
              <div class="pomo-btns">
                <button class="pomo-btn start" id="pomoBtn" onclick="togglePomo()">Start</button>
                <button class="pomo-btn reset" onclick="resetPomo()">Reset</button>
              </div>
              <div class="pomo-streak" id="pomoStreak"></div>
            </div>
          </div>

          <!-- Today's tasks -->
          <div class="card">
            <div class="card-title">
              Today's Tasks
              <a href="planner.html" class="card-link">All tasks →</a>
            </div>
            <div id="taskList"></div>
          </div>

        </div>
      </div>

      <!-- Bottom grid -->
      <div class="bottom-grid">

        <!-- Recent activity -->
        <div class="card">
          <div class="card-title">Recent Activity</div>
          <div id="activityList"></div>
        </div>

        <!-- Score history -->
        <div class="card">
          <div class="card-title">Quiz Score History</div>
          <div class="chart-wrap"><canvas id="scoreChart"></canvas></div>
        </div>

        <!-- Upcoming deadlines -->
        <div class="card">
          <div class="card-title">Upcoming Deadlines</div>
          <div id="deadlineList"></div>
        </div>

      </div>
    </div><!-- /content -->
  </div><!-- /main -->
</div>

<div class="toast" id="toast"></div>

<script>
// ══════════════════════════════════════════
//  DATA (replace with AJAX from dashboard_api.php)
// ══════════════════════════════════════════
const SUBJECTS = [
  { name:'Mathematics', pct:78, color:'#b01020' },
  { name:'Physics',     pct:62, color:'#c9a84c' },
  { name:'Chemistry',   pct:45, color:'#7c6acd' },
  { name:'English',     pct:91, color:'#4caf6e' },
];

const TASKS = [
  { id:1, name:'Revise Chapter 4 – Calculus',    priority:'done',   done:true  },
  { id:2, name:'Practice MCQs – Physics',         priority:'urgent', done:false },
  { id:3, name:'Organic Chemistry Notes',         priority:'normal', done:false },
  { id:4, name:'Mock Test – Mathematics',         priority:'high',   done:false },
  { id:5, name:'Essay Draft – Shakespeare',       priority:'low',    done:false },
];

const ACTIVITY = [
  { icon:'📝', bg:'#1a0808', title:'Saved note "Quadratic Equations"',    time:'2 hours ago' },
  { icon:'🎯', bg:'#0a1a0a', title:'Completed Physics Quiz — scored 88%', time:'4 hours ago' },
  { icon:'🃏', bg:'#0a0a1a', title:'Reviewed 30 flashcards in Maths',      time:'Yesterday'   },
  { icon:'📅', bg:'#1a1a0a', title:'Completed task: Revise Chapter 4',    time:'Yesterday'   },
];

const DEADLINES = [
  { name:'Physics Assignment', due:'Tomorrow',       tag:'Urgent', tc:'#b01020', bc:'#2a0808' },
  { name:'Chemistry Test',     due:'Apr 24',         tag:'High',   tc:'#c9a84c', bc:'#2a1a08' },
  { name:'English Essay',      due:'Apr 26',         tag:'Normal', tc:'#7c6acd', bc:'#0a0a1a' },
  { name:'Maths Mock Exam',    due:'Apr 30',         tag:'Low',    tc:'#4caf6e', bc:'#0a1a0a' },
];

const WEEK_DATA   = [3, 4.5, 2, 5.5, 4, 5, 3.5];
const SCORE_DATA  = [72, 78, 75, 80, 83, 87];
const SCORE_LBLS  = ['Week 1','Week 2','Week 3','Week 4','Week 5','Week 6'];

// ══════════════════════════════════════════
//  INIT
// ══════════════════════════════════════════
$(function() {
  setGreeting();
  renderStreak();
  renderSubjects();
  renderTasks();
  renderActivity();
  renderDeadlines();
  buildWeekChart();
  buildScoreChart();
  buildPomoStreak();
  loadDashboardData(); // AJAX call to PHP
});

// ── Greeting & date ──────────────────────
function setGreeting() {
  const h = new Date().getHours();
  const greet = h < 12 ? 'morning' : h < 17 ? 'afternoon' : 'evening';
  $('#timeOfDay').text(greet);
  const opts = { weekday:'long', year:'numeric', month:'long', day:'numeric' };
  $('#currentDate').text(new Date().toLocaleDateString('en-IN', opts) + ' · 7-day streak active');
}

// ── Streak ───────────────────────────────
function renderStreak() {
  const days = ['M','T','W','T','F','S','S'];
  const active = [true,true,true,true,true,true,false];
  const today  = new Date().getDay(); // 0=Sun
  let html = '';
  days.forEach((d,i) => {
    const a = active[i];
    html += `<div class="s-day" style="background:${a?'var(--red)':'#1e1010'};color:${a?'#fff':'var(--muted)'};">${d}</div>`;
  });
  $('#streakDays').html(html);
}

// ── Subject progress ─────────────────────
function renderSubjects() {
  let html = '';
  SUBJECTS.forEach(s => {
    html += `
      <div class="subj-row">
        <div class="subj-top">
          <span class="subj-name">${s.name}</span>
          <span class="subj-pct">${s.pct}%</span>
        </div>
        <div class="bar-bg">
          <div class="bar-fill" style="width:0%;background:${s.color}" data-w="${s.pct}%"></div>
        </div>
      </div>`;
  });
  $('#subjectBars').html(html);
  setTimeout(() => { $('.bar-fill').each(function(){ $(this).css('width', $(this).data('w')); }); }, 100);
}

// ── Tasks ────────────────────────────────
const TAG_STYLE = {
  done:   { tc:'#4caf6e', bc:'#0a1a0a', label:'Done'   },
  urgent: { tc:'#b01020', bc:'#2a0808', label:'Urgent' },
  high:   { tc:'#c9a84c', bc:'#2a1a08', label:'High'   },
  normal: { tc:'#7c6acd', bc:'#0a0a1a', label:'Normal' },
  low:    { tc:'#6a5a4a', bc:'#141010', label:'Low'     },
};
function renderTasks() {
  let html = '';
  TASKS.forEach(t => {
    const tag = TAG_STYLE[t.done ? 'done' : t.priority] || TAG_STYLE.normal;
    html += `
      <div class="task-item">
        <div class="task-check ${t.done?'done':''}" onclick="toggleTask(${t.id}, this)">
          ${t.done?'<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>':''}
        </div>
        <span class="task-name ${t.done?'done':''}">${t.name}</span>
        <span class="task-tag" style="background:${tag.bc};color:${tag.tc}">${tag.label}</span>
      </div>`;
  });
  $('#taskList').html(html);
}
function toggleTask(id, el) {
  const t = TASKS.find(x=>x.id===id);
  if (!t) return;
  t.done = !t.done;
  renderTasks();
  // AJAX: $.post('dashboard_api.php', {action:'toggle_task', task_id:id});
}

// ── Activity ─────────────────────────────
function renderActivity() {
  let html = '';
  ACTIVITY.forEach(a => {
    html += `
      <div class="act-item">
        <div class="act-icon" style="background:${a.bg}">${a.icon}</div>
        <div class="act-text">
          <div class="act-title">${a.title}</div>
          <div class="act-time">${a.time}</div>
        </div>
      </div>`;
  });
  $('#activityList').html(html);
}

// ── Deadlines ────────────────────────────
function renderDeadlines() {
  let html = '';
  DEADLINES.forEach(d => {
    html += `
      <div class="task-item">
        <div style="flex:1">
          <div style="font-size:12px;color:var(--text)">${d.name}</div>
          <div style="font-size:10px;color:var(--muted);margin-top:2px">${d.due}</div>
        </div>
        <span class="task-tag" style="background:${d.bc};color:${d.tc}">${d.tag}</span>
      </div>`;
  });
  $('#deadlineList').html(html);
}

// ── Week chart ────────────────────────────
function buildWeekChart() {
  new Chart(document.getElementById('weekChart'), {
    type: 'bar',
    data: {
      labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
      datasets: [{
        data: WEEK_DATA,
        backgroundColor: WEEK_DATA.map((_,i) => i===3 ? '#c9a84c' : '#b01020'),
        borderRadius: 4, borderSkipped: false,
      }]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{display:false} },
      scales:{
        x:{ grid:{color:'#1e1010'}, ticks:{color:'#6a5a4a',font:{size:10}} },
        y:{ grid:{color:'#1e1010'}, ticks:{color:'#6a5a4a',font:{size:10}}, beginAtZero:true }
      }
    }
  });
}

// ── Score chart ───────────────────────────
function buildScoreChart() {
  new Chart(document.getElementById('scoreChart'), {
    type: 'line',
    data: {
      labels: SCORE_LBLS,
      datasets: [{
        data: SCORE_DATA,
        borderColor: '#c9a84c',
        backgroundColor: 'rgba(201,168,76,0.1)',
        borderWidth: 2, pointRadius: 4,
        pointBackgroundColor: '#c9a84c',
        fill: true, tension: 0.4,
      }]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{display:false} },
      scales:{
        x:{ grid:{color:'#1e1010'}, ticks:{color:'#6a5a4a',font:{size:10}} },
        y:{ grid:{color:'#1e1010'}, ticks:{color:'#6a5a4a',font:{size:10}}, min:60, max:100 }
      }
    }
  });
}

// ══════════════════════════════════════════
//  POMODORO TIMER
// ══════════════════════════════════════════
let pomoSec = 25*60, pomoRunning = false, pomoInterval = null, pomoSession = 1;
const POMO_SESSIONS = [25*60, 5*60, 25*60, 5*60];

function buildPomoStreak() {
  let html = '';
  for(let i=0;i<4;i++) {
    const done = i < pomoSession-1;
    const cur  = i === pomoSession-1;
    html += `<div class="ps-dot" style="background:${done?'var(--red)':cur?'rgba(176,16,32,.3)':'#1e1010'};color:${done?'#fff':cur?'var(--red)':'var(--muted)'}">${i%2===0?'🎯':'☕'}</div>`;
  }
  $('#pomoStreak').html(html);
}

function updatePomoDisplay() {
  const m = Math.floor(pomoSec/60), s = pomoSec%60;
  $('#pomoTime').text(String(m).padStart(2,'0')+':'+String(s).padStart(2,'0'));
}

function togglePomo() {
  if (pomoRunning) {
    clearInterval(pomoInterval); pomoRunning=false;
    $('#pomoBtn').text('Resume');
    $('#pomoStatus').text('Paused');
    $('#pomoRing').removeClass('running');
  } else {
    pomoRunning = true;
    $('#pomoBtn').text('Pause');
    $('#pomoRing').addClass('running');
    const isWork = pomoSession%2 !== 0;
    $('#pomoStatus').text((isWork?'Focus Session':'Break Time') + ' · Session '+pomoSession+'/4');
    pomoInterval = setInterval(() => {
      if (pomoSec > 0) { pomoSec--; updatePomoDisplay(); }
      else {
        clearInterval(pomoInterval); pomoRunning=false;
        $('#pomoRing').removeClass('running');
        pomoSession = pomoSession < 4 ? pomoSession+1 : 1;
        pomoSec = POMO_SESSIONS[pomoSession-1];
        updatePomoDisplay();
        $('#pomoBtn').text('Start');
        const isW = pomoSession%2 !== 0;
        $('#pomoStatus').text((isW?'Focus Session':'Break Time') + ' · Session '+pomoSession+'/4');
        buildPomoStreak();
        showToast(isW?'🎯 Focus session complete! Take a break.':'☕ Break over! Back to work.', isW?'':'ok');
      }
    }, 1000);
  }
}

function resetPomo() {
  clearInterval(pomoInterval); pomoRunning=false;
  pomoSec=25*60; pomoSession=1;
  updatePomoDisplay();
  $('#pomoBtn').text('Start');
  $('#pomoStatus').text('Focus Session · Session 1/4');
  $('#pomoRing').removeClass('running');
  buildPomoStreak();
}

// ══════════════════════════════════════════
//  AJAX – Load real data from PHP backend
// ══════════════════════════════════════════
function loadDashboardData() {
  $.get('dashboard_api.php', { action:'get_stats' }, function(res) {
    if (!res.success) return;
    $('#statHours').text(res.stats.study_hours);
    $('#statScore').text(res.stats.avg_score + '%');
    $('#statTasks').text(res.stats.tasks_done);
    $('#statCards').text(res.stats.cards_mastered);
    $('#greetName').text(res.user.first_name);
    const av = res.user.first_name[0] + (res.user.last_name[0]||'');
    $('#userAvatar').text(av);
    $('#userName').text(res.user.first_name + ' ' + res.user.last_name);
    $('#userRole').text(res.user.role);
  }, 'json').fail(function() {
    // silently fail — static data already shown
  });
}

// ── Misc ─────────────────────────────────
function startSession() {
  showToast('🎯 Study session started! Timer running.', 'ok');
  if (!pomoRunning) togglePomo();
}
function logout() {
  if (confirm('Log out of Lucifer Coaching?')) window.location.href = 'logout.php';
}
function showToast(msg, type='') {
  const t=$('#toast'); t.text(msg).attr('class','toast '+(type==='ok'?'ok':''));
  setTimeout(()=>t.addClass('show'),30);
  setTimeout(()=>t.removeClass('show'),3200);
}
</script>
</body>
</html>