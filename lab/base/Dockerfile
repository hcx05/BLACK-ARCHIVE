FROM ubuntu:22.04

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
    net-tools \
    iputils-ping \
    iproute2 \
    dnsutils \
    cron \
    curl \
    wget \
    vim-tiny \
    ncat \
    sudo \
    openssh-server \
    supervisor \
    python3 \
    bash \
    && rm -rf /var/lib/apt/lists/*

# sysadmin is the one account NAME shared across every host in this lab
# (relay SSH target, archive SMB/SSH user) - it belongs in the base image.
# Its password does NOT: every host sets its own in its own Dockerfile, so
# nothing learned on one host opens the next one by reuse. The base image
# only gives it a random throwaway password nobody knows. Every
# other legacy account (devuser, deploy, backup, ...) used to be created
# here too, uniformly on every host regardless of whether that host's own
# story actually needed it - which is exactly backwards: devuser/deploy
# ended up with real, working logins everywhere even though the in-game
# documents describe them as rotated/decommissioned, and devuser's
# password worked as an unintended bypass on webmail. Accounts a specific
# host's story actually calls for (e.g. relay's `backup`) are created in
# that host's own Dockerfile instead - see lab/relay/Dockerfile.
RUN useradd -m -s /bin/bash sysadmin \
    && echo "sysadmin:$(head -c 24 /dev/urandom | od -An -tx1 | tr -d ' \n')" | chpasswd

RUN mkdir -p /var/run/sshd \
    && sed -i 's/#PermitRootLogin.*/PermitRootLogin yes/' /etc/ssh/sshd_config \
    && sed -i 's/#PasswordAuthentication.*/PasswordAuthentication yes/' /etc/ssh/sshd_config

RUN mkdir -p /var/log/supervisor

EXPOSE 22
