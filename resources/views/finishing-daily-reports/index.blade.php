@extends('layouts.app')

@section('content')
<h1>LAPORAN HARIAN FINISHING</h1>

<input type="text" id="searchInput" placeholder="🔍 Cari NUP, Operator, Part No, atau Tanggal..."
    style="width:100%; padding:14px; margin-bottom:20px; border:1px solid #cbd5e1; border-radius:8px;">

<div class="form-card">
    <form action="{{ route('finishing-daily-reports.store') }}" method="POST" id="finishingForm">
        @csrf

        <input type="text" name="nup" id="nup" placeholder="Ketik NUP" required>
        <input type="text" name="part_no" id="part_no" placeholder="PART NO" readonly>
        <input type="number" name="qty" id="qty" placeholder="QTY" readonly>
        <input type="text" name="nama_op" id="nama_op" placeholder="Nama OP" required>
        <input type="date" name="tgl_cek" id="tgl_cek" required>

        <input type="number" name="qty_cek" id="qty_cek" placeholder="Qty Cek" required>
        <input type="number" name="jumlah_op" id="jumlah_op" placeholder="Jumlah OP" required>
        <input type="number" name="qty_cek_op" id="qty_cek_op" placeholder="QTY CEK/OP" readonly>

        <button type="submit" id="btnSimpan">Simpan</button>
    </form>
</div>

<br>

<div>
    Tampilkan
    <select id="rowsPerPage">
        <option value="5">5</option>
        <option value="10">10</option>
        <option value="25">25</option>
        <option value="50">50</option>
    </select>
    data
</div>

<style>
    .table-wrapper {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .report-table thead {
        background: #e5e7eb;
    }

    .report-table th {
        padding: 14px 10px;
        text-align: center;
        font-weight: bold;
        border-bottom: 1px solid #777;
    }

    .report-table td {
        padding: 14px 10px;
        text-align: center;
        border-bottom: 1px solid #e5e7eb;
    }

    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .aksi-wrapper {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
    }

    .btn-edit {
        background: #2563eb;
        color: white;
        border: none;
        padding: 9px 16px;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-hapus {
        background: #dc2626;
        color: white;
        border: none;
        padding: 9px 16px;
        border-radius: 6px;
        cursor: pointer;
    }
</style>

<div class="table-wrapper">
    <table id="reportTable" class="report-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>NUP</th>
            <th>PART NO</th>
            <th>TGL CEK</th>
            <th>NAMA OP</th>
            <th>QTY CEK</th>
            <th>JUMLAH OP</th>
            <th>QTY CEK/OP</th>
            <th>AKSI</th>
        </tr>
    </thead>
    <tbody>
        @forelse($reports as $report)
        <tr>
            <td>{{ $report->id }}</td>
            <td>{{ $report->nup }}</td>
            <td>{{ $report->part_no }}</td>
            <td>{{ \Carbon\Carbon::parse($report->tgl_cek)->format('d-M-Y') }}</td>
            <td>{{ $report->nama_op }}</td>
            <td>{{ $report->qty_cek }}</td>
            <td>{{ $report->jumlah_op }}</td>
            <td>{{ $report->qty_cek_op }}</td>
            <td>
                <button type="button"
                    onclick="editData('{{ $report->id }}','{{ $report->nup }}','{{ $report->part_no }}','{{ $report->qty }}','{{ $report->tgl_cek }}','{{ $report->nama_op }}','{{ $report->qty_cek }}','{{ $report->jumlah_op }}','{{ $report->qty_cek_op }}')">
                    Edit
                </button>

                <form action="{{ route('finishing-daily-reports.destroy', $report->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9">Belum ada data</td>
        </tr>
        @endforelse
    </tbody>
    </table>
</div>
<br>

{{ $reports->links() }}

<script>
let form = document.getElementById('finishingForm');
let originalAction = form.action;
let originalMethod = 'POST';

document.getElementById('nup').addEventListener('change', function () {
    let nup = this.value;

    fetch(`/ajax/search-nup?q=${nup}`)
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                document.getElementById('part_no').value = data[0].part_no;
                document.getElementById('qty').value = data[0].ok_qty;
            }
        });
});

document.getElementById('qty_cek').addEventListener('input', hitungQtyCekOp);
document.getElementById('jumlah_op').addEventListener('input', hitungQtyCekOp);

function hitungQtyCekOp() {
    let qtyCek = parseInt(document.getElementById('qty_cek').value) || 0;
    let jumlahOp = parseInt(document.getElementById('jumlah_op').value) || 0;

    document.getElementById('qty_cek_op').value = jumlahOp > 0 ? Math.floor(qtyCek / jumlahOp) : '';
}

function editData(id, nup, part_no, qty, tgl_cek, nama_op, qty_cek, jumlah_op, qty_cek_op) {
    form.action = `/finishing-daily-reports/${id}`;

    if (!document.getElementById('methodInput')) {
        let methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        methodInput.id = 'methodInput';
        form.appendChild(methodInput);
    }

    document.getElementById('nup').value = nup;
    document.getElementById('part_no').value = part_no;
    document.getElementById('qty').value = qty;
    document.getElementById('tgl_cek').value = tgl_cek;
    document.getElementById('nama_op').value = nama_op;
    document.getElementById('qty_cek').value = qty_cek;
    document.getElementById('jumlah_op').value = jumlah_op;
    document.getElementById('qty_cek_op').value = qty_cek_op;

    document.getElementById('btnSimpan').innerText = 'Update';
}

const inputs = [
    'nup',
    'nama_op',
    'tgl_cek',
    'qty_cek',
    'jumlah_op',
    'btnSimpan'
];

inputs.forEach((id, index) => {
    document.getElementById(id).addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            if (index < inputs.length - 1) {
                document.getElementById(inputs[index + 1]).focus();
            } else {
                form.submit();
            }
        }
    });
});

document.getElementById('searchInput').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#reportTable tbody tr');

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>
@endsection