<!-- Page Title -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">
            <i class="fa-solid fa-house me-2" style="color: var(--primary-color);"></i>Dashboard
        </h2>
        <p class="text-muted mb-0">Selamat datang, <strong><?php echo $user_nama; ?></strong>! 
            <span class="badge" style="background-color: var(--primary-color);"><?php echo ucfirst($user_role); ?></span>
        </p>
    </div>
    <a href="<?php echo base_url('laporan/create'); ?>" class="btn btn-lapor text-white">
        <i class="fa-solid fa-plus me-2"></i>Buat Laporan
    </a>
</div>

<!-- Stat Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <i class="fa-solid fa-chart-line fa-2x mb-2" style="color: var(--primary-color);"></i>
            <h3 class="display-6 fw-bold"><?php echo $total_laporan; ?></h3>
            <p class="text-muted mb-0">Total Laporan</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center" style="border-left-color: var(--primary-color);">
            <i class="fa-solid fa-paper-plane fa-2x mb-2" style="color: var(--primary-color);"></i>
            <h3 class="display-6 fw-bold"><?php echo $laporan_diajukan; ?></h3>
            <p class="text-muted mb-0">Diajukan</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center" style="border-left-color: #ffc107;">
            <i class="fa-solid fa-spinner fa-2x mb-2" style="color: #ffc107;"></i>
            <h3 class="display-6 fw-bold"><?php echo $laporan_diproses; ?></h3>
            <p class="text-muted mb-0">Diproses</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center" style="border-left-color: #28a745;">
            <i class="fa-solid fa-check-circle fa-2x mb-2" style="color: #28a745;"></i>
            <h3 class="display-6 fw-bold"><?php echo $laporan_selesai; ?></h3>
            <p class="text-muted mb-0">Selesai</p>
        </div>
    </div>
</div>

<!-- Recent Reports Table -->
<div class="card card-clean">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-clipboard-list me-2"></i>Laporan Terbaru</h5>
        <a href="<?php echo base_url('laporan'); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <?php if(empty($recent_laporan)): ?>
            <div class="text-center p-5">
                <i class="fa-solid fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">Belum ada laporan. <a href="<?php echo base_url('laporan/create'); ?>">Buat laporan pertama!</a></p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foto</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $count = 0; foreach($recent_laporan as $lap): if($count >= 5) break; $count++; ?>
                        <tr>
                            <td class="fw-bold">#<?php echo $lap->id; ?></td>
                            <td>
                                <?php if($lap->foto_url): ?>
                                    <img src="<?php echo $lap->foto_url; ?>" alt="Foto" class="foto-preview">
                                <?php else: ?>
                                    <span class="text-muted small"><i class="fa-solid fa-image me-1"></i>No foto</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($lap->judul); ?></td>
                            <td>
                                <span class="badge bg-secondary"><?php echo ucfirst($lap->kategori); ?></span>
                            </td>
                            <td>
                                <span class="badge status-badge-<?php echo $lap->status; ?> text-white">
                                    <?php echo ucfirst($lap->status); ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?php echo date('d M Y', strtotime($lap->created_at)); ?></td>
                            <td>
                                <a href="<?php echo base_url('laporan/show/' . $lap->id); ?>" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
