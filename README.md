<p align="center">
  <img src="docs/images/banner.webp" alt="BLACK ARCHIVE: an intentionally vulnerable multi-host lab" width="100%">
</p>

<p align="center">
  <a href="#setup">Setup</a> ·
  <a href="#english">English</a> ·
  <a href="#chinese">Chinese</a> ·
  <a href="#both-at-once">Both at once</a> ·
  <a href="#commands">Commands</a> ·
  <a href="#disclaimer">Disclaimer</a>
</p>

<table>
  <tr>
    <td width="50%"><img src="docs/images/portal.webp" alt="ROSTER Terminal, the portal home page"></td>
    <td width="50%"><img src="docs/images/webmail.webp" alt="OCPA Region 4 webmail login page"></td>
  </tr>
  <tr>
    <td align="center">Portal</td>
    <td align="center">Webmail</td>
  </tr>
</table>

## Setup

Run from the repo root on the target machine.

```bash
git clone https://github.com/hcx05/BLACK-ARCHIVE.git
cd BLACK-ARCHIVE
chmod +x lab.sh
./lab.sh setup      # first time: install Docker + Compose v2 (apt; re-login after)
```

> [!NOTE]
> First start takes a few minutes.

## English

```bash
./lab.sh start      # build and start (English is the default)
```

| Service | URL |
| --- | --- |
| Portal | `http://[target_ip]:8080` |
| Webmail | `http://[target_ip]:8025` |

## Chinese

```bash
./lab.sh start zh
```

| Service | URL |
| --- | --- |
| Portal | `http://[target_ip]:18080` |
| Webmail | `http://[target_ip]:18025` |

## Both at once

Runs both stacks together, each on its own ports.

```bash
./lab.sh start both
```

## Commands

| Command | Use it to |
| --- | --- |
| `./lab.sh setup` | Install Docker + Compose v2 the first time (apt) |
| `./lab.sh start [en\|zh\|both]` | Build and start; also rebuilds after code changes |
| `./lab.sh stop [en\|zh\|both]` | Stop the lab and free the ports |
| `./lab.sh reset [en\|zh\|both]` | Go back to a clean state without rebuilding (faster than `start`) |
| `./lab.sh status [en\|zh]` | Check the containers and the exposed ports |
| `./lab.sh logs [en\|zh] [frontier\|relay\|archive]` | Read the logs when a service won't come up |
| `./lab.sh help` | List the commands |

## Disclaimer

> [!WARNING]
> **This is an intentionally vulnerable training lab, for authorized security training only.**
>
> - Do not expose it to the internet or any untrusted network.
> - Do not use these techniques against systems you are not authorized to test.
> - Use it only in an isolated, controlled environment.
