# BLACK ARCHIVE

## Setup

Run from the repo root on the target machine.

```bash
git clone https://github.com/hcx05/BLACK-ARCHIVE.git
cd BLACK-ARCHIVE
chmod +x lab.sh
./lab.sh setup      # first time: install Docker + Compose v2 (apt; re-login after)
```

First start takes a few minutes.

## English

```bash
./lab.sh start      # build and start (English is the default)
```

FRONTIER is exposed at:

- `http://[target_ip]:8080` — portal
- `http://[target_ip]:8025` — webmail

## Chinese

```bash
./lab.sh start zh
```

- `http://[target_ip]:18080` — portal
- `http://[target_ip]:18025` — webmail

## Both at once

Runs both stacks together, each on its own ports.

```bash
./lab.sh start both
```

## Commands

```bash
./lab.sh setup              # first time: install Docker + Compose v2 (apt)
./lab.sh start [en|zh|both] # build and start; also rebuilds after code changes
./lab.sh stop  [en|zh|both] # stop the lab, free the ports
./lab.sh reset [en|zh|both] # reset to a clean state without rebuilding (faster than start)
./lab.sh status [en|zh]     # check the containers and the exposed ports
./lab.sh logs  [en|zh] [frontier|relay|archive]  # tail logs when a service won't come up
./lab.sh help               # command overview
```

## Disclaimer

**This is an intentionally vulnerable training lab, for authorized security training only.**

- Do not expose it to the internet or any untrusted network.
- Do not use these techniques against systems you are not authorized to test.
- Use it only in an isolated, controlled environment.
