<div align="center">
  <img src="public/Logo_Full.png" alt="ArahKuliah Logo Full" width="150" />
  <br />
  <img src="public/Logo_kata.png" alt="ArahKuliah" height="72" />

  <br /><br />

  <!-- Badges Visual -->
  <p>
    <img src="https://img.shields.io/badge/PHP-8.3+-1E3A8A?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+" />
    <img src="https://img.shields.io/badge/Laravel-13-2563EB?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13" />
    <img src="https://img.shields.io/badge/Node.js-18+-1D4ED8?style=for-the-badge&logo=node.js&logoColor=white" alt="Node.js 18+" />
    <img src="https://img.shields.io/badge/SQLite-default-0284C7?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite" />
    <img src="https://img.shields.io/badge/Tailwind_CSS-v4-0EA5E9?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4" />
    <img src="https://img.shields.io/badge/Vite-8-3B82F6?style=for-the-badge&logo=vite&logoColor=white" alt="Vite 8" />
    <img src="https://img.shields.io/badge/Groq_API-openai%2Fgpt--oss--120b-0F172A?style=for-the-badge&logo=openai&logoColor=white" alt="Groq API" />
  </p>

  <br />

  <table>
    <tr>
      <td align="center" width="760">
        <br />
        ArahKuliah adalah aplikasi web konsultasi akademik berbasis Laravel 13 yang membantu mahasiswa memahami materi perkuliahan melalui tanya-jawab langsung dengan AI. Mahasiswa dapat memilih mata kuliah, mengajukan pertanyaan, dan menerima jawaban kontekstual secara real-time yang dihasilkan oleh Groq AI berdasarkan materi yang telah diunggah admin. Seluruh riwayat konsultasi tersimpan dan dapat diberi rating, sementara admin dapat mengelola mata kuliah, materi, pengguna, serta memantau log konsultasi melalui panel terpisah.
        <br /><br />
      </td>
    </tr>
  </table>
</div>

<br />

<p align="center">
  <img src="public/Logo_icon.png" alt="Divider" width="32" />
</p>

## Spesifikasi

<div align="center">

| Komponen | Versi / Keterangan |
| :---: | :---: |
| **PHP** | `8.3 atau lebih baru` |
| **Laravel** | `13` |
| **Node.js** | `18 atau lebih baru` |
| **Database** | `SQLite (default)` |
| **CSS Framework** | `Tailwind CSS v4` |
| **Build Tool** | `Vite 8` |
| **AI Service** | Groq API (`openai/gpt-oss-120b`) |

</div>

<br />

<p align="center">
  <img src="public/Logo_icon.png" alt="Divider" width="32" />
</p>

## Cara Menjalankan

<table>
  <tr>
    <td width="50%" valign="top">

**1. Install dependensi**

```bash
composer install
npm install
```

**2. Siapkan environment**

```bash
cp .env.example .env
php artisan key:generate
```

**3. Isi konfigurasi di `.env`**

```env
GROQ_API_KEY=your_groq_api_key
GROQ_MODEL=openai/gpt-oss-120b
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=password_anda
```

</td>
    <td width="50%" valign="top">

**4. Jalankan migrasi dan seeder**

```bash
php artisan migrate --seed
```

**5. Build aset frontend**

```bash
npm run build
```

**6. Jalankan server**

```bash
php artisan serve
```

<div align="center">
  <br />
  Buka <a href="http://localhost:8000"><code>http://localhost:8000</code></a>.
</div>

</td>
  </tr>
</table>

> **Catatan:** Jika CSS tidak tampil setelah pernah menjalankan `npm run dev`, hapus file `public/hot` lalu muat ulang halaman.

<br />

<p align="center">
  <img src="public/Logo_icon.png" alt="Divider" width="32" />
</p>

## Cara Menambah Admin

> Akun admin pertama dibuat otomatis saat `php artisan migrate --seed` dijalankan, menggunakan nilai `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`.

Untuk menambah admin berikutnya, login sebagai admin lalu buka **Pengguna → ubah role** akun yang diinginkan menjadi `admin`.

Atau jalankan seeder ulang setelah mengubah nilai di `.env`:

```bash
php artisan db:seed
```

<br />

<div align="center">
  <img src="public/Logo_icon.png" alt="ArahKuliah Icon" width="28" />
</div>