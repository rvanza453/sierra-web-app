# 19: Biodata Wajib Assessor Sekali Isi (F04 Gatekeeper)

**What to build:** Tabel `assessor_profiles` & halaman Biodata Assessor sesuai format F04 (Pangkat/Golongan, Jabatan Fungsional, NIP/NIDN, TTL, Alamat Rumah/PT, Pendidikan Terakhir, Asosiasi Profesi). Assessor yang belum mengisi biodata otomatis diarahkan mengisi sekali sebelum dapat menilai mahasiswa.

**Blocked by:** 01: Fondasi Modular Laravel, Auth & Theme Antislop UTM, 12: Penilaian Assessor (Mode V, A, T, M & Mode Skor Akhir Langsung)

**Status:** done

- [x] Migrasi tabel `assessor_profiles` dan model/service/repository-nya.
- [x] Halaman Profil Assessor (`/assessor/profile`) dengan form F04 yang rapi dan mudah diisi.
- [x] Gatekeeper: Assessor yang belum melengkapi biodata diarahkan ke `/assessor/profile` saat mencoba mengakses `/assessor/applications`.
- [x] Feature test memverifikasi gatekeeper dan penyimpanan biodata assessor.
