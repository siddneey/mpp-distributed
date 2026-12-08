<?= $this->extend('layouts/admin') ?>

<?= $this->section('pageTitle') ?>
<div class="pk-heading">
    <div>
        <h1>Pengaturan Hari Libur</h1>
        <p>Kelola jadwal hari libur dan penutupan layanan MPP Kota Tangerang.</p>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    /* HEADING */
    .pk-heading { margin-bottom: 22px; }
    .pk-heading h1 { font-size: 23px; font-weight: 700; color: var(--navy); margin: 0; }
    .pk-heading p { color: var(--muted); font-size: 12.5px; margin: 5px 0 0; }

    /* BUTTON */
    .pk-primary {
        border: 0; background: var(--navy); color: white; border-radius: 7px;
        padding: 11px 16px; font-size: 12px; font-weight: 700;
        white-space: nowrap; cursor: pointer;
    }
    .pk-primary:hover { background: var(--navy-light); color: white; }

    /* STATISTIK */
    .stats-row {
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px; margin-bottom: 20px;
    }
    .stat-card {
        display: flex; align-items: center; gap: 14px; padding: 17px 19px;
        background: white; border: 1px solid var(--border); border-radius: 10px;
    }
    .stat-icon {
        width: 44px; height: 44px; min-width: 44px; display: flex;
        align-items: center; justify-content: center; border-radius: 9px;
        background: var(--yellow-soft); color: #a77c00; font-size: 20px;
    }
    .stat-card:nth-child(2) .stat-icon { background: #eaf1fb; color: #416b9d; }
    .stat-card:nth-child(3) .stat-icon { background: #f1eaff; color: #7954a5; }
    .stat-card:nth-child(4) .stat-icon { background: #e5f5ec; color: var(--green); }
    .stat-card small { display: block; margin-bottom: 4px; color: var(--muted); font-size: 12px; }
    .stat-card strong { font-size: 22px; }

    /* FILTER */
    .pk-filter {
        padding: 17px 18px; margin-bottom: 18px; background: white;
        border: 1px solid var(--border); border-radius: 9px;
    }
    .pk-filter > strong {
        font-size: 13px; color: var(--navy); display: block; margin-bottom: 13px;
    }
    .pk-filter-grid {
        display: grid; grid-template-columns: minmax(180px, 1fr) 200px 200px auto;
        align-items: end; gap: 12px;
    }
    .pk-filter-group label {
        display: block; color: var(--muted); font-size: 11px;
        font-weight: 700; margin-bottom: 6px;
    }
    .pk-filter input, .pk-filter select {
        width: 100%; height: 39px; border: 1px solid #dfe4ea;
        border-radius: 7px; padding: 0 10px; font-size: 12.5px;
    }
    .pk-filter select {
        padding: .375rem 2.25rem .375rem .75rem;
        background-color: var(--white); color: #475467; cursor: pointer;
    }
    .pk-search-btn {
        align-self: end; background: var(--navy); color: white; border: 0;
        border-radius: 7px; padding: 9px 24px; width: 140px; height: 40px;
        font-size: 12px; font-weight: 600; white-space: nowrap; cursor: pointer;
    }
    .pk-search-btn:hover { background: var(--navy-light); }

    /* HEADER TABEL */
    .pk-table-head {
        display: flex; align-items: center; justify-content: space-between;
        gap: 15px; padding: 13px 18px; border-bottom: 1px solid var(--border);
    }
    .pk-table-head h2 { margin: 0; color: var(--navy); font-size: 14px; font-weight: 700; }
    .pk-table-head p { margin: 5px 0 0; color: var(--muted); font-size: 11.5px; }

    /* TABEL */
    .table-card {
        margin-top: 20px; overflow: hidden; background: var(--white);
        border: 1px solid var(--border); border-radius: 8px;
        box-shadow: 0 4px 16px rgba(16, 35, 63, .05);
    }
    .table-responsive { overflow-x: auto; }
    .hari-libur-table {
        width: 100%; min-width: 900px; table-layout: fixed;
        border-collapse: separate; border-spacing: 0; margin: 0; font-size: 13px;
    }
    .hari-libur-table th {
        height: 52px; padding: 12px 8px; background: #fafafa;
        border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);
        color: #64748b; text-align: center; vertical-align: middle;
        font-size: 12px; font-weight: 600; white-space: nowrap;
    }
    .hari-libur-table td {
        padding: 12px 8px; border-bottom: 1px solid #edf0f3;
        color: #64748b; font-size: 12.5px; vertical-align: middle;
    }
    .hari-libur-table th:nth-child(1), .hari-libur-table td:nth-child(1) { width: 7%; text-align: center; }
    .hari-libur-table th:nth-child(2), .hari-libur-table td:nth-child(2) { width: 14%; text-align: center; }
    .hari-libur-table th:nth-child(3) { width: 22%; text-align: center; }
    .hari-libur-table td:nth-child(3) { width: 22%; text-align: left; padding-left: 25px; }
    .hari-libur-table th:nth-child(4), .hari-libur-table td:nth-child(4) { width: 16%; text-align: center; }
    .hari-libur-table th:nth-child(5), .hari-libur-table td:nth-child(5) { width: 23%; text-align: center; }
    .hari-libur-table th:nth-child(6), .hari-libur-table td:nth-child(6) { width: 18%; text-align: center; }
    .hari-libur-table tbody tr:last-child td { border-bottom: none; }
    .hari-libur-table tbody tr:hover td { background: #fcfcfc; }

    .holiday-name { color: #64748b !important; font-size: 13px !important; font-weight: 700; }
    .holiday-badge {
        display: inline-block; padding: 3px 8px; border-radius: 5px;
        font-size: 10px; font-weight: 600; white-space: nowrap;
    }
    .badge-national { background: rgb(252, 235, 196); color: #936b13; }
    .badge-collective { background: #f1eaff; color: #7954a5; }
    .badge-special { background: #cfe2ff; color: #084298; }

    /* STATUS */
    .status-badge {
        display: inline-block; padding: 3px 8px; border-radius: 5px;
        font-size: 10px; font-weight: 600; white-space: nowrap;
    }
    .status-active { background: #e5f5ec; color: #16834a; }
    .status-inactive { background: #feecec; color: #c62828; }

    /* TOMBOL AKSI */
    .action-group {
        display: flex; align-items: center; justify-content: center; gap: 6px;
    }
    .action-btn {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 32px; height: 32px; padding: 0 9px;
        border: 1px solid var(--navy); border-radius: 7px;
        background: #fff; color: var(--navy); font-size: 11px;
        font-weight: 600; cursor: pointer; transition: .2s ease;
    }
    .action-btn.delete { border-color: var(--red); color: var(--red); }
    .action-btn.edit:hover { background: var(--navy); border-color: var(--navy); color: #fff; }
    .action-btn.delete:hover { background: #c62828; border-color: #c62828; color: #fff; }

    /* AKTIF = HIJAU */
    .action-btn.activate { border-color: #16834a; color: #16834a; }
    .action-btn.activate:hover { background: #16834a; color: white; }

    /* NONAKTIF = MERAH */
    .action-btn.deactivate { border-color: #c62828; color: #c62828; }
    .action-btn.deactivate:hover { background: #c62828; color: white; }

    .action-btn:disabled { opacity: .55; cursor: not-allowed; }

    /* EMPTY STATE DAN FOOTER */
    .empty-content {
        padding: 45px 20px !important; text-align: center;
    }
    .empty-content i {
        display: block; margin-bottom: 10px; color: #c5ccd5; font-size: 32px;
    }
    .empty-content strong {
        display: block; margin-bottom: 4px; color: #64748b; font-size: 13px;
    }
    .empty-content span { color: var(--muted); font-size: 11px; }
    .table-footer {
        display: flex; flex-direction: row; align-items: center;
        justify-content: space-between; width: 100%; box-sizing: border-box;
        gap: 12px; padding: 12px 15px; border-top: 1px solid var(--border);
        color: #98a2b3; font-size: 11px;
    }
    .table-footer span:first-child { flex: 0 0 auto; margin-right: auto; text-align: left; }
    .table-footer span:last-child { flex: 0 1 auto; margin-left: auto; text-align: right; }

    /* PAGINATION */
    .pagination-container {
        display: none; align-items: center; justify-content: flex-end;
        gap: 5px; padding: 12px 15px; border-top: 1px solid var(--border);
    }
    .pagination-container.show { display: flex; }
    .pagination-link {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 31px; height: 31px; padding: 0 9px;
        border: 1px solid #e1e6ed; border-radius: 6px;
        background: white; color: #64748b; font-size: 11.5px;
        font-weight: 600; text-decoration: none; transition: .2s ease;
    }
    .pagination-link:hover { border-color: var(--navy); background: #f3f6fa; color: var(--navy); }
    .pagination-link.active { border-color: var(--navy); background: var(--navy); color: white; pointer-events: none; }
    .pagination-link.disabled { opacity: .4; pointer-events: none; cursor: default; }
    .pagination-ellipsis {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 22px; color: #98a2b3; font-size: 12px;
    }

    /* MODAL HARI LIBUR */
    #modalHariLibur .modal-dialog {
        max-width: 500px;
        margin: 1.75rem auto;
    }
    #modalHariLibur .modal-content {
        overflow: hidden;
        border: 1px solid rgba(16, 35, 63, .08);
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 12px 35px rgba(16, 35, 63, .16);
    }
    #modalHariLibur .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 19px 22px;
        border-bottom: 1px solid rgba(255, 255, 255, .12);
        background: var(--navy);
        color: white;
    }
    #modalHariLibur .modal-title {
        margin: 0;
        color: white;
        font-size: 16px;
        font-weight: 700;
    }
    #modalHariLibur .modal-header p {
        margin: 5px 0 0;
        color: rgba(255, 255, 255, .7);
        font-size: 11.5px;
    }
    #modalHariLibur .modal-header .btn-close {
        width: 12px;
        height: 12px;
        padding: 7px;
        margin: 0;
        opacity: .85;
        filter: brightness(0) invert(1);
    }
    #modalHariLibur .modal-header .btn-close:hover { opacity: 1; }
    #modalHariLibur .modal-body { padding: 22px; }
    #modalHariLibur .modal-body label {
        display: block;
        margin-bottom: 7px;
        color: #344054;
        font-size: 12px;
        font-weight: 600;
    }
    #modalHariLibur .modal-body .form-control {
        min-height: 40px;
        padding: 9px 11px;
        border: 1px solid #dfe4ea;
        border-radius: 7px;
        background-color: #fff;
        color: #475467;
        font-size: 12.5px;
        box-shadow: none;
        transition: .2s ease;
    }
    #modalHariLibur .modal-body textarea.form-control {
        min-height: auto;
        resize: vertical;
    }
    #modalHariLibur .modal-body .form-control:focus {
        border-color: var(--navy);
        box-shadow: 0 0 0 3px rgba(18, 43, 82, .09);
    }
    #modalHariLibur .modal-body .mb-3 { margin-bottom: 17px !important; }
    #modalHariLibur .modal-body .petunjuk-tanggal {
        display: block;
        margin-top: 6px;
        color: #8491a3 !important;
        font-size: 10.5px;
        line-height: 1.5;
    }

    /* FOOTER TOMBOL MODAL */
    #modalHariLibur .modal-body .d-flex.justify-content-end {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-top: 15px;
        margin-top: 20px !important;
        border-top: 1px solid #edf0f3;
        gap: 8px !important;
    }
    #modalHariLibur .modal-body .btn-light {
        min-width: 85px;
        padding: 9px 15px;
        border: 1px solid #dc3545 !important;
        border-radius: 7px;
        background: #fff;
        color: #dc3545;
        font-size: 12px;
        font-weight: 600;
        transition: .2s ease;
    }
    #modalHariLibur .modal-body .btn-light:hover {
        border-color: #dc3545 !important;
        background: #dc3545;
        color: #fff;
    }
    #modalHariLibur .modal-body .btn-save {
        min-width: 100px;
        padding: 9px 17px;
        border: 1px solid var(--navy);
        border-radius: 7px;
        background: var(--navy);
        color: white;
        font-size: 12px;
        font-weight: 600;
        transition: .2s ease;
    }
    #modalHariLibur .modal-body .btn-save:hover {
        border-color: var(--navy-light);
        background: var(--navy-light);
        color: white;
    }
    #modalHariLibur .modal-body .btn-save:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    /* INPUT TANGGAL */
    #modalHariLibur .date-picker-wrapper { position: relative; }
    #modalHariLibur .date-picker-wrapper .form-control {
        padding-right: 38px;
        cursor: pointer;
        background-color: #fff;
    }
    #modalHariLibur .date-picker-icon {
        position: absolute;
        top: 50%;
        right: 13px;
        transform: translateY(-50%);
        color: #667085;
        font-size: 15px;
        pointer-events: none;
    }
    #modalHariLibur .modal-body .form-control::placeholder {
        color: #98a2b3;
        opacity: .72;
        font-style: italic;
    }

    /* FLATPICKR */
    .flatpickr-calendar {
        width: 270px !important; padding: 5px; border: 1px solid #ced4da !important;
        border-radius: 8px !important; box-shadow: 0 2px 6px rgba(0, 0, 0, .08) !important;
        font-family: inherit; font-size: 12px;
    }
    .flatpickr-months { height: 35px; }
    .flatpickr-current-month { font-size: 13px !important; padding-top: 7px; }
    .flatpickr-monthDropdown-months { font-size: 13px !important; }
    .numInputWrapper span { display: none; }
    .flatpickr-prev-month, .flatpickr-next-month { padding: 8px !important; fill: #495057 !important; }
    .flatpickr-weekdays { height: 28px; }
    span.flatpickr-weekday { font-size: 11px; font-weight: 500; color: #495057; }
    .flatpickr-days { width: 252px !important; }
    .dayContainer { min-width: 252px !important; max-width: 252px !important; width: 252px !important; }
    .flatpickr-day { max-width: 36px; height: 34px; line-height: 34px; font-size: 12px; border-radius: 50%; }
    .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange {
        background: #0d6efd !important; border-color: #0d6efd !important; color: white !important;
    }
    .flatpickr-day:hover { background: #e9ecef; border-color: #e9ecef; }

    /* RESPONSIVE */
    @media (max-width: 1100px) {
        .stats-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .pk-filter-grid { grid-template-columns: 1fr 1fr; }
        .pk-filter-grid button { justify-self: start; }
    }
    @media (max-width: 768px) {
        .stats-row, .pk-filter-grid { grid-template-columns: 1fr; }
        .pk-filter-grid button { width: 100%; }
        .pk-table-head { align-items: flex-start; }
        .pk-table-head .pk-primary { padding: 10px 12px; }
        .table-footer { flex-direction: row; align-items: flex-start; }
        .table-footer span:last-child { max-width: 50%; }
        .pagination-container { justify-content: center; flex-wrap: wrap; }
        #modalHariLibur .modal-dialog { margin: 12px; }
        #modalHariLibur .modal-body { padding: 19px 17px; }
        #modalHariLibur .modal-header { padding: 17px; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- RINGKASAN -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-calendar2-week"></i></div>
        <div>
            <small>Total Hari Libur</small>
            <strong id="statTotal">0</strong>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-flag"></i></div>
        <div>
            <small>Libur Nasional</small>
            <strong id="statNasional">0</strong>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
        <div>
            <small>Cuti Bersama</small>
            <strong id="statCutiBersama">0</strong>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-building"></i></div>
        <div>
            <small>Libur Khusus MPP</small>
            <strong id="statKhusus">0</strong>
        </div>
    </div>
</div>

<!-- FILTER DATA -->
<div class="pk-filter">
    <strong><i class="bi bi-funnel"></i> Filter Data Hari Libur</strong>

    <div class="pk-filter-grid">
        <div class="pk-filter-group">
            <label for="searchLibur">Cari Hari Libur</label>
            <input id="searchLibur" type="search"
                placeholder="Cari nama hari libur atau keterangan..."
                aria-label="Cari hari libur">
        </div>

        <div class="pk-filter-group">
            <label for="filterTahun">Tahun</label>
            <select id="filterTahun" class="form-select" aria-label="Filter tahun">
                <option value="">Semua Tahun</option>
            </select>
        </div>

        <div class="pk-filter-group">
            <label for="filterJenis">Jenis Hari Libur</label>
            <select id="filterJenis" class="form-select" aria-label="Filter jenis hari libur">
                <option value="">Semua Jenis Libur</option>
                <option value="Libur Nasional">Libur Nasional</option>
                <option value="Cuti Bersama">Cuti Bersama</option>
                <option value="Khusus MPP">Libur Khusus MPP</option>
            </select>
        </div>

        <button type="button" class="pk-search-btn" id="cariData">
            <i class="bi bi-search"></i> Cari Data
        </button>
    </div>
</div>

<!-- TABEL HARI LIBUR -->
<div class="table-card">
    <div class="pk-table-head">
        <div>
            <h2>Daftar Hari Libur</h2>
            <p>Informasi jadwal hari libur dan penutupan layanan MPP Kota Tangerang.</p>
        </div>

        <button class="pk-primary" type="button" onclick="bukaTambah()">
            <i class="bi bi-plus-lg"></i> Tambah Hari Libur
        </button>
    </div>

    <div class="table-responsive">
        <table class="hari-libur-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Nama Hari Libur</th>
                    <th>Jenis Libur</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="hariLiburBody">
                <tr>
                    <td colspan="6" class="empty-content">
                        <i class="bi bi-search"></i>
                        <strong>Memuat data hari libur...</strong>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span id="infoData">Memuat data hari libur...</span>
        <span>Data jadwal hari libur dan penutupan layanan MPP Kota Tangerang</span>
    </div>

    <div id="paginationContainer" class="pagination-container"></div>
</div>

<!-- MODAL TAMBAH DAN EDIT -->
<div class="modal fade" id="modalHariLibur" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="judulModal">Tambah Hari Libur</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <form id="formHariLibur">
                    <input type="hidden" id="liburId">

                    <div class="mb-3">
                        <label for="tanggalLibur">Tanggal Libur</label>
                        <div class="date-picker-wrapper">
                            <input type="text" id="tanggalLibur" class="form-control"
                                placeholder="Pilih tanggal libur" autocomplete="off" required>
                            <i class="bi bi-calendar3 date-picker-icon" aria-hidden="true"></i>
                        </div>
                        <small class="text-muted petunjuk-tanggal" id="petunjukTanggal">
                            Pilih satu atau beberapa tanggal sesuai kebutuhan.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="namaLibur">Nama Hari Libur</label>
                        <input type="text" id="namaLibur" class="form-control"
                            maxlength="150" placeholder="Contoh: Penutupan Layanan MPP" required>
                    </div>

                    <!-- JENIS HARI LIBUR: READONLY -->
                    <div class="mb-3">
                        <label for="jenisLibur">Jenis Hari Libur</label>
                        <input
                            type="text"
                            id="jenisLibur"
                            class="form-control"
                            value="Khusus MPP"
                            readonly
                        >
                    </div>

                    <div class="mb-3">
                        <label for="keteranganLibur">Keterangan</label>
                        <textarea id="keteranganLibur" class="form-control"
                            rows="3" maxlength="255"
                            placeholder="Keterangan tambahan (opsional)"></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-save">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    // ============================================================
    // KONFIGURASI API DAN DATA
    // ============================================================
    const apiHariLibur = <?= json_encode(site_url('admin/hari-libur')) ?>;
    const apiStatusKalender = <?= json_encode(site_url('admin/hari-libur/status')) ?>;
    const csrfHeader = <?= json_encode(config('Security')->headerName) ?>;
    let csrfHash = <?= json_encode(csrf_hash()) ?>;

    let dataHariLibur = [];
    let filterDiterapkan = null;

    const jumlahPerHalaman = 10;
    let halamanAktif = parseInt(
        new URLSearchParams(window.location.search).get('page') || '1',
        10
    );

    if (!Number.isFinite(halamanAktif) || halamanAktif < 1) {
        halamanAktif = 1;
    }

    const modalElement = document.getElementById('modalHariLibur');
    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    const form = document.getElementById('formHariLibur');
    const tombolSimpan = form.querySelector('button[type="submit"]');
    const tbody = document.getElementById('hariLiburBody');
    const paginationContainer = document.getElementById('paginationContainer');

    // ============================================================
    // KALENDER TANGGAL
    // ============================================================
    const kalenderLibur = flatpickr('#tanggalLibur', {
        mode: 'multiple',
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd-m-Y',
        conjunction: ', ',
        allowInput: false,
        disableMobile: true
    });

    // ============================================================
    // UTILITAS
    // ============================================================
    function formatTanggal(tanggal) {
        if (!tanggal) return '-';

        const bagian = String(tanggal).slice(0, 10).split('-');

        return bagian.length === 3
            ? bagian[2] + '-' + bagian[1] + '-' + bagian[0]
            : '-';
    }

    function escapeHTML(teks) {
        return String(teks ?? '').replace(/[&<>"']/g, function (karakter) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[karakter];
        });
    }

    // ============================================================
    // REQUEST JSON KE CODEIGNITER 4
    // ============================================================
    async function requestAPI(url, method = 'GET', payload = null) {
        const headers = { 'Accept': 'application/json' };
        const opsi = {
            method,
            headers,
            credentials: 'same-origin'
        };

        if (method !== 'GET') {
            headers['Content-Type'] = 'application/json';
            headers[csrfHeader] = csrfHash;

            if (payload !== null) {
                opsi.body = JSON.stringify(payload);
            }
        }

        let response;

        try {
            response = await fetch(url, opsi);
        } catch (error) {
            throw new Error('Tidak dapat terhubung ke server. Periksa jaringan LAN.');
        }

        const tipe = response.headers.get('content-type') || '';
        const hasil = tipe.includes('application/json')
            ? await response.json()
            : null;

        if (hasil && hasil.csrfHash) {
            csrfHash = hasil.csrfHash;
        }

        if (!response.ok || !hasil || hasil.status !== true) {
            if (response.status === 403) {
                throw new Error('Sesi atau token keamanan sudah berubah. Muat ulang halaman lalu coba lagi.');
            }

            throw new Error(
                (hasil && hasil.message) ||
                'Permintaan gagal (HTTP ' + response.status + ').'
            );
        }

        return hasil;
    }

    // ============================================================
    // AMBIL DATA DARI NODE 1 DAN NODE 3
    // ============================================================
    async function muatHariLibur() {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="empty-content">
                    <i class="bi bi-arrow-repeat"></i>
                    <strong>Memuat data hari libur...</strong>
                </td>
            </tr>
        `;

        try {
            const hasil = await requestAPI(apiHariLibur);

            dataHariLibur = Array.isArray(hasil.data)
                ? hasil.data.map(item => ({
                    id: String(item.id ?? ''),
                    sumber: String(item.sumber ?? ''),
                    tanggal: String(item.tanggal || '').slice(0, 10),
                    nama: String(item.nama ?? ''),
                    jenis: String(item.jenis ?? ''),
                    keterangan: String(item.keterangan ?? ''),
                    status_aktif: Number(item.status_aktif ?? 1)
                }))
                : [];

            perbaruiPilihanTahun();
            perbaruiStatistik();

            const stay = window.adminStayOnPage;
            stay?.restoreField('filterTahun', 'draft');

            if (stay?.hasAppliedState()) {
                filterDiterapkan = {
                    pencarian: String(stay.getValue('searchLibur', 'applied') ?? '').toLowerCase().trim(),
                    tahun: String(stay.getValue('filterTahun', 'applied') ?? ''),
                    jenis: String(stay.getValue('filterJenis', 'applied') ?? '')
                };
            } else {
                filterDiterapkan = {
                    pencarian: '',
                    tahun: '',
                    jenis: ''
                };
            }

            tampilkanHariLibur();

        } catch (error) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-content">
                        <i class="bi bi-exclamation-circle"></i>
                        <strong>Gagal memuat data hari libur</strong>
                        <span>${escapeHTML(error.message)}</span>
                    </td>
                </tr>
            `;

            paginationContainer.innerHTML = '';
            paginationContainer.classList.remove('show');
            document.getElementById('infoData').textContent = 'Gagal memuat data';
        }
    }

    // ============================================================
    // FILTER TAHUN
    // ============================================================
    function perbaruiPilihanTahun() {
        const select = document.getElementById('filterTahun');
        const tahunDipilih = select.value;

        const tahunData = [...new Set(dataHariLibur
            .map(item => item.tanggal.substring(0, 4))
            .filter(Boolean))].sort();

        select.innerHTML = '<option value="">Semua Tahun</option>';

        tahunData.forEach(function (tahun) {
            const option = document.createElement('option');
            option.value = tahun;
            option.textContent = 'Tahun ' + tahun;
            select.appendChild(option);
        });

        if (tahunData.includes(tahunDipilih)) {
            select.value = tahunDipilih;
        }
    }

    // ============================================================
    // STATISTIK
    // ============================================================
    function perbaruiStatistik() {
        document.getElementById('statTotal').textContent = dataHariLibur.length;

        document.getElementById('statNasional').textContent =
            dataHariLibur.filter(item => item.jenis === 'Libur Nasional').length;

        document.getElementById('statCutiBersama').textContent =
            dataHariLibur.filter(item => item.jenis === 'Cuti Bersama').length;

        document.getElementById('statKhusus').textContent =
            dataHariLibur.filter(item => item.jenis === 'Khusus MPP').length;
    }

    // ============================================================
    // INSTRUKSI PENCARIAN
    // ============================================================
    function tampilkanInstruksiPencarian() {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="empty-content">
                    <i class="bi bi-search"></i>
                    <strong>Atur filter data</strong>
                    <span>Klik tombol Cari Data untuk menampilkan daftar hari libur.</span>
                </td>
            </tr>
        `;

        document.getElementById('infoData').textContent =
            'Silakan lakukan pencarian data hari libur.';

        paginationContainer.innerHTML = '';
        paginationContainer.classList.remove('show');
    }

    // ============================================================
    // RESET HALAMAN
    // ============================================================
    function resetHalaman() {
        halamanAktif = 1;

        const url = new URL(window.location.href);
        url.searchParams.delete('page');

        window.history.replaceState({}, '', url);
    }

    // ============================================================
    // CARI DATA
    // ============================================================
    function cariDataHariLibur() {
        filterDiterapkan = {
            pencarian: document.getElementById('searchLibur').value.toLowerCase().trim(),
            tahun: document.getElementById('filterTahun').value,
            jenis: document.getElementById('filterJenis').value
        };

        resetHalaman();
        tampilkanHariLibur();
    }

    // ============================================================
    // PAGINATION
    // ============================================================
    function buatLinkHalaman(halaman, label, aktif = false, nonaktif = false) {
        const url = new URL(window.location.href);
        url.searchParams.set('page', halaman);

        const kelas = [
            'pagination-link',
            aktif ? 'active' : '',
            nonaktif ? 'disabled' : ''
        ].filter(Boolean).join(' ');

        return `
            <a href="${escapeHTML(url.toString())}" class="${kelas}"
                ${aktif ? 'aria-current="page"' : ''}
                ${nonaktif ? 'aria-disabled="true"' : ''}>
                ${label}
            </a>
        `;
    }

    function tampilkanPagination(totalData, totalHalaman) {
        paginationContainer.innerHTML = '';

        if (totalData <= jumlahPerHalaman || totalHalaman <= 1) {
            paginationContainer.classList.remove('show');
            return;
        }

        let html = '';

        html += buatLinkHalaman(
            Math.max(1, halamanAktif - 1),
            '<i class="bi bi-chevron-left"></i>',
            false,
            halamanAktif === 1
        );

        const halamanDitampilkan = new Set([1, totalHalaman]);

        for (
            let i = Math.max(1, halamanAktif - 1);
            i <= Math.min(totalHalaman, halamanAktif + 1);
            i++
        ) {
            halamanDitampilkan.add(i);
        }

        const daftarHalaman = [...halamanDitampilkan].sort((a, b) => a - b);
        let halamanSebelumnya = 0;

        daftarHalaman.forEach(function (halaman) {
            if (halamanSebelumnya !== 0 && halaman - halamanSebelumnya > 1) {
                html += '<span class="pagination-ellipsis">...</span>';
            }

            html += buatLinkHalaman(halaman, halaman, halaman === halamanAktif);
            halamanSebelumnya = halaman;
        });

        html += buatLinkHalaman(
            Math.min(totalHalaman, halamanAktif + 1),
            '<i class="bi bi-chevron-right"></i>',
            false,
            halamanAktif === totalHalaman
        );

        paginationContainer.innerHTML = html;
        paginationContainer.classList.add('show');
    }

    // ============================================================
    // RENDER TABEL
    // ============================================================
    function tampilkanHariLibur() {
        if (!filterDiterapkan) {
            tampilkanInstruksiPencarian();
            return;
        }

        const pencarian = filterDiterapkan.pencarian;
        const tahun = filterDiterapkan.tahun;
        const jenis = filterDiterapkan.jenis;

        const hasil = dataHariLibur.filter(function (item) {
            const cocokCari =
                item.nama.toLowerCase().includes(pencarian) ||
                item.keterangan.toLowerCase().includes(pencarian) ||
                item.tanggal.includes(pencarian);

            return cocokCari &&
                (!tahun || item.tanggal.startsWith(tahun)) &&
                (!jenis || item.jenis === jenis);
        }).sort(function (a, b) {
            const hariIni = new Date().toISOString().slice(0, 10);
            const aLampau = a.tanggal < hariIni;
            const bLampau = b.tanggal < hariIni;

            if (aLampau !== bLampau) return aLampau ? 1 : -1;
            return a.tanggal.localeCompare(b.tanggal);
        });

        perbaruiStatistik();

        if (hasil.length === 0) {
            const databaseKosong = dataHariLibur.length === 0;

            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-content">
                        <i class="bi ${databaseKosong ? 'bi-calendar2-week' : 'bi-search'}"></i>
                        <strong>${databaseKosong ? 'Belum ada data hari libur' : 'Data hari libur tidak ditemukan'}</strong>
                        <span>${databaseKosong
                            ? 'Data hari libur belum tersedia dalam sistem.'
                            : 'Coba ubah kata pencarian atau filter tahun dan jenis libur.'}</span>
                    </td>
                </tr>
            `;

            document.getElementById('infoData').textContent =
                'Menampilkan 0 dari 0 data hari libur';

            paginationContainer.innerHTML = '';
            paginationContainer.classList.remove('show');
            return;
        }

        const totalHalaman = Math.ceil(hasil.length / jumlahPerHalaman);

        if (halamanAktif > totalHalaman) halamanAktif = totalHalaman;
        if (halamanAktif < 1) halamanAktif = 1;

        const indeksAwal = (halamanAktif - 1) * jumlahPerHalaman;
        const indeksAkhir = Math.min(indeksAwal + jumlahPerHalaman, hasil.length);
        const dataHalaman = hasil.slice(indeksAwal, indeksAkhir);

        tbody.innerHTML = dataHalaman.map(function (item, index) {
            let badge = 'badge-special';

            if (item.jenis === 'Libur Nasional') badge = 'badge-national';
            if (item.jenis === 'Cuti Bersama') badge = 'badge-collective';

            let tombolAksi = '';

            if (item.sumber === 'mpp') {
                tombolAksi = `
                    <button type="button" class="action-btn edit"
                        title="Edit Hari Libur" aria-label="Edit hari libur"
                        data-action="edit" data-id="${escapeHTML(item.id)}">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <button type="button" class="action-btn delete"
                        title="Hapus Hari Libur" aria-label="Hapus hari libur"
                        data-action="hapus" data-id="${escapeHTML(item.id)}">
                        <i class="bi bi-trash3"></i>
                    </button>
                `;
            } else if (item.sumber === 'kalender') {
                tombolAksi = item.status_aktif === 1
                    ? `
                        <button type="button" class="action-btn activate"
                            title="Nonaktifkan Hari Libur"
                            data-action="status"
                            data-id="${escapeHTML(item.id)}"
                            data-status="0">
                            <i class="bi bi-toggle-on me-1"></i> Aktif
                        </button>
                    `
                    : `
                        <button type="button" class="action-btn deactivate"
                            title="Aktifkan Hari Libur"
                            data-action="status"
                            data-id="${escapeHTML(item.id)}"
                            data-status="1">
                            <i class="bi bi-toggle-off me-1"></i> Nonaktif
                        </button>
                    `;
            }

            const keteranganTampil = item.sumber === 'kalender'
                ? '-'
                : (item.keterangan || '-');

            return `
                <tr>
                    <td>${indeksAwal + index + 1}</td>
                    <td>${escapeHTML(formatTanggal(item.tanggal))}</td>
                    <td class="holiday-name">${escapeHTML(item.nama || '-')}</td>
                    <td>
                        <span class="holiday-badge ${badge}">
                            ${escapeHTML(item.jenis || '-')}
                        </span>
                    </td>
                    <td>${escapeHTML(keteranganTampil)}</td>
                    <td>
                        <div class="action-group">
                            ${tombolAksi}
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        document.getElementById('infoData').textContent =
            'Menampilkan ' + (indeksAwal + 1) + '–' + indeksAkhir +
            ' dari ' + hasil.length + ' data hari libur';

        tampilkanPagination(hasil.length, totalHalaman);
    }

    // ============================================================
    // MODAL TAMBAH DATA KHUSUS MPP
    // ============================================================
    function bukaTambah() {
        form.reset();

        document.getElementById('liburId').value = '';

        // Pastikan jenis hari libur tetap Khusus MPP.
        document.getElementById('jenisLibur').value = 'Khusus MPP';

        // Mode tambah: dapat memilih beberapa tanggal.
        kalenderLibur.set('mode', 'multiple');
        kalenderLibur.clear();

        document.getElementById('judulModal').textContent = 'Tambah Hari Libur';
        document.getElementById('petunjukTanggal').textContent =
            'Pilih satu atau beberapa tanggal sesuai kebutuhan.';

        modal.show();
    }

    // ============================================================
    // MODAL EDIT DATA KHUSUS MPP
    // ============================================================
    function editHariLibur(id) {
        const item = dataHariLibur.find(data => data.id === String(id));

        if (!item || item.sumber !== 'mpp') return;

        form.reset();

        document.getElementById('liburId').value = item.id;

        // Pastikan jenis hari libur tetap Khusus MPP.
        document.getElementById('jenisLibur').value = 'Khusus MPP';

        // Mode edit: hanya satu tanggal.
        kalenderLibur.set('mode', 'single');
        kalenderLibur.setDate(item.tanggal, true);

        document.getElementById('namaLibur').value = item.nama;
        document.getElementById('keteranganLibur').value = item.keterangan;

        document.getElementById('judulModal').textContent = 'Edit Hari Libur';
        document.getElementById('petunjukTanggal').textContent =
            'Pilih satu tanggal untuk hari libur khusus MPP.';

        modal.show();
    }

    // ============================================================
    // SIMPAN DATA KHUSUS MPP (POST / PUT)
    // ============================================================
    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const id = document.getElementById('liburId').value;

        const tanggalTerpilih = kalenderLibur.selectedDates.map(tanggal => {
            const tahun = tanggal.getFullYear();
            const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
            const hari = String(tanggal.getDate()).padStart(2, '0');

            return `${tahun}-${bulan}-${hari}`;
        });

        const nama = document.getElementById('namaLibur').value.trim();
        const keterangan = document.getElementById('keteranganLibur').value.trim();

        if (tanggalTerpilih.length === 0 || !nama) {
            alert('Tanggal dan nama hari libur wajib diisi.');
            return;
        }

        if (nama.length > 150) {
            alert('Nama hari libur maksimal 150 karakter.');
            return;
        }

        if (keterangan.length > 255) {
            alert('Keterangan maksimal 255 karakter.');
            return;
        }

        const data = {
            tanggal: id ? tanggalTerpilih[0] : tanggalTerpilih,
            nama: nama,
            jenis: 'Khusus MPP',
            keterangan: keterangan
        };

        const tanggalDuplikat = tanggalTerpilih.filter(tanggal =>
            dataHariLibur.some(item =>
                item.tanggal === tanggal && item.id !== id
            )
        );

        if (tanggalDuplikat.length > 0) {
            alert(
                'Tanggal berikut sudah terdaftar sebagai hari libur:\n' +
                tanggalDuplikat.map(formatTanggal).join(', ')
            );
            return;
        }

        tombolSimpan.disabled = true;
        tombolSimpan.textContent = 'Menyimpan...';

        try {
            const url = id
                ? apiHariLibur + '/' + encodeURIComponent(id)
                : apiHariLibur;

            const hasil = await requestAPI(
                url,
                id ? 'PUT' : 'POST',
                data
            );

            modal.hide();

            alert(hasil.message || 'Data hari libur berhasil disimpan.');

            window.location.reload();

        } catch (error) {
            alert(error.message);

        } finally {
            tombolSimpan.disabled = false;
            tombolSimpan.textContent = 'Simpan';
        }
    });

    // ============================================================
    // HAPUS DATA KHUSUS MPP (DELETE)
    // ============================================================
    async function hapusHariLibur(id) {
        const item = dataHariLibur.find(data => data.id === String(id));

        if (!item || item.sumber !== 'mpp') return;

        if (!confirm('Hapus hari libur "' + item.nama + '"?')) return;

        try {
            const hasil = await requestAPI(
                apiHariLibur + '/' + encodeURIComponent(id),
                'DELETE'
            );

            alert(hasil.message || 'Hari libur berhasil dihapus.');
            window.location.reload();

        } catch (error) {
            alert(error.message);
        }
    }

    // ============================================================
    // UBAH STATUS DATA KALENDER NODE 3 (PATCH)
    // ============================================================
    async function ubahStatusHariLibur(id, statusBaru, tombol) {
        const item = dataHariLibur.find(data => data.id === String(id));

        if (!item || item.sumber !== 'kalender') return;

        const statusLama = item.status_aktif === 1 ? 'Aktif' : 'Nonaktif';
        const statusTujuan = Number(statusBaru) === 1 ? 'Aktif' : 'Nonaktif';

        const konfirmasi = confirm(
            'Apakah Anda yakin ingin mengubah status "' +
            item.nama + '" dari ' + statusLama + ' menjadi ' + statusTujuan + '?'
        );

        if (!konfirmasi) return;

        tombol.disabled = true;

        try {
            const idKalender = String(id).replace(/^kalender_/, '');

            const hasil = await requestAPI(
                apiStatusKalender + '/' + encodeURIComponent(idKalender),
                'PATCH',
                { status_aktif: Number(statusBaru) }
            );

            alert(hasil.message || 'Status hari libur berhasil diperbarui.');

            await muatHariLibur();

        } catch (error) {
            alert(error.message);
            tombol.disabled = false;
        }
    }

    // ============================================================
    // DELEGASI KLIK TOMBOL AKSI TABEL
    // ============================================================
    tbody.addEventListener('click', function (event) {
        const tombol = event.target.closest('button[data-action]');

        if (!tombol) return;

        const id = tombol.dataset.id;
        const aksi = tombol.dataset.action;

        if (aksi === 'edit') {
            editHariLibur(id);
        }

        if (aksi === 'hapus') {
            hapusHariLibur(id);
        }

        if (aksi === 'status') {
            ubahStatusHariLibur(id, tombol.dataset.status, tombol);
        }
    });

    // ============================================================
    // EVENT FILTER DAN INISIALISASI
    // ============================================================
    document.getElementById('cariData').addEventListener(
        'click',
        cariDataHariLibur
    );

    document.getElementById('searchLibur').addEventListener(
        'keydown',
        function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                cariDataHariLibur();
            }
        }
    );

    muatHariLibur();
</script>
<?= $this->endSection() ?>