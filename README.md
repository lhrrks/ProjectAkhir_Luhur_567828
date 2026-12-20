# GiriSiaga

### WebGIS Simulasi Kerawanan Tanah Longsor Kabupaten Gunungkidul

**Luhur Ramadani Suryana** · D-4 Sistem Informasi Geografis, Sekolah Vokasi, Universitas Gadjah Mada  
Responsi Praktikum Pemrograman Geospasial Web (PGWEB) 2026

## 1. Nama dan deskripsi produk

GiriSiaga merupakan WebGIS tematik kebencanaan yang dikembangkan untuk memvisualisasikan kerawanan tanah longsor di Kabupaten Gunungkidul, Daerah Istimewa Yogyakarta. WebGIS ini mengintegrasikan lima parameter kerawanan dalam simulasi pembobotan interaktif sehingga pengguna dapat mengatur bobot setiap parameter dan mengamati perubahan distribusi kelas kerawanan secara langsung pada peta.

### Tujuan pembuatan

- Menyajikan informasi spasial kerawanan tanah longsor di Kabupaten Gunungkidul secara interaktif.
- Memfasilitasi simulasi perubahan bobot parameter dan perbandingan hasilnya terhadap skenario acuan.
- Mengintegrasikan peta kerawanan, batas administrasi, serta data kejadian longsor melalui Leaflet JS, GeoServer dan MySQL.

### Fitur utama

| Fitur | Fungsi |
| --- | --- |
| Landing page | Memperkenalkan produk, tujuan, wilayah kajian, dan navigasi ke komponen WebGIS. |
| Peta interaktif | Menampilkan hasil pembobotan lima parameter dengan legenda lima kelas kerawanan. |
| Simulasi pembobotan | Mengubah bobot menggunakan slider, memantau total bobot dan mengembalikan pengaturan ke nilai awal. |
| Perbandingan skenario | Menampilkan peta bobot acuan dan peta simulasi dengan pergeseran serta tingkat pembesaran yang tersinkronisasi. |
| Peta dan tabel kejadian | Menyediakan tampilan layer batas wilayah melalui GeoServer WMS serta titik dan atribut kejadian yang diambil dari MySQL melalui PHP. |
| Informasi tambahan | Menjelaskan parameter, sumber data, rujukan, dan normalisasi bobot model. |

## 2. Teknologi pembangun produk

| Teknologi | Peran |
| --- | --- |
| HTML & CSS | Struktur halaman dan desain antarmuka WebGIS. |
| Bootstrap 5.3.3 | Tata letak responsif, komponen antarmuka, dan navigasi. |
| Bootstrap Icons 1.11.3 | Ikon antarmuka. |
| JavaScript | Logika simulasi, interaksi pengguna, pengolahan nilai bobot, dan sinkronisasi peta. |
| Leaflet JS 1.9.4 | Menampilkan peta interaktif, basemap, marker, popup, dan kontrol layer. |
| GeoRaster Layer for Leaflet 4.1.2 | Plugin Leaflet untuk menampilkan raster kerawanan hasil pembobotan. |
| GeoRaster 1.6.0 | Membaca data GeoTIFF dalam peramban. |
| Proj4js 2.9.0 | Mendukung penanganan sistem referensi koordinat raster. |
| PHP (PDO) | Mengambil data kejadian dari MySQL dan mengirimkannya sebagai JSON melalui `api_kejadian.php`. |
| MySQL | Menyimpan atribut dan koordinat kejadian longsor pada tabel `titik_pamor_cek`. |
| GeoServer (WMS) | Menyediakan layanan layer batas wilayah Gunungkidul. |

## 3. Sumber data dan metode

### Sumber data parameter

| Parameter | Sumber data | Bobot acuan | Bobot awal model |
| --- | --- | ---: | ---: |
| Kemiringan lereng | Pengolahan Digital Elevation Model (DEM) | 28% | 32% |
| Curah hujan | [CHIRPS](https://www.chc.ucsb.edu/data/chirps), periode 2016–2025 | 24% | 28% |
| Litologi | Peta Geologi BNPB | 19% | 22% |
| Geomorfologi | Klasifikasi bentuklahan menggunakan Geomorphon Landforms | 10% | 12% |
| Tutupan lahan | [Dynamic World](https://developers.google.com/earth-engine/datasets/catalog/GOOGLE_DYNAMICWORLD_V1), interpretasi Sentinel-2 tahun 2025 | 5% | 6% |
| **Total** | | **86%** | **100%** |

Data parameter telah direklasifikasi pada skala 1–5 dan diselaraskan dalam grid raster berukuran 30 × 30 meter pada sistem koordinat WGS 84 / UTM Zona 49S (EPSG:32749). Nama produk dan tahun DEM tidak dirinci dalam berkas proyek.

### Data pendukung

| Data | Sumber atau penyediaan |
| --- | --- |
| Batas administrasi Gunungkidul | Layer `GunungKidul` dari layanan GeoServer WMS lokal. |
| Catatan kejadian longsor | Basis data lokal PAMOR, tabel `titik_pamor_cek`. |
| Basemap | Esri World Imagery. |

Metadata asli batas administrasi dan periode catatan PAMOR belum tersedia dalam arsip proyek.

### Dasar pembobotan

Pembobotan mengacu pada Mustikaningrum dkk. (2023) mengenai analisis multibahaya menggunakan metode *Spatial Multi-Criteria Evaluation* (SMCE) di Kabupaten Gunungkidul. Parameter historis kejadian longsor dengan bobot 14% tidak digunakan dalam model pembobotan karena keterbatasan data kejadian. Lima bobot yang tersisa (86%) dinormalisasi dan disesuaikan menjadi 100% sebagaimana tercantum pada tabel.

Nilai kerawanan dihitung dengan pendekatan *weighted overlay* pada setiap piksel:

`Skor kerawanan = Σ(bobot parameter × skor parameter) / Σ(bobot parameter)`

Skor hasil pembobotan dibulatkan ke bilangan bulat terdekat dan diklasifikasikan ke dalam lima tingkat kerawanan (sangat rendah, rendah, sedang, tinggi, dan sangat tinggi). Piksel yang tidak memiliki nilai valid pada seluruh parameter tidak ditampilkan. Ketika bobot diubah, peta simulasi diperbarui langsung di peramban sementara peta acuan tetap menggunakan bobot awal model. Total bobot yang disarankan adalah 100%; tombol simpan dinonaktifkan apabila total melampaui 100%.

**Referensi pembobotan:** Mustikaningrum, M., Widhatama, A. F., Widantara, K. W., Ibrohim, M., Hibatullah, M. F., Larasati, R. A. P., Utami, S., & Hadmoko, D. S. (2023). Multi-Hazard Analysis in Gunungkidul Regency Using Spatial Multi-Criteria Evaluation. *Forum Geografi*, 37(1), 35–45. [https://doi.org/10.23917/forgeo.v37i1.19041](https://doi.org/10.23917/forgeo.v37i1.19041).

Hasil simulasi merupakan model kerawanan relatif, bukan prediksi waktu kejadian atau penetapan risiko bagi lokasi tertentu.

## 4. Tangkapan layar komponen penting produk

### Landing page

![Landing page GiriSiaga](docs/screenshots/01-landing-page.png)

Halaman pengantar produk dengan navigasi menuju fitur simulasi dan informasi kejadian longsor.

### Peta interaktif dan simulasi pembobotan

![Peta interaktif dan panel bobot GiriSiaga](docs/screenshots/02-peta-interaktif.png)

Peta kerawanan Gunungkidul, legenda kelas, serta panel pengaturan lima bobot parameter.

### Perbandingan skenario

![Peta pembanding bobot acuan dan bobot simulasi](docs/screenshots/03-perbandingan-skenario.png)

Perbandingan bobot acuan (32%, 28%, 22%, 12%, 6%) dengan salah satu contoh simulasi (50%, 20%, 15%, 10%, 5%).

### Peta kejadian dan tabel database

![Peta dan struktur tabel kejadian GiriSiaga](docs/screenshots/04-peta-tabel-kejadian.png)

Komponen peta kejadian, kontrol layer GeoServer, dan struktur tabel data MySQL. Pada tangkapan layar ini layanan MySQL dan GeoServer lokal belum tersambung, sehingga isi tabel serta titik kejadian belum tampil. Pemuatan data aktual memerlukan server dan data yang telah dikonfigurasi.

## 5. Menjalankan proyek secara lokal

1. Letakkan folder proyek GiriSiaga di direktori server Apache (misalnya `htdocs/girisiaga` pada XAMPP). Pertahankan struktur `assets/` dan `data/aligned_30m/`.
2. Jalankan Apache dan MySQL. Pastikan ekstensi PHP PDO MySQL aktif.
3. Siapkan database lokal dengan tabel `titik_pamor_cek` dan kolom yang digunakan pada kueri dalam `api_kejadian.php`. Sesuaikan nama database pada DSN dan konfigurasi variabel lingkungan `PAMOR_DB_HOST`, `PAMOR_DB_USER`, dan `PAMOR_DB_PASSWORD`. Jangan unggah kredensial database ke GitHub.
4. Jalankan GeoServer dan publikasikan layer batas wilayah pada workspace `Longsor_Gunkid`, dengan layer `GunungKidul`, atau sesuaikan URL WMS dalam `index.html` dengan layanan yang tersedia.
5. Buka `http://localhost/girisiaga/` di peramban. Koneksi internet diperlukan untuk pustaka CDN dan basemap Esri.

Arsip proyek yang tersedia belum menyertakan dump MySQL atau data publikasi GeoServer. Fitur PHP/MySQL membutuhkan server dinamis dan tidak dapat dijalankan hanya dengan GitHub Pages. Tombol simpan bobot saat ini memberikan konfirmasi di peramban, belum menyimpan skenario secara persisten.

## 6. Poster produk

[Poster GiriSiaga — A3 (PDF)](docs/poster/GiriSiaga_Y2K_Blue_A3.pdf)

