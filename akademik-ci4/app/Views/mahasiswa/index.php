<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            margin: 24px;
            color: #0f172a;
            background-color: #f8fafc;
        }
        .container {
            max-width: 900px;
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
        .toolbar {
            margin-bottom: 16px;
        }
        .btn {
            display: inline-block;
            padding: 6px 12px;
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
        .btn-edit {
            background-color: #f59e0b;
            color: #ffffff;
        }
        .btn-edit:hover {
            background-color: #d97706;
        }
        .btn-delete {
            background-color: #dc2626;
            color: #ffffff;
        }
        .btn-delete:hover {
            background-color: #b91c1c;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 10px 12px;
            text-align: left;
        }
        th {
            background-color: #f1f5f9;
        }
        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .inline-form {
            margin: 0;
            display: inline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Data Mahasiswa</h2>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" role="status">
                <?= esc(session()->getFlashdata('success')); ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error" role="alert">
                <?= esc(session()->getFlashdata('error')); ?>
            </div>
        <?php endif; ?>

        <div class="toolbar">
            <a href="/mahasiswa/tambah" class="btn btn-primary">Tambah Mahasiswa</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>IPK</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)): ?>
                    <tr>
                        <td colspan="5">Belum ada data mahasiswa.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mahasiswa as $mhs): ?>
                        <tr>
                            <td><?= esc($mhs['nim']); ?></td>
                            <td><?= esc($mhs['nama']); ?></td>
                            <td><?= esc($mhs['prodi']); ?></td>
                            <td><?= esc($mhs['ipk']); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="/mahasiswa/edit/<?= esc($mhs['id'], 'url'); ?>" class="btn btn-edit">Ubah</a>
                                    <form action="/mahasiswa/delete/<?= esc($mhs['id'], 'url'); ?>" method="post" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus data mahasiswa <?= esc($mhs['nama'], 'js'); ?>?');">
                                        <?= csrf_field(); ?>
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
