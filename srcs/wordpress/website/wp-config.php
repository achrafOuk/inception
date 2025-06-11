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
define( 'AUTH_KEY',          '&tI~x4SiQkg:-5y1n%ZssW153I>3 :I1N{B7Z**U<,ls LQH/9YzYW{p`CAdIcU5' );
define( 'SECURE_AUTH_KEY',   'pD[O4?9N7b/=hDj. ]k=18,8PzVHVj|b{vX<yP-f|,h-9fn-,<i/S?OyYC*J{n@M' );
define( 'LOGGED_IN_KEY',     'JC4Z+7{XUgn!uXW_;k0R$4*,g(9/uc#L<LiNh-PQF8HRp^(~*#%oT~=W`d1~$T~]' );
define( 'NONCE_KEY',         'Yl8x*Dw4?hw)@ ;+j1GqS?WF<({jc8U)=3+w0uzV9gKPVoV7[%G`Y~]=T&OhZNmO' );
define( 'AUTH_SALT',         '!q[Cbqm~,o;7XZJEajB&21husL2)Taf=C48+#LGa<%O9cO;4/+Ok=iI&RXx#kd}X' );
define( 'SECURE_AUTH_SALT',  '<mD!q2!Hl15KgX1D~cj4*6<_JY,xNEIu1GLA*u&0#uWh%|L)r]/;wc]ZJ<#91$wi' );
define( 'LOGGED_IN_SALT',    '>rCYzs_d?~h2 4_n&d7Y3ULb&f@:;KU/]OGKkj,-9Y1KTlV/v3]}d@,TCBP/`D<`' );
define( 'NONCE_SALT',        '|w|ba4WMs*9R<ne <]p_}U&^3~lv7RS(0IpHfN#A!YE8WAw4,9C|$bt(mYY)_iRw' );
define( 'WP_CACHE_KEY_SALT', 'T/HRDAXeA!<$kp0k-~KreAZWty|)[cGBqUupx*+hU>XL?cW,Q`%.snG7%id_sU A' );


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
