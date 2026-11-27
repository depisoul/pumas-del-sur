<?php
/**
 * Template: Sub-página de Organización
 * Se usa para: Jardín de Infantes, Casa del Niño, Jóvenes, Administración, Cocina
 *
 * @package PumasDelSur
 */

/*
 * Template Name: Sub-página de Organización
 */

get_header();

 $parent = get_post(get_post()->post_parent);
 $parent_url = $parent ? get_permalink($parent) : home_url('/');
 $parent_title = $parent ? $parent->post_title : 'Organización';
?>

<section class="pt-32 pb-20 bg-stone-50/50">
    <!-- Breadcrumb + Header -->
    <div class="bg-gradient-to-b from-puma-cream to-stone-50/50 pt-20 pb-12 border-b border-stone-100">
        <div class="max-w-4xl mx-auto px-6">
            <a href="<?php echo esc_url($parent_url); ?>"
               class="inline-flex items-center gap-2 text-sm font-medium text-puma-coral hover:text-puma-coral transition-colors mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Volver a <?php echo esc_html($parent_title); ?>
            </a>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-puma-dark mb-3"><?php the_title(); ?></h1>
            <?php if (get_the_excerpt()) : ?>
                <p class="text-lg text-puma-muted"><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Contenido editable -->
    <div class="max-w-4xl mx-auto px-6 py-16">
        <div class="prose prose-lg max-w-none text-puma-muted leading-relaxed
                    prose-headings:text-puma-dark prose-headings:font-bold
                    prose-a:text-puma-coral prose-a:no-underline hover:prose-a:underline
                    prose-img:rounded-2xl prose-img:my-8">
            <?php the_content(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>