Tahap 1: Migration, Model, Relasi, Factory, dan Seeder

Baca AGENTS.md, docs/PRD.md, dan struktur proyek yang sudah ada.
Tugas: kerjakan Praktikum 9 Tahap 1 untuk portal Politeknik (Project 2), termasuk modul mitra industri (partners) dan lowongan magang (internships).
• Buat migration, model Eloquent, relasi, factory, dan seeder sesuai docs/PRD.md (mencakup tabel dasar portal serta tabel modul khusus partners dan internships, minimal 4 tabel utama selain users).
• Ambil akun admin awal dari ADMIN_EMAIL dan ADMIN_PASSWORD di .env (serta siapkan akun editor sesuai aturan PRD).
• Pastikan migration, seeder, dan query portabel untuk MySQL dan PostgreSQL (pakai Eloquent, hindari raw SQL atau fungsi/tipe khusus MySQL).
• Jangan menulis kredensial di kode.

Tampilkan rencana dulu sebelum mengubah kode. Setelah disetujui, kerjakan, jalankan migrate dan seeder, lalu laporkan daftar berkas yang dibuat atau diubah.



Tahap 2: Autentikasi, Role (admin & editor), Middleware, dan Policy

Baca AGENTS.md dan docs/PRD.md.
Tugas: kerjakan Praktikum 9 Tahap 2 untuk portal Politeknik (Project 2).
• Buat fitur login dan logout tanpa registrasi publik, serta batasi percobaan login.
• Terapkan dua role sesuai PRD: admin (semua modul) dan editor (hanya modul/konten yang ditentukan di PRD) menggunakan middleware dan Policy.
• Tambahkan feature test, termasuk pengujian yang membuktikan editor mendapat status 403 saat mengakses manajemen pengguna.

Tampilkan rencana dulu sebelum mengubah kode. Setelah disetujui, kerjakan, jalankan php artisan test, lalu laporkan daftar berkas yang dibuat atau diubah.



Tahap 3: CRUD Admin, Validasi, Storage Gambar, dan Koneksi Data Publik

Baca AGENTS.md, docs/PRD.md, dan folder design/.
Tugas: kerjakan Praktikum 9 Tahap 3 untuk portal Politeknik (Project 2), termasuk CRUD admin untuk mitra industri (partners) dan lowongan magang (internships).
• Buat CRUD admin untuk semua modul sesuai PRD dan desain, lengkap dengan Form Request (validasi di server), paginasi, slug unik, dan pencarian memakai whereLike.
• Tangani unggahan gambar melalui Storage dengan disk dari konfigurasi (bukan path tetap).
• Ganti data contoh statis di halaman publik (termasuk beranda, berita, partners, dan internships) agar membaca data dari database, serta pastikan tampilan rapi di lebar 360 px dan 1366 px.
• Tambah/perbarui feature test (minimal total 5 feature test pada proyek) dan pastikan tidak ada kredensial atau rahasia di kode.

Tampilkan rencana dulu sebelum mengubah kode. Setelah disetujui, kerjakan, jalankan php artisan migrate:fresh --seed, php artisan storage:link, npm run build, dan php artisan test, lalu laporkan daftar berkas yang dibuat atau diubah.