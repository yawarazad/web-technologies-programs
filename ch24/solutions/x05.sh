#!/usr/bin/env bash
# Exercise 5: x05.sh URL    Tests a site after its publication.
set -u
url="${1:?Usage: x05.sh URL}"
faults=0

test_status() {                          # path, expected status
    status=$(curl -s -o /dev/null -m 10 -w '%{http_code}' "$url$1")
    if [ "$status" = "$2" ]; then
        echo "ok     $1 $status"
    else
        echo "FAULT  $1 $status, expected $2"
        faults=$((faults + 1))
    fi
}

test_status / 200
test_status /up 200
test_status /no-such-page 404
test_status /.env 403
test_status /students/1/registrations 302
exit "$((faults > 0))"
