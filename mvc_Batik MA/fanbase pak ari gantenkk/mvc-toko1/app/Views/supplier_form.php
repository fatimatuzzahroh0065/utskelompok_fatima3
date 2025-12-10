<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>
<div class="container mt-5">
    <h3><?= isset($data) ? 'Edit Supplier' : 'Tambah Supplier' ?></h3>
    <form method="post" action="index.php?action=supplier&subaction=<?= isset($data) ? 'update' : 'simpan' ?>">

        <?php if (isset($data)): ?>
            <input type="hidden" name="id" value="<?= $data['id_supplier'] ?>">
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
            <label class="form-label">No Hp</label>
            <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?? '' ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php?action=supplier&subaction=daftarSupplier" class="btn btn-secondary">Kembali</a>

    </form>
</div>
</body>
</html>