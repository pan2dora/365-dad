<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          '^fl+LTF_Xd)Pc-QbWy,0?]^J^-%U!R|9h)u>s^1Ez(#W9 cBS =m+;%2#x@5~w3N' );
define( 'SECURE_AUTH_KEY',   ']NHpn]jWa)LarOgr0 &Y72FH^ gN7:<JS3V*|r[2Z7]{Mzj7|+v-PM98|qKI)&_A' );
define( 'LOGGED_IN_KEY',     'OQ)!&@ZhJ<m)DiUc`dc#Tx<HP:Wk+6aEtijME>o!UH`qLvFdVe8{tzQ[g=wb,=TE' );
define( 'NONCE_KEY',         'DE?^qnUTtHpuO&5M4ZJ>/z6w)IJPqDEpd9|5zjPSUqRP<e.!lYg!))3@(;$1e9QH' );
define( 'AUTH_SALT',         '*>fGucE[tdLyVCcGNh,%oDzOvLXjJ?Ll`1!C[qHvNTEx>$!1U6pc:P)g?a-a[p~6' );
define( 'SECURE_AUTH_SALT',  'JxU<58i!78>}Vi0v+3)PI8%ahX6.,xk]b)mkI>y&+Eo*(wEcCs7Buu+GHZfs hsy' );
define( 'LOGGED_IN_SALT',    'e*q6fc$Mt,[=JjV$orGiaqHuRTS66!uDR&-6r3?P^~^Xi=u(M8v|kjM+4HJZO{-L' );
define( 'NONCE_SALT',        '+[gjZjm6<Q^+C}_@W=>QB]d_@sTx^`ipu4(B[V#5RH)@aZJx*l&7nC:)1j()1.~y' );
define( 'WP_CACHE_KEY_SALT', '>J*bJ;b9;:T+@4e^h@,<l[yG!}4)w}JZui`dIHu0dF#6_odLHeC+sK|f:TL_mb[w' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
