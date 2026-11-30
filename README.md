# MARS Agent for Unraid (shared dev)

This testing channel enrolls into the MARS shared-dev control plane, not production. Requires Unraid 7.4.1 or later on x86-64 with Docker Engine enabled.

In **Plugins → Install Plugin**, paste:

`https://raw.githubusercontent.com/marscontrol-dot-dev/unraid-mars-agent/shared-dev/mars-agent.plg`

Then open **Settings → MARS Agent**. Enter a mounted pool name, a shared-dev enrollment code, and an Unraid API key with Docker Organizer permissions. Unraid checks the install URL for plugin updates. To update the worker, use **Check for upgrade**, then **Upgrade worker**.
