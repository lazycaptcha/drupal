<?php

namespace Drupal\lazycaptcha\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * LazyCaptcha configuration form.
 */
class SettingsForm extends ConfigFormBase {

    protected function getEditableConfigNames(): array {
        return ['lazycaptcha.settings'];
    }

    public function getFormId(): string {
        return 'lazycaptcha_settings_form';
    }

    public function buildForm(array $form, FormStateInterface $form_state): array {
        $config = $this->config('lazycaptcha.settings');

        $form['keys'] = [
            '#type' => 'details',
            '#title' => $this->t('API keys'),
            '#open' => TRUE,
        ];
        $form['keys']['site_key'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Site key'),
            '#description' => $this->t('Public site key (UUID) from your LazyCaptcha dashboard.'),
            '#default_value' => $config->get('site_key'),
            '#required' => TRUE,
        ];
        $form['keys']['secret_key'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Secret key'),
            '#description' => $this->t('Private secret for server-side verification. Do not share.'),
            '#default_value' => $config->get('secret_key'),
            '#required' => TRUE,
        ];
        $form['keys']['base_url'] = [
            '#type' => 'url',
            '#title' => $this->t('LazyCaptcha URL'),
            '#description' => $this->t('Your LazyCaptcha instance. Default: https://lazycaptcha.com'),
            '#default_value' => $config->get('base_url') ?: 'https://lazycaptcha.com',
            '#required' => TRUE,
        ];

        $form['widget'] = [
            '#type' => 'details',
            '#title' => $this->t('Widget appearance'),
            '#open' => TRUE,
        ];
        $form['widget']['type'] = [
            '#type' => 'select',
            '#title' => $this->t('Challenge type'),
            '#options' => [
                'auto' => $this->t('Auto (recommended)'),
                'image_puzzle' => $this->t('Image puzzles'),
                'pow' => $this->t('Proof of Work (invisible)'),
                'behavioral' => $this->t('Behavioral (invisible)'),
                'text_math' => $this->t('Text / Math'),
                'press_hold' => $this->t('Press and Hold'),
                'rotate_align' => $this->t('Rotate to Align (high-friction, multi-round)'),
            ],
            '#default_value' => $config->get('type') ?: 'auto',
        ];
        $form['widget']['theme'] = [
            '#type' => 'select',
            '#title' => $this->t('Theme'),
            '#options' => [
                'light' => $this->t('Light'),
                'dark' => $this->t('Dark'),
                'auto' => $this->t('Auto (follow site / OS preference)'),
            ],
            '#default_value' => $config->get('theme') ?: 'auto',
        ];
        $form['widget']['widget'] = [
            '#type' => 'select',
            '#title' => $this->t('Widget preset'),
            '#options' => [
                'standard' => $this->t('Standard'),
                'compact' => $this->t('Compact'),
                'newsletter' => $this->t('Newsletter'),
                'login' => $this->t('Login'),
            ],
            '#default_value' => $config->get('widget') ?: 'standard',
            '#description' => $this->t('Newsletter stays intentionally skinny. Login keeps the sequence UI minimal.'),
        ];
        $form['widget']['width'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Width override'),
            '#description' => $this->t('Optional CSS width value. The hosted widget caps widths at 500px.'),
            '#default_value' => $config->get('width') ?: '',
        ];

        $form['network'] = [
            '#type' => 'details',
            '#title' => $this->t('Network'),
        ];
        $form['network']['timeout'] = [
            '#type' => 'number',
            '#title' => $this->t('Verification timeout (seconds)'),
            '#min' => 1,
            '#max' => 30,
            '#default_value' => $config->get('timeout') ?: 5,
        ];

        return parent::buildForm($form, $form_state);
    }

    public function submitForm(array &$form, FormStateInterface $form_state): void {
        $this->config('lazycaptcha.settings')
            ->set('site_key', trim($form_state->getValue('site_key')))
            ->set('secret_key', trim($form_state->getValue('secret_key')))
            ->set('base_url', rtrim($form_state->getValue('base_url'), '/'))
            ->set('type', $form_state->getValue('type'))
            ->set('theme', $form_state->getValue('theme'))
            ->set('widget', $form_state->getValue('widget'))
            ->set('width', trim((string) $form_state->getValue('width')))
            ->set('timeout', (int) $form_state->getValue('timeout'))
            ->save();

        parent::submitForm($form, $form_state);
    }
}
