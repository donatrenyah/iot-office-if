Web ini menggunakan PHP Native

# FIRST THING

* Do Import/Restore dbdeteksi.sql if not exist
* open koneksi.php and change connection settings according to your mysql connection
* run start-server to run your web to http://localhost:8000
* cek folder "sample code iot utk melihat contoh kode iot utk pengiriman data sensor dan menerima perintah kontrol"

# PANDUAN
* url kirim nilai sensor http://localhost:8000/kirimnilai.php?gas=99&suhu=100
* url baca perintah kontrol http://localhost:8000/bacalamp1.php
* url baca perintah kontrol http://localhost:8000/bacaautomation.php