<?php

namespace Drupal\getfoxchat\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Settings form: the GetFoxChat site ID.
 */
class SettingsForm extends ConfigFormBase {

  const PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';

  public function getFormId() {
    return 'getfoxchat_settings';
  }

  protected function getEditableConfigNames() {
    return ['getfoxchat.settings'];
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['site_id'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Site ID'),
      '#default_value' => $this->config('getfoxchat.settings')->get('site_id'),
      '#description' => $this->t('From your GetFoxChat dashboard, for example 123e4567-e89b-12d3-a456-426614174000. Leave empty to turn the chat off. The chat appears on public pages only. More: https://getfoxchat.com/install/drupal?ref=drupal'),
      '#size' => 40,
    ];
    return parent::buildForm($form, $form_state);
  }

  public function validateForm(array &$form, FormStateInterface $form_state) {
    $value = trim((string) $form_state->getValue('site_id'));
    if ($value !== '' && !preg_match(self::PATTERN, $value)) {
      $form_state->setErrorByName('site_id', $this->t('This does not look like a GetFoxChat site ID.'));
    }
    parent::validateForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('getfoxchat.settings')->set('site_id', trim((string) $form_state->getValue('site_id')))->save();
    parent::submitForm($form, $form_state);
  }

}
