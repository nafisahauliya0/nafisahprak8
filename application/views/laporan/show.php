<!-- Back Button -->
<a href="<?php echo base_url('laporan'); ?>" class="btn btn-outline-secondary btn-sm mb-3">
    <i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Daftar
</a>

<!-- Detail Card -->
<div class="card card-clean">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="fw-bold mb-0"><?php echo htmlspecialchars($laporan->judul); ?></h4>
        <div class="btn-group btn-group-sm">
            <a href="<?php echo base_url('laporan/edit/' . $laporan->id); ?>" class="btn btn-outline-warning">
                <i class="fa-solid fa-pen me-1"></i>Edit
            </a>
            <button onclick="confirmDelete('<?php echo base_url('laporan/delete/' . $laporan->id); ?>')" class="btn btn-outline-danger">
                <i class="fa-solid fa-trash me-1"></i>Hapus
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <!-- Info -->
                <div class="mb-4">
                    <span class="badge status-badge-<?php echo $laporan->status; ?> text-white me-2" style="font-size: 0.9rem;">
                        <?php echo ucfirst($laporan->status); ?>
                    </span>
                    <span class="badge bg-secondary me-2"><?php echo ucfirst($laporan->kategori); ?></span>
                    <span class="text-muted small">ID: #<?php echo $laporan->id; ?></span>
                </div>

                <!-- Meta Info -->
                <ul class="list-unstyled mb-4">
                    <li class="mb-2">
                        <i class="fa-solid fa-user me-2" style="color: var(--primary-color); width: 20px;"></i>
                        <strong>Pelapor:</strong> <?php echo htmlspecialchars($laporan->pelapor_nama); ?>
                    </li>
                    <li class="mb-2">
                        <i class="fa-solid fa-map-pin me-2" style="color: var(--primary-color); width: 20px;"></i>
                        <strong>Lokasi:</strong> <?php echo htmlspecialchars($laporan->lokasi); ?>
                    </li>
                    <li class="mb-2">
                        <i class="fa-solid fa-calendar me-2" style="color: var(--primary-color); width: 20px;"></i>
                        <strong>Tanggal:</strong> <?php echo date('d F Y, H:i', strtotime($laporan->created_at)); ?>
                    </li>
                    <?php if($laporan->update_at && $laporan->update_at != $laporan->created_at): ?>
                    <li class="mb-2">
                        <i class="fa-solid fa-clock-rotate-left me-2" style="color: var(--primary-color); width: 20px;"></i>
                        <strong>Diupdate:</strong> <?php echo date('d F Y, H:i', strtotime($laporan->update_at)); ?>
                    </li>
                    <?php endif; ?>
                </ul>

                <!-- Deskripsi -->
                <h5 class="fw-bold mb-2"><i class="fa-solid fa-align-left me-2"></i>Deskripsi</h5>
                <div class="p-3 rounded" style="background: #f8f9fa; line-height: 1.8;">
                    <?php echo nl2br(htmlspecialchars($laporan->deskripsi)); ?>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Foto -->
                <?php if($laporan->foto_url): ?>
                    <h5 class="fw-bold mb-2"><i class="fa-solid fa-camera me-2"></i>Foto Laporan</h5>
                    <img src="<?php echo $laporan->foto_url; ?>" alt="<?php echo htmlspecialchars($laporan->judul); ?>" 
                         style="width: 100%; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                <?php else: ?>
                    <div class="text-center p-4 rounded" style="background: #f8f9fa;">
                        <i class="fa-solid fa-image fa-3x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Tidak ada foto</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
