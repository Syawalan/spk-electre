# 📊 Aplikasi Sistem Pendukung Keputusan (SPK) Metode ELECTRE Berbasis Web

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-blue.svg?style=for-the-badge)

Aplikasi Sistem Pendukung Keputusan (SPK) berbasis web yang mengimplementasikan algoritma **ELECTRE** (*Elimination Et Choix Traduisant la Realité*). Aplikasi ini dirancang untuk menyelesaikan permasalahan evaluasi multi-kriteria melalui eliminasi dan penentuan hubungan *outranking* antar alternatif berdasarkan pembobotan kriteria, penilaian kuesioner, serta pembentukan matriks *concordance* dan *discordance*.

---

## 🚀 Fitur Utama

- **Autentikasi & Multi-Role:** Manajemen hak akses terpisah untuk **Admin** (pengelola sistem) dan **User** (penilai/pengisi kuesioner).
- **Manajemen Kuesioner SPK:** Pengelolaan Kuesioner berdasarkan tujuan keputusan (`purpose`).
- **Manajemen Kriteria & Pembobotan:** Pengaturan kriteria keputusan, pembobotan kriteria (`weight`), dan tipe kriteria (`benefit` / `cost`).
- **Manajemen Alternatif:** Pengelolaan data kandidat/objek keputusan beserta deskripsinya.
- **Pengisian Skor / Kuesioner:** Antarmuka penilaian interaktif untuk memasukkan skor pasangan kriteria dan alternatif.
- **Engine Kalkulasi ELECTRE Otomatis:** Pemrosesan kalkulasi terisolasi pada `ElectreService.php`.
- **Laporan & Matriks Hasil Perhitungan:** Menampilkan matriks keputusan, matriks ternormalisasi terbobot, Himpunan & Matriks *Concordance/Discordance*, Nilai *Threshold*, Matriks Dominan, hingga *Aggregate Outranking Matrix* dan Pemeringkatan Akhir.

---

## 📐 Tahapan Algoritma ELECTRE dalam Aplikasi

Proses kalkulasi matematis pada `App\Services\ElectreService` mengikuti 6 langkah standar ELECTRE:

1. **Normalisasi Matriks Keputusan ($R$):**
   $$r_{ij} = \frac{x_{ij}}{\sqrt{\sum_{k=1}^{m} x_{kj}^2}}$$
2. **Pembobotan Matriks Ternormalisasi ($V$):**
   $$v_{ij} = w_j \cdot r_{ij}$$
3. **Penentuan Himpunan Concordance ($C_{kl}$) & Discordance ($D_{kl}$):**
   - $C_{kl} = \{j \mid v_{kj} \ge v_{lj}\}$
   - $D_{kl} = \{j \mid v_{kj} < v_{lj}\}$
4. **Pembentukan Matriks Concordance ($C$) & Discordance ($D$):**
   - Nilai elemen $c_{kl} = \sum_{j \in C_{kl}} w_j$
   - Nilai elemen $d_{kl} = \frac{\max_{j \in D_{kl}} \vert{}v_{kj} - v_{lj}\vert{}}{\max_j \vert{}v_{kj} - v_{lj}\vert{}}$
5. **Hitung Threshold Concordance ($\underline{c}$) & Discordance ($\underline{d}$):**
   Menghitung rata-rata elemen matriks $C$ dan $D$.
6. **Matriks Dominan Concordance ($F$), Discordance ($G$), & Outranking Matrix ($E$):**
   Membentuk matriks biner ($1$ atau $0$) untuk menentukan rantai dominasi ($e_{kl} = f_{kl} \cdot g_{kl}$) dan menghasilkan urutan peringkat akhir.

---

## 🗄️ Skema Database Relasional

Aplikasi menggunakan struktur tabel relasional berikut:

```text
users (id, name, email, password, role)
  │
  ├──► questionnaires (id, user_id, purpose)
         │
         ├──► criteria (id, questionnaire_id, name, type, weight, created_by)
         │
         ├──► alternatives (id, questionnaire_id, name, description, created_by)
         │
         ├──► questionnaires_answers (id, questionnaire_id, criterion_id, alternative_id, score)
         │
         └──► electre_results (id, questionnaire_id, concordance_matrix, discordance_matrix, outranking_matrix, final_ranking)

🛠️ Tech Stack & Arsitektur
Framework Backend: Laravel 10.x (PHP 8.1+)

Database: MySQL / PostgreSQL

Architecture Pattern: MVC + Service Layer (App\Services\ElectreService)

Frontend & Styling: Blade Templating, Tailwind CSS

Asset Bundler: Vite

📂 Struktur Proyek Utama
spk-electre/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── AuthController.php
│   │   │   ├── DecisionController.php   # Controller eksekusi SPK
│   │   │   └── UserController.php
│   │   └── Middleware/
│   │       ├── IsAdmin.php
│   │       └── IsUser.php
│   ├── Models/
│   │   ├── Alternative.php
│   │   ├── Criterion.php
│   │   ├── ElectreResult.php
│   │   ├── Questionnaire.php
│   │   └── QuestionnaireAnswer.php
│   └── Services/
│       └── ElectreService.php           # Logic matematis metode ELECTRE
├── database/
│   ├── migrations/                      # Skema tabel database
│   └── seeders/                         # Seeder User, Kuesioner, Kriteria, & Alternatif
├── resources/
│   └── views/                           # Tampilan antarmuka web
└── routes/
    └── web.php                          # Rute navigasi aplikasi

⚙️ Panduan Instalasi & Penggunaan
1. Clone Repository
git clone [https://github.com/Syawalan/spk-electre.git](https://github.com/Syawalan/spk-electre.git)
cd spk-electre

2. Install Dependensi PHP
composer install

3. Konfigurasi Environment (.env)
Salin file .env.example menjadi .env:
cp .env.example .env

Buka file .env dan atur koneksi database Anda:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_electre
DB_USERNAME=root
DB_PASSWORD=

4. Generate Application Key
php artisan key:generate

5. Run Migration & Seeder Database
Jalankan migrasi tabel beserta seeder data awal:
php artisan migrate:fresh --seed

6. Jalankan Server Lokal
Buka terminal, lalu jalankan server Laravel:
php artisan serve
Buka browser dan akses aplikasi di: http://127.0.0.1:8000

🔑 Kredensial Akun Default (Seeder)
RoleEmailPasswordHak AksesAdminadmin@gmail.compasswordKelola Kuesioner, Kriteria, Alternatif, User, & Hitung SPKUseruser@gmail.compasswordMengisi Penilaian Kuesioner & Melihat Hasil ELECTRE

👤 Penulis / Pengembang
Syawalan Finanda

Full-Stack Web Developer

GitHub: @Syawalan

LinkedIn: Syawalan Finanda

Email: syawalanf@gmail.com