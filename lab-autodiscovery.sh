#!/bin/bash
# Автообнаружение новых хостов лаборатории для Observium.
# 1) ping-свип подсетей; 2) проверка SNMP (v2c/public);
# 3) добавление в Observium, если адрес ещё не мониторится.
set -u
NETS="192.168.1.0/24"
MYSQL="mysql -h db -uobservium -p3e37449ae5bfc7a7a8706b6e observium -N -B"

ALIVE=$(mktemp)
for net in $NETS; do
  fping -a -q -g "$net" 2>/dev/null
done | sort -u > "$ALIVE"

while read -r ip; do
  [ -z "$ip" ] && continue
  known=$($MYSQL -e "SELECT COUNT(*) FROM ipv4_addresses WHERE ipv4_address='${ip}';" 2>/dev/null)
  [ "$known" != "0" ] && continue
  if snmpget -v2c -c public -t 2 -r 1 -Ovq "$ip" sysObjectID.0 >/dev/null 2>&1; then
    echo "[$(date '+%F %T')] найдено новое SNMP-устройство: $ip"
    if php /opt/observium/add_device.php "$ip" public v2c >/dev/null 2>&1; then
      echo "[$(date '+%F %T')] $ip добавлен в Observium"
    else
      echo "[$(date '+%F %T')] $ip: ошибка добавления"
    fi
  fi
done < "$ALIVE"
rm -f "$ALIVE"
