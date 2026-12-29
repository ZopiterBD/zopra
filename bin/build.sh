#!/bin/sh
# Makes the zip files in dist/: the theme and its two plugins, ready to upload in WordPress,
# and the demos, ready to unpack in public_html of zopiter.com.
set -e
cd "$(dirname "$0")/.."
mkdir -p dist
for name in zopra zopra-widgets zopra-demos; do
	rm -f "dist/$name.zip"
	zip -rqX "dist/$name.zip" "$name" -x '*/.*'
	echo "dist/$name.zip"
done

rm -rf dist/zopra-demos dist/demo-server.zip
cp -R demo-server dist/zopra-demos
(cd dist && zip -rqX demo-server.zip zopra-demos -x '*/.*')
rm -rf dist/zopra-demos
echo "dist/demo-server.zip"
