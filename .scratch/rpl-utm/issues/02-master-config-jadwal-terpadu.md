# 02: Master Config Umum & Master Jadwal Terpadu (1 Pintu)

**What to build:** Halaman Admin Panel yang mudah dioperasikan oleh non-IT untuk mengatur konfigurasi umum sistem (batas ukuran upload default 3MB, opsi link Google Drive) serta **Master Jadwal Terpadu** dalam satu tempat (jadwal mulai input bukti, batas tutup & auto-submit mahasiswa, jadwal penilaian assessor, pengingat verifikasi/publish Admin Fakultas/Prodi, hingga jadwal pengajuan banding).

**Blocked by:** 01: Fondasi Modular Laravel, Auth & Theme Antislop UTM

**Status:** done

- [x] Admin dapat mengubah konfigurasi batas ukuran upload (default 3MB) dan mengaktifkan/menonaktifkan opsi link Drive.
- [x] Admin dapat mengatur seluruh rentang tanggal/waktu tahapan RPL dalam satu halaman Master Jadwal Terpadu.
- [x] Konfigurasi dan jadwal tersimpan di database dan dapat dibaca oleh module lain melalui Service.
