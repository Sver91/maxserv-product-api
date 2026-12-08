#!/bin/bash

cat > /etc/profile.d/import-env.sh <<EOF
export DB_HOST="$DB_HOST"
export DB_USER="$DB_USER"
export DB_PASSWORD="$DB_PASSWORD"
export DB_DATABASE="$DB_DATABASE"
EOF

exec cron -f
