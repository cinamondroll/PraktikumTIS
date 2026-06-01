# Todo API - Sistem Manajemen Mahasiswa & Autentikasi JWT

Repositori ini berisi proyek praktikum Tugas Ilmu Komputer (TIS) untuk mata kuliah Praktikum yang mengimplementasikan **RESTful API**, **API Gateway**, **Autentikasi JWT (JSON Web Token)**, serta **API Versioning (v1 & v2)** menggunakan framework Laravel.

##  Fitur Utama
- **Autentikasi JWT:** Login, Registrasi, dan Proteksi Rute menggunakan JWT.
- **API Versioning:** - `v1`: Menampilkan data mentah dari database secara langsung.
  - `v2`: Menggunakan *Data Mapping* (Eloquent ORM) untuk format respons yang lebih ringkas (menampilkan status aktif dan jumlah matakuliah secara dinamis).
- **API Gateway Protection:** Pengamanan endpoint `/api/v1/gateway/students` menggunakan middleware JWT dan *Role-Based Access Control* (RBAC).
- **Dokumentasi Swagger UI:** Integrasi otomatis OpenAPI menggunakan package `L5-Swagger`.

---

## 🛠️ Persyaratan Sistem
- PHP >= 8.1
- Composer
- MySQL / MariaDB (XAMPP / Laragon)