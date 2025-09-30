# Используем официальный образ PHP с Apache
FROM php:8.1-apache

# Устанавливаем необходимые расширения PHP для работы с MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Копируем файлы приложения в контейнер
COPY index.php /var/www/html/

# Включаем mod_rewrite для Apache
RUN a2enmod rewrite

# Устанавливаем рабочую директорию
WORKDIR /var/www/html

# Открываем порт 80
EXPOSE 80

# Запускаем Apache в foreground режиме
CMD ["apache2-foreground"]