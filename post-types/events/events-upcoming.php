<?php if (!defined('ABSPATH')) exit;

if(!is_front_page()):
    $event_class = 'events-archive';
else:
    $event_class = '';
endif;
?>

<div id="events__upcoming">
    <?php if(!is_front_page()) { echo '<h2>Upcoming</h2>'; }; ?>
    <div class="events__container grid col-3 <?php echo $event_class; ?>">
        <?php if ($all_posts->have_posts()) : ?>
            <?php while ($all_posts->have_posts()) : $all_posts->the_post();
                $event_meta = get_field('event_meta'); ?>
                <a class="event bic__border-gradient--section" href="<?php the_permalink(); ?>">
                    <div class="event__image"><?php the_post_thumbnail(); ?></div>
                    <div class="event__meta">
                        <div class="event__meta-dateandtime">
                            <span class="event__meta-date">
                                <img class="event__meta-icon" src="<?php echo plugin_dir_url(__FILE__); ?>assets/svg/event__icon-cal.svg" alt="Calendar Icon">
                                <?php echo esc_html($event_meta['date']); ?>
                            </span>
                            <span class="event__meta-time">
                                <img class="event__meta-icon" src="<?php echo plugin_dir_url(__FILE__); ?>assets/svg/event__icon-clock.svg" alt="Clock Icon">
                                <?php echo esc_html($event_meta['start_time']) . ' - ' . esc_html($event_meta['end_time']); ?>
                            </span>
                        </div>
                        <p class="event__meta-location">
                            <img class="event__meta-icon" src="<?php echo plugin_dir_url(__FILE__); ?>assets/svg/event__icon-gps.svg" alt="GPS Location Icon">
                            <?php echo esc_html($event_meta['location']); ?>
                        </p>
                        <h4 class="event__meta-title"><?php the_title(); ?></h4>
                    </div>
                    <div class="event__content"><?php the_excerpt(); ?></div>
                </a>
            <?php endwhile; ?>
        <?php else : ?>
            <p>No events found.</p>
        <?php endif; ?>
    </div>

    <?php if ($all_posts->max_num_pages > 1) : ?>
        <div class="events-pagination">
            <?php
            echo paginate_links(array(
                'total'     => $all_posts->max_num_pages,
                'current'   => $paged,
                'format'    => '?events_up_page=%#%',
                'prev_text' => __('« Previous'),
                'next_text' => __('Next »'),
            ));
            ?>
        </div>
    <?php endif;
    wp_reset_postdata(); ?>

</div>