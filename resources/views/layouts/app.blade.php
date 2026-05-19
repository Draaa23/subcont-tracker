<!DOCTYPE html>
<html>
<head>
    <title>Subcont Tracker</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f8;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #1f2937;
            color: white;
            position: fixed;
            padding: 20px;
            overflow-y: auto;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #1f2937;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #4b5563;
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }

        .sidebar h2 {
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 10px;
            background: #374151;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #2563eb;
            transform: translateX(4px);
        }

        td a {
            text-decoration: none;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #e5e7eb;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:hover {
            background: #dbeafe;
            transition: 0.2s;
        }

        .sidebar a {
            transition: 0.2s;
        }

        .form-card,
        table,
        .dashboard-card {
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        input, select {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin-bottom: 8px;
        }

        button {
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        h1 {
            margin-bottom: 25px;
        }

        .form-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .btn-danger {
            background: #dc2626;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }
        .toast-alert {
            position: fixed;
            top: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(-20px);
            padding: 14px 24px;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            opacity: 0;
            z-index: 9999;
            transition: all 0.4s ease;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .toast-alert.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .toast-success {
            background: #16a34a;
        }

        .toast-error {
            background: #dc2626;
        }

        .compact-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            font-size: 13px;
        }

        .compact-table th {
            background: #e5e7eb;
            padding: 8px;
            text-align: left;
            white-space: nowrap;
        }

        .compact-table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
        }

        .pagination-box button,
        .pagination-box input {
            height: 30px;
            box-sizing: border-box;
        }

        .pagination-box button {
            width: 30px;
            padding: 0;
            border-radius: 6px;
            font-size: 12px;
        }

        .pagination-box input {
            width: 45px;
            padding: 0;
            margin: 0;
            text-align: center;
            border-radius: 6px;
            font-size: 13px;
        }

        /* FIX pagination Laravel biar icon panah ga raksasa */
        nav svg {
            width: 18px !important;
            height: 18px !important;
        }

        nav .w-5 {
            width: 18px !important;
        }

        nav .h-5 {
            height: 18px !important;
        }

        nav a,
        nav span {
            font-size: 14px;
        }

        .logout-btn{
            width: 100%;
            background: #ef4444;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px; 
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .logout-btn:hover{
            background: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239,68,68,0.35);
        }

        .logout-btn:active{
            transform: scale(0.98);
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .modal-box {
            width: 360px;
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .modal-box h3 {
            margin: 0 0 8px;
            font-size: 20px;
        }

        .modal-box p {
            margin: 0 0 18px;
            color: #6b7280;
            font-size: 14px;
        }

        .modal-password {
            width: 100%;
            height: 44px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            text-align: center;
            font-size: 22px;
            letter-spacing: 6px;
            box-sizing: border-box;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
        }

        .btn-cancel,
        .btn-submit {
            height: 38px;
            padding: 0 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-cancel {
            background: #e5e7eb;
        }

        .btn-submit {
            background: #2563eb;
            color: white;
        }

        .modal-error {
            margin-top: 8px;
            color: #dc2626;
            font-size: 13px;
            font-weight: 600;
        }

        .success-popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #16a34a;
            color: white;
            padding: 14px 22px;
            border-radius: 10px;
            font-weight: 700;
            z-index: 10000;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: 0.3s ease;
        }
    </style>
</head>
<body>

    {{-- Success popup sudah dipakai di halaman masing-masing --}}

    @if(session('error'))
        <div id="toastAlert" class="toast-alert toast-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="sidebar">
        <h2>Subcont System</h2>

        @if(session('subcont_id'))
            @php
                $activeSubcont = \App\Models\Subcont::find(session('subcont_id'));
            @endphp

            <div style="
                background:#111827;
                padding:10px;
                border-radius:8px;
                margin-bottom:18px;
                font-size:14px;
            ">
                Subcont aktif:<br>
                <strong>{{ $activeSubcont->nama_subcont ?? '-' }}</strong>
            </div>
        @endif

        <a href="{{ route('dashboard') }}">Dashboard</a>

        <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
            Surat jalan
        </div>

        @if(($activeSubcont->nama_subcont ?? '') == 'Mawar')
            <a href="{{ route('nup-records.index') }}">Surat Jalan Pabrik</a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Master Operator
            </div>

            <a href="{{ route('operators.index') }}">Master Operator Mawar</a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Form Input
            </div>

            <a href="{{ route('finishing-daily-reports.index') }}">Input Harian Finishing</a>
            <a href="#">Rework</a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Part NO
            </div>

            <a href="{{ route('part-no-mawars.index') }}">
                Part No Mawar
            </a>
        @elseif(($activeSubcont->nama_subcont ?? '') == 'Delima')
            <a href="{{ route('nup-records.index') }}">Surat Jalan Pabrik</a>
            <a href="{{ route('inline-mawar-records.index') }}">Surat Jalan Inline Mawar</a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Master Operator
            </div>

            <a href="{{ route('operators.index') }}">Master Operator Delima</a>
            <a href="{{ route('ogi-operators.index') }}">Master Operator OGI</a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Form Input Data
            </div>

            <a href="{{ route('checking-daily-reports.index') }}">Input Harian Checking</a>
            <a href="{{ route('ogi-daily-reports.index') }}">Input OGI Harian</a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Part No
            </div>

            <a href="{{ route('part-no-delimas.index') }}">Part No Delima</a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Database
            </div>

            <a href="{{ route('database-ogi.index') }}">Database OGI</a>
            <a href="{{ route('validasi-nup-ogi.index') }}">Validasi NUP OGI</a>
            <a href="{{ route('database-delima.index') }}">Database Delima</a>
            <a href="{{ route('validasi-nup-delima.index') }}">Validasi NUP Delima</a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Produktivitas OGI
            </div>
            
            <a href="{{ route('ogi-productivity.index') }}"
            class="sidebar-link {{ request()->routeIs('ogi-productivity.*') ? 'active' : '' }}">
                Produktivitas OGI
            </a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Payroll
            </div>

            <a href="#" onclick="openPayrollModal(event)">Payroll Delima</a>

            <div style="margin-top:15px; color:#9ca3af; font-size:12px; font-weight:bold; padding-left:5px;">
                Settings
            </div>
            
            <a href="{{ route('settings.index') }}">Settings</a>

            
        @endif

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <script>
        const toast = document.getElementById('toastAlert');

        if (toast) {
            setTimeout(() => {
                toast.classList.add('show');
            }, 100);

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
    </script>

    <div id="payrollModal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <h3>Akses Payroll Delima</h3>
            <p>Masukkan password 6 digit untuk membuka halaman payroll.</p>

            <form action="{{ route('payroll-delima.unlock') }}" method="POST">
                @csrf

                <input type="password"
                    name="password"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    placeholder="••••••"
                    required
                    class="modal-password">

                    @if(session('payroll_error'))
                        <div class="modal-error">
                            {{ session('payroll_error') }}
                        </div>
                    @endif

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closePayrollModal()">Batal</button>
                    <button type="submit" class="btn-submit">Buka</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPayrollModal(e) {
            e.preventDefault();

            const modal = document.getElementById('payrollModal');

            if (modal) {
                modal.style.display = 'flex';
            }
        }

        function closePayrollModal() {
            const modal = document.getElementById('payrollModal');

            if (modal) {
                modal.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            @if(session('payroll_error') || session('show_payroll_modal'))
                const modal = document.getElementById('payrollModal');

                if (modal) {
                    modal.style.display = 'flex';
                }
            @endif

            @if(session('payroll_success'))
                setTimeout(function () {
                    const popup = document.getElementById('successPopup');

                    if (popup) {
                        popup.style.opacity = '0';
                        popup.style.transform = 'translate(-50%, -60%)';
                    }
                }, 1800);
            @endif
        });
    </script>

    @if(session('payroll_success'))
        <div id="successPopup" class="success-popup">
            {{ session('payroll_success') }}
        </div>
    @endif

</body>
</html>