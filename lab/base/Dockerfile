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

RUN useradd -m -s /bin/bash sysadmin \
    && echo "sysadmin:$(head -c 24 /dev/urandom | od -An -tx1 | tr -d ' \n')" | chpasswd

RUN mkdir -p /var/run/sshd \
    && sed -i 's/#PermitRootLogin.*/PermitRootLogin yes/' /etc/ssh/sshd_config \
    && sed -i 's/#PasswordAuthentication.*/PasswordAuthentication yes/' /etc/ssh/sshd_config

RUN mkdir -p /var/log/supervisor

EXPOSE 22
