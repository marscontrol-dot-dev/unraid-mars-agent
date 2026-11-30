# MARS Agent for Unraid

MARS Agent uses Unraid’s Docker Engine and native Organizer. The plugin targets Unraid 7.4.0.

## Release status

No production installer is available yet. Do not install the source files individually.

After the first release, paste `https://raw.githubusercontent.com/marscontrol-dot-dev/unraid-mars-agent/main/mars-agent.plg` into **Plugins → Install Plugin**. Unraid checks the same URL for plugin updates. **Settings → MARS Agent → Upgrade worker** reads `stable.json` from this repository. Worker binaries come from `artifacts.marscontrol.dev` and are checked against the release SHA-256.
