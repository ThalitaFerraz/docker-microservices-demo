# Imagem base do PHP com Apache (servidor web)
FROM php:8.2-apache

# Instala a extensão mysqli para conectar ao MySQL
RUN docker-php-ext-install mysqli

# Copia o código da aplicação para a pasta padrão do Apache
COPY index.php /var/www/html/index.php
