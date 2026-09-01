# Technical Context

## Technology Stack

### Backend Framework
- **Laravel 12** (PHP 8.4+) - Full-stack PHP framework with robust ecosystem
- **PHP 8.4+** - Modern PHP version with improved performance and features

### API Infrastructure
- **REST API** - Traditional HTTP API with Laravel Sanctum 4.0 authentication
- **GraphQL API** - Modern querying interface powered by Lighthouse ^6.68
- **Swagger/OpenAPI Documentation** - Auto-generated API documentation via darkaonline/l5-swagger ^8.6

### Real-Time Communication
- **Laravel Reverb ^1.10** - First-party WebSocket server for real-time broadcasting
- **Broadcasting** - Events (MessageSent, UserNotified) broadcast via Reverb connection

### Asynchronous Processing
- **Laravel Queue** - Database queue driver for background job processing
- **Jobs** - ValidateComment, CommentNotify for async comment validation and notification

### Frontend Technologies
- **React 18** - Modern JavaScript framework for component-based UI
- **Apollo Client ^3.8** - GraphQL client for React applications
- **Bootstrap 5.3** - CSS framework for responsive design
- **Webpack Mix** - Asset compilation and build tooling

### Security & Authentication
- **Laravel Sanctum ^4.0** - API authentication system for stateless token-based authentication
- **Mews Captcha ^3.5** - CAPTCHA protection for forms and comment submission
- **ChatRoomPolicy** - Authorization policy for chat room access control

### Development Tools
- **PHPUnit ^11.0** - Testing framework for unit and feature testing
- **Laravel Pint ^1.29** - Code style fixer
- **Composer** - PHP dependency management
- **NPM** - Frontend dependency management
- **GitHub Actions** - CI/CD pipeline (PHP 8.4, SQLite testing)

### Database & Storage
- **MySQL** - Primary database (configurable)
- **SQLite** - Used in CI/CD testing environment
- **File Storage** - Laravel filesystem integration

## Development Environment

### Local Development
- Development server running on http://a-potap.local
- PHP artisan commands for development tasks
- Webpack Mix for frontend asset compilation
- Reverb WebSocket server for real-time features

### Testing Configuration
- Default queue connection in tests is `sync` for synchronous processing
- PHPUnit test suites for Unit and Feature testing
- `.env.testing` with specific test environment overrides
- SQLite database used in GitHub Actions CI pipeline

### Production Considerations
- Supervisor daemon management for queue workers
- Laravel Reverb process management for WebSocket server
- Proper environment variable configuration
- Security best practices for production deploymentreverb