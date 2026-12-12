#PERTEMUAN-13#
1. "menyiapkan direktori dan lingkungan pengembangan pertemuan - 13"
2. "menambahkan tautan edit pada data kontak P13"
3. "menambahkan penerimaan dan validasi id melalui get"
4. "menambahkan penerimaan dan validasi id melalui get"
5. "mengambil satu record menggunakan mysqli prepared statement P13"
6. "menentukan sumber nilai formulir G1 P13"
7. "menyiapkan data minat untuk prefill checkbox P13"
8. "menampilkan nilai awal input textarea formulir edit p13"
9. "menampilkan nilai awal radio, checkbox, dan select formulir
10. "menonaktifkan pengiriman formulir edit pada P13"
Lokasi direktori proyek:
`C:\laragon\www\pwd\0344300002-PWD-TI1A-26270\pertemuan-13\`

Hasil pemeriksaan struktur direktori:
- `index.php` : [Sesuai]
- `fungsi.php` : [Tersedia]
- `koneksi.php` : [Tersedia]
- `script.js` : [Tersedia]
- `style.css` : [Tersedia]
- `README.md` : [Tersedia]
- `db_pwd_nim.sql` : [Tersedia]
- Direktori `img/` dan berkas `foto-profil.jpg` : [Tersedia]

Hasil pemeriksaan layanan:
- Apache: [Berjalan]
- MySQL: [Berjalan]

Alamat aplikasi P13:
`http://localhost/pwd/0344300002-PWD-TI1A-26270/pertemuan-13/`

Hasil pengujian aplikasi:
- Halaman utama: [Dapat diakses]
- Tampilan profil dan navigasi: [Sesuai]
- Formulir Kontak: [Dapat ditampilkan]
- Penyajian data kontak: [Data berhasil ditampilkan]

Catatan hasil pemeriksaan:
Aplikasi P13 dapat diakses melalui localhost dan data kontak berhasil ditampilkan. Fitur Edit pada ID 1 berhasil menampilkan data lama (prefill) pada form Edit Kontak, yaitu atas nama Defi Evraliyani. Tidak ditemukan kendala.

Status pemeriksaan: [Berhasil]

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

Nama basis data:
`db_pwd_2611500060`

Nama tabel:
`tbl_kontak_2611500060`

Hasil pemeriksaan:
- Basis data `db_pwd_2611500060` : [Tersedia]
- Tabel `tbl_kontak_2611500060` : [Tersedia]
- Atribut `id` : [Tersedia, Integer, PRIMARY KEY, AUTO_INCREMENT]
- Atribut lain (`nama, email, semester, tanggal, pesan`) : [Sesuai P12]
- Record kontak : [Tersedia, minimal 1 record]

Data uji yang digunakan:
- ID: 1
- Nama: Defi Evraliyani
- Email: defi.evra@gmail.com

Catatan hasil pemeriksaan:
Basis data dan tabel kontak sudah tersedia dan dapat digunakan. Atribut `id` sudah berfungsi sebagai primary key dengan AUTO_INCREMENT, dan digunakan sebagai identitas record pada parameter GET `?id=1` saat memilih tautan Edit.

Status pemeriksaan: [Berhasil]
## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET

Hasil pengujian:

| Parameter ID | Kondisi yang Diuji | Hasil Aktual |
| :--- | :--- | :--- |
| `10` | Bilangan bulat positif | Lolos validasi |
| `abc` | Bukan bilangan bulat | Ditolak |
| `0` | Di bawah batas minimal 1 | Ditolak |

Contoh URL yang diuji:

- ID valid: `index.php?id=10#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

Catatan hasil pengujian:

ID valid `10` tidak menghasilkan pesan kesalahan validasi dan form terisi data lama dengan tombol `Simpan Perubahan`. Nilai `abc` serta `0` menghasilkan pesan `ID data tidak valid.` dan form tidak terisi data.

Status pengujian: Berhasil

Catatan kendala:
Tidak ada.

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement

# 1. Kueri SELECT

Kueri yang digunakan untuk mengambil satu record berdasarkan primary key:

```sql
SELECT  FROM tbl_kontak_2611500060 WHERE id = ?
### 5. Catatan Hasil Pengujian

Status pengujian:Berhasil

Catatan kendala:
Tidak ada. Aplikasi berhasil mengambil record berdasarkan ID dan menampilkan pesan yang sesuai ketika record tidak ditemukan.

Status pemeriksaan:Sesuai

Catatan kendala:
Tidak ada. Sumber nilai formulir sudah dibedakan antara data record hasil SELECT untuk mode edit dan old input untuk mode tambah.

## G.2 Konversi Nilai Minat dari String Database ke Larik

Variabel yang digunakan:

| Variabel | Fungsi |
| --- | --- |
| `$minatForm` | Larik nilai minat yang dipilih untuk prefill checkbox |
| `explode(",", $dataEdit["minat"])` | Memecah string minat database menjadi larik |
| `array_map("trim", ...)` | Menghapus spasi di sekitar setiap nilai minat |

Hasil pemeriksaan kode:

- Kode deklarasi `$minatForm`: Tetap tersedia
- Penggunaan `explode(",", ...)`: Sesuai
- Penggunaan `array_map("trim", ...)`: Sesuai
- Penentuan `$minatForm` berdasarkan `$recordDitemukan`: Sesuai

Catatan hasil pemeriksaan:
Variabel `$minatForm` dideklarasikan setelah `$nilaiForm`. Jika record ditemukan, nilai diambil dari `$dataEdit["minat"]` yang diubah dari string menjadi larik. Jika record tidak ditemukan, nilai diambil dari `$oldInput["minat"]` atau larik kosong.


Elemen formulir yang diperbarui:

| Elemen | Sumber nilai | Pengamanan keluaran |
| --- | --- | --- |
| Nama | `$nilaiForm["nama"]` | `bersihkan()` |
| Email | `$nilaiForm["email"]` | `bersihkan()` |
| Semester | `$nilaiForm["semester"]` | `bersihkan()` |
| Tanggal | `$nilaiForm["tanggal"]` | `bersihkan()` |
| Pesan | `$nilaiForm["pesan"]` | `bersihkan()` |

Hasil pemeriksaan kode:

- Input nama: Sesuai
- Input email: Sesuai
- Input semester: Sesuai
- Input tanggal: Sesuai
- Textarea pesan: Sesuai

Catatan hasil pemeriksaan:
Kelima elemen sudah menggunakan `$nilaiForm` dengan fallback `?? ""` dan dibungkus `bersihkan()` sebelum ditampilkan ke HTML. Formulir edit menampilkan data record, formulir tambah menampilkan old input.

Status pemeriksaan:Sesuai

Catatan kendala:
Tidak ada.

Elemen yang diperbarui:

| Elemen | Variabel baru | Keterangan |
| --- | --- | --- |
| Radio jenis pesan | `$nilaiForm["jenis_pesan"]` | `checked` jika sama dengan nilai record / old input |
| Checkbox minat | `$minatForm` | `checked` jika ada di larik minat |
| Select prodi | `$nilaiForm["prodi"]` | `selected` jika sama dengan nilai record / old input |

Hasil pemeriksaan kode:

- Radio jenis pesan: Sesuai
- Checkbox minat: Sesuai
- Select prodi: Sesuai

Catatan hasil pemeriksaan:
Radio dan select menggunakan `($nilaiForm[...] ?? "") === ...` agar prioritas `??` benar. Checkbox menggunakan `$minatForm` yang sudah diubah dari string ke larik.

Status pemeriksaan:Sesuai

Catatan kendala:
Tidak ada.

## G.5 Pengujian Mode Formulir Tambah dan Edit

### 1. Mode Tambah
- Tombol Kirim: [Ditampilkan]
- Tombol Batal: [Ditampilkan]
- Validasi JavaScript: [Berfungsi]

### 2. Mode Edit
- Data awal formulir: [Sesuai]
- Tombol Kirim: [Tidak ditampilkan]
- Tombol Batal: [Tidak ditampilkan]
- Keterangan penyimpanan perubahan P14: [Ditampilkan]
- Pengiriman formulir edit: [Dicegah]

Catatan hasil pengujian:

Hasil aktual pemeriksaan mode tambah dan mode edit. Formulir tambah tetap berfungsi dan formulir edit hanya digunakan untuk menampilkan data awal. Pada mode tambah tombol Kirim dan Batal tampil dan validasi JavaScript berfungsi. Pada mode edit data awal sesuai record, tombol Kirim dan Batal tidak tampil, keterangan P14 tampil, dan pengiriman formulir dicegah dengan onsubmit="return false;".

Batas implementasi P13:

Formulir edit belum memiliki mekanisme penyimpanan perubahan. Operasi UPDATE akan dikembangkan pada P14.

Status pengujian:[Berhasil]


