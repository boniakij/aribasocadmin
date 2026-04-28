# Project Improvement Ideas

Here are several strategic areas to improve the Ariba SOC Admin project, ranging from UI/UX to backend architecture and security features.

## 1. User Interface & Experience (UI/UX)
- [ ] **Customizable Dashboards**: Allow users to drag-and-drop widgets to personalize their view (e.g., specific alert graphs, ticket summaries).
- [ ] **Dark/Light Mode Toggle**: Implement a system-wide theme switcher if not already present, possibly using Tailwind's `dark` mode class.
- [ ] **Interactive Visualizations**: Upgrade static charts to interactive ones (using libraries like Chart.js or ApexCharts) that allow zooming, filtering, and drilling down into data.
- [ ] **Global Search**: Implement a powerful command-palette style search (ctrl+k) to quickly jump to alerts, tickets, or settings.

## 2. Core Features & Functionality
- [ ] **Automated Playbooks (SOAR)**: Enhance `PlaybookController` to allow visual editing of incident response workflows (e.g., "If high severity alert -> Block IP -> Email Admin").
- [ ] **Advanced Reporting**: Create a scheduled report generator that emails PDF/CSV summaries of weekly security posture to admins.
- [ ] **Real-time Notifications**: Implement WebSockets (using Laravel Reverb or Pusher) for instant alert popups without page reloads.
- [ ] **Threat Intelligence Integration**: Integrate external APIs (VirusTotal, AlienVault OTX) to automatically enrich alert data with reputation scores.

## 3. Security & Compliance
- [ ] **Multi-Factor Authentication (MFA)**: specialized integration for admin accounts.
- [ ] **Audit Logs**: Record every user action (login, ticket update, settings change) in a dedicated `audit_logs` table for compliance.
- [ ] **Role-Based Access Control (RBAC) UI**: Build a visual matrix for assigning granular permissions to roles (e.g., "L1 Analyst" can view alerts but not delete them).

## 4. Backend & Performance
- [ ] **Queue System**: Offload heavy tasks (like sending emails or processing large Wazuh logs) to background queues (Redis/Database driver).
- [ ] **API Documentation**: specific Swagger/OpenAPI documentation for the backend APIs (`wazuh-agent`, etc.) to facilitate 3rd party integrations.
- [ ] **Database Optimization**: Add indexes to frequently queried columns in `alerts` and `tickets` tables.

## 5. Development & Quality Assurance
- [ ] **CI/CD Pipeline**: Setup GitHub Actions or GitLab CI to run tests automatically on push.
- [ ] **Static Code Analysis**: Integrate tools like PHPStan or Pint to enforce code quality.
- [ ] **Dockerization**: Create a production-ready `docker-compose.yml` for easy deployment (Web, Worker, Scheduler containers).
