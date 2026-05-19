@extends('layouts.app')

@section('content')

<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
">
    <h1 style="margin:0;">PART NO MAWAR</h1>

    <form action="{{ route('part-no-mawars.import') }}"
          method="POST"
          enctype="multipart/form-data"
          style="display:flex; gap:10px; align-items:center;">
        @csrf

        <input type="file" name="file" required>

        <button type="submit">
            Import CSV
        </button>
    </form>
</div>

<input type="text"
       id="searchPart"
       placeholder="🔍 Cari Part No, Harga Pabrik, atau Harga Delima..."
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
    <form action="{{ route('part-no-mawars.store') }}" method="POST">
        @csrf

        <input type="text" name="part_no" placeholder="PART NO" required>

        <input type="number" step="0.01" name="harga_pabrik" placeholder="Harga Pabrik">

        <input type="number" step="0.01" name="harga_mawar" placeholder="Harga Delima">

        <button type="submit">Simpan</button>
    </form>
</div>

<br><br>

<div style="margin: 18px 0;">
    Tampilkan
    <select id="rowsPerPage" style="padding:8px 14px; border-radius:6px; border:1px solid #cbd5e1;">
        <option value="5">5</option>
        <option value="10">10</option>
        <option value="25">25</option>
        <option value="50">50</option>
    </select>
    data
</div>

<table id="partTable" border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th style="text-align:center;">ID</th>
            <th style="text-align:center;">PART NO</th>
            <th style="text-align:center;">HARGA PABRIK</th>
            <th style="text-align:center;">HARGA MAWAR</th>
            <th style="text-align:center;">AKSI</th>
        </tr>
    </thead>

    <tbody>
        @forelse($parts as $part)
            <tr>
                <td style="text-align:center;">{{ $part->id }}</td>
                <td style="text-align:center;">{{ $part->part_no }}</td>
                <td style="text-align:center;">{{ $part->harga_pabrik !== null ? rtrim(rtrim(number_format($part->harga_pabrik, 2), '0'), '.') : '-' }}</td>
                <td style="text-align:center;">{{ $part->harga_mawar !== null ? rtrim(rtrim(number_format($part->harga_mawar, 2), '0'), '.') : '-' }}</td>
                <td style="text-align:center;">
                    <form action="{{ route('part-no-mawars.destroy', $part->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="button"
                            onclick="openEditPartModal(
                                '{{ $part->id }}',
                                '{{ $part->part_no }}',
                                '{{ $part->harga_pabrik }}',
                                '{{ $part->harga_mawar }}'
                            )">
                            Edit
                        </button>

                        <button type="submit" class="btn-danger">
                            Hapus
                        </button>
                    </form>
                </td></td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada data Part No Mawar</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="pagination-box" style="margin-top:20px;">
    <button type="button" id="firstPage">⏮</button>
    <button type="button" id="prevPage">◀</button>

    <span style="margin:0 14px;">
        <input type="number" id="currentPageInput" value="1" min="1">
        dari <span id="totalPages">1</span>
    </span>

    <button type="button" id="nextPage">▶</button>
    <button type="button" id="lastPage">⏭</button>
</div>

<div id="editPartModal" 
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
        width:500px;
    ">

        <h2>Edit Part No Mawar</h2>

        <form id="editPartForm" method="POST">
            @csrf
            @method('PUT')

            <input type="text" name="part_no" id="edit_part_no" required>
            <br><br>

            <input type="number" step="0.01" name="harga_pabrik" id="edit_harga_pabrik">
            <br><br>

            <input type="number" step="0.01" name="harga_mawar" id="edit_harga_mawar">
            <br><br>

            <button type="submit">Update</button>

            <button type="button" onclick="closeEditPartModal()">
                Batal
            </button>
        </form>
    </div>
</div>

<script>
function openEditPartModal(id, part_no, harga_pabrik, harga_mawar)
{
    document.getElementById('editPartModal').style.display = 'flex';
    document.getElementById('edit_part_no').value = part_no;
    document.getElementById('edit_harga_pabrik').value = harga_pabrik;
    document.getElementById('edit_harga_mawar').value = harga_mawar;
    document.getElementById('editPartForm').action = '/part-no-mawars/' + id;
}

function closeEditPartModal()
{
    document.getElementById('editPartModal').style.display = 'none';
}
</script>

<script>
let currentPage = 1;

const searchPart = document.getElementById('searchPart');
const rowsPerPageSelect = document.getElementById('rowsPerPage');
const tableRows = Array.from(document.querySelectorAll('#partTable tbody tr'));
const totalPagesSpan = document.getElementById('totalPages');
const currentPageInput = document.getElementById('currentPageInput');

function getFilteredRows() {
    const keyword = searchPart.value.toLowerCase();

    return tableRows.filter(row => {
        return row.innerText.toLowerCase().includes(keyword);
    });
}

function renderTable() {
    const rowsPerPage = parseInt(rowsPerPageSelect.value);
    const filteredRows = getFilteredRows();
    const totalPages = Math.ceil(filteredRows.length / rowsPerPage) || 1;

    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    tableRows.forEach(row => row.style.display = 'none');

    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;

    filteredRows.slice(start, end).forEach(row => {
        row.style.display = '';
    });

    totalPagesSpan.textContent = totalPages;
    currentPageInput.value = currentPage;
}

searchPart.addEventListener('input', function () {
    currentPage = 1;
    renderTable();
});

rowsPerPageSelect.addEventListener('change', function () {
    currentPage = 1;
    renderTable();
});

document.getElementById('firstPage').addEventListener('click', function () {
    currentPage = 1;
    renderTable();
});

document.getElementById('prevPage').addEventListener('click', function () {
    currentPage--;
    renderTable();
});

document.getElementById('nextPage').addEventListener('click', function () {
    currentPage++;
    renderTable();
});

document.getElementById('lastPage').addEventListener('click', function () {
    currentPage = 999999;
    renderTable();
});

currentPageInput.addEventListener('change', function () {
    currentPage = parseInt(this.value) || 1;
    renderTable();
});

renderTable();
</script>

@endsection