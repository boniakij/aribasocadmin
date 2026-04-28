# Project Information

## Project Name
AribaSentry SOC Admin Dashboard

## Description
A comprehensive Security Operations Center (SOC) administration dashboard built with Laravel. This system provides real-time monitoring, alert management, ticket tracking, and security analytics for enterprise environments.

## Technology Stack

### Backend
- **Framework**: Laravel 12.43.1
- **PHP Version**: 8.2.12
- **Database**: MySQL
- **Authentication**: Laravel Breeze/Sanctum

### Frontend
- **Template Engine**: Blade
- **CSS Framework**: Tailwind CSS
- **JavaScript**: Alpine.js, Chart.js

## Key Features

### 1. Dashboard & Analytics
- Real-time security metrics
- Risk scoring system
- Agent monitoring
- Alert statistics
- Ticket management overview

### 2. Alert Management
- Multi-severity alert handling (Critical, High, Medium, Low)
- Alert assignment and tracking
- Status management (New, Assigned, In Progress, Resolved, Closed)
- Integration with Wazuh SIEM

### 3. Ticket System
- Incident ticket creation and tracking
- Assignment workflow
- Priority management
- Status tracking
- SLA monitoring

### 4. User Management
- Role-based access control (RBAC)
- Multiple user roles:
  - Admin
  - Manager
  - L1 Analyst
  - L2 Analyst
- User profile management
- Secure authentication

### 5. Agent Monitoring
- Real-time agent status tracking
- Risk scoring per agent
- Alert correlation by agent
- Agent health monitoring

### 6. Notification System
- Real-time notifications
- Multi-channel delivery
- User preferences
- Mark as read/unread functionality

### 7. Search Functionality
- Global search across:
  - Alerts
  - Tickets
  - Agents
  - Users
- Real-time search results
- Relevance-based sorting

## System Architecture

### Models
- `User` - System users and authentication
- `Alert` - Security alerts from SIEM
- `Ticket` - Incident tickets
- `Agent` - Monitored endpoints
- `Notification` - User notifications
- `SystemSetting` - Application configuration

### Services
- `RiskScoringService` - Calculate and manage risk scores
- `NotificationService` - Handle notification delivery
- `SearchService` - Global search functionality

### Controllers
- `DashboardController` - Main dashboard
- `AlertController` - Alert management
- `TicketController` - Ticket operations
- `UserController` - User administration
- `NotificationController` - Notification handling
- `SearchController` - Search operations

## Database Schema

### Key Tables
- `users` - User accounts and profiles
- `alerts` - Security alerts
- `tickets` - Incident tickets
- `agents` - Monitored endpoints
- `notifications` - User notifications
- `system_settings` - Configuration settings
- `sessions` - User sessions

## Security Features
- CSRF protection
- XSS prevention
- SQL injection protection
- Secure password hashing
- Session management
- Role-based authorization
- Middleware authentication

## Development Environment

### Requirements
- PHP >= 8.2
- MySQL >= 5.7
- Composer
- Node.js & NPM
- XAMPP (for local development)

### Installation
```bash
# Clone repository
git clone <repository-url>

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Build assets
npm run dev

# Start server
php artisan serve
```

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /logout` - User logout
- `GET /dashboard` - Main dashboard

### Alerts
- `GET /alerts` - List alerts
- `POST /alerts` - Create alert
- `GET /alerts/{id}` - View alert
- `PUT /alerts/{id}` - Update alert
- `DELETE /alerts/{id}` - Delete alert

### Tickets
- `GET /tickets` - List tickets
- `POST /tickets` - Create ticket
- `GET /tickets/{id}` - View ticket
- `PUT /tickets/{id}` - Update ticket

### Notifications
- `GET /notifications` - List notifications
- `POST /notifications/{id}/read` - Mark as read
- `POST /notifications/read-all` - Mark all as read

### Search
- `GET /search` - Global search

## Future Enhancements
- WebSocket integration for real-time updates
- Advanced reporting and analytics
- Integration with additional SIEM platforms
- Mobile application
- API documentation (Swagger/OpenAPI)
- Automated incident response workflows
- Machine learning for threat detection

## Version History
- **v1.0.0** - Initial release with core features
- **v1.1.0** - Added notification system
- **v1.2.0** - Implemented global search
- **v1.3.0** - Enhanced dashboard with risk scoring

## Contributors
- Development Team
- Security Operations Team
- QA Team

## License
Proprietary - All rights reserved

## Contact
For support or inquiries, please contact the development team.

---

*Last Updated: 2025-12-21*
