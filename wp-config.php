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
define( 'AUTH_KEY',          '4N=1:ttg|w#]4^]}h/%a<<m4EOr)&^_UTFeT;]+}O*2^FfTM0zaHmsu:&J4rg8`h' );
define( 'SECURE_AUTH_KEY',   '){m[G#*hGW[`HS!QupP-+lfk{h38Ok`$NQjcM.C-[X^+ysToiv=k1uE,n+B,{b8r' );
define( 'LOGGED_IN_KEY',     '+.s]NEAG98KRppST[Xj8Ajq3V].j<K[w8UcV6noGJU[Nt.V/H&#n/u1+e{SAcx=o' );
define( 'NONCE_KEY',         '~=B*%C#*l1};AjB@N-lC_v,R|-2 TtZ{$4Xj?Iz]aD-(5}81l@?Gli.H$..E(`A$' );
define( 'AUTH_SALT',         '6LNR#d-~$~]>xC&krR[k<|e9SKRBo!T;CNSz|[/p!L+W.~R1O5iR.yi%&(9s|L#z' );
define( 'SECURE_AUTH_SALT',  'Hm UH|DtEWM11be{[8aJ|g]D_Q8j*a%]6rgZY]1{Reh^dW`;j,k!G7qN`JCpOSwN' );
define( 'LOGGED_IN_SALT',    'KA-d|5rTJ=PO{2q_x=vp4R+RkYd$;#V! PdB)/$4:wPR#W||A#6MP42RFkzdO2NJ' );
define( 'NONCE_SALT',        'c62y.e/[l$ 67@6-e<-dF??l|YNo?jW@VuSM!#p.~)8|viK~s@}/.,2jJ=>pIjQ*' );
define( 'WP_CACHE_KEY_SALT', '<^CELinFE3P[ FC SGRd, ^eG;sdoiT=TiuSBZI@)OT)7M}c,#B8AV-6W6,?1X`b' );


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
