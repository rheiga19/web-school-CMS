# Gunacipta Web Application

A Laravel-based web application for Gunacipta educational institution.

## Requirements

- PHP 8.1 or higher
- Composer
- Node.js & NPM
- MySQL/MariaDB
- Web Server (Apache/Nginx)

## Installation Steps

1. Clone the repository:
```bash
git clone git@git.winteraccess.id:winter-access/gunacipta-web.git
```

```bash
cd gunacipta-web
```

```bash
composer install
```

```bash
cp .env.example .env
```

```bash
php artisan key:generate
```

```bash
npm install
```

```bash
npm run build
```

```bash
php artisan migrate
```

```bash
php artisan storage:link
```

## Deployment Guide

1. Server Requirements:
- Web server (Apache/Nginx)
- PHP 8.1+
- MySQL/MariaDB
- SSL Certificate (recommended)

2. Production Deployment:

```bash
composer install --optimize-autoloader --no-dev
```

```bash
php artisan config:cache
```

```bash
php artisan route:cache
```

```bash
php artisan view:cache
```

3. Web Server Configuration:
- Point domain to /public directory
- Configure SSL if using HTTPS
- Set proper permissions:
  - Storage directory: 775
  - Bootstrap/cache: 775
  - .env file: 644

4. Environment Setup:
- Update .env with production values:
  - APP_ENV=production
  - APP_DEBUG=false
  - APP_URL=https://your-domain.com
  - Configure database credentials
  - Set proper mail settings

5. Database:
```bash
php artisan migrate --force
```

## Features

- Vision and Mission showcase
- User authentication system
- Educational content management
- Responsive design
- Admin dashboard

## Maintenance

- Regular backups of database and storage
- Monitor error logs in storage/logs
- Keep dependencies updated
- Run security updates

## Security

- Keep Laravel framework updated
- Use HTTPS in production
- Secure .env file
- Regular security audits
- Implement rate limiting

## Support

For technical support or questions, contact the development team at Winter Access.

## License

This is a proprietary software. Unauthorized copying, modification, distribution, or use is strictly prohibited.

