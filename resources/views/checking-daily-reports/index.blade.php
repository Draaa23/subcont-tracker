    @extends('layouts.app')

    @section('content')

    <h1 style="margin-bottom:20px;">
        LAPORAN HARIAN CHECKING
    </h1>

    <input type="text"
       id="searchChecking"
       placeholder="🔍 Cari NUP, Operator, Part No, atau Tanggal..."
       style="
            width: 100%;
            margin-bottom: 18px;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
       ">

    @if(session('success'))
        <div style="
            background:#dcfce7;
            color:#166534;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
        ">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="
            background:#fee2e2;
            color:#b91c1c;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
        ">
            {{ session('error') }}
        </div>
    @endif

    <div style="
        background:white;
        padding:20px;
        border-radius:10px;
        margin-bottom:20px;
    ">

        <form id="checkingForm" action="{{ route('checking-daily-reports.store') }}" method="POST">
            @csrf

            <div style="
                display:grid;
                grid-template-columns: repeat(5, 1fr);
                gap:10px;
            ">

                <div class="nup-autocomplete-box">
                    <input
                        type="text"
                        id="nupGhost"
                        readonly
                        tabindex="-1"
                    >

                    <input
                        type="text"
                        id="nupInput"
                        placeholder="Ketik NUP"
                        autocomplete="off"
                    >
                </div>

                <!-- <datalist id="nupList">
                    @foreach($nupSources as $item)
                        <option
                            value="{{ $item['nup'] }}"
                            data-id="{{ $item['id'] }}"
                            data-part="{{ $item['part_no'] }}"
                            data-qty="{{ $item['qty'] }}"
                        >
                        </option>
                    @endforeach
                </datalist> -->

                <input type="hidden" name="nup_record_id" id="nup_record_id">

                <input
                    type="text"
                    id="part_no"
                    placeholder="PART NO"
                    readonly
                >

                <input
                    type="text"
                    id="qty_surat_jalan"
                    placeholder="QTY"
                    readonly
                >

                <div class="ghost-autocomplete-box">
                    <input
                        type="text"
                        id="operatorGhost"
                        readonly
                        tabindex="-1"
                    >

                    <input
                        type="text"
                        id="operatorInput"
                        name="operator_name"
                        placeholder="Nama OP"
                        autocomplete="off"
                    >
                </div>

                <div id="operatorData" style="display:none;">
                    @foreach($operators as $operator)
                        <span
                            data-name="{{ $operator->nama_operator }}"
                            data-id="{{ $operator->id }}">
                        </span>
                    @endforeach
                </div>

                <input
                    type="hidden"
                    name="operator_id"
                    id="operator_id"
                >

                <input type="text"
                       name="tgl_cek"
                       id="tgl_cek"
                       placeholder="dd-mm-yy"
                       autocomplete="off"
                       required>

                <input
                    type="number"
                    name="qty_cek"
                    id="qty_cek"
                    placeholder="Qty Cek"
                    required
                >

                <input
                    type="number"
                    name="jumlah_op"
                    id="jumlah_op"
                    placeholder="Jumlah OP"
                    required
                >

                <input
                    type="text"
                    id="qty_cek_per_op_display"
                    placeholder="QTY CEK/OP"
                    readonly
                >

            </div>

            <div id="duplicateOperatorBox" style="display:none; width:100%; margin-top:12px;">
                <div style="display:grid; grid-template-columns:repeat(5, 1fr); gap:10px;">
                    <input type="text" id="dup_nup" readonly>
                    <input type="text" id="dup_part_no" readonly>
                    <input type="text" id="dup_qty" readonly>

                    <div class="ghost-autocomplete-box">
                        <input type="text"
                            name="operator_id_extra[]"
                            id="operator_extra"
                            placeholder="Ketik Operator 2">

                        <input type="text"
                            id="operator_extra_ghost"
                            tabindex="-1"
                            readonly>
                    </div>

                    <input type="text" id="dup_tgl_cek" readonly>
                    <input type="text" id="dup_qty_cek" readonly>
                    <input type="text" id="dup_jumlah_op" readonly>
                    <input type="text" id="dup_qty_cek_per_op" readonly>
                </div>
            </div>

            <div style="margin-top:12px;">
                <button type="submit" id="btnSimpanChecking"class="btn-simpan">Simpan</button>
            </div>

        </form>

    </div>

    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:10px;
    ">

        <div>
            Tampilkan

            <select id="rowsPerPage">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>

            data
        </div>

        <div id="tableInfo"></div>

    </div>

    <table id="checkingTable" class="compact-table">

        <thead>
            <tr>
                <th>ID</th>
                <th style="text-align:center;">NUP</th>
                <th>PART NO</th>
                <th style="text-align:center;">TGL CEK</th>
                <th style="text-align:center;">NAMA OP</th>
                <th style="text-align:center;">QTY CEK</th>
                <th style="text-align:center;">JUMLAH OP</th>
                <th style="text-align:center;">QTY CEK/OP</th>
                <th style="text-align:center;">AKSI</th>
            </tr>
        </thead>

        <tbody> 
            @forelse($reports as $report)
                <tr data-nup="{{ $report->nupRecord->nup ?? '' }}">
                <td>{{ $report->id }}</td>

                <td style="text-align:center;">{{ $report->nupRecord->nup ?? '-' }}</td>

                <td>{{ $report->nupRecord->part_no ?? '-' }}</td>

                <td style="text-align:center;">{{ \Carbon\Carbon::parse($report->tgl_cek)->translatedFormat('d-M-Y') }}</td>

                <td style="text-align:center;">{{ $report->operator->nama_operator ?? '-' }}</td>

                <td style="text-align:center;">{{ $report->qty_cek }}</td>

                <td style="text-align:center;">{{ $report->jumlah_op }}</td>

                <td style="text-align:center;">{{ $report->qty_cek_per_op }}</td>

                <td style="text-align:center;">
                    <form action="{{ route('checking-daily-reports.destroy', $report->id) }}"
                           method="POST"
                           onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                           style="display:flex; justify-content:center; align-items:center; gap:6px;">

                        @csrf
                        @method('DELETE')

                        <button type="button"
                                onclick="window.location='{{ route('checking-daily-reports.edit', $report->id) }}'"
                                class="btn-edit">
                            Edit
                        </button>

                        <button type="submit" class="btn-danger">
                            Hapus
                        </button>

                    </form>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="9" class="text-center">
                    Tidak ada data
                </td>
            </tr>
            @endforelse
            </tbody>

    </table>

    <div id="totalQtyBox" style="
        display:none;
        justify-content:flex-end;
        align-items:center;
        margin-top:12px;
        gap:8px;
    ">

        <div style="
            padding:8px 14px;
            border:1px solid #d1d5db;
            background:#f8fafc;
            border-radius:6px;
            font-size:14px;
            font-weight:600;
            color:#374151;
        ">
            Total QTY CEK/OP =
        </div>

        <div id="totalQtyValue" style="
            min-width:90px;
            padding:8px 16px;
            border:1px solid #d1d5db;
            background:white;
            border-radius:6px;
            text-align:center;
            font-size:15px;
            font-weight:700;
            color:#2563eb;
        ">
            0
        </div>

    </div>

    <div class="pagination-box" style="margin-top:20px; justify-content:flex-end;">
        <button type="button" id="firstPage">⏮</button>
        <button type="button" id="prevPage">◀</button>

        <span style="margin:0 14px;">
            <input type="number" id="currentPageInput" value="1" min="1">
            dari <span id="totalPages">1</span>
        </span>

        <button type="button" id="nextPage">▶</button>
        <button type="button" id="lastPage">⏭</button>
    </div>

    <style>
        .nup-autocomplete-box,
        .ghost-autocomplete-box {
            position: relative;
            width: 100%;
        }

        .nup-autocomplete-box input,
        .ghost-autocomplete-box input {
            width: 100%;
            height: 42px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            font-family: inherit;
        }

        #nupGhost,
        #operatorGhost {
            position: absolute;
            inset: 0;
            color: #a3a3a3;
            background: white;
            pointer-events: none;
            z-index: 1;
        }

        #nupInput,
        #operatorInput {
            position: relative;
            z-index: 2;
            background: transparent;
            color: black;
            caret-color: black;
        }

        .ghost-autocomplete-box {
            position: relative;
        }

        .ghost-autocomplete-box input {
            width: 100%;
        }

        #operator_extra {
            position: relative;
            z-index: 2;
            background: transparent;
            color: black;
        }

        #operator_extra_ghost {
            position: absolute;
            inset: 0;
            z-index: 1;
            color: #9ca3af;
            background: white;
            pointer-events: none;
        }
    </style>

    <script>

    const qtyCek = document.getElementById('qty_cek');
    const jumlahOp = document.getElementById('jumlah_op');
    const qtyPerOpDisplay = document.getElementById('qty_cek_per_op_display');

    function hitungQtyPerOp()
    {
        const qty = parseInt(qtyCek.value) || 0;
        const op = parseInt(jumlahOp.value) || 1;

        qtyPerOpDisplay.value = Math.floor(qty / op);
    }

    qtyCek.addEventListener('input', hitungQtyPerOp);
    jumlahOp.addEventListener('input', hitungQtyPerOp);

    const nupInput = document.getElementById('nupInput');
    const nupRecordId = document.getElementById('nup_record_id');
    const partNoInput = document.getElementById('part_no');
    const qtySuratJalan = document.getElementById('qty_surat_jalan');
    const nupGhost = document.getElementById('nupGhost');

    let selectedSuggestion = null;

    nupInput.addEventListener('input', function () {

        const keyword = this.value.trim();

        nupRecordId.value = '';
        partNoInput.value = '';
        qtySuratJalan.value = '';
        nupGhost.value = '';
        selectedSuggestion = null;

        if (keyword.length < 3) {
            renderTable();
            return;
        }

        fetch(`/ajax/search-nup?q=${keyword}`)
            .then(response => response.json())
            .then(data => {

                if (data.length === 0) {
                    nupGhost.value = '';
                    selectedSuggestion = null;
                    renderTable();
                    return;
                }

                const match = data.find(item =>
                    item.nup.toLowerCase().startsWith(keyword.toLowerCase())
                );

                if (!match) {
                    nupGhost.value = '';
                    selectedSuggestion = null;
                    renderTable();
                    return;
                }

                selectedSuggestion = match;

                nupGhost.value = match.nup;

                if (keyword.toLowerCase() === match.nup.toLowerCase()) {
                    nupRecordId.value = match.id;
                    partNoInput.value = match.part_no;
                    qtySuratJalan.value = match.ok_qty;
                }

                renderTable();
            });
    });

    nupInput.addEventListener('keydown', function(e) {
        if ((e.key === 'Enter' || e.key === 'Tab' || e.key === 'ArrowRight') && selectedSuggestion) {
            e.preventDefault();

            nupInput.value = selectedSuggestion.nup;
            nupRecordId.value = selectedSuggestion.id;
            partNoInput.value = selectedSuggestion.part_no;
            qtySuratJalan.value = selectedSuggestion.ok_qty;

            nupGhost.value = '';

            currentPage = 1;
            renderTable();

            operatorInput.focus();
        }
    });

    const operatorInput = document.getElementById('operatorInput');
    const operatorIdInput = document.getElementById('operator_id');
    const operatorGhost = document.getElementById('operatorGhost');

    const operatorData = Array.from(document.querySelectorAll('#operatorData span'))
        .map(item => ({
            id: item.dataset.id,
            name: item.dataset.name
        }));

    let selectedOperator = null;

    operatorInput.addEventListener('input', function () {
        const keyword = this.value.trim().toLowerCase();

        operatorIdInput.value = '';
        operatorGhost.value = '';
        selectedOperator = null;

        if (keyword.length < 1) return;

        const match = operatorData.find(item =>
            item.name.toLowerCase().startsWith(keyword)
        );

        if (!match) return;

        selectedOperator = match;
        operatorGhost.value = match.name;

        if (keyword === match.name.toLowerCase()) {
            operatorIdInput.value = match.id;
            operatorInput.value = match.name;
            operatorGhost.value = '';
        }
    });

    operatorInput.addEventListener('keydown', function(e) {
        if ((e.key === 'Enter' || e.key === 'Tab' || e.key === 'ArrowRight') && selectedOperator) {
            e.preventDefault();

            operatorInput.value = selectedOperator.name;
            operatorIdInput.value = selectedOperator.id;
            operatorGhost.value = '';

            document.getElementById('tgl_cek').focus();
        }
    });

    operatorInput.addEventListener('blur', function () {
        if (operatorInput.value.trim() !== '' && operatorIdInput.value === '') {
            alert('Nama operator harus sesuai dari Master Operator Delima.');
            operatorInput.value = '';
            operatorGhost.value = '';
            operatorIdInput.value = '';
        }
    });

    let currentPage = 1;

    const searchChecking = document.getElementById('searchChecking');
    const rowsPerPageSelect = document.getElementById('rowsPerPage');
    const tableRows = Array.from(document.querySelectorAll('#checkingTable tbody tr'));
    const totalPagesSpan = document.getElementById('totalPages');
    const currentPageInput = document.getElementById('currentPageInput');
    const tableInfo = document.getElementById('tableInfo');

    function getFilteredRows() {
        const selectedNup = nupInput.value.trim();
        const keyword = searchChecking.value.toLowerCase();

        let filteredRows = tableRows.filter(row => {
            const rowText = row.innerText.toLowerCase();

            const matchSearch = rowText.includes(keyword);
            const matchNup = selectedNup === '' || row.dataset.nup === selectedNup;

            return matchSearch && matchNup;
        });

        if (selectedNup === '') {
            document.getElementById('totalQtyBox').style.display = 'none';
        } else {
            document.getElementById('totalQtyBox').style.display = 'flex';
        }

        return filteredRows;
    }

    function renderTable()
    {
        const rowsPerPage = parseInt(rowsPerPageSelect.value);

        const filteredRows = getFilteredRows();

        const totalRows = filteredRows.length;

        const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;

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

        tableInfo.textContent =
            `Menampilkan ${Math.min(end, totalRows)} dari ${totalRows} data`;

        hitungTotalQty(filteredRows);
    }

    function hitungTotalQty(filteredRows)
    {
        let total = 0;

        filteredRows.forEach(row => {
            const qtyCekPerOp = parseInt(row.cells[7]?.innerText) || 0;
            total += qtyCekPerOp;
        });

        document.getElementById('totalQtyValue').innerText = total;
    }

    searchChecking.addEventListener('input', function () {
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

        currentPage = parseInt(totalPagesSpan.textContent);

        renderTable();

    });

    currentPageInput.addEventListener('change', function () {

        currentPage = parseInt(this.value);

        renderTable();

    });

    renderTable();

    const formFields = [
        document.getElementById('nupInput'),
        document.getElementById('operatorInput'),
        document.querySelector('input[name="tgl_cek"]'),
        document.getElementById('qty_cek'),
        document.getElementById('jumlah_op'),
        document.getElementById('btnSimpanChecking'),
    ];

    formFields.forEach((field, index) => {
        field.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();

                if (field.hasAttribute('required') && field.value.trim() === '') {
                    field.focus();
                    return;
                }

                const nextField = formFields[index + 1];

                if (nextField) {
                    nextField.focus();
                } else {
                    document.getElementById('btnSimpanChecking').click();
                }
            }
        });
    });

    function validateCheckingForm() {
        if (document.getElementById('nup_record_id').value === '') {
            alert('NUP belum valid atau belum terdaftar.');
            return false;
        }

        if (document.getElementById('operator_id').value === '') {
            alert('Operator belum valid atau belum terdaftar.');
            return false;
        }

        return true;
    }

    const operatorExtraInput = document.getElementById('operator_extra');
    const operatorExtraGhost = document.getElementById('operator_extra_ghost');

    function getOperatorList() {
        return Array.from(document.querySelectorAll('#operatorData span')).map(item => ({
            id: item.dataset.id,
            name: item.dataset.name
        }));
    }

    function updateOperatorExtraGhost() {
        const value = operatorExtraInput.value.toUpperCase();
        const operators = getOperatorList();

        if (!value) {
            operatorExtraGhost.value = '';
            return;
        }

        const match = operators.find(op => op.name.toUpperCase().startsWith(value));

        if (match) {
            operatorExtraGhost.value = value + match.name.substring(value.length);
        } else {
            operatorExtraGhost.value = '';
        }
    }

    operatorExtraInput.addEventListener('input', updateOperatorExtraGhost);

    operatorExtraInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            const operators = getOperatorList();
            const value = this.value.toUpperCase();

            const match = operators.find(op => op.name.toUpperCase().startsWith(value));

            if (!match) {
                alert('Nama Operator 2 tidak ditemukan di Master Operator Delima.');
                return;
            }

            this.value = match.name;
            operatorExtraGhost.value = '';

            document.getElementById('btnSimpanChecking').focus();
        }
    });
    </script>

    <script>
    const tglCekInput = document.getElementById('tgl_cek');

    tglCekInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            let value = this.value.trim();
            const parts = value.split('-');

            if (parts.length !== 3) {
                alert('Format tanggal harus dd-mm-yy, contoh: 02-05-26');
                return;
            }

            let day = parts[0].padStart(2, '0');
            let month = parts[1].padStart(2, '0');
            let year = parts[2];

            if (year.length === 2) {
                year = '20' + year;
            }

            this.value = `${day}-${month}-${year}`;

            document.getElementById('qty_cek').focus();
        }
    });
    </script>

    <script>
    const checkingJumlahOpInput = document.getElementById('jumlah_op');
    const checkingDuplicateBox = document.getElementById('duplicateOperatorBox');
    const checkingOperatorExtra = document.getElementById('operator_extra');

    function updateDuplicateCheckingBox() {
        const jumlahOp = parseInt(checkingJumlahOpInput.value) || 0;
        const qtyCek = parseInt(document.getElementById('qty_cek').value) || 0;

        if (jumlahOp >= 2) {
            checkingDuplicateBox.style.display = 'block';
            checkingOperatorExtra.required = true;

            const qtyDasar = Math.floor(qtyCek / jumlahOp);
            const sisaQty = qtyCek % jumlahOp;

            document.getElementById('qty_cek_per_op_display').value =
                qtyDasar + (sisaQty > 0 ? 1 : 0);

            document.getElementById('dup_nup').value = document.getElementById('nupInput').value;
            document.getElementById('dup_part_no').value = document.getElementById('part_no').value;
            document.getElementById('dup_qty').value = document.getElementById('qty_surat_jalan').value;
            document.getElementById('dup_tgl_cek').value = document.getElementById('tgl_cek').value;
            document.getElementById('dup_qty_cek').value = document.getElementById('qty_cek').value;
            document.getElementById('dup_jumlah_op').value = document.getElementById('jumlah_op').value;
            document.getElementById('dup_qty_cek_per_op').value = qtyDasar;
        } else {
            checkingDuplicateBox.style.display = 'none';
            checkingOperatorExtra.required = false;
            checkingOperatorExtra.value = '';
        }
    }

    checkingJumlahOpInput.addEventListener('input', updateDuplicateCheckingBox);
    document.getElementById('qty_cek').addEventListener('input', updateDuplicateCheckingBox);
    document.getElementById('tgl_cek').addEventListener('input', updateDuplicateCheckingBox);
    </script>

    <script>
    document.getElementById('jumlah_op').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            updateDuplicateCheckingBox();

            const jumlahOp = parseInt(this.value) || 0;

            if (jumlahOp >= 2) {
                document.getElementById('operator_extra').focus();
            } else {
                document.getElementById('btnSimpanChecking').focus();
            }
        }
    });

    document.getElementById('operator_extra').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            document.getElementById('btnSimpanChecking').focus();
        }
    });
    </script>

    @endsection