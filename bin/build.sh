#!/bin/sh
# Makes dist/zopra.zip, ready for Appearance > Themes > Upload Theme.
set -e
cd "$(dirname "$0")/.."
mkdir -p dist
rm -f dist/zopra.zip
zip -rqX dist/zopra.zip zopra -x '*/.*'
echo "dist/zopra.zip"
