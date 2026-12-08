# 11: Pengumpulan Pengajuan RPL (Manual Submit & Auto-Submit Jadwal)

**What to build:** Dua jalur pengumpulan pengajuan RPL mahasiswa: (1) tombol submit manual oleh mahasiswa setelah semua data & bukti terinput, dan (2) penutupan serta pengiriman otomatis (auto-submit) sesuai tanggal batas pada Master Jadwal Terpadu.

**Blocked by:** 02: Master Config Umum & Master Jadwal Terpadu (1 Pintu), 10: Upload Bukti RPL per Mata Kuliah (>1 Bukti + Info CPMK)

**Status:** done

- [x] Mahasiswa dapat menekan tombol Submit/Kumpulkan secara manual dan status pengajuan berubah menjadi terkumpul (read-only).
- [x] Scheduler/command otomatis menutup dan mengirimkan pengajuan mahasiswa yang masih draft saat melewati tanggal batas di Master Jadwal Terpadu.
- [x] Aktivitas submit manual maupun auto-submit tercatat di Log.
