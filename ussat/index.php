<?php
// Include the header
get_header();
?>

<main id="main-content" class="flex-1 flex flex-col">
    <section class="bg-surface dark:bg-surface-dark min-h-full">
        <div class="py-8 px-4 mx-auto max-w-screen-xl text-left lg:py-2">
            <?php get_template_part('template-parts/navigation/nav', 'breadcrumbs'); ?>
        </div>
    </section>
    <section class="bg-surface dark:bg-surface-dark min-h-full flex-1">
        <div class="py-8 px-4 mx-auto max-w-screen-xl text-left lg:py-10">
            <h1 class="page-title">
                <?php wp_title('', true, 'left'); ?>
            </h1>
            <p class="mb-8 text-lg font-normal text-primary-500 lg:text-xl sm:px-16 lg:px-48 dark:text-primary-400">
                <?php the_content(); ?>
            </p>
        </div>
    </section>

</main>

<?php
// Include the footer
get_footer();
