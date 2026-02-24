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

 * * MySQL settings

 * * Secret keys

 * * Database table prefix

 * * ABSPATH

 *

 * @link https://wordpress.org/support/article/editing-wp-config-php/

 *

 * @package WordPress

 */


// ** MySQL settings - You can get this info from your web host ** //

/** The name of the database for WordPress */

define( 'DB_NAME', "psd_test" );


/** MySQL database username */

define( 'DB_USER', "psd_test" );


/** MySQL database password */

define( 'DB_PASSWORD', "vBTA6RNz" );


/** MySQL hostname */

define( 'DB_HOST', "db.dw181.webglobe.com" );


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

define( 'AUTH_KEY',         'iNA)PHed:-b0Oqus-.TWX XZ]-y9!Aw5J<P05#nKs!al-9f2zfQ,JJ8#w%|!;*(m' );

define( 'SECURE_AUTH_KEY',  'Vq((<fW~7BUaKEb<]fukTa<b?%5*U9FB:^6Eu<g~vw6mlWp/Jqem;ei9.~KZo2ye' );

define( 'LOGGED_IN_KEY',    'k[^X)GEVDeZD*WHAt3%2>?EY ;zD(2:>Iclbx)2@E93K&Zy3<ZMArv+;,0+mXUjn' );

define( 'NONCE_KEY',        'DyA]BaDdUa|L4;ucl}OTrii.?0,6D$&+:aaAHBRkac+CNLjDCicneT!#9&@Z+62d' );

define( 'AUTH_SALT',        'hfnNBF>EAZfdJ.zo/]LSadXR9sKl[@d_QL}=bvR7m{y$_}]{c}?S$AcX{~WI+ 9*' );

define( 'SECURE_AUTH_SALT', 'Q|8GZl`&2j]G^I3{{l50>:i{rD+<,%Jd1V]o^22vKx:RNFPpPJVm2%nRs<%zl0q0' );

define( 'LOGGED_IN_SALT',   '8E%1i,C?}~}h*Y|Y;sXb}E%@qbnlE` OPJ;8f6WC1`M|L!VPKeg~xr8dQ/V.1,cT' );

define( 'NONCE_SALT',       'wga]P[JS3@X8(V5UE9_vKmtr%oX_pRh-lC(*ti 4gm0SCNS_,;vrGYz.2?0DK,Y`' );


/**#@-*/


/**

 * WordPress database table prefix.

 *

 * You can have multiple installations in one database if you give each

 * a unique prefix. Only numbers, letters, and underscores please!

 */

$table_prefix = 'htsl_';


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

define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */




/* That's all, stop editing! Happy publishing. */


/** Absolute path to the WordPress directory. */

if ( ! defined( 'ABSPATH' ) ) {

	define( 'ABSPATH', __DIR__ . '/' );

}


/** Sets up WordPress vars and included files. */

require_once ABSPATH . 'wp-settings.php';

