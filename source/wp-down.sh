#!/usr/bin/env bash
# Stop and remove the local containers, network and volume.
docker rm -f rl-wp rl-db >/dev/null 2>&1; docker network rm rl-net >/dev/null 2>&1; docker volume rm rl-wp >/dev/null 2>&1; echo stopped
