#!/bin/bash
# Back-compat shim. Real entry point is ./lab.sh
exec "$(dirname "$0")/lab.sh" start "$@"
