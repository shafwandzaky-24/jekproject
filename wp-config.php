<?php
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
define( 'DB_NAME', 'situsjek_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         ')E!ya0@C%Y=yzNc~R2c+!cCf2lcdC;#?M4tjnL4&BnJsv=UB?O.lIc9A Wm}HUs4' );
define( 'SECURE_AUTH_KEY',  'EYTvz#;8ExpqBlZU[zp:FC4<YU8E2P}8;X8nTGnx9RnR`e9}x)dut9D txsPyR+-' );
define( 'LOGGED_IN_KEY',    'RkGr:>:jdi@4pewF9CtMWkAg^phCbrFG-p59yt8i>aIced.*#)+=Pa|fjWG@>gVJ' );
define( 'NONCE_KEY',        'f|Hi,/cGP*2Od^&gSw]ugmT$drKEEU7lu6BzKDwL|&Ph-1o6}eQN(PM:$7j*_4N:' );
define( 'AUTH_SALT',        'GZL^cj=XQ*KW q#K ]5{rc9E*#cWVU44=]`TFxn0u+(P>>EaJ0_k[/(v:m8i]q6h' );
define( 'SECURE_AUTH_SALT', ')o)@WVSZuP6FmBK$1E9!O:8jM#95VB/6DWFI([=5[sc{>hH83:V&FMmMwZZUpp>w' );
define( 'LOGGED_IN_SALT',   'V?31,WfWo7ph)b5V(7+BSx_5z2tg:%ZLg{9!0];wxq@[5GQJ;QAwG[t{s][YVKi0' );
define( 'NONCE_SALT',       'DO2y+M^]^q+n^4&:szQtXrW}jAASbLua)jjG,jK3qsD@p_3#1kMqdVZkS!jvyKsa' );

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
