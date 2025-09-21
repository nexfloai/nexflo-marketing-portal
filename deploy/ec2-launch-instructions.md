# EC2 Deployment Instructions

## Step 1: Launch EC2 Instance via AWS Console

Since the `anthropic` IAM user lacks EC2 permissions, you'll need to launch the instance manually through the AWS Console.

### Instance Configuration:
- **AMI**: Amazon Linux 2023 (recommended)
- **Instance Type**: t3.small or t3.medium (depending on expected load)
- **Key Pair**: Create or select existing SSH key pair
- **Security Group**: Configure ports 22 (SSH) and 80 (HTTP)
- **Storage**: 20GB GP3 (sufficient for application and logs)

### Security Group Rules:
```
Type        Protocol    Port Range    Source          Description
SSH         TCP         22           Your IP         SSH access
HTTP        TCP         80           0.0.0.0/0       Web access
Custom TCP  TCP         8000         0.0.0.0/0       FastAPI direct access (optional)
```

### User Data Script:
In the "Advanced Details" section, paste the contents of `deploy/ec2-userdata.sh` into the User Data field. This will automatically:
- Install Python 3.11, nginx, and dependencies
- Create the nexflo user and systemd service
- Configure nginx reverse proxy
- Set up the application directory structure

## Step 2: Deploy Application

Once the EC2 instance is running and you have the public IP:

```bash
# Make deployment script executable
chmod +x deploy/deploy.sh

# Deploy to EC2 (replace with your actual IP)
./deploy/deploy.sh 3.84.123.45
```

This script will:
1. Package the application files
2. Upload to EC2 via SCP
3. Install dependencies using uv
4. Start the systemd service
5. Configure nginx reverse proxy

## Step 3: Verify Deployment

1. **Check application status:**
   ```bash
   ssh ec2-user@YOUR-EC2-IP
   sudo systemctl status nexflo-portal
   sudo systemctl status nginx
   ```

2. **View logs:**
   ```bash
   sudo journalctl -u nexflo-portal -f
   sudo tail -f /var/log/nginx/access.log
   ```

3. **Test endpoints:**
   ```bash
   curl http://YOUR-EC2-IP/api/reports
   # Should return 401 Unauthorized (expected without auth)
   ```

## Step 4: Manual S3 Upload (Until Permissions Fixed)

Since S3 CLI access is blocked, manually upload marketing files:

1. Go to AWS S3 Console
2. Navigate to `nexflobucket`
3. Create folder `.mdfiles`
4. Upload all marketing .md files to `.mdfiles/` folder
5. Set public read permissions if needed

Files to upload:
- Marketing_Department_Structure.md
- Phase1_*.md (all Phase 1 files)
- Phase2_*.md (all Phase 2 files)
- Simple_Renovate_GTM_Strategy.md

## Step 5: DNS & SSL (Optional)

### Option A: Route 53 + Certificate Manager
1. Register domain in Route 53
2. Request SSL certificate in Certificate Manager
3. Update nginx config for HTTPS
4. Create Application Load Balancer for SSL termination

### Option B: Cloudflare
1. Point domain to EC2 public IP
2. Enable Cloudflare proxy for free SSL
3. Configure nginx for HTTP (Cloudflare handles HTTPS)

## Step 6: Production Hardening

1. **Environment Variables:**
   - Generate strong SECRET_KEY for production
   - Restrict DEBUG mode
   - Configure proper logging levels

2. **Security:**
   - Restrict security group to specific IPs if possible
   - Set up AWS WAF for DDoS protection
   - Enable VPC Flow Logs

3. **Monitoring:**
   - Set up CloudWatch metrics
   - Configure log aggregation
   - Set up health check alerts

4. **Backup:**
   - Schedule EBS snapshots
   - Set up S3 bucket versioning
   - Document recovery procedures

## Troubleshooting

### Service won't start:
```bash
sudo journalctl -u nexflo-portal
sudo systemctl restart nexflo-portal
```

### Nginx issues:
```bash
sudo nginx -t  # Test configuration
sudo systemctl restart nginx
```

### Python dependencies:
```bash
cd /opt/nexflo-portal
sudo -u nexflo /home/ec2-user/.cargo/bin/uv sync
```

### Check application directly:
```bash
curl http://localhost:8000/api/reports
```