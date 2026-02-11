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
define( 'DB_NAME', 'addressbook-wordpress-woocommerce' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'DB_Password' );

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
define( 'AUTH_KEY',         '0%,bK5smaA1<CxRiMF!`cAuoj?2)j+8Q>x^i>+51Xx%Si$FzDZmT|PWCh9,EUdaO' );
define( 'SECURE_AUTH_KEY',  'ksX)Pv_V?YonZHvMKrA;eu;cCFaePNB1neR9ATO6ch*S0azi^ifFc1hTRw-3SskY' );
define( 'LOGGED_IN_KEY',    'essKz|1>X}|nKNOnJ1/9#TnouB7L*NwngW~h, 1adX2_@MEfa~o5~64-Ipz:L^c2' );
define( 'NONCE_KEY',        '9sa8KukjP5TE:x`*^H1|b^m7?HHyv[(<}_7i3t.p^^ukXW4bCn5/dU~(75`G{AK|' );
define( 'AUTH_SALT',        '4`.m|v6fKha]T2SekN3xH<-k@,9TKEGzhmPc+hT0Ar$|U1BNd*q:4w.Y-B0 76(%' );
define( 'SECURE_AUTH_SALT', 'n@*R!icSHVfN%8he+8 Lq>cgM`k@T(<Kd`?X6a-CtS%]~>BXdskzL1L yk7P{zsE' );
define( 'LOGGED_IN_SALT',   '>:@E4}Dkk`J@FrwE,U=ghPiIa*PQ0gi>oF~ZSJN%jV*kU:jS<lP=:@99R_&-/`0E' );
define( 'NONCE_SALT',       'r-}*e+*sJ+(4:(6xTr9daCouhpiLO{`=mi=Xv@XTIcZafhaV-U {9U7va wWc^%u' );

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
define('FS_METHOD', 'direct');

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
