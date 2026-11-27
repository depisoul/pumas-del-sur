<?php
/**
 * Opciones del Personalizador - Pumas del Sur
 *
 * @package PumasDelSur
 */

defined('ABSPATH') || exit;

function pumas_customize_register($wp_customize) {

    /* =========================================
       PANEL: SECCIÓN HERO
       ========================================= */
    $wp_customize->add_panel('pumas_hero_panel', array(
        'title'       => __('Sección Hero (Bienvenido)', 'pumas-del-sur'),
        'description' => __('Configurá el hero principal del sitio.', 'pumas-del-sur'),
        'priority'    => 30,
    ));

    // --- Contenido ---
    $wp_customize->add_section('pumas_hero_content', array(
        'title'    => __('Contenido', 'pumas-del-sur'),
        'panel'    => 'pumas_hero_panel',
        'priority' => 10,
    ));

    $campos = array(
        'pumas_hero_badge'         => array('default' => 'Asociación Civil',      'label' => 'Badge superior'),
        'pumas_hero_title'         => array('default' => 'Pumas del Sur',        'label' => 'Título principal'),
        'pumas_hero_subtitle'      => array('default' => 'Centro de Ayuda Integral a la Niñez y Adolescencia', 'label' => 'Subtítulo', 'type' => 'textarea'),
        'pumas_hero_description'   => array('default' => 'Trabajamos cada día para brindar contención, educación y esperanza a los chicos y chicas que más lo necesitan.', 'label' => 'Descripción breve', 'type' => 'textarea'),
        'pumas_hero_tarjeta_titulo'    => array('default' => 'Ayudá a un chico',   'label' => 'Tarjeta flotante - Título'),
        'pumas_hero_tarjeta_subtitulo' => array('default' => 'a cambiar su historia','label' => 'Tarjeta flotante - Subtítulo'),
        'pumas_hero_desde'        => array('default' => 'Desde 2003',           'label' => 'Badge naranja - Línea 1'),
        'pumas_hero_ubicacion'    => array('default' => 'Río Gallegos',          'label' => 'Badge naranja - Línea 2'),
    );

    foreach ($campos as $key => $campo) {
        $wp_customize->add_setting($key, array(
            'default'           => $campo['default'],
            'sanitize_callback' => 'sanitize_textarea_field',
            'transport'         => 'postMessage',
        ));
        $wp_customize->add_control($key, array(
            'label'   => $campo['label'],
            'section' => 'pumas_hero_content',
            'type'    => isset($campo['type']) ? $campo['type'] : 'text',
        ));
    }

    // --- Botones ---
    $wp_customize->add_section('pumas_hero_ctas', array(
        'title'    => __('Botones', 'pumas-del-sur'),
        'panel'    => 'pumas_hero_panel',
        'priority' => 20,
    ));

    $botones = array(
        'pumas_hero_cta_text'  => array('default' => 'Quiero colaborar', 'label' => 'Botón principal - Texto'),
        'pumas_hero_cta_url'   => array('default' => '#colaborar',       'label' => 'Botón principal - URL',    'sanitize' => 'esc_url_raw'),
        'pumas_hero_cta2_text' => array('default' => 'Conocenos',        'label' => 'Botón secundario - Texto'),
        'pumas_hero_cta2_url'  => array('default' => '#nosotros',        'label' => 'Botón secundario - URL',   'sanitize' => 'esc_url_raw'),
    );

    foreach ($botones as $key => $btn) {
        $sanitize = isset($btn['sanitize']) ? $btn['sanitize'] : 'sanitize_text_field';
        $wp_customize->add_setting($key, array(
            'default'           => $btn['default'],
            'sanitize_callback' => $sanitize,
            'transport'         => 'postMessage',
        ));
        $wp_customize->add_control($key, array(
            'label'   => $btn['label'],
            'section' => 'pumas_hero_ctas',
            'type'    => ($sanitize === 'esc_url_raw') ? 'url' : 'text',
        ));
    }

    // --- Estadísticas ---
    $wp_customize->add_section('pumas_hero_stats', array(
        'title'    => __('Estadísticas', 'pumas-del-sur'),
        'panel'    => 'pumas_hero_panel',
        'priority' => 25,
    ));

    $stats = array(
        'pumas_hero_stat_anios'      => array('default' => '+20',   'label' => 'Años de trabajo'),
        'pumas_hero_stat_chicos'     => array('default' => '+50',   'label' => 'Chicos atendidos'),
        'pumas_hero_stat_compromiso' => array('default' => '100%',  'label' => 'Compromiso'),
    );

    foreach ($stats as $key => $stat) {
        $wp_customize->add_setting($key, array(
            'default'           => $stat['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'postMessage',
        ));
        $wp_customize->add_control($key, array(
            'label'   => $stat['label'],
            'section' => 'pumas_hero_stats',
            'type'    => 'text',
        ));
    }

    // --- Imagen ---
    $wp_customize->add_section('pumas_hero_bg', array(
        'title'    => __('Imagen del Hero', 'pumas-del-sur'),
        'panel'    => 'pumas_hero_panel',
        'priority' => 30,
    ));

    $wp_customize->add_setting('pumas_hero_bg_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'pumas_hero_bg_image', array(
        'label'       => __('Imagen principal del Hero', 'pumas-del-sur'),
        'section'     => 'pumas_hero_bg',
        'description' =>__('Se muestra a la derecha del título. Si no cargás nada, aparece un placeholder.', 'pumas-del-sur'),
    )));

    /* =========================================
       SECCIÓN: HOME (debajo del Hero)
       ========================================= */

    $wp_customize->add_panel('pumas_home_panel', array(
        'title'       => __('Secciones del Home', 'pumas-del-sur'),
        'description' => __('Configurá las secciones que aparecen debajo del Hero en la página de inicio.', 'pumas-del-sur'),
        'priority'    => 35,
    ));

    // --- Presentación ---
    $wp_customize->add_section('pumas_home_intro', array(
        'title'    => __('Presentación', 'pumas-del-sur'),
        'panel'    => 'pumas_home_panel',
        'priority' => 10,
    ));

    $home_intro = array(
        'pumas_home_intro_titulo' => array('default' => 'Quiénes somos', 'label' => 'Título de la sección'),
        'pumas_home_intro_texto'  => array('default' => 'Somos una asociación civil que trabaja por los derechos de los chicos y chicas, brindándoles contención, educación y un espacio donde sentirse acompañados.', 'label' => 'Texto', 'type' => 'textarea'),
    );
    foreach ($home_intro as $key => $campo) {
        $wp_customize->add_setting($key, array('default' => $campo['default'], 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage'));
        $wp_customize->add_control($key, array('label' => $campo['label'], 'section' => 'pumas_home_intro', 'type' => isset($campo['type']) ? $campo['type'] : 'text'));
    }
    $wp_customize->add_setting('pumas_home_intro_imagen', array('default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'postMessage'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'pumas_home_intro_imagen', array('label' => __('Imagen de la sección', 'pumas-del-sur'), 'section' => 'pumas_home_intro')));

    // --- CTA Colaborar ---
    $wp_customize->add_section('pumas_home_cta', array(
        'title'    => __('CTA Colaborar (sección naranja)', 'pumas-del-sur'),
        'panel'    => 'pumas_home_panel',
        'priority' => 20,
    ));

    $home_cta = array(
        'pumas_home_cta_titulo' => array('default' => 'Cada aporte cuenta', 'label' => 'Título'),
        'pumas_home_cta_texto'  => array('default' => 'Ya sea con donaciones, voluntariado o difundiendo nuestro trabajo, podés marcar una diferencia real en la vida de un chico o chica.', 'label' => 'Texto', 'type' => 'textarea'),
        'pumas_home_cta_boton'  => array('default' => 'Quiero colaborar', 'label' => 'Texto del botón'),
        'pumas_home_cta_url'   => array('default' => '/ayudanos/', 'label' => 'URL del botón', 'sanitize' => 'esc_url_raw'),
    );
    foreach ($home_cta as $key => $campo) {
        $sanitize = isset($campo['sanitize']) ? $campo['sanitize'] : 'sanitize_text_field';
        $wp_customize->add_setting($key, array('default' => $campo['default'], 'sanitize_callback' => $sanitize, 'transport' => 'postMessage'));
        $wp_customize->add_control($key, array('label' => $campo['label'], 'section' => 'pumas_home_cta', 'type' => ($sanitize === 'esc_url_raw') ? 'url' : (isset($campo['type']) ? $campo['type'] : 'text')));
    }

    // --- Video ---
    $wp_customize->add_section('pumas_home_video', array(
        'title'    => __('Video del Home', 'pumas-del-sur'),
        'panel'    => 'pumas_home_panel',
        'priority' => 30,
    ));

    $wp_customize->add_setting('pumas_home_video_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('pumas_home_video_url', array(
        'label'       => __('URL del video (YouTube o Vimeo)', 'pumas-del-sur'),
        'description' => __('Pegá la URL de un video de YouTube o Vimeo. Se mostrará embebido en el home.', 'pumas-del-sur'),
        'section'     => 'pumas_home_video',
        'type'        => 'url',
    ));
}
add_action('customize_register', 'pumas_customize_register');