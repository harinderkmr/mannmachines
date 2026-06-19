<?php if (have_rows('stats_items')) : ?>

    <section class="stats-strip">

        <div class="container">

            <div class="stats-wrapper">

                <?php while (have_rows('stats_items')) : the_row(); ?>

                    <div class="stat-item">

                        <span class="material-symbols-outlined stat-icon">
                            <?php the_sub_field('icon'); ?>
                        </span>

                        <span class="stat-text">
                            <?php the_sub_field('label'); ?>
                        </span>

                    </div>

                <?php endwhile; ?>

            </div>

        </div>

    </section>

<?php endif; ?>