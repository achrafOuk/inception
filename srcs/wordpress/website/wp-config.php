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
define( 'AUTH_KEY',          '7U(rqwcAR?v(n@j_*eLX>co&W=^2.0vo gYQkFaWX#a`o2tF<V/fhw2:uj`+foq~' );
define( 'SECURE_AUTH_KEY',   'w(DW&]Y&7rXGl8D#[7Rz;T/-C]9mO~%pthh*P[_XStOXv>@Os D12G-9v^qT+WYd' );
define( 'LOGGED_IN_KEY',     ',tss_wMBK96:_i,,Z}NRB~j,q)RsKaao}W3mA`^zTAFb3+j>Lt><o;-8B*%M;9#7' );
define( 'NONCE_KEY',         '?7|@05cC*WPNLj.7= Xv!7.7J_h+3b}G~Fwr@3G%I~aYsODgqn>XhvbverPrx)i{' );
define( 'AUTH_SALT',         '7!?i[Td|[Ay:Z;:26{m)Ez/i^S5M_q%AqRM7kHeG_>:S2zkcz.!:#UH7x),boU.!' );
define( 'SECURE_AUTH_SALT',  '84Hs<D;TDqVM&N@]q{_4b4(}8b, P3kQwEQjFV@5)&ELnWTY6L0y39Dax}5<qGX5' );
define( 'LOGGED_IN_SALT',    '0~!TzW&d,~EA`<VDzR}dk_9F%HOFCrzd7[!80j?l3`;$%;}Z%>?YBW]&g|)i[0sD' );
define( 'NONCE_SALT',        'fymW.nrgT%dvL,ZR9n<NF]B<0XMnN*dEJy<sci.y;]EI%Xb${D*mjo:h5|uJ)zB2' );
define( 'WP_CACHE_KEY_SALT', '{hj9(H_2 ?>Em(%Glm__UCz9~+1_WPqogd=A:8skkkY|d%F>?(T`svWs+Lof{G.8' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */


define('WP_HOME', 'https://localhost');
define('WP_SITEURL', 'https://localhost');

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
