<?php
namespace Opencart\Catalog\Controller\Extension\Getfoxchat\Event;

class Getfoxchat extends \Opencart\System\Engine\Controller {
	public function index(string &$route, array &$args, mixed &$output): void {
		$id = (string)$this->config->get('module_getfoxchat_site_id');
		if (!$this->config->get('module_getfoxchat_status') || !preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $id)) {
			return;
		}
		$tag = '<script src="https://getfoxchat.com/widget.js" data-site-id="' . htmlspecialchars(strtolower($id), ENT_QUOTES, 'UTF-8') . '" defer></script>';
		$output = str_ireplace('</body>', $tag . '</body>', (string)$output);
	}
}
