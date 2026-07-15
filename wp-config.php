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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         '$%du+&!&cBM&-;3K2^J6] YU8|{}QrC2R7_.G&r{sl/EGB{%8.jH8AiNAcc}`K|O' );
define( 'SECURE_AUTH_KEY',  '>2tnDYVKZS@]r8`56e=7KWb#8^v(s8]1.bL9S$b`TLkYj,|r#4+<Gxe<`w:fj-:!' );
define( 'LOGGED_IN_KEY',    '9{~Rmut<7lr@V=f$H;#I2*l33mz~i31LwYSAa:.9W8:R!N%>XV.o,=_c^^}A(_MD' );
define( 'NONCE_KEY',        'r:]1SaZO3z/L>xeEh+0TN&QmA4KMe:jSw@e!SA8=k1;zXeAf+A4A,S]x]n8QI)gA' );
define( 'AUTH_SALT',        'H(WrW^S874-,G$zlXV-Z?j-aO>*<LLTlIclhkdzc$W*/~{=,}eKwOSgs!s<FwpkC' );
define( 'SECURE_AUTH_SALT', '+K(9K*S3<-`iYF0,Y,|R-]V04o%|v)6<@9+&R9,*7[b(kSwfjN#{*3sTp5vz0ho`' );
define( 'LOGGED_IN_SALT',   ',_YZ3x~Voa;s| >#?*TK%^l=6Yl7Y|]|Z:9jxWf~SAUE<Htju+0/&hgl{__OPLR#' );
define( 'NONCE_SALT',       'AOQ|X5,4aJOotkdhHk1GjL~-sXL`)}fX4<qsc@=HPvA{wKg]lfd^/-bIJ00k#v|G' );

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
