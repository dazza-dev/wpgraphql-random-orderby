<?php

/**
 * Plugin Name: WPGraphQL Random Orderby
 * Description: Adds RAND (random) as an orderby option for WPGraphQL post queries.
 * Version: 1.0
 * Author: Seniors <https://www.seniors.com.co/>
 */

add_filter('graphql_PostObjectsConnectionOrderbyEnum_values', function ($values) {
    $values['RAND'] = [
        'value'       => 'rand',
        'description' => 'Order by random',
    ];
    return $values;
});
