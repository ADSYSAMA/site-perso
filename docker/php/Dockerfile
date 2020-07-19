ARG DRUPAL_VERSION
FROM drupal:${DRUPAL_VERSION}-apache as client_php

RUN echo $DRUPAL_VERSION

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer global require hirak/prestissimo

# Install npm
RUN apt-get install -y curl \
  && curl -sL https://deb.nodesource.com/setup_9.x | bash - \
  && apt-get install -y nodejs \
  && curl -L https://www.npmjs.com/install.sh | sh

# Install GIT
RUN apt-get install -y git
