# Setting up Automatic Data Collection (Windows/XAMPP)

The Wazuh integration is designed to **automatically collect data every 2 minutes**.

However, for this "Auto" feature to work, your system needs **one main background job** running.

## 1. Quick Test (Manual Run)
To trigger the collection *right now* (manual), run this in your terminal:
```powershell
php artisan wazuh:sync-alerts --since=2m
```

## 2. Enable Automatic "Live" Mode
To make it run automatically in the background, you must run the **Laravel Scheduler**.

### Option A: The "Developer" Way (Keep Terminal Open)
Simply run this command and leave the terminal window open:
```powershell
php artisan schedule:work
```
*This will run all scheduled tasks (Alert Sync, Agent Sync, Auto-Ticket) exactly as defined in the code.*

### Option B: The "Production" Way (Windows Task Scheduler)
If you want it to run permanently without an open terminal:

1.  Open **Task Scheduler** on Windows.
2.  Create a **Basic Task**.
3.  **Trigger:** Daily (Repeat every 1 minute).
4.  **Action:** Start a Program.
5.  **Program/Script:** `C:\xampp\php\php.exe` (Adjust path to your PHP).
6.  **Arguments:** `c:\xampp\htdocs\ariba_SOC_admin\artisan schedule:run`
7.  **Start in:** `c:\xampp\htdocs\ariba_SOC_admin`

## 3. Scheduled Frequencies
Here is how your system is currently configured (`routes/console.php`):

| Task | Frequency | Purpose |
| :--- | :--- | :--- |
| `wazuh:sync-alerts` | **Every 2 Minutes** | Fetches new alerts from Wazuh API. |
| `wazuh:auto-ticket` | **Every 2 Minutes** | Converts high-severity alerts into tickets. |
| `wazuh:sync-agents` | **Every 5 Minutes** | Updates the list of active agents. |
