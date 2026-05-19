@extends('layouts.app')

@section('content')

    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
    ">
        <h1 style="margin:0;">MASTER OPERATOR</h1>

        <form action="{{ route('operators.import') }}"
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
       id="searchOperator"
       placeholder="🔍 Cari nama operator..."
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
    <form action="{{ route('operators.store') }}" method="POST">
        @csrf

        <input type="text" name="nama_operator" placeholder="Nama Operator" required>

        <button type="submit">Simpan</button>
    </form>
    </div>

    <br><br>

    <div style="margin: 0px 0;">
        Tampilkan
        <select id="rowsPerPage" style="padding:8px 14px; border-radius:6px; border:1px solid #cbd5e1;">
            <option value="5">5</option>
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
        </select>
        data
    </div>

    <table id="operatorTable" border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th style="text-align:center;">ID</th>
                <th style="text-align:center;">SUBCONT</th>
                <th style="text-align:center;">NAMA OPERATOR</th>
                <th style="text-align:center;">AKSI</th>
            </tr>
        </thead>

        <tbody>
        @forelse($operators as $operator)
            <tr>
                <td style="text-align:center;">{{ $operator->id }}</td>
                <td style="text-align:center;">{{ $operator->subcont->nama_subcont ?? '-' }}</td>
                <td style="text-align:center;">{{ $operator->nama_operator }}</td>
                <td style="text-align:center;">
                    <form action="{{ route('operators.destroy', $operator->id) }}"
                           method="POST"
                           onsubmit="return confirm('Apakah Anda yakin ingin menghapus data operator ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="button"
                            onclick="openEditOperatorModal(
                                '{{ $operator->id }}',
                                '{{ $operator->nama_operator }}'
                            )">
                            Edit
                        </button>
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">
                    Belum ada data operator
                </td>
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

<div id="editOperatorModal" 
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

        <h2>Edit Data Operator</h2>

        <form id="editOperatorForm" method="POST">
            @csrf
            @method('PUT')

            <input type="text"
                   name="nama_operator"
                   id="edit_nama_operator"
                   required>

            <br><br>

            <button type="submit">Update</button>

            <button type="button" onclick="closeEditOperatorModal()">
                Batal
            </button>
        </form>
    </div>
</div>

<script>
function openEditOperatorModal(id, nama_operator)
{
    document.getElementById('editOperatorModal').style.display = 'flex';
    document.getElementById('edit_nama_operator').value = nama_operator;
    document.getElementById('editOperatorForm').action = '/operators/' + id;
}

function closeEditOperatorModal()
{
    document.getElementById('editOperatorModal').style.display = 'none';
}
</script>
<script>
    let currentPage = 1;

    const searchOperator = document.getElementById('searchOperator');
    const rowsPerPageSelect = document.getElementById('rowsPerPage');
    const tableRows = Array.from(document.querySelectorAll('#operatorTable tbody tr'));
    const totalPagesSpan = document.getElementById('totalPages');
    const currentPageInput = document.getElementById('currentPageInput');

    function getFilteredRows() {
        const keyword = searchOperator.value.toLowerCase();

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

    searchOperator.addEventListener('input', function () {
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