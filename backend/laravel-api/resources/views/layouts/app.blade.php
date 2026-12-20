<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SHCinema · Movie Booking System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg: #0f172a;
            --surface: #1e293b;
            --surface-2: #263349;
            --border: #334155;
            --text: #f8fafc;
            --muted: #94a3b8;
            --primary: #e11d48;
            --primary-hover: #be123c;
            --accent: #f59e0b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --indigo: #6366f1;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.5;
        }
        .page-header {
            background: rgba(30, 41, 59, 0.75);
            border-bottom: 1px solid var(--border);
            padding: 18px 24px;
        }
        .page-header-inner {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .page-header h1 {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
        }
        .page-header p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 2px;
        }
        .main-container {
            max-width: 1440px;
            margin: 0 auto;
            padding: 24px 24px 64px;
        }
        .alert {
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #6ee7b7;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .grid-2 { grid-template-columns: 1fr; }
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.35);
        }
        .card-header {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(15, 23, 42, 0.4);
        }
        .card-header h2, .card-header h3 {
            font-size: 15.5px;
            font-weight: 600;
            color: var(--text);
        }
        .card-body {
            padding: 20px;
        }
        .form-group {
            margin-bottom: 14px;
        }
        .input-group {
            display: flex;
            align-items: stretch;
            gap: 8px;
            width: 100%;
        }
        .input-group .form-control {
            flex: 1;
            min-width: 220px;
        }
        .poster-thumb {
            width: 48px;
            height: 68px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: #0f172a;
            display: block;
        }
        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 500;
            color: #cbd5e1;
            margin-bottom: 5px;
        }
        .form-control {
            width: 100%;
            padding: 9px 12px;
            background: #0f172a;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 13.5px;
            font-family: inherit;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.2);
        }
        textarea.form-control {
            min-height: 80px;
            resize: vertical;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }
        .btn-primary {
            background: #e11d48;
            color: #ffffff;
        }
        .btn-primary:hover {
            background: #be123c;
        }
        .btn-secondary {
            background: #334155;
            color: #ffffff;
            border-color: #334155;
        }
        .btn-secondary:hover {
            background: #475569;
        }
        .btn-success {
            background: #16a34a;
            color: #ffffff;
            border-color: #16a34a;
        }
        .btn-success:hover {
            background: #15803d;
        }
        .btn-danger {
            background: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
        }
        .btn-danger:hover {
            background: #b91c1c;
        }
        .btn-sm {
            padding: 5px 11px;
            font-size: 12px;
            border-radius: 5px;
            white-space: nowrap;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        table.data-table th {
            text-align: left;
            padding: 10px 12px;
            background: #131c31;
            color: var(--muted);
            font-weight: 600;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        table.data-table td {
            padding: 10px 12px;
            border-bottom: 1px solid rgba(51, 65, 85, 0.6);
            color: #e2e8f0;
            vertical-align: middle;
        }
        table.data-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.025);
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            white-space: nowrap;
            color: #ffffff;
        }
        .badge-admin { background: #e11d48; color: #ffffff; }
        .badge-employee { background: #4f46e5; color: #ffffff; }
        .badge-customer { background: #2563eb; color: #ffffff; }
        .badge-approved, .badge-available { background: #16a34a; color: #ffffff; }
        .badge-pending, .badge-reserved { background: #d97706; color: #ffffff; }
        .badge-rejected, .badge-booked { background: #dc2626; color: #ffffff; }
        .avatar-sm {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #475569;
            display: inline-block;
            vertical-align: middle;
        }
        .avatar-lg {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #475569;
            display: block;
        }
        .avatar-initials {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #2563eb;
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            flex-shrink: 0;
        }
        .mono { font-family: 'JetBrains Mono', monospace; font-size: 12px; color: #f59e0b; white-space: nowrap; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
        }
        .stat-label { font-size: 12px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.04em; font-weight: 600; }
        .stat-value { font-size: 28px; font-weight: 700; margin-top: 6px; color: var(--text); }
        .stat-sub { font-size: 12px; color: var(--muted); margin-top: 4px; }
    </style>
</head>
<body>
    @include('navigation-menu')

    @hasSection('header')
        <header class="page-header">
            <div class="page-header-inner">
                @yield('header')
            </div>
        </header>
    @endif

    <main class="main-container">
        @if (session('success'))
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <div>
                    <strong>Please check the form for errors:</strong>
                    <ul style="margin-left: 18px; margin-top: 4px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        function confirmDelete(event, form, title) {
            event.preventDefault();
            Swal.fire({
                title: 'Delete Movie?',
                text: '"' + title + '" will be moved to Archived Records.',
                icon: 'warning',
                background: '#1e293b',
                color: '#f8fafc',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#475569',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        }

        function confirmRestore(event, form, title) {
            event.preventDefault();
            Swal.fire({
                title: 'Restore Movie?',
                text: '"' + title + '" will be returned to Active Records.',
                icon: 'question',
                background: '#1e293b',
                color: '#f8fafc',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#475569',
                confirmButtonText: 'Yes, restore it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        }

        @if (session('success'))
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                title: 'Success',
                text: @json(session('success')),
                icon: 'success',
                background: '#1e293b',
                color: '#f8fafc',
                confirmButtonColor: '#10b981',
                confirmButtonText: 'OK'
            });
        });
        @endif
    </script>
</body>
</html>
