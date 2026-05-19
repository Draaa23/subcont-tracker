@extends('layouts.app')

@section('content')
<body>
    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
    ">

        <h1 style="margin:0;">
            SURAT JALAN PABRIK
        </h1>

        <div style="
            display:flex;
            justify-content:flex-end;
            align-items:center;
            margin-bottom:16px;
        ">
            <form action="{{ route('nup-records.import') }}"
                method="POST"
                enctype="multipart/form-data"
                style="
                        display:flex;
                        align-items:center;
                        gap:10px;
                        margin:0;
                ">

                @csrf

                <input type="file"
                       name="file"
                       accept=".csv,.xlsx,.xls"
                       required>

                <button type="submit"
                        style="
                            background:#3867e8;
                            color:white;
                            border:none;
                            border-radius:6px;
                            padding:8px 18px;
                            font-size:14px;
                            height:38px;
                            cursor:pointer;
                        ">
                    Import CSV
                </button>

            </form>
        </div>

    </div>

    <input type="text"
       id="searchNup"
       placeholder="🔍 Cari NUP, Part No, atau Tanggal Masuk..."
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
    <form action="{{ route('nup-records.store') }}" method="POST">

        @csrf

        <div style="margin-bottom:20px;">

            <input type="text" name="nup" placeholder="NUP" required>

            <input type="text" name="part_no" placeholder="PART NO" required>

            <input type="number" name="ok_qty" placeholder="QTY Surat Jalan" required>

            <input type="date" name="tgl_masuk" required>

            <button type="submit">Simpan</button>

        </div>

    </form>
    </div>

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

    <table id="nupTable">
        <thead>
            <tr>
                <th style="text-align:center;">ID</th>
                <th style="text-align:center;">NUP</th>
                <th style="text-align:center;">PART NO</th>
                <th style="text-align:center;">QTY</th>
                <th style="text-align:center;">TGL SURAT JALAN</th>
                <th style="text-align:center;">Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($nupRecords as $item)

            <tr class="{{ $item->sumber == 'inline_mawar' ? 'inline-mawar-row' : '' }}">
                <td style="text-align:center;">{{ $item->id }}</td>
                <td style="text-align:center;">{{ $item->nup }}</td>
                <td style="text-align:center;">{{ $item->part_no }}</td>
                <td style="text-align:center;">{{ $item->ok_qty }}</td>
                <td style="text-align:center;">{{ \Carbon\Carbon::parse($item->tgl_masuk)->format('d-M-Y') }}</td>

                <td style="text-align:center;">

                    <form action="{{ route('nup-records.destroy', $item->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">

                        @csrf
                        @method('DELETE')
                        
                        <button type="button"
                            onclick="openEditModal(
                                '{{ $item->id }}',
                                '{{ $item->nup }}',
                                '{{ $item->part_no }}',
                                '{{ $item->ok_qty }}',
                                '{{ $item->tgl_masuk }}'
                            )">
                            Edit
                        </button>
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="6">Belum ada data</td>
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

    <div id="editModal" 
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
            display:flex;
            justify-content:flex-end;
            align-items:center;
            margin-bottom:20px;
            height:auto;
            padding:0;
        ">

            <h2>Edit Data NUP</h2>

            <form id="editForm" method="POST">

                @csrf
                @method('PUT')

                <input type="text" name="nup" id="edit_nup" required>
                <br><br>

                <input type="text" name="part_no" id="edit_part_no" required>
                <br><br>

                <input type="number" name="ok_qty" id="edit_ok_qty" required>
                <br><br>

                <input type="date" name="tgl_masuk" id="edit_tgl_masuk" required>
                <br><br>

                <button type="submit">Update</button>

                <button type="button" onclick="closeEditModal()">
                    Batal
                </button>

            </form>
        </div>
    </div>

    <script>

    function openEditModal(id, nup, part_no, ok_qty, tgl_masuk)
    {
        document.getElementById('editModal').style.display = 'flex';

        document.getElementById('edit_nup').value = nup;
        document.getElementById('edit_part_no').value = part_no;
        document.getElementById('edit_ok_qty').value = ok_qty;
        document.getElementById('edit_tgl_masuk').value = tgl_masuk;

        document.getElementById('editForm').action =
            '/nup-records/' + id;
    }

    function closeEditModal()
    {
        document.getElementById('editModal').style.display = 'none';
    }

    </script>

    <script>
    const searchNup = document.getElementById('searchNup');
    const rowsPerPageSelect = document.getElementById('rowsPerPage');
    const tableRows = Array.from(document.querySelectorAll('#nupTable tbody tr'));
    const totalPagesSpan = document.getElementById('totalPages');
    const currentPageInput = document.getElementById('currentPageInput');

    let currentPage = 1;

    function getFilteredRows() {
        const keyword = searchNup.value.toLowerCase().trim();

        return tableRows.filter(row => {
            const rowText = row.innerText.toLowerCase();
            return rowText.includes(keyword);
        });
    }

    function renderNupTable() {
        const rowsPerPage = parseInt(rowsPerPageSelect.value);
        const filteredRows = getFilteredRows();
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage) || 1;

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        tableRows.forEach(row => {
            row.style.display = 'none';
        });

        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;

        filteredRows.slice(start, end).forEach(row => {
            row.style.display = '';
        });

        totalPagesSpan.innerText = totalPages;
        currentPageInput.value = currentPage;
    }

    searchNup.addEventListener('input', function () {
        currentPage = 1;
        renderNupTable();
    });

    rowsPerPageSelect.addEventListener('change', function () {
        currentPage = 1;
        renderNupTable();
    });

    document.getElementById('firstPage').addEventListener('click', function () {
        currentPage = 1;
        renderNupTable();
    });

    document.getElementById('prevPage').addEventListener('click', function () {
        currentPage--;
        renderNupTable();
    });

    document.getElementById('nextPage').addEventListener('click', function () {
        currentPage++;
        renderNupTable();
    });

    document.getElementById('lastPage').addEventListener('click', function () {
        const rowsPerPage = parseInt(rowsPerPageSelect.value);
        const filteredRows = getFilteredRows();

        currentPage = Math.ceil(filteredRows.length / rowsPerPage) || 1;
        renderNupTable();
    });

    currentPageInput.addEventListener('change', function () {
        currentPage = parseInt(this.value) || 1;
        renderNupTable();
    });

    renderNupTable();
    </script>

    <script>
    let currentPage = 1;

    const rowsPerPageSelect = document.getElementById('rowsPerPage');
    const tableRows = Array.from(document.querySelectorAll('#nupTable tbody tr'));
    const totalPagesSpan = document.getElementById('totalPages');
    const currentPageInput = document.getElementById('currentPageInput');

    function renderTable() {
        const rowsPerPage = parseInt(rowsPerPageSelect.value);
        const totalRows = tableRows.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        tableRows.forEach(row => row.style.display = 'none');

        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;

        tableRows.slice(start, end).forEach(row => {
            row.style.display = '';
        });

        totalPagesSpan.textContent = totalPages;
        currentPageInput.value = currentPage;
    }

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
        currentPage = parseInt(totalPagesSpan.textContent);
        renderTable();
    });

    currentPageInput.addEventListener('change', function () {
        currentPage = parseInt(this.value);
        renderTable();
    });

    renderTable();
    </script>

    <style>
        .inline-mawar-row td {
            color: #eab308 !important;
            font-weight: 700;
        }
    </style>

@endsection