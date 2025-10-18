# PHP 8 + MySQL Docker Environment + Restaurant Ordering API

This project provides a complete Docker setup for PHP 8.3 with MySQL 8.0 connectivity, including PHPMyAdmin for database management.

## 🍔 **NEW: Restaurant Ordering API**

A fully functional backend service for restaurant mobile ordering with kitchen capacity management, VIP priority, and comprehensive testing.

**🚀 Quick Start:** See [QUICK_START.md](QUICK_START.md) | **📚 Full Documentation:** [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

### API Status: ✅ Live at http://localhost:8080/api

```powershell
# Test the API
curl http://localhost:8080/api/health

# Run automated tests
.\test_api.ps1
```

## 🚀 Features

- **PHP 8.3** with Apache
- **MySQL 8.0** database
- **PHPMyAdmin** for database management
- Pre-configured PHP extensions:
  - PDO_MySQL
  - MySQLi
  - mbstring
  - exif
  - pcntl
  - bcmath
  - gd
- **Composer** included
- Sample database initialization script
- Beautiful connection test page

## 📋 Prerequisites

- Docker Desktop installed
- Docker Compose installed

## 🛠️ Installation & Setup

1. **Clone or navigate to the project directory:**
   ```bash
   cd C:/Tao
   ```

2. **Configure environment variables (optional):**
   Edit the `.env` file to customize database credentials:
   ```env
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=myapp
   DB_USERNAME=app_user
   DB_PASSWORD=root_password
   ```

3. **Build and start the containers:**
   ```bash
   docker-compose up -d --build
   ```

4. **Wait for services to initialize:**
   The first startup may take a few minutes as MySQL initializes.

## 🌐 Access Points

Once the containers are running, you can access:

| Service | URL | Description |
|---------|-----|-------------|
| PHP Application | http://localhost:8080 | Main PHP application with connection test |
| PHPMyAdmin | http://localhost:8081 | Database management interface |
| MySQL | localhost:3306 | MySQL database (use any MySQL client) |

### PHPMyAdmin Login
- **Server:** mysql
- **Username:** root
- **Password:** root_password (or your custom password from .env)

## 📁 Project Structure

```
C:/Tao/
├── Dockerfile              # PHP container configuration
├── docker-compose.yml      # Docker services orchestration
├── .env                    # Environment variables
├── init.sql               # Database initialization script
├── src/                   # PHP application source code
│   └── index.php          # Connection test page
└── README.md              # This file
```

## 🗄️ Database Information

The setup automatically creates:
- Database: `myapp`
- Sample tables: `users`, `products`
- Sample data in both tables

## 💻 Docker Commands

### Start containers:
```bash
docker-compose up -d
```

### Stop containers:
```bash
docker-compose down
```

### View logs:
```bash
docker-compose logs -f
```

### Restart services:
```bash
docker-compose restart
```

### Rebuild containers:
```bash
docker-compose up -d --build
```

### Remove containers and volumes:
```bash
docker-compose down -v
```

## 🔧 Connecting to MySQL from PHP

### Using PDO:
```php
<?php
$host = getenv('DB_HOST') ?: 'mysql';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_DATABASE') ?: 'myapp';
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') ?: 'root_password';

$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

$pdo = new PDO($dsn, $username, $password, $options);
?>
```

### Using MySQLi:
```php
<?php
$host = getenv('DB_HOST') ?: 'mysql';
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') ?: 'root_password';
$database = getenv('DB_DATABASE') ?: 'myapp';
$port = getenv('DB_PORT') ?: '3306';

$mysqli = new mysqli($host, $username, $password, $database, $port);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>
```

## 📝 Adding Your PHP Files

Place your PHP files in the `src/` directory. They will be automatically served by Apache.

Example:
- `src/index.php` → http://localhost:8080/
- `src/test.php` → http://localhost:8080/test.php
- `src/api/users.php` → http://localhost:8080/api/users.php

## 🐛 Troubleshooting

### Container won't start
```bash
# Check container logs
docker-compose logs

# Check specific service logs
docker-compose logs php-apache
docker-compose logs mysql
```

### Can't connect to MySQL
1. Ensure containers are running: `docker-compose ps`
2. Wait 30-60 seconds for MySQL to fully initialize
3. Check MySQL logs: `docker-compose logs mysql`
4. Verify environment variables in `.env`

### Permission errors
```bash
# Fix permissions on Linux/Mac
sudo chown -R $USER:$USER src/

# On Windows, ensure Docker Desktop has access to the drive
```

### Reset everything
```bash
# Stop and remove all containers, networks, and volumes
docker-compose down -v

# Remove all images
docker-compose down --rmi all

# Rebuild from scratch
docker-compose up -d --build
```

## 🔒 Security Notes

⚠️ **Important:** The default configuration is for development only!

For production:
1. Change default passwords in `.env`
2. Use strong, unique passwords
3. Don't expose MySQL port (3306) externally
4. Remove PHPMyAdmin or secure it properly
5. Use environment-specific configurations
6. Enable HTTPS/SSL

## 📚 Additional Resources

- [PHP Official Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)

## 📄 License

This project is open source and available for educational purposes.

## 🤝 Contributing

Feel free to modify and extend this setup according to your needs!

---

## 🍔 Restaurant Ordering API

This project includes a complete **Restaurant Mobile Ordering Platform Backend API** with the following features:

### ✨ API Features

- **Order Management:** Create, list, and complete orders
- **Kitchen Capacity Control:** Configurable max active orders (default: 5)
- **VIP Priority:** VIP orders bypass capacity limits and get priority
- **Smart Queue:** Suggests next available pickup time when kitchen is full
- **Auto-Completion:** Background process to auto-complete old orders
- **Comprehensive Tests:** Full PHPUnit test coverage

### 📡 API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/orders` | Create new order |
| GET | `/api/orders/active` | List active orders |
| POST | `/api/orders/{id}/complete` | Complete an order |
| GET | `/api/orders/{id}` | Get specific order |
| GET | `/api/health` | Health check |

### 🚀 Quick Start API

1. **Ensure containers are running:**
   ```bash
   docker-compose up -d
   ```

2. **Install PHP dependencies:**
   ```bash
   docker exec -it php-apache-app composer install
   ```

3. **Test the API:**
   ```bash
   # Health check
   curl http://localhost:8080/api/health
   
   # Create an order
   curl -X POST http://localhost:8080/api/orders \
     -H "Content-Type: application/json" \
     -d '{"items":["burger","fries"],"pickup_time":"2025-12-31T12:00:00Z"}'
   
   # List active orders
   curl http://localhost:8080/api/orders/active
   ```

4. **Run unit tests:**
   ```bash
   docker exec -it php-apache-app composer test
   ```

### 📚 Complete API Documentation

See [API_DOCUMENTATION.md](API_DOCUMENTATION.md) for:
- Detailed endpoint documentation
- Request/response examples
- Business rules
- Error handling
- Configuration options

### 🧪 Running Tests

```bash
# Install dependencies (first time only)
docker exec -it php-apache-app composer install

# Run all tests
docker exec -it php-apache-app composer test

# Run specific test file
docker exec -it php-apache-app ./vendor/bin/phpunit tests/OrderServiceTest.php
```

### ⚙️ Configuration

Edit `.env` to configure:

```env
# Kitchen capacity (max active orders)
KITCHEN_CAPACITY=5

# Auto-complete orders after X seconds
AUTO_COMPLETE_SECONDS=300
```

### 📁 API Project Structure

```
src/
├── api.php                    # Main API entry point
├── config.php                 # Configuration
├── Router.php                 # API routing
├── Database.php              # Database helper
├── models/
│   └── Order.php             # Order model
├── services/
│   └── OrderService.php      # Business logic
├── controllers/
│   └── OrderController.php   # API controllers
└── cron.php                  # Background job

tests/
├── OrderServiceTest.php      # Service tests
└── OrderModelTest.php        # Model tests
```

---

**Happy Coding! 🎉**

