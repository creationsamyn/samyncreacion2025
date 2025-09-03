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
define( 'DB_NAME', 'samyncreacion' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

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
define( 'AUTH_KEY',         ' J/$4.(ySr-GmXH/CM*7XXn^GBj&YUS5.6ShIE{1>5{^:fejY]:>oy]_QsQRHL5T' );
define( 'SECURE_AUTH_KEY',  '*1s}?~*<nn~Z9j!5:M;JYDGAv5K.Q@W?*UtCVlLg4V<M@gw8WJ/5srnz[X]61T^*' );
define( 'LOGGED_IN_KEY',    '48C}@A*rV*v&|_)G}3F/Htv7flLX[/aWw~=EN`Pj>;OU/z?`.eZl}t7e-EN2t3i]' );
define( 'NONCE_KEY',        'Nc+FHCJSr{NJ0zRUqmjw(9p`3FD0*+!8&@_dSRbG>%.fbU2:l?ul5hw.MmPprI6;' );
define( 'AUTH_SALT',        'NG4le7zeE=0r78#6,Sg^hd|;g-<J|)-]b?V_E@x[5z6s@}j6x6}?#3q+JT1fm*H~' );
define( 'SECURE_AUTH_SALT', 'Sc$E-r!&Dub%{(m(DOV$1=+|gC#89g9i<T?<foMM%O6<%i;p%/}ixeP{a>;y3Cu>' );
define( 'LOGGED_IN_SALT',   'x?qx:Y&Hq)p,(lpKF|HYMW@P.8kW5*8YAEf|vGn#t:OFJbm]6v#|Xl2}OqX.rR:T' );
define( 'NONCE_SALT',       'GD!QsPWb`eY&_wco6H!qDMY8C5LZzA!5W==d$]{MHcIh%_)QGx%MR`*k(b^uDaHN' );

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
