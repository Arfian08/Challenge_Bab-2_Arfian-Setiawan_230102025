# Belajar Laravel 13

Proyek praktikum modul Pemrograman Web Berbasis Framework Laravel 13.

---

## Blade Component Library

Dokumentasi penggunaan komponen Blade yang tersedia.

---

### `<x-alert>`

Komponen notifikasi dengan beberapa tipe warna.

**Props:**
| Prop | Tipe | Default | Keterangan |
|---|---|---|---|
| `type` | string | `info` | Tipe alert: `success`, `danger`, `warning`, `info` |
| `message` | string | `''` | Teks pesan yang ditampilkan |
| `dismissible` | bool | `true` | Apakah tombol tutup ditampilkan |

**Contoh Penggunaan:**
```blade
<x-alert type="success" message="Data berhasil disimpan!" />
<x-alert type="danger"  message="Terjadi kesalahan." />
<x-alert type="warning" message="Sesi akan segera berakhir." />
<x-alert type="info"    message="Informasi penting." />

{{-- Menggunakan slot --}}
<x-alert type="warning">
    <strong>Perhatian!</strong> Periksa kembali data Anda.
</x-alert>
```

---

### `<x-card>`

Komponen kartu Bootstrap dengan slot title, body, dan footer.

**Props:**
| Prop | Tipe | Default | Keterangan |
|---|---|---|---|
| `shadow` | bool | `true` | Tampilkan shadow pada kartu |
| `border` | string | `null` | Warna border Bootstrap: `danger`, `success`, dst. |

**Slots:**
| Slot | Keterangan |
|---|---|
| `title` | Judul yang tampil di header kartu (opsional) |
| `default` | Isi utama / body kartu |
| `footer` | Isi footer kartu (opsional) |

**Contoh Penggunaan:**
```blade
<x-card border="danger">
    <x-slot:title>Judul Kartu</x-slot:title>
    Ini adalah isi body kartu.
    <x-slot:footer>Footer kartu.</x-slot:footer>
</x-card>
```

---

### `<x-badge>`

Komponen label/badge dengan pilihan warna, outline, dan pill.

**Props:**
| Prop | Tipe | Default | Keterangan |
|---|---|---|---|
| `color` | string | `secondary` | Warna Bootstrap: `primary`, `danger`, `success`, dst. |
| `outline` | bool | `false` | Tampilkan versi outline |
| `pill` | bool | `false` | Tampilkan bentuk pill (rounded-pill) |

**Contoh Penggunaan:**
```blade
<x-badge color="success">Aktif</x-badge>
<x-badge color="danger" :outline="true">Nonaktif</x-badge>
<x-badge color="primary" :pill="true">Laravel</x-badge>
```

---

### `<x-button>`

Komponen tombol Bootstrap yang bisa dirender sebagai `<button>` atau `<a>`.

**Props:**
| Prop | Tipe | Default | Keterangan |
|---|---|---|---|
| `variant` | string | `primary` | Varian Bootstrap: `primary`, `secondary`, `outline-danger`, dst. |
| `size` | string | `md` | Ukuran: `sm`, `md`, `lg` |
| `href` | string | `null` | Jika diisi, render sebagai tag `<a>` |
| `disabled` | bool | `false` | Nonaktifkan tombol |
| `full` | bool | `false` | Lebar penuh (w-100) |

**Contoh Penggunaan:**
```blade
<x-button variant="primary">Simpan</x-button>
<x-button variant="outline-danger" size="sm">Hapus</x-button>
<x-button href="/halaman-lain" variant="secondary">Pergi ke Halaman</x-button>
<x-button :disabled="true">Tidak Aktif</x-button>
```

---

### `<x-breadcrumb>`

Komponen navigasi breadcrumb. Item terakhir otomatis ditandai sebagai aktif.

**Props:**
| Prop | Tipe | Default | Keterangan |
|---|---|---|---|
| `items` | array | `[]` | Array item breadcrumb dengan key `label` dan `url` |

**Format Array:**
```php
[
    ['label' => 'Beranda', 'url' => '/'],
    ['label' => 'Blog',    'url' => '/blog'],
    ['label' => 'Judul Artikel'],  // item terakhir: tanpa url, tampil sebagai aktif
]
```

**Contoh Penggunaan:**
```blade
<x-breadcrumb :items="[
    ['label' => 'Beranda', 'url' => route('home')],
    ['label' => 'Blog',    'url' => route('blog')],
    ['label' => 'Artikel Ini'],
]" />
```

---

## Cara Menjalankan Proyek

```bash
# Terminal 1: jalankan Laravel
php artisan serve

# Terminal 2: jalankan Vite
npm run dev
```

Buka browser dan akses: http://localhost:8000