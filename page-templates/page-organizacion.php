<?php
/**
 * Template: Organización (con sub-páginas)
 * Asignar esta plantilla desde el editor de la página "Organización"
 *
 * @package PumasDelSur
 */

/*
 * Template Name: Organización
 */

get_header();

// Obtener sub-páginas hijas
 $sub_pages = get_pages(array(
    'child_of'    => get_the_ID(),
    'sort_column' => 'menu_order',
    'parent'      => get_the_ID(),
));

// Iconos para cada sub-página
 $iconos = array(
    'jardin-de-infantes' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>',
    'casa-del-nino'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
    'jovenes'            => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
    'administracion'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
    'cocina'             => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
);
 $icono_default = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>';
?>

<section class="pt-32 pb-20 bg-white">
    <!-- Header -->
    <div class="bg-gradient-to-b from-pumas-crema to-white pt-20 pb-16 border-b border-stone-100">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-widest text-pumas-naranja mb-4">Cómo trabajamos</p>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-pumas-texto mb-4"><?php the_title(); ?></h1>
        </div>
    </div>

    <!-- Contenido editable -->
    <div class="max-w-4xl mx-auto px-6 py-12">
        <div class="prose prose-lg max-w-none text-pumas-secundario leading-relaxed">
            <?php the_content(); ?>
        </div>
    </div>

    <!-- Tarjetas de sub-páginas -->
    <?php if ($sub_pages) : ?>
    <div class="max-w-6xl mx-auto px-6 pb-16">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($sub_pages as $sub) :
                $slug = $sub->post_name;
                $icono_path = isset($iconos[$slug]) ? $iconos[$slug] : $icono_default;
            ?>
            <a href="<?php echo get_permalink($sub->ID); ?>"
               class="group bg-white rounded-2xl border border-stone-200 p-6 hover:border-pumas-naranja/30 hover:shadow-lg hover:shadow-pumas-naranja/5 transition-all duration-300 hover:-translate-y-1">
                <div class="w-12 h-12 rounded-xl bg-pumas-naranja/10 flex items-center justify-center mb-5 group-hover:bg-pumas-naranja/20 transition-colors">
                    <svg class="w-6 h-6 text-pumas-naranja" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?php echo $icono_path; ?></svg>
                </div>
                <h3 class="text-lg font-bold text-pumas-texto mb-2 group-hover:text-pumas-naranja transition-colors"><?php echo esc_html($sub->post_title); ?></h3>
                <?php if (!empty($sub->post_excerpt)) : ?>
                    <p class="text-sm text-stone-400 leading-relaxed mb-4"><?php echo esc_html($sub->post_excerpt); ?></p>
                <?php endif; ?>
                <span class="text-xs font-semibold text-pumas-naranja uppercase tracking-wider inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                    Ver más
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</section>

<?php get_footer(); ?>