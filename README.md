# Proyek Infrastruktur High Availability Portal e-Learning Kampus (Paket D)

Dokumentasi implementasi klaster **Docker Swarm 2 Node** untuk layanan Portal e-Learning Kampus dengan isolasi jaringan *overlay*, pembatasan keamanan *firewall*, penempatan database persisten, uji beban (*stress test*), dan mekanisme pemulihan otomatis (*failover*).

## 1. Arsitektur & Spesifikasi Infrastruktur (Anggota 1)

| Komponen | Node Manager (`60200124162`) | Node Worker (`worker-lms`) |
| :--- | :--- | :--- |
| **Peran Swarm** | Manager (`Leader`) | Worker |
| **IP Internal (Host-Only)** | `192.168.56.101` (`enp0s3`) | `192.168.56.102` (`enp0s3`) |
| **Akses Internet (NAT)** | DHCP (`enp0s8`) | DHCP (`enp0s8`) |
| **Node Label** | `role=storage` | `role=worker` |
| **Jaringan Overlay** | `lms_overlay` (`driver: overlay`) | Terhubung ke `lms_overlay` |

* **Keamanan Firewall (`UFW`):** Akses publik hanya membuka port `22/tcp` (SSH) dan `4000/tcp` (Portal e-Learning). Port internal Docker Swarm (`2377/tcp`, `7946/tcp`, `7946/udp`, `4789/udp`) dibatasi khusus antar-IP `192.168.56.101` dan `192.168.56.102`.

## 2. Deployment Layanan & Aplikasi (Anggota 2)

* **Custom Web Portal:** `60200124162/elearning-portal:v1` (PHP 8.2 Apache + `mysqli`).
* **Database Persisten:** `mariadb:10.11` dengan volume `db_data` terkunci pada Manager (`node.labels.role == storage`).
* **Endpoint Publik:** `http://192.168.56.101:4000` dan `http://192.168.56.102:4000`.

## 3. Hasil Pengujian Beban, Scaling, & Failover (Anggota 3)

Pengujian dilakukan menggunakan **Apache Benchmark (`ab -n 1000 -c 50`)** pada konfigurasi 4 replika portal:

| Metrik Pengujian | Hasil Pengukuran | Keterangan |
| :--- | :--- | :--- |
| **Complete / Failed Requests** | `1.000` sukses / `0` gagal | `0%` error pada 50 pengguna bersamaan |
| **Throughput** | `363,03 req/detik` | Selesai dalam `2,755 detik` |
| **Waktu Respons Rata-Rata** | `137,729 ms` | Median `88 ms`, terlama `500 ms` |
| **Transfer Rate** | `1.012,16 KB/detik` | Stabil pada jaringan `lms_overlay` |

* **Hasil Uji Failover:** Saat `worker-lms` diubah menjadi `drain`, kontainer pada Worker otomatis berstatus `Shutdown` dan digantikan kontainer baru di `60200124162` tanpa memutus layanan database maupun akses portal.

## 4. Struktur File & Bukti (`bukti/`)

* `index.php`, `Dockerfile`, `stack.yml` — Kode aplikasi dan orkestrasi layanan Swarm.
* `bukti/` — Berisi tangkapan layar verifikasi node & label, aturan firewall UFW, status layanan `Running`, *load balancing* di browser, hasil `ab -n 1000 -c 50`, dan simulasi *failover*.
