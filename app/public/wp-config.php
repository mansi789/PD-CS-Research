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
define( 'AUTH_KEY',          '.sUFgb8bg~=a2cGO;aT[!z!#ZfOs5/FE-ef4}/x,=)#E9p>wE~q)]J`K~OIqUeZt' );
define( 'SECURE_AUTH_KEY',   '&/`TzUkDJ:akvuXLla=?xE$lJ`.(N}C-cR^yma1)xx<Lfj|+<f5*-v!u9^crQm~k' );
define( 'LOGGED_IN_KEY',     '4)L4+Bvll18KdyD8]w]7]7:Vc3|2LBR%09Bu!`PAaEH$Ol!:a;|iqZpw4:Jz#6h3' );
define( 'NONCE_KEY',         '+`${.vUzG1G9C(v+u4P /Uj6~s;vO4Ai708S#}]OR`VV>H~1g<uJd<_lc0Tni*sK' );
define( 'AUTH_SALT',         'Whyecq]_pk>/WM3KmDfl!z,8.xJ@_&15${3LD;N@fz$[zu8adV[&f^sf|>*Bin8W' );
define( 'SECURE_AUTH_SALT',  'Kz5g)lEsUa5};X?2G[RxXR7fq6y7r:z)PfyticzFxpus3e;p<PFGmAO2-Cj#<=8o' );
define( 'LOGGED_IN_SALT',    'ck<lfI/oJ-xRp[hU@Rn:Op%O-Zo^{a|c>mWF(QywBmZZ<6Fz~[wj`0:cE|(2#RLn' );
define( 'NONCE_SALT',        'dKQ/G*HjaW1Y[Cyi#le3NLbgtKbVq9F3FpWIv^xlwXqY#Yw_PsT&!r8Stt2n|_,)' );
define( 'WP_CACHE_KEY_SALT', '^@{O2,Dz%S>9OA<|~ke1y?=Q`](CT1M>:*$<}@yaa7c9U{e!KMAac_.AZn0)j$oE' );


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
