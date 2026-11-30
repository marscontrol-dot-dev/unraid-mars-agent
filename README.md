# MARS Agent for Unraid (shared dev)

This testing channel enrolls into the MARS shared-dev control plane, not production. Requires Unraid 7.4.0 or later on x86-64 with Docker Engine enabled.

In **Plugins → Install Plugin**, paste:

`https://raw.githubusercontent.com/marscontrol-dot-dev/unraid-mars-agent/shared-dev/mars-agent.plg`

Open **Settings → MARS Agent** and select an existing data share. A dedicated share on an SSD cache pool with secondary storage set to **None** is recommended.

Choose **Connect to MARS**. Sign in to the shared-dev dashboard, select a workspace you own or administer, then confirm the server and workspace name. Return to Unraid to check worker status. To register manually, choose **Use an enrollment code instead**.

Leave **Unraid Organizer API key** blank to run jobs without grouping. Supply a key with Docker Organizer permissions to group job containers in a **MARS** folder on the Docker tab.

Use **Plugins → Check for Updates** for plugin updates. To update an enrolled worker, use **Check for upgrade**, then **Upgrade worker** in MARS Agent settings.
