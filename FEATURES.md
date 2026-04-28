# AribaSentry Feature Deep-Dive

This document provides a detailed analysis of the core features implemented in the AribaSentry SOC Admin platform.

## 1. Enterprise Alarm System
**Purpose**: To ensure no critical security event goes unnoticed by SOC analysts.
*   **Mechanism**: A JavaScript-based `heartbeat` polls the backend every 3 seconds for active alarms.
*   **Singleton Pattern**: Only one alarm can be active at a time to prevent noise fatigue. If multiple critical alerts arrive, they queue or update the existing alarm context.
*   **Overlay**: A DOM element (`div#alarm-overlay`) with `z-index: 50` covers the entire viewport, flashing red.
*   **Audio**: Uses HTML5 Audio API to loop a configured MP3 file.
*   **Security**: The "Stop Alarm" endpoint is protected by a specific permission (`alarm.stop`).

## 2. Auto-Ticket Engine
**Purpose**: To automate the triage process for high-fidelity alerts.
*   **Logic**: Run via Scheduler (`wazuh:auto-ticket`).
*   **Criteria**: Checks for new Alerts with `severity = critical` (Level 12+) that are not yet linked to a ticket.
*   **Action**: Creates a new Ticket with status `New` and links the Alert.
*   **Deduplication**: If an alert has the same `event_hash` as an existing processed alert, it is skipped or aggregated.

## 3. Wazuh Integration
**Purpose**: To serve as the single pane of glass for Wazuh SIEM data.
*   **API Connection**: Uses `WazuhSource` model to store credentials and API URL.
*   **Agent Sync**: Fetches Agent status (Active/Disconnected) and calculates a proprietary "Risk Score" based on valid alerts in the last 24h.
*   **Alert Ingestion**: Supports both Periodic Fetch (Pull) and Webhook (Push) via `/api/wazuh/alerts`.

## 4. SOC Dashboard
**Purpose**: Operational visibility.
*   **Attack Surface**: A specific view aggregating alerts by MITRE ATT&CK categories or custom tags (e.g., Brute Force, Malware).
*   **Live Metrics**:
    *   **Open Tickets**: Count of non-closed tickets.
    *   **Critical Alerts**: Count of unhandled critical alerts.
    *   **Agent Health**: % of agents reporting successfully.

## 5. Reporting Module
**Purpose**: Compliance and management reporting.
*   **Engine**: `dompdf` library.
*   **Capabilities**:
    *   **Executive Summary**: High-level stats (Total Alerts, Ticket Resolution Time).
    *   **Technical Report**: List of all critical incidents and affected assets.
    *   **Time Ranges**: Dynamic filtering (Today, Last 7 Days, Month-to-Date, Year-to-Date).

## 6. AI Chatbot (Phobos)
**Purpose**: Assistive analysis.
*   **Integration**: Connects to configured LLM (e.g., Gemini/OpenAI) via API.
*   **Context**: Can read currently open Ticket details or Alert JSON to provide remediation advice.

## 7. Role-Based Access Control (RBAC)
**Purpose**: Segmentation of duties.
*   **Super Admin**: Configuration, User Management, System Settings.
*   **Analyst**: Dashboard, Ticket Management (Read/Write), Alarm Stop.
*   **Auditor**: Read-only access to Reports and Audit Logs.
