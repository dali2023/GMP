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
define( 'DB_NAME', 'gmp' );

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
define( 'AUTH_KEY',         'L!aG %|?ETz9o5j#cYc3N45RCUUPup{q1>BiywB#Ydj%US/i}Fm#^Yx20Qb_>T~a' );
define( 'SECURE_AUTH_KEY',  '9OC-GY0W<LL1r%vmP))R50%b_lk!:BHxJd*KXA*j`<cEI6h|wlLG8>yNqCK`I=dA' );
define( 'LOGGED_IN_KEY',    'NRD`x*7(]~E.~Sm9vW%|:cY:9]^aqi$|IqI4M,h`TsWqU{EYm?nn-Ujh^-HdZLzO' );
define( 'NONCE_KEY',        'B=Gi=aO8&#BJV Iy%#Ke49c~M/og;&aF`<}|E)Iti=AuvwaF.6d=Y/c!:,-o3[bX' );
define( 'AUTH_SALT',        'A8?j 0w9!dd%Y1?coZ1$T[&H$l@myu7Vf>zFW-|G-$nJ:*,yOkK`<8+@7P<f@w.j' );
define( 'SECURE_AUTH_SALT', '#^hodWZJ6IE|tybp%DT|DI:h3lw4<BE-d^/cJb~EmIS1:[rr-K_6P1qYsXDDup7k' );
define( 'LOGGED_IN_SALT',   '(]U/,,<z-97j8):7~&J37[DC*Mnr&ic|jgSf!G*_#;l5>4pbalgXy=L!tsmpOcMX' );
define( 'NONCE_SALT',       'fn!>hC1+Ha&xn8oafl8R G_<4My.MVRo%+%-33#y tfffdt/n3/xw^@ kdHPBNf}' );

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
$table_prefix = 'gmp_';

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
