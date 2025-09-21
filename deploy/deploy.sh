#!/bin/bash
# Deployment script for Nexflo Client Portal

set -e

echo "🚀 Starting Nexflo Client Portal Deployment..."

# Configuration
EC2_USER="ec2-user"
EC2_HOST="${1:-your-ec2-public-ip}"
APP_DIR="/opt/nexflo-portal"
LOCAL_DIR="$(dirname $(dirname $(realpath $0)))"

if [ "$EC2_HOST" = "your-ec2-public-ip" ]; then
    echo "❌ Please provide EC2 public IP as argument:"
    echo "   ./deploy/deploy.sh 3.84.123.45"
    exit 1
fi

echo "📦 Creating deployment package..."
cd "$LOCAL_DIR"

# Create deployment tarball (exclude unnecessary files)
tar -czf nexflo-portal.tar.gz \
    --exclude='.git' \
    --exclude='__pycache__' \
    --exclude='.venv' \
    --exclude='node_modules' \
    --exclude='*.pyc' \
    --exclude='.DS_Store' \
    --exclude='logs' \
    app.py \
    pyproject.toml \
    uv.lock \
    .env \
    hash_password.py \
    type_check.py \
    upload_reports.py \
    *.md

echo "📤 Uploading files to EC2..."
scp nexflo-portal.tar.gz ec2-user@${EC2_HOST}:/tmp/

echo "⚙️  Installing application on EC2..."
ssh ec2-user@${EC2_HOST} << 'EOF'
    # Switch to root for system operations
    sudo su - << 'EOFROOT'
        cd /opt/nexflo-portal

        # Extract application files
        tar -xzf /tmp/nexflo-portal.tar.gz
        chown -R nexflo:nexflo /opt/nexflo-portal

        # Install Python dependencies using uv
        sudo -u nexflo bash << 'EOFNEXFLO'
            cd /opt/nexflo-portal
            /home/ec2-user/.cargo/bin/uv sync
EOFNEXFLO

        # Start the service
        systemctl start nexflo-portal
        systemctl status nexflo-portal

        # Check nginx status
        systemctl status nginx

        echo "✅ Deployment complete!"
        echo "🌐 Application should be available at: http://${EC2_HOST}"
EOFROOT
EOF

# Cleanup
rm nexflo-portal.tar.gz

echo ""
echo "✅ Deployment successful!"
echo "🌐 Access your application at: http://${EC2_HOST}"
echo "🔑 Login with: demo_client / password"
echo ""
echo "📋 Post-deployment checklist:"
echo "   - Upload marketing files to S3 manually via AWS Console"
echo "   - Configure HTTPS with SSL certificate"
echo "   - Set up monitoring and logging"
echo "   - Configure backup strategies"