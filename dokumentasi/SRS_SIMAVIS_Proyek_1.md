# SOFTWARE REQUIREMENT SPECIFICATION (SRS)
## Sistem Informasi Manajemen Foto Studio (SIMAVIS)
**Mitra Usaha:** Vibes Studio Jatibarang  
**Mata Kuliah:** TIU2201 Proyek 1  

**Dipersiapkan oleh:**
* Afrizal Raditiya Rahman (2505109)
* Casnaka Kahanim (2505089)
* Rifki Maulana (2505066)

**Program Studi D4 Rekayasa Perangkat Lunak**  
**Jurusan Teknik Informatika - Politeknik Negeri Indramayu**  
**2026**

---

## DAFTAR ISI
1. Pendahuluan
   1.1 Tujuan Penulisan Dokumen
   1.2 Lingkup Masalah
   1.3 Definisi, Istilah dan Singkatan
   1.4 Aturan Penomoran
   1.5 Referensi
   1.6 Deskripsi umum Dokumen (Ikhtisar)
2. Deskripsi Umum Perangkat Lunak
   2.1 Deskripsi Umum Sistem
   2.2 Kebutuhan Pengguna
   2.3 Batasan
   2.4 Lingkungan Operasi
3. Deskripsi Kebutuhan
   3.1 Kebutuhan Antarmuka Eksternal
       3.1.1 Antarmuka Pemakai
       3.1.2 Antarmuka Perangkat Keras
       3.1.3 Antarmuka Perangkat Lunak
       3.1.4 Antarmuka Komunikasi
   3.2 Kebutuhan Fungsional
   3.3 Kebutuhan Non Fungsional
   3.4 Model Analisis
       3.4.1 Diagram Use Case
       3.4.2 Definisi Aktor & Use Case
4. Kerunutan (Traceability)
   4.1 Kebutuhan Fungsional vs Use Case

---

## 1. Pendahuluan

### 1.1 Tujuan Penulisan Dokumen
Dokumen Spesifikasi Kebutuhan Perangkat Lunak (SRS) ini dibuat untuk mendokumentasikan spesifikasi kebutuhan fungsional dan non-fungsional dari **Sistem Informasi Manajemen Foto Studio (SIMAVIS)** pada Vibes Studio Jatibarang. Dokumen ini menjadi acuan bagi tim pengembang, pengguna (staf, kasir, pemilik), dan penguji dalam mengimplementasikan serta mengevaluasi perangkat lunak agar sesuai dengan tujuan mata kuliah Proyek I.

### 1.2 Lingkup Masalah
SIMAVIS dirancang untuk mentransformasi tata kelola operasional manual pada Vibes Studio Jatibarang menjadi ekosistem digital berbasis *client-server*. Ruang lingkup aplikasi ini meliputi:
1. **Pemesanan dan Penjadwalan Terpusat:** Sinkronisasi pemesanan online oleh pelanggan dan input langsung (*walk-in*) oleh staf kasir secara real-time untuk mencegah jadwal bentrok.
2. **Manajemen Transaksi dan Keuangan:** Pencatatan transaksi digital (Tunai & QRIS) serta otomatisasi pembuatan jurnal laporan kas harian/bulanan tanpa kalkulasi manual.
3. **Repositori Digital Khusus:** Penyimpanan berkas *soft file* resolusi asli berbasis web dengan fitur unduhan mandiri bagi pelanggan guna menjaga ketajaman citra visual dari degradasi kompresi otomatis WhatsApp, dengan masa retensi maksimal 30 hari.

### 1.3 Definisi, Istilah dan Singkatan
| No | Akronim | Keterangan |
|----|---------|------------|
| 1  | SRS     | Software Requirements Specifications |
| 2  | FR      | Functional Requirement |
| 3  | NFR     | Non-Functional Requirement |
| 4  | UC      | Use Case |
| 5  | SIMAVIS | Sistem Informasi Manajemen Foto Studio |
| 6  | PL      | Perangkat Lunak |
| 7  | QRIS    | Quick Response Code Indonesian Standard |
| 8  | POLINDRA| Politeknik Negeri Indramayu |

### 1.4 Aturan Penomoran
* **FR-xx:** Kode untuk kebutuhan fungsional utama (*Functional Requirement*).
* **FR-xx-yy:** Kode untuk sub-kebutuhan fungsional yang terkait.
* **NFR-xx:** Kode untuk kebutuhan non-fungsional (*Non-Functional Requirement*).
* **UC-xx:** Kode untuk identifikasi Use Case terkait.

### 1.5 Referensi
1. Template Dokumen Perancangan Perangkat Lunak Jurusan Teknik Informatika Politeknik Negeri Indramayu.
2. Isi Proposal Proyek I - Sistem Informasi Manajemen Foto Studio (SIMAVIS) 2026.
3. J. A. O’Brien and G. M. Marakas, *Management information systems*, McGraw-Hill Irwin, 2006.

### 1.6 Deskripsi umum Dokumen (Ikhtisar)
Dokumen ini disusun dalam 4 bab utama: Bab 1 Pendahuluan memberikan gambaran umum tujuan dan lingkup proyek. Bab 2 memaparkan deskripsi umum arsitektur sistem, profil pengguna, dan batasan operasional. Bab 3 menguraikan spesifikasi detail antarmuka dan seluruh fungsi sistem. Bab 4 menyajikan tabel kerunutan untuk memastikan pemetaan kebutuhan ke dalam model analisis.

---

## 2. Deskripsi Umum Perangkat Lunak

### 2.1 Deskripsi Umum Sistem
SIMAVIS merupakan sistem informasi manajemen *all-in-one* berbasis client-server menggunakan framework Laravel dan basis data MySQL. Aplikasi ini mengintegrasikan subsistem reservasi jadwal, manajemen antrean loket, kasir pembayaran digital, pemilihan variasi cetak/frame, hingga galeri pengiriman data terenkripsi via web repositori.

### 2.2 Kebutuhan Pengguna
| Aktor | Interaksi dengan Perangkat Lunak | ID FR |
|-------|----------------------------------|--------|
| **Pelanggan** | Mengakses halaman publik web untuk memeriksa ketersediaan slot | FR-01 |
| | Melakukan reservasi booking sesi foto secara online | FR-02 |
| | Melakukan pembayaran DP/Lunas via QRIS/Transfer terintegrasi | FR-03 |
| | Melakukan scan QR Code/masuk galeri untuk mengunduh *soft file* asli | FR-04 |
| **Staf Admin / Kasir** | Melakukan autentikasi masuk ke sistem back-office | FR-05 |
| | Memasukkan data transaksi pesanan pelanggan masuk langsung (*walk-in*) | FR-06 |
| | Memvalidasi pembayaran dan menyinkronkan jadwal sesi foto | FR-07 |
| | Mengunggah file foto resolusi asli ke repositori pelanggan | FR-08 |
| **Pemilik Studio** | Memantau grafik dasbor performa keuangan | FR-09 |
| | Mengunduh lembar rekapitulasi laporan kas harian/bulanan otomatis | FR-10 |

### 2.3 Batasan
1. Arsitektur backend wajib menggunakan Framework Laravel dan penyimpanan basis data menggunakan MySQL.
2. Hak akses dibatasi ketat menggunakan Role-Based Access Control (Pelanggan, Staf Admin/Kasir, dan Pemilik Studio).
3. Modul finansial dibatasi pada pencatatan jurnal kas harian otomatis berbasis status transaksi sukses.
4. Repositori *soft file* memiliki kebijakan retensi pembersihan otomatis dalam waktu maksimal 30 hari kalender.

### 2.4 Lingkungan Operasi
* **Sistem Operasi Client:** Windows 10/11, Android, iOS (berbasis Web Browser modern).
* **Lingkungan Server:** Web Server Apache/Nginx dengan PHP runtime >= 8.2, MySQL Database Engine.
* **Perangkat Pengembangan:** Visual Studio Code, XAMPP/Docker.

---

## 3. Deskripsi Kebutuhan

### 3.1 Kebutuhan Antarmuka Eksternal

#### 3.1.1 Antarmuka Pemakai
Antarmuka berbasis web responsif menggunakan HTML5, CSS3 (Tailwind/Bootstrap), dan JavaScript untuk kenyamanan akses lintas perangkat (ponsel pintar dan desktop).

#### 3.1.2 Antarmuka Perangkat Keras
Perangkat kasir studio (PC/Laptop), perangkat penampil antrean layar, mesin pencetak nota/struk QR, dan gawai (*smartphone*) milik pelanggan.

#### 3.1.3 Antarmuka Perangkat Lunak
Sistem terkoneksi dengan pustaka manajemen QR Code generator untuk distribusi tautan unduhan berkas.

#### 3.1.4 Antarmuka Komunikasi
Protokol jaringan menggunakan HTTPS untuk menjamin enkripsi data transaksi dan pengiriman berkas melalui internet.

### 3.2 Kebutuhan Fungsional
| ID | Kebutuhan Perangkat Lunak | Penjelasan Detail |
|----|---------------------------|-------------------|
| **FR-01** | Menampilkan antarmuka kalender ketersediaan jadwal foto | Pelanggan dapat melihat jam operasional yang kosong secara real-time. |
| **FR-02** | Memproses formulir reservasi online | Input data pelanggan, pilihan paket foto, serta penentuan hari/jam kunjungan. |
| **FR-03** | Validasi transaksi pembayaran digital | Integrasi pencatatan status bayar (Tunai atau QRIS otomatis). |
| **FR-04** | Distribusi mandiri berkas via unduhan langsung | Penyediaan halaman galeri web untuk *download soft file* tanpa kompresi WhatsApp. |
| **FR-05** | Autentikasi dan manajemen hak akses akun pengguna | Sistem membedakan dasbor internal untuk Kasir dan Pemilik Studio. |
| **FR-06** | Modul pencatatan pesanan langsung (*Walk-in*) | Staf kasir dapat memasukkan pesanan pelanggan yang datang langsung ke studio. |
| **FR-07** | Manajemen validasi jadwal dan deteksi bentrok | Sistem menolak otomatis pengisian slot waktu yang telah terisi sebelumnya. |
| **FR-08** | Unggah berkas foto massal ke repositori web | Kasir dapat mengunggah hasil sesi foto ke ID transaksi terkait dengan batas retensi 30 hari. |
| **FR-09** | Dasbor pemantauan indikator kinerja keuangan | Menampilkan grafik pendapatan, transaksi harian, dan tren paket foto terlaris. |
| **FR-10** | Otomatisasi rekapitulasi lembar jurnal kas | Sistem melakukan kalkulasi harian/bulanan otomatis menjadi laporan laba bersih. |

### 3.3 Kebutuhan Non Fungsional
* **NFR-01 (Ergonomy):** Sistem harus intuitif (*user-friendly*), meminimalkan langkah pengisian form booking maksimal 3 tahapan utama.
* **NFR-02 (Portability):** Aplikasi web harus dapat diakses secara optimal melalui *browser* seluler (Chrome/Safari) dan perangkat desktop kasir.
* **NFR-03 (Response Time):** Sinkronisasi data reservasi jadwal operasional dan pemuatan dasbor rekapitulasi keuangan tidak boleh melebihi 3 detik.
* **NFR-04 (Security):** Seluruh password akun staf dienkripsi menggunakan algoritma BCRYPT, dan tautan unduhan *soft file* menggunakan token berkedaluwarsa.

### 3.4 Model Analisis

#### 3.4.1 Diagram Use Case
Sistem memetakan interaksi fungsional ke dalam batasan aktor berikut:
* **Pelanggan:** Memiliki hak akses terhadap `Pencarian Jadwal`, `Melakukan Booking`, `Pembayaran`, dan `Mengunduh Soft File`.
* **Staf Admin / Kasir:** Mengelola `Input Booking Walk-in`, `Validasi Penjadwalan`, `Kelola Transaksi`, dan `Mengunggah Foto`.
* **Pemilik Studio:** Memiliki hak akses penuh terhadap `Melihat Dasbor Bisnis` dan `Mengunduh Laporan Keuangan Otomatis`.

---

## 4. Kerunutan (Traceability)

### 4.1 Kebutuhan Fungsional vs Use Case
| ID Kebutuhan Fungsional | ID & Nama Use Case Terkait |
|-------------------------|---------------------------|
| FR-01 Kalender Jadwal | UC-01 Memeriksa Ketersediaan Slot |
| FR-02 Formulir Reservasi | UC-02 Melakukan Booking Online |
| FR-03 Validasi Bayar QRIS | UC-03 Memproses Transaksi Pembayaran |
| FR-04 Unduhan Mandiri | UC-04 Mengunduh Berkas Hasil Foto |
| FR-05 Autentikasi Login | UC-05 Melakukan Login Sistem |
| FR-06 Input Walk-in | UC-06 Mengelola Booking Offline |
| FR-07 Pencegahan Jadwal Bentrok | UC-07 Memvalidasi Jadwal & Antrean |
| FR-08 Unggah Berkas Foto | UC-08 Mengelola Repositori Gambar |
| FR-09 Grafik Keuangan | UC-09 Memantau Dasbor Finansial |
| FR-10 Otomatisasi Rekap Jurnal | UC-10 Mencetak Laporan Kas Berkala |
