#!/bin/bash
###############################################################################
# BLACK ARCHIVE - lab control script
#
#   ./lab.sh setup            install Docker + Compose v2 (first time, apt only)
#   ./lab.sh start [en|zh|both]   build + start the lab   (default: en)
#   ./lab.sh stop  [en|zh|both]   stop the lab            (default: en)
#   ./lab.sh reset [en|zh|both]   recreate containers clean, no rebuild
#   ./lab.sh status [en|zh]       container + exposed-port health
#   ./lab.sh logs  [en|zh] [svc]  tail logs (svc: frontier|relay|archive)
#   ./lab.sh help
#
# Intentionally vulnerable training lab. Do NOT expose it to untrusted networks.
###############################################################################
set -euo pipefail
cd "$(dirname "$0")"

RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'; CYAN='\033[0;36m'; NC='\033[0m'
msg(){ echo -e "${YELLOW}[*]${NC} $*"; }
ok(){ echo -e "${GREEN}[+]${NC} $*"; }
err(){ echo -e "${RED}[ERROR]${NC} $*" >&2; }

# en and zh are separate compose projects with their own ports and networks
compose_args(){ # $1 = en|zh
    if [ "$1" = zh ]; then echo "-f lab/docker-compose.zh.yml"; else echo "-f lab/docker-compose.yml"; fi
}
ports_of(){ # $1 = en|zh  -> "portal_port webmail_port"
    if [ "$1" = zh ]; then echo "18080 18025"; else echo "8080 8025"; fi
}

need_docker(){
    command -v docker >/dev/null 2>&1 || { err "Docker not installed. Run: ./lab.sh setup"; exit 1; }
    docker compose version >/dev/null 2>&1 || { err "Docker Compose v2 not available. Run: ./lab.sh setup"; exit 1; }
    docker info >/dev/null 2>&1 || { err "Docker daemon not running, or your user is not in the docker group yet (re-login after setup)."; exit 1; }
}

check_port(){ # $1 host $2 port $3 name
    local host="$1" port="$2" name="$3" tries=20
    while ! (exec 3<>"/dev/tcp/$host/$port") 2>/dev/null; do
        tries=$((tries - 1))
        [ "$tries" -le 0 ] && { echo -e "  ${RED}[FAIL]${NC} $name ($host:$port) did not come up"; return 1; }
        sleep 1
    done
    exec 3>&- 2>/dev/null || true
    echo -e "  ${GREEN}[ OK ]${NC} $name ($host:$port)"
}

# The Compose v2 package goes by a different name in each distribution. Plain
# docker-compose is v2 in newer releases and the unsupported v1 in older ones.
compose_package(){
    local p v
    for p in docker-compose-plugin docker-compose-v2 docker-compose; do
        v="$(LC_ALL=C apt-cache policy "$p" 2>/dev/null | awk '/Candidate:/ {print $2}')"
        case "$v" in ""|"(none)") continue ;; esac
        v="${v#*:}"
        if [ "$p" = docker-compose ] && [ "${v%%.*}" -lt 2 ]; then continue; fi
        echo "$p"; return 0
    done
    return 1
}

do_setup(){
    command -v apt-get >/dev/null 2>&1 || {
        err "setup only automates apt-based distros (Kali/Debian/Ubuntu)."
        echo "Install Docker Engine + Compose v2 yourself: https://docs.docker.com/engine/install/"
        exit 1; }
    msg "Installing Docker Engine + Compose v2 (sudo)..."
    sudo apt-get update
    # An engine that is already here (docker-ce, say) stays: docker.io would replace it.
    local pkgs=() compose
    command -v docker >/dev/null 2>&1 || pkgs+=(docker.io)
    if ! docker compose version >/dev/null 2>&1; then
        compose="$(compose_package)" || {
            err "No Compose v2 package in your apt sources. Add Docker's official repo, then run setup again:"
            echo "  https://docs.docker.com/engine/install/"
            exit 1; }
        pkgs+=("$compose")
    fi
    if [ "${#pkgs[@]}" -gt 0 ]; then
        sudo apt-get install -y "${pkgs[@]}" || { err "apt could not install: ${pkgs[*]}"; exit 1; }
    fi
    docker compose version >/dev/null 2>&1 || { err "Installed, but 'docker compose' still does not work."; exit 1; }
    sudo usermod -aG docker "$USER" || true
    ok "Docker installed."
    echo -e "${YELLOW}Log out and back in (or open a new shell) so the 'docker' group takes effect,${NC}"
    echo -e "${YELLOW}then: ./lab.sh start${NC}"
}

start_one(){ # $1 = en|zh
    local v="$1" ca; ca="$(compose_args "$v")"
    msg "Building base image..."
    docker build -t black-archive-base:latest ./lab/base/
    msg "Building and starting services ($v)..."
    # shellcheck disable=SC2086
    docker compose $ca up -d --build
    msg "Waiting for host-exposed ports ($v)..."
    # 'Up' in `docker compose ps` only means supervisord is alive; an individual
    # service under it can be crash-looping while the container stays Up. Smoke
    # test the ports actually exposed to this host. RELAY/ARCHIVE expose none -
    # you reach them only by pivoting, which is the point.
    local p portal webmail; read -r portal webmail <<<"$(ports_of "$v")"
    local health_ok=true
    check_port localhost "$portal"  "FRONTIER portal ($v)"  || health_ok=false
    check_port localhost "$webmail" "FRONTIER webmail ($v)" || health_ok=false
    echo ""
    if [ "$health_ok" = true ]; then
        ok "BLACK ARCHIVE ($v) is running."
    else
        err "BLACK ARCHIVE ($v) did not come up cleanly - see [FAIL] above."
        echo -e "${YELLOW}    Logs: ./lab.sh logs $v frontier${NC}"
    fi
    echo -e "${CYAN}  http://localhost:$portal   (portal)${NC}"
    echo -e "${CYAN}  http://localhost:$webmail   (webmail)${NC}"
    echo -e "${YELLOW}  Everything else is internal-only. Find your own way in.${NC}"
}

stop_one(){ # $1 = en|zh
    local v="$1" ca; ca="$(compose_args "$v")"
    msg "Stopping lab ($v)..."
    # shellcheck disable=SC2086
    docker compose $ca down
    ok "Lab ($v) stopped."
}

reset_one(){ # $1 = en|zh  (recreate clean, no image rebuild)
    local v="$1" ca; ca="$(compose_args "$v")"
    msg "Recreating containers clean ($v)..."
    # shellcheck disable=SC2086
    docker compose $ca up -d --force-recreate
    ok "Lab ($v) reset."
}

# expand en|zh|both (default en) into a list
targets(){ case "${1:-en}" in both|all) echo "en zh";; zh) echo zh;; *) echo en;; esac; }

cmd="${1:-help}"; shift || true
case "$cmd" in
    setup) do_setup ;;
    start) need_docker; for v in $(targets "${1:-en}"); do start_one "$v"; echo ""; done
           echo -e "${YELLOW}[!] Intentionally vulnerable. Do not expose to untrusted networks.${NC}" ;;
    stop)  need_docker; for v in $(targets "${1:-en}"); do stop_one "$v"; done ;;
    reset) need_docker; for v in $(targets "${1:-en}"); do reset_one "$v"; done ;;
    status) need_docker
            v="${1:-en}"; [ "$v" = both ] && v=en
            ca="$(compose_args "$v")"
            # shellcheck disable=SC2086
            docker compose $ca ps
            read -r portal webmail <<<"$(ports_of "$v")"
            check_port localhost "$portal"  "FRONTIER portal ($v)"  || true
            check_port localhost "$webmail" "FRONTIER webmail ($v)" || true ;;
    logs)  need_docker
            v="${1:-en}"; ca="$(compose_args "$v")"; svc="${2:-}"
            # shellcheck disable=SC2086
            docker compose $ca logs -f --tail=80 $svc ;;
    help|-h|--help|*)
            cat <<'USAGE'
BLACK ARCHIVE - lab control script

  ./lab.sh setup              install Docker + Compose v2 (first time, apt only)
  ./lab.sh start [en|zh|both] build + start the lab   (default: en)
  ./lab.sh stop  [en|zh|both] stop the lab            (default: en)
  ./lab.sh reset [en|zh|both] recreate containers clean, no rebuild
  ./lab.sh status [en|zh]     container + exposed-port health
  ./lab.sh logs  [en|zh] [frontier|relay|archive]
  ./lab.sh help

FRONTIER: portal :8080 / webmail :8025  (zh: :18080 / :18025).
RELAY and ARCHIVE expose no host port - pivot in from FRONTIER.
Intentionally vulnerable. Do NOT expose it to untrusted networks.
USAGE
            ;;
esac
