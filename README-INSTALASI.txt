ELEGANT WEDDING V2 — PANDUAN LARAGON

INSTALASI BARU
1. Ekstrak folder elegant-wedding-v2 ke C:\laragon\www\
2. Buka Laragon lalu klik Start All.
3. Buka http://localhost/phpmyadmin
4. Import file database.sql.
5. Buka http://localhost/elegant-wedding-v2/admin/login.php
6. Karena belum ada akun admin, halaman pertama akan meminta Anda membuat akun admin sendiri.
   Gunakan username pilihan dan password minimal 8 karakter.
7. Login dan buka menu Konten Undangan untuk mengubah nama website, nama mempelai, semua tulisan, jadwal, lokasi, foto, musik, serta informasi rekening.

HALAMAN UNDANGAN
http://localhost/elegant-wedding-v2/

ADMIN
http://localhost/elegant-wedding-v2/admin/login.php

MUSIK
Taruh file MP3 milik Anda di assets/music/wedding.mp3. Musik mulai setelah tamu menekan tombol Buka Undangan karena browser modern tidak mengizinkan autoplay audio sebelum interaksi pengguna.

FOTO
Foto contoh menggunakan URL Unsplash. Untuk mengganti, admin dapat mengubah URL foto di menu Konten Undangan dan menambah/menghapus foto pada menu Galeri Foto. Pastikan URL gambar bisa diakses secara publik. Foto sendiri dapat disimpan di assets/images dan URL relatifnya ditulis, misalnya assets/images/foto-pasangan.jpg.

NAMA TAMU
Menu Daftar Tamu memungkinkan tambah satu per satu, impor CSV, hapus tamu, melihat tautan personal, dan membagikan tautan melalui WhatsApp.
Link personal memakai token acak, contoh: http://localhost/elegant-wedding-v2/?to=TOKEN.

CATATAN
- Project ini memakai PHP 8+ dan MySQL/MariaDB.
- Konfigurasi database default Laragon: root dengan password kosong. Ubah config/database.php jika konfigurasi Anda berbeda.
- Jangan gunakan nama, rekening, tanggal, dan foto contoh untuk acara nyata.
- Sebelum dipublikasikan, gunakan HTTPS, password admin kuat, dan backup database.
- Untuk instalasi di folder berbeda, URL dashboard akan mengikuti nama folder project.


PEMBARUAN TAMPILAN PREMIUM V3.1
Jika Anda sudah memakai V2:
1. Backup folder project terlebih dahulu.
2. Salin seluruh isi folder elegant-wedding-v2 dari ZIP ini ke folder project lama.
3. Pilih Replace/Timpa untuk file yang sama.
4. Jangan hapus atau buat ulang database.
5. Buka halaman utama, lalu tekan Ctrl + F5 untuk memuat CSS terbaru.
6. Pastikan alamat yang dibuka adalah http://localhost/elegant-wedding-v2/ dan bukan folder project lain.

Versi CSS diberi penanda v=3.1.0 agar browser tidak menggunakan file CSS lama dari cache.


PEMBARUAN V3.2 — TYPOGRAFI, NAMA MEMPELAI, DAN MUSIK
- Pada menu Konten Undangan, isi Nama mempelai wanita/pria — tampilan awal untuk sampul pembuka.
- Isi Nama lengkap mempelai wanita/pria — halaman utama untuk hero, navigasi, profil, cerita, dan penutup. Nama lengkap dapat mencantumkan gelar akademik.
- Ukuran tulisan pada halaman publik diperbesar dan dioptimalkan untuk desktop serta ponsel. Tampilan dashboard admin tidak diubah.
- Kolom musik menerima link MP3 langsung, link file Google Drive, atau link YouTube. Untuk Google Drive, atur akses file menjadi “Siapa saja yang memiliki link”.
- Link Google Drive akan dikonversi ke endpoint file download. Pastikan file berupa audio MP3 yang dapat diakses publik.
- Musik hanya mulai setelah pengunjung menekan tombol Buka Undangan atau tombol Musik, mengikuti kebijakan autoplay browser.
- Setelah menimpa file, tekan Ctrl + F5 pada browser. Database tidak perlu diimpor ulang.


PEMBARUAN V3.3 — NAMA MEMPELAI PANJANG
- Header navigasi dan judul hero kini menyesuaikan ukuran huruf berdasarkan panjang gabungan nama mempelai.
- Nama panjang dapat membungkus ke baris berikutnya secara rapi; ukuran huruf mengecil secara proporsional untuk menjaga keseimbangan.
- Area navigasi memiliki ruang tersendiri agar tidak tertutup atau bertabrakan dengan nama pasangan.
- Tampilan desktop dan ponsel memiliki aturan ukuran yang berbeda.
- Database tidak perlu diubah. Timpa file project, lalu tekan Ctrl + F5.


PEMBARUAN V3.4 — HEADER TANPA NAVBAR
- Menu navigasi utama di bagian atas halaman undangan dihapus.
- Header dibuat minimalis, hanya menampilkan nama pasangan dan tombol musik.
- Tautan ajakan pada halaman utama dan tombol RSVP tetap berfungsi.
- Tidak ada perubahan database.


PEMBARUAN V3.5 — HEADER MINIMALIS & VINYL MUSIC PLAYER
- Nama pasangan di header dihilangkan; tidak ada navbar.
- Header hanya menampilkan kontrol musik berbentuk piringan hitam (vinyl).
- Piringan berputar saat musik aktif dan berhenti saat musik dijeda.
- Kontrol tetap menggunakan tombol musik yang sama sehingga dukungan MP3, Google Drive, dan YouTube tetap dipertahankan.
- Tidak ada perubahan database.


PEMBARUAN V3.6 — PENYESUAIAN NAMA DI BAGIAN MEMPELAI & OUR STORY
- Ukuran nama masing-masing mempelai di bagian profil otomatis mengecil dan membungkus dengan rapi jika nama panjang.
- Area nama dibuat memiliki tinggi minimum yang konsisten sehingga kedua kartu mempelai tetap sejajar.
- Bingkai foto kedua mempelai menggunakan ukuran dan rasio yang sama, tidak dipengaruhi panjang nama.
- Bagian OUR STORY: nama pasangan pada signature otomatis mengecil dan membungkus agar tidak melebar keluar kolom.
- Layout bagian mempelai dan OUR STORY disesuaikan untuk layar desktop, tablet, dan ponsel.
- Tidak ada perubahan database.


PEMBARUAN V3.7 — TIPOGRAFI, DAFTAR TAMU & WHATSAPP
- Tipografi halaman undangan publik sedikit diperkecil agar tampilan lebih seimbang.
- Ukuran tulisan admin panel sedikit diperbesar agar lebih mudah dibaca.
- Menu Daftar Tamu kini memiliki tombol "Hapus semua daftar tamu" dengan konfirmasi. Riwayat RSVP tetap disimpan; relasi guest_id pada RSVP menjadi NULL sesuai aturan database.
- Tombol "Kirim semua ke WhatsApp" membuat antrean chat personal berdasarkan tautan undangan masing-masing tamu.
- Karena WhatsApp tidak mengizinkan website biasa mengirim pesan massal secara otomatis, admin tetap perlu membuka chat berikutnya dan menekan tombol Kirim di WhatsApp. Antrean membantu menyiapkan pesan dan membuka chat tanpa mencari tamu satu per satu.
- Tidak ada perubahan database.
