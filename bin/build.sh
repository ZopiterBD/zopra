#!/bin/sh
# Makes the zip files in dist/: the theme and its two plugins, ready to upload in WordPress.
set -e
cd "$(dirname "$0")/.."
mkdir -p dist
for name in zopra zopra-widgets zopra-demos; do
	rm -f "dist/$name.zip"
	zip -rqX "dist/$name.zip" "$name" -x '*/.*'
	echo "dist/$name.zip"
done
