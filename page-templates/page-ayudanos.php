<?php
/**
 * Template: Ayudanos
 *
 * @package PumasDelSur
 */

/*
 * Template Name: Ayudanos
 */

get_header();
?>

<section class="pt-32 pb-20 bg-white">
    <div class="bg-gradient-to-b from-pumas-crema to-white pt-20 pb-16 border-b border-stone-100">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-widest text-pumas-naranja mb-4">Hacé la diferencia</p>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-pumas-texto mb-4"><?php the_title(); ?></h1>
            <p class="text-lg text-pumas-secundario max-w-2xl mx-auto">
                <?php echo esc_html(get_the_excerpt() ?: 'Hay muchas formas de acompañar nuestro trabajo.'); ?>
            </p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-16">
        <!-- Contenido editable (formas de ayudar, etc.) -->
        <div class="prose prose-lg max-w-none text-pumas-secundario leading-relaxed mb-16
                    prose-headings:text-pumas-texto prose-headings:font-bold
                    prose-a:text-pumas-naranja prose-a:no-underline hover:prose-a:underline
                    prose-img:rounded-2xl">
            <?php the_content(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>