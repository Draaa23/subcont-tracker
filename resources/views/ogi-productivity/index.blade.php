@extends('layouts.app')

@section('content')

<style>
    .card-box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }

    .filter-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto;
        gap: 12px;
        margin-top: 15px;
    }

    .filter-row input,
    .filter-row select {
        padding: 10px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
    }

    .btn-filter {
        background: #2563eb;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 7px;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-bottom: 28px;
        border-radius: 10px;
        overflow: hidden;
    }

    th {
        background: #e5e7eb;
        padding: 12px;
        text-align: center;
    }

    td {
        padding: 11px;
        border-bottom: 1px solid #e5e7eb;
        text-align: center;
    }

    .section-title {
        margin: 25px 0 12px;
        font-size: 22px;
        font-weight: bold;
    }

    .badge-green {
        background: #dcfce7;
        color: #166534;
        padding: 5px 10px;
        border-radius: 20px;
        font-weight: bold;
    }

    .badge-yellow {
        background: #fef9c3;
        color: #854d0e;
        padding: 5px 10px;
        border-radius: 20px;
        font-weight: bold;
    }

    .badge-red {
        background: #fee2e2;
        color: #991b1b;
        padding: 5px 10px;
        border-radius: 20px;
        font-weight: bold;
    }

    .tab-buttons {
        display: flex;
        gap: 10px;
        margin: 20px 0;
    }

    .tab-btn {
        background: #e5e7eb;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
    }

    .tab-btn.active {
        background: #2563eb;
        color: white;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .export-btn{
        text-decoration:none;       
        background:#ffffff;
        color:#374151;
        border:1px solid #d1d5db;
        padding:10px 16px;
        border-radius:10px;
        font-weight:600;
        font-size:14px;
        transition:all 0.2s ease;
        box-shadow:0 1px 2px rgba(0,0,0,0.04);
    }

    .export-btn:hover{
        background:#f3f4f6;
        border-color:#9ca3af;
        transform:translateY(-1px);
    }

    .filter-action{
        display:flex;
        gap:10px;
        align-items:center;
    }

    .btn-reset-filter{
        text-decoration:none;
        background:#f3f4f6;
        color:#374151;
        border:1px solid #d1d5db;
        padding:10px 16px;
        border-radius:8px;
        font-weight:600;
        white-space:nowrap;
        transition:0.2s;
    }

    .btn-reset-filter:hover{
        background:#e5e7eb;
    }

    .filter-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .filter-field label {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
    }
</style>

<h1>PRODUKTIVITAS OGI</h1>

<div class="card-box">
    <h3>Periode Aktif:</h3>
    <p>
        {{ \Carbon\Carbon::parse($periode->tanggal_awal)->translatedFormat('d-M-Y') }}
        s/d
        {{ \Carbon\Carbon::parse($periode->tanggal_akhir)->translatedFormat('d-M-Y') }}
    </p>

    <form method="GET" action="{{ route('ogi-productivity.index') }}">
        <div class="filter-row">
            <div class="filter-field">
                <label>Nama Operator</label>

                <select name="operator_id">
                    <option value="">Semua Operator</option>

                    @foreach($operators as $operator)
                        <option value="{{ $operator->id }}"
                            {{ request('operator_id') == $operator->id ? 'selected' : '' }}>
                            {{ $operator->nama_operator }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label>Mulai</label>
                <input type="text"
                       name="tanggal_awal"
                       placeholder="dd-mm-yyyy"
                       value="{{ request('tanggal_awal') ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y') : '' }}">
            </div>

            <div class="filter-field">
                <label>Sampai</label>
                <input type="text"
                       name="tanggal_akhir"
                       placeholder="dd-mm-yyyy"
                       value="{{ request('tanggal_akhir') ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y') : '' }}">
            </div>

            <div class="filter-action">
                <button type="submit" class="btn-filter">
                    Filter
                </button>

                <a href="{{ route('ogi-productivity.index') }}"
                class="btn-reset-filter">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

<div style="display:flex; gap:10px; margin-top:15px; flex-wrap:wrap;">

    <a href="{{ route('ogi-productivity.export', array_merge(request()->query(), ['type' => 'all'])) }}"
       class="export-btn">
        Export Semua
    </a>

    <a href="{{ route('ogi-productivity.export', array_merge(request()->query(), ['type' => 'general'])) }}"
       class="export-btn">
        Export General
    </a>

    <a href="{{ route('ogi-productivity.export', array_merge(request()->query(), ['type' => 'harian'])) }}"
       class="export-btn">
        Export Harian
    </a>

    <a href="{{ route('ogi-productivity.export', array_merge(request()->query(), ['type' => 'detail'])) }}"
       class="export-btn">
        Export Detail Per NUP
    </a>

</div>
<div class="tab-buttons">
    <button type="button" class="tab-btn active" data-tab="tab-general">
        Produktivitas General
    </button>
    <button type="button" class="tab-btn" data-tab="tab-harian">
        Produktivitas Harian
    </button>
    <button type="button" class="tab-btn" data-tab="tab-nup">
        Detail Per NUP
    </button>
</div>

<div id="tab-general" class="tab-content active">

<h2 class="section-title">1. Produktivitas General Per Operator</h2>

<table>
    <thead>
        <tr>
            <th>Operator</th>
            <th>Total NUP</th>
            <th>Target</th>
            <th>Produktivitas General</th>
        </tr>
    </thead>
    <tbody>
        @foreach($general as $item)
            <tr>
                <td>{{ $item['operator'] }}</td>
                <td>{{ $item['total_nup'] }}</td>
                <td>{{ $item['target'] }}</td>
                <td>
                    @php $p = $item['produktifitas']; @endphp

                    <span class="{{ $p >= 100 ? 'badge-green' : ($p >= 80 ? 'badge-yellow' : 'badge-red') }}">
                        {{ number_format($p, 1) }}%
                    </span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</div>

<div id="tab-harian" class="tab-content">

<h2 class="section-title">2. Produktivitas Harian Per Operator</h2>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Operator</th>
            <th>Aktual NUP</th>
            <th>Target Harian</th>
            <th>Produktivitas Harian</th>
        </tr>
    </thead>
    <tbody>
        @foreach($harian as $item)
            <tr>
                <td>{{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d-M-Y') }}</td>
                <td>{{ $item['operator'] }}</td>
                <td>{{ $item['total_nup'] }}</td>
                <td>{{ $item['target'] }}</td>
                <td>
                    @php $p = $item['produktifitas']; @endphp

                    <span class="{{ $p >= 100 ? 'badge-green' : ($p >= 80 ? 'badge-yellow' : 'badge-red') }}">
                        {{ number_format($p, 1) }}%
                    </span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</div>

<div id="tab-nup" class="tab-content">

<h2 class="section-title">3. Detail Produktivitas Per NUP</h2>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Operator</th>
            <th>NUP</th>
            <th>Part No</th>
            <th>Checking Bagian</th>
            <th>QTY</th>
            <th>Jumlah OP</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Waktu Jeda</th>
            <th>STD Waktu</th>
            <th>Waktu Standar</th>
            <th>Waktu Aktual</th>
            <th>Produktivitas Real</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reports as $report)
            <tr>
                <td>{{ \Carbon\Carbon::parse($report->tgl_ogi)->translatedFormat('d-M-Y') }}</td>
                <td>{{ $report->operator->nama_operator ?? '-' }}</td>
                <td>{{ $report->nupRecord->nup ?? '-' }}</td>
                <td>{{ $report->nupRecord->part_no ?? '-' }}</td>
                <td>{{ $report->checking_bagian }}</td>
                <td>{{ $report->qty_cek }}</td>
                <td>{{ $report->jumlah_op }}</td>
                <td>{{ \Carbon\Carbon::parse($report->jam_mulai)->format('H:i') }}</td>
                <td>{{ \Carbon\Carbon::parse($report->jam_selesai)->format('H:i') }}</td>
                <td>{{ $report->waktu_jeda ?? 0 }} Menit</td>
                @php
                    $real = $realProductivity->firstWhere('id', $report->id);
                @endphp

                <td>{{ $real->std_waktu ? rtrim(rtrim(number_format($real->std_waktu, 2), '0'), '.') . ' detik' : '-' }}</td>
                <td>{{ $real->waktu_standar_menit }} Menit</td>
                <td>{{ $real->waktu_aktual_menit }} Menit</td>
                <td>
                    @php $p = $real->produktifitas_real; @endphp
                    <span class="{{ $p >= 100 ? 'badge-green' : ($p >= 80 ? 'badge-yellow' : 'badge-red') }}">
                        {{ number_format($p, 1) }}%
                    </span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</div>

<script>
    
document.querySelectorAll('.tab-btn').forEach(button => {
    button.addEventListener('click', function () {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });

        this.classList.add('active');

        const target = this.dataset.tab;
        document.getElementById(target).classList.add('active');
    });
});
</script>

@endsection