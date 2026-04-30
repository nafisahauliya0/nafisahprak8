<!-- Page Title -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="fa-solid fa-clipboard-list me-2" style="color: var(--primary-color);"></i>Daftar Laporan
    </h2>
    <a href="<?php echo base_url('laporan/create'); ?>" class="btn btn-lapor text-white">
        <i class="fa-solid fa-plus me-2"></i>Buat Laporan
    </a>
</div>

<!-- Filter -->
<div class="card card-clean mb-4">
    <div class="card-body">
        <form method="get" action="<?php echo base_url('laporan'); ?>" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold small">Status</label>
                <select class="form-select" name="status" onchange="this.form.submit()">
                    <option value="all" <?php echo ($filter_status == 'all') ? 'selected' : ''; ?>>Semua Status</option>
                    <option value="diajukan" <?php echo ($filter_status == 'diajukan') ? 'selected' : ''; ?>>Diajukan</option>
                    <option value="diproses" <?php echo ($filter_status == 'diproses') ? 'selected' : ''; ?>>Diproses</option>
                    <option value="selesai" <?php echo ($filter_status == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Kategori</label>
                <select class="form-select" name="kategori" onchange="this.form.submit()">
                    <option value="all" <?php echo ($filter_kategori == 'all') ? 'selected' : ''; ?>>Semua Kategori</option>
                    <option value="plastik" <?php echo ($filter_kategori == 'plastik') ? 'selected' : ''; ?>>Plastik & Kering</option>
                    <option value="organik" <?php echo ($filter_kategori == 'organik') ? 'selected' : ''; ?>>Organik & Basah</option>
                    <option value="medis" <?php echo ($filter_kategori == 'medis') ? 'selected' : ''; ?>>Limbah Medis/B3</option>
                    <option value="liar" <?php echo ($filter_kategori == 'liar') ? 'selected' : ''; ?>>Tumpukan Liar</option>
                    <option value="lain" <?php echo ($filter_kategori == 'lain') ? 'selected' : ''; ?>>Lain-lain</option>
                </select>
            </div>
            <div class="col-md-4">
                <a href="<?php echo base_url('laporan'); ?>" class="btn btn-outline-secondary w-100">
                    <i class="fa-solid fa-rotate-left me-1"></i>Reset Filter
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Reports Table -->
<div class="card card-clean">
    <div class="card-header bg-white">
        <h5 class="fw-bold mb-0">Ditemukan <?php echo count($laporan_list); ?> laporan</h5>
    </div>
    <div class="card-body p-0">
        <?php if(empty($laporan_list)): ?>
            <div class="text-center p-5">
                <i class="fa-solid fa-search fa-3x text-muted mb-3"></i>
                <p class="text-muted">Tidak ada laporan ditemukan.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foto</th>
                            <th>Judul</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($laporan_list as $lap): ?>
                        <tr>
                            <td class="fw-bold">#<?php echo $lap->id; ?></td>
                            <td>
                                <?php if($lap->foto_url): ?>
                                    <img src="<?php echo $lap->foto_url; ?>" alt="Foto" class="foto-preview">
                                <?php else: ?>
                                    <span class="text-muted small"><i class="fa-solid fa-image me-1"></i>-</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($lap->judul); ?></strong></td>
                            <td class="small"><?php echo htmlspecialchars($lap->pelapor_nama); ?></td>
                            <td><span class="badge bg-secondary"><?php echo ucfirst($lap->kategori); ?></span></td>
                            <td class="small"><?php echo htmlspecialchars($lap->lokasi); ?></td>
                            <td>
                                <span class="badge status-badge-<?php echo $lap->status; ?> text-white">
                                    <?php echo ucfirst($lap->status); ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?php echo date('d M Y', strtotime($lap->created_at)); ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?php echo base_url('laporan/show/' . $lap->id); ?>" class="btn btn-outline-info" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?php echo base_url('laporan/edit/' . $lap->id); ?>" class="btn btn-outline-warning" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <button onclick="confirmDelete('<?php echo base_url('laporan/delete/' . $lap->id); ?>')" class="btn btn-outline-danger" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
