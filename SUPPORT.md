# Support

Thank you for using Chores Tracker! This document provides information about getting support for the project.

## Table of Contents

- [Getting Help](#getting-help)
- [Documentation](#documentation)
- [Community](#community)
- [Reporting Issues](#reporting-issues)
- [Feature Requests](#feature-requests)
- [Contributing](#contributing)

## Getting Help

### Quick Start Guide

If you're new to Chores Tracker, start with:

1. **README.md** - Overview and quick start instructions
2. [README_CZ.md](README_CZ.md) - Czech documentation
3. [INSTALLATION.md](#installation-guide) - Detailed installation guide

### Common Issues

#### Installation Problems

**Problem**: Docker containers won't start
```bash
# Check Docker status
docker ps

# View logs
docker compose logs

# Restart containers
docker compose down
docker compose up -d
```

**Problem**: Database connection errors
```bash
# Check database container
docker compose exec mysql mysql -u root -p chores_tracker

# Verify database exists
SHOW DATABASES;
```

**Problem**: Permission errors on uploads
```bash
# Fix permissions on Linux/Mac
chmod -R 755 public/uploads

# On Windows, check Docker volume settings
```

#### Runtime Issues

**Problem**: Login not working
- Verify email and password are correct
- Check database has user records
- Clear browser cookies and cache
- Check PHP error logs: `docker compose logs web`

**Problem**: Tasks not saving
- Check database connection
- Verify form CSRF token is present
- Check PHP error logs
- Ensure user has proper permissions

**Problem**: Points not updating
- Verify task was marked as completed
- Check user_chores table for status
- Review State Pattern implementation
- Check database transaction logs

## Documentation

### Available Documentation

- **[README.md](README.md)** - Project overview and quick start
- **[README_CZ.md](README_CZ.md)** - Czech documentation
- **[CONTRIBUTING.md](CONTRIBUTING.md)** - Contributor guidelines
- **[CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md)** - Code of conduct
- **[SECURITY.md](SECURITY.md)** - Security policy
- **[CHANGELOG.md](CHANGELOG.md)** - Version history

### Installation Guide

#### Prerequisites

- PHP 8.1 or higher
- Composer
- Docker and Docker Compose
- MySQL 8.0+
- Git

#### Step-by-Step Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/honzapatCZ/chores-tracker.git
   cd chores-tracker
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Start Docker containers**
   ```bash
   docker compose up -d
   ```

4. **Initialize database**
   ```bash
   # Import database schema
   docker compose exec mysql mysql -u root -p chores_tracker < sql/database.sql
   ```

5. **Verify installation**
   ```bash
   # Check containers are running
   docker compose ps
   
   # Access application
   # Open http://localhost:8082 in browser
   ```

6. **Login with default credentials**
   - Admin: `admin@example.com` / `password`
   - Manager: `manager@example.com` / `password`
   - User: `user@example.com` / `password`

## Community

### Getting Involved

We welcome contributions from the community! Here's how you can help:

- **Report bugs** - Open an issue with detailed information
- **Suggest features** - Share your ideas for improvement
- **Submit pull requests** - Fix bugs or add features
- **Improve documentation** - Help make docs better
- **Answer questions** - Help other users in issues

### Communication Channels

- **GitHub Issues** - For bugs, questions, and feature requests
- **Email** - [jan.patrovsky@email.com](mailto:jan.patrovsky@email.com)

### Code of Conduct

Please read and follow our [Code of Conduct](CODE_OF_CONDUCT.md) when interacting with the community.

## Reporting Issues

### Before Reporting

1. **Search existing issues** - Check if your issue has already been reported
2. **Check documentation** - Review relevant documentation
3. **Try latest version** - Ensure you're using the latest release
4. **Reproduce the issue** - Try to reproduce it consistently

### How to Report

Create a new issue using the appropriate template:

- **Bug Report** - Use the bug report template
- **Feature Request** - Use the feature request template
- **Question** - Use the question template

### Issue Template

When reporting an issue, include:

- **Title**: Brief description
- **Description**: What happened
- **Steps to reproduce**: How to reproduce
- **Expected behavior**: What should happen
- **Actual behavior**: What actually happens
- **Screenshots**: If applicable
- **Environment**: PHP version, OS, browser
- **Logs**: Relevant log output

## Feature Requests

### Before Requesting

1. **Check existing requests** - Search for similar requests
2. **Consider scope** - Is this within project scope?
3. **Think about implementation** - How would this work?

### How to Request

Create a feature request with:

- **Title**: Brief description
- **Problem**: What problem does this solve?
- **Solution**: How should it work?
- **Alternatives**: Other approaches considered
- **Priority**: How important is this?

## Contributing

### How to Contribute

See [CONTRIBUTING.md](CONTRIBUTING.md) for detailed guidelines.

### Quick Start

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Write tests
5. Submit a pull request

## FAQ

### General Questions

**Q: Is Chores Tracker free to use?**
A: Yes, it's released under the MIT License.

**Q: What are the system requirements?**
A: PHP 8.1+, Docker, MySQL 8.0+. See README.md for details.

**Q: Can I use this for commercial purposes?**
A: Yes, the MIT License allows commercial use.

### Technical Questions

**Q: How do I customize the theme?**
A: Modify CSS files in `public/assets/css/`.

**Q: Can I add custom fields to tasks?**
A: Yes, modify the database schema and update models/repositories.

**Q: How do I integrate with external services?**
A: Use the existing controller structure and add API calls.

### Security Questions

**Q: Is Chores Tracker secure?**
A: Yes, it follows security best practices. See SECURITY.md for details.

**Q: How do I secure my installation?**
A: Use HTTPS, change default passwords, keep dependencies updated.

## Contact

### General Inquiries

For general questions not covered here:
- Email: [jan.patrovsky@email.com](mailto:jan.patrovsky@email.com)
- GitHub Issues: [Create an issue](https://github.com/honzapatCZ/chores-tracker/issues)

---

**Last updated:** May 12, 2026
