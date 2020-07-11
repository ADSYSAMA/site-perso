# Projet site perso #

* $ vendor/bin/phpcs --standard=Drupal  --standard=DrupalPractice --extensions=php,module,css web/modules/custom
* $ vendor/bin/phpcs --standard=Drupal  --standard=DrupalPractice --extensions=php,theme web/themes/custom


#### Utilisez le thème et build le css

Dans le dossier thème
- ``npm install``
- ``npm install -g sass``
- build le css : ``sass scss/style.scss css/style.css``
