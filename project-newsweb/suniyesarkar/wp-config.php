<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'suniyesarkar' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'i&0<8YnsZbL c;BLzP[~I; )Q$7{h]C1U1#,x(Kfdp]@7|%pQX(vC06huGpzsGO7' );
define( 'SECURE_AUTH_KEY',   'hu[oww[eg:?5Z22}g`PE29BbNycz5Cq[u:n{9U~~|}4:fv#;_YNlt4i)_ph>8j~&' );
define( 'LOGGED_IN_KEY',     '2/U~8{w<?@*Z{iW5(:$(;)+%5Z<8;;3NH9+Cqg@Q?vZeE`4KO.]!Z>E/[#NVw@k]' );
define( 'NONCE_KEY',         'F!oCrBu*POCq,x$Q+{SqYxpeIe$_{wyos3px,ERHy^(p&AWm#$YFumm=WKdfS]i2' );
define( 'AUTH_SALT',         ' P.YK:%<;SY14mDk5A6h@NPTke`/u6Z:Q@`6bJw|=OV-/}(Wm23^(HaaJYDQW8>d' );
define( 'SECURE_AUTH_SALT',  's/cQ!?2bYlEd7O&#2!JR{mdYtz2R-4%DsP]<!}p8,4YB_NkFFiX($57)$;OpTT1V' );
define( 'LOGGED_IN_SALT',    'ZFa-y,<2NVot-x83TW1w1Q[7mEdE;+mN+n:4:O~FCa(XJD48K5Nu6}U,?/3;{rl8' );
define( 'NONCE_SALT',        'VtA!/[`i?[h,<m8a^D9Z~Z/Z>ccOGLRrKMS3/gEGU2IL/K|uYrVjS`%N.ZGF%!MW' );
define( 'WP_CACHE_KEY_SALT', '~] J=xD,v_Ix(&{[p.M#L52x]KwI0:UT]ZrQkOgi[wmJ!2b6/k#OXmg_=:}q86cp' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '222072c5d13202086b80fa511962cf08' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
