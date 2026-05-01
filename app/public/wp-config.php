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
define( 'AUTH_KEY',          'C-*Zk~V=JLN33z+.Hk#/C<BUQx5$U/20?#,meKuPjs;3xVa|XQQKo|JT9K?DfDtu' );
define( 'SECURE_AUTH_KEY',   '$uD_Z$;RPpx@Lrk`P5P9*2Jl+e*{vQlF9}6zS]#zoCp;xDG~B3Y$ex3*Wc$x_<aN' );
define( 'LOGGED_IN_KEY',     '6*)%n.M=<Y9:8(OZo2zGVF2# g>:J@YCF.)y<{Sv&!;eaoJ-18vHezA&XWa9.c@S' );
define( 'NONCE_KEY',         'KwhJul3BnO0)d[gv^ur!~]r6=@>cPP(@`f+n@Z$kK?=/j,R$k>*H@6k=T:Sz:p,5' );
define( 'AUTH_SALT',         'Zr4J//WsdC|!Uv5}$z7sHy(E[eRZV[ie;J,zunhJXn%u:6b-l H.8^6:ZUO/T:#R' );
define( 'SECURE_AUTH_SALT',  '(%am^ougx@13@<`KN*iRH]HU|rl ~02Y6%OFP@tD,ik6]B;+PBW/EA7&gw$R*wK)' );
define( 'LOGGED_IN_SALT',    'V2whJAG(HQp-*[QsqPAYLl1R/)-pA2*8N#)&/yDbEH3$g08W^]w,vvjLm{8dNLp1' );
define( 'NONCE_SALT',        ':l0F$aykQun{T!/^xXS=fz2[b$Vxi^&:C*uU*2a7CMJ*^~i#_%epOLDT}~_QY?EZ' );
define( 'WP_CACHE_KEY_SALT', '*sN[N,^Dj}w$-aaDnc$|IR`BzXW3{[j=^w_rVm^7{,}R9n$K*y*NJ1(w&-s{)NgM' );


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
