# PGWEB Acara 12 — WebGIS CCTV Samarinda

Pengembangan source code Acara 11 untuk menampilkan titik CCTV Samarinda dari MySQL melalui GeoServer WMS di atas OpenStreetMap.

## Menjalankan
1. Ekstrak folder Acara12 ke folder www WAMP, misalnya C:\wamp64\www\Acara12.
2. Aktifkan WAMP dan GeoServer pada komputer yang sama.
3. Pastikan layer PGWEB_ACARA12:cctv_samarinda dapat ditampilkan pada Layer Preview GeoServer.
4. Buka http://localhost/Acara12/ melalui browser. Jika Apache memakai port lain, sesuaikan URL.
5. Pastikan koneksi internet aktif untuk memuat Leaflet dan basemap OpenStreetMap.

## Konfigurasi
- Alamat WMS: http://localhost:8080/geoserver/PGWEB_ACARA12/wms
- Nama layer: PGWEB_ACARA12:cctv_samarinda
- Style mengikuti default style layer GeoServer.
- Tampilan awal mencakup tujuh titik CCTV yang diberikan.
- Kontrol layer, legenda GeoServer, dan skala dipertahankan dari Acara 11.
- Layer SHP dapat ditambahkan pada bagian komentar yang disediakan di index.html, kemudian didaftarkan pada overlayMaps dan daftarLayer untuk legenda.

Data CCTV dimuat langsung dari GeoServer; tidak ada data titik contoh yang ditanam di HTML. Basemap memerlukan internet, dan GeoServer harus aktif agar titik dan legenda muncul. Source code ini belum diuji terhadap GeoServer lokal pengguna dari lingkungan pembuatannya.
