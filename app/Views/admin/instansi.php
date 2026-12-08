<?= $this->extend('layouts/admin') ?>

<?= $this->section('pageTitle') ?>
<div class="page-heading">
    <div class="heading-main">
        <div>
            <h1>Instansi</h1>
            <p>Kelola data instansi dan layanan yang tersedia.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
:root {
    --navy: #10233f;
    --navy-dark: #0b1a30;
    --navy-light: #193456;
    --yellow: #f5c542;
    --yellow-soft: #fff8dc;
    --bg: #f4f6f9;
    --white: #ffffff;
    --text: #1d2939;
    --muted: #7b8798;
    --border: #e4e8ee;
    --green: #198754;
    --red: #d9534f;
}

/* CONTENT */
.instansi-content {
    padding: 0;
}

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

/* STATISTIK */
.instansi-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 20px;
}

.stat-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 8px;
    min-height: 78px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 13px;
}

.stat-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 8px;
    background: var(--yellow-soft);
    color: var(--navy);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.stat-info small {
    display: block;
    color: var(--muted);
    font-size: 11px;
    margin-bottom: 3px;
}

.stat-info strong {
    display: block;
    color: var(--navy);
    font-size: 18px;
    font-weight: 700;
}

/* FILTER */
.instansi-filter-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 11px;
    padding: 17px 18px 18px;
    margin-bottom: 18px;
}

.filter-title {
    display: flex;
    align-items: center;
    gap: 7px;
    color: var(--navy);
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 14px;
}

.filter-title i {
    color: #64748b;
    font-size: 14px;
}

.instansi-filter {
    display: grid;
    grid-template-columns: minmax(220px, 1fr) 170px 170px auto;
    align-items: end;
    gap: 12px;
}

.filter-field-label {
    display: block;
    margin-bottom: 6px;
    color: var(--muted);
    font-size: 11px;
    font-weight: 700;
}

.search-wrapper {
    min-width: 0;
}

.search-control {
    position: relative;
}

.search-control i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 14px;
    pointer-events: none;
}

.search-input {
    width: 100%;
    height: 39px;
    border: 1px solid #dfe4ea;
    border-radius: 7px;
    background: var(--white);
    color: var(--text);
    font-family: inherit;
    font-size: 12.5px;
    padding: 0 12px 0 34px;
    outline: none;
}

.search-input:focus,
.group-select:focus {
    border-color: #aab7c8;
    box-shadow: 0 0 0 3px rgba(16, 35, 63, 0.08);
}

.group-select-wrap {
    position: relative;
    width: 100%;
    display: flex;
    flex-direction: column;
}

.group-select-wrap::after {
    content: "";
    position: absolute;
    top: 35px;
    right: 13px;
    width: 8px;
    height: 8px;
    border-right: 1.7px solid #475569;
    border-bottom: 1.7px solid #475569;
    transform: rotate(45deg);
    pointer-events: none;
}

.group-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    display: block;
    width: 100%;
    height: 39px;
    border: 1px solid #dfe4ea;
    border-radius: 7px;
    background: var(--white);
    color: #475467;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 400;
    text-align: left;
    text-align-last: left;
    padding: 0 28px 0 12px;
    outline: none;
    cursor: pointer;
}

.group-select option {
    font-weight: 400;
    text-align: left;
}

.btn-add {
    height: 39px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 16px;
    border: none;
    border-radius: 7px;
    background: var(--navy);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn-add:hover {
    background: var(--navy-light);
    color: #fff;
}

.instansi-search-btn {
    height: 39px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 24px;
    min-width: 140px;
    border: 0;
    border-radius: 7px;
    background: var(--navy);
    color: white;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
}

.instansi-search-btn:hover {
    background: var(--navy-light);
}

/* TABLE */
.instansi-table-head {
    padding: 13px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 6px;
    border-bottom: 1px solid var(--border);
}

.instansi-table-head h2 {
    font-size: 14px;
    font-weight: 700;
    color: var(--navy);
    margin: 0;
}

.instansi-table-head p {
    font-size: 11.5px;
    color: var(--muted);
    margin: 5px 0 0;
}

.instansi-table-card {
    margin-top: 20px;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(16,35,63,0.05);
}

.instansi-table-wrapper {
    overflow-x: auto;
}

.instansi-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
    font-size: 13px;
}

.instansi-table thead th {
    height: 52px;
    padding: 0 14px;
    background: #fafafa;
    border-bottom: 1px solid var(--border);
    color: #64748b;
    text-align: center;
    vertical-align: middle;
    font-size: 12px;
    font-weight: 600;
}

.instansi-table thead th:nth-child(1) { width: 23%; }
.instansi-table thead th:nth-child(2) { width: 36%; }
.instansi-table thead th:nth-child(3) { width: 15%; }
.instansi-table thead th:nth-child(4) { width: 13%; }
.instansi-table thead th:nth-child(5) { width: 13%; }

.instansi-table tbody td {
    padding: 14px;
    border-bottom: 1px solid #edf0f3;
    color: #64748b;
    vertical-align: top;
}

.instansi-table tbody td:nth-child(3),
.instansi-table tbody td:nth-child(4) {
    text-align: center;
    vertical-align: top;
}

.instansi-table tbody td:nth-child(3) .service-count-badge,
.instansi-table tbody td:nth-child(4) .status-badge {
    margin-left: auto;
    margin-right: auto;
}

.instansi-table tbody td:nth-child(4) .status-badge {
    justify-content: center;
}

.instansi-table tbody tr:last-child td {
    border-bottom: none;
}

.instansi-table tbody tr:hover td {
    background: #fcfcfc;
}

/* NAMA INSTANSI */
.instansi-cell {
    padding-left: 20px !important;
}

.instansi-name {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    padding-left: 5px;
}

.instansi-name .instansi-group {
    display: inline-flex;
    align-items: center;
    font-size: 10px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 5px;
    white-space: nowrap;
}

.instansi-name .instansi-title {
    font-size: 12px;
    font-weight: 600;
    color: var(--navy);
    line-height: 1.4;
}

.instansi-audio-actions {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 2px;
    margin-bottom: 10px;
}

.instansi-audio-actions .sound-btn {
    width: 26px;
    height: 26px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    flex-shrink: 0;
}

.instansi-info {
    min-width: 0;
}

.instansi-title {
    color: #64748b;
    font-weight: 700;
    font-size: 13px;
    margin-bottom: 5px;
}

.instansi-group {
    display: inline-block;
    color: #7b8798;
    background: #f1f3f5;
    border-radius: 5px;
    padding: 3px 7px;
    font-size: 10px;
}

/* SOUND */
.sound-btn {
    width: 32px;
    height: 32px;
    min-width: 32px;
    border: 1px solid #eadfbd;
    border-radius: 7px;
    background: var(--yellow-soft);
    color: #806600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: 0.2s ease;
}

.sound-btn:hover {
    background: var(--yellow);
    color: var(--navy);
    border-color: var(--yellow);
}

.sound-btn.speaking {
    background: var(--yellow);
    color: var(--navy);
    border-color: var(--yellow);
}

/* LAYANAN */
.service-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.service-item {
    display: flex;
    align-items: flex-start;
    gap: 7px;
    color: #64748b;
    line-height: 1.4;
}

.service-item i {
    color: var(--green);
    font-size: 13px;
    margin-top: 2px;
}

.service-count-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 88px;
    padding: 6px 10px;
    border-radius: 6px;
    background: #f1f3f5;
    color: var(--navy);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* STATUS */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #198754;
    font-size: 11px;
    font-weight: 600;
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #198754;
}

/* AKSI */
.aksi {
    text-align: center;
}

.action-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.btn-action {
    width: 32px;
    height: 32px;
    border: 1px solid var(--navy);
    border-radius: 7px;
    background: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: var(--navy);
    cursor: pointer;
    transition: 0.2s ease;
}

.btn-action.delete {
    width: 32px;
    height: 32px;
    border: 1px solid var(--red);
    border-radius: 7px;
    background: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: var(--red);
    cursor: pointer;
    transition: 0.2s ease;
}

.btn-action:hover {
    background: var(--navy);
    border-color: var(--navy);
    color: white;
}

.btn-action.delete:hover {
    background: #c62828;
    border-color: #c62828;
    color: var(--white);
}

/* EMPTY STATE */
.empty-row {
    display: none;
}

.empty-content {
    text-align: center;
    padding: 45px 20px;
}

.empty-content i {
    display: block;
    font-size: 32px;
    color: #c5ccd5;
    margin-bottom: 10px;
}

.empty-content strong {
    display: block;
    color: #64748b;
    font-size: 13px;
    margin-bottom: 4px;
}

.empty-content span {
    color: var(--muted);
    font-size: 11px;
}

/* FOOTER TABEL */
.instansi-table-footer,
.table-footer {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    box-sizing: border-box;
    gap: 12px;
    padding: 12px 15px;
    border-top: 1px solid var(--border);
    color: #98a2b3;
    font-size: 11px;
}

.instansi-table-footer span:first-child,
.table-footer span:first-child {
    flex: 0 0 auto;
    margin-right: auto;
    text-align: left;
}

.instansi-table-footer span:last-child,
.table-footer span:last-child {
    flex: 0 1 auto;
    margin-left: auto;
    text-align: right;
}

/* PAGINATION */
.pagination-wrapper {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 5px;
    flex-wrap: wrap;
    padding: 13px 15px;
    border-top: 1px solid var(--border);
}

.pagination-link {
    min-width: 31px;
    height: 31px;
    padding: 0 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e2e7ed;
    border-radius: 6px;
    color: #475467;
    background: #fff;
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    transition: all .15s ease;
}

.pagination-link:hover {
    background: #f3f6fa;
    border-color: #cbd5e1;
    color: var(--navy);
}

.pagination-link.active {
    background: var(--navy);
    border-color: var(--navy);
    color: #fff;
    cursor: default;
}

.pagination-link.disabled {
    color: #c0c7d0;
    background: #f8f9fb;
    border-color: #edf0f3;
    pointer-events: none;
    cursor: default;
}

.pagination-ellipsis {
    min-width: 22px;
    text-align: center;
    color: #98a2b3;
    font-size: 11px;
}

/* MODAL */
.modal-content {
    border: none;
    border-radius: 9px;
    overflow: hidden;
}

.modal-header {
    background: var(--navy);
    color: white;
    border-bottom: none;
}

.modal-title {
    font-size: 16px;
    font-weight: 700;
}

.modal-header .btn-close {
    filter: brightness(0) invert(1);
}

.modal-body {
    padding: 22px;
}

.form-label {
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
}

.form-control,
.form-select {
    font-size: 13px;
    border-color: var(--border);
    border-radius: 7px;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--navy);
    box-shadow: 0 0 0 3px rgba(16,35,63,0.08);
}

.modal-footer {
    border-top: 1px solid var(--border);
}

#modalTambah input::placeholder,
#modalTambah textarea::placeholder {
    color: #9ca3af;
    font-style: italic;
    opacity: 0.65;
}

.btn-modal-cancel {
    border: 1px solid var(--border);
    background: white;
    border-color: #c62828;
    color: #c62828;
    border-radius: 7px;
    font-size: 12px;
}

.btn-modal-cancel:hover {
    background: #c62828;
    border-color: #c62828;
    color: var(--white);
}

.btn-modal-save {
    border: none;
    background: var(--navy);
    color: white;
    border-radius: 7px;
    font-size: 12px;
}

.btn-modal-save:hover {
    background: var(--navy-light);
    color: white;
}

/* RESPONSIVE */
@media (max-width: 1250px) {
    .instansi-filter {
        grid-template-columns: minmax(180px, 1fr) 160px 160px auto;
    }
}

@media (max-width: 1000px) {
    .instansi-stats {
        grid-template-columns: 1fr 1fr;
    }

    .instansi-filter {
        grid-template-columns: minmax(180px, 1fr) 160px 160px;
    }

    .instansi-search-btn {
        grid-column: 1 / -1;
        justify-self: start;
    }

    .btn-add {
        grid-column: 1 / -1;
        justify-self: start;
    }
}

@media (max-width: 900px) {
    .page-heading {
        display: block;
    }
}

@media (max-width: 700px) {
    .page-heading h1 {
        font-size: 20px;
    }

    .instansi-table-footer,
    .table-footer {
        flex-direction: column;
        align-items: flex-start;
    }

    .instansi-table-footer span:last-child,
    .table-footer span:last-child {
        margin-left: 0;
        text-align: left;
    }

    .pagination-wrapper {
        justify-content: center;
    }
}

@media (max-width: 600px) {
    .instansi-stats {
        grid-template-columns: 1fr;
    }

    .instansi-filter {
        grid-template-columns: 1fr;
    }

    .btn-add {
        width: 100%;
    }
}
</style>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<section class="instansi-content">

<?php
$totalInstansi = count($instansi ?? []);

$totalLayanan = 0;

foreach (($instansi ?? []) as $item) {
    $totalLayanan += count($item['layanan'] ?? []);
}

$totalSuaraAktif = $totalInstansi;
?>

<!-- STATISTIK -->
<div class="instansi-stats">

    <div class="stat-card">
        <div class="stat-icon">
            <i class="bi bi-building"></i>
        </div>

        <div class="stat-info">
            <small>Total Instansi</small>
            <strong><?= $totalInstansi ?></strong>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="bi bi-list-check"></i>
        </div>

        <div class="stat-info">
            <small>Total Layanan</small>
            <strong><?= $totalLayanan ?></strong>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="bi bi-volume-up"></i>
        </div>

        <div class="stat-info">
            <small>Suara Aktif</small>
            <strong><?= $totalSuaraAktif ?> Instansi</strong>
        </div>
    </div>

</div>

<!-- FILTER -->
<div class="instansi-filter-panel">
    <div class="filter-title">
        <i class="bi bi-funnel"></i>
        Filter Data Instansi
    </div>

    <div class="instansi-filter">

        <div class="search-wrapper">
            <label for="searchInstansi" class="filter-field-label">Cari Instansi</label>
            <div class="search-control">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    id="searchInstansi"
                    class="search-input"
                    placeholder="Cari instansi atau layanan..."
                >
            </div>
        </div>

        <div class="group-select-wrap">
            <label for="filterGrup" class="filter-field-label">Grup</label>
            <select id="filterGrup" class="group-select">
                <option value="all">Semua Grup</option>
                <?php for ($grup = 1; $grup <= 8; $grup++): ?>
                    <option value="<?= $grup ?>">Grup <?= $grup ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="group-select-wrap">
            <label for="filterStatus" class="filter-field-label">Status Instansi</label>
            <select id="filterStatus" class="group-select">
                <option value="all">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        <button
            type="button"
            class="instansi-search-btn"
            id="btnCariInstansi"
        >
            <i class="bi bi-search"></i>
            Cari Data
        </button>

    </div>
</div>

<!-- TABLE -->
<div class="instansi-table-card">

    <div class="instansi-table-head">
        <div>
            <h2>Daftar Instansi</h2>
            <p>Informasi instansi, layanan, dan status.</p>
        </div>

        <button
            type="button"
            class="btn-add"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah"
        >
            <i class="bi bi-plus-lg"></i>
            Tambah Instansi
        </button>
    </div>

    <div class="instansi-table-wrapper">
        <table class="instansi-table" id="instansiTable">

            <thead>
                <tr>
                    <th>Nama Instansi</th>
                    <th>Layanan</th>
                    <th>Jumlah Layanan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach (($instansi ?? []) as $item): ?>

                    <tr
                        class="instansi-row"
                        data-instansi-id="<?= esc($item['id']) ?>"
                        data-grup="<?= esc($item['grup_id']) ?>"
                        data-status="<?= esc(strtolower(trim((string) ($item['status'] ?? 'Aktif')))) ?>"
                        data-search="<?= esc(
                            $item['nama_instansi'] . ' ' .
                            implode(' ', array_column($item['layanan'] ?? [], 'nama_layanan'))
                        ) ?>"
                    >

                        <!-- NAMA INSTANSI -->
                        <td class="instansi-cell">
                            <div class="instansi-name">

                                <div class="instansi-audio-actions">

                                    <?php if (!empty($item['audio_nama'])): ?>

                                        <button
                                            type="button"
                                            class="sound-btn js-play-audio"
                                            data-audio="<?= esc(base_url('audio/instansi/' . rawurlencode($item['audio_nama'])), 'attr') ?>"
                                            title="Putar rekaman nama instansi"
                                        >
                                            <i class="bi bi-play-fill"></i>
                                        </button>

                                        <a
                                            class="sound-btn"
                                            href="<?= esc(site_url('admin/instansi/' . $item['id'] . '/audio/download'), 'attr') ?>"
                                            title="Unduh rekaman nama instansi"
                                            aria-label="Unduh rekaman nama instansi"
                                        >
                                            <i class="bi bi-download"></i>
                                        </a>

                                        <button
                                            type="button"
                                            class="sound-btn js-upload-audio"
                                            data-id="<?= esc($item['id'], 'attr') ?>"
                                            title="Ganti rekaman nama instansi"
                                        >
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>

                                    <?php else: ?>

                                        <button
                                            type="button"
                                            class="sound-btn js-upload-audio"
                                            data-id="<?= esc($item['id'], 'attr') ?>"
                                            title="Unggah rekaman nama instansi"
                                        >
                                            <i class="bi bi-upload"></i>
                                        </button>

                                    <?php endif; ?>

                                </div>

                                <div class="instansi-title">
                                    <?= esc($item['nama_instansi']) ?>
                                </div>

                                <span class="instansi-group">
                                    Grup <?= esc($item['grup_id']) ?>
                                </span>

                            </div>
                        </td>

                        <!-- LAYANAN -->
                        <td>
                            <div class="service-list">
                                <?php foreach (($item['layanan'] ?? []) as $layanan): ?>
                                    <div class="service-item">
                                        <i class="bi bi-check2-circle"></i>
                                        <span><?= esc($layanan['nama_layanan']) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </td>

                        <!-- JUMLAH LAYANAN -->
                        <td>
                            <span class="service-count-badge">
                                <?= count($item['layanan'] ?? []) ?> Layanan
                            </span>
                        </td>

                        <!-- STATUS -->
                        <td>
                            <?php
                                $statusInstansi = strtolower(
                                    trim((string) ($item['status'] ?? 'Aktif'))
                                );

                                $isAktif = $statusInstansi === 'aktif';
                            ?>

                            <span
                                class="status-badge"
                                style="color: <?= $isAktif ? '#198754' : '#d9534f' ?>;"
                            >
                                <span
                                    class="status-dot"
                                    style="background: <?= $isAktif ? '#198754' : '#d9534f' ?>;"
                                ></span>

                                <?= $isAktif ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>

                        <!-- AKSI -->
                        <td class="aksi">
                            <div class="action-buttons">

                                <button
                                    type="button"
                                    class="btn-action"
                                    title="Edit"
                                    onclick="editInstansi(<?= (int) $item['id'] ?>)"
                                >
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button
                                    type="button"
                                    class="btn-action delete"
                                    title="Hapus"
                                    onclick="deleteInstansi(<?= (int) $item['id'] ?>)"
                                >
                                    <i class="bi bi-trash3"></i>
                                </button>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <!-- DATA KOSONG -->
                <tr id="emptyRow" class="empty-row">
                    <td colspan="5">
                        <div class="empty-content">
                            <i class="bi bi-search"></i>

                            <strong id="emptyTitleInstansi">
                                Data instansi tidak ditemukan
                            </strong>

                            <span id="emptyDescriptionInstansi">
                                Coba gunakan kata kunci atau filter grup yang berbeda.
                            </span>
                        </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    <!-- FOOTER TABEL -->
    <div class="instansi-table-footer">
        <span id="resultInfoInstansi">
            Menampilkan <?= $totalInstansi ?> dari <?= $totalInstansi ?> instansi
        </span>

        <span>
            Data mencakup informasi instansi, layanan, dan status instansi
        </span>
    </div>

    <!-- PAGINATION -->
    <div
        class="pagination-wrapper"
        id="paginationInstansi"
        style="display: none;"
    ></div>

</div>
</section>

<!-- MODAL TAMBAH INSTANSI -->
<div
    class="modal fade"
    id="modalTambah"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Instansi</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>
            </div>

            <div class="modal-body">
                <form id="formTambahInstansi">

                    <div class="mb-3">
                        <label class="form-label">Nama Instansi</label>

                        <input
                            type="text"
                            id="namaInstansi"
                            class="form-control"
                            placeholder="Masukkan nama instansi"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Grup</label>

                        <select
                            id="grupInstansi"
                            class="form-select"
                            required
                        >
                            <option value="">Pilih grup</option>

                            <?php for ($grup = 1; $grup <= 8; $grup++): ?>
                                <option value="<?= $grup ?>">
                                    Grup <?= $grup ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Layanan</label>

                        <div id="daftarLayanan" class="d-flex flex-column gap-2">
                            <!-- Input layanan dibuat melalui JavaScript -->
                        </div>

                        <button
                            type="button"
                            id="btnTambahLayanan"
                            class="btn btn-outline-primary btn-sm mt-2"
                        >
                            <i class="bi bi-plus-circle"></i>
                            Tambah Layanan
                        </button>
                    </div>

                </form>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-modal-cancel"
                    data-bs-dismiss="modal"
                >
                    Batal
                </button>

                <button
                    type="button"
                    class="btn btn-modal-save"
                    id="btnSimpanInstansi"
                >
                    Simpan
                </button>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* =================================================
   SEARCH + FILTER + PAGINATION
================================================= */

const searchInput = document.getElementById('searchInstansi');
const filterGrup = document.getElementById('filterGrup');
const filterStatus = document.getElementById('filterStatus');
const rows = Array.from(document.querySelectorAll('.instansi-row'));

const emptyRow = document.getElementById('emptyRow');
const resultInfoInstansi = document.getElementById('resultInfoInstansi');
const emptyTitleInstansi = document.getElementById('emptyTitleInstansi');
const emptyDescriptionInstansi = document.getElementById('emptyDescriptionInstansi');
const paginationInstansi = document.getElementById('paginationInstansi');

const batasDataInstansi = 10;
let halamanAktifInstansi = Math.max(
    1,
    parseInt(new URLSearchParams(window.location.search).get('page') || '1', 10)
);

let instansiTersaring = [];

/*
 * Setiap baris instansi dihitung sebagai satu kelompok.
 * Seluruh layanan berada di dalam baris instansi tersebut,
 * sehingga tidak terpisah ketika berpindah halaman.
 */
function buatUrlHalamanInstansi(nomorHalaman) {
    const url = new URL(window.location.href);

    if (nomorHalaman <= 1) {
        url.searchParams.delete('page');
    } else {
        url.searchParams.set('page', nomorHalaman);
    }

    return url.pathname + url.search + url.hash;
}

/*
 * Perbarui URL saat filter diterapkan.
 * Filter baru selalu dimulai dari halaman pertama.
 */
function resetHalamanInstansi() {
    halamanAktifInstansi = 1;

    const url = new URL(window.location.href);
    url.searchParams.delete('page');

    window.history.replaceState(
        {},
        '',
        url.pathname + url.search + url.hash
    );
}

/*
 * Tampilkan data sesuai halaman aktif.
 */
function tampilkanHalamanInstansi() {
    const totalData = instansiTersaring.length;
    const totalHalaman = Math.ceil(totalData / batasDataInstansi);

    if (totalHalaman > 0 && halamanAktifInstansi > totalHalaman) {
        halamanAktifInstansi = totalHalaman;
    }

    if (halamanAktifInstansi < 1) {
        halamanAktifInstansi = 1;
    }

    const offset = (halamanAktifInstansi - 1) * batasDataInstansi;
    const dataHalaman = instansiTersaring.slice(
        offset,
        offset + batasDataInstansi
    );

    const idDitampilkan = new Set(
        dataHalaman.map(row => String(row.dataset.instansiId))
    );

    // Tampilkan hanya instansi yang masuk halaman aktif.
    rows.forEach(function (row) {
        const id = String(row.dataset.instansiId);
        const tampil = idDitampilkan.has(id);

        row.style.display = tampil ? '' : 'none';
    });

    // Empty state.
    emptyRow.style.display = totalData === 0 ? 'table-row' : 'none';

    if (rows.length === 0) {
        emptyTitleInstansi.textContent = 'Belum ada data instansi';
        emptyDescriptionInstansi.textContent =
            'Data instansi belum tersedia dalam sistem.';
    } else if (totalData === 0) {
        emptyTitleInstansi.textContent = 'Data instansi tidak ditemukan';
        emptyDescriptionInstansi.textContent =
            'Coba gunakan kata kunci atau kombinasi filter yang berbeda.';
    }

    // Informasi jumlah data yang ditampilkan.
    const nomorMulai = totalData > 0 ? offset + 1 : 0;
    const nomorSelesai = Math.min(
        offset + batasDataInstansi,
        totalData
    );

    resultInfoInstansi.textContent =
        `Menampilkan ${nomorMulai}–${nomorSelesai} dari ${totalData} instansi`;

    // Buat navigasi pagination.
    renderPaginationInstansi(totalHalaman);
}

/*
 * Render tombol pagination.
 */
function renderPaginationInstansi(totalHalaman) {
    paginationInstansi.innerHTML = '';

    if (instansiTersaring.length <= batasDataInstansi) {
        paginationInstansi.style.display = 'none';
        return;
    }

    paginationInstansi.style.display = 'flex';

    // Tombol sebelumnya.
    if (halamanAktifInstansi > 1) {
        paginationInstansi.insertAdjacentHTML(
            'beforeend',
            `<a
                href="${buatUrlHalamanInstansi(halamanAktifInstansi - 1)}"
                class="pagination-link"
                aria-label="Halaman sebelumnya"
            >
                <i class="bi bi-chevron-left"></i>
            </a>`
        );
    } else {
        paginationInstansi.insertAdjacentHTML(
            'beforeend',
            `<span class="pagination-link disabled">
                <i class="bi bi-chevron-left"></i>
            </span>`
        );
    }

    // Tentukan nomor halaman yang ditampilkan.
    const daftarHalaman = [1];

    for (
        let i = Math.max(2, halamanAktifInstansi - 1);
        i <= Math.min(totalHalaman - 1, halamanAktifInstansi + 1);
        i++
    ) {
        daftarHalaman.push(i);
    }

    if (totalHalaman > 1) {
        daftarHalaman.push(totalHalaman);
    }

    const halamanUnik = [...new Set(daftarHalaman)].sort((a, b) => a - b);

    let halamanSebelumnya = 0;

    halamanUnik.forEach(function (nomor) {
        if (
            halamanSebelumnya > 0 &&
            nomor - halamanSebelumnya > 1
        ) {
            paginationInstansi.insertAdjacentHTML(
                'beforeend',
                `<span class="pagination-ellipsis">...</span>`
            );
        }

        if (nomor === halamanAktifInstansi) {
            paginationInstansi.insertAdjacentHTML(
                'beforeend',
                `<span class="pagination-link active">${nomor}</span>`
            );
        } else {
            paginationInstansi.insertAdjacentHTML(
                'beforeend',
                `<a
                    href="${buatUrlHalamanInstansi(nomor)}"
                    class="pagination-link"
                >${nomor}</a>`
            );
        }

        halamanSebelumnya = nomor;
    });

    // Tombol berikutnya.
    if (halamanAktifInstansi < totalHalaman) {
        paginationInstansi.insertAdjacentHTML(
            'beforeend',
            `<a
                href="${buatUrlHalamanInstansi(halamanAktifInstansi + 1)}"
                class="pagination-link"
                aria-label="Halaman berikutnya"
            >
                <i class="bi bi-chevron-right"></i>
            </a>`
        );
    } else {
        paginationInstansi.insertAdjacentHTML(
            'beforeend',
            `<span class="pagination-link disabled">
                <i class="bi bi-chevron-right"></i>
            </span>`
        );
    }
}

/*
 * Terapkan filter pada seluruh data instansi.
 */
function filterInstansi(nilaiTersimpan = null, resetHalaman = false) {
    const keyword = (
        nilaiTersimpan?.keyword ?? searchInput.value
    ).toLowerCase().trim();

    const grup = nilaiTersimpan?.grup ?? filterGrup.value;
    const status = nilaiTersimpan?.status ?? filterStatus.value;

    instansiTersaring = rows.filter(function (row) {
        const searchData = (row.dataset.search || '').toLowerCase();
        const rowGrup = row.dataset.grup;
        const rowStatus = (row.dataset.status || 'aktif').toLowerCase();

        const cocokSearch =
            keyword === '' || searchData.includes(keyword);

        const cocokGrup =
            grup === 'all' || rowGrup === grup;

        const cocokStatus =
            status === 'all' || rowStatus === status;

        return cocokSearch && cocokGrup && cocokStatus;
    });

    if (resetHalaman) {
        resetHalamanInstansi();
    }

    tampilkanHalamanInstansi();
}

// Filter hanya dijalankan setelah tombol Cari Data diklik.
document.getElementById('btnCariInstansi')
    .addEventListener('click', function () {
        filterInstansi(null, true);
    });

// Kondisi awal ketika halaman pertama kali dibuka.
document.addEventListener('DOMContentLoaded', function () {
    const stay = window.adminStayOnPage;

    const keyword = stay?.getValue('searchInstansi', 'applied');
    const grup = stay?.getValue('filterGrup', 'applied');
    const status = stay?.getValue('filterStatus', 'applied');

    if (stay?.hasAppliedState()) {
        filterInstansi({
            keyword: keyword ?? '',
            grup: grup ?? 'all',
            status: status ?? 'all'
        });
    } else {
        filterInstansi();
    }
});


/* =================================================
   AUDIO REKAMAN NAMA INSTANSI
================================================= */

const audioInstansi = new Audio();
let tombolAudioAktif = null;

document.querySelectorAll('.js-play-audio').forEach((button) => {
    button.addEventListener('click', async () => {
        const source = button.dataset.audio;
        if (!source) return;

        try {
            if (tombolAudioAktif === button && !audioInstansi.paused) {
                audioInstansi.pause();
                audioInstansi.currentTime = 0;
                button.classList.remove('speaking');
                tombolAudioAktif = null;
                return;
            }

            audioInstansi.pause();
            audioInstansi.currentTime = 0;

            document.querySelectorAll('.js-play-audio').forEach((btn) => {
                btn.classList.remove('speaking');
            });

            audioInstansi.src = source;
            tombolAudioAktif = button;
            button.classList.add('speaking');

            await audioInstansi.play();

        } catch (error) {
            console.error('Gagal memutar audio instansi:', error);

            alert('Rekaman tidak dapat diputar. Periksa file audio dan izinnya.');

            button.classList.remove('speaking');
            tombolAudioAktif = null;
        }
    });
});

audioInstansi.addEventListener('ended', () => {
    if (tombolAudioAktif) {
        tombolAudioAktif.classList.remove('speaking');
    }

    tombolAudioAktif = null;
});

audioInstansi.addEventListener('pause', () => {
    if (tombolAudioAktif && audioInstansi.currentTime === 0) {
        tombolAudioAktif.classList.remove('speaking');
    }
});

// Satu input file dipakai bergantian untuk tiap instansi.
const inputAudioInstansi = document.createElement('input');

inputAudioInstansi.type = 'file';
inputAudioInstansi.accept =
    'audio/mpeg,audio/mp3,audio/wav,audio/ogg,.mp3,.wav,.ogg';
inputAudioInstansi.hidden = true;

document.body.appendChild(inputAudioInstansi);

let idInstansiAudio = null;

document.querySelectorAll('.js-upload-audio').forEach((button) => {
    button.addEventListener('click', () => {
        idInstansiAudio = button.dataset.id;
        inputAudioInstansi.value = '';
        inputAudioInstansi.click();
    });
});

inputAudioInstansi.addEventListener('change', async () => {
    const file = inputAudioInstansi.files && inputAudioInstansi.files[0];

    if (!file || !idInstansiAudio) return;

    const allowed = [
        'audio/mpeg',
        'audio/mp3',
        'audio/wav',
        'audio/x-wav',
        'audio/ogg'
    ];

    const extensionAllowed = /\.(mp3|wav|ogg)$/i.test(file.name);

    if (!allowed.includes(file.type) && !extensionAllowed) {
        alert('Format audio harus MP3, WAV, atau OGG.');
        return;
    }

    if (file.size > 10 * 1024 * 1024) {
        alert('Ukuran file maksimal 10 MB.');
        return;
    }

    const formData = new FormData();
    formData.append('audio', file);

    try {
        const response = await fetch(
            `${urlInstansi}/${idInstansiAudio}/audio`,
            {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: formData
            }
        );

        const result = await response.json();

        if (!response.ok || result.status === false) {
            throw new Error(result.message || 'Upload audio gagal.');
        }

        alert(result.message || 'Rekaman berhasil diunggah.');
        window.location.reload();

    } catch (error) {
        console.error(error);
        alert(error.message || 'Gagal mengunggah rekaman.');

    } finally {
        idInstansiAudio = null;
        inputAudioInstansi.value = '';
    }
});


/* =================================================
   EDIT, DELETE, DAN TAMBAH INSTANSI & LAYANAN
================================================= */

let editingId = null;
let layananAwal = [];

const formInstansi = document.getElementById('formTambahInstansi');
const modalInstansiEl = document.getElementById('modalTambah');
const modalInstansi = bootstrap.Modal.getOrCreateInstance(modalInstansiEl);
const btnSimpan = document.getElementById('btnSimpanInstansi');

const inputNama = document.getElementById('namaInstansi');
const inputGrup = document.getElementById('grupInstansi');
const daftarLayanan = document.getElementById('daftarLayanan');
const btnTambahLayanan = document.getElementById('btnTambahLayanan');

const urlInstansi = '<?= site_url('admin/instansi') ?>';

async function requestInstansi(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        headers: {
            'Accept': 'application/json',
            ...(options.body
                ? { 'Content-Type': 'application/json' }
                : {}),
            ...options.headers
        }
    });

    const result = await response.json();

    if (!response.ok || result.status === false) {
        throw new Error(result.message || 'Permintaan gagal.');
    }

    return result;
}

// Membuat satu kotak input layanan.
function tambahInputLayanan(nama = '', id = null) {
    const baris = document.createElement('div');
    baris.className = 'input-group layanan-item';

    if (id !== null) {
        baris.dataset.id = String(id);
    }

    const input = document.createElement('input');
    input.type = 'text';
    input.className = 'form-control';
    input.placeholder = 'Masukkan nama layanan';
    input.value = nama;
    input.maxLength = 150;
    input.required = true;

    const tombolHapus = document.createElement('button');
    tombolHapus.type = 'button';
    tombolHapus.className = 'btn btn-outline-danger';
    tombolHapus.innerHTML = '<i class="bi bi-trash"></i>';
    tombolHapus.title = 'Hapus layanan';

    tombolHapus.addEventListener('click', function () {
        baris.remove();
    });

    baris.append(input, tombolHapus);
    daftarLayanan.appendChild(baris);
}

// Tombol tambah layanan.
btnTambahLayanan.addEventListener('click', function () {
    tambahInputLayanan();
});

// Ambil layanan dari semua kotak input.
function ambilDaftarLayanan() {
    return Array.from(
        daftarLayanan.querySelectorAll('.layanan-item')
    ).map(baris => ({
        id: baris.dataset.id
            ? Number(baris.dataset.id)
            : null,
        nama_layanan: baris.querySelector('input').value.trim()
    }));
}

// Kosongkan daftar input.
function kosongkanDaftarLayanan() {
    daftarLayanan.replaceChildren();
}

// Isi daftar layanan saat modal dibuka.
function isiDaftarLayanan(layanan = []) {
    kosongkanDaftarLayanan();

    layanan.forEach(item => {
        if (typeof item === 'string') {
            tambahInputLayanan(item);
        } else {
            tambahInputLayanan(
                item.nama_layanan || '',
                item.id ?? null
            );
        }
    });

    if (layanan.length === 0) {
        tambahInputLayanan();
    }
}

/* EDIT */
async function editInstansi(id) {
    try {
        const result = await requestInstansi(urlInstansi);

        const item = (result.data || []).find(
            instansi => Number(instansi.id) === Number(id)
        );

        if (!item) {
            throw new Error('Instansi tidak ditemukan.');
        }

        editingId = Number(id);

        inputNama.value = item.nama_instansi || '';
        inputGrup.value = String(item.grup_id || '');

        layananAwal = (item.layanan || []).map(layanan => ({
            id: Number(layanan.id),
            nama_layanan: layanan.nama_layanan
        }));

        isiDaftarLayanan(item.layanan || []);

        modalInstansiEl.querySelector('.modal-title').textContent =
            'Edit Instansi';

        btnSimpan.textContent = 'Simpan Perubahan';

        modalInstansi.show();

    } catch (error) {
        console.error(error);
        alert('Gagal mengambil data: ' + error.message);
    }
}

/* DELETE */
async function deleteInstansi(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus instansi ini?')) {
        return;
    }

    try {
        await requestInstansi(`${urlInstansi}/${id}`, {
            method: 'DELETE'
        });

        alert('Instansi berhasil dihapus dari database.');
        window.location.reload();

    } catch (error) {
        console.error(error);
        alert('Gagal menghapus: ' + error.message);
    }
}

/* TAMBAH DAN SIMPAN EDIT */
btnSimpan.addEventListener('click', async function () {
    if (!formInstansi.checkValidity()) {
        formInstansi.reportValidity();
        return;
    }

    const nama = inputNama.value.trim();
    const grupId = Number(inputGrup.value);
    const daftarSekarang = ambilDaftarLayanan();

    if (daftarSekarang.some(item => !item.nama_layanan)) {
        alert('Nama layanan tidak boleh kosong.');
        return;
    }

    const namaLayanan = daftarSekarang.map(
        item => item.nama_layanan.toLocaleLowerCase()
    );

    if (new Set(namaLayanan).size !== namaLayanan.length) {
        alert('Nama layanan tidak boleh duplikat.');
        return;
    }

    btnSimpan.disabled = true;

    try {
        const isEdit = editingId !== null;
        const urlLayanan = '<?= site_url('admin/layanan') ?>';

        if (isEdit) {
            const idSekarang = daftarSekarang
                .filter(item => item.id !== null)
                .map(item => item.id);

            const layananDihapus = layananAwal.filter(
                lama => !idSekarang.includes(lama.id)
            );

            // 1. Hapus layanan yang dipilih untuk dihapus.
            for (const layanan of layananDihapus) {
                await requestInstansi(
                    `${urlLayanan}/${layanan.id}`,
                    { method: 'DELETE' }
                );
            }

            // 2. Ubah nama layanan lama jika memang berubah.
            for (const layanan of daftarSekarang) {
                if (layanan.id === null) {
                    continue;
                }

                const lama = layananAwal.find(
                    item => item.id === layanan.id
                );

                if (
                    lama &&
                    lama.nama_layanan !== layanan.nama_layanan
                ) {
                    await requestInstansi(
                        `${urlLayanan}/${layanan.id}`,
                        {
                            method: 'PUT',
                            body: JSON.stringify({
                                nama_layanan: layanan.nama_layanan
                            })
                        }
                    );
                }
            }

            // 3. Tambahkan layanan yang belum punya ID.
            for (const layanan of daftarSekarang) {
                if (layanan.id !== null) {
                    continue;
                }

                await requestInstansi(urlLayanan, {
                    method: 'POST',
                    body: JSON.stringify({
                        instansi_id: editingId,
                        nama_layanan: layanan.nama_layanan
                    })
                });
            }
        }

        // 4. Simpan nama dan grup instansi.
        const payloadInstansi = {
            nama_instansi: nama,
            grup_id: grupId
        };

        await requestInstansi(
            isEdit
                ? `${urlInstansi}/${editingId}`
                : urlInstansi,
            {
                method: isEdit ? 'PUT' : 'POST',
                body: JSON.stringify({
                    ...payloadInstansi,
                    ...(!isEdit
                        ? {
                            layanan: daftarSekarang.map(
                                item => item.nama_layanan
                            )
                        }
                        : {})
                })
            }
        );

        alert(
            isEdit
                ? 'Data instansi dan layanan berhasil diperbarui!'
                : 'Instansi dan layanan berhasil ditambahkan!'
        );

        modalInstansi.hide();
        window.location.reload();

    } catch (error) {
        console.error('Gagal menyimpan instansi/layanan:', error);

        alert(
            'Gagal menyimpan perubahan: ' + error.message +
            '\n\nJika ada layanan yang sudah terhapus atau berubah sebelum error, periksa kembali data setelah halaman dimuat ulang.'
        );

    } finally {
        btnSimpan.disabled = false;
    }
});

/* RESET MODAL */
modalInstansiEl.addEventListener('hidden.bs.modal', function () {
    editingId = null;
    layananAwal = [];

    formInstansi.reset();
    kosongkanDaftarLayanan();
    tambahInputLayanan();

    modalInstansiEl.querySelector('.modal-title').textContent =
        'Tambah Instansi';

    btnSimpan.textContent = 'Simpan';
});
</script>
<?= $this->endSection() ?>