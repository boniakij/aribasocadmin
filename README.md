# Ariba SOAR Platform

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Wazuh](https://img.shields.io/badge/Wazuh-SIEM-blue?style=for-the-badge)
![Status](https://img.shields.io/badge/Status-Production_Ready-success?style=for-the-badge)

**Ariba SOAR** (Security Orchestration, Automation, and Response) is an enterprise-grade dashboard and response platform. It acts as the central nerve center for security analysts, integrating directly with **Wazuh SIEM** to provide real-time alert monitoring, automated incident response (IR) ticketing, and AI-driven analysis.

---

## 🚀 Key Features

### 🛡️ Core Security Operations
- **Unified Dashboard**: Real-time visualization of critical threats, agent status, and ticket metrics.
- **Attack Surface Management**: Visual breakdown of threats by attack vectors (Malware, Auth, DoS, etc.).
- **Global Search**: Command Palette (`Ctrl+K`) for instant access to Alerts, Tickets, Agents, Users, and Settings.
- **Real-Time Sync**: Webhook integration for sub-second alert delivery from Wazuh Manager.
- **Digital Clock**: LED-style system time display for precise event correlation.

### 🚨 Enterprise Alarm System
- **Critical Alert Overlay**: Full-screen "Red Alert" mode for high-severity events.
- **Audio Feedback**: Continuous siren loops until manual acknowledgement.
- **Heartbeat Monitor**: Websocket-like polling ensures 3-second latency for critical threats.
- **Role-Based Control**: Only authorized personnel can silence or stop alarms.

### 🎫 Smart Ticketing & Automation
- **Auto-Ticket Engine**: Automatically converts alerts > Level 12 (configurable) into Incidents.
- **SLA Tracking**: Built-in countdown timers based on severity (Critical = 4hr, High = 8hr).
- **Audit Trail**: Immutable logging of all analyst actions and ticket updates.
- **Scheduler**: Automated background jobs for syncing agents, processing rules, and generating reports.

### 🤖 AI-Powered Analysis
- **Security Chatbot (Phobos)**: Integrated AI assistant for log analysis, query construction, and remediation advice.
- **Context Awareness**: Can analyze open tickets or specific JSON logs to provide actionable insights.

### 📊 Reporting & Compliance
- **PDF Generation**: One-click Executive Summaries and Detailed Technical Reports.
- **Shift Logs**: Dedicated module for analyst handovers and operational logging.
- **Activity Auditing**: Comprehensive tracking of user logins, API access, and profile changes.

---

## 🛠️ System Architecture

### Backend Stack
- **Framework**: Laravel 11.x (PHP 8.2+)
- **Database**: MySQL 8.0 / MariaDB
- **Authentication**: Laravel Breeze + Sanctum (API Tokens)
- **Real-Time**: Laravel Reverb (WebSockets)
- **Permissions**: Spatie Laravel Permission (RBAC)
- **Task Scheduling**: Laravel Scheduler (Database Driver)

### Frontend Stack
- **UI Framework**: Blade Templates with TailwindCSS v3.4
- **Interactivity**: Alpine.js
- **WebSockets**: Laravel Echo + Pusher.js
- **Charts**: Chart.js 4.x
- **Icons**: Heroicons

### Key Integrations
- **Wazuh SIEM**: Direct API integration for Agent/Alert sync.
- **Reporting**: DomPDF for automated report generation.
- **Job Queue**: Database Queue Driver for high-performance async processing.

---

## 📦 Installation Guide

### Prerequisites
- PHP 8.2 or higher
- Composer
- NodeJS & NPM
- MySQL

### Step-by-Step Setup

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/your-org/ariba-soc-admin.git
    cd ariba-soc-admin
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Configuration**
    Duplicate the example configuration and set your DB credentials:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    Edit `.env`:
    ```ini
    DB_DATABASE=ariba_soc_admin
    DB_USERNAME=root
    DB_PASSWORD=
    
    # Wazuh Integration
    WAZUH_API_URL=https://your-wazuh-manager:55000
    WAZUH_API_USER=wazuh
    WAZUH_API_PASSWORD=wazuh
    ```

4.  **Database & Security Setup**
    Run migrations and seed default analytics data and roles:
    ```bash
    php artisan migrate:fresh --seed
    ```

5.  **Install Reverb (Real-Time)**
    Install and start the WebSocket server:
    ```bash
    php artisan reverb:install
    php artisan reverb:start
    ```

6.  **Build Assets**
    ```bash
    npm run build
    ```

6.  **Start Services**
    Start the app server and the scheduler:
    ```bash
    php artisan serve
    # In a separate terminal
    php artisan schedule:work
    ```

---

## 🔑 Default Credentials

The system comes pre-seeded with role-based accounts for testing:

| Role | Username | Password | Access Level |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@ariba.soc` | `password` | Full System Access, Settings Module |
| **SOC Manager** | `manager@ariba.soc` | `password` | Dashboard, Reports, User Management |
| **L2 Analyst** | `analyst@ariba.soc` | `password` | Dashboard, Tickets, Operations |
| **Auditor** | `audit@ariba.soc` | `password` | Read-only Reports & Logs |

---

## 🔌 API Documentation

### Real-Time Webhook Endpoint
Used by Wazuh Manager to push alerts instantly.

**POST** `/api/wazuh/webhook`

**Configuration:**
Add this to your `ossec.conf`:
```xml
<integration>
  <name>custom-webhook</name>
  <hook_url>http://YOUR_DASHBOARD_IP/api/wazuh/webhook</hook_url>
  <alert_format>json</alert_format>
</integration>
```

### Ingest Alert Endpoint (Legacy/External)
Used by external forwarders to push alerts to AribaSentry.

**POST** `/api/wazuh/alerts`

**Headers:**
- `X-ARIBA-API-KEY`: `[Your Secret Key]`
- `Content-Type`: `application/json`

**Body:**
```json
{
  "timestamp": "2023-11-01T12:00:00Z",
  "rule": {
    "id": "550",
    "level": 12,
    "description": "Integrity check warning"
  },
  "agent": {
    "id": "001",
    "name": "production-db"
  },
  "full_log": "File '/etc/passwd' modified..."
}
```

---

## ⚙️ Configuration

### 1. Connecting Wazuh
Navigate to **Settings > Integrations > Wazuh**.
- **API URL**: Enter your Wazuh Manager API URL.
- **Credentials**: Provide API user/password.
- **Auto-Ticket**: Toggle "ON" to enable automatic incident creation for high-severity alerts.

### 2. Configuring Alarms
Navigate to **Settings > Alarm System**.
- Upload a custom `.mp3` for the siren.
- Select Severity Levels (e.g., Critical, High) that trigger the full-screen overlay.

---

## 📜 License
Proprietary software for Ariba SOC. All rights reserved.
