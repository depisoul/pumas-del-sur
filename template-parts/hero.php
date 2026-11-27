<?php
/**
 * Sección Hero / Bienvenido
 * Editable desde: Apariencia > Personalizar > Sección Hero
 *
 * @package PumasDelSur
 */

 $hero_title       = get_theme_mod('pumas_hero_title', 'Pumas del Sur');
 $hero_subtitle    = get_theme_mod('pumas_hero_subtitle', 'Centro de Ayuda Integral a la Niñez y Adolescencia');
 $hero_description = get_theme_mod('pumas_hero_description', 'Trabajamos cada día para brindar contención, educación y esperanza a los chicos y chicas que más lo necesitan.');
 $hero_cta_text    = get_theme_mod('pumas_hero_cta_text', 'Quiero colaborar');
 $hero_cta_url     = get_theme_mod('pumas_hero_cta_url', '#colaborar');
 $hero_cta2_text   = get_theme_mod('pumas_hero_cta2_text', 'Conocenos');
 $hero_cta2_url    = get_theme_mod('pumas_hero_cta2_url', '#nosotros');
 $hero_bg_image    = get_theme_mod('pumas_hero_bg_image', '');
 $hero_anios        = get_theme_mod('pumas_hero_stat_anios', '+20');
 $hero_chicos       = get_theme_mod('pumas_hero_stat_chicos', '+50');
 $hero_compromiso   = get_theme_mod('pumas_hero_stat_compromiso', '100%');
 $hero_badge        = get_theme_mod('pumas_hero_badge', 'Asociación Civil');
 $hero_desde        = get_theme_mod('pumas_hero_desde', 'Desde 2003');
 $hero_ubicacion    = get_theme_mod('pumas_hero_ubicacion', 'Río Gallegos');
 $hero_tarjeta_titulo   = get_theme_mod('pumas_hero_tarjeta_titulo', 'Ayudá a un chico');
 $hero_tarjeta_subtitulo = get_theme_mod('pumas_hero_tarjeta_subtitulo', 'a cambiar su historia');
?>

<section id="bienvenido" class="relative min-h-screen flex items-center overflow-hidden">

    <!-- Fondo cálido -->
    <div class="absolute inset-0 bg-gradient-to-br from-puma-cream via-white to-orange-50"></div>

    <!-- Formas decorativas -->
    <div class="absolute top-20 -right-32 w-[400px] h-[400px] bg-puma-coral/8 rounded-full blur-[100px] animate-blob" aria-hidden="true"></div>
    <div class="absolute bottom-20 -left-32 w-[350px] h-[350px] bg-amber-300/10 rounded-full blur-[100px] animate-blob animation-delay-2000" aria-hidden="true"></div>
    <div class="absolute top-1/2 left-1/3 w-[250px] h-[250px] bg-orange-200/15 rounded-full blur-[80px] animate-blob animation-delay-4000" aria-hidden="true"></div>

    <!-- Patrón sutil -->
    <div class="absolute inset-0 opacity-[0.015]" aria-hidden="true"
         style="background-image: radial-gradient(circle, #f97316 1px, transparent 1px); background-size: 40px 40px;"></div>

    <!-- Contenido -->
    <div class="relative z-10 max-w-7xl mx-auto px-6 py-32 grid lg:grid-cols-2 gap-12 lg:gap-16 items-center w-full">

        <!-- Texto -->
        <div class="order-2 lg:order-1">

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-puma-coral/10 border border-puma-coral/20 mb-8 hero-reveal">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-puma-coral opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-puma-coral"></span>
                </span>
                <span class="text-xs font-semibold uppercase tracking-widest text-puma-coral">
                    <?php echo esc_html($hero_badge); ?>
                </span>
            </div>

            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight leading-[1.05] mb-6 hero-reveal" style="animation-delay: 100ms;">
                <span class="block text-puma-dark"><?php echo esc_html($hero_title); ?></span>
            </h1>

            <p class="text-lg md:text-xl font-normal text-puma-muted max-w-lg mb-4 leading-relaxed hero-reveal" style="animation-delay: 200ms;">
                <?php echo esc_html($hero_subtitle); ?>
            </p>
            <p class="text-base font-normal text-stone-400 max-w-lg mb-10 leading-relaxed hero-reveal" style="animation-delay: 250ms;">
                <?php echo esc_html($hero_description); ?>
            </p>

            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 hero-reveal" style="animation-delay: 350ms;">
                <a href="<?php echo esc_url($hero_cta_url); ?>"
                   class="group inline-flex items-center gap-2.5 px-7 py-3.5 bg-puma-coral text-white font-semibold text-sm rounded-full hover:bg-puma-coral transition-all duration-300 shadow-lg shadow-puma-coral/25 hover:shadow-puma-coral/40 hover:-translate-y-0.5">
                    <?php echo esc_html($hero_cta_text); ?>
                    <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                <a href="<?php echo esc_url($hero_cta2_url); ?>"
                   class="inline-flex items-center gap-2 px-7 py-3.5 bg-white text-puma-dark font-semibold text-sm rounded-full border border-stone-200 hover:border-puma-coral/40 hover:bg-puma-cream transition-all duration-300 shadow-sm">
                    <?php echo esc_html($hero_cta2_text); ?>
                </a>
            </div>

            <div class="flex items-center gap-8 mt-12 pt-8 border-t border-stone-200/60 hero-reveal" style="animation-delay: 450ms;">
                <div>
                    <span class="block text-2xl font-bold text-puma-dark"><?php echo esc_html($hero_anios); ?></span>
                    <span class="text-xs font-medium text-stone-400 uppercase tracking-wider">Años</span>
                </div>
                <div class="w-px h-10 bg-stone-200"></div>
                <div>
                    <span class="block text-2xl font-bold text-puma-dark"><?php echo esc_html($hero_chicos); ?></span>
                    <span class="text-xs font-medium text-stone-400 uppercase tracking-wider">Chicos</span>
                </div>
                <div class="w-px h-10 bg-stone-200"></div>
                <div>
                    <span class="block text-2xl font-bold text-puma-dark"><?php echo esc_html($hero_compromiso); ?></span>
                    <span class="text-xs font-medium text-stone-400 uppercase tracking-wider">Compromiso</span>
                </div>
            </div>
        </div>

        <!-- Imagen -->
        <div class="order-1 lg:order-2 hero-reveal" style="animation-delay: 200ms;">
            <div class="relative">
                <?php if ($hero_bg_image) : ?>
                <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-orange-900/10 aspect-[4/5] max-w-md mx-auto lg:max-w-none">
                    <img src="<?php echo esc_url($hero_bg_image); ?>" alt="<?php echo esc_attr($hero_title); ?>" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
                </div>
                <?php else : ?>
                <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-orange-900/10 aspect-[4/5] max-w-md mx-auto lg:max-w-none bg-stone-100">
                    <div class="w-full h-full flex items-center justify-center">
                        <span class="text-stone-300 text-sm">Imagen desde el Personalizador</span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Tarjeta flotante -->
                <div class="absolute -bottom-6 -left-6 sm:-left-10 bg-white rounded-2xl p-4 pr-6 shadow-xl shadow-stone-900/10 border border-stone-100 hero-reveal" style="animation-delay: 600ms;">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-puma-coral/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-puma-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-puma-dark leading-tight"><?php echo esc_html($hero_tarjeta_titulo); ?></p>
                            <p class="text-xs text-stone-400"><?php echo esc_html($hero_tarjeta_subtitulo); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Badge superior -->
                <div class="absolute -top-4 -right-4 sm:-right-8 bg-puma-coral text-white rounded-2xl px-4 py-3 shadow-lg shadow-puma-coral/30 hero-reveal" style="animation-delay: 700ms;">
                    <p class="text-xs font-bold uppercase tracking-wider"><?php echo esc_html($hero_desde); ?></p>
                    <p class="text-[10px] font-medium text-white/70"><?php echo esc_html($hero_ubicacion); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>