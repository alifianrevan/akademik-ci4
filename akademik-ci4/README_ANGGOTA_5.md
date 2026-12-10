# Bagian CSS Responsif & Penggabung (Anggota 5)

## 1. Deskripsi Tugas
Bagian **CSS Responsif** pada Tugas 9 bertujuan menata halaman dashboard (`app/Views/dashboard.php`) menggunakan stylesheet `public/css/style.css` dengan pendekatan **mobile-first**. Tata letak kartu statistik (Mahasiswa, Dosen, Mata Kuliah, dan KRS) beradaptasi secara otomatis terhadap lebar layar perangkat tanpa menimbulkan *horizontal overflow*.

Selain styling responsif, Anggota 5 juga bertugas menyusun bagian sampul, kesimpulan, serta menggabungkan dokumentasi seluruh anggota ke dalam file utama `README.md`.

## 2. Konsep Mobile-First
Pendekatan **mobile-first** berarti aturan CSS dasar ditulis terlebih dahulu untuk layar paling sempit (smartphone), lalu diperluas secara bertahap untuk layar yang lebih lebar menggunakan `@media (min-width: ...)`:

1. **Default untuk layar kecil (`< 600px`)**: Grid `.dashboard` langsung menggunakan `grid-template-columns: 1fr` (1 kolom penuh), sehingga setiap kartu tampil vertikal, mudah dibaca, dan tidak berdesakan pada layar ponsel.
2. **Progressive enhancement dengan `min-width`**: Saat lebar viewport melewati batas tertentu (tablet lalu desktop), jumlah kolom, padding container, dan jarak antar kartu (*gap*) ditingkatkan agar memanfaatkan ruang layar secara efisien.
3. **Integrasi dengan `meta viewport`**: Halaman `app/Views/dashboard.php` telah menyertakan `<meta name="viewport" content="width=device-width, initial-scale=1">` sehingga browser perangkat mobile merender lebar CSS sesuai ukuran layar asli, bukan memperkecil halaman desktop.

## 3. Breakpoint & Implementasi `public/css/style.css`

| Perangkat | Rentang Lebar Viewport | Media Query | Jumlah Kolom (`.dashboard`) | Gap & Padding Container |
| :--- | :--- | :--- | :---: | :--- |
| **Smartphone** | `< 600px` | Default (tanpa media query) | **1 kolom** (`1fr`) | `gap: 1rem`, `padding-inline: 1rem` |
| **Tablet** | `>= 600px` s.d. `999px` | `@media (min-width: 600px)` | **2 kolom** (`repeat(2, minmax(0, 1fr))`) | `gap: 1.25rem`, `padding-inline: 1.5rem` |
| **Desktop** | `>= 1000px` | `@media (min-width: 1000px)` | **4 kolom** (`repeat(4, minmax(0, 1fr))`) | `gap: 1.5rem`, `padding-inline: 2rem` |

Cuplikan aturan inti pada `public/css/style.css`:

```css
/* Mobile-first: 1 kolom untuk smartphone (< 600px) */
.dashboard {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}

/* Tablet (>= 600px): 2 kolom */
@media (min-width: 600px) {
    .dashboard {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.25rem;
    }
}

/* Desktop (>= 1000px): 4 kolom */
@media (min-width: 1000px) {
    .dashboard {
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.5rem;
    }
}
```

Detail penerapan tambahan di `public/css/style.css`:
- **Design tokens (`:root`)**: Warna latar (`--color-bg`), permukaan kartu (`--color-surface`), teks, border, serta warna aksen atas tiap kartu (`Mahasiswa`, `Dosen`, `Mata Kuliah`, `KRS`) disimpan dalam CSS custom properties agar konsisten dan mudah diubah.
- **Tipografi responsif (`clamp()`)**: Ukuran judul (`h1`) dan angka statistik (`.card p`) menyesuaikan lebar viewport secara halus dengan batas minimum dan maksimum berbasis `rem`, serta memakai `font-variant-numeric: tabular-nums`.
- **Properti logis & viewport dinamis**: Menggunakan `min-block-size: 100dvh`, `inline-size`, `max-inline-size`, `margin-inline`, dan `padding-inline`.
- **Aksesibilitas gerakan**: Mendukung `@media (prefers-reduced-motion: reduce)` untuk menonaktifkan transisi hover bagi pengguna yang memilih pengurangan animasi.

## 4. Penyesuaian Pendukung Pengujian
Agar halaman dashboard dapat langsung dijalankan melalui `php spark serve` dan diuji pada seluruh breakpoint, ditambahkan juga:
- Route `GET /dashboard` → `Dashboard::index` pada `app/Config/Routes.php`.
- Definisi tabel `dosen`, `mata_kuliah`, dan `krs` beserta data contoh pada `database.sql` (melengkapi tabel `mahasiswa` yang sudah ada).

## 5. Screenshot Pengujian Responsif (DevTools F12)
Pengujian dilakukan pada `http://localhost:8080/dashboard` dengan emulasi viewport Chrome DevTools:

### Desktop (`1280px`, `>= 1000px` — 4 Kolom)
![Dashboard Desktop 4 Kolom](docs/screenshot-dashboard-desktop.png)

### Tablet (`768px`, `>= 600px` — 2 Kolom)
![Dashboard Tablet 2 Kolom](docs/screenshot-dashboard-tablet.png)

### Smartphone (`390px`, `< 600px` — 1 Kolom)
![Dashboard Smartphone 1 Kolom](docs/screenshot-dashboard-smartphone.png)
