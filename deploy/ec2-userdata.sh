#!/bin/bash
# EC2 User Data Script for FastAPI Client Portal Deployment

# Update system
yum update -y

# Install Python 3.11+ and dependencies
yum install -y python3.11 python3.11-pip git nginx

# Install uv (modern Python package manager)
curl -LsSf https://astral.sh/uv/install.sh | sh
source $HOME/.cargo/env

# Create application directory
mkdir -p /opt/nexflo-portal
cd /opt/nexflo-portal

# Create nexflo user
useradd -r -s /bin/false nexflo
chown nexflo:nexflo /opt/nexflo-portal

# Create systemd service file
cat > /etc/systemd/system/nexflo-portal.service << 'EOF'
[Unit]
Description=Nexflo Client Portal FastAPI Application
After=network.target

[Service]
Type=exec
User=nexflo
Group=nexflo
WorkingDirectory=/opt/nexflo-portal
Environment=PATH=/opt/nexflo-portal/.venv/bin
ExecStart=/opt/nexflo-portal/.venv/bin/python app.py
ExecReload=/bin/kill -HUP $MAINPID
Restart=always
RestartSec=3

[Install]
WantedBy=multi-user.target
EOF

# Configure nginx reverse proxy
cat > /etc/nginx/conf.d/nexflo-portal.conf << 'EOF'
server {
    listen 80;
    server_name _;

    location / {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
EOF

# Remove default nginx config
rm -f /etc/nginx/conf.d/default.conf

# Enable and start services
systemctl enable nginx
systemctl enable nexflo-portal
systemctl start nginx

echo "EC2 instance setup complete. Upload application files to /opt/nexflo-portal/"
echo "Then run: systemctl start nexflo-portal"