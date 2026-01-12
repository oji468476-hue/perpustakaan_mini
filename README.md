# 📚 Perpustakaan Mini (Laravel)

Aplikasi **Perpustakaan Mini** berbasis web menggunakan **Laravel**, dengan fitur peminjaman buku, manajemen buku oleh admin, serta kontrol akses user & admin.

---

## 👤 Akun Dummy

### 🔑 Admin

- Email : **[admin@gmail.com](mailto\:admin@gmail.com)**
- Password : **admin123**
- Role : **admin**

### 🙋 User

- Email : **[user@gmail.com](mailto\:user@gmail.com)**
- Password : **user1234**
- Role : **user**

> Akun ini digunakan untuk kebutuhan demo, testing, dan penilaian.

---

## ✨ Fitur Utama

### User

- Login & logout
- Melihat daftar buku
- Meminjam buku
- Batas maksimal **3 buku aktif**
- Cek status peminjaman
- Denda otomatis jika terlambat

### Admin

- Dashboard admin
- CRUD data buku
- Melihat semua transaksi peminjaman
- Filter peminjaman (status, kategori, judul)
- Tandai buku dikembalikan
- Hitung denda keterlambatan

---

## 🛠 Teknologi

- Laravel 10+
- PHP 8+
- MySQL
- Bootstrap 5
- Blade Template

---

## 🗄 Struktur Database

### users

- id
- name
- email
- password
- role (admin / user)

### books

- id
- title
- author
- year
- category
- stock

### borrows

- id
- user\_id
- book\_id
- borrow\_date
- return\_deadline
- status (BORROWED / RETURNED)

---

## ⚙️ Cara Instalasi

```bash
git clone https://github.com/username/perpustakaan-mini.git
cd perpustakaan-mini
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka di browser:

```
http://perpustakaan_mini.test
```

---

## 🧪 Testing Manual

1. Login sebagai **admin**
2. Tambah data buku
3. Logout
4. Login sebagai **user**
5. Pinjam buku
6. Cek dashboard admin
7. Tandai buku dikembalikan

---

## ⚠️ Catatan Penting

- Jangan buka aplikasi tanpa login (middleware auth)
- Gunakan `php artisan serve`
- Jika 419 Page Expired → refresh halaman & login ulang

---

## 👨‍🎓 Identitas

- Nama  : moh fahrur rozi , ach bayu fitryan
- NIM   : 2402310125 ,2402310133
- Prodi : informatika
- Matkul: Pemrograman Web

---

📌 Proyek ini dibuat untuk keperluan \*\*tugas akhir / UAS \*\*.

