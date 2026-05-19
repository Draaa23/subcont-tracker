@extends('layouts.app')

@section('content')

@php
    \Carbon\Carbon::setLocale('id');
@endphp

<h1 style="margin-bottom:20px;">DATABASE OGI</h1>

<form method="GET" class="filter-box">
    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Cari NUP, Part No, Operator, Keterangan..."
           class="filter-input search-input">

    <input type="date"
           name="tanggal_awal"
           value="{{ request('tanggal_awal') }}"
           class="filter-input">

    <input type="date"
           name="tanggal_akhir"
           value="{{ request('tanggal_akhir') }}"
           class="filter-input">

    <button type="submit" class="filter-btn btn-blue">
        Filter
    </button>
    <a href="{{ route('database-ogi.index') }}" class="filter-btn btn-gray">
        Reset
    </a>

    <a href="{{ route('database-ogi.export', request()->query()) }}" class="filter-btn btn-green">
        Download Excel
    </a>
</form>

<div style="background:white; padding:20px; border-radius:12px; overflow-x:auto;">
    <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">
        <thead style="background:#e5e7eb;">
            <tr>
                <th style="text-align:center;">ID</th>
                <th style="text-align:center;">NUP</th>
                <th style="text-align:center;">PART NO</th>
                <th style="text-align:center;">CHECKING BAGIAN</th>
                <th style="text-align:center;">OPERATOR</th>
                <th style="text-align:center;white-space: nowrap;min-width:120px;">TGL OGI</th>
                <th style="text-align:center;">QTY CEK</th>
                <th style="text-align:center;">JUMLAH OP</th>
                <th style="text-align:center;">QTY OGI/OP</th>
                <th style="text-align:center;">JAM MULAI</th>
                <th style="text-align:center;">JAM SELESAI</th>
                <th style="text-align:center;">WAKTU OGI</th>
                <th style="text-align:center;">WAKTU JEDA</th>
                <th style="text-align:center;">KETERANGAN</th>
            </tr>
        </thead>

        <tbody>
            @forelse($dataOgi as $item)
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="text-align:center;">{{ $item->id }}</td>
                    <td style="text-align:center;">{{ $item->nupRecord->nup ?? '-' }}</td>
                    <td style="text-align:center;">{{ $item->nupRecord->part_no ?? '-' }}</td>
                    <td style="text-align:center;">{{ $item->checking_bagian ?? '-' }}</td>
                    <td style="text-align:center;">{{ $item->operator->nama_operator ?? '-' }}</td>
                    <td style="text-align:center;">{{ \Carbon\Carbon::parse($item->tgl_ogi)->translatedFormat('d-M-Y') }}</td>
                    <td style="text-align:center;">{{ $item->qty_cek }}</td>
                    <td style="text-align:center;">{{ $item->jumlah_op }}</td>
                    <td style="text-align:center;">{{ $item->qty_ogi_per_op }}</td>
                    <td style="text-align:center;">{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}</td>
                    <td style="text-align:center;">{{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</td>
                    <td style="text-align:center;">{{ rtrim(rtrim(number_format($item->waktu_ogi, 2, '.', ''), '0'), '.') }} Jam</td>
                    <td style="text-align:center;">{{ $item->waktu_jeda }}</td>
                    <td style="text-align:center;">{{ $item->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="14" style="text-align:center;">Belum ada data OGI.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-box" style="margin-top:20px;">
        <a class="page-btn" href="{{ $dataOgi->url(1) }}">⏮</a>

        @if ($dataOgi->onFirstPage())
            <button class="page-btn" type="button" disabled>◀</button>
        @else
            <a class="page-btn" href="{{ $dataOgi->previousPageUrl() }}">◀</a>
        @endif

        <input type="text" value="{{ $dataOgi->currentPage() }}" readonly>

        <span>dari {{ $dataOgi->lastPage() }}</span>

        @if ($dataOgi->hasMorePages())
            <a class="page-btn" href="{{ $dataOgi->nextPageUrl() }}">▶</a>
        @else
            <button class="page-btn" type="button" disabled>▶</button>
        @endif

        <a class="page-btn" href="{{ $dataOgi->url($dataOgi->lastPage()) }}">⏭</a>
    </div>
</div>

<style>
    .pagination-box {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pagination-box .page-btn {
        width: 32px;
        height: 32px;
        background: #2563eb;
        color: white !important;
        border: none;
        border-radius: 6px;
        text-decoration: none !important;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .pagination-box .page-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .pagination-box input {
        width: 45px;
        height: 32px;
        text-align: center;
        border: 1px solid #ccc;
        border-radius: 6px;
    }
</style>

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
    box-sizing: border-box;
    font-size: 14px;
    cursor: pointer;
}

.btn-blue {
    background: #2563eb;
}

.btn-gray {
    background: #6b7280;
}

.btn-green {
    background: #16a34a;
}
</style>

@endsection