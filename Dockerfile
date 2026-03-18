# نستخدم نسخة PHP الرسمية مع Apache
FROM php:8.2-apache

# تثبيت الإضافات الضرورية لعمل Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl

# تفعيل خاصية الـ Rewrite في Apache (ضرورية لروابط Laravel)
RUN a2enmod rewrite

# تحديد مكان العمل داخل السيرفر
WORKDIR /var/www/html

# نسخ ملفات المشروع من جهازك إلى السيرفر
COPY . .

# تثبيت Composer داخل السيرفر
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-interaction --optimize-autoloader --no-dev

# إعطاء الصلاحيات للمجلدات التي يحتاج Laravel الكتابة فيها
RUN chown -R www-data:www-data storage bootstrap/cache

# تشغيل السيرفر على المنفذ 80
EXPOSE 80

# أمر تشغيل Apache
CMD ["apache2-foreground"]