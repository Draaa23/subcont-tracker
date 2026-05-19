@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">DASHBOARD OGI</h1>

@if($activePeriod)
    <div style="margin-bottom:25px; font-weight:600; color:#374151;">
        Periode aktif:
        {{ \Carbon\Carbon::parse($activePeriod->tanggal_awal)->translatedFormat('d-M-Y') }}
        s/d
        {{ \Carbon\Carbon::parse($activePeriod->tanggal_akhir)->translatedFormat('d-M-Y') }}
    </div>
@else
    <div style="margin-bottom:25px; color:red; font-weight:600;">
        Belum ada periode aktif. Silakan aktifkan periode terlebih dahulu di Master Periode.
    </div>
@endif

<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:30px;">
    <div class="card-box">
        <h3>Total NUP</h3>
        <h1>{{ $totalNup }}</h1>
    </div>

    <div class="card-box">
        <h3>Target Per Operator</h3>
        <h1>{{ $target }}</h1>
    </div>

    <div class="card-box">
        <h3>Operator Teraktif</h3>
        <h2>{{ $topOperator?->operator?->nama_operator ?? '-' }}</h2>
        <p>{{ $topOperator?->total_nup ?? 0 }} NUP</p>
    </div>

    <div class="card-box">
        <h3>Belum Target</h3>
        <h1>{{ $underTarget }}</h1>
    </div>
</div>

<div style="background:white; padding:20px; border-radius:12px; margin-bottom:30px;">
    <h2 style="margin-bottom:20px;">Ranking Operator OGI</h2>

    @forelse($operatorStats as $index => $item)
        @php
            $percent = $target > 0 ? min(($item->total_nup / $target) * 100, 100) : 0;
        @endphp

        <div class="ranking-ogi-item {{ $index >= 3 ? 'ranking-hidden' : '' }}" style="margin-bottom:20px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                <strong>{{ $index + 1 }}. {{ $item->operator->nama_operator ?? '-' }}</strong>
                <span>{{ $item->total_nup }} NUP</span>
            </div>

            <div style="width:100%; background:#e5e7eb; border-radius:999px; height:16px; overflow:hidden;">
                <div style="width:{{ $percent }}%; background:#4361ee; height:100%;"></div>
            </div>
        </div>
    @empty
        <p>Belum ada data OGI pada periode ini.</p>
    @endforelse

    @if($operatorStats->count() > 3)
        <button type="button" id="toggleRankingOgi" class="btn-toggle-ranking">
            Lihat selengkapnya
        </button>
    @endif
</div>

<table border="1" cellpadding="10" cellspacing="0" width="100%" style="background:white;">
    <thead>
        <tr>
            <th style="text-align:center;">RANK</th>
            <th style="text-align:center;">OPERATOR</th>
            <th style="text-align:center;">TOTAL NUP</th>
            <th style="text-align:center;">TARGET</th>
            <th style="text-align:center;">PRODUKTIVITAS</th>
        </tr>
    </thead>

    <tbody>
        @forelse($operatorStats as $index => $item)
            <tr>
                <td style="text-align:center;">{{ $index + 1 }}</td>
                <td>{{ $item->operator->nama_operator ?? '-' }}</td>
                <td style="text-align:center;">{{ $item->total_nup }}</td>
                <td style="text-align:center;">{{ $target }}</td>
                <td style="text-align:center;">
                    @php
                        $produktifitas = $target > 0
                            ? round(($item->total_nup / $target) * 100, 1)
                            : 0;
                    @endphp

                    {{ $produktifitas }}%
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center;">Belum ada data</td>
            </tr>
        @endforelse
    </tbody>
</table>

<style>
.card-box {
    background:white;
    padding:25px;
    border-radius:14px;
}
.card-box h3 {
    margin-bottom:15px;
}

.ranking-hidden {
    display: none;
}

.btn-toggle-ranking {
    margin-top: 5px;
    padding: 9px 14px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}
</style>

<script>
const toggleBtn = document.getElementById('toggleRankingOgi');

toggleBtn?.addEventListener('click', function () {

    const hiddenItems = document.querySelectorAll('.ranking-ogi-item');

    if (this.dataset.open === 'true') {

        hiddenItems.forEach((item, index) => {
            if (index >= 3) {
                item.classList.add('ranking-hidden');
            }
        });

        this.innerText = 'Lihat selengkapnya';
        this.dataset.open = 'false';

    } else {

        hiddenItems.forEach(item => {
            item.classList.remove('ranking-hidden');
        });

        this.innerText = 'Tampilkan lebih sedikit';
        this.dataset.open = 'true';
    }
});
</script>

@endsection