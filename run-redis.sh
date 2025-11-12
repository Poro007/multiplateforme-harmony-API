#!/usr/bin/env bash
while true; do
 sleep 30
 docker compose restart bridge
 echo "restart bridge"
done
