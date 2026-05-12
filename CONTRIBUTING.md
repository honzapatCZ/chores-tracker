# Contributing to Chores Tracker

Thank you for your interest in contributing to Chores Tracker! This document provides guidelines and instructions for contributing to the project.

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [Getting Started](#getting-started)
- [Development Setup](#development-setup)
- [Coding Standards](#coding-standards)
- [Pull Request Process](#pull-request-process)
- [Reporting Bugs](#reporting-bugs)
- [Feature Requests](#feature-requests)

## Code of Conduct

This project adheres to a Code of Conduct. By participating, you are expected to uphold this code. Please report unacceptable behavior to [jan.patrovsky@email.com](mailto:jan.patrovsky@email.com).

## Getting Started

### Prerequisites

- PHP 8.1 or higher
- Composer
- Docker and Docker Compose
- Git

### Development Setup

1. **Fork the repository**
   ```bash
   # Fork the repository on GitHub and clone your fork
   git clone https://github.com/honzapatCZ/chores-tracker.git
   cd chores-tracker
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Start the development environment**
   ```bash
   docker compose up -d
   ```

4. **Access the application**
   - Open http://localhost:8082 in your browser
   - Default credentials:
     - Admin: `admin@example.com` / `password`
     - Manager: `manager@example.com` / `password`
     - User: `user@example.com` / `password`

## Coding Standards

### PHP Standards

- Follow PSR-12 coding standards
- Use type hints for all function parameters and return types
- Add PHPDoc comments for all classes and public methods
- Keep methods focused and under 50 lines when possible
- Use meaningful variable and function names

### Example PHPDoc

```php
/**
 * Summary of what the function does.
 *
 * Detailed description if needed.
 *
 * @param string $param1 Description of parameter
 * @param int $param2 Description of parameter
 * @return bool Description of return value
 * @throws \Exception When something goes wrong
 */
public function exampleFunction(string $param1, int $param2): bool
{
    // Implementation
}
```

### Code Style

- Use 4 spaces for indentation (no tabs)
- Maximum line length: 120 characters
- Add blank lines between methods
- Add blank lines between logical sections within methods

### Design Patterns

The project follows these design patterns:
- **Repository Pattern**: All data access goes through repositories
- **State Pattern**: Chore state management
- **Factory Pattern**: State object creation
- **Dependency Injection**: Use the Container for dependency management
- **Builder Pattern**: Use builders for complex object construction

## Pull Request Process

1. **Create a new branch**
   ```bash
   git checkout -b feature/your-feature-name
   # or
   git checkout -b fix/your-bug-fix
   ```

2. **Make your changes**
   - Write clean, well-documented code
   - Add tests for new functionality
   - Update documentation if needed

3. **Commit your changes**
   ```bash
   git add .
   git commit -m "feat: add new feature description"
   # or
   git commit -m "fix: describe the bug fix"
   ```

   Use conventional commit messages:
   - `feat:` for new features
   - `fix:` for bug fixes
   - `docs:` for documentation changes
   - `refactor:` for code refactoring
   - `test:` for adding tests
   - `chore:` for maintenance tasks

4. **Push to your fork**
   ```bash
   git push origin feature/your-feature-name
   ```

5. **Create a Pull Request**
   - Go to the original repository on GitHub
   - Click "New Pull Request"
   - Select your branch
   - Fill in the PR template
   - Submit the PR

### Pull Request Guidelines

- Keep PRs focused and small
- Include tests for new features
- Update documentation
- Ensure all existing tests pass
- Add screenshots for UI changes
- Link to related issues

## Reporting Bugs

### Before Reporting

1. Check existing issues to avoid duplicates
2. Search the codebase for similar problems
3. Try to reproduce the issue with the latest version

### How to Report

Create a new issue with the following information:

**Title**: Brief description of the bug

**Description**:
- Steps to reproduce the bug
- Expected behavior
- Actual behavior
- Screenshots or error messages (if applicable)
- Environment details (PHP version, OS, browser)

**Example**:
```
Steps to reproduce:
1. Go to /chores
2. Click on "Take" for chore #5
3. Observe error message

Expected: Chore should be assigned to user
Actual: Error 500: "Undefined index: user_id"

Environment:
- PHP 8.1.2
- Windows 11
- Chrome 120
```

## Feature Requests

### Before Requesting

1. Check existing issues and PRs
2. Consider if the feature aligns with project goals
3. Think about implementation complexity

### How to Request

Create a new issue with:

**Title**: Brief description of the feature

**Description**:
- What problem does this solve?
- How should it work?
- Why is it important?
- Possible implementation approach (if known)

**Example**:
```
Problem: Users want to see their chore history over time

Proposed Solution: Add a "History" page showing:
- All completed chores with dates
- Points earned per month
- Progress charts

Importance: Helps users track their progress and stay motivated

Implementation: Could use Chart.js for visualization
```

## Questions?

If you have questions about contributing:
- Open an issue with the "question" label
- Contact: [jan.patrovsky@email.com](mailto:jan.patrovsky@email.com)

## License

By contributing, you agree that your contributions will be licensed under the MIT License.
