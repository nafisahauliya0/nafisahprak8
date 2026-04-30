<!-- Page Title -->
<div class="mb-4">
    <a href="<?php echo base_url('laporan'); ?>" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="fa-solid fa-arrow-left me-1"></i>Kembali
    </a>
    <h2 class="fw-bold">
        <i class="fa-solid fa-pen-to-square me-2" style="color: var(--primary-color);"></i>
        <?php echo isset($laporan) ? 'Edit Laporan' : 'Buat Laporan Baru'; ?>
    </h2>
    <p class="text-muted">Isi form berikut dan tekan tombol <strong>Simpan</strong> untuk menyimpan data sekaligus upload foto.</p>
</div>

<!-- Form Create/Edit + Upload (1 tombol Simpan) -->
<div class="card card-clean">
    <div class="card-body">
        <?php echo form_open_multipart($form_action); ?>

            <div class="row">
                <div class="col-md-8">
                    <!-- Judul -->
                    <div class="mb-3">
                        <label for="judul" class="form-label fw-bold">
                            <i class="fa-solid fa-heading me-1"></i>Judul Laporan <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="judul" name="judul" 
                               placeholder="Contoh: Tumpukan Sampah di Jalan Utama" required
                               value="<?php echo isset($laporan) ? htmlspecialchars($laporan->judul) : set_value('judul'); ?>">
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-bold">
                            <i class="fa-solid fa-align-left me-1"></i>Deskripsi <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" 
                                  placeholder="Jelaskan kondisi sampah secara detail..." required><?php echo isset($laporan) ? htmlspecialchars($laporan->deskripsi) : set_value('deskripsi'); ?></textarea>
                    </div>

                    <!-- Kategori & Lokasi -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label fw-bold">
                                <i class="fa-solid fa-tag me-1"></i>Kategori Sampah <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="" disabled <?php echo (!isset($laporan)) ? 'selected' : ''; ?>>Pilih Kategori</option>
                                <?php
                                $kategoris = array('plastik' => 'Plastik & Kering', 'organik' => 'Organik & Basah', 'medis' => 'Limbah Medis/B3', 'liar' => 'Tumpukan Liar', 'lain' => 'Lain-lain');
                                foreach($kategoris as $key => $val):
                                    $selected = (isset($laporan) && $laporan->kategori == $key) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo $key; ?>" <?php echo $selected; ?>><?php echo $val; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="lokasi" class="form-label fw-bold">
                                <i class="fa-solid fa-map-pin me-1"></i>Lokasi <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" 
                                   placeholder="Contoh: RT 01/RW 03, Jalan Kenanga" required
                                   value="<?php echo isset($laporan) ? htmlspecialchars($laporan->lokasi) : set_value('lokasi'); ?>">
                        </div>
                    </div>

                    <!-- Status (hanya saat edit) -->
                    <?php if(isset($laporan)): ?>
                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">
                            <i class="fa-solid fa-circle-info me-1"></i>Status
                        </label>
                        <select class="form-select" id="status" name="status">
                            <option value="diajukan" <?php echo ($laporan->status == 'diajukan') ? 'selected' : ''; ?>>Diajukan</option>
                            <option value="diproses" <?php echo ($laporan->status == 'diproses') ? 'selected' : ''; ?>>Diproses</option>
                            <option value="selesai" <?php echo ($laporan->status == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <!-- Upload Foto -->
                    <div class="mb-3">
                        <label for="foto" class="form-label fw-bold">
                            <i class="fa-solid fa-camera me-1"></i>Foto Laporan
                        </label>
                        
                        <?php if(isset($laporan) && $laporan->foto_url): ?>
                            <div class="mb-2 text-center">
                                <p class="small text-muted mb-1">Foto saat ini:</p>
                                <img src="<?php echo $laporan->foto_url; ?>" alt="Foto Laporan" 
                                     style="max-width: 100%; max-height: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            </div>
                        <?php endif; ?>

                        <input type="file" class="form-control" id="foto" name="foto" 
                               accept="image/jpeg,image/jpg,image/png,image/gif"
                               onchange="previewFoto(this)">
                        <small class="form-text text-muted">
                            Format: JPG, PNG, GIF. Max: 5MB.
                            <?php if(isset($laporan) && $laporan->foto_url): ?>
                                <br>Kosongkan jika tidak ingin mengganti foto.
                            <?php endif; ?>
                        </small>

                        <!-- Preview foto baru -->
                        <div id="fotoPreviewContainer" class="mt-2 text-center" style="display:none;">
                            <p class="small text-success mb-1"><i class="fa-solid fa-check me-1"></i>Preview:</p>
                            <img id="fotoPreview" src="#" alt="Preview" 
                                 style="max-width: 100%; max-height: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Satu Tombol Simpan untuk CRUD + Upload -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-lapor text-white btn-lg">
                    <i class="fa-solid fa-cloud-upload-alt me-2"></i>Simpan
                </button>
                <a href="<?php echo base_url('laporan'); ?>" class="btn btn-outline-secondary btn-lg">
                    <i class="fa-solid fa-times me-1"></i>Batal
                </a>
            </div>

        <?php echo form_close(); ?>
    </div>
</div>
