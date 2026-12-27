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
define( 'DB_NAME', 'wp_cloudnest' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'MySQL-8.4' );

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
define( 'AUTH_KEY',         'ZLbL|vmCe`IWs)iJUmYFe_byp:Rj5klqs95q*d)ldGGr7Q,~)bRD,W~Z==A:=?L`' );
define( 'SECURE_AUTH_KEY',  'o+UFwJ*BlW$13XfOU%x>qCB[z`~`|<R6JGlk rVd!x_gFME 2D/Rq?i*0yo/TB~s' );
define( 'LOGGED_IN_KEY',    'CJ/:@4diZ#D,h8H^q}|4fB5^IV?-4l11~K%&)&R6!aO.~%;}`^#IePZFni(8/kXd' );
define( 'NONCE_KEY',        '&ppr0SdU0<3:$fY})v4^bEZ@}sLz}bv@87e!M_t*XIZ4<Tu!T59!rS$,-5qnD@[y' );
define( 'AUTH_SALT',        '3Jbv6ejAG9#j2AB+8|pb&YNX8{Xm`VT!Ykj*@}##?q.G,IOWEhpE/gl|h:xY hVa' );
define( 'SECURE_AUTH_SALT', 'HRiev:D<%vf4wTuSnsycVONYa+`EzuTt&Ej[nqT^*f*WYcWj^cs6WlD!2VM<wO4K' );
define( 'LOGGED_IN_SALT',   'IQWdEPwsG(G#@L6dm{+C2s|x(*Yb/6aW%90l8< `F&0UwNm6/Cx0_jy0ti!p;`=j' );
define( 'NONCE_SALT',       'Sh&8j*CLBpaKQO_I$a=ak6Z&+$xMD)xAwhM=_>zPf1ifI8Y$M||wmD<(-[+r;4aq' );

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
