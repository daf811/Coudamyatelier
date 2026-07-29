<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'coudams_db' );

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
define( 'AUTH_KEY',         'Ui_<)_2UAS/wj$Cg}saS<I>[c-tf~1D%v@d2+BVDHu%QqreRkrve@{*~Of}QyRD5' );
define( 'SECURE_AUTH_KEY',  'pe%DtZX S%,5nMx,<L;km>}3.Qbif4kD3=_v*5p7bd(pB{vSR)Zp t#luF]ViWcb' );
define( 'LOGGED_IN_KEY',    'C-o6C89Yfr/]=]V>gS,LC*$X-,AN8pfII:,0rnNzw4V%VJM.i[8v_dX^.?bOpIf:' );
define( 'NONCE_KEY',        'I:zJM?ZE`UNde:5^!d{gEzSSh_>l{t^HqKywci5[^.d~d3[{j/lqTU_$E*a:4hL`' );
define( 'AUTH_SALT',        'sB,MiV-A+q^fp3B8GBjZo>aU2,01NMU!NP0uM^1Jl Q^~. 2(e@0cpLc!-^~NX80' );
define( 'SECURE_AUTH_SALT', '(@8eyT^ddVlr?%%y^,=>7WQ/ACY0~Tl2n).&nnZ]3W,Aob[NS1[?[R,krQr@EnBP' );
define( 'LOGGED_IN_SALT',   'aG_pJj0$RodO6w~or>k^@!ceo9CAw6.RK]pZ4WWsZiix|B5v<^}D+=wt9K5^mUmZ' );
define( 'NONCE_SALT',       '99%P~>hy?P&u_v>|Fq}8T@)89MJ#.*UaEqzJN9=G^gWc&RZWdx4 Ac*lVOs|C;,Q' );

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
$table_prefix = 'slz_';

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
