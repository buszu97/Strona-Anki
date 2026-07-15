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
define( 'DB_NAME', 'Strona-Anki' );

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
define( 'AUTH_KEY',         'LwPaZ.]pSFP36u*fU8YR#+qTjf$^7_>?29pSSbhLFKjcOUFUicpVO5!re0`t)t;j' );
define( 'SECURE_AUTH_KEY',  '0o;B!4>N$I_bzWU~M)DjtM[7~RJM=9ST!r}+Z{DglhzzV:zK`kXO~w$[He(~Zo}s' );
define( 'LOGGED_IN_KEY',    'd<hKZDvzEP!#p/yWOt^U]Q*qZ79~>S6/#1iVE~>x8]zi@;c2m3U2a4~sxmCvqtHm' );
define( 'NONCE_KEY',        'Kh,Y}}q`G/cT9.XrALAD{We>Bp>/{pqIiS3jok-n..r7)w)v`PQ@ 5O|8f>OC0~5' );
define( 'AUTH_SALT',        'P}$A@GBiB/NBSH`=^5wL:ri@/L@Y{.;Tg-}B|d `{/<y*SFL2+pOb:GthA/UGQD%' );
define( 'SECURE_AUTH_SALT', 'drLQ#bz8>#yytEp#8>)4vcge8^S{UC/;XgaR>6HucH`kRj@()v2 st%Xb7=o,GeF' );
define( 'LOGGED_IN_SALT',   ':VpXK2ZXeUExj5*W|rp:.*<Mrs+Y,z(> Uyekg@LH  IrwDhjfYz*({ i?Dk>k& ' );
define( 'NONCE_SALT',       'ZO0oiCxU>g&w}ntht`gG%@G,C(J<2HovLIOa0Wcs)`]rrQ3}I:Z}`*8Uk:<dsSX_' );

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
