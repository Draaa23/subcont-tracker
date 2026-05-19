@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">VALIDASI NUP DELIMA</h1>

<form method="GET" class="filter-box">
    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Cari NUP atau Part No..."
           class="filter-input search-input">

    <select name="status" class="filter-input">
        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>Semua Status</option>
        <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
        <option value="Belum Selesai" {{ $status == 'Belum Selesai' ? 'selected' : '' }}>Belum Selesai</option>
        <option value="Lebih Input" {{ $status == 'Lebih Input' ? 'selected' : '' }}>Lebih Input</option>
    </select>

    <button type="submit" class="filter-btn btn-blue">Filter</button>

    <a href="{{ route('validasi-nup-ogi.index') }}" class="filter-btn btn-gray">
        Reset
    </a>
</form>

@if($activePeriod)
    <div style="margin-bottom:12px; font-weight:600; color:#374151;">
        Periode aktif:
        {{ \Carbon\Carbon::parse($activePeriod->tanggal_awal)->translatedFormat('d-M-Y') }}
        s/d
        {{ \Carbon\Carbon::parse($activePeriod->tanggal_akhir)->translatedFormat('d-M-Y') }}
    </div>
@else
    <div style="margin-bottom:12px; color:red; font-weight:600;">
        Belum ada periode aktif. Silakan aktifkan periode terlebih dahulu di Master Periode.
    </div>
@endif

<div style="background:white; padding:20px; border-radius:12px; overflow-x:auto;">
    <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">
        <thead style="background:#e5e7eb;">
            <tr>
                <th style="text-align:center;">ID</th>
                <th style="text-align:center;">NUP</th>
                <th style="text-align:center;">PART NO</th>
                <th style="text-align:center;">QTY SURAT JALAN</th>
                <th style="text-align:center;">
                    TOTAL QTY CEK

                    <a href="{{ request()->fullUrlWithQuery([
                        'sort' => 'total_qty_ogi',
                        'direction' => request('sort') == 'total_qty_ogi' && request('direction') == 'desc' ? 'asc' : 'desc'
                    ]) }}" class="sort-icon">

                        @if(request('sort') == 'total_qty_ogi')
                            {{ request('direction') == 'asc' ? '▲' : '▼' }}
                        @else
                            ⇅
                        @endif
                    </a>
                </th>

                <th style="text-align:center;">
                    SISA QTY

                    <a href="{{ request()->fullUrlWithQuery([
                        'sort' => 'sisa_qty',
                        'direction' => request('sort') == 'sisa_qty' && request('direction') == 'desc' ? 'asc' : 'desc'
                    ]) }}" class="sort-icon">

                        @if(request('sort') == 'sisa_qty')
                            {{ request('direction') == 'asc' ? '▲' : '▼' }}
                        @else
                            ⇅
                        @endif
                    </a>
                </th>

                <th style="text-align:center;"> 
                    STATUS

                    <a href="{{ request()->fullUrlWithQuery([
                        'sort' => 'status',
                        'direction' => request('sort') == 'status' && request('direction') == 'desc' ? 'asc' : 'desc'
                    ]) }}" class="sort-icon">

                        @if(request('sort') == 'status')
                            {{ request('direction') == 'asc' ? '▲' : '▼' }}
                        @else
                            ⇅
                        @endif
                    </a>
                </th>
            </tr>
        </thead>

        <tbody>
            @forelse($dataValidasi as $item)
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="text-align:center;">{{ $item->id }}</td>
                    <td style="text-align:center;">{{ $item->nup }}</td>
                    <td style="text-align:center;">{{ $item->part_no }}</td>
                    <td style="text-align:center;">{{ $item->qty_surat_jalan }}</td>
                    <td style="text-align:center;">{{ $item->total_qty_cek }}</td>
                    <td style="text-align:center;">{{ $item->sisa_qty }}</td>
                    <td style="text-align:center;">
                        @if($item->status == 'Selesai')
                            <span style="color:green; font-weight:bold;">Selesai</span>
                        @elseif($item->status == 'Belum Selesai')
                            <span style="color:#d97706; font-weight:bold;">Belum Selesai</span>
                        @else
                            <span style="color:red; font-weight:bold;">Lebih Input</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data validasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
.filter-box {
    background:white;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:center;
}

.filter-input {
    height:42px;
    padding:0 12px;
    border:1px solid #ccc;
    border-radius:8px;
    box-sizing:border-box;
}

.search-input {
    width:320px;
}

.filter-btn {
    height:42px;
    padding:0 16px;
    border:none;
    border-radius:8px;
    color:white;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    box-sizing:border-box;
    font-size:14px;
    cursor:pointer;
}

.btn-blue {
    background:#2563eb;
}

.btn-gray {
    background:#6b7280;
}

.sort-icon {
    text-decoration: none;
    color: #6b7280;
    margin-left: 5px;
    font-size: 13px;
    transition: 0.2s;
}

.sort-icon:hover {
    color: #2563eb;
}

@endsection