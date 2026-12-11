# Bagian Update & Delete (Anggota 3)

## 1. Deskripsi Tugas
Bagian **Update & Delete** pada Tugas 8 melengkapi modul CRUD data mahasiswa berbasis **CodeIgniter 4** dengan fitur pengubahan data (`edit` & `update`), validasi input unik kecuali ID sendiri (`is_unique`), penghapusan data (`delete`) melalui `POST` dengan konfirmasi, serta notifikasi **flash message** menggunakan session CI4.

## 2. Routes (`app/Config/Routes.php`)
Konfigurasi route yang ditambahkan pada `app/Config/Routes.php`:

```php
$routes->get('/mahasiswa/edit/(:num)', 'MahasiswaController::edit/$1');
$routes->post('/mahasiswa/update/(:num)', 'MahasiswaController::update/$1');
$routes->post('/mahasiswa/delete/(:num)', 'MahasiswaController::delete/$1');
```

| Method | Endpoint | Controller & Method | Fungsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/mahasiswa/edit/(:num)` | `MahasiswaController::edit/$1` | Menampilkan form ubah data mahasiswa sesuai `id` |
| `POST` | `/mahasiswa/update/(:num)` | `MahasiswaController::update/$1` | Memvalidasi input dan memperbarui data mahasiswa |
| `POST` | `/mahasiswa/delete/(:num)` | `MahasiswaController::delete/$1` | Menghapus data mahasiswa berdasarkan `id` |

## 3. Alur Ubah dan Hapus Data

### 3.1 Alur Ubah Data (`edit()` & `update()`)
1. Pada `app/Views/mahasiswa/index.php`, setiap baris tabel memiliki kolom **Aksi** berisi tombol **Ubah** menuju `/mahasiswa/edit/{id}`.
2. Method `edit($id)` di `app/Controllers/MahasiswaController.php` mencari data melalui `$model->find($id)`. Jika tidak ditemukan, pengguna diarahkan kembali ke `/mahasiswa` dengan flash message error. Jika ditemukan, data dikirim ke `app/Views/mahasiswa/edit.php`.
3. Form ubah mengisi nilai awal menggunakan `old('field', $mahasiswa['field'])` sehingga menampilkan data dari database saat pertama dibuka dan mempertahankan input pengguna saat validasi gagal.
4. Saat form disubmit (`POST /mahasiswa/update/{id}`), method `update($id)` menjalankan validasi CI4:
   ```php
   $rules = [
       'nim'   => "required|max_length[20]|is_unique[mahasiswa.nim,id,{$id}]",
       'nama'  => 'required|max_length[100]',
       'prodi' => 'required|max_length[100]',
       'ipk'   => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]',
   ];
   ```
   - Aturan `is_unique[mahasiswa.nim,id,{$id}]` memeriksa keunikan `nim` pada tabel `mahasiswa` **dengan mengecualikan baris milik `id` sendiri**. Artinya, NIM sendiri tetap valid saat data lain (Nama, Prodi, atau IPK) diubah, tetapi NIM milik mahasiswa lain akan ditolak.
5. Jika validasi gagal, controller melakukan `redirect()->back()->withInput()->with('errors', $this->validator->getErrors())`.
6. Jika validasi berhasil, `$model->update($id, [...])` menyimpan perubahan, lalu mengatur flash message sukses dan redirect ke `/mahasiswa`.

### 3.2 Alur Hapus Data (`delete()`)
1. Pada `app/Views/mahasiswa/index.php`, tombol **Hapus** menggunakan form `POST` ke `/mahasiswa/delete/{id}` lengkap dengan `csrf_field()` dan konfirmasi JavaScript (`onsubmit="return confirm(...)"`).
2. Method `delete($id)` memeriksa apakah data tersedia di database melalui `$model->find($id)`.
3. Jika tersedia, `$model->delete($id)` menghapus baris dari tabel `mahasiswa`, menyimpan flash message sukses, lalu redirect ke `/mahasiswa`. Jika tidak ditemukan, flash message error disetel dan redirect ke `/mahasiswa`.

## 4. Flash Message
Flash message diimplementasikan dengan `session()->setFlashdata()` pada `MahasiswaController` dan dibaca sekali pakai di `app/Views/mahasiswa/index.php`:

```php
// Controller
session()->setFlashdata('success', 'Data mahasiswa berhasil diperbarui.');
session()->setFlashdata('success', 'Data mahasiswa "' . $mahasiswa['nama'] . '" berhasil dihapus.');
session()->setFlashdata('error', 'Data mahasiswa tidak ditemukan.');
```

```php
// View (app/Views/mahasiswa/index.php)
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

## 5. Screenshot Pengujian Update & Delete

### Sebelum Ubah (`/mahasiswa`)
![Daftar Mahasiswa Sebelum Ubah](docs/screenshot-sebelum-ubah.png)

### Form Ubah — Validasi NIM Unik (NIM Milik Mahasiswa Lain Ditolak)
![Form Ubah Validasi NIM Unik](docs/screenshot-form-ubah-validasi.png)

### Sesudah Ubah (`/mahasiswa` + Flash Message Sukses)
![Daftar Mahasiswa Sesudah Ubah](docs/screenshot-sesudah-ubah.png)

### Setelah Hapus Data (`/mahasiswa` + Flash Message Hapus)
![Daftar Mahasiswa Setelah Hapus](docs/screenshot-setelah-hapus.png)
