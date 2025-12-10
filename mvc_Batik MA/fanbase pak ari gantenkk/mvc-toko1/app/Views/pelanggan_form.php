<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f6f7fb; }
       .card { border-radius:18px; }
       .btn-custom { border-radius:10px; padding:10px 24px; font-weight:600; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h3><?= isset($data) ? 'Edit Pelanggan' : 'Tambah Pelanggan' ?></h3>
    <form method="post" action="index.php?action=pelanggan&subaction=<?= isset($data) ? 'update' : 'simpan' ?>">

        <?php if (isset($data)): ?>
            <input type="hidden" name="id" value="<?= $data['id_pelanggan'] ?>">
        <?php endif; ?>
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?? '' ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= $data['alamat'] ?? '' ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">No hp</label>
            <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?? '' ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php?action=pelanggan&subaction=daftarPelanggan" class="btn btn-secondary">Kembali</a>

    </form>
</div>
</body>
</html>
