@extends('layouts.app')

@section('content')

<h1>SURAT JALAN INLINE MAWAR</h1>

<input type="text"
       id="searchInlineMawar"
       placeholder="🔍 Cari NUP, Part No, Tanggal, atau Keterangan..."
       style="
            width: 100%;
            margin-bottom: 18px;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
       ">

<div class="form-card">
    <form action="{{ route('inline-mawar-records.store') }}" method="POST">
        @csrf

        <input type="text" name="nup" placeholder="NUP" required>

        <input type="text" name="part_no" placeholder="PART NO" required>

        <input type="number" name="qty" placeholder="QTY Surat Jalan" required>

        <input type="date" name="tgl_surat_jalan" required>

        <input type="text" name="keterangan" placeholder="Keterangan">

        <button type="submit">Simpan</button>
    </form>
</div>

<table id="inlineMawarTable">
    <thead>
        <tr>
            <th style="text-align:center;">ID</th>
            <th style="text-align:center;">NUP</th>
            <th style="text-align:center;">PART NO</th>
            <th style="text-align:center;">QTY</th>
            <th style="text-align:center;">TGL SURAT JALAN</th>
            <th style="text-align:center;">KETERANGAN</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($inlineRecords as $item)
            <tr>
                <td style="text-align:center;">{{ $item->id }}</td>
                <td style="text-align:center;">{{ $item->nup }}</td>
                <td style="text-align:center;">{{ $item->part_no }}</td>
                <td style="text-align:center;">{{ $item->ok_qty }}</td>
                <td style="text-align:center;">{{ $item->tgl_masuk }}</td>
                <td style="text-align:center;">{{ $item->keterangan }}</td>
                <td style="text-align:center;">
                    <button type="button"
                        onclick="openEditInlineModal(
                            '{{ $item->id }}',
                            '{{ $item->nup }}',
                            '{{ $item->part_no }}',
                            '{{ $item->ok_qty }}',
                            '{{ $item->tgl_masuk }}',
                            '{{ $item->keterangan }}'
                        )">
                        Edit
                    </button>

                    <form action="{{ route('inline-mawar-records.destroy', $item->id) }}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data surat jalan inline Mawar ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Belum ada data surat jalan inline Mawar</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div id="editInlineModal"
style="
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
justify-content:center;
align-items:center;
z-index:999;
">

<div style="
background:white;
padding:30px;
border-radius:10px;
width:550px;
">

<h2>Edit Surat Jalan Inline Mawar</h2>

<form id="editInlineForm" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nup" id="edit_inline_nup" required>
    <br><br>

    <input type="text" name="part_no" id="edit_inline_part_no" required>
    <br><br>

    <input type="number" name="qty" id="edit_inline_qty" required>
    <br><br>

    <input type="date" name="tgl_surat_jalan" id="edit_inline_tgl_surat_jalan" required>
    <br><br>

    <input type="text" name="keterangan" id="edit_inline_keterangan">
    <br><br>

    <button type="submit">Update</button>

    <button type="button" onclick="closeEditInlineModal()">Batal</button>
</form>

</div>
</div>

<script>
function openEditInlineModal(id, nup, part_no, qty, tgl_surat_jalan, keterangan)
{
    document.getElementById('editInlineModal').style.display = 'flex';

    document.getElementById('edit_inline_nup').value = nup;
    document.getElementById('edit_inline_part_no').value = part_no;
    document.getElementById('edit_inline_qty').value = qty;
    document.getElementById('edit_inline_tgl_surat_jalan').value = tgl_surat_jalan;
    document.getElementById('edit_inline_keterangan').value = keterangan;

    document.getElementById('editInlineForm').action =
        '/inline-mawar-records/' + id;
}

function closeEditInlineModal()
{
    document.getElementById('editInlineModal').style.display = 'none';
}

const searchInlineMawar = document.getElementById('searchInlineMawar');
const inlineRows = document.querySelectorAll('#inlineMawarTable tbody tr');

searchInlineMawar.addEventListener('input', function () {
    const keyword = this.value.toLowerCase();

    inlineRows.forEach(row => {
        const rowText = row.innerText.toLowerCase();

        if (rowText.includes(keyword)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>

@endsection