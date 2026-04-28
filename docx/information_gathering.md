# Information Gathering: Wazuh Integration

## Overview
You are attempting to connect the ARIBA SOC to a **real Wazuh instance** at IP `10.24.66.2`.
Currently, the system might be showing "Demo Data" because the connection is failing or not configured.

---

## 1. Why is data not sending?

There are 3 common reasons why the connection fails:

### A. Wrong API Port
*   **Wazuh Dashboard** runs on port `443`.
*   **Wazuh API** runs on port `55000` (by default).
*   **Wazuh Indexer** runs on port `9200`.
*   **Solution:** Ensure your Base URL is `https://10.24.66.2:55000` (Note the **https** and **:55000**).

### B. Firewall / Network
*   Can the SOC server (`127.0.0.1` locally) reach `10.24.66.2`?
*   **Test:** Run `ping 10.24.66.2` in your terminal.

### C. Authentication
*   Default user is often `wazuh` or `wazuh-wui`.
*   Default password is `wazuh` (or generated during install).
*   If you don't use the correct password, the API rejects the connection.

---

## 2. Configuration Steps

To fix this, go to your **ARIBA Dashboard**:

1.  Navigate to **Settings** (Gear Icon) -> **Integrations**.
2.  Click **Wazuh**.
3.  Enter the following:
    *   **Base URL:** `https://10.24.66.2:55000`
    *   **Username:** (Your Wazuh User)
    *   **Password:** (Your Wazuh Password)
    *   **Verify SSL:** Uncheck this (since it's an IP address, SSL cert won't match).
4.  Click **Save & Test Connection**.

---

## 3. Advanced Troubleshooting

I have created a script `troubleshoot_wazuh.php` in your root folder. You can run it to verify network connectivity.

**Command:**
```powershell
php troubleshoot_wazuh.php
```

### Expected Output
*   **Ping:** Should show replies.
*   **Port 55000:** Should say "Open".

---

## 4. Architecture: How Data Flows

1.  **Agents** (Your endpoints) send logs to **Wazuh Manager** (`10.24.66.2`).
2.  **ARIBA SOC** connects to Wazuh Manager API (`:55000`).
3.  We pull **Agents** list and **Alerts** via REST API.
4.  We do **NOT** receive logs directly from agents; we ask the Manager for them.

If the Manager is down or unreachable, ARIBA falls back to "Demo Data" so the UI doesn't look broken.
