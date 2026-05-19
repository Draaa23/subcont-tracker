@extends('layouts.app')

@section('content')

<h1 class="settings-title">SETTINGS SYSTEM</h1>

<div class="settings-section">
    <div class="section-header">
        <h2>Setting Checking Bagian OGI</h2>
        <p>Kelola daftar proses utama dan proses tambahan untuk dropdown Checking Bagian.</p>
    </div>

    <form action="{{ route('ogi-checking-processes.store') }}" method="POST" class="form-box">
        @csrf

        <input type="text" name="nama_proses" placeholder="Nama proses, contoh: OGS" required>

        <select name="tipe" required>
            <option value="">Pilih Tipe</option>
            <option value="utama">Proses Utama</option>
            <option value="tambahan">Proses Tambahan</option>
        </select>

        <button type="submit">Simpan Proses</button>
    </form>

    <div class="table-box">
        <table width="100%" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NAMA PROSES</th>
                    <th>TIPE</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse($checkingProcesses as $process)
                    <tr>
                        <td>{{ $process->id }}</td>
                        <td>{{ $process->nama_proses }}</td>
                        <td>{{ strtoupper($process->tipe) }}</td>
                        <td>
                            <form action="{{ route('ogi-checking-processes.destroy', $process->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-red" onclick="return confirm('Hapus proses ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">Belum ada data checking bagian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="settings-section">
    <div class="section-header">
        <h2>Setting Periode</h2>
        <p>Kelola periode aktif yang digunakan pada laporan harian.</p>
    </div>

    <form action="{{ route('settings.store') }}" method="POST" class="form-box">
        @csrf

        <input type="text" name="nama_periode" placeholder="Nama Periode, contoh: Mei 2026" required>
        <input type="text" id="tanggal_awal" name="tanggal_awal" placeholder="02-05-26" required>
        <input type="text" id="tanggal_akhir" name="tanggal_akhir" placeholder="02-05-26" required>

        <button type="submit" id="btnSimpanPeriode">Simpan</button>
    </form>

    <div class="table-box">
        <table width="100%" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NAMA PERIODE</th>
                    <th>TANGGAL AWAL</th>
                    <th>TANGGAL AKHIR</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse($periods as $period)
                    <tr>
                        <td>{{ $period->id }}</td>
                        <td>{{ $period->nama_periode }}</td>
                        <td>{{ \Carbon\Carbon::parse($period->tanggal_awal)->translatedFormat('d-M-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($period->tanggal_akhir)->translatedFormat('d-M-Y') }}</td>
                        <td>
                            @if($period->is_active)
                                <span style="color:green; font-weight:bold;">Aktif</span>
                            @else
                                <span style="color:#6b7280;">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            @if(!$period->is_active)
                                <form action="{{ route('settings.activate', $period->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-blue">Aktifkan</button>
                                </form>
                            @endif

                            <form action="{{ route('settings.destroy', $period->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-red" onclick="return confirm('Hapus periode ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">Belum ada periode.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="settings-section">
    <div class="section-header">
        <h2>Hari Libur Manual</h2>
        <p>Hari libur ini akan mengurangi target produktivitas OGI.</p>
    </div>

    <form action="{{ route('period-holidays.store') }}" method="POST" class="form-box">
        @csrf

        <input type="text"
               name="tanggal_libur"
               placeholder="Tanggal Libur, contoh: 17-08-26"
               required>

        <input type="text"
               name="keterangan"
               placeholder="Keterangan, contoh: Libur Nasional">

        <button type="submit">
            Simpan Libur
        </button>
    </form>

    <div class="table-box">
        <table width="100%" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>TANGGAL LIBUR</th>
                    <th>KETERANGAN</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse($holidays as $holiday)
                    <tr>
                        <td>{{ $holiday->id }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($holiday->tanggal_libur)->translatedFormat('d-M-Y') }}
                        </td>

                        <td>
                            {{ $holiday->keterangan ?? '-' }}
                        </td>

                        <td>
                            <form action="{{ route('period-holidays.destroy', $holiday->id) }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn-red"
                                        onclick="return confirm('Hapus hari libur ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            Belum ada hari libur manual.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
.settings-title {
    margin-bottom: 22px;
    font-size: 30px;
    font-weight: 800;
}

.settings-section {
    background: white;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.section-header {
    margin-bottom: 16px;
}

.section-header h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
}

.section-header p {
    margin: 5px 0 0;
    color: #6b7280;
    font-size: 13px;
}

.form-box {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.form-box input,
.form-box select {
    height: 42px;
    padding: 0 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    min-width: 190px;
}

.form-box button,
.btn-blue,
.btn-red {
    height: 42px;
    padding: 0 16px;
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
}

.form-box button,
.btn-blue {
    background: #2563eb;
}

.btn-red {
    background: #dc2626;
}

.table-box {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
}

.table-box table {
    border-collapse: collapse;
}

.table-box th {
    background: #f3f4f6;
    font-size: 13px;
}

.table-box td,
.table-box th {
    border-bottom: 1px solid #e5e7eb;
    text-align: center;
    padding: 12px;
}

.table-box tbody tr:last-child td {
    border-bottom: none;
}
</style>

<script>
function formatTanggalPeriode(input) {
    let value = input.value.trim();
    let parts = value.split('-');

    if (parts.length !== 3) return;

    let day = parts[0].padStart(2, '0');
    let month = parts[1].padStart(2, '0');
    let year = parts[2];

    if (year.length === 2) {
        year = '20' + year;
    }

    input.value = `${day}-${month}-${year}`;
}

document.getElementById('tanggal_awal').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        formatTanggalPeriode(this);
        document.getElementById('tanggal_akhir').focus();
    }
});

document.getElementById('tanggal_akhir').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        formatTanggalPeriode(this);
        document.getElementById('btnSimpanPeriode').focus();
    }
});
</script>

@endsection