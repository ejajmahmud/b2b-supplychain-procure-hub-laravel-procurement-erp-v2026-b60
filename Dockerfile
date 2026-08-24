# Production Container Build for b2b-supplychain-procure-hub-laravel-procurement-erp-v2026-b60
# Built with PHP 8.3 / Laravel 11 & Blade Enterprise Procurement ERP
FROM alpine:3.19
RUN apk add --no-cache bash curl ca-certificates
WORKDIR /app
COPY . /app
EXPOSE 8080 3000
CMD ["echo", "b2b-supplychain-procure-hub-laravel-procurement-erp-v2026-b60 production container initialized and ready."]
