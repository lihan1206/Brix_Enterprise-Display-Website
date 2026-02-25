FROM php:8.2-apache

# 安装系统依赖和PHP扩展（尽量减少APT依赖以提高稳定性）
RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    && docker-php-ext-install -j$(nproc) pdo pdo_mysql mysqli \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# 设置工作目录
WORKDIR /var/www/html

# 复制应用代码
COPY . /var/www/html/

# 创建上传目录并设置权限
RUN mkdir -p /var/www/html/uploads && \
    chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html

# 配置Apache
RUN echo '<Directory /var/www/html>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/app.conf && \
    a2enconf app

# 创建.htaccess文件用于URL重写
RUN echo 'RewriteEngine On\n\
RewriteCond %{REQUEST_FILENAME} !-f\n\
RewriteCond %{REQUEST_FILENAME} !-d\n\
RewriteRule ^(.*)$ /index.php [QSA,L]' > /var/www/html/.htaccess

EXPOSE 80

CMD ["apache2-foreground"]
