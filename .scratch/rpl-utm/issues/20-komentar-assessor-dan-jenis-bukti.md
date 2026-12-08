# 20: Catatan / Komentar Assessor & Jenis Dokumen Bukti

**What to build:** Penambahan kolom `assessor_comment` pada `rpl_assessments` + input komentar pada form penilaian Assessor untuk membentuk lampiran Komentar Penilai, serta kolom `document_type` pada `rpl_evidences` (Sertifikat, SK, Logbook, Ijazah, Dokumen Lainnya) agar data bukti siap dipetakan ke F03.

**Blocked by:** 12: Penilaian Assessor (Mode V, A, T, M & Mode Skor Akhir Langsung), 19: Biodata Wajib Assessor Sekali Isi (F04 Gatekeeper)

**Status:** done

- [x] Kolom `document_type` pada `rpl_evidences` dan pilihan jenis dokumen di form upload bukti mahasiswa.
- [x] Kolom `assessor_comment` pada `rpl_assessments` dan input komentar di form penilaian assessor.
- [x] Feature test memverifikasi penyimpanan `document_type` dan `assessor_comment`.
