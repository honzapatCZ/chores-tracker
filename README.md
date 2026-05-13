# Chores Tracker

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/php-8.1%2B-blue.svg)](https://www.php.net/)
[![Docker](https://img.shields.io/badge/docker-ready-blue.svg)](https://www.docker.com/)

A comprehensive web application for managing household or team tasks and rewards, built with PHP and MySQL. Implements modern software engineering principles including Repository Pattern, State Pattern, Factory Pattern, Dependency Injection Container, Builder Pattern, and MVC architecture.

## 🌟 Features

- ✅ **Authentication & Authorization** - Email/password login with role-based access control
- ✅ **Task Management** - Create, assign, and track tasks
- ✅ **Points System** - Automatic point allocation for completed tasks
- ✅ **Rewards** - Purchase rewards with earned points
- ✅ **Categorization** - Organize tasks into categories
- ✅ **Leaderboard** - Track most active users
- ✅ **State Machine** - Automatic task state management
- ✅ **Repository Pattern** - Data layer abstraction
- ✅ **Dependency Injection** - Automatic dependency resolution
- ✅ **Builder Pattern** - Fluent interface for complex objects

## 📸 Screenshots

*(Add screenshots of the application)*

## 🚀 Quick Start

### Prerequisites

- PHP 8.1 or higher
- Composer
- Docker and Docker Compose
- MySQL 8.0+

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/honzapatCZ/chores-tracker.git
   cd chores-tracker
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Start the application**
   ```bash
   docker compose up -d
   ```

## 🔧 CI/CD Pipeline

The project includes comprehensive CI/CD pipelines using GitHub Actions:

### Continuous Integration (CI)
- **Automatic testing** on PHP 8.1, 8.2, and 8.3
- **Code quality checks** with PHPCS (PSR12) and PHPStan
- **Docker build validation** with service health checks
- **Documentation generation** with phpDocumentor

### Continuous Deployment (CD)
- **Automated Docker image builds** on main branch pushes
- **Multi-architecture support** via Docker Buildx
- **Deployment readiness checks**

### Running Tests Locally

```bash
# Run all tests
composer test

# Run code style checks
composer check-style

# Fix code style issues
composer fix-style

# Run static analysis
composer analyse

# Test Docker build and deployment
.\scripts\test-build.bat  # Windows
./scripts/test-build.sh   # Linux/macOS
```

### GitHub Actions Workflows

1. **CI Workflow** (`.github/workflows/ci.yml`):
   - Runs on every push and pull request
   - Tests across multiple PHP versions
   - Validates Docker compose setup

2. **Deploy Workflow** (`.github/workflows/deploy.yml`):
   - Runs on main branch pushes and version tags
   - Builds and pushes Docker images
   - Includes deployment simulation

### Setting Up Secrets for Deployment

For full deployment functionality, set these GitHub Secrets:

1. `DOCKER_USERNAME` - Your Docker Hub username
2. `DOCKER_PASSWORD` - Your Docker Hub password/token

### Docker Images

- **Production**: Built with `--no-dev` dependencies
- **Development**: Includes dev dependencies for testing
- **Testing**: Separate compose file for test environment (`docker-compose.test.yml`)
   ```

4. **Access the application**
   - Open http://localhost:8082 in your browser
   - Default credentials:
     - Admin: `admin@example.com` / `password`
     - Manager: `manager@example.com` / `password`
     - User: `user@example.com` / `password`

## 📚 Documentation

- [README_CZ.md](README_CZ.md) - Czech documentation
- [IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md) - Implementation overview
- [USE_CASES.md](USE_CASES.md) - Detailed use case specifications
- [UML_DIAGRAMS.md](UML_DIAGRAMS.md) - Complete UML diagrams
- [dokumentace.tex](dokumentace.tex) - LaTeX source for PDF documentation
- [CONTRIBUTING.md](CONTRIBUTING.md) - Contributor guidelines
- [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md) - Code of conduct
- [SECURITY.md](SECURITY.md) - Security policy
- [SUPPORT.md](SUPPORT.md) - Support documentation
- [CHANGELOG.md](CHANGELOG.md) - Version history

## 🏗️ Architecture

```
app/
├── controllers/      # Application Logic
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── ChoreController.php
│   ├── DashboardController.php
│   ├── HomeController.php
│   ├── LeaderboardController.php
│   ├── RewardController.php
│   ├── SseController.php
│   └── UserController.php
├── models/          # Business Logic
│   ├── Category.php
│   ├── Chore.php
│   ├── ChoreAssignment.php
│   ├── Reward.php
│   └── User.php
├── repositories/    # Data Access Layer
│   ├── CategoryRepository.php
│   ├── ChoreAssignmentRepository.php
│   ├── ChoreRepository.php
│   ├── RewardRepository.php
│   └── UserRepository.php
├── states/          # State Pattern
│   ├── ChoreStateInterface.php
│   ├── ChoreStateFactory.php
│   ├── InProgressState.php
│   ├── CompletedState.php
│   └── RejectedState.php
├── builders/        # Builder Pattern
│   ├── BuilderInterface.php
│   └── ChoreFilterBuilder.php
├── views/           # Presentation Layer
└── core/            # Core Components
    ├── Auth.php
    ├── Container.php
    ├── Controller.php
    ├── Database.php
    ├── Router.php
    └── View.php
```

## 🎨 Design Patterns

### 1. Repository Pattern
Data access abstraction with unified interface.

```php
$userRepository = new UserRepository();
$user = $userRepository->find($id);
$users = $userRepository->getAll();
```

### 2. State Pattern
Task lifecycle management with polymorphism.

```php
// States
- InProgressState  // Task in progress
- CompletedState   // Task completed
- RejectedState    // Task rejected
```

### 3. Factory Pattern
`ChoreStateFactory` for state object creation.

### 4. Dependency Injection Container
Central container for dependency management with automatic resolution.

```php
$container = new Container();
$container->bind(UserRepository::class);
$userRepository = $container->make(UserRepository::class);
```

### 5. Builder Pattern
Fluent interface for complex object construction.

```php
$filters = ChoreFilterBuilder::create()
    ->withSearch('shopping')
    ->withCategory(1)
    ->withInactive(false)
    ->build();
```

## 💾 Database Schema

### Tables (5+)

1. **users** - System users
   - id, email, username, password_hash, role, points, is_active, created_at

2. **categories** - Task categories
   - id, name, color, created_at

3. **chores** - Tasks
   - id, title, description, points, category_id, frequency, created_by, is_active, created_at

4. **user_chores** - Assigned tasks (MN:MN relation)
   - id, user_id, chore_id, status, assigned_at, completed_at

5. **rewards** - Rewards for points
   - id, title, description, cost_points, is_active, created_by, created_at

## 🔐 Security

- ✅ Password hashing with bcrypt
- ✅ Parameterized SQL queries (SQL Injection prevention)
- ✅ Role-based access control (RBAC)
- ✅ Session management
- ✅ Input validation and sanitization
- ✅ CSRF protection

## 🤝 Contributing

Contributions are welcome! Please read our [Contributing Guidelines](CONTRIBUTING.md) before submitting pull requests.

### Development Setup

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'feat: Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Authors

- **Jan Patrovský** - *Initial work* - [GitHub Profile](https://github.com/honzapatCZ)

## 🙏 Acknowledgments

- KIV/MNS course at University of West Bohemia
- Inspiration from various task management systems

## 📞 Support

For questions or issues, please open an issue on GitHub or contact [jan.patrovsky@email.com](mailto:jan.patrovsky@email.com).

## 📊 Use Cases

| ID | Name | Actor |
|---|---|---|
| UC-001 | User Login | User |
| UC-002 | Assign Task | Manager |
| UC-003 | Complete Task | User |
| UC-004 | Reject Task | User |
| UC-005 | Create Reward | Manager |
| UC-006 | Purchase Reward | User |
| UC-007 | Create Category | Admin |
| UC-008 | View Leaderboard | User |

---

**Last updated:** May 12, 2026

## 📊 Project Status

- **Version**: 1.6.0
- **License**: MIT
- **PHP**: 8.1+
- **Status**: ✅ Production Ready

## 🏆 Achievements

- ✅ 5+ Database tables
- ✅ 12+ Use cases implemented
- ✅ 5 Design patterns (Repository, State, Factory, DI Container, Builder)
- ✅ Complete UML documentation
- ✅ Open source with MIT license
- ✅ CI/CD with GitHub Actions
- ✅ Comprehensive documentation

## 📈 Statistics

- **Total Files**: 100+
- **Lines of Code**: 5000+
- **Test Coverage**: Coming soon
- **Contributors**: 1 (and counting!)

## 🔮 Roadmap

### Version 1.7.0 (Planned)
- [ ] Unit tests with PHPUnit
- [ ] Integration tests
- [ ] API documentation
- [ ] Performance optimization

### Version 2.0.0 (Future)
- [ ] REST API
- [ ] Mobile app
- [ ] Advanced analytics
- [ ] Multi-language support

## 📢 Social

- **GitHub**: [https://github.com/honzapatCZ/chores-tracker](https://github.com/honzapatCZ/chores-tracker)
- **Issues**: [https://github.com/honzapatCZ/chores-tracker/issues](https://github.com/honzapatCZ/chores-tracker/issues)
- **Discussions**: [https://github.com/honzapatCZ/chores-tracker/discussions](https://github.com/honzapatCZ/chores-tracker/discussions)

## ⭐ Star History

If you like this project, please consider giving it a ⭐ on GitHub!

[![Star History Chart](https://api.star-history.com/svg?repos=honzapatCZ/chores-tracker&type=Date)](https://star-history.com/#honzapatCZ/chores-tracker&Date)
