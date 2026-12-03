<?php
/**
 * GetFoxChat for PrestaShop 8: prints the chat script on the storefront.
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class Getfoxchat extends Module
{
    const KEY = 'GETFOXCHAT_SITE_ID';
    const PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';

    public function __construct()
    {
        $this->name = 'getfoxchat';
        $this->tab = 'front_office_features';
        $this->version = '0.1.0';
        $this->author = 'GetFoxChat';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => _PS_VERSION_];
        $this->bootstrap = true;
        parent::__construct();
        $this->displayName = $this->trans('GetFoxChat', [], 'Modules.Getfoxchat.Admin');
        $this->description = $this->trans('Adds the GetFoxChat AI chat to your shop.', [], 'Modules.Getfoxchat.Admin');
    }

    public function install()
    {
        return parent::install() && $this->registerHook('displayBeforeBodyClosingTag');
    }

    public function uninstall()
    {
        return Configuration::deleteByName(self::KEY) && parent::uninstall();
    }

    public function getContent()
    {
        $output = '';
        if (Tools::isSubmit('submitGetfoxchat')) {
            $value = trim((string) Tools::getValue(self::KEY));
            if ($value !== '' && !preg_match(self::PATTERN, $value)) {
                $output .= $this->displayError($this->trans('This does not look like a GetFoxChat site ID.', [], 'Modules.Getfoxchat.Admin'));
            } else {
                Configuration::updateValue(self::KEY, $value);
                $output .= $this->displayConfirmation($this->trans('Saved.', [], 'Modules.Getfoxchat.Admin'));
            }
        }
        $current = htmlspecialchars((string) Configuration::get(self::KEY), ENT_QUOTES, 'UTF-8');
        $form = '<form method="post" class="defaultForm form-horizontal"><div class="panel"><div class="panel-heading">GetFoxChat</div>'
            . '<div class="form-group"><label class="control-label col-lg-3" for="gfc_site" title="From your GetFoxChat dashboard. Leave empty to turn the chat off.">Site ID</label>'
            . '<div class="col-lg-6"><input id="gfc_site" type="text" name="' . self::KEY . '" value="' . $current . '" class="form-control" placeholder="123e4567-e89b-12d3-a456-426614174000" />'
            . '<p class="help-block">From your GetFoxChat dashboard. The chat appears on the storefront only. Guide: https://getfoxchat.com/install/prestashop?ref=prestashop</p></div></div>'
            . '<div class="panel-footer"><button type="submit" name="submitGetfoxchat" class="btn btn-default pull-right">Save</button></div></div></form>';
        return $output . $form;
    }

    public function hookDisplayBeforeBodyClosingTag($params)
    {
        $id = (string) Configuration::get(self::KEY);
        if (!preg_match(self::PATTERN, $id)) {
            return '';
        }
        return '<script src="https://getfoxchat.com/widget.js" data-site-id="' . htmlspecialchars(strtolower($id), ENT_QUOTES, 'UTF-8') . '" defer></script>';
    }
}
