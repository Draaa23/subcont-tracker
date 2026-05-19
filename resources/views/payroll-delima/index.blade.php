@extends('layouts.app')

@section('content')

@php
    \Carbon\Carbon::setLocale('id');

    function rupiah($value) {
        return number_format($value, 0, ',', '.');
    }
@endphp

<h1 style="margin-bottom:20px;">PAYROLL DELIMA</h1>

@if($activePeriod)
    <p style="font-weight:bold; margin-bottom:15px;">
        Periode aktif:
        {{ \Carbon\Carbon::parse($activePeriod->tanggal_awal)->translatedFormat('d-M-Y') }}
        s/d
        {{ \Carbon\Carbon::parse($activePeriod->tanggal_akhir)->translatedFormat('d-M-Y') }}
    </p>
@else
    <div style="background:#fee2e2; color:#b91c1c; padding:10px; border-radius:8px; margin-bottom:15px;">
        Belum ada periode aktif.
    </div>
@endif

<form method="GET" class="filter-box">
    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Cari NUP, Part No, Operator..."
           class="filter-input search-input">

    <input type="date"
           name="tanggal_awal"
           value="{{ request('tanggal_awal') }}"
           class="filter-input">

    <input type="date"
           name="tanggal_akhir"
           value="{{ request('tanggal_akhir') }}"
           class="filter-input">

    <button type="submit" class="filter-btn btn-blue">Filter</button>

    <a href="{{ route('payroll-delima.index') }}" class="filter-btn btn-gray">Reset</a>
</form>

<div class="tab-box">
    <button type="button"
            class="tab-btn active"
            id="btn-detail"
            onclick="showPayrollTab('detail')">
        Rincian Payroll
    </button>

    <button type="button"
            class="tab-btn"
            id="btn-rekap"
            onclick="showPayrollTab('rekap')">
        Rekap Operator
    </button>
</div>

{{-- TAB DETAIL --}}
<div id="tab-detail" class="tab-content">

    <div class="section-card">
        <div class="table-header-action">
            <h2>Rincian Payroll per NUP</h2>

            <a href="{{ route('payroll-delima.export-detail', request()->query()) }}" class="btn-green">
                Download Excel
            </a>
        </div>

        <div style="overflow-x:auto;">
            <table width="100%" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PART NO</th>
                        <th>NUP</th>
                        <th>TGL MASUK</th>
                        <th>TGL CEK</th>
                        <th>OPERATOR</th>
                        <th>QTY CEK/OP</th>
                        <th>HARGA PABRIK</th>
                        <th>HARGA DELIMA</th>
                        <th>GAJI PABRIK</th>
                        <th>GAJI OP</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payrollDetails as $item)
                        <tr>
                            <td style="text-align:center;">{{ $item->id }}</td>

                            <td style="text-align:center;">
                                {{ $item->part_no }}
                            </td>

                            <td style="text-align:center;">
                                {{ $item->nup }}
                            </td>

                            <td style="text-align:center;">
                                {{ $item->tgl_masuk
                                    ? \Carbon\Carbon::parse($item->tgl_masuk)->translatedFormat('d-M-Y')
                                    : '-' }}
                            </td>

                            <td style="text-align:center;">
                                {{ \Carbon\Carbon::parse($item->tgl_cek)->translatedFormat('d-M-Y') }}
                            </td>

                            <td style="text-align:center;">
                                {{ $item->operator }}
                            </td>

                            <td style="text-align:center;">
                                {{ $item->qty_cek_per_op }}
                            </td>

                            <td style="text-align:center;">
                                {{ rupiah($item->harga_pabrik) }}
                            </td>

                            <td style="text-align:center;">
                                {{ rupiah($item->harga_delima) }}
                            </td>

                            <td style="text-align:center;">
                                {{ rupiah($item->gaji_pabrik) }}
                            </td>

                            <td style="text-align:center; font-weight:bold; color:#2563eb;">
                                {{ rupiah($item->gaji_op) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" style="text-align:center;">
                                Belum ada rincian payroll.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- TAB REKAP --}}
<div id="tab-rekap" class="tab-content" style="display:none;">

    <div class="section-card">
        <div class="table-header-action">
            <h2>Rekap Total Gaji Operator</h2>

            <a href="{{ route('payroll-delima.export-rekap', request()->query()) }}" class="btn-green">
                Download Excel
            </a>
        </div>

        <table width="100%" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th style="text-align:center;">NO</th>
                    <th style="text-align:center;">OPERATOR</th>
                    <th style="text-align:center;">TOTAL GAJI PABRIK</th>
                    <th style="text-align:center;">TOTAL GAJI OP</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rekapOperator as $index => $item)
                    <tr>
                        <td style="text-align:center;">
                            {{ $index + 1 }}
                        </td>

                        <td style="text-align:center;">
                            {{ $item->operator }}
                        </td>

                        <td style="text-align:center;">
                            {{ rupiah($item->total_gaji_pabrik) }}
                        </td>

                        <td style="text-align:center; font-weight:bold; color:#2563eb;">
                            {{ rupiah($item->total_gaji_op) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            Belum ada data rekap.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<style>
.filter-box {
    background: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}

.filter-input {
    height: 42px;
    padding: 0 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-sizing: border-box;
}

.search-input {
    width: 320px;
}

.filter-btn {
    height: 42px;
    padding: 0 16px;
    border: none;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-blue {
    background: #2563eb;
}

.btn-gray {
    background: #6b7280;
}

.section-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 22px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.section-card h2 {
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 20px;
}

.section-card table {
    border-collapse: collapse;
}

.section-card th {
    background: #e5e7eb;
    text-align: center;
}

.section-card td,
.section-card th {
    border-bottom: 1px solid #ddd;
    padding: 10px;
}

.table-header-action {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.table-header-action h2 {
    margin: 0;
}

.btn-green {
    height: 38px;
    padding: 0 14px;
    background: #16a34a;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    font-size: 14px;
    font-weight: 600;
}
</style>

<script>
function showPayrollTab(tab)
{
    const detailTab = document.getElementById('tab-detail');
    const rekapTab = document.getElementById('tab-rekap');

    const detailBtn = document.getElementById('btn-detail');
    const rekapBtn = document.getElementById('btn-rekap');

    detailTab.style.display = 'none';
    rekapTab.style.display = 'none';

    detailBtn.classList.remove('active-tab');
    rekapBtn.classList.remove('active-tab');

    if (tab === 'detail') {
        detailTab.style.display = 'block';
        detailBtn.classList.add('active-tab');
    }

    if (tab === 'rekap') {
        rekapTab.style.display = 'block';
        rekapBtn.classList.add('active-tab');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('btn-detail')
        .classList.add('active-tab');
});
</script>

<style>
.tab-box{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.tab-btn{
    padding:10px 18px;
    border:none;
    border-radius:10px;
    background:#d1d5db;
    cursor:pointer;
    font-weight:bold;
    transition:0.2s;
}

.tab-btn:hover{
    background:#9ca3af;
    color:white;
}

.active-tab{
    background:#2563eb !important;
    color:white !important;
}
</style>

@endsection