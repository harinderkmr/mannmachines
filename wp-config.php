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
define( 'DB_NAME', 'mannmachines' );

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
define( 'AUTH_KEY',         'Wf,6-}<0-[wV{-AG,qEG9QmE%L3HP#eNR<.-<l/WY7BFLL0Y&Yi(}zs7kJJ-MRmH' );
define( 'SECURE_AUTH_KEY',  '}A uM?]JVfe-n}I.&{t$,*,Vr{_j#e._d+F@J._a@RxLuWSNz0Qo)DtH<WL]}=e~' );
define( 'LOGGED_IN_KEY',    'g?xgon;]ym[}3-,m%vWm==0mNx/o;=jDBw,,n>+~@Lbyl:6zo,bU=6?)D489Jg1>' );
define( 'NONCE_KEY',        '7-gUe7fj&.RDP{cN8!{-W-WSM~^woda2F)/#fC!Y3V0k%@%V}!<,F=>(=,8@S]?V' );
define( 'AUTH_SALT',        '^[~E}jl5b39B_3Gt3IWBT u kS1}N@.[CZj,EPn1zHE 0FTsK}+B.U<$lJ/L:S&1' );
define( 'SECURE_AUTH_SALT', 'cwG;XJ_S>_ueY2~/66^dZetky1nA^,#R|P:P8BQGhwSM5gy@*WvX4KhpTB:w.td%' );
define( 'LOGGED_IN_SALT',   'A2MdtAK[#)%9yg2){eBi8]i~@G2Ra(e|WyTb7;K($e5P<5/jk$7H2Kj:,>JyTB}i' );
define( 'NONCE_SALT',       'A|nz?)F;&&/)v(-z4N ~CaF?m=3q+scFHV,w: P$F)~=cFKyHnItM- ]9;9q.V5i' );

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
