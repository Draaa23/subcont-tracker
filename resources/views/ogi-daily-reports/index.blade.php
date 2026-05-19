    @extends('layouts.app')

    @php
    \Carbon\Carbon::setLocale('id');

    $checkingProcessTypes = $checkingProcesses->pluck('tipe', 'nama_proses');
    @endphp

    @section('content')

    <h1>LAPORAN HARIAN OGI</h1>

    <input type="text"
        id="searchOgi"
        placeholder="🔍 Cari NUP, Operator, Part No, atau Keterangan..."
        style="
                width: 100%;
                margin-bottom: 18px;
                padding: 12px;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                font-size: 14px;
                box-sizing: border-box;
        ">

    @if(session('error'))
    @if ($errors->any())
        <div style="color:red; margin-bottom:10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
        <div style="color:red; margin-bottom:10px;">
            {{ session('error') }}
        </div>
    @endif

    <div id="operatorErrorPopup" style="
        display:none;
        background:#dc2626;
        color:white;
        padding:12px 18px;
        border-radius:8px;
        margin-bottom:15px;
        font-weight:bold;
        width:max-content;
    ">
    </div>

    <div class="form-card">
    <form id="ogiForm" action="{{ route('ogi-daily-reports.store') }}" method="POST" novalidate>

        @csrf

        <div class="ghost-autocomplete-box">
            <input type="text" id="nupGhost" readonly tabindex="-1">

            <input type="text"
                id="nup_input"
                placeholder="Ketik NUP"
                autocomplete="off">
        </div>

        <input type="hidden" name="nup_record_id" id="nup_record_id">

        <!-- <datalist id="nupList">
            @foreach($nupSources as $item)
                <option value="{{ $item['nup'] }}"></option>
            @endforeach
        </datalist> -->

        <input type="text" id="part_no_display" placeholder="PART NO" readonly>

        <input type="text"
            id="ok_qty_display"
            placeholder="OK QTY"
            readonly>

        <div class="ghost-autocomplete-box">
            <input type="text" id="checkingGhost" readonly tabindex="-1">

            <input type="text"
                id="checking_bagian"
                name="checking_bagian"
                placeholder="Checking Bagian"
                autocomplete="off">

            <div id="checkingDropdown" class="autocomplete-dropdown"></div>
        </div>    

        <div class="ghost-autocomplete-box">
            <input type="text" id="operatorGhost" readonly tabindex="-1">

            <input type="text"
                id="operator_input"
                placeholder="Ketik Operator"
                autocomplete="off">
        </div>

        <div id="checkingData" style="display:none;">
            @foreach($checkingProcesses as $process)
                <span data-name="{{ $process->nama_proses }}"></span>
            @endforeach
        </div>

        <div id="operatorData" style="display:none;">
            @foreach($operators as $operator)
                <span
                    data-id="{{ $operator->id }}"
                    data-name="{{ $operator->nama_operator }}">
                </span>
            @endforeach
        </div>

        <input type="hidden" name="operator_id" id="operator_id">

        <input type="text"
            id="tgl_ogi"
            name="tgl_ogi"
            placeholder="dd-mm-yy"
            autocomplete="off">

        <input type="number"
            id="qty_cek"
            name="qty_cek"
            placeholder="QTY CEK">

        <input type="number"
            id="jumlah_op"
            name="jumlah_op"
            placeholder="Jumlah OP">

        <input type="text"
            id="qty_ogi_per_op_display"
            placeholder="QTY OGI/OP"
            readonly>   

        <input type="text"
            id="jam_mulai"
            name="jam_mulai"
            placeholder="07.30 / 07:30">

        <input type="text"
            id="jam_selesai"
            name="jam_selesai"
            placeholder="07.30 / 07:30">

        <input type="text"
            id="waktu_ogi_display"
            placeholder="WAKTU OGI"
            readonly>

        <input type="number"
            step="1"
            min="0"
            id="waktu_jeda"
            name="waktu_jeda"
            placeholder="Waktu Jeda / Menit">

        <input type="text"
            id="keterangan"
            name="keterangan"
            placeholder="Keterangan">

        <div id="duplicateOperatorBox" style="display:none; width:100%; gap:8px; flex-wrap:wrap;">
            <input type="text" class="dup-input" id="dup_nup" placeholder="NUP" readonly>
            <input type="text" class="dup-input" id="dup_part_no" placeholder="PART NO" readonly>
            <input type="text" class="dup-input" id="dup_ok_qty" placeholder="OK QTY" readonly>
            <input type="text" class="dup-input" id="dup_checking_bagian" placeholder="Checking Bagian" readonly>

            <div class="ghost-autocomplete-box dup-input">
                <input type="text" id="operatorGhost2" readonly tabindex="-1">

                <input type="text"
                    id="operator_input_2"
                    placeholder="Ketik Operator 2"
                    autocomplete="off">
            </div>

            <input type="hidden" name="operator_id_extra[]" id="operator_id_2">

            <input type="text" id="dup_tgl_ogi" placeholder="TGL OGI" readonly>
            <input type="text" id="dup_qty_cek" placeholder="QTY CEK" readonly>
            <input type="text" id="dup_jumlah_op" placeholder="Jumlah OP" readonly>
            <input type="text" id="dup_qty_ogi_per_op" placeholder="QTY OGI/OP" readonly>
            <input type="text" id="dup_jam_mulai" placeholder="Jam Mulai" readonly>
            <input type="text" id="dup_jam_selesai" placeholder="Jam Selesai" readonly>
            <input type="text" id="dup_waktu_ogi" placeholder="Waktu OGI" readonly>
            <input type="text" id="dup_waktu_jeda" placeholder="Waktu Jeda" readonly>
            <input type="text" id="dup_keterangan" placeholder="Keterangan" readonly>
        </div>

        <button type="submit" id="btnSimpanOgi">
            Simpan
        </button>

    </form>
    </div>

    <br><br>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
        <div>
            Tampilkan
            <select id="rowsPerPage" style="padding:6px; border-radius:6px;">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            data
        </div>

        <div id="tableInfo" style="font-size:14px;"></div>
    </div>

    <div style="width:100%; overflow-x:auto;">
    <table id="ogiTable" class="compact-table">
        <thead>
            <tr>
                <th style="text-align:center;">ID</th>
                <th style="text-align:center;">NUP</th>
                <th style="text-align:center;">PART NO</th>
                <th style="text-align:center;">CHECKING BAGIAN</th>
                <th style="text-align:center;">OPERATOR</th>
                <th style="text-align:center;">TGL OGI</th>
                <th style="text-align:center;">QTY CEK</th>
                <th style="text-align:center;">JUMLAH OP</th>
                <th style="text-align:center;">QTY OGI/OP</th>
                <th style="text-align:center;">JAM MULAI</th>
                <th style="text-align:center;">JAM SELESAI</th>
                <th style="text-align:center;">WAKTU OGI</th>
                <th style="text-align:center;">WAKTU JEDA</th>
                <th style="text-align:center;">KETERANGAN</th>
                <th style="text-align:center;">AKSI</th>
            </tr>
        </thead>

        <tbody>

        @forelse($reports as $report)

        @php
            $checkingTipe = $checkingProcessTypes[$report->checking_bagian] ?? 'utama';
        @endphp

        <tr 
            data-nup="{{ $report->nupRecord->nup }}"
            data-checking-tipe="{{ $checkingTipe }}"
            class="{{ $checkingTipe === 'tambahan' ? 'row-tambahan' : '' }}"
        >

            <td style="text-align:center;">{{ $report->id }}</td>

            <td style="text-align:center;">{{ $report->nupRecord->nup }}</td>

            <td style="text-align:center;">{{ $report->nupRecord->part_no }}</td>

            <td style="text-align:center;">{{ $report->checking_bagian }}</td>

            <td style="text-align:center;">{{ $report->operator->nama_operator }}</td>

            <td style="text-align:center;">{{ \Carbon\Carbon::parse($report->tgl_ogi)->translatedFormat('d-M-Y') }}</td>

            <td style="text-align:center;">{{ $report->qty_cek }}</td>

            <td style="text-align:center;">{{ $report->jumlah_op }}</td>

            <td style="text-align:center;">{{ $report->qty_ogi_per_op }}</td>

            <td style="text-align:center;">
                {{ \Carbon\Carbon::parse($report->jam_mulai)->format('H:i') }}
            </td>

            <td style="text-align:center;">
                {{ \Carbon\Carbon::parse($report->jam_selesai)->format('H:i') }}
            </td>

            <td style="text-align:center;">
                @php
                    $jam = floatval($report->waktu_ogi);
                    $totalMenit = round($jam * 60);
                @endphp

                @if($totalMenit < 60)
                    {{ $totalMenit }} Menit
                @else
                    {{ rtrim(rtrim(number_format($report->waktu_ogi, 2), '0'), '.') }} Jam
                @endif
            </td>

            <td style="text-align:center;">{{ $report->waktu_jeda }}</td>

            <td style="text-align:center;">{{ $report->keterangan }}</td>

            <td style="text-align:center;">

                <form action="{{ route('ogi-daily-reports.destroy', $report->id) }}" method="POST" class="delete-form">

                    @csrf
                    @method('DELETE')

                    <button type="button"
                        onclick="openEditOgiModal(
                        '{{ $report->id }}',
                        '{{ $report->nup_record_id }}',
                        '{{ $report->operator_id }}',
                        '{{ $report->checking_bagian }}',
                        '{{ $report->tgl_ogi }}',
                        '{{ $report->qty_cek }}',
                        '{{ $report->jumlah_op }}',
                        '{{ $report->jam_mulai }}',
                        '{{ $report->jam_selesai }}',
                        '{{ $report->waktu_jeda }}',
                        '{{ $report->keterangan }}'
                        )">
                        Edit
                        </button>
                    <button type="submit" class="btn-danger">Hapus</button>
                </form>

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="15">
                Belum ada laporan OGI
            </td>
        </tr>

        @endforelse

    </table>
    </div>

    <div id="totalQtyBox" style="
        display:none;
        justify-content:flex-end;
        align-items:center;
        margin-top:12px;
        gap:8px;
        flex-wrap:wrap;
    ">
        <div class="total-label">
            Total QTY OGI/OP Tanpa Tambahan =
        </div>

        <div id="totalQtyUtamaValue" class="total-value">
            0
        </div>

        <div class="total-label">
            Total QTY OGI/OP Keseluruhan =
        </div>

        <div id="totalQtyAllValue" class="total-value">
            0
        </div>
    </div>

    <div class="pagination-box" style="margin-top:20px;">
        <button type="button" id="firstPage">⏮</button>
        <button type="button" id="prevPage">◀</button>

        <span style="margin:0 3px;">
            <input type="number" id="currentPageInput" value="1" min="1">
            dari <span id="totalPages">1</span>
        </span>

        <button type="button" id="nextPage">▶</button>
        <button type="button" id="lastPage">⏭</button>
    </div>

    <style>
    .row-tambahan td {
        background: #fef3c7 !important;
    }    
    .ghost-autocomplete-box {
        position: relative;
        display: inline-block;
        vertical-align: middle;
        width: 190px;
    }

    .ghost-autocomplete-box input {
        width: 190px;
        height: 40px;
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
        color: #9ca3af;
        background: white;
        pointer-events: none;
        z-index: 1;
    }

    #nup_input,
    #operator_input {
        position: relative;
        z-index: 2;
        background: transparent;
        color: black;
        caret-color: black;
    }

    #operatorGhost2 {
        position: absolute;
        inset: 0;
        color: #9ca3af;
        background: white;
        pointer-events: none;
        z-index: 1;
    }

    #operator_input_2 {
        position: relative;
        z-index: 2;
        background: transparent;
        color: black;
    }

    .form-card form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 8px;
        align-items: center;
    }

    .form-card form > input,
    .form-card form > .ghost-autocomplete-box {
        width: 190px !important;
        height: 40px;
        margin: 0 !important;
    }

    .form-card form > input {
        box-sizing: border-box;
    }

    .ghost-autocomplete-box input {
        width: 190px !important;
        height: 40px;
    }

    .dup-input {
        width: 190px !important;
        height: 44px !important;
        box-sizing: border-box;
    }

    #duplicateOperatorBox input {
        width: 190px;
        height: 44px;
        box-sizing: border-box;
    }

    #duplicateOperatorBox .ghost-autocomplete-box {
        position: relative;
        padding: 0 !important;
    }

    #operatorGhost2,
    #operator_input_2 {
        width: 100% !important;
        height: 38px !important;
    }

    #checkingGhost {
        position: absolute;
        inset: 0;
        color: #9ca3af;
        background: white;
        pointer-events: none;
        z-index: 1;
    }

    #checking_bagian {
        position: relative;
        z-index: 2;
        background: transparent;
        color: black;
        caret-color: black;
    }

    .autocomplete-dropdown {
        display: none;
        position: absolute;
        top: 42px;
        left: 0;
        width: 190px;
        background: white;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        z-index: 20;
        max-height: 180px;
        overflow-y: auto;
    }

    .autocomplete-item {
        padding: 8px 10px;
        cursor: pointer;
        font-size: 13px;
    }

    .autocomplete-item:hover,
    .autocomplete-item.active {
        background: #eff6ff;
    }

    .total-label {
        padding: 8px 14px;
        border: 1px solid #d1d5db;
        background: #f8fafc;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .total-value {
        min-width: 90px;
        padding: 8px 16px;
        border: 1px solid #d1d5db;
        background: white;
        border-radius: 6px;
        text-align: center;
        font-size: 15px;
        font-weight: 700;
        color: #2563eb;
    }

    .success-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        justify-content: center;
        align-items: center;
        z-index: 10000;
    }

    .success-modal.show {
        display: flex;
    }

    .success-modal-box {
        background: white;
        padding: 28px;
        border-radius: 16px;
        width: 360px;
        text-align: center;
        box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        animation: popIn .25s ease;
    }

    .success-check {
        display: none;
        font-size: 42px;
        color: #16a34a;
        font-weight: bold;
    }

    .delete-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .delete-modal.show {
        display: flex;
    }

    .delete-modal-box {
        background: white;
        padding: 24px;
        border-radius: 14px;
        width: 360px;
        text-align: center;
        box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        animation: popIn .2s ease;
    }

    @keyframes popIn {
        from {
            opacity: 0;
            transform: scale(.92);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .delete-modal-box h3 {
        margin-bottom: 10px;
    }

    .delete-modal-box p {
        margin-bottom: 20px;
        color: #555;
    }

    .delete-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    .btn-cancel {
        background: #6b7280;
        color: white;
        border: none;
        padding: 9px 18px;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-confirm {
        background: #dc2626;
        color: white;
        border: none;
        padding: 9px 18px;
        border-radius: 8px;
        cursor: pointer;
    }

    .delete-loading {
        margin: 15px 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        color: #333;
    }

    .spinner {
        width: 28px;
        height: 28px;
        border: 4px solid #ddd;
        border-top: 4px solid #dc2626;
        border-radius: 50%;
        animation: spin .8s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
    </style>

    <script>
        const qtyCek = document.getElementById('qty_cek');
        const jumlahOp = document.getElementById('jumlah_op');
        const qtyOgiPerOpDisplay = document.getElementById('qty_ogi_per_op_display');

        function hitungQtyPerOp() {
            let qty = parseInt(qtyCek.value) || 0;
            let op = parseInt(jumlahOp.value) || 0;

            if (op > 0) {
                let qtyDasar = Math.floor(qty / op);
                let sisaQty = qty % op;

                qtyOgiPerOpDisplay.value = qtyDasar + (sisaQty > 0 ? 1 : 0);
            } else {
                qtyOgiPerOpDisplay.value = '';
            }

            updateDuplicateOperatorBox();
        }

        qtyCek.addEventListener('input', hitungQtyPerOp);
        jumlahOp.addEventListener('input', hitungQtyPerOp);

        const jamMulai = document.getElementById('jam_mulai');
        const jamSelesai = document.getElementById('jam_selesai');
        const waktuOgiDisplay = document.getElementById('waktu_ogi_display');

        function formatJam(input) {
            let value = input.value.trim().replace('.', ':');

            const parts = value.split(':');

            if (parts.length === 2) {
                let jam = parts[0].padStart(2, '0');
                let menit = parts[1].padStart(2, '0');

                input.value = `${jam}:${menit}`;
            }
        }

        function formatDurasiOgi(totalMenit) {
            totalMenit = Math.max(0, Math.round(totalMenit));

            if (totalMenit < 60) {
                return totalMenit + ' Menit';
            }

            const jam = Math.floor(totalMenit / 60);
            const menit = totalMenit % 60;

            if (menit === 0) {
                return jam + ' Jam';
            }

            return jam + '.' + String(menit).padStart(2, '0') + ' Jam';
        }

        function hitungWaktuOgi() {
            if (!jamMulai.value || !jamSelesai.value) {
                waktuOgiDisplay.value = '';
                return;
            }

            const mulai = jamMulai.value.split(':');
            const selesai = jamSelesai.value.split(':');

            const mulaiMenit = parseInt(mulai[0]) * 60 + parseInt(mulai[1]);
            const selesaiMenit = parseInt(selesai[0]) * 60 + parseInt(selesai[1]);

            const waktuJedaMenit = parseInt(document.getElementById('waktu_jeda').value) || 0;

            let selisihMenit = selesaiMenit - mulaiMenit;
            selisihMenit = selisihMenit - waktuJedaMenit;

            if (selisihMenit >= 0) {
                waktuOgiDisplay.value = formatDurasiOgi(selisihMenit);
            } else {
                waktuOgiDisplay.value = 'Jam tidak valid';
            }

            updateDuplicateOperatorBox();
        }

        jamMulai.addEventListener('blur', function () {
            formatJam(this);
            hitungWaktuOgi();
        });

        jamSelesai.addEventListener('blur', function () {
            formatJam(this);
            hitungWaktuOgi();
        });

        jamMulai.addEventListener('input', hitungWaktuOgi);
        jamSelesai.addEventListener('input', hitungWaktuOgi);
        document.getElementById('waktu_jeda').addEventListener('input', hitungWaktuOgi);
    </script>

    <div id="editOgiModal"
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
    width:600px;
    ">

    <h2>Edit Laporan OGI</h2>

    <form id="editOgiForm" method="POST">

    @csrf
    @method('PUT')

    <select name="nup_record_id" id="edit_nup_record_id">
        @foreach($nups as $nup)
            <option value="{{ $nup->id }}">
                {{ $nup->nup }}
            </option>
        @endforeach
    </select>

    <br><br>

    <select name="operator_id" id="edit_operator_id">
        @foreach($operators as $operator)
            <option value="{{ $operator->id }}">
                {{ $operator->nama_operator }}
            </option>
        @endforeach
    </select>

    <input type="hidden" name="checking_bagian" id="edit_checking_bagian">

    <br><br>

    <input type="text"
        name="tgl_ogi"
        id="edit_tgl_ogi"
        placeholder="dd-mm-yy"
        autocomplete="off">
    <br><br>

    <input type="number" name="qty_cek" id="edit_qty_cek">
    <br><br>

    <input type="number" name="jumlah_op" id="edit_jumlah_op">
    <br><br>

    <input type="text" name="jam_mulai" id="edit_jam_mulai">
    <br><br>

    <input type="text" name="jam_selesai" id="edit_jam_selesai">
    <br><br>

    <input type="number" name="waktu_jeda" id="edit_waktu_jeda">
    <br><br>

    <input type="text" name="keterangan" id="edit_keterangan">
    <br><br>

    <button type="submit">Update</button>

    <button type="button" onclick="closeEditOgiModal()">
    Batal
    </button>

    </form>
    </div>
    </div>

    <script>

        function openEditOgiModal(
            id,
            nup_record_id,
            operator_id,
            checking_bagian,
            tgl_ogi,
            qty_cek,
            jumlah_op,
            jam_mulai,
            jam_selesai,
            waktu_jeda,
            keterangan
            )
        {
        document.getElementById('editOgiModal').style.display = 'flex';

        document.getElementById('edit_nup_record_id').value = nup_record_id;
        document.getElementById('edit_operator_id').value = operator_id;
        document.getElementById('edit_checking_bagian').value = checking_bagian;
        const dateObj = new Date(tgl_ogi);

        const day = String(dateObj.getDate()).padStart(2, '0');
        const month = String(dateObj.getMonth() + 1).padStart(2, '0');
        const year = String(dateObj.getFullYear()).slice(-2);

        document.getElementById('edit_tgl_ogi').value =`${day}-${month}-${year}`;
        document.getElementById('edit_qty_cek').value = qty_cek;
        document.getElementById('edit_jumlah_op').value = jumlah_op;
        document.getElementById('edit_jam_mulai').value = jam_mulai.substring(0, 5);
        document.getElementById('edit_jam_selesai').value = jam_selesai.substring(0, 5);
        document.getElementById('edit_waktu_jeda').value = waktu_jeda;
        document.getElementById('edit_keterangan').value = keterangan;

        document.getElementById('editOgiForm').action =
        "{{ url('ogi-daily-reports') }}/" + id;
        }

        function closeEditOgiModal()
        {
        document.getElementById('editOgiModal').style.display = 'none';
        }

    </script>

    <script>
        const searchOgi = document.getElementById('searchOgi');
        const ogiRows = document.querySelectorAll('#ogiTable tbody tr');

        searchOgi.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();

            ogiRows.forEach(row => {
                const rowText = row.innerText.toLowerCase();

                if (rowText.includes(keyword)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>

    <script>
    const nupInput = document.getElementById('nup_input');
    const nupGhost = document.getElementById('nupGhost');
    const partNoDisplay = document.getElementById('part_no_display');
    const okQtyDisplay = document.getElementById('ok_qty_display');
    const nupRecordId = document.getElementById('nup_record_id');

    let selectedSuggestion = null;

    let nupSearchTimer = null;
    let nupSearchController = null;

    nupInput.addEventListener('input', function () {
        const keyword = this.value.trim();

        partNoDisplay.value = '';
        okQtyDisplay.value = '';
        nupRecordId.value = '';
        nupGhost.value = '';
        selectedSuggestion = null;

        if (keyword.length < 3) {
            return;
        }

        clearTimeout(nupSearchTimer);

        nupSearchTimer = setTimeout(function () {
            if (nupSearchController) {
                nupSearchController.abort();
            }

            nupSearchController = new AbortController();

            fetch(`/ajax/search-nup?q=${keyword}`, {
                signal: nupSearchController.signal
            })
                .then(response => response.json())
                .then(data => {
                    const match = data.find(item =>
                        item.nup.toLowerCase().startsWith(keyword.toLowerCase())
                    );

                    if (!match) {
                        return;
                    }

                    selectedSuggestion = match;
                    nupGhost.value = match.nup;

                    if (keyword.toLowerCase() === match.nup.toLowerCase()) {
                        nupInput.value = match.nup;
                        nupRecordId.value = match.id;
                        partNoDisplay.value = match.part_no;
                        okQtyDisplay.value = match.ok_qty;
                        nupGhost.value = '';

                        filterTableByNup(match.nup);
                    }
                })
                .catch(error => {
                    if (error.name !== 'AbortError') {
                        console.error(error);
                    }
                });
        }, 250);
    });

    nupInput.addEventListener('keydown', function(e) {
        if ((e.key === 'Enter' || e.key === 'Tab' || e.key === 'ArrowRight') && selectedSuggestion) {
            e.preventDefault();

            nupInput.value = selectedSuggestion.nup;
            nupRecordId.value = selectedSuggestion.id;
            partNoDisplay.value = selectedSuggestion.part_no;
            okQtyDisplay.value = selectedSuggestion.ok_qty;
            nupGhost.value = '';

            filterTableByNup(selectedSuggestion.nup);

            checkingInput.focus();
        }
    });

    const checkingInput = document.getElementById('checking_bagian');
    const checkingGhost = document.getElementById('checkingGhost');
    const checkingDropdown = document.getElementById('checkingDropdown');

    const checkingData = Array.from(document.querySelectorAll('#checkingData span'))
        .map(item => item.dataset.name);

    let selectedChecking = null;
    let checkingActiveIndex = -1;

    function renderCheckingDropdown(keyword) {
        checkingDropdown.innerHTML = '';
        checkingActiveIndex = -1;

        const results = checkingData.filter(name =>
            name.toLowerCase().includes(keyword.toLowerCase())
        );

        if (results.length === 0) {
            checkingDropdown.style.display = 'none';
            return;
        }

        results.forEach((name, index) => {
            const div = document.createElement('div');
            div.className = 'autocomplete-item';
            div.textContent = name;
            div.dataset.index = index;

            div.addEventListener('mousedown', function () {
                checkingInput.value = name;
                checkingGhost.value = '';
                selectedChecking = name;
                checkingDropdown.style.display = 'none';
                operatorInput.focus();
            });

            checkingDropdown.appendChild(div);
        });

        checkingDropdown.style.display = 'block';
    }

    function updateCheckingActiveItem() {
        const items = checkingDropdown.querySelectorAll('.autocomplete-item');

        items.forEach((item, index) => {
            item.classList.toggle('active', index === checkingActiveIndex);
        });

        if (checkingActiveIndex >= 0 && items[checkingActiveIndex]) {
            selectedChecking = items[checkingActiveIndex].textContent;
            items[checkingActiveIndex].scrollIntoView({
                block: 'nearest'
            });
        }
    }

    checkingInput.addEventListener('input', function () {
        const keyword = this.value.trim();

        checkingGhost.value = '';
        selectedChecking = null;

        if (keyword.length < 1) {
            checkingDropdown.style.display = 'none';
            return;
        }

        const match = checkingData.find(name =>
            name.toLowerCase().startsWith(keyword.toLowerCase())
        );

        if (match) {
            checkingGhost.value = match;
            selectedChecking = match;
        }

        renderCheckingDropdown(keyword);
    });

    checkingInput.addEventListener('keydown', function(e) {
        const items = checkingDropdown.querySelectorAll('.autocomplete-item');

        if (e.key === 'ArrowDown') {
            e.preventDefault();

            if (items.length > 0) {
                checkingActiveIndex++;

                if (checkingActiveIndex >= items.length) {
                    checkingActiveIndex = 0;
                }

                updateCheckingActiveItem();
            }

            return;
        }

        if (e.key === 'ArrowUp') {
            e.preventDefault();

            if (items.length > 0) {
                checkingActiveIndex--;

                if (checkingActiveIndex < 0) {
                    checkingActiveIndex = items.length - 1;
                }

                updateCheckingActiveItem();
            }

            return;
        }

        if (e.key === 'Enter' || e.key === 'Tab' || e.key === 'ArrowRight') {
            e.preventDefault();

            if (checkingInput.value.trim() === '') {
                showCustomError('Checking Bagian wajib diisi.', checkingInput);
                return;
            }

            if (!selectedChecking) {
                showCustomError('Checking Bagian harus sesuai dari Settings.', checkingInput);
                return;
            }

            checkingInput.value = selectedChecking;
            checkingGhost.value = '';
            checkingDropdown.style.display = 'none';
            checkingActiveIndex = -1;

            operatorInput.focus();
        }
    });

    checkingInput.addEventListener('blur', function () {
        setTimeout(() => {
            checkingDropdown.style.display = 'none';

            const value = checkingInput.value.trim();

            if (value === '') return;

            const exactMatch = checkingData.find(name =>
                name.toLowerCase() === value.toLowerCase()
            );

            if (!exactMatch) {
                showCustomError('Checking Bagian harus sesuai dari Settings.', checkingInput);
                checkingInput.value = '';
                checkingGhost.value = '';
                selectedChecking = null;
                return;
            }

            checkingInput.value = exactMatch;
            selectedChecking = exactMatch;
            checkingGhost.value = '';
        }, 200);
    });

    const operatorInput = document.getElementById('operator_input');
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
            operatorInput.value = match.name;
            operatorIdInput.value = match.id;
            operatorGhost.value = '';
        }
    });

    operatorInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === 'Tab' || e.key === 'ArrowRight') {
            e.preventDefault();
            e.stopImmediatePropagation();

            const keyword = operatorInput.value.trim().toLowerCase();

            if (keyword === '') {
                showCustomError('Nama Operator 1 wajib diisi.', operatorInput);
                return false;
            }

            const match = selectedOperator || operatorData.find(item =>
                item.name.toLowerCase().startsWith(keyword)
            );

            if (!match) {
                showCustomError('Nama operator harus sesuai dari Master Operator OGI.', operatorInput);
                operatorGhost.value = '';
                operatorIdInput.value = '';
                return false;
            }

            operatorInput.value = match.name;
            operatorIdInput.value = match.id;
            operatorGhost.value = '';
            selectedOperator = match;

            document.getElementById('tgl_ogi').focus();
            return false;
        }
    });

    operatorInput.addEventListener('blur', function () {
        if (operatorInput.value.trim() !== '' && operatorIdInput.value === '') {
            showCustomError('Nama operator harus sesuai dari Master Operator OGI.', operatorInput);
            operatorGhost.value = '';
            operatorIdInput.value = '';
        }
    });
    </script>

    <script>
    document.getElementById('jam_selesai').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            if (this.value.trim() === '') {
                showCustomError('Jam Selesai wajib diisi.', this);
                return;
            }

            document.getElementById('waktu_jeda').focus();
        }
    });

    document.getElementById('waktu_jeda').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('keterangan').focus();
        }
    });

    document.getElementById('keterangan').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            if (parseInt(document.getElementById('jumlah_op').value) === 2) {
                document.getElementById('operator_input_2').focus();
            } else {
                document.getElementById('btnSimpanOgi').focus();
            }
        }
    });
    </script>

    <script>
    const duplicateOperatorBox = document.getElementById('duplicateOperatorBox');

    function updateDuplicateOperatorBox() {
        const jumlahOpValue = parseInt(jumlahOp.value) || 0;

        if (jumlahOpValue === 2) {
            duplicateOperatorBox.style.display = 'flex';
            duplicateOperatorBox.style.flexWrap = 'wrap';
            duplicateOperatorBox.style.gap = '10px 8px';

            document.getElementById('dup_nup').value = nupInput.value;
            document.getElementById('dup_part_no').value = partNoDisplay.value;
            document.getElementById('dup_ok_qty').value = okQtyDisplay.value;
            document.getElementById('dup_checking_bagian').value = document.getElementById('checking_bagian').value;
            document.getElementById('dup_tgl_ogi').value = document.getElementById('tgl_ogi').value;
            document.getElementById('dup_qty_cek').value = qtyCek.value;
            document.getElementById('dup_jumlah_op').value = jumlahOp.value;
            const qty = parseInt(qtyCek.value) || 0;
            const jumlah = parseInt(jumlahOp.value) || 0;
            const qtyDasar = jumlah > 0 ? Math.floor(qty / jumlah) : 0;
            const sisaQty = jumlah > 0 ? qty % jumlah : 0;

            let randomPlus = Math.random() < 0.5;

            qtyOgiPerOpDisplay.value = qtyDasar + (randomPlus && sisaQty > 0 ? 1 : 0);

            document.getElementById('dup_qty_ogi_per_op').value =
                qtyDasar + (!randomPlus && sisaQty > 0 ? 1 : 0);
            document.getElementById('dup_qty_ogi_per_op').value = qtyDasar;
            document.getElementById('dup_jam_mulai').value = jamMulai.value;
            document.getElementById('dup_jam_selesai').value = jamSelesai.value;
            document.getElementById('dup_waktu_ogi').value = waktuOgiDisplay.value;
            document.getElementById('dup_waktu_jeda').value = document.getElementById('waktu_jeda').value;
            document.getElementById('dup_keterangan').value = document.getElementById('keterangan').value;
        } else {
            duplicateOperatorBox.style.display = 'none';
            document.getElementById('operator_input_2').value = '';
            document.getElementById('operatorGhost2').value = '';
            document.getElementById('operator_id_2').value = '';
        }
    }

    jumlahOp.addEventListener('input', updateDuplicateOperatorBox);
    qtyCek.addEventListener('input', updateDuplicateOperatorBox);
    jamMulai.addEventListener('input', updateDuplicateOperatorBox);
    jamSelesai.addEventListener('input', updateDuplicateOperatorBox);
    document.getElementById('tgl_ogi').addEventListener('input', updateDuplicateOperatorBox);
    document.getElementById('waktu_jeda').addEventListener('input', updateDuplicateOperatorBox);
    document.getElementById('keterangan').addEventListener('input', updateDuplicateOperatorBox);

    const operatorInput2 = document.getElementById('operator_input_2');
    const operatorIdInput2 = document.getElementById('operator_id_2');
    const operatorGhost2 = document.getElementById('operatorGhost2');

    let selectedOperator2 = null;

    operatorInput2.addEventListener('input', function () {
        const keyword = this.value.trim().toLowerCase();

        operatorIdInput2.value = '';
        operatorGhost2.value = '';
        selectedOperator2 = null;

        if (keyword.length < 1) return;

        const match = operatorData.find(item =>
            item.name.toLowerCase().startsWith(keyword)
        );

        if (!match) return;

        selectedOperator2 = match;
        operatorGhost2.value = match.name;

        if (keyword === match.name.toLowerCase()) {
            operatorInput2.value = match.name;
            operatorIdInput2.value = match.id;
            operatorGhost2.value = '';
        }
    });

    operatorInput2.addEventListener('keydown', function(e) {
        if ((e.key === 'Enter' || e.key === 'Tab' || e.key === 'ArrowRight') && selectedOperator2) {
            e.preventDefault();

            operatorInput2.value = selectedOperator2.name;
            operatorIdInput2.value = selectedOperator2.id;
            operatorGhost2.value = '';

            document.getElementById('btnSimpanOgi').focus();
        }
    });
    </script>

    <script>
        let currentPage = 1;

        const rowsPerPageSelect = document.getElementById('rowsPerPage');
        const tableRows = Array.from(document.querySelectorAll('#ogiTable tbody tr'));
        const totalPagesSpan = document.getElementById('totalPages');
        const currentPageInput = document.getElementById('currentPageInput');
        const tableInfo = document.getElementById('tableInfo');

        function filterTableByNup(nupValue) {
            let totalQtyUtama = 0;
            let totalQtyAll = 0;

            tableRows.forEach(row => {
                const rowNup = row.getAttribute('data-nup');
                const checkingTipe = row.getAttribute('data-checking-tipe');

                if (nupValue === '' || rowNup === nupValue) {
                    row.dataset.filtered = 'show';

                    // index 8 = kolom QTY OGI/OP
                    const qtyOgiPerOpCell = row.children[8];
                    const qtyValue = parseInt(qtyOgiPerOpCell.innerText) || 0;

                    totalQtyAll += qtyValue;

                    if (checkingTipe !== 'tambahan') {
                        totalQtyUtama += qtyValue;
                    }
                } else {
                    row.dataset.filtered = 'hide';
                }
            });

            if (nupValue !== '') {
                document.getElementById('totalQtyBox').style.display = 'flex';
                document.getElementById('totalQtyUtamaValue').innerText = totalQtyUtama;
                document.getElementById('totalQtyAllValue').innerText = totalQtyAll;
            } else {
                document.getElementById('totalQtyBox').style.display = 'none';
                document.getElementById('totalQtyUtamaValue').innerText = 0;
                document.getElementById('totalQtyAllValue').innerText = 0;
            }

            currentPage = 1;
            renderTable();
        }

        function renderTable() {
            const rowsPerPage = parseInt(rowsPerPageSelect.value);
            const activeRows = tableRows.filter(row => row.dataset.filtered !== 'hide');
            const totalRows = activeRows.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;

            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            tableRows.forEach(row => row.style.display = 'none');

            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            activeRows.slice(start, end).forEach(row => {
                row.style.display = '';
            });

            totalPagesSpan.textContent = totalPages;
            currentPageInput.value = currentPage;
            tableInfo.textContent = `Menampilkan ${Math.min(end, totalRows)} dari ${totalRows} data`;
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
            currentPage = Math.ceil(tableRows.length / parseInt(rowsPerPageSelect.value));
            renderTable();
        });

        currentPageInput.addEventListener('change', function () {
            currentPage = parseInt(this.value);
            renderTable();
        });

        renderTable();
    </script>

    <script>
    const tglOgiInput = document.getElementById('tgl_ogi');

    tglOgiInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            let value = this.value.trim();

            // format wajib: 13-05-26 atau 13-05-2026
            const parts = value.split('-');

            if (parts.length !== 3) {
                showCustomError('Format tanggal harus dd-mm-yy, contoh: 13-05-26', this);
                this.focus();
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
    document.getElementById('ogiForm').addEventListener('submit', function () {
        localStorage.setItem('focus_nup_ogi', 'yes');
    });

    window.addEventListener('load', function () {
        if (localStorage.getItem('focus_nup_ogi') === 'yes') {
            localStorage.removeItem('focus_nup_ogi');
            document.getElementById('nup_input').focus();
        }
    });
    </script>

    <div id="deleteModal" class="delete-modal">
        <div class="delete-modal-box">
            <h3>Konfirmasi Hapus</h3>
            <p>Apakah Anda yakin ingin menghapus data ini?</p>

            <div id="deleteLoading" class="delete-loading" style="display:none;">
                <div class="spinner"></div>
                <span>Menghapus data...</span>
            </div>

            <div class="delete-actions">
                <button type="button" id="cancelDelete" class="btn-cancel">Batal</button>
                <button type="button" id="confirmDelete" class="btn-confirm">Hapus</button>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div id="successModal" class="success-modal show">
        <div class="success-modal-box">
            <div id="successSpinner" class="spinner" style="margin:0 auto 15px;"></div>
            <div id="successCheck" class="success-check">✓</div>
            <h3 id="successText" style="margin-top:12px;">{{ session('success') }}</h3>
        </div>
    </div>
    @endif

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const arrowFlow = [
            'nup_input',
            'checking_bagian',
            'operator_input',
            'tgl_ogi',
            'qty_cek',
            'jumlah_op',
            'qty_ogi_per_op',
            'jam_mulai',
            'jam_selesai',
            'waktu_ogi',
            'waktu_jeda',
            'keterangan'
        ];

        function isReadonlyOrDisabled(el) {
            return !el || el.readOnly || el.disabled;
        }

        function focusNextAvailable(currentIndex, direction) {
            let nextIndex = currentIndex + direction;

            while (nextIndex >= 0 && nextIndex < arrowFlow.length) {
                const nextEl = document.getElementById(arrowFlow[nextIndex]);

                if (!isReadonlyOrDisabled(nextEl)) {
                    nextEl.focus();
                    nextEl.select?.();
                    return;
                }

                nextIndex += direction;
            }
        }

        arrowFlow.forEach((id, index) => {
            const el = document.getElementById(id);

            if (!el) return;

            el.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    focusNextAvailable(index, -1);
                }

                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    focusNextAvailable(index, 1);
                }
            });
        });
    });

    const ogiForm = document.getElementById('ogiForm');

    function showCustomError(message, input = null) {
        const popup = document.getElementById('operatorErrorPopup');

        popup.innerText = message;
        popup.style.display = 'block';

        if (input) {
            input.focus();
            input.select?.();
            input.style.border = '2px solid #dc2626';
        }

        setTimeout(() => {
            popup.style.display = 'none';
            if (input) input.style.border = '';
        }, 3000);
    }

    function isOperatorValid(inputId, hiddenId) {
        const input = document.getElementById(inputId);
        const hidden = document.getElementById(hiddenId);

        return input && input.value.trim() !== '' && hidden && hidden.value.trim() !== '';
    }

    function validateOgiForm() {
        const fields = [
            { id: 'nup_input', label: 'NUP wajib diisi.' },
            { id: 'checking_bagian', label: 'Checking Bagian wajib diisi.' },
            { id: 'operator_input', label: 'Nama Operator 1 wajib diisi.' },
            { id: 'tgl_ogi', label: 'Tanggal OGI wajib diisi.' },
            { id: 'qty_cek', label: 'QTY Cek wajib diisi.' },
            { id: 'jumlah_op', label: 'Jumlah OP wajib diisi.' },
            { id: 'jam_mulai', label: 'Jam Mulai wajib diisi.' },
            { id: 'jam_selesai', label: 'Jam Selesai wajib diisi.' },
        ];

        for (const field of fields) {
            const input = document.getElementById(field.id);

            if (input && input.value.trim() === '') {
                showCustomError(field.label, input);
                return false;
            }
        }

        if (!isOperatorValid('operator_input', 'operator_id')) {
            showCustomError('Nama Operator 1 harus sesuai dari Master Operator OGI.', document.getElementById('operator_input'));
            return false;
        }

        const jumlahOp = parseInt(document.getElementById('jumlah_op').value) || 1;

        if (jumlahOp === 2) {
            const operator2 = document.getElementById('operator_input_2');

            if (!operator2 || operator2.value.trim() === '') {
                showCustomError('Nama Operator 2 wajib diisi.', operator2);
                return false;
            }

            if (!isOperatorValid('operator_input_2', 'operator_id_2')) {
                showCustomError('Nama Operator 2 harus sesuai dari Master Operator OGI.', operator2);
                return false;
            }
        }

        return true;
    }

    const qtyCekInput = document.getElementById('qty_cek');
    const jumlahOpInput = document.getElementById('jumlah_op');
    const jamMulaiInput = document.getElementById('jam_mulai');

    qtyCekInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            if (this.value.trim() === '') {
                showCustomError('QTY Cek wajib diisi.', this);
                return;
            }

            jumlahOpInput.focus();
        }
    });

    jumlahOpInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            if (this.value.trim() === '') {
                showCustomError('Jumlah OP wajib diisi.', this);
                return;
            }

            jamMulaiInput.focus();
        }
    });

    const enterRequiredFlow = [
        { id: 'nup_input', next: 'checking_bagian', label: 'NUP wajib diisi.' },
        { id: 'jam_mulai', next: 'jam_selesai', label: 'Jam Mulai wajib diisi.' },
    ];

    enterRequiredFlow.forEach(field => {
        const input = document.getElementById(field.id);

        if (!input) return;

        input.addEventListener('keydown', function(e) {
            if (e.key !== 'Enter') return;

            e.preventDefault();
            e.stopImmediatePropagation();

            if (this.value.trim() === '') {
                showCustomError(field.label, this);
                return false;
            }

            const nextInput = document.getElementById(field.next);
            if (nextInput) {
                nextInput.focus();
                nextInput.select?.();
            }

            return false;
        }, true);
    });

    ogiForm.addEventListener('submit', function(e) {
        if (!validateOgiForm()) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }

        localStorage.setItem('focus_nup_ogi', 'yes');
    });

    let deleteForm = null;

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            deleteForm = this;

            document.getElementById('deleteModal').classList.add('show');
            document.getElementById('deleteLoading').style.display = 'none';
            document.querySelector('.delete-actions').style.display = 'flex';
        });
    });

    document.getElementById('cancelDelete').addEventListener('click', function() {
        document.getElementById('deleteModal').classList.remove('show');
        deleteForm = null;
    });

    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (!deleteForm) return;

        document.getElementById('deleteLoading').style.display = 'flex';
        document.querySelector('.delete-actions').style.display = 'none';

        setTimeout(() => {
            deleteForm.submit();
        }, 500);
    });

    const successModal = document.getElementById('successModal');

    if (successModal) {
        setTimeout(() => {
            document.getElementById('successSpinner').style.display = 'none';
            document.getElementById('successCheck').style.display = 'block';
        }, 400);

        setTimeout(() => {
            successModal.classList.remove('show');
        }, 1700);
    }
    </script>

    @endsection