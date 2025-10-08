# IoT Multi Sensor Dashboard

## 📌 Deskripsi Proyek

**IoT Multi Sensor Dashboard** adalah sistem **Internet of Things berbasis HTTP** yang terdiri dari dua perangkat sensor (Device 1 & Device 2) dan sebuah dashboard berbasis web (PHP + MySQL).

Sistem ini dirancang untuk **monitoring jarak, suhu, kelembaban**, serta **kontrol perangkat (LED TV)** secara real-time melalui dashboard admin.

### ✨ Fitur Utama

* **Device 1**

  * Sensor **HC-SR04** untuk pengukuran jarak.
  * Sensor **DHT22** untuk suhu & kelembaban.
  * **3 LED indikator** jarak (dekat, sedang, jauh).
  * **Buzzer** untuk peringatan.
  * **LED tambahan (TV)** yang dapat dikontrol dari dashboard admin.

* **Device 2**

  * Sensor **HC-SR04** untuk pengukuran jarak.
  * **3 LED indikator** jarak (dekat, sedang, jauh).
  * **Buzzer** untuk peringatan.

* **Dashboard Web**

  * Role: **Admin, Dosen, Mahasiswa**.
  * Monitoring data sensor secara real-time.
  * Kontrol LED TV dari dashboard admin.
  * Logging akses API & data sensor.

---

## 🏗 Arsitektur Sistem

```mermaid
flowchart LR
    subgraph Device_1 [Device 1]
        HC1[HC-SR04] --> MCU1[ESP/MCU]
        DHT22 --> MCU1
        MCU1 --> LED1[LED Jarak]
        MCU1 --> BZ1[Buzzer]
        MCU1 --> TV1[LED TV]
    end

    subgraph Device_2 [Device 2]
        HC2[HC-SR04] --> MCU2[ESP/MCU]
        MCU2 --> LED2[LED Jarak]
        MCU2 --> BZ2[Buzzer]
    end

    MCU1 -->|HTTP POST| API[PHP API]
    MCU2 -->|HTTP POST| API

    API --> DB[(MySQL Database)]
    API --> Log[log_api.php]

    DB --> Admin[Dashboard Admin]
    DB --> Dosen[Dashboard Dosen]
    DB --> Mahasiswa[Dashboard Mahasiswa]

    Admin -->|Kontrol LED TV| MCU1
```

---

## 📂 Struktur Project

```
IoT-MultiSensorDashboard/
│── api.php          # API utama untuk data jarak
│── apisuhu.php      # API khusus suhu & kelembaban
│── log_api.php      # Logging API
│── db.php           # Config DB (private, ignored by git)
│── db.example.php   # Template DB config (safe for repo)
│── admin_index.php  # Dashboard Admin
│── dosen_index.php  # Dashboard Dosen
│── mahasiswa_index.php # Dashboard Mahasiswa
│── assets/images    # (opsional) CSS/JS/Image
│── README.md        # Dokumentasi proyek
│── .gitignore       # Ignore file sensitif
```

---

## ⚙️ Instalasi & Setup

### 1. Clone Repo

```bash
git clone https://github.com/HibbanRdn/IoT-MultiSensorDashboard.git
cd IoT-MultiSensorDashboard
```

### 2. Setup Database

* Buat database baru, contoh: `iot_db`.
* Import file SQL (jika tersedia).

### 3. Konfigurasi Database

* Copy `db.example.php` menjadi `db.php`:

  ```bash
  cp db.example.php db.php
  ```
* Edit `db.php` isi sesuai kredensial database Anda.

### 4. Jalankan Project

* Letakkan project di folder server lokal (misalnya `htdocs` pada XAMPP/Laragon).
* Akses dashboard melalui:

  ```
  http://localhost/IoT-MultiSensorDashboard/admin_index.php
  ```

---

## 📡 Dokumentasi API

### 🔹 1. `api.php`

* **Method**: `POST`
* **Parameter**:

  * `device_id` → ID perangkat (1/2)
  * `distance` → hasil pengukuran jarak (cm)
* **Response**:

```json
{
  "status": "success",
  "device": 1,
  "distance": 23,
  "control": {
    "tv_led": 1,
    "buzzer": 0
  }
}
```

### 🔹 2. `apisuhu.php`

* **Method**: `POST`
* **Parameter**:

  * `device_id` → ID perangkat
  * `temperature` → suhu (°C)
  * `humidity` → kelembaban (%)
* **Response**:

```json
{
  "status": "success",
  "device": 1,
  "temperature": 28.5,
  "humidity": 60
}
```

### 🔹 3. `log_api.php`

* Menyimpan riwayat request API (device, waktu, data).

---

## 👥 Role Dashboard

* **Admin** → full access + kontrol LED TV.
* **Dosen** → lihat data sensor, tanpa kontrol.
* **Mahasiswa** → lihat data sensor, tanpa kontrol.

---

## 🛡️ Keamanan

* `db.php` diabaikan oleh git (.gitignore).
* Template `db.example.php` disediakan untuk memudahkan setup tanpa membocorkan kredensial.

---

## 📜 License

Proyek ini menggunakan lisensi **MIT**.
Bebas digunakan, dimodifikasi, dan dikembangkan lebih lanjut untuk tujuan pembelajaran maupun riset.
