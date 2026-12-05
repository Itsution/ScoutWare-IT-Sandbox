Sistem Informasi Manajemen Inventaris Perangkat TI dan Auto-Discovery Perangkat Jaringan berbasis SNMP






Syafiq Mughni
Tio Kistianto



















   
Sistem Informasi Manajemen Inventaris Perangkat TI dan Auto-Discovery Perangkat Jaringan berbasis SNMP


Penulis	: Syafiq Mughni
	  Tio Kistianto
Editor	: 

Desain Sampul	: 

Tata Letak	: 

ISBN	: 
 
 
KATA PENGANTAR

Puji syukur penulis panjatkan kehadirat Allah SWT, karena atas berkat dan rahmat-Nya, penulis dapat menyelesaikan penyusunan laporan proyek ini. Penulisan laporan ini merupakan hasil karya pemikiran penulis yang berjudul Sistem Informasi Manajemen Inventaris Perangkat TI dan Auto-Discovery Perangkat Jaringan berbasis SNMP. Penulis menyadari bahwa tanpa bantuan, arahan, dan bimbingan dari berbagai pihak, sangatlah sulit bagi penulis untuk menyelesaikan karya ini. Oleh karena itu, penulis mengucapkan terima kasih yang sebesar-besarnya kepada Ketua STTI NIIT, Ketua Program Studi, Dosen Pembimbing, serta seluruh pihak yang telah membantu penyusunan laporan ini hingga dapat terselesaikan dengan baik.
Perkembangan ilmu pengetahuan dan teknologi informasi yang pesat menuntut modernisasi pada tata kelola infrastruktur dan aset digital organisasi. Pengelolaan inventaris perangkat TI serta pemantauan jaringan yang sebelumnya dilakukan secara manual kini ditransformasikan ke dalam sistem digital terpadu. Kehadiran sistem informasi ini dirancang khusus untuk mengotomatisasi pendataan spesifikasi teknis perangkat jaringan melalui fitur auto-discovery berbasis SNMP, sekaligus mengoptimalkan alur pemeliharaan fisik perangkat agar tata kelola aset TI dapat berjalan lebih efisien, akurat, dan transparan.
Penulis menyadari bahwa laporan ini masih memiliki keterbatasan dan jauh dari kesempurnaan. Oleh karena itu, kritik dan saran yang membangun sangat diharapkan demi penyempurnaan karya di masa mendatang. Akhir kata, semoga laporan proyek ini dapat memberikan manfaat nyata bagi pengembangan ilmu pengetahuan, penerapan teknologi, serta kemajuan organisasi.
Tim Penyusun  
DAFTAR ISI

KATA PENGANTAR	i
DAFTAR ISI	ii
DAFTAR GAMBAR	iv
BAB 1	5
PENDAHULUAN	5
BAB 2	8
KONSEP DAN ANALISIS SISTEM	8
A.	Konsep Dasar Perancangan Sistem	8
B.	Manajemen Inventaris TI	8
C.	Simple Network Manajemen Protocol (SNMP)	8
D.	Auto-Discovery Perangkat Jaringan	9
E.	Teknologi Pembentuk Sistem	9
F.	Flowchart	10
G.	UML	11
H.	Entity Relationship Diagram (ERD)	11
BAB 3	13
ANALISA KEBUTUHAN SISTEM	13
A.	Analisa Kebutuhan Fungsional	13
B.	Analisa Kebutuhan Non-Fungsional	14
BAB 4	16
PERANCANGAN SISTEM	16
A.	Alur Sistem (System Workflow)	16
B.	Rancangan Flowchart	17
C.	Rancangan UML	23
D.	Perancangan Basis Data	29
BAB 5	35
PERANCANGAN ANTARMUKA (USER INTERFACE)	35
BAB 6	36
IMPLEMENTASI SISTEM	36
BAB 7	37
PENUTUP	37
DAFTAR PUSTAKA	38

 
DAFTAR GAMBAR

 
BAB
1

Perkembangan teknologi informasi membuat organisasi semakin bergantung pada beragam aset TI, mulai dari komputer desktop, laptop, dan server hingga infrastruktur jaringan seperti router dan switch (Suroto et al., 2024). Seiring bertambahnya jumlah dan ragam perangkat tersebut, menjaga agar inventaris tetap akurat dan lengkap menjadi semakin sulit (Suroto et al., 2024). Di sisi lain, kelancaran operasional bergantung pada infrastruktur jaringan yang terus berfungsi, sehingga ketersediaan perangkat jaringan perlu dipantau secara berkelanjutan (Wahyuriyanto & Yulianton, 2024). Kebutuhan ini juga terlihat dari banyaknya kajian lintas sektor yang memanfaatkan teknologi seperti Radio Frequency Identification (RFID) untuk mendukung manajemen aset dan inventaris (Kurniawan & Kurniawan, 2026).
Pada praktiknya, pencatatan inventaris aset TI masih dapat bergantung pada cara manual. Studi kasus di PT SCN Logistic Group menunjukkan bahwa staf TI mencatat aset dengan spreadsheet dan memeriksa properti komputer satu per satu di tempat User. Proses ini tidak efisien, berpotensi menimbulkan kesalahan perekaman data, dan menyulitkan pelacakan keberadaan aset saat audit (Suroto et al., 2024). Pemantauan keaktifan perangkat secara manual juga memakan waktu. Teknisi hanya dapat mengandalkan laporan User, sehingga gangguan pada perangkat seperti router, switch, dan server terlambat terdeteksi (Wahyuriyanto & Yulianton, 2024).
Upaya mengatasi masalah tersebut umumnya berjalan di dua jalur yang terpisah. Pada jalur inventaris, GLPI dan FusionInventory telah dimanfaatkan untuk merekam aset TI seperti komputer secara otomatis, tetapi pendekatan ini mengandalkan agen yang dipasang pada setiap komputer klien (Suroto et al., 2024). Pada jalur pemantauan jaringan, sistem berbasis SNMP seperti LibreNMS berfokus pada pemantauan lalu lintas, ketersediaan perangkat, dan notifikasi gangguan. Fitur auto discovery-nya ditujukan untuk mendaftarkan perangkat ke sistem pemantauan (Wahyuriyanto & Yulianton, 2024). Pada studi yang mengintegrasikan Nagios dengan sistem ticketing osTicket, hal yang dipantau pun dibatasi pada status dan performa sistem (Saputra & Saptono, 2019). Pada studi yang penulis telaah, belum ditemukan sistem yang menghubungkan hasil penemuan perangkat jaringan secara otomatis dengan siklus administratif aset, yaitu verifikasi aset baru, pencatatan data pengadaan dan garansi, peminjaman, serta pemeliharaan, dalam satu platform.
Apabila pendataan aset dan pemantauan teknis ini terus berjalan terpisah, pengelola harus memperbarui spesifikasi perangkat secara manual dan berisiko terlambat mengetahui perangkat yang bermasalah, seperti ketika teknisi hanya mengandalkan laporan User (Wahyuriyanto & Yulianton, 2024). Inventaris yang tidak akurat juga menyulitkan pelacakan aset saat audit (Suroto et al., 2024). Sebaliknya, pengelolaan aset TI yang baik dilaporkan dapat mengurangi risiko keamanan dan celah kerentanan, meningkatkan efisiensi, serta menekan biaya (Suroto et al., 2024). Karena itu, diperlukan sistem terintegrasi yang mengotomatisasi penemuan spesifikasi teknis perangkat di jaringan sekaligus mengelola siklus administratif dan pemeliharaan fisik perangkat secara akurat.
Untuk mengatasi permasalahan tersebut, penelitian ini membangun Sistem Informasi Manajemen Inventaris Perangkat TI dan Auto-Discovery Perangkat Jaringan berbasis Simple Network Management Protocol (SNMP), yaitu protokol untuk memeriksa informasi manajemen sebuah elemen jaringan dari jarak jauh (Case et al., 1990). Sistem berbasis web (PHP native dan MySQL) ini memindai rentang alamat IP melalui SNMP pada sisi backend, membaca spesifikasi teknis perangkat, dan memantau status konektivitasnya. Perangkat yang ditemukan masuk sebagai draf aset berstatus belum terverifikasi. Admin kemudian melengkapi asset tag, lokasi, harga beli, dan masa garansi sebelum perangkat dicatat secara resmi dan dipantau berkala, dengan penanda anomali bila perangkat tercatat di gudang tetapi aktif di jaringan. Perangkat resmi dikelola bersama modul peminjaman, pemeliharaan, dan biaya servis, dengan status tersedia, dipakai, maintenance, dan afkir, sehingga riwayat perangkat tercatat terpusat dan transparan bagi peran admin dan User.
 
BAB
2	
KONSEP DAN ANALISIS SISTEM


A.	Konsep Dasar Perancangan Sistem
Perancangan sistem merupakan proses penerjemahan kebutuhan User ke dalam bentuk visualisai alur, pemodelan data, dan arsitektur perangkat lunak sebelum tahap implementasi dilakukan. Menurut Kendall, K. E. dan Kendall, J. E. (2019), perancangan sistem bertujuan untuk memastikan bahwa arsitektur yang dibangun mampu menyelesaikan masalah spesifik secara efisien serta memiliki keteraturan struktur data yang akurat. Dalam konteks sistem informasi inventaris, perancangan yang baik meminimalisasi redundansi data serta mempermudah alur verifikasi data teknis yang ditangkap dari jaringan.

B.	Manajemen Inventaris TI
Manajemen aset Teknologi Informasi (TI) mencakup siklus hidup pengelolaan perangkat keras (hardware), mulai dari pengadaan, pencatatan spesifikasi, pemantauan status operasional, pemeliharaan (maintenance), hingga penghapusan (disposal) aset. Suroto et al. (2024) menjelaskan bahwa pengelolaan aset TI yang terstruktur mampu menekan biaya operasional, mencegah kehilangan aset, dan mempermudah proses audit-audit infrastruktur. Pengelolaan aset tidak hanya berfokus pada data administratif seperti tanggal pembelian dan masa garansi, tetapi juga riwayat perbaikan serta status fisik keberadaan perangkat.

C.	Simple Network Manajemen Protocol (SNMP)
Simple Network Management Protocol (SNMP) adalah protokol standar industri pada lapisan aplikasi (application layer) yang digunakan untuk memantau dan mengelola perangkat dalam jaringan berbasis IP (Case et al., 1990). SNMP bekerja dengan mengumpulkan data dari perangkat jaringan (agent) melalui struktur data terhierarki yang disebut Management Information Base (MIB). Dalam perkembangannya, SNMP memiliki tiga versi utama:
1)	SNMPv1: 
Versi awal yang mendefinisikan mekanisme dasar pencarian informasi jaringan berbasis community string (Case et al., 1990).
2)	SNMPv2c: 
Pengembangan dari SNMPv1 yang menambahkan fitur pemrosesan bulk data (GetBulkRequest) serta manajemen penanganan kesalahan yang lebih efisien (Case et al., 1996).
3)	SNMPv3: 
Versi dengan tingkat keamanan tertinggi yang menyediakan enkripsi data, otentikasi user, serta enkapsulasi paket data untuk mencegah penyadapan pada jaringan (eavesdropping) (Harrington et al., 2002).

D.	Auto-Discovery Perangkat Jaringan
Auto-discovery adalah mekanisme pemindaian otomatis pada rentang alamat IP (IP range) tertentu untuk mengidentifikasi keberadaan dan karakteristik teknis perangkat yang aktif di dalam jaringan (Wahyuriyanto & Yulianton, 2024). Mekanisme ini mengirimkan kueri SNMP secara berkala (polling) ke setiap alamat IP. Jika perangkat memberikan respons SNMP, sistem akan mengekstrak informasi teknis seperti hostname, alamat MAC, system uptime, dan tipe perangkat tanpa memerlukan pemasangan aplikasi agen (agentless) pada perangkat target.

E.	Teknologi Pembentuk Sistem
1)	Frontend Web
Frontend merupakan bagian antarmuka User (user interface) yang berinteraksi langsung dengan admin dan User. Komponen frontend dibangun menggunakan HyperText Markup Language (HTML) sebagai struktur halaman, Cascading Style Sheets (CSS) untuk tata letak visual, serta JavaScript untuk memberikan interaktivitas dinamis pada halaman web (Flanagan, 2020).
2)	Backend Web dan Bahasa PHP
Backend berfungsi mengelola logika bisnis, pemrosesan perintah pemindaian SNMP, dan komunikasi dengan basis data. Bahasa pemograman PHP (Hypertext Preprocessor) digunakan pada sisi server (server-side) untuk mengeksekusi skrip pemindaian auto-discovery, mengolah draf aset, dan mengatur alur otentikasi User (Nixon, 2021).
3)	Sistem Manajemen Basis Data MySQL
MySQL adalah sistem manajemen basis data relasional (Relational Database Management System / RDBMS) yang menggunakan Structured Query Language (SQL) untuk menyimpan dan mengelola data aset, log pemeliharaan, serta informasi User (Oracle, 2024). MySQL dipilih karena keandalannya dalam menangani kueri data relasional yang saling terhubung secara cepat.
4)	Visual Studio Code
Visual Studio Code (VS Code) merupakan peranti Integrated Development Environment (IDE) berbasis penyunting kode sumber (source code editor) yang digunakan selama proses pengembangan aplikasi. VS Code mendukung ekstensi sintaksis dan penguji kode (debugging) yang mempercepat pembuatan skrip PHP, JS, dan SQL (Microsoft, 2023).
5)	XAMPP
XAMPP merupakan paket perangkat lunak bebas (open-source) berplatform lintas (cross-platform) yang dikembangkan oleh Apache Friends. XAMPP berfungsi sebagai lingkungan server lokal (local development environment) yang mengintegrasikan beberapa komponen utama, seperti web server Apache, interpreter bahasa pemrograman PHP, dan sistem manajemen basis data MariaDB/MySQL dalam satu paket instalasi (Stroud, 2021). Nama XAMPP merupakan akronim dari Cross-Platform (X), Apache (A), MariaDB/MySQL (M), PHP (P), dan Perl (P). Dalam pengembangan aplikasi ini, XAMPP digunakan untuk menjalankan web server lokal guna mengeksekusi skrip PHP backend, memproses perintah kueri basis data MySQL, serta memfasilitasi pengujian fitur pemindaian SNMP sebelum sistem diimplementasikan pada lingkungan server produksi.

F.	Flowchart
Flowchart atau bagan alir adalah diagram yang menggambarkan langkah-langkah urutan proses logis dari suatu sistem secara sekuensial menggunakan simbol-simbol standar (Kendall & Kendall, 2019). Dalam laporan ini, flowchart digunakan untuk menggambarkan alur pemindaian SNMP backend, proses verifikasi draf aset oleh admin, serta alur pengajuan pemeliharaan perangkat.

G.	UML
Unified Modeling Language (UML) adalah bahasa standar pemodelan visual berorientasi objek yang digunakan untuk memvisualisasikan, menspesifikasikan, dan mendokumentasikan arsitektur sistem perangkat lunak (Fowler, 2004). Diagram UML yang digunakan mencakup:
1.	Use Case Diagram: 
Memodelkan interaksi antara aktor (Admin dan User) dengan fungsi-fungsi utama yang disediakan oleh sistem inventaris.
2.	Activity Diagram: 
Memodelkan alur kerja (workflow) tingkat operasional pada modul auto-discovery dan alur status aset (available, used, maintenance, afkir).
3.	Sequence Diagram: 
Menggambarkan urutan pengiriman pesan dan interaksi antar-objek (User, kontroler PHP, fungsi SNMP, dan basis data MySQL) berdasarkan dimensi waktu.

H.	Entity Relationship Diagram (ERD)
Entity Relationship Diagram (ERD) adalah diagram yang menggambarkan struktur data pada basis data berdasarkan entitas, atribut, dan hubungan antar-entitas. Model ini pertama kali diusulkan oleh Chen (1976) sebagai model data yang memuat informasi semantik dari dunia nyata, disertai teknik diagram khusus sebagai alat bantu perancangan basis data. Dalam laporan ini, ERD digunakan untuk memodelkan struktur basis data MySQL yang menyimpan data perangkat, kategori, lokasi, User, peminjaman, dan pemeliharaan. Komponen utama ERD adalah sebagai berikut.
1.	Entitas (entity): 
Objek atau konsep yang datanya disimpan oleh sistem dan umumnya diwujudkan sebagai tabel. Contohnya perangkat, kategori, lokasi, dan User.
2.	Atribut (attribute): 
Properti yang menjelaskan sebuah entitas, misalnya asset tag dan alamat IP pada entitas perangkat.
3.	Primary key dan foreign key: 
Primary key adalah atribut yang mengidentifikasi setiap data dalam tabel secara unik. Foreign key adalah atribut yang merujuk ke primary key tabel lain sehingga kedua tabel dapat dihubungkan.
4.	Relasi (relationship) dan kardinalitas: 
Relasi menggambarkan keterkaitan antar-entitas, sedangkan kardinalitas menyatakan jumlah data yang dapat saling berhubungan, yaitu one-to-one (1:1), one-to-many (1:N), dan many-to-many (M:N). Sebagai contoh, satu kategori dapat memiliki banyak perangkat (1:N).
 

BAB
3	
ANALISA KEBUTUHAN SISTEM


Analisis kebutuhan sistem merupakan tahap krusial untuk mengidentifikasi hardware, software, serta batasan fungsionalitas yang diperlukan dalam membangun Sistem Informasi Manajemen Inventaris Perangkat TI dan Auto-Discovery Perangkat Jaringan berbasis SNMP (ScoutWare IT). Analisis ini dibagi menjadi dua kelompok utama, yaitu kebutuhan fungsional dan kebutuhan non-fungsional.

A.	Analisa Kebutuhan Fungsional
1.	Sistem menerapkan hak akses berbasis peran untuk membatasi kewenangan antara Admin TI yang mengelola pemindaian, verifikasi, dan pemeliharaan, dengan User yang hanya dapat melihat katalog aset resmi serta mengajukan peminjaman atau pemeliharaan.
2.	Sistem menyediakan fitur autentikasi masuk log dan keluar log berbasis sesi PHP untuk menjamin keamanan akses akun User.
3.	Sistem menyediakan formulir input rentang alamat IP dan konfigurasi community string SNMPv2c untuk menentukan sasaran pemindaian jaringan.
4.	Sistem menjalankan proses pemindaian jaringan berbasis SNMP di backend secara agentless untuk membaca informasi teknis perangkat seperti hostname, alamat IP, alamat MAC, system uptime, dan tipe perangkat.
5.	Sistem memantau status keaktifan perangkat di jaringan secara berkala untuk memverifikasi kondisi konektivitas perangkat dalam status aktif atau tidak aktif.
6.	Sistem mencatat secara otomatis seluruh perangkat hasil pemindaian auto-discovery ke dalam tabel draf aset dengan status awal belum terverifikasi.
7.	Sistem menyediakan fitur verifikasi draf bagi Admin TI untuk melengkapi data administratif aset seperti asset tag, lokasi penempatan, tanggal pengadaan, harga beli, dan masa garansi sebelum diterbitkan menjadi aset resmi.
8.	Sistem menyediakan penanda anomali otomatis apabila menemukan perangkat yang secara administratif tercatat berada di gudang atau berstatus afkir tetapi terdeteksi aktif dalam jaringan.
9.	Sistem mengelola siklus hidup aset melalui pembaruan status aset yang mencakup status tersedia, dipakai, dalam pemeliharaan, dan afkir.
10.	Sistem mencatat transaksi peminjaman perangkat oleh User yang meliputi data tanggal peminjaman, batas waktu pengembalian, dan penanggung jawab aset.
11.	Sistem mencatat riwayat pemeliharaan fisik perangkat, laporan kerusakan dari User, tindakan perbaikan oleh teknisi, serta akumulasi biaya servis perangkat.

B.	Analisa Kebutuhan Non-Fungsional
1.	Kebutuhan Hardware
1)	Perangkat komputer pengembang menggunakan prosesor AMD Ryzen 5 6600H atau spesifikasi minimum setara dual core 2.0 GHz untuk menjalankan seluruh proses komputasi dan pemindaian jaringan.
2)	Perangkat komputer pengembang menggunakan memori RAM sebesar 16 GB DDR5 dengan batas minimum operasional sebesar 4 GB RAM agar aplikasi web dan basis data berjalan stabil.
3)	Perangkat komputer pengembang menggunakan media penyimpanan SSD sebesar 512 GB dengan alokasi ruang kosong minimum 10 GB untuk penyimpanan basis data dan berkas sistem.
4)	Perangkat menggunakan Network Interface Card Ethernet atau Wi-Fi yang terhubung ke router lokal untuk melakukan komunikasi pemindaian SNMP ke perangkat target.

2.	Kebutuhan Software
1)	Sistem dikembangkan di atas sistem operasi Windows 11 Pro 64-bit sebagai lingkungan utama pengembang.
2)	Sistem menggunakan lingkungan server lokal XAMPP yang mengintegrasikan web server Apache dan basis data MySQL.
3)	Sistem dibangun menggunakan bahasa pemrograman PHP native untuk backend, serta HTML5, CSS3, dan JavaScript untuk penyusunan frontend.
4)	Sistem menggunakan ekstensi PHP SNMP untuk mendukung komunikasi protokol SNMPv2c.
5)	Sistem dikembangkan menggunakan penyunting kode sumber Visual Studio Code.
6)	Sistem diakses oleh User menggunakan peramban web seperti Google Chrome, Mozilla Firefox, atau Microsoft Edge. 
BAB
4	
PERANCANGAN SISTEM


 

BAB
5	
PERANCANGAN ANTARMUKA (USER INTERFACE)

 
BAB
6	
IMPLEMENTASI SISTEM

 
BAB
7	
PENUTUP

 
DAFTAR PUSTAKA


Case, J. D., Fedor, M., Schoffstall, M. L., & Davin, J. (1990). A Simple Network Management Protocol (SNMP) (RFC 1157). Internet Engineering Task Force. https://doi.org/10.17487/RFC1157
Case, J. D., McCloghrie, K., Rose, M. T., & Waldbusser, S. (1996). Introduction to Community-based SNMPv2 (RFC 1901). Internet Engineering Task Force. https://doi.org/10.17487/RFC1901
Chen, P. P.-S. (1976). The entity-relationship model—toward a unified view of data. ACM Transactions on Database Systems, 1(1), 9–36. https://doi.org/10.1145/320434.320440
Flanagan, D. (2020). JavaScript: The Definitive Guide (7th ed.). O'Reilly Media.
Fowler, M. (2004). UML Distilled: A Brief Guide to the Standard Object Modeling Language (3rd ed.). Addison-Wesley Professional.
Harrington, D., Presuhn, R., & Wijnen, B. (2002). An Architecture for Describing Simple Network Management Protocol (SNMP) Management Frameworks (RFC 3411). Internet Engineering Task Force. https://doi.org/10.17487/RFC3411
Kendall, K. E., & Kendall, J. E. (2019). Systems Analysis and Design (10th ed.). Pearson.
Microsoft. (2023). Visual Studio Code Documentation. Microsoft Press.
Nixon, R. (2021). Learning PHP, MySQL & JavaScript: With Step-by-Step Guide to Learning HTML5, CSS3, and JavaScript (6th ed.). O'Reilly Media.
Oracle. (2024). MySQL 8.0 Reference Manual. Oracle Corporation.
Suroto, S., Yani, D. P., Fuad, A., Adyla, M. F., & Fitrah, F. (2024). Implementasi sistem manajemen asset TI menggunakan GLPI & FusionInventory software: Studi kasus PT. SCN Logistic Group. Jurnal Ilmu Siber dan Teknologi Digital, 2(2), 139–149. https://doi.org/10.35912/jisted.v2i2.2730
Stroud, C. (2021). Web Development with Apache, MySQL, and PHP: Setting Up a Local Server Environment using XAMPP. TechPress.
Wahyuriyanto, A. G., & Yulianton, H. (2024). Implementasi sistem monitoring jaringan berbasis Simple Network Management Protocol dengan notifikasi Telegram. Progresif: Jurnal Ilmiah Komputer, 20(2), 632–647.
 
TENTANG PENULIS

PENULIS 1
Syafiq Mughni

Syafiq Mughni adalah laki-laki kelahiran di Kecamatan Lubuk Sikaping pada tanggal 08 Oktober 2005. Merupakan anak kelima dari lima bersaudara. Menghabiskan masa kecil di Kecamatan Lubuk Sikaping, tinggal bersama keluarga hingga lulus Sekolah Menengah Atas/Kejuruan.
Riwayat pendidikan dimulai dari SDIT ATTIN SUMBAR LUBUK SIKAPING (tahun 2011–2017), MTsS HAJI MISKIN (tahun 2017–2020), MAS HAJI MISKIN (tahun 2020–2023), dan Sekolah Tinggi Teknologi Informasi NIIT Jakarta (tahun 2025).
	Saat ini, penulis aktif dalam kegiatan Unit Kegiatan Mahasiswa (UKM) Club Programming di kampus. Keterlibatan tersebut memberikan kesempatan kepada penulis untuk memperdalam pemahaman di bidang pemrograman serta semakin memperkuat keyakinan untuk berkarier di dunia Teknologi Informasi (TI). Setelah menyelesaikan pendidikan wajib, penulis melanjutkan studi di Sekolah Tinggi Teknologi Informasi NIIT pada Program Studi Teknik Informatika pada tahun ajaran 2025. Selama menempuh pendidikan, penulis aktif mengikuti berbagai kegiatan kampus yang bermanfaat dalam mengembangkan kemampuan soft skills sekaligus memperoleh pengalaman yang berharga. Dalam mengisi waktu luang selama masa perkuliahan, penulis juga aktif mengikuti berbagai seminar di bidang Teknologi Informasi (TI) guna menambah wawasan, pengetahuan, serta pengalaman.











PENULIS 2
Tio Kistianto

Tio Kistianto adalah laki-laki kelahiran Kota Bekasi pada tanggal 05 Oktober 2005. Merupakan anak pertama dari tiga bersaudara. Menghabiskan masa kecil di kota Jakarta Timur, tinggal bersama Orang Tua hingga lulus Sekolah Menengah Atas/Kejuruan.
Riwayat pendidikan dimulai dari SDN Duren Sawit 10 Pagi (tahun 2012 - 2018), SMPN 165 Jakarta (tahun 2018–2021), SMK Teratai Putih Jakarta (tahun 2021–2024), dan Sekolah Tinggi Teknologi Informasi NIIT Jakarta (tahun 2025).
Saat ini, penulis aktif dalam kegiatan Unit Kegiatan Mahasiswa (UKM) Club Programming di kampus. Keterlibatan tersebut memberikan kesempatan kepada penulis untuk memperdalam pemahaman di bidang pemrograman serta semakin memperkuat keyakinan untuk berkarier di dunia Teknologi Informasi (TI). Setelah menyelesaikan pendidikan wajib, penulis melanjutkan studi di Sekolah Tinggi Teknologi Informasi NIIT pada Program Studi Teknik Informatika pada tahun ajaran 2025.


