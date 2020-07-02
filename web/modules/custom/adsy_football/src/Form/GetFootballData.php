<?php

namespace Drupal\adsy_football\Form;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Class GetFootballData.
 */
class GetFootballData extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'get_football_data';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['player_id'] = [
      '#type' => 'number',
      '#title' => $this
        ->t('ID joueur'),
    ];
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {

    $client = \Drupal::httpClient();
    $token = 'fs2ywhhaDvHVHTY0yN6Mx7sCmn1ebS5PldsCGNmSxpN7y3KDgTautbrhyUfB';
    $player_id = $form_state->getValue('player_id');

    $request = $client->get(sprintf('https://soccer.sportmonks.com/api/v2.0/players/%s?api_token=%s', $player_id, $token),
      ['headers' => ['Accept' => 'application/json']]);
    $data = Json::decode($request->getBody())['data'];
    \Drupal::messenger()->addMessage($data['fullname']);
  }

}
