<?php get_header(); ?>

<section id="single-event__hero" class="grid col-2">
	<div class="single-event__info">
		<h1><?php the_title(); ?></h1>
		<div class="single-event__meta">
			<?php $event_meta = get_field('event_meta'); ?>
			<div class="single-event__meta-when flex">
				<div class="single-event__meta-when--date flex">
					<img class="event__meta-icon" src="<?php echo plugin_dir_url( __FILE__ ); ?>assets/svg/event__icon-cal.svg" alt="Event Meta - Calendar Icon">
					<span><?php echo $event_meta['date']; ?></span>
				</div>
				<div class="single-event__meta-when--time flex">
					<img class="event__meta-icon" src="<?php echo plugin_dir_url( __FILE__ ); ?>assets/svg/event__icon-clock.svg" alt="Event Meta - Clock Icon">
					<span><?php echo $event_meta['start_time'] . ' - ' . $event_meta['end_time']; ?></span>
				</div>
			</div>
			<div class="single-event__meta-where flex">
				<img class="event__meta-icon" src="<?php echo plugin_dir_url( __FILE__ ); ?>assets/svg/event__icon-gps.svg" alt="Event Meta - GPS Location Icon">
				<span><?php echo $event_meta['location']; ?></span>
			</div>
		</div>
	</div>
	<div class="single-event__image">
		<?php the_post_thumbnail(); ?>
	</div>
</section>
<section id="single-event__body" class="">
	<div class="single-event__container">
		<?php 
		the_content();
		?>
	</div>
</section>
<?php get_footer(); ?>