<?php
namespace Opencart\Admin\Controller\Extension\LiveRussian\Language;

class LiveRussian extends \Opencart\System\Engine\Controller {
    private const ROUTE = 'extension/live_russian/language/live_russian';
    private const EXTENSION = 'live_russian';

    public function index(): void {
        $this->load->language(self::ROUTE);
        $this->document->setTitle($this->language->get('heading_title'));
        $this->load->model('localisation/language');
        $info = $this->model_localisation_language->getLanguageByCode('ru-ru');
        $owned = $info && ($info['extension'] ?? '') === self::EXTENSION;
        $error = $owned ? '' : $this->language->get('error_binding');
        if (($this->request->server['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!$this->user->hasPermission('modify', self::ROUTE)) {
                $error = $this->language->get('error_permission');
            }
            $status = $this->request->post['language_live_russian_status'] ?? '0';
            if (!is_scalar($status) || !in_array((string)$status, ['0', '1'], true)) {
                $error = $this->language->get('error_status');
            }
            if (!$error && !(int)$status && ($this->config->get('config_language_admin') === 'ru-ru'
                || $this->config->get('config_language') === 'ru-ru'
                || $this->config->get('config_language_catalog') === 'ru-ru')) {
                $error = $this->language->get('error_default');
            }
            if (!$error) {
                $info['status'] = (int)$status;
                $this->model_localisation_language->editLanguage((int)$info['language_id'], $info);
                $this->load->model('setting/setting');
                $this->model_setting_setting->editSetting('language_live_russian', ['language_live_russian_status' => (int)$status]);
                $this->session->data['success'] = $this->language->get('text_success');
                $this->response->redirect($this->url->link(self::ROUTE, 'user_token=' . $this->session->data['user_token'], true));
                return;
            }
        }
        $token = 'user_token=' . $this->session->data['user_token'];
        $data['action'] = $this->url->link(self::ROUTE, $token, true);
        $data['back'] = $this->url->link('marketplace/extension', $token . '&type=language', true);
        $data['breadcrumbs'] = [
            ['text' => $this->language->get('text_home'), 'href' => $this->url->link('common/dashboard', $token, true)],
            ['text' => $this->language->get('text_extension'), 'href' => $data['back']],
            ['text' => $this->language->get('heading_title'), 'href' => $data['action']]
        ];
        $data['language_live_russian_status'] = $owned ? (int)$info['status'] : 0;
        $data['error_warning'] = $error;
        $data['success'] = $this->session->data['success'] ?? '';
        unset($this->session->data['success']);
        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');
        $this->response->setOutput($this->load->view(self::ROUTE, $data));
    }

    public function install(): void {
        if (!$this->user->hasPermission('modify', 'extension/language')) return;
        $this->load->model('localisation/language');
        $info = $this->model_localisation_language->getLanguageByCode('ru-ru');
        if (!$info) {
            $language_id = $this->model_localisation_language->addLanguage([
                'name' => 'Русский', 'code' => 'ru-ru',
                'locale' => 'ru_RU.UTF-8,ru_RU,ru-ru,ru,russian',
                'extension' => self::EXTENSION, 'sort_order' => 1, 'status' => 1
            ]);
            $this->load->model('extension/live_russian/language/live_russian');
            $this->model_extension_live_russian_language_live_russian->translateReferenceData($language_id);
            $status = 1;
        } else {
            $status = ($info['extension'] ?? '') === self::EXTENSION ? (int)$info['status'] : 0;
        }
        $this->load->model('setting/setting');
        $this->model_setting_setting->editSetting('language_live_russian', ['language_live_russian_status' => $status]);
    }

    public function uninstall(): void {
        if (!$this->user->hasPermission('modify', 'extension/language')) return;
        $this->load->model('localisation/language');
        $info = $this->model_localisation_language->getLanguageByCode('ru-ru');
        if ($info && ($info['extension'] ?? '') === self::EXTENSION) {
            $this->model_localisation_language->deleteLanguage((int)$info['language_id']);
        }
        $this->load->model('setting/setting');
        $this->model_setting_setting->deleteSetting('language_live_russian');
    }
}
