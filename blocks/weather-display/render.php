<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$date     = $attributes['date'] ?? '';
$location = $attributes['location'] ?? '';
$weather  = $attributes['weather'] ?? '';

$response = wp_remote_get(
    rest_url( '/weather/v1/get' ) .
    '?date=' . urlencode($date) .
    '&location=' . urlencode($location) .
    '&weather=' . urlencode($weather)
);

$data = json_decode( wp_remote_retrieve_body( $response ), true );

?>

<div class="weather-list">

    <?php if ( empty( $data['dates'] ) ) : ?>
        <p class="weather-no-results"><?php esc_html_e('No weather entries found.', 'weather'); ?></p>
    <?php else : ?>
        <div class="weather-list__content">
            <h2 class="text-2xl font-bold mb-4"><?php esc_html_e('Weather List', 'weather'); ?></h2>
            <table class="weather-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Location', 'weather'); ?></th>
                        <th><?php esc_html_e('Date', 'weather'); ?></th>
                        <th><?php esc_html_e('Weather', 'weather'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $data['dates'] as $entry ) : ?>
                        <?php 
                            if(!empty($entry['date']) ) {
                                $date = new DateTime(esc_html($entry['date']));
                                $entry['date'] = $date->format('F j, Y');
                            }
                        ?>
                        <tr>
                            <td><?php echo ucfirst(esc_html($entry['location'])); ?></td>
                            <td><?php echo esc_html($entry['date']); ?></td>
                            <td><?php echo ucfirst(esc_html($entry['weather'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <input type="hidden" class="weather-list__current-page" value="1">
        <?php if ( ! empty( $data['max_pages'] ) ) : ?>
            <div class="weather-list__pagination">
                <button class="btn weather-list__prev" disabled><?php esc_html_e('Previous', 'weather'); ?></button>
                <button class="btn weather-list__next"><?php esc_html_e('Next', 'weather'); ?></button>
            </div>
        <?php endif; ?>
	    <div class="weather-list__message"></div>
    <?php endif; ?>

</div>
