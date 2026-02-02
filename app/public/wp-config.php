<?php

# Database Configuration
define( 'DB_NAME', "local" );
define( 'DB_USER', "root" );
define( 'DB_PASSWORD', "root" );
define( 'DB_HOST', "localhost" );
define( 'DB_HOST_SLAVE', '127.0.0.1:3306' );
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');


$table_prefix = 'wp_q778v3aqg2_';

# Security Salts, Keys, Etc
define('AUTH_KEY',         'DhZQ8wWadA#%iowU_sZQ~eM+ J||lk#zt4/{LCL7j%ow%WA1/jz;WRZr3xpMS9pW');
define('SECURE_AUTH_KEY',  '-Io/eX8R?BlZKb!VA5r2a t?H[$8-H_M|R+oA9.A<]>zj]Ys;[hG%2e!v&}+U.WG');
define('LOGGED_IN_KEY',    'lSt`]ZG5Bi>&` 4^Yk:iu=-*i|IY}WnH~ujPH~lE1-jwmH?[L<8Cn $m*>w-d`O=');
define('NONCE_KEY',        '(fb5N7fXCl,rv+kM/)fQ.UaBv+.2$M!h[d:-Ww4W@fa^iVk*|UjuiPV8Uy@?sGL3');
define('AUTH_SALT',        'itjl|IW[vY|4A!j!PMi+WQ@H>kjn]{NOrhoq(j/49{+L}Kb*e|YM+BO~m rDQKX:');
define('SECURE_AUTH_SALT', 'B*&Lb(Y#C<mW8g^>P/KqGS$ p~VcEY9~SiYwP-7.Jj#eAr*tGU+wj?{?>C}hfE28');
define('LOGGED_IN_SALT',   '6?Gu[?^x^![P+GsB@pRp{1k3j.oD+6h-!fH4:dT|64Z?!]%)nNY8us+G}f +Lx6T');
define('NONCE_SALT',       'iEyL>k3AMmIU-a`eWSH Z]:k|o}]}{~$B1z.xs-]@).y7^z-R/69IYvC%Xvqh]~T');


# Localized Language Stuff
define( 'WP_HOME', 'http://localhost:10003' );
define( 'WP_SITEURL', 'http://localhost:10003' );
// Force HTTP for local so is_ssl() is false and no links use https (avoids ERR_SSL_PROTOCOL_ERROR).
if ( strpos( (string) WP_HOME, 'localhost' ) !== false || strpos( (string) WP_HOME, '.local' ) !== false || strpos( (string) WP_HOME, '127.0.0.1' ) !== false ) {
	$_SERVER['HTTPS'] = 'off';
}
$_SERVER['HTTPS'] = 'off';

define( 'WP_CACHE', true );

define( 'WP_AUTO_UPDATE_CORE', false );

define( 'PWP_NAME', 'teendrugtest' );

define( 'FS_METHOD', 'direct' );

define( 'FS_CHMOD_DIR', 0775 );

define( 'FS_CHMOD_FILE', 0664 );

define( 'PWP_ROOT_DIR', '/nas/wp' );

define( 'WPE_APIKEY', 'd7cacd0c957ffeed391084e89e54fae892b060e1' );

define( 'WPE_CLUSTER_ID', '401172' );

define( 'WPE_CLUSTER_TYPE', 'pod' );

define( 'WPE_ISP', true );

define( 'WPE_BPOD', false );

define( 'WPE_RO_FILESYSTEM', false );

define( 'WPE_LARGEFS_BUCKET', 'largefs.wpengine' );

define( 'WPE_SFTP_PORT', 2222 );

define( 'WPE_LBMASTER_IP', '' );

define( 'WPE_CDN_DISABLE_ALLOWED', false );

define( 'DISALLOW_FILE_MODS', false );

define( 'DISALLOW_FILE_EDIT', false );

define( 'DISABLE_WP_CRON', false );

define( 'WPE_FORCE_SSL_LOGIN', false );

define( 'FORCE_SSL_LOGIN', false );

/*SSLSTART*/ if ( isset($_SERVER['HTTP_X_WPE_SSL']) && $_SERVER['HTTP_X_WPE_SSL'] ) $_SERVER['HTTPS'] = 'on'; /*SSLEND*/

define( 'WPE_EXTERNAL_URL', false );

define( 'WP_POST_REVISIONS', false );

define( 'WPE_WHITELABEL', 'wpengine' );

define( 'WP_TURN_OFF_ADMIN_BAR', false );

define( 'WPE_BETA_TESTER', false );

umask(0002);

$wpe_cdn_uris=array ( );

$wpe_no_cdn_uris=array ( );

$wpe_content_regexs=array ( );

$wpe_all_domains=array ( 0 => 'teendrugtest.net', 1 => 'teendrugtest.wpengine.com', 2 => 'teendrugtest.wpenginepowered.com', 3 => 'www.teendrugtest.net', );

$wpe_varnish_servers=array ( 0 => '127.0.0.1', );

$wpe_special_ips=array ( 0 => '35.231.199.176', 1 => 'pod-401172-utility.pod-401172.svc.cluster.local', );

$wpe_ec_servers=array ( );

$wpe_largefs=array ( );

$wpe_netdna_domains=array ( );

$wpe_netdna_domains_secure=array ( );

$wpe_netdna_push_domains=array ( );

$wpe_domain_mappings=array ( );

$memcached_servers=array ( 'default' =>  array ( 0 => 'unix:///tmp/memcached.sock', ), );


# WP Engine ID


# WP Engine Settings




define( 'WP_DEBUG', false );


# That's It. Pencils down
if ( !defined('ABSPATH') )
	define('ABSPATH', __DIR__ . '/');
require_once(ABSPATH . 'wp-settings.php');

















define( 'WPE_SFTP_ENDPOINT', '34.23.111.240' );

/*MEMCACHED_ENV_START*/ if (isset($_ENV['WPE_CACHE_HOST'])) $memcached_servers=array ( 'default' =>  array ( 0 => $_ENV['WPE_CACHE_HOST'], ), ); /*MEMCACHED_ENV_END*/
