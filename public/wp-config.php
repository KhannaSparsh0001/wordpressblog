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
define( 'AUTH_KEY',          'h;z(tkB,.m}lF$6I~aUtm/S-Z)+dWQP[M[<nETd^S^` LrvXI!dCsG>P%Tc3g6rx' );
define( 'SECURE_AUTH_KEY',   'a7A,hDg `CEp Mz<6/i<D_s<3=//KvuwXcM4Epa564od}.5S_9;e6N3*2-FxI.~!' );
define( 'LOGGED_IN_KEY',     'i|+Y6$U,R_x.[uZ9@x!T@kEZ6Y5Oj;V</UTB{^}LSp4>CK$XK8jax*X$q@V$EUfx' );
define( 'NONCE_KEY',         'UUTyoFxeqQL{-*m1 RlpmV,&)L)$X&o)M`P|xQts0A3mGo:n@6+wD;&4ZN,+d$Ih' );
define( 'AUTH_SALT',         '8r@n#P;Y/?[6z]7nvms$R>{=()@d2A3x+}TDqGkjrM$x<^y?Z8;!T4:7/#9No/lC' );
define( 'SECURE_AUTH_SALT',  '3~@p<joz>T,5S*)pq]n:>5GVR0I?W&ukP{Gg-hJ- ?;u.7i@!Barkj,zG7Ro!!Vh' );
define( 'LOGGED_IN_SALT',    'r$}N@D[@g|=|(?2*VQ}h{H(5!zhaa/@j0wD2%:y$yu~&0)C-:|S:i t2`)P|SUqv' );
define( 'NONCE_SALT',        'i~JnUR=,U.z#neQy5+E0JkXZ8A6Ne}3]zG_W.ruq)F6,wxLX*yVU=66CFb@@Ot~5' );
define( 'WP_CACHE_KEY_SALT', 'c3uZwWuCK~LzWZ|#D2{lwK>3!N;&N`30[Q`S2kF-sk$Cjhq;qWuNg28*(PW$x*i;' );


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
