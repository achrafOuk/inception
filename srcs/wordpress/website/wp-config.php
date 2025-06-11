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
define( 'DB_NAME', 'wp' );

/** Database username */
define( 'DB_USER', 'achraf' );

/** Database password */
define( 'DB_PASSWORD', 'achraf123' );

/** Database hostname */
define( 'DB_HOST', 'mariadb' );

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
define( 'AUTH_KEY',          'CuZ-;D_g.xpA?y.0dV-.j<Z#Vs,3*f{.5k@O3v=OFE7THx_a<&c/+>|h&R#_Q0H0' );
define( 'SECURE_AUTH_KEY',   'xmnK7f(BbT $&LV(PAQX dL,^enGi<|#XY (mY+dwKs(I[]A?^mHU(C//~})%exx' );
define( 'LOGGED_IN_KEY',     'SF?9=/;7+~DM9:Vw1SE=,*o5E<ahh.so?UDyXXZ,@pf.ZO|[ B>n4Zbzk/dj3@Kc' );
define( 'NONCE_KEY',         '(})i ]kK~9yJ?H@HiU9uMqha/B3B<6,X.BwsM0s{qz`Qd?F,Aft3]Q<?F _pV!B[' );
define( 'AUTH_SALT',         '3]X]@@r@m,9Bpv`=;<=@up%lqDO!FxwU2?L=CSZ#GTM>~=w#tFrJ`}tm~G@{2mE?' );
define( 'SECURE_AUTH_SALT',  '<JoM=bVLR)B~vG-B]tgt:A9VOjWzGdmC@UT=EN~Qpn~_;r}J:Jj]q&z`;o/<%Ue<' );
define( 'LOGGED_IN_SALT',    'AG+UML_A4Bz}=^2yofu?FZETZ^5uQ<-.= Zw7wz0g(yS~U=^tirJC~4!k#wT66#+' );
define( 'NONCE_SALT',        '*3dKfWf0-^6pQ%oDUwp:`;@4jqD|9:*u_P!u3+usa{l]-E+lH~9BG?`sDV}-DQI-' );
define( 'WP_CACHE_KEY_SALT', '~]}c~ faK)i3.n77s=N|@f>/Em@C-DBk$Q;F}@8c`g a!b=c&,0[%3gjRz+s%m%E' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
