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
define( 'DB_NAME', 'wordpress_web' );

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
define( 'AUTH_KEY',         '#qX@RxiD|U~VyhmwLrX]m@|Y|{ma8uw$;5-gh3E~`5K-L f ^+BPbfcHZN9y_:g)' );
define( 'SECURE_AUTH_KEY',  '`[EO6zvkT?U/apJ_j@ne/}g3X{t|sBN<= d3{U(Pt45<-(;}#x%)~z%JoM6YOw{+' );
define( 'LOGGED_IN_KEY',    '}U;f3T)XD(N+J0bm/~Rp{^jPAE-Q@ldTY1Cn.8^hQeZ=A*;&]+`gA)<6;6LQc=dO' );
define( 'NONCE_KEY',        'w0o9kG`maP<15(R?~BN%]!CPEZCzc9Kub+MdVXT9;&^/,:E&N,o_C]<{4^a[<IQA' );
define( 'AUTH_SALT',        '[npCC@PQQm{{VgGo;;X#N&xT=;:xsu<{/(jnC]|E%)x=0:Q9FpFg=BOs$UA^Sk5m' );
define( 'SECURE_AUTH_SALT', '=/3<5UvVRZ*l-t0cXI+m% vLX.b k=<,$3//ZVk5-#!t-cz$w`2@[{*JNy?4$}u]' );
define( 'LOGGED_IN_SALT',   'xGaZlm^+0ImJmB|bbA#a$i/ImY~7fD~B>P6z>9acD1bUgMJg0V|`+Kc)_)i([,A*' );
define( 'NONCE_SALT',       ')ML+kgSi:1`)5m#AG>/N,!;L8F>#fPEQa<tCV~1r-a^R?)NdcX%E$@v+&-QOo_@?' );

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



define( 'SURECART_ENCRYPTION_KEY', '}U;f3T)XD(N+J0bm/~Rp{^jPAE-Q@ldTY1Cn.8^hQeZ=A*;&]+`gA)<6;6LQc=dO' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
