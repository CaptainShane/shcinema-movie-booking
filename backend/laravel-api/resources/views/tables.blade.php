<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Tables · SHCinema</title>
    <meta name="description" content="Read-only view of the SHCinema database tables (local development).">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: hsl(240 20% 6%);
            --panel: hsl(240 18% 10% / .75);
            --border: hsl(240 15% 22%);
            --text: hsl(240 20% 92%);
            --muted: hsl(240 10% 62%);
            --accent: hsl(345 90% 62%);
            --accent-2: hsl(28 95% 60%);
            --ok: hsl(150 65% 50%);
            --warn: hsl(42 95% 58%);
            --bad: hsl(0 80% 62%);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Outfit', system-ui, sans-serif;
            color: var(--text);
            background:
                radial-gradient(1200px 600px at 10% -10%, hsl(345 80% 30% / .35), transparent 60%),
                radial-gradient(900px 500px at 110% 10%, hsl(28 90% 35% / .25), transparent 60%),
                var(--bg);
            min-height: 100vh;
        }
        header { padding: 48px 32px 24px; max-width: 1400px; margin: 0 auto; }
        h1 {
            font-size: clamp(28px, 4vw, 44px); font-weight: 700; letter-spacing: -.02em;
            background: linear-gradient(90deg, var(--accent), var(--accent-2));
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        header p { color: var(--muted); margin-top: 8px; }
        nav {
            position: sticky; top: 0; z-index: 10;
            backdrop-filter: blur(14px); background: hsl(240 20% 6% / .7);
            border-bottom: 1px solid var(--border);
        }
        nav .inner { max-width: 1400px; margin: 0 auto; padding: 12px 32px; display: flex; gap: 8px; flex-wrap: wrap; }
        nav a {
            color: var(--muted); text-decoration: none; font-size: 14px; font-weight: 500;
            padding: 6px 14px; border-radius: 999px; border: 1px solid var(--border);
            transition: all .2s ease;
        }
        nav a:hover { color: var(--text); border-color: var(--accent); background: hsl(345 90% 62% / .12); transform: translateY(-1px); }
        nav a span { color: var(--accent-2); margin-left: 6px; font-family: 'JetBrains Mono', monospace; font-size: 12px; }
        main { max-width: 1400px; margin: 0 auto; padding: 24px 32px 80px; display: grid; gap: 28px; }
        section {
            background: var(--panel); border: 1px solid var(--border); border-radius: 16px;
            overflow: hidden; scroll-margin-top: 72px;
            box-shadow: 0 20px 50px -20px hsl(0 0% 0% / .6);
            animation: rise .5s ease both;
        }
        @keyframes rise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
        section h2 {
            display: flex; align-items: center; justify-content: space-between;
            font-size: 18px; font-weight: 600; padding: 16px 20px; border-bottom: 1px solid var(--border);
        }
        section h2 code { font-family: 'JetBrains Mono', monospace; }
        .count { font-size: 13px; color: var(--muted); font-weight: 400; }
        .scroll { overflow-x: auto; max-height: 520px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th {
            position: sticky; top: 0; background: hsl(240 18% 12%);
            text-align: left; font-weight: 500; color: var(--muted);
            font-family: 'JetBrains Mono', monospace; font-size: 12px;
            padding: 10px 16px; white-space: nowrap; border-bottom: 1px solid var(--border);
        }
        td { padding: 10px 14px; border-bottom: 1px solid hsl(240 15% 16%); white-space: nowrap; max-width: 240px; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; }
        tr { transition: background .15s ease; }
        tbody tr:hover { background: hsl(345 90% 62% / .07); }
        .pk { color: var(--accent-2); font-family: 'JetBrains Mono', monospace; }
        .null { color: hsl(240 8% 42%); font-style: italic; }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 500; }
        .b-ok { background: hsl(150 65% 50% / .15); color: var(--ok); }
        .b-warn { background: hsl(42 95% 58% / .15); color: var(--warn); }
        .b-bad { background: hsl(0 80% 62% / .15); color: var(--bad); }
        .b-role { background: hsl(260 80% 65% / .15); color: hsl(260 85% 75%); }
        .empty { padding: 24px; color: var(--muted); text-align: center; }
    </style>
</head>
<body>
    <header>
        <h1>SHCinema — Database Tables</h1>
        <p>Read-only view of every relational table in SHCinema (local development only). Passwords and tokens are hidden.</p>
    </header>

    <nav>
        <div class="inner">
            @foreach ($data as $name => $t)
                <a id="nav-{{ $name }}" href="#{{ $name }}">{{ $name }}<span>{{ count($t['rows']) }}</span></a>
            @endforeach
        </div>
    </nav>

    <main>
        @php
            $statusClass = [
                'available' => 'b-ok', 'approved' => 'b-ok',
                'reserved' => 'b-warn', 'pending' => 'b-warn',
                'booked' => 'b-bad', 'rejected' => 'b-bad', 'cancelled' => 'b-bad',
            ];
        @endphp
        @foreach ($data as $name => $t)
            <section id="{{ $name }}" style="animation-delay: {{ $loop->index * 60 }}ms">
                <h2><code>{{ $name }}</code><span class="count">{{ count($t['rows']) }} rows · {{ count($t['columns']) }} columns</span></h2>
                <div class="scroll">
                    @if (count($t['rows']) === 0)
                        <div class="empty">No rows.</div>
                    @else
                        <table>
                            <thead>
                                <tr>@foreach ($t['columns'] as $col)<th>{{ $col }}</th>@endforeach</tr>
                            </thead>
                            <tbody>
                                @foreach ($t['rows'] as $row)
                                    <tr>
                                        @foreach ($t['columns'] as $i => $col)
                                            @php $v = $row->$col; @endphp
                                            <td title="{{ $v }}">
                                                @if (is_null($v))
                                                    <span class="null">NULL</span>
                                                @elseif ($i === 0)
                                                    <span class="pk">{{ $v }}</span>
                                                @elseif (in_array($col, ['status', 'seat_status']))
                                                    <span class="badge {{ $statusClass[$v] ?? 'b-role' }}">{{ $v }}</span>
                                                @elseif ($col === 'role')
                                                    <span class="badge b-role">{{ $v }}</span>
                                                @elseif ($col === 'image')
                                                    <div style="display: inline-flex; align-items: center; gap: 8px;">
                                                        <img src="{{ asset('storage/' . $v) }}" alt="img" style="width: 28px; height: 38px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border);">
                                                        <span class="pk">{{ $v }}</span>
                                                    </div>
                                                @else
                                                    {{ $v }}
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </section>
        @endforeach
    </main>
</body>
</html>
