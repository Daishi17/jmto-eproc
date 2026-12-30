<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Tim Teknis Pengadaan</h4>
                    <p class="text-muted mb-0">Monitoring penugasan tim teknis pada paket pengadaan.</p>
                </div>
                <div class="mt-2 mt-md-0">
                    <span class="badge bg-primary fs-6">
                        Total Tim Teknis: <?= count($tim_teknis); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Tim Teknis</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle w-100" id="tableTimTeknis">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No.</th>
                            <th>NIP</th>
                            <th>Nama Pegawai</th>
                            <th>Departemen</th>
                            <th>Email</th>
                            <th class="text-center">Jumlah Paket</th>
                            <th class="text-center" width="110">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($tim_teknis)) : ?>
                            <?php foreach ($tim_teknis as $index => $tim) : ?>
                                <tr>
                                    <td><?= $index + 1; ?></td>
                                    <td><?= html_escape($tim->nip); ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= html_escape($tim->nama_pegawai); ?></div>
                                        <small class="text-muted"><?= html_escape($tim->username); ?></small>
                                    </td>
                                    <td><?= html_escape($tim->nama_departemen ?: '-'); ?></td>
                                    <td><?= html_escape($tim->email ?: '-'); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-info text-dark">
                                            <?= (int) $tim->jumlah_paket; ?> Paket
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary btn-detail-tim"
                                            data-id="<?= (int) $tim->id_manajemen_user; ?>"
                                            data-nama="<?= html_escape($tim->nama_pegawai, true); ?>">
                                            <i class="fa-solid fa-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada pegawai dengan role Tim Teknis (6).
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetailTim" tabindex="-1" aria-labelledby="modalDetailTimLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="modalDetailTimLabel">Paket Pengadaan</h5>
                    <small class="text-muted" id="detailNamaTim"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div id="detailTimLoading" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 text-muted">Memuat data paket...</div>
                </div>
                <div id="detailTimContent" class="d-none">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No.</th>
                                    <th>Kode RUP</th>
                                    <th>Nama Paket</th>
                                    <th width="90">Tahun</th>
                                    <th class="text-end">Total Pagu</th>
                                    <th>Peran Tim Teknis</th>
                                </tr>
                            </thead>
                            <tbody id="detailTimBody"></tbody>
                        </table>
                    </div>
                </div>
                <div id="detailTimEmpty" class="alert alert-info d-none mb-0">
                    Tim teknis ini belum memiliki penugasan paket.
                </div>
                <div id="detailTimError" class="alert alert-danger d-none mb-0">
                    Gagal mengambil data paket. Silakan coba kembali.
                </div>
            </div>
        </div>
    </div>
</div>
