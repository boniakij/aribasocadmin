# Wazuh Webhook Configuration Guide

To enable Real-Time alerts on your dashboard, you must configure your Wazuh Manager to send alerts via webhook.

## 1. Edit ossec.conf
Open your Wazuh Manager's configuration file (usually `/var/ossec/etc/ossec.conf`) and add the following integration block:

```xml
<integration>
  <name>custom-webhook</name>
  <hook_url>http://YOUR_DASHBOARD_IP/api/wazuh/webhook</hook_url>
  <alert_format>json</alert_format>
</integration>
```

> [!IMPORTANT]
> Replace `YOUR_DASHBOARD_IP` with the actual IP address or domain of this dashboard. If testing locally, use your machine's LAN IP (e.g., `192.168.1.X`), not `localhost`.

## 2. Restart Wazuh Manager
After saving the file, restart the manager to apply changes:

```bash
systemctl restart wazuh-manager
```

## 3. Verify
Trigger an alert on a monitored agent or run the provided test script:
```bash
php test_webhook.php
```

You should see the alert appear in the Dashboard > Alerts immediately.
