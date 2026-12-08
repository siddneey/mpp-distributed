<?= $this->extend('layouts/admin') ?>

<?= $this->section('pageTitle') ?>
<div class="page-heading">
    <div class="heading-main">
        <div>
            <h1>Pengaturan Layar</h1>
            <p>Kelola status Display dan daftar IP yang memiliki akses.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    .layar-content {
        padding: 0;
    }

    /* Heading halaman */
    .page-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 20px;
    }

    .heading-main {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .page-heading h1 {
        margin: 0;
        color: var(--navy);
        font-size: 23px;
        line-height: 1.25;
        font-weight: 700;
    }

    .page-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12.5px;
    }

    /* Notifikasi */
    .layar-notice {
        display: none;
        padding: 11px 14px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 12px;
        font-weight: 500;
    }

    .layar-notice.show {
        display: block;
    }

    .layar-notice.success {
        background: #eaf7ef;
        color: #198754;
        border: 1px solid #c9e9d5;
    }

    .layar-notice.error {
        background: #fff0f0;
        color: #d9534f;
        border: 1px solid #f2cccc;
    }

    .layar-notice.info {
        background: #eef5ff;
        color: #2860b7;
        border: 1px solid #d5e5fb;
    }

    /* Card tabel */
    .layar-table-card {
        background: var(--white, #fff);
        border: 1px solid var(--border, #e4e8ee);
        border-radius: 9px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(16, 35, 63, 0.03);
    }

    .layar-table-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 13px 18px;
        border-bottom: 1px solid var(--border, #e4e8ee);
        background: #fff;
    }

    .layar-table-heading {
        flex: 1;
        text-align: left;
    }

    .layar-table-heading h2 {
        margin: 0;
        color: var(--navy, #10233f);
        font-size: 14px;
        line-height: 1.3;
        font-weight: 700;
    }

    .layar-table-heading p {
        margin: 5px 0 0;
        color: var(--muted, #7b8798);
        font-size: 11.5px;
        line-height: 1.4;
    }

    /* Tombol */
    .btn-add-ip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 37px;
        padding: 0 14px;
        border: 1px solid var(--navy, #10233f);
        border-radius: 7px;
        background: var(--navy, #10233f);
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-add-ip:hover {
        background: var(--navy-light, #193456);
        border-color: var(--navy-light, #193456);
    }

    .btn-add-ip svg {
        width: 15px;
        height: 15px;
    }

    /* Filter */
    .layar-filter-panel {
        padding: 17px 18px;
        background: #fff;
        border: 1px solid var(--border, #e4e8ee);
        border-radius: 9px;
        margin-bottom: 14px;
    }

    .layar-filter-panel > strong {
        font-size: 13px;
        color: var(--navy);
        display: block;
        margin-bottom: 13px;
    }

    .layar-filter {
        display: grid;
        grid-template-columns: minmax(200px, 1fr) 140px auto;
        gap: 10px;
        align-items: center;
    }

    .layar-search-wrapper {
        position: relative;
        width: 100%;
    }

    .layar-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #8995a5;
        pointer-events: none;
    }

    .layar-search-icon svg {
        width: 15px;
        height: 15px;
    }

    .layar-search-input,
    .layar-ip-input {
        width: 100%;
        height: 38px;
        padding: 0 12px;
        border: 1px solid #dfe4ea;
        border-radius: 7px;
        background: #fff;
        color: var(--text, #1d2939);
        font-size: 12px;
        outline: none;
        box-sizing: border-box;
        transition: 0.2s;
    }

    .layar-search-input {
        padding-left: 34px;
    }

    .layar-search-input:focus,
    .layar-ip-input:focus {
        border-color: #8ba9d5;
        box-shadow: 0 0 0 3px rgba(40, 96, 183, 0.08);
    }

    .btn-cari-ip {
        height: 38px;
        padding: 0 20px;
        border: 0;
        border-radius: 7px;
        background: var(--navy, #10233f);
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
        white-space: nowrap;
    }

    .btn-cari-ip:hover {
        background: var(--navy-light, #193456);
    }

    .btn-cari-ip:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn-refresh-ip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 38px;
        padding: 0 13px;
        border: 1px solid #cbd8e8;
        border-radius: 7px;
        background: #edf3fb;
        color: #244b7b;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
        white-space: nowrap;
    }

    .btn-refresh-ip:hover {
        background: #dce8f7;
        border-color: #aebfd5;
        color: #183b68;
    }

    .btn-refresh-ip:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .btn-refresh-ip svg {
        width: 15px;
        height: 15px;
    }

    .btn-refresh-ip.spinning svg {
        animation: layar-spin 0.8s linear infinite;
    }

    @keyframes layar-spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Tabel */
    .layar-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .layar-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
        table-layout: fixed;
    }

    .layar-table thead th {
        height: 48px;
        padding: 10px 12px;
        background: #fafafa;
        border-bottom: 1px solid var(--border, #e4e8ee);
        color: #536176;
        font-size: 11.5px;
        font-weight: 600;
        text-align: center;
        white-space: nowrap;
    }

    .layar-table tbody td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf0f4;
        color: var(--text, #1d2939);
        font-size: 12px;
        text-align: center;
        vertical-align: middle;
    }

    .layar-table tbody tr:last-child td {
        border-bottom: none;
    }

    .layar-table tbody tr:hover {
        background: #fcfdff;
    }

    .layar-table .kolom-nama {
        text-align: left;
        padding-left: 22px;
    }

    .layar-name {
        color: var(--navy, #10233f);
        font-size: 12px;
        font-weight: 600;
    }

    .layar-muted {
        color: #8b96a5;
        font-size: 11.5px;
    }

    /* Ukuran kolom Display */
    .layar-table-display {
        min-width: 760px;
    }

    .layar-table-display th:nth-child(1),
    .layar-table-display td:nth-child(1) {
        width: 7%;
    }

    .layar-table-display th:nth-child(2),
    .layar-table-display td:nth-child(2) {
        width: 27%;
    }

    .layar-table-display th:nth-child(3),
    .layar-table-display td:nth-child(3) {
        width: 15%;
    }

    .layar-table-display th:nth-child(4),
    .layar-table-display td:nth-child(4) {
        width: 13%;
    }

    .layar-table-display th:nth-child(5),
    .layar-table-display td:nth-child(5) {
        width: 23%;
    }

    .layar-table-display th:nth-child(6),
    .layar-table-display td:nth-child(6) {
        width: 15%;
    }

    /* Ukuran kolom IP */
    .layar-table-ip {
        min-width: 500px;
    }

    .layar-table-ip th:nth-child(1),
    .layar-table-ip td:nth-child(1) {
        width: 10%;
    }

    .layar-table-ip th:nth-child(2),
    .layar-table-ip td:nth-child(2) {
        width: 35%;
    }

    .layar-table-ip th:nth-child(3),
    .layar-table-ip td:nth-child(3) {
        width: 35%;
        text-align: center;
        padding: 0;
    }

    .layar-table-ip th:nth-child(4),
    .layar-table-ip td:nth-child(4) {
        width: 20%;
    }

    /* Badge status */
    .layar-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .layar-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .badge-siap,
    .badge-aktif {
        background: #e8f6ee;
        color: #198754;
    }

    .badge-belum-siap {
        background: #fff5df;
        color: #b7791f;
    }

    .badge-offline,
    .badge-nonaktif {
        background: #f0f2f5;
        color: #7b8798;
    }

    /* Tombol aksi */
    .layar-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .layar-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: 1px solid #dfe4ea;
        border-radius: 7px;
        background: #fff;
        color: var(--navy, #10233f);
        cursor: pointer;
        transition: 0.2s;
    }

    .layar-action-btn svg {
        width: 15px;
        height: 15px;
    }

    .layar-action-btn:hover {
        background: #f1f5fa;
        border-color: #b9c8dc;
    }

    .layar-action-btn.power {
        color: #d9534f;
        border-color: #f0cece;
    }

    .layar-action-btn.power:hover {
        background: #fff0f0;
        border-color: #d9534f;
    }

    .layar-action-btn.power:disabled {
        color: #b7bdc6;
        background: #f7f8fa;
        border-color: #e5e8ec;
        cursor: not-allowed;
        opacity: 0.7;
    }

    .layar-action-btn.delete {
        color: #d9534f;
        border-color: #f0cece;
    }

    .layar-action-btn.delete:hover {
        background: #d9534f;
        color: #fff;
        border-color: #d9534f;
    }

    /* Empty state */
    .layar-empty {
        padding: 38px 20px !important;
        text-align: center !important;
        color: #929dad !important;
        font-size: 12px !important;
    }

    /* Footer tabel */
    .layar-table-footer {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        box-sizing: border-box;
        gap: 12px;
        padding: 12px 15px;
        border-top: 1px solid var(--border, #e4e8ee);
        color: #98a2b3;
        font-size: 11px;
    }

    .layar-table-footer span:first-child {
        flex: 0 0 auto;
        margin-right: auto;
        text-align: left;
    }

    .layar-table-footer span:last-child {
        flex: 0 1 auto;
        margin-left: auto;
        text-align: right;
    }

    /* Pagination Daftar IP */
    .layar-pagination {
        display: none;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        padding: 12px 15px;
        border-top: 1px solid var(--border, #e4e8ee);
    }

    .layar-pagination button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 9px;
        border: 1px solid #dfe4ea;
        border-radius: 6px;
        background: #fff;
        color: #536176;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .layar-pagination button:hover:not(:disabled):not(.active) {
        background: #f1f5fa;
        border-color: #b9c8dc;
    }

    .layar-pagination button.active {
        background: var(--navy, #10233f);
        border-color: var(--navy, #10233f);
        color: #fff;
    }

    .layar-pagination button:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .layar-pagination button svg {
        width: 13px;
        height: 13px;
    }

    /* Modal */
    .layar-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(11, 26, 48, 0.52);
        backdrop-filter: blur(2px);
    }

    .layar-modal.show {
        display: flex;
    }

    .layar-modal-dialog {
        width: 100%;
        max-width: 440px;
        background: #fff;
        border: 1px solid rgba(228, 232, 238, 0.9);
        border-radius: 11px;
        overflow: hidden;
        box-shadow: 0 16px 45px rgba(16, 35, 63, 0.2);
        animation: layar-modal-in 0.18s ease;
    }

    @keyframes layar-modal-in {
        from {
            opacity: 0;
            transform: translateY(8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .layar-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 18px;
        background: var(--navy, #10233f);
        border-bottom: 1px solid var(--navy, #10233f);
    }

    .layar-modal-header h3 {
        margin: 0;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.4;
    }

    .layar-modal-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: rgba(255, 255, 255, 0.8);
        cursor: pointer;
        transition: 0.2s;
    }

    .layar-modal-close:hover {
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
    }

    .layar-modal-close svg {
        width: 17px;
        height: 17px;
    }

    .layar-modal-body {
        padding: 20px 18px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .detail-item {
        padding: 12px;
        background: #f8f9fb;
        border: 1px solid #edf0f4;
        border-radius: 7px;
        min-width: 0;
    }

    .detail-item.full {
        grid-column: 1 / -1;
    }

    .detail-label {
        margin-bottom: 6px;
        color: #8792a2;
        font-size: 10.5px;
        font-weight: 500;
    }

    .detail-value {
        color: var(--navy, #10233f);
        font-size: 12px;
        font-weight: 600;
        word-break: break-word;
    }

    .layar-modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        padding: 13px 18px;
        background: #fff;
        border-top: 1px solid var(--border, #e4e8ee);
    }

    .layar-modal-btn,
    .btn-modal-batal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 35px;
        padding: 0 16px;
        border: 1px solid #d9534f;
        border-radius: 7px;
        background: #fff;
        color: #d9534f;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .layar-modal-btn:hover,
    .btn-modal-batal:hover {
        background: #fff0f0;
        border-color: #c9433f;
        color: #c9433f;
    }

    .btn-modal-simpan {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 35px;
        padding: 0 17px;
        border: 1px solid var(--navy, #10233f);
        border-radius: 7px;
        background: var(--navy, #10233f);
        color: #fff;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-modal-simpan:hover {
        background: var(--navy-light, #193456);
        border-color: var(--navy-light, #193456);
    }

    .btn-modal-simpan:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .modal-tambah-ip .layar-modal-dialog {
        max-width: 420px;
    }

    /* PLACEHOLDER MODAL INSTANSI */
    #modalTambahIP input::placeholder,
    #modalTambahIP textarea::placeholder {
        color: #9ca3af;
        font-style: italic;
        opacity: 0.65;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .page-heading {
            display: block;
        }

        .layar-filter {
            grid-template-columns: minmax(0, 1fr) auto;
        }

        .btn-cari-ip {
            grid-column: 1;
        }

        .btn-refresh-ip {
            grid-column: 2;
            grid-row: 1 / 3;
        }
    }

    @media (max-width: 600px) {
        .layar-table-head {
            padding: 12px;
        }

        .btn-add-ip {
            height: 34px;
            padding: 0 10px;
            font-size: 11px;
        }

        .layar-filter-panel {
            padding: 12px;
        }

        .layar-filter {
            grid-template-columns: 1fr;
        }

        .btn-cari-ip,
        .btn-refresh-ip {
            grid-column: auto;
            grid-row: auto;
            width: 100%;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-item.full {
            grid-column: auto;
        }

        .layar-modal {
            padding: 12px;
        }

        .layar-modal-dialog {
            max-width: 100%;
        }

        .layar-modal-footer {
            padding: 12px 15px;
        }

        .layar-table-footer {
            align-items: flex-start;
            gap: 6px;
            flex-direction: column;
        }

        .layar-table-footer span:last-child {
            margin-left: 0;
            text-align: left;
        }

        .layar-pagination {
            justify-content: center;
            flex-wrap: wrap;
        }
    }
</style>

<div class="layar-content">

    <div id="layarNotice" class="layar-notice"></div>

    <!-- STATUS DISPLAY -->
    <div class="layar-table-card">

        <div class="layar-table-head">
            <div class="layar-table-heading">
                <h2>Status Layar Display</h2>
                <p>Informasi koneksi, kesiapan audio, dan aktivitas login seluruh layar Display.</p>
            </div>
        </div>

        <div class="layar-table-wrapper">
            <table class="layar-table layar-table-display">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Layar Display</th>
                        <th>Status Layar</th>
                        <th>Audio</th>
                        <th>Login Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="layarBody">
                    <tr>
                        <td colspan="6" class="layar-empty">
                            Memuat data Display...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="layar-table-footer">
            <span id="resultInfoLayar">Memuat data Display...</span>
            <span>
                Data mencakup informasi koneksi, kesiapan audio, dan aktivitas login Display
            </span>
        </div>
    </div>

    <!-- FILTER IP -->
    <div class="layar-filter-panel">
        <strong>
            <i class="bi bi-funnel"></i>
            Filter Data IP Address
        </strong>

        <div class="layar-filter">

            <div class="layar-search-wrapper">
                <span class="layar-search-icon">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </span>

                <input
                    type="text"
                    id="searchIP"
                    class="layar-search-input"
                    placeholder="Cari IP address..."
                    autocomplete="off"
                >
            </div>

            <button
                type="button"
                class="btn-cari-ip"
                id="cariIPBtn"
            >
                <i class="bi bi-search"></i>
                Cari Data
            </button>

            <button
                type="button"
                class="btn-refresh-ip"
                id="refreshIPBtn"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 7v5h-5"></path>
                    <path d="M4 17v-5h5"></path>
                    <path d="M5.5 9a7 7 0 0 1 12-2L20 12"></path>
                    <path d="M18.5 15a7 7 0 0 1-12 2L4 12"></path>
                </svg>
                Refresh
            </button>

        </div>
    </div>

    <!-- DAFTAR IP AKSES -->
    <div class="layar-table-card">

        <div class="layar-table-head">
            <div class="layar-table-heading">
                <h2>Daftar IP Akses</h2>
                <p>Kelola IP address yang diizinkan mengakses sistem.</p>
            </div>

            <button
                type="button"
                class="btn-add-ip"
                id="btnBukaTambahIP"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14"></path>
                    <path d="M5 12h14"></path>
                </svg>
                Tambah IP Address
            </button>
        </div>

        <div class="layar-table-wrapper">
            <table class="layar-table layar-table-ip">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>IP Address</th>
                        <th>Ditambahkan pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="ipBody">
                    <tr>
                        <td colspan="4" class="layar-empty">
                            Memuat daftar IP...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="layar-table-footer">
            <span id="resultInfoIP">Memuat daftar IP...</span>
            <span>
                Data mencakup informasi IP address yang memiliki akses ke sistem
            </span>
        </div>

        <!-- PAGINATION IP -->
        <div id="paginationIP" class="layar-pagination"></div>

    </div>

</div>

<!-- MODAL DETAIL DISPLAY -->
<div
    class="layar-modal"
    id="modalDetailLayar"
    aria-hidden="true"
>
    <div class="layar-modal-dialog">

        <div class="layar-modal-header">
            <h3>Detail Display</h3>

            <button
                type="button"
                class="layar-modal-close"
                data-close-modal="modalDetailLayar"
                aria-label="Tutup"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m18 6-12 12"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <div class="layar-modal-body">
            <div class="detail-grid">

                <div class="detail-item full">
                    <div class="detail-label">Nama Layar</div>
                    <div class="detail-value" id="detailNamaLayar">-</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Login Terakhir</div>
                    <div class="detail-value" id="detailLoginTerakhir">-</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Status Koneksi</div>
                    <div class="detail-value" id="detailStatus">-</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Kesiapan Audio</div>
                    <div class="detail-value" id="detailAudio">-</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Last Seen</div>
                    <div class="detail-value" id="detailLastSeen">-</div>
                </div>

            </div>
        </div>

        <div class="layar-modal-footer">
            <button
                type="button"
                class="layar-modal-btn"
                data-close-modal="modalDetailLayar"
            >
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH IP -->
<div
    class="layar-modal modal-tambah-ip"
    id="modalTambahIP"
    aria-hidden="true"
>
    <div class="layar-modal-dialog">

        <div class="layar-modal-header">
            <h3>Tambah IP Address</h3>

            <button
                type="button"
                class="layar-modal-close"
                data-close-modal="modalTambahIP"
                aria-label="Tutup"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m18 6-12 12"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <form id="formTambahIP">

            <div class="layar-modal-body">
                <label
                    for="ipBaru"
                    class="detail-label"
                    style="display:block; margin-bottom:7px;"
                >
                    IP Address
                </label>

                <input
                    type="text"
                    id="ipBaru"
                    name="ip_address"
                    class="layar-ip-input"
                    placeholder="Masukkan IP Address"
                    autocomplete="off"
                >
            </div>

            <div class="layar-modal-footer">
                <button
                    type="button"
                    class="btn-modal-batal"
                    id="btnBatalTambahIP"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-modal-simpan"
                    id="tambahIPBtn"
                >
                    Simpan IP
                </button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
(() => {
    'use strict';

    /* URL API */
    const URL_STATUS_LAYAR =
        "<?= site_url('admin/layar/status') ?>";

    const URL_DAFTAR_IP =
        "<?= site_url('admin/layar/ip') ?>";

    const URL_LOGOUT_LAYAR =
        "<?= site_url('admin/layar/logout') ?>";

    /* Element */
    const layarBody = document.getElementById('layarBody');
    const ipBody = document.getElementById('ipBody');
    const layarNotice = document.getElementById('layarNotice');

    const resultInfoLayar = document.getElementById('resultInfoLayar');
    const resultInfoIP = document.getElementById('resultInfoIP');

    const paginationIP = document.getElementById('paginationIP');

    const searchIP = document.getElementById('searchIP');
    const cariIPBtn = document.getElementById('cariIPBtn');
    const refreshIPBtn = document.getElementById('refreshIPBtn');

    const formTambahIP = document.getElementById('formTambahIP');
    const ipBaru = document.getElementById('ipBaru');
    const tambahIPBtn = document.getElementById('tambahIPBtn');

    const btnBukaTambahIP =
        document.getElementById('btnBukaTambahIP');

    const btnBatalTambahIP =
        document.getElementById('btnBatalTambahIP');

    /* State */
    let daftarLayar = [];
    let daftarIP = [];
    let appliedSearchIP = '';

    const IP_PER_PAGE = 10;
    let currentPageIP = 1;

    let intervalStatus = null;
    let intervalIP = null;

    let sedangMemuat = false;
    let sedangLogout = false;
    let sedangTambahIP = false;
    let sedangHapusIP = false;

    /* Helper */
    function tampilkanPesan(pesan, tipe = 'success') {
        layarNotice.textContent = pesan;
        layarNotice.className = `layar-notice show ${tipe}`;

        clearTimeout(tampilkanPesan.timeout);

        tampilkanPesan.timeout = setTimeout(() => {
            layarNotice.classList.remove('show');
        }, 5000);
    }

    function buatSel(teks, className = '') {
        const td = document.createElement('td');

        if (className) {
            td.className = className;
        }

        td.textContent = teks ?? '-';

        return td;
    }

    function buatBadge(teks, className) {
        const badge = document.createElement('span');

        badge.className = `layar-badge ${className}`;
        badge.textContent = teks;

        return badge;
    }

    function formatTanggal(tanggal) {
        if (!tanggal) {
            return '-';
        }

        const parsed = new Date(
            String(tanggal).replace(' ', 'T')
        );

        if (Number.isNaN(parsed.getTime())) {
            return tanggal;
        }

        return parsed.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        });
    }

    async function requestAPI(url, options = {}) {
        const response = await fetch(url, {
            credentials: 'same-origin',
            ...options,
            headers: {
                Accept: 'application/json',
                ...(options.headers || {}),
            },
        });

        let hasil;

        try {
            hasil = await response.json();
        } catch {
            hasil = {
                status: false,
                message: 'Respons server tidak valid.',
            };
        }

        if (!response.ok || hasil.status === false) {
            throw new Error(
                hasil.message || 'Permintaan gagal diproses.'
            );
        }

        return hasil;
    }

    function buatIconEye() {
        return `
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
        `;
    }

    function buatIconPower() {
        return `
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2v10"></path>
                <path d="M5.5 5.5a9 9 0 1 0 13 0"></path>
            </svg>
        `;
    }

    function buatIconTrash() {
        return `
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h18"></path>
                <path d="M8 6V4h8v2"></path>
                <path d="m19 6-1 14H6L5 6"></path>
                <path d="M10 11v5"></path>
                <path d="M14 11v5"></path>
            </svg>
        `;
    }

    /* Modal */
    function bukaModal(id) {
        const modal = document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
    }

    function tutupModal(id) {
        const modal = document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-close-modal]').forEach(btn => {
        btn.addEventListener('click', () => {
            tutupModal(btn.getAttribute('data-close-modal'));
        });
    });

    document.querySelectorAll('.layar-modal').forEach(modal => {
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                tutupModal(modal.id);
            }
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.layar-modal.show')
                .forEach(modal => tutupModal(modal.id));
        }
    });

    /* Ambil status Display */
    async function ambilStatusLayar() {
        try {
            const hasil = await requestAPI(URL_STATUS_LAYAR);

            daftarLayar = Array.isArray(hasil.data)
                ? hasil.data
                : [];

            tampilkanLayar();

        } catch (error) {
            console.error('Gagal mengambil status Display:', error);

            if (!daftarLayar.length) {
                layarBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="layar-empty">
                            Gagal mengambil data Display.
                        </td>
                    </tr>
                `;

                resultInfoLayar.textContent = 'Data Display gagal dimuat';
            }
        }
    }

    function tampilkanLayar() {
        layarBody.innerHTML = '';

        if (!daftarLayar.length) {
            layarBody.innerHTML = `
                <tr>
                    <td colspan="6" class="layar-empty">
                        <i class="bi bi-inbox"></i>
                        <br>
                        <strong>Belum ada data Display</strong>
                        <br>
                        <small>Data Display belum tersedia dalam sistem.</small>
                    </td>
                </tr>
            `;

            resultInfoLayar.textContent =
                'Menampilkan 0 dari 0 Display';

            return;
        }

        daftarLayar.forEach((layar, index) => {
            const tr = document.createElement('tr');

            tr.appendChild(buatSel(index + 1));

            tr.appendChild(
                buatSel(
                    layar.nama_kelompok || '-',
                    'kolom-nama layar-name'
                )
            );

            const tdStatus = document.createElement('td');
            const online = Boolean(layar.aktif);

            tdStatus.appendChild(
                online
                    ? buatBadge('Online', 'badge-aktif')
                    : buatBadge('Offline', 'badge-offline')
            );

            tr.appendChild(tdStatus);

            const tdAudio = document.createElement('td');
            const audioAktif = Boolean(layar.audio_ready);

            tdAudio.appendChild(
                audioAktif
                    ? buatBadge('Aktif', 'badge-aktif')
                    : buatBadge('Nonaktif', 'badge-nonaktif')
            );

            tr.appendChild(tdAudio);

            tr.appendChild(
                buatSel(
                    formatTanggal(layar.login_terakhir),
                    'layar-muted'
                )
            );

            const tdAksi = document.createElement('td');
            const actions = document.createElement('div');

            actions.className = 'layar-actions';

            const btnDetail = document.createElement('button');

            btnDetail.type = 'button';
            btnDetail.className = 'layar-action-btn';
            btnDetail.title = 'Detail Display';
            btnDetail.setAttribute('aria-label', 'Detail Display');
            btnDetail.innerHTML = buatIconEye();

            btnDetail.addEventListener('click', () => {
                lihatDetailLayar(layar);
            });

            actions.appendChild(btnDetail);

            const btnPower = document.createElement('button');

            btnPower.type = 'button';
            btnPower.className = 'layar-action-btn power';
            btnPower.title = online
                ? 'Keluarkan Display dari sesi'
                : 'Display sedang offline';

            btnPower.setAttribute(
                'aria-label',
                'Keluarkan Display dari sesi'
            );

            btnPower.innerHTML = buatIconPower();
            btnPower.disabled = !online;

            btnPower.addEventListener('click', () => {
                logoutLayar(
                    layar.kelompok_id,
                    layar.nama_kelompok
                );
            });

            actions.appendChild(btnPower);

            tdAksi.appendChild(actions);
            tr.appendChild(tdAksi);

            layarBody.appendChild(tr);
        });

        resultInfoLayar.textContent =
            `Menampilkan ${daftarLayar.length} dari ${daftarLayar.length} Display`;
    }

    /* Detail Display */
    function lihatDetailLayar(layar) {
        document.getElementById('detailNamaLayar').textContent =
            layar.nama_kelompok || '-';

        document.getElementById('detailLoginTerakhir').textContent =
            formatTanggal(layar.login_terakhir);

        document.getElementById('detailLastSeen').textContent =
            formatTanggal(layar.last_seen);

        document.getElementById('detailStatus').textContent =
            layar.aktif ? 'Online' : 'Offline';

        document.getElementById('detailAudio').textContent =
            layar.audio_ready ? 'Aktif' : 'Nonaktif';

        bukaModal('modalDetailLayar');
    }

    /* Logout paksa Display */
    async function logoutLayar(kelompokId, namaKelompok) {
        if (sedangLogout) {
            return;
        }

        const konfirmasi = confirm(
            `Keluarkan Display "${namaKelompok}" dari sesi aktif?`
        );

        if (!konfirmasi) {
            return;
        }

        sedangLogout = true;

        try {
            const hasil = await requestAPI(
                `${URL_LOGOUT_LAYAR}/${kelompokId}`,
                {
                    method: 'POST',
                }
            );

            tampilkanPesan(
                hasil.message ||
                'Display berhasil dikeluarkan dari sesi.',
                'success'
            );

            await ambilStatusLayar();

        } catch (error) {
            console.error('Logout Display gagal:', error);

            tampilkanPesan(
                error.message || 'Gagal mengeluarkan Display.',
                'error'
            );

        } finally {
            sedangLogout = false;
        }
    }

    /* Ambil daftar IP */
    async function ambilDaftarIP() {
        try {
            const hasil = await requestAPI(URL_DAFTAR_IP);

            daftarIP = Array.isArray(hasil.data)
                ? hasil.data
                : [];

            tampilkanIP();

        } catch (error) {
            console.error('Gagal mengambil daftar IP:', error);

            if (!daftarIP.length) {
                ipBody.innerHTML = `
                    <tr>
                        <td colspan="4" class="layar-empty">
                            Gagal mengambil daftar IP.
                        </td>
                    </tr>
                `;

                resultInfoIP.textContent = 'Data IP gagal dimuat';
                paginationIP.style.display = 'none';
                paginationIP.innerHTML = '';
            }
        }
    }

    /* Tampilkan daftar IP sesuai halaman */
    function tampilkanIP() {
        ipBody.innerHTML = '';
        paginationIP.innerHTML = '';
        paginationIP.style.display = 'none';

        const keyword = appliedSearchIP.trim().toLowerCase();

        const daftarFilter = daftarIP.filter(item => {
            const ip = String(item.ip_address || '').toLowerCase();
            return ip.includes(keyword);
        });

        const totalData = daftarFilter.length;
        const totalHalaman = Math.ceil(totalData / IP_PER_PAGE);

        // Pastikan halaman tetap valid jika jumlah data berubah
        if (totalHalaman === 0) {
            currentPageIP = 1;
        } else if (currentPageIP > totalHalaman) {
            currentPageIP = totalHalaman;
        }

        if (!totalData) {
            const belumAdaData = daftarIP.length === 0;

            ipBody.innerHTML = `
                <tr>
                    <td colspan="4" class="layar-empty">
                        <i class="bi ${belumAdaData ? 'bi-inbox' : 'bi-search'}"></i>
                        <br>
                        <strong>
                            ${
                                belumAdaData
                                    ? 'Belum ada IP address yang terdaftar'
                                    : 'IP address tidak ditemukan'
                            }
                        </strong>
                        <br>
                        <small>
                            ${
                                belumAdaData
                                    ? 'Data IP address belum tersedia dalam sistem.'
                                    : 'Coba gunakan kata kunci pencarian yang berbeda.'
                            }
                        </small>
                    </td>
                </tr>
            `;

            resultInfoIP.textContent =
                `Menampilkan 0 dari ${daftarIP.length} IP address`;

            return;
        }

        const offset = (currentPageIP - 1) * IP_PER_PAGE;

        const dataHalaman = daftarFilter.slice(
            offset,
            offset + IP_PER_PAGE
        );

        dataHalaman.forEach((item, index) => {
            const tr = document.createElement('tr');

            // Kolom No
            tr.appendChild(buatSel(offset + index + 1));

            // Kolom IP Address
            tr.appendChild(
                buatSel(
                    item.ip_address || '-',
                    'kolom-nama layar-name'
                )
            );

            // Kolom Ditambahkan Pada
            tr.appendChild(
                buatSel(
                    formatTanggal(item.created_at),
                    'kolom-nama layar-muted'
                )
            );

            // Kolom Aksi
            const tdAksi = document.createElement('td');
            const actions = document.createElement('div');

            actions.className = 'layar-actions';

            const btnHapus = document.createElement('button');

            btnHapus.type = 'button';
            btnHapus.className = 'layar-action-btn delete';
            btnHapus.title = 'Hapus IP';
            btnHapus.setAttribute('aria-label', 'Hapus IP');
            btnHapus.innerHTML = buatIconTrash();

            btnHapus.addEventListener('click', () => {
                hapusIP(item.id, item.ip_address);
            });

            actions.appendChild(btnHapus);
            tdAksi.appendChild(actions);
            tr.appendChild(tdAksi);

            ipBody.appendChild(tr);
        });

        const dataAwal = offset + 1;
        const dataAkhir = Math.min(
            offset + IP_PER_PAGE,
            totalData
        );

        resultInfoIP.textContent =
            `Menampilkan ${dataAwal}–${dataAkhir} dari ${totalData} IP address`;

        // Pagination hanya muncul jika data lebih dari 10
        if (totalData > IP_PER_PAGE) {
            tampilkanPaginationIP(totalHalaman);
        }
    }

    /* Pagination Daftar IP */
    function tampilkanPaginationIP(totalHalaman) {
        paginationIP.innerHTML = '';
        paginationIP.style.display = 'flex';

        // Tombol sebelumnya
        const btnSebelumnya = document.createElement('button');

        btnSebelumnya.type = 'button';
        btnSebelumnya.title = 'Halaman sebelumnya';
        btnSebelumnya.disabled = currentPageIP === 1;

        btnSebelumnya.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"></path>
            </svg>
        `;

        btnSebelumnya.addEventListener('click', () => {
            if (currentPageIP > 1) {
                currentPageIP--;
                tampilkanIP();
            }
        });

        paginationIP.appendChild(btnSebelumnya);

        // Nomor halaman
        for (let halaman = 1; halaman <= totalHalaman; halaman++) {
            const btnHalaman = document.createElement('button');

            btnHalaman.type = 'button';
            btnHalaman.textContent = halaman;

            if (halaman === currentPageIP) {
                btnHalaman.classList.add('active');
                btnHalaman.setAttribute('aria-current', 'page');
            }

            btnHalaman.addEventListener('click', () => {
                currentPageIP = halaman;
                tampilkanIP();
            });

            paginationIP.appendChild(btnHalaman);
        }

        // Tombol berikutnya
        const btnBerikutnya = document.createElement('button');

        btnBerikutnya.type = 'button';
        btnBerikutnya.title = 'Halaman berikutnya';
        btnBerikutnya.disabled = currentPageIP === totalHalaman;

        btnBerikutnya.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6"></path>
            </svg>
        `;

        btnBerikutnya.addEventListener('click', () => {
            if (currentPageIP < totalHalaman) {
                currentPageIP++;
                tampilkanIP();
            }
        });

        paginationIP.appendChild(btnBerikutnya);
    }

    /* Modal Tambah IP */
    btnBukaTambahIP.addEventListener('click', () => {
        bukaModal('modalTambahIP');
        ipBaru.focus();
    });

    btnBatalTambahIP.addEventListener('click', () => {
        tutupModal('modalTambahIP');
        ipBaru.value = '';
    });

    /* Tambah IP */
    formTambahIP.addEventListener('submit', async event => {
        event.preventDefault();

        if (sedangTambahIP) {
            return;
        }

        const ip = ipBaru.value.trim();

        if (!ip) {
            tampilkanPesan('IP address wajib diisi.', 'error');
            ipBaru.focus();
            return;
        }

        sedangTambahIP = true;
        tambahIPBtn.disabled = true;
        tambahIPBtn.textContent = 'Menyimpan...';

        try {
            const formData = new FormData();

            formData.append('ip_address', ip);

            const hasil = await requestAPI(
                URL_DAFTAR_IP,
                {
                    method: 'POST',
                    body: formData,
                }
            );

            tampilkanPesan(
                hasil.message || 'IP address berhasil ditambahkan.',
                'success'
            );

            ipBaru.value = '';
            tutupModal('modalTambahIP');

            // Kembali ke halaman pertama setelah data ditambahkan
            currentPageIP = 1;

            await ambilDaftarIP();

        } catch (error) {
            tampilkanPesan(
                error.message || 'Gagal menambahkan IP address.',
                'error'
            );

        } finally {
            sedangTambahIP = false;
            tambahIPBtn.disabled = false;
            tambahIPBtn.textContent = 'Simpan IP';
        }
    });

    /* Hapus IP */
    async function hapusIP(id, ipAddress) {
        if (sedangHapusIP) {
            return;
        }

        const konfirmasi = confirm(
            `Hapus IP address "${ipAddress}" dari daftar akses?`
        );

        if (!konfirmasi) {
            return;
        }

        sedangHapusIP = true;

        try {
            const hasil = await requestAPI(
                `${URL_DAFTAR_IP}/${id}`,
                {
                    method: 'DELETE',
                }
            );

            tampilkanPesan(
                hasil.message || 'IP address berhasil dihapus.',
                'success'
            );

            // Halaman akan menyesuaikan jika jumlah data berkurang
            await ambilDaftarIP();

        } catch (error) {
            console.error('Hapus IP gagal:', error);

            tampilkanPesan(
                error.message || 'Gagal menghapus IP address.',
                'error'
            );

        } finally {
            sedangHapusIP = false;
        }
    }

    /* Pencarian IP */
    function terapkanFilterIP() {
        appliedSearchIP = searchIP.value.trim();
        currentPageIP = 1;
        tampilkanIP();
    }

    cariIPBtn.addEventListener('click', terapkanFilterIP);

    searchIP.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            terapkanFilterIP();
        }
    });

    /* Refresh IP dan status Display */
    refreshIPBtn.addEventListener('click', async () => {
        if (refreshIPBtn.disabled) {
            return;
        }

        refreshIPBtn.classList.add('spinning');
        refreshIPBtn.disabled = true;

        appliedSearchIP = '';
        searchIP.value = '';
        currentPageIP = 1;

        tampilkanIP();

        try {
            await Promise.all([
                ambilStatusLayar(),
                ambilDaftarIP(),
            ]);

            tampilkanPesan(
                'Data berhasil diperbarui.',
                'success'
            );

        } catch (error) {
            tampilkanPesan(
                error.message || 'Gagal memperbarui data.',
                'error'
            );

        } finally {
            refreshIPBtn.classList.remove('spinning');
            refreshIPBtn.disabled = false;
        }
    });

    /* Load data */
    async function muatSemuaData() {
        if (sedangMemuat) {
            return;
        }

        sedangMemuat = true;

        try {
            await Promise.all([
                ambilStatusLayar(),
                ambilDaftarIP(),
            ]);
        } finally {
            sedangMemuat = false;
        }
    }

    muatSemuaData();

    // Auto refresh status Display setiap 5 detik
    intervalStatus = setInterval(() => {
        ambilStatusLayar();
    }, 5000);

    // Auto refresh daftar IP setiap 15 detik
    intervalIP = setInterval(() => {
        ambilDaftarIP();
    }, 15000);

    window.addEventListener('beforeunload', () => {
        clearInterval(intervalStatus);
        clearInterval(intervalIP);
    });

})();
</script>

<?= $this->endSection() ?>