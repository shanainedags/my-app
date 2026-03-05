<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Jost:wght@200;300;400;500&display=swap');

        :root {
            --bg:        #EDE0D4;
            --surface:   #F7F0E8;
            --card:      #FDFAF6;
            --border:    #DDD0C0;
            --muted:     #C4B09A;
            --body:      #7A6558;
            --heading:   #3C2F25;
            --rose:      #C4907A;
            --mauve:     #A8849A;
            --moss:      #8A9E82;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        .wrap {
            min-height: 100vh;
            background: var(--bg);
            font-family: 'Jost', sans-serif;
            color: var(--body);
            background-image:
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23C4907A' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .top-bar {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: 1rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: fadeDown 0.5s ease both;
        }

        .top-bar-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 400;
            color: var(--heading);
            letter-spacing: 0.04em;
        }

        .top-bar-logo span { color: var(--rose); font-style: italic; }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 1.2rem;
        }

        .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rose), var(--mauve));
            display: flex; align-items: center; justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 0.9rem;
            color: white;
        }

        .top-bar-name {
            font-size: 0.8rem;
            font-weight: 300;
            color: var(--body);
            letter-spacing: 0.06em;
        }

        .main {
            display: grid;
            grid-template-columns: 220px 1fr;
            min-height: calc(100vh - 61px);
        }

        .sidebar {
            background: var(--heading);
            padding: 2rem 0;
            animation: fadeRight 0.5s 0.1s ease both;
        }

        .sidebar-section {
            padding: 0.4rem 1.5rem;
            font-size: 0.63rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.28);
            margin-top: 1.2rem;
            margin-bottom: 0.4rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.7rem 1.5rem;
            font-size: 0.82rem;
            font-weight: 300;
            color: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            letter-spacing: 0.04em;
            text-decoration: none;
        }

        .nav-item:hover { color: white; background: rgba(255,255,255,0.05); }

        .nav-item.active {
            color: white;
            border-left-color: var(--rose);
            background: rgba(196,144,122,0.12);
        }

        .nav-icon { font-size: 0.9rem; width: 18px; text-align: center; }

        .content {
            padding: 2.5rem;
            animation: fadeUp 0.5s 0.2s ease both;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 400;
            color: var(--heading);
            margin-bottom: 0.3rem;
        }

        .page-title em { font-style: italic; color: var(--rose); }

        .page-sub {
            font-size: 0.78rem;
            color: var(--muted);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            font-weight: 300;
            margin-bottom: 2rem;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.4rem;
        }

        .stat-card {
            background: var(--card);
            border-radius: 14px;
            padding: 1.4rem;
            border: 1px solid var(--border);
            transition: transform 0.25s, box-shadow 0.25s;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
            border-radius: 0 0 14px 14px;
        }

        .stat-card:nth-child(1)::after { background: var(--rose); }
        .stat-card:nth-child(2)::after { background: var(--mauve); }
        .stat-card:nth-child(3)::after { background: var(--moss); }
        .stat-card:nth-child(4)::after { background: #C4A87A; }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(60,47,37,0.1);
        }

        .stat-emoji { font-size: 1.3rem; margin-bottom: 0.8rem; display: block; }

        .stat-label {
            font-size: 0.67rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 0.25rem;
        }

        .stat-val {
            font-family: 'Playfair Display', serif;
            font-size: 1.65rem;
            font-weight: 400;
            color: var(--heading);
            line-height: 1.1;
        }

        .stat-note { font-size: 0.72rem; color: var(--muted); margin-top: 0.25rem; font-weight: 300; }

        .lower-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 1rem;
        }

        .panel {
            background: var(--card);
            border-radius: 14px;
            padding: 1.6rem;
            border: 1px solid var(--border);
        }

        .panel-head {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: var(--heading);
            margin-bottom: 1.1rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-badge {
            font-family: 'Jost', sans-serif;
            font-size: 0.65rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            background: rgba(196,144,122,0.12);
            color: var(--rose);
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
        }

        .act-row {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.65rem 0;
            border-bottom: 1px solid rgba(196,144,122,0.1);
        }

        .act-row:last-child { border-bottom: none; }

        .act-pill {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .pill-rose  { background: rgba(196,144,122,0.15); }
        .pill-mauve { background: rgba(168,132,154,0.15); }
        .pill-moss  { background: rgba(138,158,130,0.15); }
        .pill-tan   { background: rgba(196,168,122,0.15); }

        .act-info { flex: 1; }
        .act-title { font-size: 0.82rem; color: var(--heading); font-weight: 400; }
        .act-desc  { font-size: 0.71rem; color: var(--muted); font-weight: 300; }
        .act-time  { font-size: 0.7rem; color: var(--muted); letter-spacing: 0.03em; white-space: nowrap; }

        .profile-panel {
            background: linear-gradient(160deg, #3C2F25 60%, #5A3E30);
            border-color: transparent;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            justify-content: center;
            gap: 0.7rem;
            padding: 2rem 1.5rem;
        }

        .profile-avatar {
            width: 68px; height: 68px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rose), var(--mauve));
            display: flex; align-items: center; justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 1.7rem;
            color: white;
            box-shadow: 0 8px 24px rgba(0,0,0,0.25);
            margin-bottom: 0.2rem;
        }

        .profile-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            font-weight: 400;
            color: #F7EDE4;
        }

        .profile-email { font-size: 0.73rem; color: rgba(255,255,255,0.4); font-weight: 300; }

        .profile-divider { width: 36px; height: 1px; background: rgba(255,255,255,0.12); }

        .profile-since {
            font-size: 0.68rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--rose);
        }

        .profile-tag {
            background: rgba(196,144,122,0.18);
            color: #E8C0A8;
            font-size: 0.68rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.28rem 0.85rem;
            border-radius: 20px;
            border: 1px solid rgba(196,144,122,0.28);
        }

        @keyframes fadeUp    { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:none; } }
        @keyframes fadeDown  { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:none; } }
        @keyframes fadeRight { from { opacity:0; transform:translateX(-10px); } to { opacity:1; transform:none; } }

        .stats-row .stat-card:nth-child(1) { animation: fadeUp 0.4s 0.25s ease both; }
        .stats-row .stat-card:nth-child(2) { animation: fadeUp 0.4s 0.35s ease both; }
        .stats-row .stat-card:nth-child(3) { animation: fadeUp 0.4s 0.45s ease both; }
        .stats-row .stat-card:nth-child(4) { animation: fadeUp 0.4s 0.55s ease both; }
        .lower-grid { animation: fadeUp 0.5s 0.6s ease both; }
    </style>

    <div class="wrap">

        <div class="top-bar">
            <div class="top-bar-logo">my<span>app</span></div>
            <div class="top-bar-right">
                <div class="top-bar-name">{{ now()->format('l, F d') }}</div>
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="main">

            <div class="sidebar">
                <div class="sidebar-section">Menu</div>
                <div class="nav-item active"><span class="nav-icon">🏠</span> Dashboard</div>
                <div class="nav-item"><span class="nav-icon">👤</span> Profile</div>
                <div class="nav-item"><span class="nav-icon">📋</span> Tasks</div>
                <div class="nav-item"><span class="nav-icon">📊</span> Reports</div>
                <div class="sidebar-section">Account</div>
                <div class="nav-item"><span class="nav-icon">⚙️</span> Settings</div>
                <a class="nav-item" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <span class="nav-icon">🚪</span> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            </div>

            <div class="content">
                <div class="page-title">Hello, <em>{{ Auth::user()->name }}</em> ✦</div>
                <div class="page-sub">Here's what's happening today</div>

                <div class="stats-row">
                    <div class="stat-card">
                        <span class="stat-emoji">🌸</span>
                        <div class="stat-label">Status</div>
                        <div class="stat-val">Active</div>
                        <div class="stat-note">All good</div>
                    </div>
                    <div class="stat-card">
                        <span class="stat-emoji">📅</span>
                        <div class="stat-label">Member Since</div>
                        <div class="stat-val">{{ Auth::user()->created_at->format('Y') }}</div>
                        <div class="stat-note">{{ Auth::user()->created_at->format('M d') }}</div>
                    </div>
                    <div class="stat-card">
                        <span class="stat-emoji">✉️</span>
                        <div class="stat-label">Email</div>
                        <div class="stat-val" style="font-size:0.9rem; padding-top:0.4rem;">{{ Auth::user()->email }}</div>
                        <div class="stat-note">Verified</div>
                    </div>
                    <div class="stat-card">
                        <span class="stat-emoji">🕐</span>
                        <div class="stat-label">Last Login</div>
                        <div class="stat-val" style="font-size:1rem; padding-top:0.4rem;">{{ now()->format('h:i A') }}</div>
                        <div class="stat-note">Just now</div>
                    </div>
                </div>

                <div class="lower-grid">
                    <div class="panel">
                        <div class="panel-head">
                            Recent Activity
                            <span class="panel-badge">Live</span>
                        </div>
                        <div class="act-row">
                            <div class="act-pill pill-rose">🔐</div>
                            <div class="act-info">
                                <div class="act-title">Logged in successfully</div>
                                <div class="act-desc">Session started</div>
                            </div>
                            <div class="act-time">Just now</div>
                        </div>
                        <div class="act-row">
                            <div class="act-pill pill-mauve">✅</div>
                            <div class="act-info">
                                <div class="act-title">Account created</div>
                                <div class="act-desc">Registration complete</div>
                            </div>
                            <div class="act-time">{{ Auth::user()->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="act-row">
                            <div class="act-pill pill-moss">🛡️</div>
                            <div class="act-info">
                                <div class="act-title">Password set</div>
                                <div class="act-desc">Account secured</div>
                            </div>
                            <div class="act-time">{{ Auth::user()->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="act-row">
                            <div class="act-pill pill-tan">📝</div>
                            <div class="act-info">
                                <div class="act-title">Profile ready</div>
                                <div class="act-desc">You can update anytime</div>
                            </div>
                            <div class="act-time">—</div>
                        </div>
                    </div>

                    <div class="panel profile-panel">
                        <div class="profile-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="profile-name">{{ Auth::user()->name }}</div>
                        <div class="profile-email">{{ Auth::user()->email }}</div>
                        <div class="profile-divider"></div>
                        <div class="profile-since">Member since {{ Auth::user()->created_at->format('F Y') }}</div>
                        <div class="profile-tag">✦ Active Member</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>