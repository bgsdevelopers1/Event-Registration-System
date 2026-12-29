FROM php:8.2-apache

# Enable Apache modules required for .htaccess routing and security headers
RUN a2enmod rewrite headers

# Verify curl extension is already built into php:8.2-apache (no redundant curl install)
RUN php -r "if (!extension_loaded('curl')) { fwrite(STDERR, 'curl extension missing\n'); exit(1); }"

# Install GD PNG support required by libs/phpqrcode to generate QR code PNGs
RUN apt-get update && apt-get install -y --no-install-recommends libpng-dev \
    && docker-php-ext-install gd \
    && rm -rf /var/lib/apt/lists/*

# Allow .htaccess overrides inside DocumentRoot and suppress ServerTokens
RUN printf "<Directory /var/www/html>\n\tOptions -Indexes +FollowSymLinks\n\tAllowOverride All\n\tRequire all granted\n</Directory>\nServerTokens Prod\nServerSignature Off\n" > /etc/apache2/conf-available/app-override.conf \
    && a2enconf app-override

# Copy application source into Apache DocumentRoot
COPY . /var/www/html/

# Configure writable upload & QR temp directories
RUN mkdir -p /var/www/html/uploads /var/www/html/temp \
    && chown -R www-data:www-data /var/www/html/uploads /var/www/html/temp \
    && chmod -R 775 /var/www/html/uploads /var/www/html/temp

# Set recommended production PHP defaults
RUN printf "display_errors=Off\nlog_errors=On\nupload_max_filesize=8M\npost_max_size=10M\nsession.cookie_httponly=1\nsession.use_strict_mode=1\n" > /usr/local/etc/php/conf.d/app.ini

EXPOSE 8080

# Inline $PORT binding (no external entrypoint script to avoid Windows CRLF/chmod issues)
CMD ["/bin/sh", "-c", "PORT=${PORT:-8080}; sed -ri \"s/^Listen .*/Listen ${PORT}/\" /etc/apache2/ports.conf; sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
