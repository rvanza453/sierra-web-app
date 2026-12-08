# 21: Engine Generator Dokumen Word (.docx) & PDF (.pdf)

**What to build:** Instalasi `phpoffice/phpword` & `barryvdh/laravel-dompdf` + `DocumentExportService` untuk menghasilkan `F02` (otomatis `Perolehan SKS`/`Transfer SKS` dari `student_type`, daftar matkul dari bukti yang diupload), `F03` (profisiensi otomatis & mapping bukti ke CPMK), `F04`, `F07`, dan `KOMENTAR PENILAI`.

**Blocked by:** 18: Riwayat Hidup Dinamis Mahasiswa (6 Bagian CV F07), 20: Catatan / Komentar Assessor & Jenis Dokumen Bukti

**Status:** done

- [x] Library `phpoffice/phpword` dan `barryvdh/laravel-dompdf` terpasang.
- [x] Service menghasilkan file `.docx` (F02, F03, F04, Komentar Penilai) dan `.pdf` (F07) yang valid dari data database.
- [x] Test memverifikasi logika mapping otomatis F02/F03 dan validitas file yang dihasilkan.
