# 01: Fondasi Modular Laravel, Auth & Theme Antislop UTM

**What to build:** Setup project Laravel dengan struktur arsitektur modular (`app/Modules/`), layout utama admin dan mahasiswa berbasis `antislop` (tema warna biru `#004aab`, putih tulang, dan accent kuning UTM), sistem autentikasi (login/logout), serta 1 master `users` multi-role (`admin`, `admin_fakultas`, `admin_prodi`, `assessor`, `mahasiswa` dengan tipe `eporto`/`alih_kredit`).

**Blocked by:** None (can start immediately)

**Status:** done

- [x] Project Laravel terinstall dan berjalan dengan struktur `app/Modules/` (Controller, Service, Repository, Model, Request, Policy, Routes, Views, Migrations, ServiceProvider).
- [x] Layout utama (`layouts/app.blade.php`) menggunakan desain `antislop` dengan palet biru `#004aab`, putih tulang, dan accent kuning UTM.
- [x] Tabel `users` mendukung multi-role (`admin`, `admin_fakultas`, `admin_prodi`, `assessor`, `mahasiswa`) dan kolom tipe mahasiswa (`eporto`, `alih_kredit`).
- [x] Login/logout berfungsi dan mengarahkan user sesuai rolenya.
