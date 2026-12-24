FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY assets/scss ./assets/scss
RUN mkdir -p public/assets && npm run build:css

FROM nginx:1.27-alpine

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY public /var/www/public
COPY --from=assets /app/public/assets/style.css /var/www/public/assets/style.css
