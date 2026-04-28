# Wazuh Manager API Guidelines & Integration

## 1. Overview
This document outlines how the ARIBA SOC connects to the Wazuh Manager API to retrieve alerts, agent status, and system information.

## 2. API Architecture
*   **Protocol:** HTTPS
*   **Port:** 55000 (Default)
*   **Authentication:** Basic Auth -> JSON Web Token (JWT)

## 3. Common Pitfalls

### A. Authentication Method (GET vs POST)
Wazuh APIs have evolved.
*   **Legacy:** allowed GET for auth.
*   **Modern (4.x+):** Requires **POST** for `/security/user/authenticate`.
*   **Parameter:** Always use `?raw=true` to receive a plain text JWT. If you forget this, you get a JSON object, which breaks the `Bearer` header in subsequent requests.

### B. SSL/TLS Verification
In a Lab or IP-based environment (`10.24.66.2`), SSL certificates typically fail validation.
*   **Solution:** Always set `verify_tls` to `false` in the Laravel HTTP client options.

### C. Rate Limiting
Wazuh limits API requests.
*   **Status:** `429 Too Many Requests`.
*   **Handling:** Respect the `Retry-After` header. Our `WazuhClient` implements automatic retry logic with exponential backoff.

## 4. Key Endpoints Used

| Feature | Endpoint | Method | Purpose |
| :--- | :--- | :--- | :--- |
| **Auth** | `/security/user/authenticate?raw=true` | POST | Get Session Token |
| **Health** | `/manager/info` | GET | Verify Connection & Version |
| **Agents** | `/agents` | GET | List all monitored endpoints |
| **Alerts** | `/manager/logs` (or Indexer) | GET | Retrieve security events |

## 5. Troubleshooting Checklist
If "Connection Failed":
1.  **Check IP:** Can you `ping 10.24.66.2`?
2.  **Check Port:** Is firewalld/ufw allowing tcp/55000?
3.  **Check Creds:** Are `ariba_SOC` / `Ariba@#$SOC_1025` correct?
4.  **Check Logs:** Look at `/var/ossec/logs/api.log` on the Wazuh server for "unauthorized" or "bad request" entries.

---
**Developer Note:**
The ARIBA `WazuhClient.php` service handles token caching (50 mins) to minimize the number of auth calls, improving performance and reducing log noise on the Wazuh server.
