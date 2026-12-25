#!/usr/bin/env bash
#
# Tema e Cielo — un ambiente di prova da zero, in un contenitore Debian 13.
#
# Lo usa l'azione di GitHub (.github/workflows/prove.yml). In casa:
#
#   docker run --rm -v "$PWD":/origine:ro debian:trixie bash -c \
#     'cp -r /origine /prova && cd /prova && bash tests/ambiente.sh && bash tests/tutte.sh'
#
# Installa PHP, MariaDB e la Swiss Ephemeris dai pacchetti di Debian, gli
# stessi del server; scarica le fonti in fonti/ se non ci sono gia'; crea il
# database, lo migra e lo riempie. Vuole essere root e una macchina da buttare:
# si rifiuta di girare dove c'e' gia' una configurazione.
#
# La geolocalizzazione degli indirizzi resta vuota: sono otto milioni di righe
# per tre prove, che senza quei dati si saltano da sole.
#
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."

if [[ -e config/config.php ]]; then
  echo "config/config.php esiste gia': questo script serve solo a un ambiente nuovo." >&2; exit 1
fi
[[ "${EUID}" -eq 0 ]] || { echo "Serve root, dentro un contenitore." >&2; exit 1; }

export DEBIAN_FRONTEND=noninteractive
apt-get update -qq
apt-get install -y -qq --no-install-recommends ca-certificates curl unzip mariadb-server \
  php-cli php-mysql php-mbstring php-intl php-gd php-xml libswe2.0 swe-basic-data >/dev/null

mkdir -p fonti/alt-it fonti/stellarium storage/log storage/cache/svg storage/cache/mondo
scarica() { [[ -s "$2" ]] || curl -fsSL --retry 4 --retry-delay 5 -o "$2" "$1"; }
G=https://download.geonames.org/export/dump
if [[ ! -s fonti/cities500.txt ]]; then scarica $G/cities500.zip /tmp/c.zip; unzip -oq /tmp/c.zip -d fonti; fi
if [[ ! -s fonti/IT.txt ]];        then scarica $G/IT.zip /tmp/i.zip; unzip -oq /tmp/i.zip IT.txt -d fonti; fi
if [[ ! -s fonti/alt-it/IT.txt ]]; then scarica $G/alternatenames/IT.zip /tmp/a.zip; unzip -oq /tmp/a.zip IT.txt -d fonti/alt-it; fi
scarica $G/admin1CodesASCII.txt fonti/admin1CodesASCII.txt
scarica $G/admin2Codes.txt      fonti/admin2Codes.txt
if [[ ! -s fonti/hyg_v40.csv ]]; then
  scarica https://raw.githubusercontent.com/astronexus/HYG-Database/main/hyg/CURRENT/hygdata_v40.csv.gz /tmp/hyg.csv.gz
  gunzip -c /tmp/hyg.csv.gz > fonti/hyg_v40.csv
fi
scarica https://raw.githubusercontent.com/Stellarium/stellarium/master/skycultures/modern/index.json fonti/stellarium/modern.json

mkdir -p /run/mysqld && chown mysql:mysql /run/mysqld
(mariadbd-safe --skip-log-bin >/dev/null 2>&1 &)
for _ in $(seq 60); do mariadb-admin ping >/dev/null 2>&1 && break; sleep 1; done
P="$(head -c 18 /dev/urandom | base64 | tr -dc 'A-Za-z0-9')"
mariadb -e "CREATE DATABASE tec_temaecielo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
            CREATE USER 'tec_temaecielo'@'localhost' IDENTIFIED BY '${P}';
            CREATE USER 'tec_temaecielo'@'127.0.0.1' IDENTIFIED BY '${P}';
            GRANT ALL ON tec_temaecielo.* TO 'tec_temaecielo'@'localhost';
            GRANT ALL ON tec_temaecielo.* TO 'tec_temaecielo'@'127.0.0.1';"
sed -e "s/'pass'    => 'DA_GENERARE'/'pass'    => '${P}'/" \
    -e "s/'chiave'          => 'DA_GENERARE'/'chiave'          => '$(head -c 32 /dev/urandom | od -An -tx1 | tr -d ' \n')'/" \
    config/config.esempio.php > config/config.php
! grep -q DA_GENERARE config/config.php

php bin/console.php migra
php bin/importa-corpus.php
php bin/importa-stelle.php fonti
php bin/importa-luoghi.php fonti
php bin/importa-archivio.php | tail -5
php bin/console.php informativa --applica
