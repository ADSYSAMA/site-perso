ARG DRUPAL_VERSION
FROM drupal:${DRUPAL_VERSION}-apache as client_php

RUN echo $DRUPAL_VERSION

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
