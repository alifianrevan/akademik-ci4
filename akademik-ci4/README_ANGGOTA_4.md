# Bagian Dashboard (Anggota 4)

## 1. Deskripsi Tugas
Bagian **Dashboard** pada Tugas 9 menampilkan ringkasan data akademik dalam bentuk 4 kartu statistik (**Mahasiswa**, **Dosen**, **Mata Kuliah**, dan **KRS**) yang jumlahnya dihitung langsung dari database MySQL menggunakan **CodeIgniter 4**. Halaman ini juga dilengkapi tag `<meta name="viewport">` agar siap ditampilkan secara responsif di berbagai ukuran layar bersama stylesheet dari Anggota 5.

## 2. Struktur Controller dan View

### 2.1 Route (`app/Config/Routes.php`)
Route untuk mengakses halaman dashboard diarahkan ke method `index()` pada controller `Dashboard`:

```php
$routes->get('/dashboard', 'Dashboard::index');
```

### 2.2 Controller (`app/Controllers/Dashboard.php`)
Controller `Dashboard` mewarisi `BaseController` dan mengambil koneksi database melalui `\Config\Database::connect()`. Method `index()` menghitung jumlah baris pada masing-masing tabel menggunakan query builder `countAll()`, lalu mengirimkan array `$data` ke view `dashboard`.

```php
<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $data = [
            'title' => 'Sistem Akademik',
            'cards' => [
                ['label' => 'Mahasiswa',   'jumlah' => $db->table('mahasiswa')->countAll()],
                ['label' => 'Dosen',       'jumlah' => $db->table('dosen')->countAll()],
                ['label' => 'Mata Kuliah', 'jumlah' => $db->table('mata_kuliah')->countAll()],
                ['label' => 'KRS',         'jumlah' => $db->table('krs')->countAll()],
            ],
        ];

        return view('dashboard', $data);
    }
}
```

### 2.3 View (`app/Views/dashboard.php`)
View merender struktur HTML5 dengan `<meta name="viewport">`, memuat stylesheet `public/css/style.css` melalui helper `base_url()`, dan melakukan perulangan `foreach` pada `$cards` untuk menampilkan 4 kartu statistik secara dinamis. Seluruh output teks dibungkus `esc()` untuk mencegah XSS.

```html
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>
    <div class="container">
        <h1><?= esc($title) ?></h1>

        <div class="dashboard">
            <?php foreach ($cards as $card): ?>
                <div class="card">
                    <h3><?= esc($card['label']) ?></h3>
                    <p><?= esc((string) $card['jumlah']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>
```

## 3. Penjelasan 4 Kartu & `meta viewport`

### 3.1 4 Kartu Statistik
Setiap kartu di dalam `.dashboard` mengambil jumlah baris secara langsung dari tabel database `akademik_ci4`:

| Kartu | Tabel Database | Query CI4 | Data Awal (`database.sql`) |
| :--- | :--- | :--- | :---: |
| **Mahasiswa** | `mahasiswa` | `$db->table('mahasiswa')->countAll()` | 2 |
| **Dosen** | `dosen` | `$db->table('dosen')->countAll()` | 3 |
| **Mata Kuliah** | `mata_kuliah` | `$db->table('mata_kuliah')->countAll()` | 4 |
| **KRS** | `krs` | `$db->table('krs')->countAll()` | 5 |

Karena dihitung menggunakan `countAll()` saat halaman dimuat, angka pada setiap kartu otomatis berubah mengikuti penambahan atau penghapusan data di database (tanpa nilai *hardcode*).

### 3.2 Fungsi `<meta name="viewport">`
Tag berikut ditempatkan di dalam `<head>` pada `app/Views/dashboard.php`:

```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

- `width=device-width`: Mengatur lebar viewport halaman mengikuti lebar layar asli perangkat (bukan lebar default desktop sekitar `980px`).
- `initial-scale=1`: Menetapkan tingkat zoom awal pada skala `1:1` saat halaman pertama kali dibuka.

Tanpa tag ini, browser di smartphone akan memperkecil tampilan desktop secara keseluruhan sehingga `@media` query pada CSS responsif (`public/css/style.css`) tidak bekerja sebagaimana mestinya.

## 4. Screenshot Dashboard
Berikut tampilan halaman dashboard (`/dashboard`) dari file screenshot yang saat ini tersedia di `docs/`:

![Halaman Dashboard Sistem Akademik](docs/screenshot-dashboard.png)