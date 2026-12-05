# Sistem Informasi Manajemen Inventaris Perangkat TI dan Auto-Discovery Perangkat Jaringan Berbasis SNMP

## 1. Konteks & Status Proyek
- Proyek ini sudah berjalan setengah jalan. SEBELUM menulis atau mengubah kode, selalu periksa struktur folder, file PHP, dan skema database yang sudah ada di workspace ini agar tidak merusak fitur yang telah dibuat.
- Target pengguna sistem: Manajemen inventaris aset TI, pemantauan/auto-discovery jaringan via SNMP, serta peminjaman perangkat untuk lingkungan kampus atau perusahaan.

## 2. Aturan Teknis Web (Wajib Dipatuhi)
- **Frontend:** HTML5, CSS3, dan Vanilla JavaScript (DILARANG menggunakan framework CSS/JS eksternal berat atau library build seperti React/Vue/Node.js kecuali aset lokal yang sudah ada di folder proyek).
- **Backend:** PHP Native (berjalan di lingkungan XAMPP) dan database MySQL (DILARANG menggunakan framework PHP seperti Laravel/CodeIgniter atau REST API eksternal).
- **Keamanan & Database:** Gunakan `mysqli` atau `PDO` dengan *Prepared Statements* untuk semua query database, serta `password_hash()` / `password_verify()` untuk autentikasi.
- **Fitur Utama:**
  1. **Landing Page** publik sebelum login.
  2. **Autentikasi:** Login dan Register dengan pemisahan hak akses 2 role (`admin` dan `user`).
  3. **Dashboard & Inventaris:** CRUD manajemen aset TI dan alur peminjaman perangkat.
  4. **SNMP & Auto-Discovery:** Pemindaian perangkat jaringan lokal menggunakan ekstensi `php_snmp` (OID standar seperti `sysName`, `sysDescr`, `sysUpTime`, dll.) dan penyimpanan hasil temuan ke database inventaris.

## 3. Aturan Penyusunan Laporan Proyek
- **Judul Resmi:** "Sistem Informasi Manajemen Inventaris Perangkat TI dan Auto-Discovery Perangkat Jaringan Berbasis SNMP"
- **Gaya Bahasa:** Bahasa Indonesia akademis baku sesuai PUEBI, objektif, dan hindari gaya bahasa terjemahan AI yang bertele-tele.
- **Sinkronisasi Kode:** Semua penjelasan alur sistem, nama tabel, atribut database, hingga tangkapan layar/kode di Bab 4–7 HARUS merujuk langsung pada kode aktual yang ada di folder proyek ini.
- **Struktur Bab Wajib:**
  - **Bab 1 Pendahuluan:** Fenomena, Masalah, Research Gap, Urgensi, Solusi.
  - **Bab 2 Konsep dan Analisis Sistem:** Pengertian Rancangan, Manajemen Inventaris Aset TI, SNMP, Auto-Discovery, PHP, MySQL, VS Code, JavaScript, Frontend, Backend, Flowchart, UML, XAMPP, ERD.
  - **Bab 3 Analisis Kebutuhan Sistem:** Kebutuhan Fungsional (Admin & User) dan Kebutuhan Non-Fungsional.
  - **Bab 4 Rancangan Sistem:** System Workflow, Flowchart, UML (Use Case, Activity, Sequence Diagram), dan ERD.
  - **Bab 5 Perancangan Basis Data:** Spesifikasi struktur tabel, tipe data, primary/foreign key, dan relasi antar tabel sesuai file SQL proyek.
  - **Bab 6 Rancangan Antarmuka:** Wireframe/mockup dan penjelasan tiap halaman (Landing Page, Login/Register, Dashboard Admin, Dashboard User, Auto-Discovery).
  - **Bab 7 Implementasi Sistem:** Spesifikasi lingkungan pengujian (XAMPP, ekstensi SNMP), implementasi basis data, potongan kode inti, dan pengujian fitur (Black-Box Testing).
  - **Bab 8 Penutup:** Kesimpulan dan Saran pengembangan.
- **Penyimpanan Draf:** Simpan draf laporan di dalam folder `/laporan/` terpisah per bab (misal: `bab1.md`, `bab2.md`, dst.) atau gunakan diagram berbasis teks (Mermaid/PlantUML) saat menyusun Flowchart, UML, dan ERD di Bab 4.