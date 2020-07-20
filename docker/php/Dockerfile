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

# Install vim
RUN apt-get install -y vim

# Install letsencrypt & cerbot
RUN apt-get install -y software-properties-common \
  && apt-get install -y certbot python-certbot-apache

# Commandes de configuration HTTPS
RUN echo "ServerName adsy.com" >> /etc/apache2/apache2.conf
RUN mkdir -p /etc/apache2/ssl/
COPY adsy.com.crt /etc/apache2/ssl/adsy.com.crt
COPY adsy.com.key /etc/apache2/ssl/adsy.com.key
RUN a2enmod rewrite
RUN a2enmod ssl

EXPOSE 80
EXPOSE 443
