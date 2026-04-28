Wazuh API → Ariba_SOC_admin Workflow (SOC Operations)
1️⃣ High-Level Architecture
Wazuh Agent
   ↓
Wazuh Manager
   ↓ (Alerts / Events)
Wazuh API / Webhook
   ↓ (HTTPS + API Key)
Ariba_SOC_admin (Laravel)
   ↓
Alert Engine → Ticket Engine → SOC Analysts (L1/L2/L3)

2️⃣ Wazuh → Ariba_SOC_admin Integration Models

You can use either or both.

Option A: Wazuh Webhook (Recommended)

Near real-time

Push-based

Low latency

Option B: Wazuh API Polling

Scheduled pull (cron)

Backup method

Useful if webhook fails

3️⃣ Wazuh Webhook Flow (Primary)
Step 1: Wazuh Sends Alert

Wazuh is configured to send alerts via custom integration or webhook.

Target URL

POST https://ariba-soc.example.com/api/wazuh/alerts


Headers

Content-Type: application/json
X-ARIBA-API-KEY: <generated_key>

Step 2: Ariba_SOC_admin Receives Alert

Laravel API Controller:

WazuhAlertController@store


Validation:

API Key

Source IP (optional)

JSON integrity

Step 3: Normalize Wazuh Alert (IMPORTANT)

Wazuh alert → SOC format

Wazuh Field	Ariba_SOC_admin Field
agent.id	agent_uid
agent.name	agent_name
agent.ip	agent_ip
rule.id	rule_id
rule.level	rule_level
rule.description	description
data.srcip	src_ip
data.dstip	dst_ip
timestamp	received_at
full_log	raw_json
Step 4: Alert Deduplication

Prevent ticket flood.

Event Hash Logic

hash = sha256(
  source_id +
  rule_id +
  agent_uid +
  src_ip +
  dst_ip +
  floor(timestamp / 300)
)


👉 Same alert within 5 minutes = duplicate

Step 5: Save Alert

Store raw JSON

Store normalized columns

Set alert status = new

4️⃣ Alert Rule Engine (Automation)
Example Rules
Condition	Action
rule.level ≥ 12	Create CRITICAL ticket
rule.id = 5715 (bruteforce)	Create HIGH ticket
rule.id = integrity_check	MEDIUM ticket
same alert ≥ 5 times	Escalate severity
whitelisted rule.id	Ignore
Rule Engine Flow
New Alert
   ↓
Match Alert Rules
   ↓
Ticket Needed?
   ↓ YES
Create / Link Ticket
   ↓
Assign to L1

5️⃣ Ticket Creation Workflow (SOC)
Ticket Auto-Creation Logic
IF open ticket exists
   (same agent + rule_id within 2h)
THEN
   link alert to ticket
ELSE
   create new ticket

Ticket Fields Auto-Filled

Title: Wazuh Alert – <rule.description>

Severity: based on rule.level

Category: malware / bruteforce / policy / integrity

SLA: based on severity

Escalation Level: L1

Assigned To: SOC Queue (unassigned)

6️⃣ SOC Analyst Workflow (Daily Work)
🔵 L1 Analyst (Triage)

Review new tickets

Validate alert (false positive or real)

Add notes

Assign to self

Escalate to L2 if needed

Actions:

Change status → Investigation

Escalate → L2

Mark → False Positive

🟠 L2 Analyst (Investigation)

Deep log analysis

Check host, network, IOC

Correlate multiple alerts

Containment decision

Actions:

Add evidence

Run playbooks

Escalate → L3

Move status → Containment

🔴 L3 Analyst (Advanced Response)

Root cause analysis

Rule tuning recommendation

Long-term mitigation

Incident closure

Actions:

Final resolution

Close ticket

Update Wazuh rules (manual/optional)

7️⃣ Ticket Status Lifecycle
NEW
 ↓
ASSIGNED
 ↓
INVESTIGATION
 ↓
CONTAINMENT
 ↓
RESOLVED
 ↓
CLOSED


Special:

FALSE_POSITIVE

EXPIRED (SLA breach)

8️⃣ Risk Score Engine (Dashboard)

Agent Risk Score Formula (example)

Risk Score =
  (Critical × 4) +
  (High × 3) +
  (Medium × 2) +
  (Low × 1)

Normalize to 0–10


Used for:

High-Risk Agents widget

SOC priority

9️⃣ SOC Dashboard Data Flow
Alerts (24h)
   ↓
Risk Distribution
   ↓
Ticket Status
   ↓
Agent Risk
   ↓
SOC Decision

🔟 API Polling (Backup Method)

Cron Job (Laravel Scheduler)

php artisan wazuh:sync-alerts


Flow:

Authenticate to Wazuh API

Fetch alerts since last timestamp

Push into same Alert Engine

Deduplicate

1️⃣1️⃣ Security Controls (Must Have)

API key hashing

Rate limiting

Alert size limit

IP allowlist

Immutable audit logs

Role-based access

1️⃣2️⃣ Outcome (Real SOC Value)

✔ Centralized SOC operations
✔ No alert flooding
✔ SLA-driven incident handling
✔ Clear L1/L2/L3 responsibilities
✔ Audit-ready SOC platform

If you want next, I can:

Write exact Laravel API controller + job code

Provide Wazuh integration script

Draw SOC workflow diagram

Create SOC SOP document (ISO / audit-ready)

Just tell me what you want next.

write full docoemntation develpment plan

Below is a FULL, PROFESSIONAL DEVELOPMENT DOCUMENTATION + PLAN for your SOC system.
This is written in a real enterprise SOC / audit-ready style, suitable for management, developers, SOC analysts, and auditors.

📘 Ariba_SOC_admin
SOC Dashboard, Wazuh Alert Integration & Ticket Management System

Development Plan & Technical Documentation

1. Project Overview
1.1 Project Name

Ariba_SOC_admin

1.2 Purpose

Ariba_SOC_admin is a Security Operations Center (SOC) management platform designed to:

Receive and process Wazuh security alerts

Automatically generate and manage incident tickets

Support SOC operational workflow (L1, L2, L3)

Provide real-time SOC visibility, risk scoring, and reporting

1.3 Target Users

SOC Admin

SOC Manager

L1 Security Analyst

L2 Security Analyst

L3 Security Analyst

Compliance & Audit Team

2. System Objectives

Centralize security alert monitoring

Reduce alert fatigue through deduplication

Enforce SOC escalation and SLA

Provide SOC KPIs and dashboards

Maintain full audit trails for compliance

Prepare system for SOAR expansion

3. High-Level Architecture
Wazuh Agents
   ↓
Wazuh Manager
   ↓
Wazuh API / Webhook
   ↓
Ariba_SOC_admin (Laravel)
   ├── Alert Engine
   ├── Ticket Engine
   ├── Risk Engine
   ├── Playbook Engine
   └── SOC Dashboard

4. Technology Stack
Layer	Technology
Backend	Laravel 11 (PHP 8.3)
Frontend	Blade + Tailwind CSS
Database	MySQL / PostgreSQL
Queue	Database / Redis (future)
Auth	Laravel Breeze
RBAC	Spatie Laravel Permission
Security	HTTPS, API Key, Rate Limit
Logging	Laravel Logs, Audit Tables
5. Roles & Responsibilities (RBAC)
Role	Responsibilities
SOC Admin	System config, integrations, users, rules
Manager	Dashboard, SLA, reporting
L1 Analyst	Alert triage, ticket creation
L2 Analyst	Investigation, containment
L3 Analyst	Advanced response, tuning
6. Functional Modules
6.1 Authentication & Authorization

Secure login

Role-based access control

Policy-based permissions

Audit logging for user actions

6.2 Wazuh Integration Module
6.2.1 Alert Ingestion

API endpoint /api/wazuh/alerts

API key authentication

JSON validation

IP allowlist

Rate limiting

6.2.2 Alert Normalization

Agent info

Rule ID & level

Severity mapping

Source/destination IP

Timestamp alignment

6.2.3 Deduplication

Hash-based event fingerprint

Time-window deduplication (5 min)

6.3 Alert Management

View all alerts

Filter & search

Raw JSON viewer

Add notes & tags

Link alerts to tickets

6.4 Ticket Management System
Ticket Lifecycle
NEW → ASSIGNED → INVESTIGATION → CONTAINMENT → RESOLVED → CLOSED

Key Features

Auto ticket creation

Manual ticket creation

Severity & category mapping

SLA timers

Escalation L1 → L2 → L3

Comments & evidence

Audit trail