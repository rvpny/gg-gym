<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1">Galeri & Fasilitas</h4>
        <p class="text-muted small mb-0">Kelola foto fasilitas gym, perlengkapan militer/taktis, dan suasana latihan.</p>
    </div>
    <a href="<?= url('/admin/gallery/create') ?>" class="btn btn-primary-custom">
        <i class="fa-solid fa-plus me-1"></i> Tambah Foto
    </a>
</div>

<div class="card-custom">
    <?php if (empty($gallery)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-images text-muted fa-3x mb-3"></i>
            <h5 class="text-white">Belum Ada Foto Galeri</h5>
            <p class="text-muted small">Tambahkan foto pertama untuk ditampilkan di galeri website publik.</p>
            <a href="<?= url('/admin/gallery/create') ?>" class="btn btn-sm btn-primary-custom mt-2">
                <i class="fa-solid fa-plus me-1"></i> Tambah Foto
            </a>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($gallery as $item): ?>
                <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                    <div class="card-custom bg-black bg-opacity-25 h-100 p-0 overflow-hidden border border-secondary border-opacity-50 position-relative">
                        <div style="height: 180px; overflow: hidden; background-color: #0b0c10;">
                            <img src="<?= asset($item['image']) ?>" alt="<?= e($item['title'] ?? 'Gallery image') ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://via.placeholder.com/400x300?text=Gym+Photo'">
                        </div>
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-secondary text-uppercase" style="font-size: 0.7rem;"><?= e($item['category'] ?? 'Fasilitas') ?></span>
                                <?php if ($item['status'] === 'active'): ?>
                                    <span class="badge badge-active">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Non-Aktif</span>
                                <?php endif; ?>
                            </div>
                            <h6 class="fw-bold text-white mb-1 mt-2 text-truncate"><?= e($item['title'] ?? 'Foto Tanpa Judul') ?></h6>
                            <p class="text-muted small mb-3 text-truncate"><?= e($item['description'] ?? 'Tidak ada keterangan') ?></p>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25">
                                <small class="text-muted">Urutan: <?= e($item['sort_order']) ?></small>
                                <div class="btn-group">
                                    <a href="<?= url('/admin/gallery/edit/' . $item['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="<?= url('/admin/gallery/delete/' . $item['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
