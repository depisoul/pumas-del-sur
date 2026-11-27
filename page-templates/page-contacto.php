<?php
/**
 * Template: Contacto
 *
 * @package PumasDelSur
 */

/*
 * Template Name: Contacto
 */

get_header();

 $contacto_tel    = get_theme_mod('pumas_contacto_tel', '');
 $contacto_email  = get_theme_mod('pumas_contacto_email', '');
 $contacto_dir    = get_theme_mod('pumas_contacto_direccion', '');
 $contacto_maps   = get_theme_mod('pumas_contacto_maps', '');
?>

<section class="pt-32 pb-20 bg-white">
    <div class="bg-gradient-to-b from-pumas-crema to-white pt-20 pb-16 border-b border-stone-100">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-widest text-pumas-naranja mb-4">Escribinos</p>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-pumas-texto mb-4"><?php the_title(); ?></h1>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-16">
        <div class="grid lg:grid-cols-5 gap-12">
            <!-- Formulario (Contact Form 7 o WPForms) -->
            <div class="lg:col-span-3">
                <?php the_content(); ?>
            </div>

            <!-- Info de contacto -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-stone-50 rounded-2xl p-6 border border-stone-100 space-y-5">
                    <?php if ($contacto_dir) : ?>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-pumas-naranja/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-pumas-naranja" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div><p class="text-sm font-semibold text-pumas-texto">Dirección</p><p class="text-sm text-stone-400"><?php echo esc_html($contacto_dir); ?></p></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($contacto_tel) : ?>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-pumas-naranja/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-pumas-naranja" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div><p class="text-sm font-semibold text-pumas-texto">Teléfono</p><p class="text-sm text-stone-400"><?php echo esc_html($contacto_tel); ?></p></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($contacto_email) : ?>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-pumas-naranja/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-pumas-naranja" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div><p class="text-sm font-semibold text-pumas-texto">Email</p><p class="text-sm text-stone-400"><?php echo esc_html($contacto_email); ?></p></div>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ($contacto_maps) : ?>
                <div class="rounded-2xl overflow-hidden border border-stone-200">
                    <?php echo wp_kses_post($contacto_maps); ?>
                </div>
                <?php else : ?>
                <div class="bg-stone-100 rounded-2xl aspect-video flex items-center justify-center border border-stone-200">
                    <span class="text-sm text-stone-400">Mapa — configurable desde el Personalizador</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>