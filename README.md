# Sistem Manajemen Barbershop Berbasis Web

Web untuk membantu pelanggan melihat antrian dan jadwal barber sebelum datang, serta memesan layanan (booking) secara online. Admin menyetujui booking, mengelola barber dan layanan, dan melayani antrean harian.

## Fitur
- **Pengguna:** daftar akun, lihat jadwal barber, lihat antrian hari ini, buat booking, pantau status booking dan nomor antrean.
- **Admin:** kelola barber beserta jam kerja, kelola layanan, setujui atau tolak booking, kelola antrian (Panggil, Selesai, Batal).

## Teknologi
PHP native, MySQL (PDO), AdminLTE 4, Bootstrap 5.

## Demo
https://barbershop22.unaux.com

## Cara menjalankan di komputer (XAMPP)
1. Buat database kosong bernama `barbershop` di phpMyAdmin.
2. Impor `barbershop.sql` (hanya struktur tabel, tanpa data).
3. Sesuaikan koneksi database di `config.php`.
4. Buka `http://localhost/barbershop`.

## Panduan Penggunaan
## A. Admin

1. Buka alamat web, isi email dan password admin, lalu klik **Masuk** untuk membuka Dashboard.
2. Di Dashboard terdapat 4 kotak informasi (Menunggu Konfirmasi, Booking Hari Ini, Antrean Aktif, Barber Aktif). Klik tautan di bawah kotak untuk membuka halaman terkait.
3. Buka menu **Data Barber**, klik **Tambah**, lalu isi nama, nomor HP, dan status. Atur jam kerja tiap hari di tabel **Jadwal Kerja**, lalu klik **Simpan**. Gunakan **Edit** untuk mengubah data, atau ubah status menjadi Nonaktif bila barber berhenti.
4. Buka menu **Data Layanan**, klik **Tambah**, lalu isi nama, deskripsi, harga, durasi (menit), dan status, kemudian klik **Simpan**. Gunakan **Edit** untuk mengubah data layanan.
5. Buka menu **Data Booking**. Booking yang masih berstatus Menunggu Konfirmasi tampil paling atas, diurutkan menurut waktu pemesanan (yang paling awal di atas). Klik **Setujui** atau **Tolak**. Booking yang disetujui otomatis menjadi nomor antrean yang berurutan menurut jam kedatangan.
6. Pada hari kunjungan, buka **Data Antrian**. Klik **Panggil** saat pelanggan tiba atau sudah waktunya dilayani, **Selesai** setelah dilayani, atau **Batal** bila pelanggan tidak datang atau ada kondisi mendesak.
7. Klik ikon profil di kanan atas, lalu **Logout** untuk keluar.

## B. Pengguna

1. Di halaman login, klik **Mendaftar baru** jika belum memiliki akun. Isi nama, nomor HP (angka, maksimal 15 digit), email, dan password (minimal 6 karakter), lalu klik **Register**.
2. Login dengan email dan password tadi, lalu klik **Masuk** untuk membuka Dashboard.
3. Buka menu **Jadwal Barber** untuk melihat jam kerja tiap barber dan hari liburnya.
4. Buka menu **Antrian** untuk melihat antrean hari ini, supaya tahu ramai atau sepi sebelum berangkat atau sebelum memesan.
5. Buka menu **Booking**, klik **Tambah Booking**, pilih layanan, barber, tanggal, dan jam mulai, lalu klik **Booking**. Bila muncul pesan merah (barber libur, jam bertabrakan, atau di luar jam kerja), ganti pilihannya.
6. Pantau status di menu **Booking**: Menunggu Konfirmasi, Dikonfirmasi (nomor antrean muncul di kolom No Antrian), atau Ditolak (buat booking baru di jam lain).
7. Setelah selesai, klik ikon profil di kanan atas, lalu **Logout** untuk keluar.

## Pembuat
Sultan Akasah Raya
