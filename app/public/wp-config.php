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
define( 'AUTH_KEY',          'M!bu{9Xf@Zdsdbce8j<|,~ @JXk29/XY}QF0<v7#S{-z^dMdJzf[/[A->Ro7<xv-' );
define( 'SECURE_AUTH_KEY',   '35N*.rI/wmu4tq(v)iK](x!s8w+lAii_}@fPw%6p3}gIegK6I^_&SJE>-h>4XU5P' );
define( 'LOGGED_IN_KEY',     'wA]PYTUf0m./E`ROY=Y~ `ogW,%[);(i}yvacVH+c}s*1wj@H1ub/zm kdP}IFD$' );
define( 'NONCE_KEY',         '{kQJ/I![4|q`+JNAtoj.Qi^tS~Zl!=D-n!A]@x%LQY11$iR|<T2{1}<zu-//I?7c' );
define( 'AUTH_SALT',         'bKREJZsRTuwyN.yRiS3;!la<7JgI{^-Er#&6*k}Y8O$+hBi?&mUc[m57{h >gU$8' );
define( 'SECURE_AUTH_SALT',  '_hFts@8)-2[sYSi>8n,z6}XwLlW~V(]9mg,}/9.Q!v?ALijhA8sA*U$:F;!|sf@[' );
define( 'LOGGED_IN_SALT',    'ze?IRZChl<->N5GR,5$VH+78N-Pm#$YB+r H$>ob~ (V[+(`fb%]HIn~X(7 KA>=' );
define( 'NONCE_SALT',        'jT|_tR73Ph5vbe~{#[}1w%<sQ$V57)>5DLMDF_}~4/]z(}^}ZWR;1LSj%ciA~q[[' );
define( 'WP_CACHE_KEY_SALT', '?mGo@W4=%ddaH]n5pb$6eoGJ_m$[6%ne :8b(Z-Pd@d||9@D;Y1Ft*}__XZT+,?j' );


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
