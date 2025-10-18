# 🚀 Quick Start Guide

## Get Started in 3 Minutes!

### Prerequisites
- Docker Desktop installed and running
- PowerShell or Terminal

### Step 1: Start the Application (30 seconds)

```powershell
cd C:\Tao
docker-compose up -d
```

Wait for containers to start...

### Step 2: Install Dependencies (20 seconds)

```powershell
docker exec php-apache-app composer install
```

### Step 3: Test the API (10 seconds)

```powershell
# Test health check
curl http://localhost:8080/api/health

# Run automated test suite
.\test_api.ps1
```

## 🎉 You're Done!

Your Restaurant Ordering API is now running!

## 🌐 Access Points

| Service | URL | Description |
|---------|-----|-------------|
| **API** | http://localhost:8080/api | REST API endpoints |
| **Web UI** | http://localhost:8080 | Connection test page |
| **PHPMyAdmin** | http://localhost:8081 | Database management |

## 📚 Next Steps

1. **Read API Documentation:** See [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
2. **Run Tests:** See [TESTING.md](TESTING.md)
3. **Review Code:** Check out the `src/` directory
4. **Customize:** Edit `.env` for configuration

## 🔧 Common Commands

```powershell
# Stop containers
docker-compose down

# View logs
docker-compose logs -f

# Restart
docker-compose restart

# Run unit tests
docker exec php-apache-app composer test
```

## 📋 Quick API Test

### Create an Order
```powershell
$body = '{"items":["burger","fries"],"pickup_time":"2025-12-31T12:00:00Z"}' | ConvertTo-Json
Invoke-RestMethod -Uri http://localhost:8080/api/orders -Method Post -Body $body -ContentType "application/json"
```

### List Active Orders
```powershell
Invoke-RestMethod -Uri http://localhost:8080/api/orders/active
```

### Complete Order #1
```powershell
Invoke-RestMethod -Uri http://localhost:8080/api/orders/1/complete -Method Post
```

## 🆘 Troubleshooting

**API returns 404?**
```powershell
docker-compose restart
```

**Database errors?**
```powershell
Get-Content init.sql | docker exec -i mysql-db mysql -uroot -proot_password myapp
```

**Need help?**
- Check [README.md](README.md) for detailed setup
- See [TESTING.md](TESTING.md) for testing issues
- Review [API_DOCUMENTATION.md](API_DOCUMENTATION.md) for API details

## ✨ Features At Your Fingertips

- ✅ Kitchen capacity management (5 orders max)
- ✅ VIP priority queue
- ✅ Smart pickup time suggestions
- ✅ Auto-complete background processing
- ✅ Comprehensive unit tests
- ✅ RESTful API design
- ✅ MySQL persistence
- ✅ Docker containerization

**Happy Coding! 🎉**

