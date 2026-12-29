#!/bin/sh
# Makes dist/zopra-companion.zip, ready for Plugins > Add New Plugin > Upload Plugin.
set -e
cd "$(dirname "$0")/.."
mkdir -p dist
rm -f dist/zopra-companion.zip
zip -rqX dist/zopra-companion.zip zopra-companion -x '*/.*'
echo "dist/zopra-companion.zip"
