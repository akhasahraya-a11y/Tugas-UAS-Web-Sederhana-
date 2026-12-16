Panduan Penggunan Web Sistem Manajemen Barbershop Berbasis Web Menggunakan PHP Native dan MySQL


A. Admin
1. Buka alamat web, isi email dan password admin, lalu klik Masuk untuk membuka Dashboard.
2. Didashboard lihat ada 4 kotak informasi (Menunggu Konfirmasi, Booking Hari Ini, Antrean Akrif, Barber Aktif). Klik tautan di bawah kotak informasi untuk membuka halaman yang terkait.
3. Buka menu Data Barber klik Tambah, isi nama, nomor HP, dan status jika ingin menambahkann barber. Atur jam kerja tiap hari di tabel Jadwal Kerja pada saat menambahkan barber lalu klik Simpan untuk menambahkan data barber baru. Gunakan Edit untuk mengubah data atau ubah status menjadi Nonaktif bila barber berhenti.
4. Buka menu Data Layanan klik Tambah, isi nama, deskripsi, harga, durasi (menit), dan status jika ingin menambahkan suatu layanaan lalu klik Simpan untuk menambahkan data layanan baru. Gunakan Edit untuk mengubah data layanannya.
5. Buka menu Data Booking lalu klik Setujui atau Tolak pada booking yang berstatus Menungga Konfirmasi. Booking yang disetujui otomatis menjadi nomor antrian yang urut menurut jam datang dan data booking sebelum disetujui dan tolak atau menunggu konfirmasi akan menampilkan data booking sesuai jam pemesanannya (ditampilkan dengan ASC) .
6. Pada hari kunjungan buka Data Antrian. Klik Panggil saat pelanggan tiba atau sudah masuk jam untuk dilayani, Selesal setelah dilayani, atau Batal bila pelanggan tidak datang atau ada kondisi urgent.
7. Klik ikon profil di kanan atas, lalu Logout untuk keluar .


B. User
1. Dihalaman login, klik Mendaftar baru jika belum memiliki akun website. Isi nama, nomor HP (angka, maksimal 15 digit), email, dan password (minimal 6 karakter), lalu klik Register.
2. Login dengan email dan password tadi, lalu klik Masuk untuk membuka Dashboard.
3. Buka menu Jadwal Barber untuk melihat Jam kerja tiap barber dan hari liburnya.
4. Buka menu Antrian untuk melihat antrian hari ini supaya tahu ramai atau sepi sebelum berangkat atau sebelum melakukan booking.
5. Buka menu Booking klik Tambah Booking pillh layanan, barber, tanggal, dan jam mulal, lalu klik Booking. Bila muncul pesan merah (barber libur, Jam bentrok, atau di luar jam kerja) ganti pilihannya.
6. Pantau status di menu Booking masih Menunggu Konfirmasi atau Dikonfirmasi (nomor antrian muncul di kolom No Antrian) atau Ditolak (buat booking baru di jam lain).
7. Setelah selesal, klik ikon profil di kanan atas, lalu Logout jika ingin keluar.
