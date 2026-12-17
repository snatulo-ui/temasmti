<?php
if (!defined('ABSPATH')) exit;

function smti_sanitize_checkbox($checked) {
    return (isset($checked) && true === (bool) $checked) ? true : false;
}

function smti_sanitize_select($input, $setting) {
    $input = sanitize_key($input);
    $choices = $setting->manager->get_control($setting->id)->choices;
    return array_key_exists($input, $choices) ? $input : $setting->default;
}

function smti_customize_register($wp_customize) {

    // =========================================================================
    // PANEL UTAMA: PENGATURAN TEMA LENGKAP
    // =========================================================================
    $wp_customize->add_panel('srtema_panel', array(
        'title'       => __('Pengaturan Tema Lengkap', 'smti-modern'),
        'description' => __('Kelola identitas, warna, header, model navigasi, hero slider, seksi beranda, dan footer dari sini.', 'smti-modern'),
        'priority'    => 10,
    ));

    // =========================================================================
    // 1. IDENTITAS & KONTAK SEKOLAH
    // =========================================================================
    $wp_customize->add_section('smti_identity', array(
        'title'    => __('Identitas & Kontak', 'smti-modern'),
        'panel'    => 'srtema_panel',
        'priority' => 10,
    ));

    $identity_settings = array(
        'smti_school_name'    => array('Nama Sekolah', 'SMK SMTI', 'text'),
        'smti_school_city'    => array('Kota', 'BANDA ACEH', 'text'),
        'smti_school_tagline' => array('Subjudul / Tagline Header', 'Sekolah Vokasi Industri Modern', 'text'),
        'smti_phone'          => array('Nomor Telepon', '+62 8xx-xxxx-xxxx', 'text'),
        'smti_email'          => array('Email', 'info@smksmtiaceh.sch.id', 'text'),
        'smti_address'        => array('Alamat', 'Jl. Tgk. Chik Ditiro No. 1, Banda Aceh, Aceh', 'textarea'),
        'smti_footer_text'    => array('Teks Tentang di Footer', 'Menyiapkan generasi kompeten untuk Indonesia maju.', 'textarea'),
    );
    foreach ($identity_settings as $id => $data) {
        $wp_customize->add_setting($id, array(
            'default'           => $data[1],
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control($id, array(
            'label'   => $data[0],
            'section' => 'smti_identity',
            'type'    => $data[2],
        ));
    }

    // =========================================================================
    // 2. WARNA & TAMPILAN GLOBAL
    // =========================================================================
    $wp_customize->add_section('srtema_colors_section', array(
        'title'    => __('Warna & Tampilan Global', 'smti-modern'),
        'panel'    => 'srtema_panel',
        'priority' => 20,
    ));

    $colors = array(
        'srtema_primary_color'   => array('Warna Utama (Primary)', '#0b4fa8'),
        'srtema_secondary_color' => array('Warna Aksen (Secondary / Kuning)', '#f4b400'),
        'srtema_header_bg'       => array('Latar Belakang Header', '#ffffff'),
        'srtema_nav_text_color'  => array('Warna Teks Navigasi', '#172033'),
        'srtema_footer_bg'       => array('Latar Belakang Footer', '#0b2239'),
    );
    foreach ($colors as $id => $data) {
        $wp_customize->add_setting($id, array(
            'default'           => $data[1],
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $id, array(
            'label'   => $data[0],
            'section' => 'srtema_colors_section',
        )));
    }

    // =========================================================================
    // 3. HEADER & MODEL NAVIGASI
    // =========================================================================
    $wp_customize->add_section('srtema_header_section', array(
        'title'    => __('Header & Model Navigasi', 'smti-modern'),
        'panel'    => 'srtema_panel',
        'priority' => 30,
    ));

    $wp_customize->add_setting('srtema_show_topbar', array(
        'default'           => true,
        'sanitize_callback' => 'smti_sanitize_checkbox',
    ));
    $wp_customize->add_control('srtema_show_topbar', array(
        'label'   => __('Tampilkan Topbar (Info Atas)', 'smti-modern'),
        'section' => 'srtema_header_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('srtema_topbar_label', array(
        'default'           => '◉ Kementerian Perindustrian RI',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('srtema_topbar_label', array(
        'label'   => __('Teks Kiri Topbar', 'smti-modern'),
        'section' => 'srtema_header_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('srtema_nav_layout', array(
        'default'           => 'classic',
        'sanitize_callback' => 'smti_sanitize_select',
    ));
    $wp_customize->add_control('srtema_nav_layout', array(
        'label'   => __('Model / Posisi Navigasi', 'smti-modern'),
        'section' => 'srtema_header_section',
        'type'    => 'select',
        'choices' => array(
            'classic' => __('Klasik (Logo Kiri, Menu Kanan)', 'smti-modern'),
            'center'  => __('Tengah (Logo Atas, Menu Bawah Tengah)', 'smti-modern'),
            'split'   => __('Solid Bar (Logo Kiri, Bar Menu Berwarna)', 'smti-modern'),
        ),
    ));

    $wp_customize->add_setting('srtema_sticky_header', array(
        'default'           => true,
        'sanitize_callback' => 'smti_sanitize_checkbox',
    ));
    $wp_customize->add_control('srtema_sticky_header', array(
        'label'   => __('Aktifkan Sticky Header (Menempel saat scroll)', 'smti-modern'),
        'section' => 'srtema_header_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('srtema_show_search', array(
        'default'           => true,
        'sanitize_callback' => 'smti_sanitize_checkbox',
    ));
    $wp_customize->add_control('srtema_show_search', array(
        'label'   => __('Tampilkan Tombol Pencarian di Header', 'smti-modern'),
        'section' => 'srtema_header_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('srtema_header_cta_text', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('srtema_header_cta_text', array(
        'label'       => __('Teks Tombol CTA Header (opsional)', 'smti-modern'),
        'description' => __('Kosongkan jika tidak ingin menampilkan tombol.', 'smti-modern'),
        'section'     => 'srtema_header_section',
        'type'        => 'text',
    ));

    $wp_customize->add_setting('srtema_header_cta_url', array(
        'default'           => home_url('/ppdb/'),
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('srtema_header_cta_url', array(
        'label'   => __('Link Tombol CTA Header', 'smti-modern'),
        'section' => 'srtema_header_section',
        'type'    => 'url',
    ));

    // =========================================================================
    // 4. PENGATURAN HERO SLIDER (HINGGA 20 SLIDE DENGAN TOMBOL +)
    // =========================================================================
    $wp_customize->add_section('srtema_slider_section', array(
        'title'       => __('Pengaturan Hero Slider', 'smti-modern'),
        'description' => __('Atur hingga 20 slide. Gunakan tombol "+ Tambah Slide" untuk menambah slot slide.', 'smti-modern'),
        'panel'       => 'srtema_panel',
        'priority'    => 40,
    ));

    $wp_customize->add_setting('srtema_slider_autoplay', array(
        'default'           => true,
        'sanitize_callback' => 'smti_sanitize_checkbox',
    ));
    $wp_customize->add_control('srtema_slider_autoplay', array(
        'label'   => __('Aktifkan Autoplay Slider', 'smti-modern'),
        'section' => 'srtema_slider_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('srtema_slider_interval', array(
        'default'           => 5000,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('srtema_slider_interval', array(
        'label'       => __('Kecepatan Pindah Slide (milidetik)', 'smti-modern'),
        'description' => __('Contoh: 5000 = 5 detik', 'smti-modern'),
        'section'     => 'srtema_slider_section',
        'type'        => 'number',
    ));

    // Jumlah slide aktif (1 sampai 20), dikendalikan oleh tombol + / -
    $wp_customize->add_setting('srtema_slider_count', array(
        'default'           => 3,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('srtema_slider_count', array(
        'label'       => __('Jumlah Slide Aktif (1–20)', 'smti-modern'),
        'section'     => 'srtema_slider_section',
        'type'        => 'number',
        'input_attrs' => array('min' => 1, 'max' => 20, 'step' => 1),
    ));

    $default_slides = array(
        1 => array(
            'badge' => 'SMK SMTI BANDA ACEH',
            'title' => 'Mencetak Generasi Unggul, Siap Kerja, Berdaya Saing di Dunia Industri',
            'desc'  => 'Pendidikan vokasi berkualitas dengan kurikulum industri dan fasilitas praktik yang modern.',
            'btn'   => 'Kenali Kami',
            'url'   => home_url('/profil/'),
        ),
        2 => array(
            'badge' => 'FASILITAS MODERN',
            'title' => 'Laboratorium & Workshop Berstandar Industri Nasional',
            'desc'  => 'Mendukung pembelajaran berbasis praktik nyata untuk kesiapan kerja lulusan.',
            'btn'   => 'Lihat Kompetensi',
            'url'   => home_url('/#kompetensi'),
        ),
        3 => array(
            'badge' => 'PPDB / SPMB',
            'title' => 'Bergabung Bersama Kami Membangun Masa Depan Industri',
            'desc'  => 'Informasi pendaftaran peserta didik baru, jalur seleksi, dan jadwal penting.',
            'btn'   => 'Info PPDB',
            'url'   => home_url('/ppdb/'),
        ),
    );

    for ($i = 1; $i <= 20; $i++) {
        $d = isset($default_slides[$i]) ? $default_slides[$i] : array(
            'badge' => '',
            'title' => '',
            'desc'  => '',
            'btn'   => '',
            'url'   => '',
        );
        $default_img = ($i <= 3) ? get_template_directory_uri() . "/assets/images/hero-{$i}.jpg" : '';

        $wp_customize->add_setting("srtema_slide_{$i}_header", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control(new WP_Customize_Control($wp_customize, "srtema_slide_{$i}_header", array(
            'label'       => sprintf(__('— SLIDE %d —', 'smti-modern'), $i),
            'section'     => 'srtema_slider_section',
            'type'        => 'hidden',
        )));

        $wp_customize->add_setting("srtema_slide_{$i}_image", array(
            'default'           => $default_img,
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "srtema_slide_{$i}_image", array(
            'label'   => sprintf(__('Gambar Slide %d', 'smti-modern'), $i),
            'section' => 'srtema_slider_section',
        )));

        $wp_customize->add_setting("srtema_slide_{$i}_badge", array(
            'default'           => $d['badge'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("srtema_slide_{$i}_badge", array(
            'label'   => sprintf(__('Badge Slide %d', 'smti-modern'), $i),
            'section' => 'srtema_slider_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("srtema_slide_{$i}_title", array(
            'default'           => $d['title'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("srtema_slide_{$i}_title", array(
            'label'   => sprintf(__('Judul Slide %d', 'smti-modern'), $i),
            'section' => 'srtema_slider_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("srtema_slide_{$i}_desc", array(
            'default'           => $d['desc'],
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("srtema_slide_{$i}_desc", array(
            'label'   => sprintf(__('Deskripsi Slide %d', 'smti-modern'), $i),
            'section' => 'srtema_slider_section',
            'type'    => 'textarea',
        ));

        $wp_customize->add_setting("srtema_slide_{$i}_btn_text", array(
            'default'           => $d['btn'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("srtema_slide_{$i}_btn_text", array(
            'label'   => sprintf(__('Teks Tombol Slide %d', 'smti-modern'), $i),
            'section' => 'srtema_slider_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("srtema_slide_{$i}_btn_url", array(
            'default'           => $d['url'],
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("srtema_slide_{$i}_btn_url", array(
            'label'   => sprintf(__('Link Tombol Slide %d', 'smti-modern'), $i),
            'section' => 'srtema_slider_section',
            'type'    => 'url',
        ));
    }


    // =========================================================================
    $wp_customize->add_section('smti_home', array(
        'title'    => __('Pengaturan Seksi Beranda', 'smti-modern'),
        'panel'    => 'srtema_panel',
        'priority' => 50,
    ));

    $sections = array(
        'hero'              => 'Hero Slider',
        'sambutan'          => 'Sambutan Kepala Sekolah',
        'kompetensi'        => 'Jurusan / Kompetensi Keahlian',
        'statistik'         => 'Statistik Sekolah',
        'berita_pengumuman' => 'Berita & Pengumuman',
        'agenda'            => 'Agenda Kegiatan',
        'layanan'           => 'Layanan Publik',
        'galeri_video'      => 'Galeri Foto & Video',
        'partner_cta'       => 'Partner Industri & CTA',
    );
    foreach ($sections as $slug => $label) {
        $wp_customize->add_setting("srtema_show_sec_{$slug}", array(
            'default'           => true,
            'sanitize_callback' => 'smti_sanitize_checkbox',
        ));
        $wp_customize->add_control("srtema_show_sec_{$slug}", array(
            'label'   => sprintf(__('Tampilkan Seksi: %s', 'smti-modern'), $label),
            'section' => 'smti_home',
            'type'    => 'checkbox',
        ));
    }

    $wp_customize->add_setting('smti_cta_title', array(
        'default'           => 'Penerimaan Peserta Didik Baru Tahun Ajaran 2026/2027',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('smti_cta_title', array(
        'label'   => __('Judul CTA Bawah', 'smti-modern'),
        'section' => 'smti_home',
        'type'    => 'text',
    ));

    // =========================================================================
    // 6. FOOTER & SOSIAL MEDIA
    // =========================================================================
    $wp_customize->add_section('srtema_footer_section', array(
        'title'    => __('Footer & Sosial Media', 'smti-modern'),
        'panel'    => 'srtema_panel',
        'priority' => 60,
    ));

    $wp_customize->add_setting('srtema_footer_copyright', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('srtema_footer_copyright', array(
        'label'       => __('Teks Copyright Custom (opsional)', 'smti-modern'),
        'description' => __('Kosongkan untuk format otomatis © Tahun Nama Sekolah.', 'smti-modern'),
        'section'     => 'srtema_footer_section',
        'type'        => 'text',
    ));

    $socials = array('facebook', 'instagram', 'youtube', 'tiktok');
    foreach ($socials as $social) {
        $wp_customize->add_setting("srtema_social_{$social}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("srtema_social_{$social}", array(
            'label'   => sprintf(__('URL %s', 'smti-modern'), ucfirst($social)),
            'section' => 'srtema_footer_section',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'smti_customize_register');

function srtema_customizer_css() {
    $primary   = get_theme_mod('srtema_primary_color', '#0b4fa8');
    $secondary = get_theme_mod('srtema_secondary_color', '#f4b400');
    $header_bg = get_theme_mod('srtema_header_bg', '#ffffff');
    $nav_color = get_theme_mod('srtema_nav_text_color', '#172033');
    $footer_bg = get_theme_mod('srtema_footer_bg', '#0b2239');
    ?>
    <style type="text/css">
        :root {
            --sr-primary: <?php echo esc_attr($primary); ?>;
            --sr-secondary: <?php echo esc_attr($secondary); ?>;
        }
        .site-header { background-color: <?php echo esc_attr($header_bg); ?>; }
        .site-header .main-navigation a { color: <?php echo esc_attr($nav_color); ?>; }
        .site-header.nav-split .main-navigation { background-color: var(--sr-primary); border-radius: 6px; padding: 4px 12px; }
        .site-header.nav-split .main-navigation a { color: #ffffff; }
        .site-footer { background-color: <?php echo esc_attr($footer_bg); ?>; }
        .btn-yellow { background-color: var(--sr-secondary); }
    </style>
    <?php
}
add_action('wp_head', 'srtema_customizer_css');


function srtema_customize_controls_enqueue() {
    wp_enqueue_script(
        'srtema-customizer-slider',
        get_template_directory_uri() . '/assets/js/customizer-slider.js',
        array('jquery', 'customize-controls'),
        '1.0.0',
        true
    );
}
add_action('customize_controls_enqueue_scripts', 'srtema_customize_controls_enqueue');
