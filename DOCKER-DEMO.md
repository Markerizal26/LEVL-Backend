# Menjalankan demo LEVL dengan Docker

Frontend, backend, PostgreSQL, dan Redis berjalan sebagai container. Database demo dibuat dan diisi otomatis saat backend pertama kali dinyalakan. Data tetap tersimpan di Docker volume meski container dihentikan.

## Syarat

- Docker Desktop sudah terpasang dan sedang berjalan.
- Folder backend dan frontend berada dalam satu folder induk dengan nama berikut:

```text
Coding/
├── LEVL-Backend/
└── levl-frontend/
```

## Jalankan

Dari folder `LEVL-Backend`, jalankan:

```bash
docker compose -f compose.yaml up --build
```

Build pertama kali memerlukan koneksi internet untuk mengunduh image dan dependency. Setelah build selesai, demo dapat berjalan tanpa internet.

- Website: http://localhost:3000
- API: http://localhost:8000

Seeder menyediakan akun demo berikut (password sama untuk semua: `password`):

| Peran | Email | Username |
| --- | --- | --- |
| Superadmin | `superadmin.demo@demo.levl.id` | `superadmin_demo` |
| Admin | `admin.demo@demo.levl.id` | `admin_demo` |
| Instruktur | `instructor.demo@demo.levl.id` | `instructor_demo` |
| Siswa | `student.demo@demo.levl.id` | `student_demo` |

Akun instruktur `instructor_demo` sudah ditugaskan ke skema showcase berisi unit, lesson, tugas, kuis, siswa terdaftar, submission, dan contoh saran nilai berbantuan AI. Contoh saran tersimpan di database agar alur penilaian dapat diperlihatkan tanpa koneksi internet. Membuat saran AI baru memerlukan koneksi internet dan OpenAI API key; set `OPENAI_API_KEY` di environment sebelum menjalankan Compose.

Untuk menghentikan demo, tekan `Ctrl+C`, lalu jalankan `docker compose -f compose.yaml down`. Data database tetap ada. Jalankan kembali perintah `up` untuk melanjutkan.

Untuk menghapus database dan seluruh data demo, jalankan:

```bash
docker compose -f compose.yaml down -v
```

Fitur penilaian esai yang memanggil OpenAI memerlukan API key dan koneksi internet. Fitur lain yang hanya memakai API lokal bisa digunakan tanpa internet setelah image dan dependency selesai dibangun.
