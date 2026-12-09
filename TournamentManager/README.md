# Laporan Proyek Tournament Manager yang Terhubung dengan SQL Server

**Teknologi** · C#, WPF, .NET 10, MVVM, Entity Framework Core, dan SQL Server Express

## 1. PENDAHULUAN

Tournament Manager adalah aplikasi desktop Windows untuk membantu panitia turnamen esports mengelola pendaftaran tim, roster, jadwal, skor, dan klasemen dalam satu aplikasi. Proyek PBKK ini menggunakan turnamen VALORANT sebagai contoh dan menyimpan data operasional di SQL Server.

<img width="800" alt="image" src="https://github.com/user-attachments/assets/319de55c-5e01-43b2-86f1-7eb27b45c017" />
<img width="800" alt="image" src="https://github.com/user-attachments/assets/5c1843e5-c290-4a28-813a-fea0e32fe58d" />


### 1.1 Latar Belakang dan Tujuan

Jika panitia mencatat peserta, jadwal, dan skor pada spreadsheet yang berbeda, mereka perlu mencocokkan data dan menghitung ulang klasemen setiap kali hasil berubah. Tournament Manager menghubungkan data tim dengan roster dan pertandingan. Panitia dapat mencatat hasil di halaman pertandingan, melihat peringkat berdasarkan hasil yang sudah selesai, dan mengekspor rekap untuk dibagikan.

| Kebutuhan panitia | Fitur yang menjawab kebutuhan |
| --- | --- |
| Memeriksa pendaftaran peserta | Registrasi tim mencatat nama tim, kapten, kontak, dan status persetujuan. |
| Memastikan komposisi tim sesuai aturan | Roster memvalidasi kuota per peran dan duplikasi *in-game name* (IGN) dalam satu tim. |
| Menyiapkan dan memantau jalannya laga | Jadwal dapat dibuat manual atau dihasilkan otomatis. Papan Kanban menunjukkan status dan skor pertandingan. |
| Merekap hasil dan menentukan peringkat | Klasemen dihitung dari hasil pertandingan yang selesai dan dapat diekspor ke Excel atau PDF. |
| Menyimpan salinan data turnamen | Basis data dapat dicadangkan dan dipulihkan dari berkas SQL Server `.bak`. |

## 2. ARSITEKTUR SISTEM DAN ALUR DATA

### 2.1 Arsitektur Aplikasi

Aplikasi menerapkan pola **Model-View-ViewModel (MVVM)**. View XAML menampilkan data dan mengikat aksi pengguna ke perintah pada ViewModel. ViewModel menjalankan validasi dan logika fitur, lalu membuat konteks EF Core untuk membaca atau menyimpan data. Layanan terpisah menangani dialog konfirmasi, ekspor, dan cadangan basis data.

```mermaid
flowchart TD
    view["View WPF (XAML)"] -->|Binding dan perintah| vm["ViewModel"]
    vm -->|Baca dan simpan data| ef["EF Core (AppDbContext)"]
    ef --> db["SQL Server (TournamentManagerDb)"]
    vm -->|Ekspor, dialog, dan cadangan| services["Services"]
    services -->|Backup dan restore| db
```

### 2.2 Alur Pemrosesan Data

1. Aplikasi menyiapkan layanan dan memastikan skema basis data tersedia saat dijalankan.
2. `MainWindowViewModel` membuka ViewModel sesuai menu yang dipilih. WPF menampilkan View yang sesuai melalui `DataTemplate`.
3. Perintah dari View memicu validasi dan logika fitur di ViewModel. Sebagai contoh, pembuatan jadwal memeriksa bahwa kedua tim berbeda dan babak sudah diisi.
4. `AppDbContext` membaca atau menyimpan data di SQL Server. ViewModel memperbarui data yang terikat ke tampilan, misalnya daftar pertandingan pada papan Kanban.

## 3. STRUKTUR DAN DESAIN SKEMA DATABASE

### 3.1 Tabel Utama

Basis data `TournamentManagerDb` memiliki lima tabel utama. `Id` menjadi *primary key* pada masing-masing tabel.

| Tabel | Kolom utama | Aturan dan fungsi |
| --- | --- | --- |
| `Tournaments` | `Name`, `Type`, `Status`, `StartDate`, `EndDate` | Menyimpan identitas dan format turnamen. Nama wajib diisi dengan panjang maksimum 150 karakter. |
| `Teams` | `Name`, `CaptainName`, `Contact`, `RegisteredAt`, `Status`, `TournamentId` | Menyimpan data pendaftaran. Nama tim unik dan `TournamentId` bersifat opsional. |
| `Players` | `TeamId`, `Name`, `InGameName`, `Role` | Menyimpan anggota roster. Setiap anggota wajib berelasi dengan satu tim. |
| `Matches` | `TeamAId`, `TeamBId`, `Round`, `ScoreA`, `ScoreB`, `ScheduledAt`, `Status`, `TournamentId` | Menyimpan jadwal dan hasil. Kedua referensi tim wajib diisi, sedangkan referensi turnamen bersifat opsional. |
| `MatchEvents` | `MatchId`, `TeamId`, `PlayerId`, `EventType`, `Minute`, `Note` | Menyimpan kejadian per pertandingan. Relasi ke pertandingan wajib diisi. Relasi ke tim dan pemain bersifat opsional. |

### 3.2 Relasi Antar Tabel

- Satu turnamen dapat menaungi banyak tim dan pertandingan.
- Satu tim dapat memiliki banyak pemain dan tampil di banyak pertandingan. Setiap pertandingan memiliki dua referensi terpisah ke tabel tim.
- Satu pertandingan dapat memiliki beberapa kejadian. Aplikasi saat ini berfokus pada alur registrasi, roster, jadwal, skor, dan klasemen. Turnamen dan kejadian pertandingan sudah direpresentasikan dalam model data.

## 4. STRUKTUR DAN PENJELASAN KODE PROGRAM

### 4.1 Struktur Proyek

```text
TournamentManager/
├── App.xaml dan App.xaml.cs      # Tema, dependency injection, dan inisialisasi database
├── MainWindow.xaml              # Jendela utama, navigasi, dan DataTemplate
├── Models/                      # Tournament, Team, Player, Match, dan MatchEvent
├── Data/                        # AppDbContext dan DbInitializer
├── ViewModels/                  # Validasi dan logika interaksi setiap halaman
├── Views/                       # Tampilan XAML enam halaman utama
├── Services/                    # DialogService, ExportService, dan BackupService
├── Themes/                      # Gaya antarmuka
├── docs/                        # Dokumen kebutuhan proyek
└── TournamentManager.csproj     # Target .NET dan dependensi NuGet
```

Spesifikasi kebutuhan tersedia di [dokumen kebutuhan proyek](docs/PRD.md).

### 4.2 Teknologi yang Digunakan

| Teknologi | Penggunaan |
| --- | --- |
| C#, WPF, dan .NET 10 | Aplikasi desktop Windows dengan target `net10.0-windows`. |
| CommunityToolkit.Mvvm 8.3.2 | *Data binding*, perubahan properti, dan perintah antarmuka. |
| MaterialDesignThemes 5.1.0 | Komponen dan gaya antarmuka WPF. |
| Entity Framework Core 9.0.4 dan SQL Server | Pemetaan entitas dan penyimpanan data relasional. |
| Microsoft.Extensions.DependencyInjection 10.0.0 | Registrasi dan pembuatan ViewModel serta layanan. |
| ClosedXML 0.102.3 dan QuestPDF 2024.10.4 | Ekspor laporan Excel dan PDF. |

### 4.3 Komponen dan Fungsi Utama

| Modul | Implementasi |
| --- | --- |
| **Dashboard** | Menampilkan jumlah tim, jumlah pertandingan berlangsung dan selesai, serta skor pertandingan yang sedang berjalan. Data diperbarui setiap 5 detik selama halaman aktif. |
| **Registrasi Tim** | Menambah, mengedit, mencari, menyaring, menyetujui, menolak, dan menghapus pendaftaran. Status awal pendaftaran adalah *Pending*. Nama tim bersifat unik. |
| **Roster Pemain** | Menambah, mengedit, dan menghapus anggota tim. Setiap tim dapat memiliki maksimal 5 pemain inti, 1 pemain cadangan, dan 1 pelatih. |
| **Manajemen Pertandingan** | Menjadwalkan dua tim berbeda, mencari dan menyaring pertandingan berdasarkan babak, memperbarui skor, serta mengelola status **Belum Mulai**, **Berlangsung**, dan **Selesai** melalui papan Kanban. |
| **Klasemen** | Menampilkan rekor pertandingan, rekor map, persentase kemenangan, selisih map, dan poin. Tersedia filter babak. |
| **Bracket & Otomatisasi** | Mengacak tim yang telah disetujui dan membuat jadwal dengan format Single Elimination, Group Stage, atau Round Robin. |
| **Ekspor dan cadangan** | Registrasi tim, pertandingan, dan klasemen dapat diekspor ke `.xlsx` atau `.pdf`. Menu cadangan mendukung backup dan restore seluruh basis data melalui file `.bak`. |

### 4.4 Aturan Klasemen

Aplikasi memasukkan pertandingan berstatus **Selesai** ke perhitungan. Tim yang sudah disetujui tetap tampil dengan statistik nol sebelum bertanding. Satu kemenangan pertandingan bernilai satu poin. Peringkat ditentukan berdasarkan poin tertinggi, selisih map terbesar, jumlah map menang terbanyak, lalu nama tim dari A ke Z. Selisih map adalah jumlah map menang dikurangi jumlah map kalah.

### 4.5 Penjadwalan Otomatis

Generator membutuhkan minimal dua tim berstatus *Approved*. Pertandingan pertama dijadwalkan pukul 08.00 pada tanggal yang dipilih. Pertandingan selanjutnya mengikuti interval menit yang ditentukan panitia.

| Format | Cara penyusunan jadwal |
| --- | --- |
| Single Elimination | Tim yang sudah diacak dipasangkan untuk babak awal. Jika jumlah tim ganjil, satu tim tersisa tanpa jadwal. Babak lanjutan dan perpindahan pemenang disusun manual. |
| Group Stage | Tim didistribusikan ke beberapa grup. Setiap pasangan tim dalam satu grup bertemu satu kali. |
| Round Robin | Setiap pasangan tim yang disetujui bertemu satu kali. Sebagai contoh, empat tim menghasilkan enam pertandingan. |

Setiap kali generator dijalankan, jadwal baru ditambahkan ke daftar pertandingan. Perintah **Hapus Pertandingan Belum Mulai** menghapus semua pertandingan berstatus **Belum Mulai**, termasuk jadwal yang dibuat manual.

## 5. HASIL BUILD DAN SKENARIO PENGUJIAN

### 5.1 Hasil Build

Proyek berhasil dikompilasi dengan .NET 10 SDK tanpa peringatan maupun error.

### 5.2 Skenario Pengujian Manual

Tabel berikut memuat langkah uji dan hasil yang diharapkan. Pengujian antarmuka dan koneksi SQL Server belum dijalankan.

| Skenario | Langkah uji | Hasil yang diharapkan |
| --- | --- | --- |
| Registrasi dan persetujuan | Tambahkan tim dengan nama unik, lalu setujui pendaftarannya. | Tim muncul dengan status *Approved* dan tersedia sebagai peserta pertandingan. |
| Batas roster | Isi lima slot pemain inti, lalu coba tambahkan pemain inti keenam. | Aplikasi menolak penyimpanan dan menampilkan pesan kuota. |
| Validasi lawan | Pilih tim yang sama pada kedua sisi saat membuat jadwal. | Aplikasi menolak pembuatan pertandingan. |
| Skor dan klasemen | Selesaikan pertandingan dengan skor 2–1, lalu buka klasemen pada babak yang sesuai. | Statistik bertambah satu kemenangan dan satu poin bagi pemenang. Selisih map bertambah satu bagi pemenang dan berkurang satu bagi lawan. |
| Penjadwalan Round Robin | Pada basis data uji dengan tepat empat tim disetujui, jalankan generator Round Robin satu kali. | Enam pertandingan baru terbentuk, satu untuk setiap pasangan tim. |
| Ekspor | Ekspor klasemen ke Excel dan PDF, lalu buka hasilnya. | Kedua berkas dapat dibuka dan memuat tabel klasemen. |
| Backup dan restore | Pada basis data uji, buat cadangan, tambahkan tim, lalu pulihkan cadangan. | Basis data kembali ke kondisi saat cadangan dibuat. |

## 6. CARA MENJALANKAN DAN ALUR PENGGUNAAN

### 6.1 Prasyarat

- Komputer Windows dengan [.NET 10 SDK](https://dotnet.microsoft.com/download/dotnet/10.0).
- SQL Server Express dengan instance `SQLEXPRESS` yang aktif. Konfigurasi bawaan memakai autentikasi Windows.
- Akun Windows dengan akses ke instance SQL Server dan basis data `TournamentManagerDb`. Jika basis data belum ada, akun juga perlu izin untuk membuatnya.

### 6.2 Menjalankan Aplikasi

Jalankan dari direktori yang memuat `TournamentManager.csproj`.

```powershell
dotnet restore .\TournamentManager.csproj
dotnet build .\TournamentManager.csproj --no-restore
dotnet run --project .\TournamentManager.csproj --no-build
```

Jika nama instance berbeda, sesuaikan nilai `Server` pada `connectionString` di [App.xaml.cs](App.xaml.cs). Saat aplikasi dibuka, `DbInitializer` memastikan skema tersedia dan mengisi data contoh jika tabel tim kosong. Data contoh mencakup satu turnamen, delapan tim, roster untuk dua tim, dan enam pertandingan.

Untuk backup atau restore, akun SQL Server perlu izin yang sesuai dan layanan SQL Server perlu dapat mengakses lokasi file yang dipilih. Restore menimpa isi `TournamentManagerDb` dengan isi cadangan.

### 6.3 Alur Penggunaan

1. Buka **Registrasi Tim**, masukkan data peserta, lalu setujui tim yang akan bertanding.
2. Buka **Roster Pemain**, pilih tim, lalu catat nama, IGN, dan peran setiap anggota.
3. Buat jadwal melalui **Manajemen Pertandingan** atau gunakan **Bracket & Otomatisasi** untuk menyusun beberapa laga sekaligus.
4. Mulai pertandingan, perbarui skor, lalu konfirmasi saat pertandingan selesai.
5. Buka **Klasemen** untuk melihat hasil dan gunakan ekspor Excel atau PDF jika perlu membagikan rekap.

## 7. KESIMPULAN

Tournament Manager menyatukan pencatatan peserta dan pelaksanaan pertandingan, dari persetujuan tim hingga rekap hasil. Operator memasukkan skor sekali di halaman pertandingan, lalu aplikasi menggunakan hasil tersebut untuk menghitung klasemen dan menyiapkan laporan.
