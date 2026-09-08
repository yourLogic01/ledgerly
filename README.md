# Ledgerly

Aplikasi pencatatan **Chart of Account** dan **Laporan Profit/Loss**. Backend Laravel sebagai REST API murni, frontend Nuxt terpisah.

---

## Daftar isi

- [Stack](#stack)
- [Prasyarat](#prasyarat)
- [Menjalankan project](#menjalankan-project)
- [Akun demo](#akun-demo)
- [Dokumentasi API](#dokumentasi-api)
- [Data contoh](#data-contoh)
- [Skema database](#skema-database)
- [Struktur project](#struktur-project)
- [Perintah yang sering dipakai](#perintah-yang-sering-dipakai)

---

## Stack

| Bagian          | Teknologi                                              |
| --------------- | ------------------------------------------------------ |
| Backend         | Laravel 12.66, PHP 8.2                                 |
| Database        | PostgreSQL 17                                          |
| Autentikasi     | Laravel Sanctum (Bearer token)                         |
| Export          | `maatwebsite/excel` 3.1, `barryvdh/laravel-dompdf` 3.1 |
| Dokumentasi API | `darkaonline/l5-swagger` 11 (PHP 8 attributes)         |
| Frontend        | Nuxt 4.5, Vue 3.5, TypeScript                          |
| State           | Pinia 4 (setup store)                                  |
| Styling         | Tailwind CSS 4                                         |
| Grafik          | Chart.js 4 + vue-chartjs 5                             |

---

## Prasyarat

- PHP **8.2+** dengan ekstensi `pdo_pgsql`, `zip`, `gd`, `mbstring`
- Composer 2
- PostgreSQL **14+**
- Node.js **20+** dan npm

Versi yang dipakai saat pengembangan: PHP 8.2.19, PostgreSQL 17.2, Node 22.15.

---

## Menjalankan project

### 1. Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Buat databasenya, lalu sesuaikan kredensial di `.env`:

```ini
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ledgerly
DB_USERNAME=postgres
DB_PASSWORD=

FRONTEND_URL=http://localhost:3000
```

```bash
createdb -U postgres ledgerly     # atau buat lewat pgAdmin / HeidiSQL
php artisan migrate --seed
php artisan serve                  # http://localhost:8000
```

> `FRONTEND_URL` dipakai konfigurasi CORS. Kalau frontend berjalan di port lain,
> ubah nilainya di sini juga.

### 2. Frontend

Buka terminal **kedua**:

```bash
cd frontend
npm install
cp .env.example .env
npm run dev                        # http://localhost:3000
```

Isi `.env` frontend:

```ini
NUXT_PUBLIC_API_BASE=http://localhost:8000/api
```

> Akses lewat **`http://localhost:3000`**, bukan `http://127.0.0.1:3000`. Nuxt
> bind ke IPv6 (`[::1]`), dan header `Origin` yang dikirim browser harus sama
> persis dengan `FRONTEND_URL` di backend.

---

## Akun demo

```
email    : admin@ledgerly.test
password : password
```

Dibuat oleh `UserSeeder`, dan sudah terisi otomatis di form login.

---

## Dokumentasi API

Setelah backend berjalan:

- Swagger UI: **http://localhost:8000/api/documentation**
- Spesifikasi JSON: **http://localhost:8000/docs**

21 endpoint terdokumentasi lengkap dengan parameter, contoh body, dan seluruh
kemungkinan status code. Tekan **Authorize** di kanan atas, tempelkan token dari
`POST /api/login`, dan semua endpoint bisa langsung dicoba dari browser.

Regenerasi dokumentasi:

```bash
php artisan l5-swagger:generate
```

---

## Data contoh

Seeder menghasilkan 5 kategori, 8 COA, dan 24 transaksi selama Januari–Maret 2022.
Angkanya sengaja disusun agar laporan aplikasi identik dengan tabel contoh di soal:

|                   |        2022-01 |        2022-02 |        2022-03 |
| ----------------- | -------------: | -------------: | -------------: |
| Salary            |     12.000.000 |     12.000.000 |     12.000.000 |
| Other Income      |      5.500.000 |      6.000.000 |      3.500.000 |
| **Total Income**  | **17.500.000** | **18.000.000** | **15.500.000** |
| Family Expense    |        500.000 |      3.500.000 |      4.500.000 |
| Transport Expense |        200.000 |        250.000 |        225.000 |
| Meal Expense      |        150.000 |        300.000 |        175.000 |
| **Total Expense** |    **850.000** |  **4.050.000** |  **4.900.000** |
| **Net Income**    | **16.650.000** | **13.950.000** | **10.600.000** |

---

## Skema database

```mermaid
erDiagram
    COA_CATEGORIES ||--o{ CHART_OF_ACCOUNTS : "hasMany accounts"
    CHART_OF_ACCOUNTS ||--o{ TRANSACTIONS : "hasMany transactions"
    USERS ||--o{ PERSONAL_ACCESS_TOKENS : "hasMany tokens"

    COA_CATEGORIES {
        bigint id PK
        varchar name UK "maks 100, unik hanya saat deleted_at NULL"
        varchar type "CHECK income atau expense"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "soft delete"
    }

    CHART_OF_ACCOUNTS {
        bigint id PK
        varchar code UK "maks 20, unik hanya saat deleted_at NULL"
        varchar name "maks 150"
        bigint coa_category_id FK "ON DELETE RESTRICT"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "soft delete"
    }

    TRANSACTIONS {
        bigint id PK
        date transaction_date "index bersama coa_id"
        bigint coa_id FK "ON DELETE RESTRICT"
        varchar description "maks 255, nullable"
        numeric debit "18,2 - CHECK tepat satu sisi terisi"
        numeric credit "18,2 - CHECK tepat satu sisi terisi"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "soft delete"
    }

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password "hashed"
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    PERSONAL_ACCESS_TOKENS {
        bigint id PK
        varchar tokenable_type "relasi polimorfik ke users"
        bigint tokenable_id
        text name
        varchar token UK "hash SHA-256, bukan token aslinya"
        text abilities
        timestamp last_used_at
        timestamp expires_at
        timestamp created_at
        timestamp updated_at
    }
```

### Index

| Tabel               | Index                                    | Catatan                                                                           |
| ------------------- | ---------------------------------------- | --------------------------------------------------------------------------------- |
| `coa_categories`    | `name` UNIQUE `WHERE deleted_at IS NULL` | partial index, agar nama yang sudah dihapus bisa dipakai lagi                     |
| `chart_of_accounts` | `code` UNIQUE `WHERE deleted_at IS NULL` | sama, untuk kode COA                                                              |
| `chart_of_accounts` | `coa_category_id`                        | dibuat manual; PostgreSQL tidak membuat index FK otomatis                         |
| `transactions`      | `(transaction_date, coa_id)`             | dipakai query laporan: saring rentang tanggal lalu kelompokkan per COA            |
| `transactions`      | `coa_id`                                 | terpisah, karena index komposit di atas tidak melayani pencarian by `coa_id` saja |

### Constraint

```sql
-- coa_categories: hasil terjemahan $table->enum('type', ['income', 'expense'])
CHECK (type IN ('income', 'expense'))

-- transactions: tepat satu sisi terisi, tidak boleh negatif
CHECK (
    debit >= 0 AND credit >= 0
    AND ((debit > 0 AND credit = 0) OR (credit > 0 AND debit = 0))
)
```

Kedua foreign key memakai `ON DELETE RESTRICT`. Karena ketiga tabel inti memakai soft
delete, penghapusan lewat aplikasi berupa `UPDATE` — sehingga RESTRICT tidak ikut
bereaksi, dan pemeriksaan "masih dipakai?" dilakukan di controller.

## Struktur project

```
ledgerly/
├── backend/                      Laravel 12 — REST API
│   ├── app/
│   │   ├── Exports/              ProfitLossExport (Excel)
│   │   ├── Http/
│   │   │   ├── Controllers/Api/  Auth, CoaCategory, ChartOfAccount, Transaction, Report
│   │   │   ├── Requests/         validasi per aksi, termasuk filter endpoint index
│   │   │   └── Resources/        bentuk JSON tiap model
│   │   ├── Models/
│   │   │   └── Concerns/         ResolvesNumericRouteKey
│   │   ├── OpenApi/              dokumentasi Swagger, terpisah dari controller
│   │   │   ├── Paths/            anotasi endpoint (5 class)
│   │   │   └── Schemas/          komponen schema (10 class)
│   │   └── Services/
│   │       └── ProfitLossReportService.php    ← inti perhitungan laporan
│   ├── database/migrations/      8 migrasi
│   ├── database/seeders/         User, Coa, Transaction
│   └── resources/views/exports/  template Excel & PDF
│
└── frontend/                     Nuxt 4 — SPA
    └── app/
        ├── components/           AppModal, AppPagination, DashboardTrendChart
        ├── composables/          useDownload
        ├── layouts/              default (sidebar), auth (login)
        ├── middleware/           auth, guest
        ├── pages/                dashboard, categories, accounts, transactions, reports
        ├── plugins/              api (fetch + token), auth.client
        ├── stores/               auth (Pinia setup store)
        ├── types/                kontrak TypeScript dengan API
        └── utils/                format angka, tanggal, rentang bulan
```

## Perintah yang sering dipakai

### Backend

```bash
php artisan migrate:fresh --seed      # bangun ulang database dari nol
php artisan l5-swagger:generate       # regenerasi dokumentasi API
php artisan route:list --path=api     # daftar seluruh endpoint
```

### Frontend

```bash
npm run dev                           # dev server
npm run typecheck                     # periksa tipe seluruh project
npm run build                         # build produksi
```
