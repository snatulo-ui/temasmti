SMTI MODERN — WORDPRESS THEME
================================

Tema WordPress modern untuk SMK SMTI Banda Aceh.

INSTALASI
---------
1. Extract ZIP ini.
2. Salin folder "smti-modern" ke:
   wp-content/themes/
3. Masuk Dashboard WordPress > Appearance/Tampilan > Themes.
4. Aktifkan "SMTI Modern".
5. Buat halaman "Beranda" dan pilih sebagai Homepage:
   Settings > Reading > Your homepage displays > A static page.
6. Buat menu WordPress dan assign ke "Menu Utama".
7. Upload logo melalui Appearance > Customize > Site Identity.
8. Isi identitas dan teks homepage melalui Appearance > Customize > SMTI Modern.

STRUKTUR
--------
- Template halaman utama modular di template-parts/
- Header/footer terpisah
- Customizer untuk identitas sekolah dan hero
- Sidebar widget
- Menu utama dan footer
- Template Fullwidth, Layanan, PPDB, Galeri
- Responsive desktop/tablet/mobile
- Slider hero dengan transisi halus dan kontrol keyboard
- Animasi masuk saat scroll, otomatis nonaktif untuk preferensi reduced motion
- Navigasi mobile dan warna tema yang dapat diatur melalui Customizer
- Tidak wajib memakai page builder.

CATATAN GAMBAR
--------------
assets/images/hero-1.jpg, hero-2.jpg, hero-3.jpg, dan placeholder.jpg
adalah gambar placeholder. Ganti dengan foto asli sekolah untuk hasil final.

KONTEN DINAMIS
--------------
Berita membaca WordPress Posts.
Kategori "pengumuman" dipakai untuk bagian Pengumuman jika tersedia.
Untuk data PPDB/Agenda/Layanan yang lebih dinamis, bagian template dapat
dikembangkan menggunakan Custom Post Type atau plugin sesuai kebutuhan.

PENTING
-------
File assets/css/bootstrap.min.css adalah compatibility subset lokal agar tema
tidak bergantung pada CDN Bootstrap. Layout tema sudah berjalan dengan CSS
SMTI Modern. Jika ingin Bootstrap 5 penuh, file tersebut dapat diganti dengan
Bootstrap 5 resmi tanpa mengubah struktur template utama.
