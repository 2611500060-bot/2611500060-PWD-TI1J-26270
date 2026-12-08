#pertemuan12#
1. "menyalin artefak pertemuan - 11 ke pertemuan - 12 sebagai baseline"
2. "menyiapkan direktori dan lingkungan pengembangan pertemuan - 12"
3. "memeriksa kesiapan basis data dan tabel kontak P12"
4. "menambahkan pemeriksaan metode POST pada P12"
5. "mengambil dan menormalisasi data formulir P12"
6. "menerapkan validasi sisi peladen pada formulir P12"
7. "mengolah dan memvalidasi pilihan checkbox P12"
8. "menguji validasi dan normalisasi data formulir P12"
9. "menentukan kueri INSERT data kontak P12"
10. "mengikat parameter kueri INSERT menggunakan MySQLi"
11. mysqli_stmt_execute() berhasil, data tersimpan (ID 8) dan muncul pesan "Data berhasil disimpan!"
12. mysqli_stmt_close($stmt) sudah ada di dalam if ($stmt) setelah pemeriksaan eksekusi.
13. Pengujian berhasil, data valid tersimpan sebagai ID 8 (Defi Evraliyani) dan pesan "Data berhasil disimpan!" muncul. Penanganan gagal sudah diperiksa pada else mysqli_stmt_execute() tanpa mengubah tabel.
14. PRG sudah diterapkan, header("Location: index.php#contact"); + exit; di akhir POST untuk mengarahkan kembali ke GET.
15. PRG diterapkan, POST dialihkan ke GET dengan header Location index.php#contact + exit.
16. Flash message disimpan dan ditampilkan via session.
17. Old input value diterapkan saat validasi / penyimpanan gagal.
18. Pengujian PRG, pesan berhasil, pesan kesalahan, dan pemulihan nilai formulir berhasil.
19. menyelesaikan p12