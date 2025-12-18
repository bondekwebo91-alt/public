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
define( 'AUTH_KEY',          'rR6i1C*D@b+)0D,ULp$5.:t|uQFi!WRecf NlQVlY^yI;FV}WWDwIYUT?_I-:na5' );
define( 'SECURE_AUTH_KEY',   'D )$o_NNmBMf$.p rN4_*)~C?~TJYB` 7<gCWSbyc22a*Bj}PWhA<^}*s?8`ojxT' );
define( 'LOGGED_IN_KEY',     '&eD{$%F##Ck>BvKXpA|(H$pc#E _t~BCP|KO<)=Npb&AF9@Tj3l=bt]<mt|Uh%;~' );
define( 'NONCE_KEY',         '0vJE`OG2Rn6PRZrq**6uNFC4D3r/R$)syB.|Ik)1=IAi#vJ/3)3l21!=?rcS-W=5' );
define( 'AUTH_SALT',         '.Odc`ng&KCmn*9>K:{{h.h[dlflq~6./#Y:y&{W_Bt~}# k%X4ie0,o@@^3Z0Qxg' );
define( 'SECURE_AUTH_SALT',  '*<z4Tu$me5Hy:2=C}jn.-1Z-@^70p>>M*G9{f]p`$LOmB`u<&D]l ZNsF|D5I*!w' );
define( 'LOGGED_IN_SALT',    'WT0+)JM]u~:d-hb@5e]0``.<`XT^)DDLtjjv>i&AnT^5*Jc6-N*:Cy}x1#w)zj0~' );
define( 'NONCE_SALT',        '59aMjZ(@lG Wn)/<sDUQLNb8yniC`Yv@bc6($f|x)h0O*tI?5#? 8 njnv_GyHDL' );
define( 'WP_CACHE_KEY_SALT', 'u?#}U)lue[c1US^]Q8b$B2h(429{h@S7OWvUyba*+7 m,/f5;nXoN6v*jr<aXkdY' );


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
