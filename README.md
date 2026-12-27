<p align="center">
  <img src="docs/images/banner.webp" alt="BLACK ARCHIVE: a cyber investigation game" width="100%">
</p>

<p align="center">
  <a href="#setup"><img src="docs/images/nav-setup.webp" alt="Setup" height="36"></a>
  <a href="#english"><img src="docs/images/nav-english.webp" alt="English" height="36"></a>
  <a href="#chinese"><img src="docs/images/nav-chinese.webp" alt="Chinese" height="36"></a>
  <a href="#both-at-once"><img src="docs/images/nav-both.webp" alt="Both at once" height="36"></a>
  <a href="#commands"><img src="docs/images/nav-commands.webp" alt="Commands" height="36"></a>
  <a href="#disclaimer"><img src="docs/images/nav-disclaimer.webp" alt="Disclaimer" height="36"></a>
</p>

## Setup

<img src="docs/images/steps.webp" alt="Three steps: clone the repo, run setup, start the lab" width="100%">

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

<img src="docs/images/card-en.webp" alt="The English portal on port 8080 and webmail on port 8025" width="100%">

```bash
./lab.sh start      # build and start (English is the default)
```

| Service | URL |
| --- | --- |
| Portal | `http://[target_ip]:8080` |
| Webmail | `http://[target_ip]:8025` |

## Chinese

<img src="docs/images/card-zh.webp" alt="The Chinese portal on port 18080 and webmail on port 18025" width="100%">

```bash
./lab.sh start zh
```

| Service | URL |
| --- | --- |
| Portal | `http://[target_ip]:18080` |
| Webmail | `http://[target_ip]:18025` |

## Both at once

<img src="docs/images/both.webp" alt="The English and Chinese portals side by side" width="100%">

Runs both stacks together, each on its own ports.

```bash
./lab.sh start both
```

## Commands

| &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; | Command | Use it to |
| --- | --- | --- |
| <img src="docs/images/cmd-setup.webp" alt="" width="32"> | `./lab.sh setup` | Install Docker + Compose v2 the first time (apt) |
| <img src="docs/images/cmd-start.webp" alt="" width="32"> | `./lab.sh start [en\|zh\|both]` | Build and start; also rebuilds after code changes |
| <img src="docs/images/cmd-stop.webp" alt="" width="32"> | `./lab.sh stop [en\|zh\|both]` | Stop the lab and free the ports |
| <img src="docs/images/cmd-reset.webp" alt="" width="32"> | `./lab.sh reset [en\|zh\|both]` | Go back to a clean state without rebuilding (faster than `start`) |
| <img src="docs/images/cmd-status.webp" alt="" width="32"> | `./lab.sh status [en\|zh]` | Check the containers and the exposed ports |
| <img src="docs/images/cmd-logs.webp" alt="" width="32"> | `./lab.sh logs [en\|zh] [frontier\|relay\|archive]` | Read the logs when a service won't come up |
| <img src="docs/images/cmd-help.webp" alt="" width="32"> | `./lab.sh help` | List the commands |

## Disclaimer

> [!WARNING]
> **This is an intentionally vulnerable training lab, for authorized security training only.**
>
> - Do not expose it to the internet or any untrusted network.
> - Do not use these techniques against systems you are not authorized to test.
> - Use it only in an isolated, controlled environment.

## License

The code and original text are released under the [MIT License](LICENSE). Parts of the lab are derived from [VulnCastle](https://github.com/0x6d61/vulncastle) by 0x6d61, also MIT.

The MIT License does not cover third-party material in this repository:

- **Halo artwork, names and emblems** belong to Microsoft. This is an unofficial fan project, not affiliated with or endorsed by Microsoft or Halo Studios.
- **Music** on the opening site is by [Soundridemusic](https://www.youtube.com/@soundridemusic), who keeps the copyright. Do not reuse the file without checking their terms.
- **Fonts** are under the SIL Open Font License 1.1. The license texts sit next to the font files.
- **Icons** are from [Lucide](https://lucide.dev), under the ISC License.

<img src="docs/images/foot.webp" alt="" width="100%">
