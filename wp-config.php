<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'Projet-Parcoursup' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

if ( !defined('WP_CLI') ) {
    define( 'WP_SITEURL', $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
    define( 'WP_HOME',    $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
}



/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'ZoJ4EFdAPR0UYPUMr7HcEmXpShcnJxq5qMpXgDlwVfGEJNflISRYe226xwwsscYX' );
define( 'SECURE_AUTH_KEY',  'xN8KZTqz13fqXzJcC8kugZZjKOlotUUCJeZOTXGKrVx3PDnoGoogMNW9PS1BUiJh' );
define( 'LOGGED_IN_KEY',    'po4ENb7bhM8LmvVUta6NYqeZCYl9Klm2KuyNbyBtOjhApbbX14VT71F4RU36jmDE' );
define( 'NONCE_KEY',        '8QhcBezKie39TkXv5b5fWvwoDsrZKKtNGj8dusyAbUphVUBWEsc0SoXcFLXChNAT' );
define( 'AUTH_SALT',        'HY0tPHFt74o8mh5CRzQel5tm1opwWlVFYbRyeBJdx5sGLAwqxtSvZluVvTpZul1D' );
define( 'SECURE_AUTH_SALT', 'rfI62pYfa0H6FkkPTZo5s2mCc1iXoXHakuCuWrSsU27WG5Pw8JOfF6tqybXj0wmv' );
define( 'LOGGED_IN_SALT',   'axiIe8h2eg13ZnB4WpWUAYfSoCaoQztEHNnpDh2GhYLcBy9CHZJYlQrVCtvCNGHn' );
define( 'NONCE_SALT',       '1iTyEK8rsluNB6z0l39Q9xTG7EnzFNgkiyKTxWKhE1YaMl557NB9LGuup4Ujv2d8' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
