<?php
// Runs the Drupal hook against stand-in classes (Drupal is not installed).
namespace Drupal { class Cfg { function get($k) { return $GLOBALS['site_id']; } }
class Admin { function isAdminRoute() { return $GLOBALS['admin']; } }
class Drupal { static function service($n) { return new Admin(); } static function config($n) { return new Cfg(); } } }
namespace {
class_alias('Drupal\Drupal', 'Drupal');
require __DIR__ . '/../cms/drupal/getfoxchat/getfoxchat.module';
$ok = true; function check($c, $m) { global $ok; if (!$c) { $ok = false; echo "FAIL: $m\n"; } else echo "ok: $m\n"; }
$admin = false; $site_id = '';
$a = []; getfoxchat_page_attachments($a); check(!isset($a['#attached']), 'no script without a site ID');
$site_id = 'nope'; $a = []; getfoxchat_page_attachments($a); check(!isset($a['#attached']), 'no script for a wrong ID');
$site_id = '123E4567-E89B-12D3-A456-426614174000'; $admin = true; $a = []; getfoxchat_page_attachments($a); check(!isset($a['#attached']), 'no script on admin pages');
$admin = false; $a = []; getfoxchat_page_attachments($a);
$el = $a['#attached']['html_head'][0][0] ?? [];
check(($el['#tag'] ?? '') === 'script' && $el['#attributes']['src'] === 'https://getfoxchat.com/widget.js' && $el['#attributes']['data-site-id'] === '123e4567-e89b-12d3-a456-426614174000' && $el['#attributes']['defer'] === true, 'script element with lowercase ID on public pages');
check(in_array('config:getfoxchat.settings', $a['#cache']['tags'], true), 'cache tag set');
exit($ok ? 0 : 1);
}
