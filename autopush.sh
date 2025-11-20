#!/bin/bash

WATCH_DIR="."
BRANCH="master"

while true; do
    inotifywait -r -e modify,create,delete,move "$WATCH_DIR"
    echo "🔄 Changes detected. Committing & pushing..."
    
    git add -A
    git commit -m "Auto commit: $(date '+%Y-%m-%d %H:%M:%S')"
    git push origin $BRANCH

    echo "✔ Auto pushed to GitHub!"
done