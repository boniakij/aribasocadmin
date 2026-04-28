# Wazuh API Setup Guide

## 📖 Overview

This guide will help you set up and test the Wazuh API connection for your AribaSentry SOC Admin Dashboard.

## 🔧 Wazuh API Configuration

### Connection Details

```
Wazuh Manager URL: https://10.24.66.2:55000
Username: ariba_SOC
Password: Ariba@#$SOC_1025
API Version: 4.12.0
```

### Authentication Method

Wazuh uses **JWT (JSON Web Token)** authentication:

1. **Step 1**: Authenticate with Basic Auth to get JWT token
2. **Step 2**: Use JWT token for all subsequent API requests
3. **Token Validity**: ~15 minutes (we cache for 50 minutes and refresh)

---

## 🚀 Quick Start

### Method 1: Using the Test Script

```bash
# Navigate to project directory
cd c:\xampp\htdocs\ariba_SOC_admin

# Run the test script
php test_wazuh_api.php
```

This will test:
- ✅ Authentication
- ✅ Manager information
- ✅ Agent listing
- ✅ Single agent details
- ✅ Manager status
- ✅ Available endpoints

### Method 2: Using cURL (Command Line)

#### Test Authentication

```bash
# Windows PowerShell
curl.exe -k -u "ariba_SOC:Ariba@#$SOC_1025" "https://10.24.66.2:55000/security/user/authenticate?raw=true"

# Linux/Mac
curl -k -u "ariba_SOC:Ariba@#$SOC_1025" "https://10.24.66.2:55000/security/user/authenticate?raw=true"
```

**Expected Response**: A long JWT token string

#### Get Manager Info

```bash
# First, get token
$TOKEN = $(curl.exe -k -u "ariba_SOC:Ariba@#$SOC_1025" "https://10.24.66.2:55000/security/user/authenticate?raw=true")

# Then use token
curl.exe -k -H "Authorization: Bearer $TOKEN" "https://10.24.66.2:55000/manager/info"
```

#### List Agents

```bash
curl.exe -k -H "Authorization: Bearer $TOKEN" "https://10.24.66.2:55000/agents?limit=10"
```

### Method 3: Using Laravel Tinker

```bash
php artisan tinker
```

```php
// Test WazuhClient
$client = app(\App\Services\WazuhClient::class);

// Get token
$token = $client->token();
echo "Token: " . substr($token, 0, 50) . "...\n";

// Check health
$healthy = $client->isHealthy();
echo "Healthy: " . ($healthy ? 'YES' : 'NO') . "\n";

// Get manager info
$info = $client->managerInfo();
print_r($info);

// Get agents
$agents = $client->agents(['limit' => 5]);
print_r($agents);

// Get specific agent
$agent = $client->agent('001');
print_r($agent);
```

---

## 📚 Wazuh API Endpoints Reference

### Authentication

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/security/user/authenticate` | Get JWT token (use Basic Auth) |
| `GET` | `/security/user/authenticate?raw=true` | Get raw JWT token |

**Example:**
```bash
curl -k -u "ariba_SOC:Ariba@#$SOC_1025" \
  "https://10.24.66.2:55000/security/user/authenticate?raw=true"
```

---

### Manager Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/manager/info` | Get manager information |
| `GET` | `/manager/status` | Get manager daemons status |
| `GET` | `/manager/configuration` | Get manager configuration |
| `GET` | `/manager/logs` | Get manager logs |
| `GET` | `/manager/stats` | Get manager statistics |

**Example:**
```bash
curl -k -H "Authorization: Bearer $TOKEN" \
  "https://10.24.66.2:55000/manager/info"
```

**Response:**
```json
{
  "data": {
    "affected_items": [
      {
        "version": "v4.12.0",
        "compilation_date": "...",
        "installation_date": "...",
        "type": "manager",
        "path": "/var/ossec"
      }
    ]
  }
}
```

---

### Agent Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/agents` | List all agents |
| `GET` | `/agents/{agent_id}` | Get specific agent details |
| `GET` | `/agents/summary/status` | Get agents status summary |
| `GET` | `/agents/summary/os` | Get agents OS summary |
| `POST` | `/agents` | Add new agent |
| `DELETE` | `/agents` | Delete agents |
| `PUT` | `/agents/{agent_id}/restart` | Restart agent |

**List Agents Example:**
```bash
curl -k -H "Authorization: Bearer $TOKEN" \
  "https://10.24.66.2:55000/agents?limit=10&select=id,name,ip,status,os"
```

**Query Parameters:**
- `limit` - Number of results (default: 500, max: 100000)
- `offset` - Skip first N results
- `select` - Fields to return (comma-separated)
- `sort` - Sort by field (prefix with `-` for descending)
- `search` - Search query
- `status` - Filter by status (active, disconnected, never_connected, pending)
- `os.name` - Filter by OS name
- `group` - Filter by group

**Response:**
```json
{
  "data": {
    "affected_items": [
      {
        "id": "001",
        "name": "server-01",
        "ip": "192.168.1.10",
        "status": "active",
        "os": {
          "name": "Ubuntu",
          "version": "20.04"
        },
        "lastKeepAlive": "2025-12-21T10:30:00Z",
        "group": ["default", "linux"]
      }
    ],
    "total_affected_items": 15
  }
}
```

**Get Single Agent:**
```bash
curl -k -H "Authorization: Bearer $TOKEN" \
  "https://10.24.66.2:55000/agents/001"
```

---

### Rules & Decoders

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/rules` | Get all rules |
| `GET` | `/rules/{rule_id}` | Get specific rule |
| `GET` | `/decoders` | Get all decoders |
| `GET` | `/decoders/{decoder_name}` | Get specific decoder |

**Example:**
```bash
# Get rules with level >= 10
curl -k -H "Authorization: Bearer $TOKEN" \
  "https://10.24.66.2:55000/rules?level=10"
```

---

### Security Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/security/users` | Get users |
| `GET` | `/security/roles` | Get roles |
| `GET` | `/security/policies` | Get policies |
| `POST` | `/security/users` | Create user |

---

## 🔍 Important API Concepts

### 1. Response Structure

All Wazuh API responses follow this structure:

```json
{
  "data": {
    "affected_items": [...],    // The actual data
    "total_affected_items": 10, // Total count
    "total_failed_items": 0,    // Failed items count
    "failed_items": []          // Failed items details
  },
  "message": "Success",
  "error": 0
}
```

### 2. Pagination

```bash
# Get first 10 agents
/agents?limit=10&offset=0

# Get next 10 agents
/agents?limit=10&offset=10
```

### 3. Filtering

```bash
# Filter by status
/agents?status=active

# Filter by OS
/agents?os.name=Ubuntu

# Multiple filters
/agents?status=active&os.name=Ubuntu
```

### 4. Searching

```bash
# Search in all fields
/agents?search=server

# Search in specific field
/agents?search=name~server
```

### 5. Sorting

```bash
# Sort ascending
/agents?sort=name

# Sort descending
/agents?sort=-name
```

### 6. Field Selection

```bash
# Select specific fields only
/agents?select=id,name,ip,status
```

---

## 🛠️ Laravel Integration Examples

### Example 1: Sync All Agents

```php
use App\Services\WazuhClient;
use App\Models\Agent;

$client = app(WazuhClient::class);

// Get all agents from Wazuh
$response = $client->agents([
    'limit' => 10000,
    'select' => 'id,name,ip,status,os,lastKeepAlive,group,version'
]);

$wazuhAgents = $response['affected_items'] ?? [];

foreach ($wazuhAgents as $wazuhAgent) {
    Agent::updateOrCreate(
        ['wazuh_agent_id' => $wazuhAgent['id']],
        [
            'name' => $wazuhAgent['name'],
            'ip' => $wazuhAgent['ip'],
            'status' => $wazuhAgent['status'],
            'os_name' => $wazuhAgent['os']['name'] ?? null,
            'os_version' => $wazuhAgent['os']['version'] ?? null,
            'groups' => json_encode($wazuhAgent['group'] ?? []),
            'version' => $wazuhAgent['version'] ?? null,
            'last_keepalive' => isset($wazuhAgent['lastKeepAlive']) 
                ? \Carbon\Carbon::parse($wazuhAgent['lastKeepAlive']) 
                : null,
        ]
    );
}
```

### Example 2: Get Active Agents Only

```php
$activeAgents = $client->agents([
    'status' => 'active',
    'limit' => 100
]);
```

### Example 3: Search for Specific Agent

```php
$agents = $client->agents([
    'search' => 'server-01',
    'limit' => 1
]);
```

---

## 🐛 Troubleshooting

### Issue 1: SSL Certificate Error

**Error:**
```
cURL error 60: SSL certificate problem: unable to get local issuer certificate
```

**Solution:**
```php
// In .env
WAZUH_VERIFY_TLS=false  // For testing only!

// For production, add certificate:
// 1. Download Wazuh CA certificate
// 2. Add to php.ini: curl.cainfo = "C:\path\to\wazuh-ca.pem"
```

### Issue 2: Authentication Failed

**Error:**
```
HTTP 401 Unauthorized
```

**Solutions:**
1. Check credentials in `.env`
2. Verify user exists in Wazuh: `curl -k -u admin:admin https://10.24.66.2:55000/security/users`
3. Check user has correct permissions

### Issue 3: Connection Timeout

**Error:**
```
cURL error 28: Connection timed out
```

**Solutions:**
1. Check Wazuh server is running: `systemctl status wazuh-manager`
2. Check firewall allows port 55000
3. Ping server: `ping 10.24.66.2`
4. Test port: `telnet 10.24.66.2 55000`

### Issue 4: Token Expired

**Error:**
```
HTTP 401: Token expired
```

**Solution:**
```php
// Clear token cache
$client = app(\App\Services\WazuhClient::class);
$client->clearTokenCache();

// Get new token
$token = $client->token();
```

---

## 📊 API Rate Limits

Wazuh API has built-in rate limiting:

- **Default**: 300 requests per minute per IP
- **Burst**: 1000 requests per minute

Our implementation includes:
- ✅ Automatic retry with exponential backoff
- ✅ Token caching (50 minutes)
- ✅ Request queuing

---

## 🔐 Security Best Practices

### 1. Production Configuration

```env
# .env for PRODUCTION
WAZUH_VERIFY_TLS=true
WAZUH_BASE_URL=https://wazuh.yourdomain.com:55000
```

### 2. User Permissions

Create a dedicated API user with minimal permissions:

```bash
# On Wazuh server
curl -k -u admin:admin -X POST \
  "https://localhost:55000/security/users" \
  -H "Content-Type: application/json" \
  -d '{
    "username": "ariba_soc_readonly",
    "password": "SecurePassword123!",
    "roles": [1]
  }'
```

### 3. IP Whitelisting

Configure Wazuh to only accept API requests from your Laravel server IP.

### 4. HTTPS Only

Always use HTTPS in production with valid SSL certificates.

---

## 📖 Additional Resources

- **Official Wazuh API Docs**: https://documentation.wazuh.com/current/user-manual/api/reference.html
- **Wazuh API Console**: https://10.24.66.2:55000/api/console (if enabled)
- **Postman Collection**: Available in Wazuh documentation

---

## ✅ Verification Checklist

- [ ] Test authentication with `test_wazuh_api.php`
- [ ] Verify manager info endpoint works
- [ ] Confirm agents are listed correctly
- [ ] Check token caching is working
- [ ] Test Laravel WazuhClient service
- [ ] Run `php artisan wazuh:sync-agents`
- [ ] Verify agents in database
- [ ] Test scheduled jobs
- [ ] Check logs for errors

---

**Next Step**: Run `php test_wazuh_api.php` to verify your Wazuh API connection!
