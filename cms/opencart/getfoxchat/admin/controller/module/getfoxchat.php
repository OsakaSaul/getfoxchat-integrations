<?php
namespace Opencart\Admin\Controller\Extension\Getfoxchat\Module;

class Getfoxchat extends \Opencart\System\Engine\Controller {
	public function index(): void {
		$this->load->language('extension/getfoxchat/module/getfoxchat');
		$this->document->setTitle($this->language->get('heading_title'));
		$data['breadcrumbs'] = [];
		$data['breadcrumbs'][] = ['text' => $this->language->get('text_home'), 'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])];
		$data['breadcrumbs'][] = ['text' => $this->language->get('text_extension'), 'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module')];
		$data['breadcrumbs'][] = ['text' => $this->language->get('heading_title'), 'href' => $this->url->link('extension/getfoxchat/module/getfoxchat', 'user_token=' . $this->session->data['user_token'])];
		$data['save'] = $this->url->link('extension/getfoxchat/module/getfoxchat.save', 'user_token=' . $this->session->data['user_token']);
		$data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module');
		$data['module_getfoxchat_site_id'] = $this->config->get('module_getfoxchat_site_id');
		$data['module_getfoxchat_status'] = $this->config->get('module_getfoxchat_status');
		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');
		$this->response->setOutput($this->load->view('extension/getfoxchat/module/getfoxchat', $data));
	}

	public function save(): void {
		$this->load->language('extension/getfoxchat/module/getfoxchat');
		$json = [];
		if (!$this->user->hasPermission('modify', 'extension/getfoxchat/module/getfoxchat')) {
			$json['error'] = $this->language->get('error_permission');
		}
		$id = trim((string)($this->request->post['module_getfoxchat_site_id'] ?? ''));
		if (!$json && $id !== '' && !preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $id)) {
			$json['error'] = $this->language->get('error_site_id');
		}
		if (!$json) {
			$this->load->model('setting/setting');
			$this->model_setting_setting->editSetting('module_getfoxchat', ['module_getfoxchat_site_id' => $id, 'module_getfoxchat_status' => (int)($this->request->post['module_getfoxchat_status'] ?? 0)]);
			$json['success'] = $this->language->get('text_success');
		}
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function install(): void {
		if ($this->user->hasPermission('modify', 'extension/module')) {
			$this->load->model('setting/event');
			$this->model_setting_event->addEvent(['code' => 'getfoxchat', 'description' => 'GetFoxChat script', 'trigger' => 'catalog/view/common/footer/after', 'action' => 'extension/getfoxchat/event/getfoxchat', 'status' => 1, 'sort_order' => 1]);
		}
	}

	public function uninstall(): void {
		if ($this->user->hasPermission('modify', 'extension/module')) {
			$this->load->model('setting/event');
			$this->model_setting_event->deleteEventByCode('getfoxchat');
			$this->load->model('setting/setting');
			$this->model_setting_setting->deleteSetting('module_getfoxchat');
		}
	}
}
