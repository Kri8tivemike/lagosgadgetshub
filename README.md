# Lagos Gadgets Hub

A modern e-commerce platform built on Bagisto framework, specializing in gadgets and electronics for the Lagos market.

## 🚀 About

Lagos Gadgets Hub is a comprehensive e-commerce solution designed to serve the growing tech market in Lagos, Nigeria. Built on the robust Bagisto framework, it provides a seamless shopping experience for customers looking for the latest gadgets, electronics, and tech accessories.

## ✨ Features

- **Multi-vendor Support**: Allow multiple vendors to sell their products
- **Responsive Design**: Mobile-first approach for optimal user experience
- **Multi-currency Support**: Support for NGN and other currencies
- **Advanced Product Management**: Comprehensive catalog management
- **Order Management**: Complete order lifecycle management
- **Customer Management**: User accounts, wishlists, and order history
- **Payment Integration**: Multiple payment gateway support
- **Inventory Management**: Real-time stock tracking
- **SEO Optimized**: Built-in SEO features for better search visibility
- **Admin Dashboard**: Comprehensive admin panel for store management

## 🛠 Tech Stack

- **Framework**: Laravel 11.x
- **E-commerce Platform**: Bagisto 2.3.x
- **PHP**: 8.2+
- **Database**: MySQL 8.0+
- **Frontend**: Vue.js, Tailwind CSS
- **Server**: Apache/Nginx

## 📋 Requirements

- PHP >= 8.2
- MySQL >= 8.0
- Composer
- Node.js >= 16.x
- NPM/Yarn
- Apache/Nginx web server

### PHP Extensions Required

- OpenSSL PHP Extension
- PDO PHP Extension
- Mbstring PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- BCMath PHP Extension
- GD PHP Extension
- Fileinfo PHP Extension
- Intl PHP Extension (recommended)

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/Kri8tivemike/lagosgadgetshub.git
cd lagosgadgetshub
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Setup

Create a MySQL database and update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lagosgadgetshub
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Run Migrations and Seeders

```bash
# Run database migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

### 6. Storage and Cache Setup

```bash
# Create storage link
php artisan storage:link

# Clear and cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 7. Build Assets

```bash
# Build frontend assets
npm run build

# For development
npm run dev
```

### 8. Start the Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## 🔧 Configuration

### Admin Access

Default admin credentials:
- **URL**: `http://localhost:8000/admin`
- **Email**: `admin@example.com`
- **Password**: `admin123`

### Payment Gateways

Configure payment gateways in the admin panel:
- Paystack (recommended for Nigerian market)
- Flutterwave
- PayPal
- Stripe

### Email Configuration

Update your `.env` file with email settings:

```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@lagosgadgetshub.com
MAIL_FROM_NAME="Lagos Gadgets Hub"
```

## 📱 Usage

### For Customers

1. **Browse Products**: Explore our extensive catalog of gadgets and electronics
2. **Create Account**: Register for personalized shopping experience
3. **Add to Cart**: Select products and add them to your shopping cart
4. **Checkout**: Complete your purchase with secure payment options
5. **Track Orders**: Monitor your order status and delivery progress

### For Vendors

1. **Vendor Registration**: Apply to become a vendor through the admin panel
2. **Product Management**: Add and manage your product listings
3. **Order Processing**: Handle customer orders and fulfillment
4. **Analytics**: Track sales performance and customer insights

### For Administrators

1. **Dashboard**: Monitor overall store performance
2. **Product Management**: Manage product catalog and categories
3. **Order Management**: Process and track all orders
4. **User Management**: Manage customers and vendors
5. **Settings**: Configure store settings and preferences

## 🔒 Security

- Regular security updates
- Input validation and sanitization
- CSRF protection
- SQL injection prevention
- XSS protection
- Secure password hashing

## 🚀 Deployment

### Production Deployment

1. **Server Setup**: Configure Apache/Nginx with PHP 8.2+
2. **Database**: Set up MySQL database
3. **Environment**: Configure production `.env` file
4. **Dependencies**: Run `composer install --optimize-autoloader --no-dev`
5. **Assets**: Build production assets with `npm run build`
6. **Permissions**: Set proper file permissions
7. **SSL**: Configure SSL certificate
8. **Caching**: Enable OPcache and Redis for better performance

### Environment Variables for Production

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

## 🤝 Contributing

We welcome contributions! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

- **Documentation**: [Bagisto Documentation](https://devdocs.bagisto.com/)
- **Community**: [Bagisto Forums](https://forums.bagisto.com/)
- **Issues**: [GitHub Issues](https://github.com/Kri8tivemike/lagosgadgetshub/issues)

## 🙏 Acknowledgments

- [Bagisto](https://bagisto.com/) - The amazing e-commerce framework
- [Laravel](https://laravel.com/) - The PHP framework for web artisans
- [Vue.js](https://vuejs.org/) - The progressive JavaScript framework
- [Tailwind CSS](https://tailwindcss.com/) - A utility-first CSS framework

## 📊 Project Status

- ✅ Core e-commerce functionality
- ✅ Multi-vendor support
- ✅ Payment gateway integration
- ✅ Mobile responsive design
- 🔄 Advanced analytics (in progress)
- 🔄 Mobile app development (planned)

---

**Made with ❤️ for the Lagos tech community**
