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
define( 'AUTH_KEY',          '-]K>8t6[@Ahmi!9c$?i+.peRcvBaiENqd #:N([TsF=^_bA>wfXY&+SK0F6@Ir`s' );
define( 'SECURE_AUTH_KEY',   'CKa_q2W+KFIZ,fDT:E6rW|/=[t~k&QwjFX@}TAgJ`+Z26fb$e;t{unMM}gK7|TBT' );
define( 'LOGGED_IN_KEY',     'PObQT96H1k< :4$_1jPO?;h{KwZssf)m0@C.B]!kZV`D^6o3q%fyph@*!_Loi$il' );
define( 'NONCE_KEY',         'a|+#Bz; _P!>Ap hh(y|W~[&ZT]BX%ns0qte,xZy.t#2|]d&vtH;Hw`#e}-yhA;.' );
define( 'AUTH_SALT',         '523-HZL@.YG-^}qb+|42cuzh157d#i)?d?P cV-Wb%SggEm}4`kwwz.#f0y8FCat' );
define( 'SECURE_AUTH_SALT',  'qD!T]8,xJ2T^jHb/MH)?>`tIjZ9(BS|!!*z62j%7X9d?iNlUTS0J_:*7UCb1cH~D' );
define( 'LOGGED_IN_SALT',    'VsP_x@RB$qn56NW~V|.H;l%7qo7zazj`PSyjm4%o>@f>:Wxrhf[dm)AlC6!jHO+#' );
define( 'NONCE_SALT',        'E_=g~=pW-!brN?yGzK779 l]Fo)nR?.lHML=)QmnKwQ&Fqv88![-/y{jgt*[~dp$' );
define( 'WP_CACHE_KEY_SALT', ';%`yU~Wq:&hjyHq. ~Y33l^]qK}nuu]*yfG[<`}>1etN..PP).J~IK;if9-!vX:7' );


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
