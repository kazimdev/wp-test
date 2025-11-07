<?php get_header() ?>

<div class="posts-wrapper">

    <?php

    if (have_posts()) {
        while (have_posts()) {
            echo '<div class="single-post">';

            the_post();

            echo '<a href="' . get_the_permalink() . '"><h1>';

            the_title();

            echo '</h1>';


            the_post_thumbnail();

            echo '</a>';

            the_excerpt();

            echo '<a href="' . get_the_permalink() . '"> Read More... </a>';


            echo ' </div>';
        }
    }

    ?>
</div>


<?php get_footer() ?>