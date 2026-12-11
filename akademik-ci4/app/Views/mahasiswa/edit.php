<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ubah Data Mahasiswa</title>
    <style>
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            margin: 24px;
            color: #0f172a;
            background-color: #f8fafc;
        }
        .container {
            max-width: 560px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }
        h2 {
            margin-top: 0;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }
        input.is-invalid {
            border-color: #dc2626;
        }
        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: 4px;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .alert-error ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        .btn-secondary {
            background-color: #e2e8f0;
            color: #0f172a;
        }
        .btn-secondary:hover {
            background-color: #cbd5e1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Ubah Data Mahasiswa</h2>

        <?php if (! empty($errors)): ?>
            <div class="alert-error" role="alert">
                <strong>Gagal memperbarui data:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/mahasiswa/update/<?= esc($mahasiswa['id'], 'url'); ?>" method="post">
            <?= csrf_field(); ?>

            <div class="form-group">
                <label for="nim">NIM</label>
                <input
                    type="text"
                    id="nim"
                    name="nim"
                    value="<?= esc(old('nim', $mahasiswa['nim'])); ?>"
                    class="<?= isset($errors['nim']) ? 'is-invalid' : ''; ?>"
                    required
                >
                <?php if (isset($errors['nim'])): ?>
                    <div class="error-text"><?= esc($errors['nim']); ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="<?= esc(old('nama', $mahasiswa['nama'])); ?>"
                    class="<?= isset($errors['nama']) ? 'is-invalid' : ''; ?>"
                    required
                >
                <?php if (isset($errors['nama'])): ?>
                    <div class="error-text"><?= esc($errors['nama']); ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="prodi">Prodi</label>
                <input
                    type="text"
                    id="prodi"
                    name="prodi"
                    value="<?= esc(old('prodi', $mahasiswa['prodi'])); ?>"
                    class="<?= isset($errors['prodi']) ? 'is-invalid' : ''; ?>"
                    required
                >
                <?php if (isset($errors['prodi'])): ?>
                    <div class="error-text"><?= esc($errors['prodi']); ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="ipk">IPK (0.00 - 4.00)</label>
                <input
                    type="number"
                    id="ipk"
                    name="ipk"
                    step="0.01"
                    min="0"
                    max="4"
                    value="<?= esc(old('ipk', $mahasiswa['ipk'])); ?>"
                    class="<?= isset($errors['ipk']) ? 'is-invalid' : ''; ?>"
                    required
                >
                <?php if (isset($errors['ipk'])): ?>
                    <div class="error-text"><?= esc($errors['ipk']); ?></div>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="/mahasiswa" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
