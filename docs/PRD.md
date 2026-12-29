# PRD Portal Institusi POLITEKNIK NEGERI BANJARMASIN

## 1. Latar belakang dan tujuan
    Website resmi Politeknik sebagai pusat informasi publik bagi calon mahasiswa, mahasiswa, dan masyarakat.   Website ini dikelola oleh admin untuk menyediakan informasi **mitra industri dan lowongan magang** untuk membantu mahasiswa mencari tempat praktik kerja.

## 2. Pengguna
- **Pengunjung (Publik):** Calon mahasiswa, mahasiswa, orang tua, dan mitra industri yang melihat informasi kampus serta daftar lowongan magang.
- **Editor:** Staf yang bertugas mengelola berita dan pengumuman saja.
- **Admin:** Pengelola utama yang dapat mengatur seluruh konten website, mitra industri, lowongan magang, dan akun pengguna.

## 3. Fitur publik (Bisa diakses tanpa login)
- **Beranda:** Menampilkan hero slider (gambar utama), sambutan direktur/pimpinan, berita terbaru, pengumuman, testimoni, dan ringkasan mitra industri.
- **Profil:** Halaman visi dan misi kampus.
- **Program Studi:** Daftar jurusan/program studi yang ada di Politeknik.
- **Fasilitas:** Daftar fasilitas kampus (laboratorium, perpustakaan, dll).
- **Berita & Pengumuman:** Daftar berita, pencarian berita, dan halaman detail berita.
- **Mitra Industri & Lowongan Magang (Modul Khusus):** Daftar perusahaan mitra yang bekerja sama, serta daftar lowongan magang lengkap dengan informasi posisi, syarat singkat, dan batas waktu pendaftaran.
- **Footer:** Tautan cepat menuju sistem informasi kampus.

## 4. FFitur admin & editor (Wajib login)
- Login dan logout (tanpa fitur daftar akun baru untuk umum).
- Dashboard ringkasan data.
- CRUD (Tambah, Lihat, Edit, Hapus) konten dasar: hero slider, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, tautan footer, dan akun pengguna.
- CRUD **Modul Khusus**: mengelola data **mitra industri (`partners`)** dan **lowongan magang (`internships`)**.

## 5. Hak akses
- **Admin:** Bisa mengakses dan mengelola semua menu (termasuk manajemen pengguna, mitra industri, dan lowongan magang).
- **Editor:** Hanya bisa mengelola berita dan pengumuman. Jika editor mencoba membuka halaman manajemen pengguna, sistem wajib menolak dengan pesan **403 (Forbidden)**.

## 6. Data (Tabel Database)
- **Tabel utama & konten:** `users`, `posts` (berita & pengumuman), `pages` (sambutan & visi-misi), `study_programs`, `facilities`, `hero_slides`, `testimonials`, `site_links`
- **Tabel modul khusus:**
  - `partners` (nama perusahaan, bidang, logo, deskripsi, tautan website)
  - `internships` (judul posisi magang, relasi ke `partners`, lokasi, deskripsi, syarat, batas waktu pendaftaran, status buka/tutup)

## 7. Kebutuhan non-fungsional
- Tampilan responsif (rapi di layar HP 360 px dan laptop 1366 px).
- Validasi data di server (menggunakan Form Request Laravel).
- Keamanan dasar: perlindungan CSRF, password di-hash, dan pembatasan percobaan login.
- Terdapat paginasi (pembagian halaman) dan slug unik pada URL berita/konten publik.

## 8. Teknologi
- Laravel 13, Blade, Tailwind CSS, Alpine.js, dan MySQL (untuk lokal).
- Kode harus kompatibel dengan PostgreSQL (Supabase) untuk versi online: wajib memakai Eloquent dan menghindari query SQL khusus MySQL.

## 9. Di luar lingkup (Tidak dibuat)
- Pendaftaran mahasiswa baru (PMB) online.
- Sistem informasi akademik (SIAKAD) / nilai / absensi.
- Sistem pembayaran UKT.
- Fitur mahasiswa melamar/mengunggah CV langsung di website (lowongan magang cukup menampilkan informasi dan kontak/tautan melamar).

## 10. Kriteria selesai (Cara menguji)
- Berita, program studi, dan konten lain yang disimpan admin langsung tampil di halaman publik.
- Data **mitra industri** dan **lowongan magang** yang ditambah admin muncul di halaman publik dan bisa diedit/dihapus.
- Akun **editor** berhasil ditolak (**403**) saat mencoba membuka halaman manajemen pengguna.
- Minimal ada 5 *feature test* otomatis yang lulus saat dijalankan `php artisan test`.
- Tampilan halaman publik rapi saat dibuka pada lebar layar 360 px dan 1366 px.