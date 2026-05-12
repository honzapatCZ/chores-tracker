# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.7.0] - 2026-05-12

### Added
- Comprehensive scoring section in IMPLEMENTATION_SUMMARY.md
- Open source repository section with GitHub details
- Complete feature list and technology stack in dokumentace.tex
- Detailed evaluation tables for basic and bonus requirements
- Total score calculation: 85/85 points (70 basic + 15 bonus)

### Changed
- Updated IMPLEMENTATION_SUMMARY.md with scoring breakdown
- Updated dokumentace.tex with implemented features and patterns
- Updated version to 1.7
- Added comprehensive evaluation tables

### Documentation
- Added scoring tables for all requirements
- Added open source repository information
- Added complete feature list
- Added technology stack overview
- Added security features list
- Added implemented use cases list

## [1.6.0] - 2026-05-12

### Added
- Open source documentation for GitHub repository
- MIT License (LICENSE)
- Contributing guidelines (CONTRIBUTING.md)
- Code of conduct (CODE_OF_CONDUCT.md)
- Security policy (SECURITY.md)
- Support documentation (SUPPORT.md)
- GitHub issue templates (bug_report, feature_request, question)
- GitHub pull request template
- GitHub Actions workflows (CI, documentation)
- Dependabot configuration for automatic dependency updates
- GitHub funding configuration
- Git attributes for line endings
- Git ignore file
- English README.md for international contributors
- README.txt for project submission
- Changelog (CHANGELOG.md)
- PHPDoc comments to AuthController and HomeController

### Changed
- Renamed Czech README.md to README_CZ.md
- Created English README.md as main README
- Updated IMPLEMENTATION_SUMMARY.md with open source files section
- Updated version to 1.6

### Documentation
- Added comprehensive contributing guidelines
- Added security policy with vulnerability reporting
- Added support documentation with FAQ
- Added GitHub templates for issues and PRs
- Added CI/CD workflows for automated testing
- Added documentation build workflow

## [1.5.0] - 2026-05-12

### Added
- Dependency Injection Container with automatic dependency resolution
- Builder Pattern implementation (BuilderInterface, ChoreFilterBuilder)
- PHPDoc comments to controllers
- Open source license (MIT)
- Contributing guidelines
- Code of conduct
- GitHub templates for issues and pull requests
- Security policy documentation

### Changed
- Router updated to use Container for controller instantiation
- All controllers refactored to use constructor injection
- ChoreController uses ChoreFilterBuilder for filter construction
- API functionality removed (enable_api set to false)
- SSE endpoint changed from /api/sse to /sse

### Removed
- ApiController (not implemented)
- API routes from config/routes.php
- API registration from public/index.php

### Fixed
- Missing BuilderInterface.php created
- Missing ChoreFilterBuilder.php created
- Documentation updated to reflect 9 controllers (removed ApiController)

## [1.4.0] - 2026-05-11

### Changed
- Updated documentation language style to be more technical and pragmatic
- Simplified formulations in USE_CASES.md
- Updated UML_DIAGRAMS.md descriptions
- Updated IMPLEMENTATION_SUMMARY.md component descriptions

### Fixed
- Language style in all Czech documentation files

## [1.3.0] - 2026-05-10

### Added
- Separated Domain Model and Class Diagram in UML documentation
- Added all 10 controllers to Class Diagram
- Updated relationships in Class Diagram

### Changed
- Updated documentation to reflect new UML diagram structure
- Split domain model from class diagram for better clarity

## [1.2.0] - 2026-05-09

### Added
- `parent::__construct()` to all controllers
- On-the-fly category creation in chore forms
- UTF-8 encoding enforcement in Database.php and View.php
- UC-006 (User Management) documentation

### Changed
- ChoreAssignmentRepository now central for all user_chore logic
- Unified filters in chore list to single `getAll($filters)` call

### Fixed
- CSRF protection and file upload after constructor fix
- TypeError in toggleActive (now passes Chore object)
- File upload permissions in Docker volumes
- Non-functional inactive chore filtering
- Czech diacritics display with UTF-8 encoding

## [1.1.0] - 2026-05-08

### Added
- Initial project structure
- Repository Pattern implementation
- State Pattern implementation
- Factory Pattern implementation
- MVC architecture
- Basic authentication and authorization
- Task management features
- Points system
- Rewards system
- Leaderboard
- User profiles
- Admin panel

### Changed
- Initial release with core functionality

## [1.0.0] - 2026-05-01

### Added
- Project initialization
- Database schema
- Basic user authentication
- Task creation and assignment
- Points system
- Rewards system

---

## Versioning

For the versions available, see the [tags on this repository](https://github.com/honzapatCZ/chores-tracker/tags).
