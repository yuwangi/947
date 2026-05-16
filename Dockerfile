# ============================================
# 全栈 Dockerfile — PHP 后端 + Node.js 前端
# docker build -t app . && docker run -p 80:80 app
# ============================================

# Stage 1: 构建前端
FROM node:20-alpine AS frontend-builder
WORKDIR /app
COPY frontend/package*.json ./
RUN npm config set registry https://registry.npmmirror.com && npm install
COPY frontend/ .
RUN npm run build

# Stage 2: 最终镜像（PHP-FPM + Nginx）
FROM php:8.2-fpm
WORKDIR /var/www

# 安装 nginx supervisor 和 PHP 扩展
RUN apt-get update && apt-get install -y --no-install-recommends \
    nginx supervisor libpng-dev libonig-dev libxml2-dev libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring gd zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
# 设置后端
COPY backend/ /var/www/

RUN composer install --no-dev --no-interaction

# 拷贝前端构建产物
COPY --from=frontend-builder /app/dist /usr/share/nginx/html

COPY frontend/nginx.conf /etc/nginx/sites-available/default

# Supervisor 配置
RUN printf '[supervisord]\nnodaemon=true\n\n[program:nginx]\ncommand=nginx -g "daemon off;"\nautorestart=true\n\n[program:php-fpm]\ncommand=php-fpm\nautorestart=true\n' > /etc/supervisor/conf.d/app.conf

EXPOSE 80
CMD ["supervisord", "-c", "/etc/supervisor/supervisord.conf"]
