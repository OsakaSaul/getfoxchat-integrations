<?php
// Runs the PrestaShop module's hook against stand-in classes (PrestaShop is not installed).
define('_PS_VERSION_', '8.1.0');
class Module { public $name; public function __construct() {} public function trans($s) { return $s; } public function registerHook($h) { return true; } public function install() { return true; } public function uninstall() { return true; } public function displayError($m) { return "E:$m"; } public function displayConfirmation($m) { return "OK:$m"; } }
class Configuration { static $v = []; static function get($k) { return self::$v[$k] ?? ''; } static function updateValue($k, $x) { self::$v[$k] = $x; return true; } static function deleteByName($k) { unset(self::$v[$k]); return true; } }
class Tools { static $post = []; static function isSubmit($k) { return isset(self::$post[$k]); } static function getValue($k) { return self::$post[$k] ?? ''; } }
require __DIR__ . '/../cms/prestashop/getfoxchat/getfoxchat.php';
$m = new Getfoxchat();
$ok = true; function check($c, $msg) { global $ok; if (!$c) { $ok = false; echo "FAIL: $msg\n"; } else echo "ok: $msg\n"; }
check($m->hookDisplayBeforeBodyClosingTag([]) === '', 'no tag without a site ID');
Tools::$post = ['submitGetfoxchat' => 1, 'GETFOXCHAT_SITE_ID' => 'nope'];
check(strpos($m->getContent(), 'E:') === 0, 'a wrong ID is refused');
check(Configuration::get('GETFOXCHAT_SITE_ID') === '', 'a wrong ID is not saved');
Tools::$post = ['submitGetfoxchat' => 1, 'GETFOXCHAT_SITE_ID' => '123E4567-E89B-12D3-A456-426614174000'];
$m->getContent();
check($m->hookDisplayBeforeBodyClosingTag([]) === '<script src="https://getfoxchat.com/widget.js" data-site-id="123e4567-e89b-12d3-a456-426614174000" defer></script>', 'the tag is printed with the saved ID');
$m->uninstall();
check($m->hookDisplayBeforeBodyClosingTag([]) === '', 'uninstall removes the setting');
exit($ok ? 0 : 1);
