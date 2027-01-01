# Sistem Akademik — CodeIgniter 4 (Tugas 8 & Tugas 9 PBW)

Proyek aplikasi web **Sistem Akademik** berbasis **CodeIgniter 4** (arsitektur MVC) yang mencakup manajemen data mahasiswa (CRUD + validasi) pada **Tugas 8** serta halaman dashboard ringkasan data akademik dengan tampilan **CSS responsif mobile-first** pada **Tugas 9**.

---

## Sampul & Daftar Anggota Kelompok

- **Mata Kuliah**: Pemrograman Berbasis Web (PBW)
- **Topik**: Tugas 8 (CRUD & Validasi CodeIgniter 4) dan Tugas 9 (Dashboard & CSS Responsif Mobile-First)
- **Kelas / Kelompok**: `[Kelas / Nama Kelompok]`

| Anggota | Nama | NIM | Tugas Kode | Bagian README |
| :---: | :--- | :--- | :--- | :--- |
| **1** | `[Nama Anggota 1]` | `[NIM Anggota 1]` | **T8 Fondasi + Read**: install CI4, konfigurasi `.env`/database, tabel `mahasiswa`, `MahasiswaModel`, routes, halaman daftar `/mahasiswa` | Setup & Read |
| **2** | `[Nama Anggota 2]` | `[NIM Anggota 2]` | **T8 Create**: form `/mahasiswa/tambah`, method `store`, validation rules CI4 (NIM wajib & unik, IPK 0–4), tampilkan error di view | Create & Validasi |
| **3** | `[Nama Anggota 3]` | `[NIM Anggota 3]` | **T8 Update + Delete**: form ubah, method `update` (validasi unik kecuali ID sendiri), hapus data, flash message | Update & Delete |
| **4** | `[Nama Anggota 4]` | `[NIM Anggota 4]` | **T9 Dashboard**: controller + view dashboard, 4 kartu (Mahasiswa, Dosen, Mata Kuliah, KRS) dengan jumlah dari database, `meta viewport` | Dashboard |
| **5** | `[Nama Anggota 5]` | `[NIM Anggota 5]` | **T9 CSS Responsif**: `public/css/style.css` mobile-first (1 kolom), media query tablet `>= 600px` (2 kolom) dan desktop `>= 1000px` (4 kolom) | CSS Responsif + Penggabung |

---

## Bagian 1 — Setup & Read (Anggota 1)

### 1.1 Deskripsi Tugas
Tugas 8 membangun modul manajemen data mahasiswa sederhana berbasis arsitektur MVC menggunakan **CodeIgniter 4**. Bagian **Setup & Read** mencakup instalasi project CI4, konfigurasi environment dan database MySQL, pembuatan `MahasiswaModel`, pengaturan routing, serta halaman daftar mahasiswa (`/mahasiswa`).

### 1.2 Versi Framework & PHP
- **PHP**: `8.3.33`
- **CodeIgniter 4**: `4.7.6` (`codeigniter4/appstarter`)
- **Composer**: `2.11.1`

### 1.3 Konfigurasi Database
Konfigurasi dilakukan dengan menyalin file `env` menjadi `.env` lalu mengaktifkan mode `development` dan pengaturan database MySQL:

```ini
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = akademik_ci4
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Struktur database `akademik_ci4` dan tabel `mahasiswa` tersedia pada file `database.sql`:
- `id` (`INT`, `AUTO_INCREMENT`, `PRIMARY KEY`)
- `nim` (`VARCHAR(20)`, `NOT NULL`, `UNIQUE`)
- `nama` (`VARCHAR(100)`, `NOT NULL`)
- `prodi` (`VARCHAR(100)`, `NOT NULL`)
- `ipk` (`DECIMAL(3,2)`, `NOT NULL`)

### 1.4 Struktur Folder
```text
akademik-ci4/
├── app/
│   ├── Config/
│   │   └── Routes.php
│   ├── Controllers/
│   │   ├── Dashboard.php
│   │   └── MahasiswaController.php
│   ├── Models/
│   │   └── MahasiswaModel.php
│   └── Views/
│       ├── dashboard.php
│       └── mahasiswa/
│           └── index.php
├── docs/               # Screenshot dokumentasi
├── public/
│   ├── css/
│   │   └── style.css   # Stylesheet responsif mobile-first
│   └── index.php       # Entry point aplikasi
├── tests/              # File pengujian aplikasi
├── vendor/             # Library dependensi Composer
├── writable/           # File cache, logs, dan session
├── database.sql        # Skema database & data awal
└── builds              # File untuk build aplikasi
```

### 1.5 Routes
Konfigurasi pada `app/Config/Routes.php`:
```php
$routes->get('/', 'Home::index');
$routes->get('/mahasiswa', 'MahasiswaController::index');
$routes->get('/dashboard', 'Dashboard::index');
```
Route `GET /mahasiswa` mengarahkan permintaan ke method `index()` pada `MahasiswaController`, sedangkan `GET /dashboard` mengarah ke `Dashboard::index`.

### 1.6 Penjelasan Model dan Halaman Daftar
- **Model (`app/Models/MahasiswaModel.php`)**:
  Menggunakan `CodeIgniter\Model` yang terhubung ke tabel `mahasiswa` dengan primary key `id` serta `$allowedFields = ['nim', 'nama', 'prodi', 'ipk']`.
- **Controller (`app/Controllers/MahasiswaController.php`)**:
  Method `index()` membuat instance `MahasiswaModel`, mengambil seluruh baris data menggunakan `$model->findAll()`, dan mengirimkannya ke view `mahasiswa/index`.
- **View (`app/Views/mahasiswa/index.php`)**:
  Menampilkan tabel HTML berisi kolom **NIM, Nama, Prodi, IPK** dengan perulangan `foreach ($mahasiswa as $mhs)` dan fungsi `esc()` untuk mencegah XSS, serta tautan `Tambah Mahasiswa` menuju `/mahasiswa/tambah`.

### 1.7 Screenshot Halaman Daftar (`/mahasiswa`)
![Halaman Daftar Mahasiswa](docs/screenshot-daftar-mahasiswa.png)

---

## Bagian 2 — Create & Validasi (Anggota 2)

> *Placeholder — bagian ini menunggu pengisian dokumentasi dan kode dari Anggota 2.*

### 2.1 Validation Rules CI4
- `[Isi penjelasan rules validasi NIM wajib & unik, nama, prodi, dan IPK 0–4 pada method store()]`

### 2.2 Cara Menampilkan Pesan Error di View
- `[Isi penjelasan penggunaan validation error / redirect()->back()->withInput() pada view form /mahasiswa/tambah]`

### 2.3 Screenshot Create & Validasi
- `[Tambahkan screenshot form kosong]`
- `[Tambahkan screenshot saat validasi error]`
- `[Tambahkan screenshot setelah data berhasil ditambahkan]`

---

## Bagian 3 — Update & Delete (Anggota 3)

### 3.1 Alur Ubah dan Hapus Data

#### Routes (`app/Config/Routes.php`)
Ditambahkan tiga route baru pada `MahasiswaController` untuk menangani form ubah, proses update, dan proses hapus berdasarkan `id` mahasiswa (`(:num)`):

```php
$routes->get('/mahasiswa/edit/(:num)', 'MahasiswaController::edit/$1');
$routes->post('/mahasiswa/update/(:num)', 'MahasiswaController::update/$1');
$routes->post('/mahasiswa/delete/(:num)', 'MahasiswaController::delete/$1');
```

#### Alur Ubah Data (`edit()` & `update()`)
1. Pada halaman daftar (`app/Views/mahasiswa/index.php`), setiap baris data mahasiswa memiliki kolom **Aksi** dengan tombol **Ubah** yang mengarah ke `GET /mahasiswa/edit/{id}`.
2. Method `MahasiswaController::edit($id)` mengambil data mahasiswa berdasarkan `$id` melalui `$model->find($id)`. Jika data tidak ditemukan, pengguna diarahkan kembali ke `/mahasiswa` disertai flash message error. Jika ditemukan, data dikirim ke view `app/Views/mahasiswa/edit.php` agar seluruh input terisi otomatis dengan data saat ini (`old('field', $mahasiswa['field'])`).
3. Saat tombol **Simpan Perubahan** ditekan, form mengirim request `POST` ke `/mahasiswa/update/{id}` lengkap dengan token `csrf_field()`.
4. Method `MahasiswaController::update($id)` menjalankan validasi CodeIgniter 4:
   - **`nim`**: `required|max_length[20]|is_unique[mahasiswa.nim,id,{$id}]` — wajib diisi, maksimal 20 karakter, dan harus unik di tabel `mahasiswa` **kecuali untuk baris dengan `id` miliknya sendiri** (`id,{$id}`), sehingga pengguna tetap bisa menyimpan perubahan data lain (misalnya nama, prodi, atau IPK) tanpa mengganti NIM sendiri, namun akan ditolak jika memasukkan NIM milik mahasiswa lain.
   - **`nama`**: `required|max_length[100]` — wajib diisi, maksimal 100 karakter.
   - **`prodi`**: `required|max_length[100]` — wajib diisi, maksimal 100 karakter.
   - **`ipk`**: `required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]` — wajib diisi dan harus berupa angka dalam rentang `0.00`–`4.00`.
5. Jika validasi gagal, controller melakukan `redirect()->back()->withInput()->with('errors', $this->validator->getErrors())` sehingga pesan error tampil di atas form dan di bawah masing-masing field yang bermasalah tanpa menghilangkan input yang sudah diketik.
6. Jika validasi berhasil, data diperbarui melalui `$model->update($id, [...])`, flash message sukses disimpan, lalu pengguna diarahkan kembali ke `/mahasiswa`.

#### Alur Hapus Data (`delete()`)
1. Pada kolom **Aksi** di `app/Views/mahasiswa/index.php`, tombol **Hapus** dibungkus dalam `<form action="/mahasiswa/delete/{id}" method="post">` dengan `csrf_field()` agar penghapusan tidak dapat dipicu melalui request `GET`, serta dilengkapi dialog konfirmasi `onsubmit="return confirm(...)"` untuk mencegah penghapusan tidak sengaja.
2. Setelah pengguna mengonfirmasi penghapusan, method `MahasiswaController::delete($id)` memastikan data dengan `$id` tersebut ada di database.
3. Jika ada, controller menjalankan `$model->delete($id)`, menyimpan flash message konfirmasi penghapusan ke session, dan mengarahkan kembali ke `/mahasiswa`. Jika tidak ditemukan, flash message error ditampilkan.

### 3.2 Flash Message
Notifikasi satu kali tampil (*flash message*) diterapkan menggunakan fitur session CodeIgniter 4:

- **Menyimpan pesan di Controller (`app/Controllers/MahasiswaController.php`)**:
  ```php
  // Saat berhasil ubah data
  session()->setFlashdata('success', 'Data mahasiswa berhasil diperbarui.');

  // Saat berhasil hapus data
  session()->setFlashdata('success', 'Data mahasiswa "' . $mahasiswa['nama'] . '" berhasil dihapus.');

  // Saat ID tidak ditemukan
  session()->setFlashdata('error', 'Data mahasiswa tidak ditemukan.');
  ```
- **Menampilkan pesan di View (`app/Views/mahasiswa/index.php`)**:
  ```php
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
  ```
  Karena menggunakan `flashdata`, pesan otomatis muncul sekali tepat setelah redirect dan langsung hilang pada refresh halaman berikutnya. Seluruh output pesan dibungkus `esc()` untuk mencegah XSS.

### 3.3 Screenshot Update & Delete

#### Sebelum Ubah (`/mahasiswa`)
![Daftar Mahasiswa Sebelum Ubah](docs/screenshot-sebelum-ubah.png)

#### Form Ubah — Pengujian Validasi Unik NIM (NIM Milik Mahasiswa Lain Ditolak)
![Form Ubah Validasi NIM Unik](docs/screenshot-form-ubah-validasi.png)

#### Sesudah Ubah (`/mahasiswa` + Flash Message Sukses, NIM Sendiri Tetap Diizinkan)
![Daftar Mahasiswa Sesudah Ubah](docs/screenshot-sesudah-ubah.png)

#### Setelah Hapus Data (`/mahasiswa` + Flash Message Hapus)
![Daftar Mahasiswa Setelah Hapus](docs/screenshot-setelah-hapus.png)

---

## Bagian 4 — Dashboard (Anggota 4)

### 4.1 Struktur Controller dan View
Halaman dashboard diakses melalui route `GET /dashboard` → `Dashboard::index` pada `app/Config/Routes.php` dengan pemisahan controller dan view sebagai berikut:

- **Controller (`app/Controllers/Dashboard.php`)**:
  Method `index()` membuka koneksi database dengan `\Config\Database::connect()`, menghitung jumlah baris dari empat tabel menggunakan `$db->table(...)->countAll()`, lalu mengirimkan array `$data` (`title` dan `cards`) ke view `dashboard`.
- **View (`app/Views/dashboard.php`)**:
  Menampilkan judul halaman, memuat stylesheet `public/css/style.css` melalui `base_url('css/style.css')`, serta merender 4 kartu statistik di dalam `<div class="dashboard">` menggunakan perulangan `foreach ($cards as $card)`. Seluruh output teks dibungkus `esc()` untuk mencegah XSS.

### 4.2 Penjelasan 4 Kartu & `meta viewport`

#### 4 Kartu Statistik
Setiap kartu menampilkan jumlah data *real-time* dari database `akademik_ci4` (bukan nilai *hardcode*):

| Kartu | Tabel Database | Query CI4 | Data Awal (`database.sql`) |
| :--- | :--- | :--- | :---: |
| **Mahasiswa** | `mahasiswa` | `$db->table('mahasiswa')->countAll()` | 2 |
| **Dosen** | `dosen` | `$db->table('dosen')->countAll()` | 3 |
| **Mata Kuliah** | `mata_kuliah` | `$db->table('mata_kuliah')->countAll()` | 4 |
| **KRS** | `krs` | `$db->table('krs')->countAll()` | 5 |

#### Fungsi `meta viewport`
Tag `<meta name="viewport" content="width=device-width, initial-scale=1">` pada `<head>` di `app/Views/dashboard.php` berfungsi agar:
- **`width=device-width`**: Lebar viewport halaman menyesuaikan lebar layar asli perangkat (tidak dipaksa memakai lebar desktop).
- **`initial-scale=1`**: Halaman dibuka pada skala `1:1` tanpa diperkecil otomatis, sehingga `@media` query pada CSS responsif (`public/css/style.css`) dapat bekerja dengan benar di smartphone, tablet, maupun desktop.

### 4.3 Screenshot Dashboard
![Halaman Dashboard Sistem Akademik](docs/screenshot-dashboard.png)


---

## Bagian 5 — CSS Responsif (Anggota 5)

### 5.1 Konsep Mobile-First
File `public/css/style.css` dirancang menggunakan pendekatan **mobile-first**, yaitu menuliskan aturan tata letak dasar untuk layar paling kecil (smartphone) terlebih dahulu sebelum menambahkan penyesuaian untuk layar lebih besar melalui `@media (min-width: ...)`.

Keunggulan pendekatan ini pada dashboard Sistem Akademik:
- Perangkat smartphone langsung menerima layout 1 kolom yang rapi tanpa perlu menimpa aturan layout desktop.
- Penambahan kolom pada tablet (`>= 600px`) dan desktop (`>= 1000px`) berlangsung progresif dan mudah dipelihara.
- Bekerja selaras dengan `<meta name="viewport" content="width=device-width, initial-scale=1">` pada `app/Views/dashboard.php` agar skala piksel CSS sesuai dengan lebar layar perangkat.

### 5.2 Breakpoint dan Implementasi CSS
Tata letak kartu di dalam `.dashboard` menggunakan **CSS Grid** dengan tiga rentang breakpoint:

| Perangkat | Lebar Viewport | Media Query | Tata Letak Grid |
| :--- | :--- | :--- | :--- |
| **Smartphone** | `< 600px` | Default (mobile-first) | **1 kolom** (`grid-template-columns: 1fr`) |
| **Tablet** | `>= 600px` | `@media (min-width: 600px)` | **2 kolom** (`repeat(2, minmax(0, 1fr))`) |
| **Desktop** | `>= 1000px` | `@media (min-width: 1000px)` | **4 kolom** (`repeat(4, minmax(0, 1fr))`) |

Cuplikan inti pada `public/css/style.css`:

```css
/* Mobile-first: 1 kolom untuk smartphone (< 600px) */
.dashboard {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}

/* Tablet (>= 600px): 2 kolom */
@media (min-width: 600px) {
    .container {
        padding-block: 2rem 3rem;
        padding-inline: 1.5rem;
    }

    .dashboard {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.25rem;
    }
}

/* Desktop (>= 1000px): 4 kolom */
@media (min-width: 1000px) {
    .container {
        padding-block: 2.5rem 3.5rem;
        padding-inline: 2rem;
    }

    .dashboard {
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.5rem;
    }
}
```

Selain aturan grid responsif, `public/css/style.css` juga menerapkan:
- **CSS Custom Properties (`:root`)** untuk warna permukaan, teks, border, radius, bayangan kartu, dan warna aksen tiap kartu (`Mahasiswa`, `Dosen`, `Mata Kuliah`, `KRS`).
- **Tipografi adaptif (`clamp()`)** agar ukuran judul dan angka statistik tetap proporsional di semua layar sekaligus ramah zoom browser.
- **Properti logis CSS** (`inline-size`, `max-inline-size`, `margin-inline`, `padding-inline`, `min-block-size: 100dvh`) dan dukungan `@media (prefers-reduced-motion: reduce)`.

### 5.3 Screenshot Pengujian Responsif (DevTools F12)
Pengujian tampilan responsif dilakukan pada `http://localhost:8080/dashboard` dengan emulasi ukuran layar DevTools:

#### Tampilan Desktop (`1280px` — `>= 1000px`, 4 Kolom)
![Tampilan Dashboard Desktop](docs/screenshot-dashboard-desktop.png)

#### Tampilan Tablet (`768px` — `>= 600px`, 2 Kolom)
![Tampilan Dashboard Tablet](docs/screenshot-dashboard-tablet.png)

#### Tampilan Smartphone (`390px` — `< 600px`, 1 Kolom)
![Tampilan Dashboard Smartphone](docs/screenshot-dashboard-smartphone.png)

---

## Cara Menjalankan Proyek Secara Lokal

1. Pastikan PHP `>= 8.2`, Composer, dan MySQL sudah terpasang.
2. Masuk ke direktori proyek dan pasang dependensi:
   ```bash
   cd akademik-ci4
   composer install
   ```
3. Salin file `env` menjadi `.env`, lalu sesuaikan konfigurasi database MySQL (`database.default.database = akademik_ci4`, `username`, dan `password`).
4. Impor file `database.sql` ke MySQL untuk membuat database `akademik_ci4` beserta tabel `mahasiswa`, `dosen`, `mata_kuliah`, dan `krs`.
5. Jalankan server lokal CodeIgniter 4:
   ```bash
   php spark serve
   ```
6. Buka di browser:
   - Daftar Mahasiswa: `http://localhost:8080/mahasiswa`
   - Dashboard Akademik: `http://localhost:8080/dashboard`

---

## Kesimpulan

1. Aplikasi **Sistem Akademik** telah dibangun di atas **CodeIgniter 4** dengan pemisahan struktur MVC (*Model–View–Controller*) yang rapi antara konfigurasi routing, model database, controller, dan view.
2. Pada **Tugas 9**, halaman dashboard mampu menampilkan jumlah data dari 4 tabel database (`mahasiswa`, `dosen`, `mata_kuliah`, `krs`) dan tampil responsif di seluruh ukuran layar menggunakan `public/css/style.css` berbasis **mobile-first** (1 kolom pada smartphone `< 600px`, 2 kolom pada tablet `>= 600px`, dan 4 kolom pada desktop `>= 1000px`) tanpa *horizontal overflow*.
3. Struktur dokumentasi gabungan di `README.md` telah disiapkan lengkap dengan sampul, Bagian 1, Bagian 5, dan slot terstruktur untuk Bagian 2, 3, dan 4 agar mudah dilengkapi saat seluruh anggota menyelesaikan bagiannya masing-masing.
