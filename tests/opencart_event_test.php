<?php
// Runs the OpenCart footer event against stand-in classes (OpenCart is not installed).
namespace Opencart\System\Engine { class Controller { public $config; } }
namespace {
class FakeConfig { public $v = []; function get($k) { return $this->v[$k] ?? null; } }
require __DIR__ . '/../cms/opencart/getfoxchat/catalog/controller/event/getfoxchat.php';
$ok = true; function check($c, $m) { global $ok; if (!$c) { $ok = false; echo "FAIL: $m\n"; } else echo "ok: $m\n"; }
$c = new \Opencart\Catalog\Controller\Extension\Getfoxchat\Event\Getfoxchat();
$c->config = new FakeConfig();
$html = '<html><body>x</body></html>'; $route = 'common/footer'; $args = [];
$o = $html; $c->index($route, $args, $o); check($o === $html, 'nothing added when module is off');
$c->config->v = ['module_getfoxchat_status' => 1, 'module_getfoxchat_site_id' => 'nope'];
$o = $html; $c->index($route, $args, $o); check($o === $html, 'nothing added for a wrong ID');
$c->config->v = ['module_getfoxchat_status' => 0, 'module_getfoxchat_site_id' => '123e4567-e89b-12d3-a456-426614174000'];
$o = $html; $c->index($route, $args, $o); check($o === $html, 'nothing added when status is off');
$c->config->v = ['module_getfoxchat_status' => 1, 'module_getfoxchat_site_id' => '123E4567-E89B-12D3-A456-426614174000'];
$o = $html; $c->index($route, $args, $o);
check($o === '<html><body>x<script src="https://getfoxchat.com/widget.js" data-site-id="123e4567-e89b-12d3-a456-426614174000" defer></script></body></html>', 'tag added before </body> with lowercase ID');
exit($ok ? 0 : 1);
}
