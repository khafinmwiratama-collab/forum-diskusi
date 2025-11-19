# Web Forum Diskusi Pemrograman

Aplikasi forum diskusi web dinamis dengan fitur posting pertanyaan, komentar, dan peran pengguna (Admin/User).

## Fitur Utama

### 1. Halaman Login/Autentikasi

-   Form login dengan validasi email dan password
-   Form registrasi pengguna baru
-   Fitur logout
-   Session management

### 2. Halaman Daftar (Register)

-   Form pendaftaran dengan validasi field
-   Validasi password confirmation
-   Auto-login setelah registrasi

### 3. Halaman Beranda (Thread List)

-   Daftar semua thread yang dipublikasikan
-   Pagination
-   Akses untuk membaca thread tanpa login
-   Link ke halaman detail thread

### 4. Halaman Detail Thread

-   Menampilkan isi thread lengkap
-   List komentar dengan penulis dan waktu
-   Form komentar (hanya untuk user yang login)
-   Fitur hapus thread/komentar (penulis atau admin)

### 5. Halaman Admin (Tools untuk Menghapus)

-   Dashboard admin dengan statistik
-   Manage Threads - lihat dan hapus thread apapun
-   Manage Comments - lihat dan hapus komentar apapun
-   Manage Users - ubah role pengguna
-   Hanya accessible untuk admin

## Keamanan yang Diimplementasikan

### 1. CSRF Protection

-   Laravel secara otomatis melindungi dengan CSRF token di setiap form
-   Token di-verifikasi di middleware

### 2. XSS Prevention

-   Menggunakan Blade template yang auto-escape output dengan `{{ }}`
-   Menggunakan `{!! nl2br(e()) !!}` untuk escaped output dengan line breaks
-   Semua user input di-sanitize

### 3. Authentication & Authorization

-   Middleware `auth` untuk melindungi routes yang memerlukan login
-   Middleware `admin` untuk melindungi admin panel
-   Cek owner sebelum delete thread/comment

### 4. Validasi Server-Side

-   Semua input di-validasi di server
-   Validasi email format
-   Validasi password strength
-   Validasi required fields
-   Error messages ditampilkan ke user

## Struktur Database

### Users Table

```
- id
- name
- email (unique)
- password (hashed)
- role (user/admin)
- timestamps
```

### Threads Table

```
- id
- title
- content
- author_id (foreign key ke users)
- timestamps
```

### Comments Table

```
- id
- content
- author_id (foreign key ke users)
- thread_id (foreign key ke threads)
- timestamps
```

## Instalasi & Setup

### 1. Install Dependencies

```bash
cd c:\xampp\htdocs\Forum_Sem2\laravel
composer install
npm install
```

### 2. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Configuration

Edit `.env` dengan database credentials Anda:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=forum_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan Migrations

```bash
php artisan migrate
```

### 5. (Optional) Seed Database

```bash
php artisan db:seed
```

### 6. Run Development Server

```bash
php artisan serve
```

### 7. Build Frontend (if using Vite)

```bash
npm run dev
```

## URL Routes

| Route                    | Method   | Auth  | Description        |
| ------------------------ | -------- | ----- | ------------------ |
| `/`                      | GET      | No    | Homepage           |
| `/login`                 | GET/POST | No    | Login form         |
| `/register`              | GET/POST | No    | Register form      |
| `/logout`                | POST     | Yes   | Logout             |
| `/threads`               | GET      | No    | List semua threads |
| `/threads/create`        | GET      | Yes   | Form create thread |
| `/threads`               | POST     | Yes   | Store thread       |
| `/threads/{id}`          | GET      | No    | Detail thread      |
| `/threads/{id}`          | DELETE   | Yes   | Delete thread      |
| `/threads/{id}/comments` | POST     | Yes   | Store comment      |
| `/comments/{id}`         | DELETE   | Yes   | Delete comment     |
| `/admin`                 | GET      | Admin | Admin dashboard    |
| `/admin/threads`         | GET      | Admin | Manage threads     |
| `/admin/comments`        | GET      | Admin | Manage comments    |
| `/admin/users`           | GET      | Admin | Manage users       |

## Testing

Untuk testing forum:

1. **Registrasi user baru** di `/register`
2. **Login** dengan email dan password
3. **Create thread** di `/threads/create`
4. **Comment** di halaman detail thread
5. **Admin login** (set role = admin di database)
6. **Akses admin panel** di `/admin`

## Notes

-   Database sudah auto-increment untuk ID
-   Timestamps otomatis di-update oleh Laravel
-   Password di-hash menggunakan bcrypt
-   Semua form memiliki CSRF protection
-   Admin memiliki akses penuh untuk delete content
-   User hanya bisa delete konten mereka sendiri
