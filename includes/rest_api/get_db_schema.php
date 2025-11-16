<?php

namespace C5Tgk1PxI7\Includes\RestApi;


function get_db_schema(){

  try {


    // // check for admin
    // if (!is_user_logged_in()) {
    //     return new WP_Error('rest_forbidden', 'You are not allowed to access this API.', array('status' => 401));
    // }

    // // Get the current user's role
    // $user = wp_get_current_user();

    // // Check if the user is an administrator
    // if (!in_array('administrator', $user->roles)) {
    //   return new WP_Error('rest_forbidden', 'You are not allowed to access this API.', array('status' => 403));
    // }

    global $wpdb;

    $schemas = [];

    // Get all tables in the WordPress database
    $tables = $wpdb->get_results($wpdb->prepare("SHOW TABLES"), ARRAY_N);

    foreach ($tables as $table) {

        $table_name = $table[0];
        $column_names = [];
         
        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
        $table_name = esc_sql( $table_name ); // Sanitize the table name manually
        //$query = $wpdb->prepare( "SHOW COLUMNS FROM { $table_name}");
        $columns = $wpdb->get_results( $wpdb->prepare( "SHOW COLUMNS FROM `$table_name`") ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

        foreach ($columns as $column) {
            array_push($column_names, $column->Field);
        }

        $schemas[$table_name] = $column_names;
    }

    return new \WP_REST_Response($schemas, 200);

  } 
  catch (\Exception $e) {
    return new \WP_Error(
      'rest_forbidden',
      $e->getMessage(),
      array('status' => 404)
    );
  }
}



