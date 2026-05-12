# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.6.x   | :white_check_mark: Yes |
| < 1.6   | :x: No              |

## Reporting a Vulnerability

If you discover a security vulnerability, please report it to us responsibly.

### How to Report

**Do NOT** open a public issue for security vulnerabilities.

Instead, please send an email to [jan.patrovsky@email.com](mailto:jan.patrovsky@email.com) with the following information:

- Description of the vulnerability
- Steps to reproduce the vulnerability
- Potential impact of the vulnerability
- Suggested fix (if known)

### What to Expect

- We will acknowledge receipt of your report within 48 hours
- We will provide a detailed response within 7 days
- We will work with you to understand and resolve the issue
- We will notify you when the issue is fixed and released

### Security Best Practices

This project follows these security best practices:

- **Password Storage**: All passwords are hashed using bcrypt
- **SQL Injection Prevention**: All database queries use parameterized statements
- **CSRF Protection**: All forms include CSRF tokens
- **Input Validation**: All user input is sanitized and validated
- **Session Management**: Secure session handling with proper expiration
- **Role-Based Access Control**: Users can only access authorized features

### Dependency Updates

We regularly update dependencies to address security vulnerabilities. Please:

- Keep your dependencies up to date
- Review security advisories for PHP and related packages
- Report any security issues with dependencies

### Security Audits

We welcome security audits and penetration testing. If you're interested in conducting a security audit, please contact us first.

## Security Features

### Authentication
- Email/password authentication
- Bcrypt password hashing
- Session-based authentication
- Secure session management

### Authorization
- Role-based access control (RBAC)
- Three user roles: User, Manager, Admin
- Permission checks on all sensitive operations

### Data Protection
- Parameterized SQL queries
- Input sanitization
- Output encoding
- CSRF protection on all forms

### Communication Security
- HTTPS recommended for production
- Secure cookie flags
- HTTP security headers

## Disclosure Policy

We follow responsible disclosure practices:

1. **Initial Response**: Acknowledge receipt within 48 hours
2. **Investigation**: Investigate and validate the vulnerability
3. **Fix Development**: Develop and test the fix
4. **Release**: Release the fix in a security update
5. **Credit**: Credit the reporter (if desired)

## Security Updates

Security updates will be announced via:

- GitHub Security Advisories
- Release notes
- Project changelog

We recommend subscribing to security advisories for this repository.

## Best Practices for Contributors

When contributing to this project, please:

- Never commit sensitive data (passwords, API keys, tokens)
- Follow secure coding practices
- Review your code for security vulnerabilities
- Update dependencies regularly
- Test authentication and authorization flows

## Additional Resources

- [PHP Security Guide](https://www.php.net/manual/en/security.php)
- [OWASP PHP Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/PHP_Security_Cheat_Sheet.html)
- [Docker Security Best Practices](https://docs.docker.com/engine/security/)

## Contact

For security-related questions or concerns, please contact [jan.patrovsky@email.com](mailto:jan.patrovsky@email.com).
