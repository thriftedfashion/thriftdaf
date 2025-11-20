<?php
/** Enable W3 Total Cache */
define('WP_CACHE', true); // Added by W3 Total Cache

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
define( 'DB_USER', 'minx' );

/** Database password */
define( 'DB_PASSWORD', '725150+' );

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
define('AUTH_KEY',         '@TC`i#`d!LU1X}L/efw9Sp-4nv?uZ_c{(Mxf7)gL!]2C|=PzEM*dT-:{vIUaDi7k');
define('SECURE_AUTH_KEY',  '6KSF%U*?-R[g|d=o}o8u({YcP?GE5TCW?95)I_g[(|!Qq-%O0&V_AS(3,sv@!%Y+');
define('LOGGED_IN_KEY',    '3XutLu#ep%g7}V[bt-mK10/ePA`i;OR*K!TtFijiw<vg4+|:-A!lg54JHzs-c*y|');
define('NONCE_KEY',        '^u[5j2p[=8|nT b(r>vtIhY-W+kT~J#LB>OB|{Rb`%9^PYMTTN9 cP^at{Ki-4t!');
define('AUTH_SALT',        '}RgR&4gLbe44l*{G%+O$c?m6v%vcj-V&;:ijw2}d}L.[xNlcT} Xh]Bt#Vv4up!0');
define('SECURE_AUTH_SALT', '>%?5}]8OWK8B_K>1FJj6LL(mPTYHDP,)MKuMEFqT@ q !b@u4lFAK:b{zY8-w^aU');
define('LOGGED_IN_SALT',   '.BTq;tSIgkqo{;(8kAp_O=hVuRRPD)}0L9*Fx9x}[v!S30,0_X6R-Iv]qc8f2w&}');
define('NONCE_SALT',       'j+5:txh5&PH9[!Je!dzJq5Va6|ot-AcD3Iv,qsn~|gXyZJMOHroqp.K92L tKv1u');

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
define( 'WP_DEBUG', true );

/* Add any custom values between this line and the "stop editing" line. */

define('FS_METHOD', 'direct');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
