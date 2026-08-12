# Catatan Konversi PHP Native ke Laravel

## Pemetaan modul

| Source PHP Native | Laravel |
|---|---|
| `index.php` | `PublicController@home` + `public/home.blade.php` |
| `katalog.php` | `PublicController@katalog` |
| `produk_detail.php` | `PublicController@produk` |
| `keranjang.php` | `CartController` |
| `checkout.php` | `CheckoutController` |
| `login.php`, `register.php`, `logout.php` | `AuthController` |
| `pembeli/dashboard.php` | `BuyerController` |
| `admin/*` | `AdminController` + Blade admin |
| `penjual/*` | `SellerController` + Blade seller |
| `includes/auth.php` | Laravel Auth + `RoleMiddleware` |
| `includes/functions.php` | Laravel validation/storage + `ActivityLogger` |
| `database/bumdes_berkah.sql` | migration, seeder, dan SQL dump Laravel |

## Perubahan desain

Tampilan lama hijau-emas diganti dengan tema hitam-putih berbasis fotografi produk. Hero memakai layout mosaic seperti referensi yang diberikan, tetapi tidak memakai logo atau aset milik situs referensi. Identitas dan konten tetap BUMDes Berkah.

## Perubahan keamanan

Beberapa aksi yang pada source menggunakan query string GET untuk mengubah data dipindahkan menjadi POST/PATCH/DELETE dengan CSRF. Contohnya pembatalan pesanan, penghapusan produk, toggle pengguna, dan pengosongan keranjang.
