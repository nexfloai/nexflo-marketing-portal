#!/usr/bin/env python3
"""
Upload marketing reports to S3 bucket
"""
import boto3
import os
from dotenv import load_dotenv
from pathlib import Path

# Load environment variables
load_dotenv()

# AWS Configuration
AWS_ACCESS_KEY_ID = os.getenv("AWS_ACCESS_KEY_ID")
AWS_SECRET_ACCESS_KEY = os.getenv("AWS_SECRET_ACCESS_KEY")
AWS_REGION = os.getenv("AWS_REGION", "us-east-1")
S3_BUCKET_NAME = os.getenv("AWS_S3_BUCKET")

def upload_marketing_reports():
    """Upload all marketing reports to S3"""
    # Initialize S3 client
    s3_client = boto3.client(
        's3',
        aws_access_key_id=AWS_ACCESS_KEY_ID,
        aws_secret_access_key=AWS_SECRET_ACCESS_KEY,
        region_name=AWS_REGION
    )

    # Marketing report keywords
    keywords = ['marketing', 'phase', 'seo', 'ppc', 'strategy', 'renovate']

    # Find all .md files
    md_files = list(Path('.').glob('*.md'))

    # Filter marketing reports
    marketing_reports = [f for f in md_files if any(keyword in f.name.lower() for keyword in keywords)]

    print(f"Found {len(marketing_reports)} marketing reports to upload:")

    for report_file in marketing_reports:
        if report_file.name in ["README.md", "CLAUDE.md"]:
            continue

        s3_key = f".mdfiles/{report_file.name}"

        try:
            print(f"  Uploading {report_file.name}...")
            s3_client.upload_file(
                str(report_file),
                S3_BUCKET_NAME,
                s3_key,
                ExtraArgs={'ContentType': 'text/markdown'}
            )
            print(f"  ✅ Successfully uploaded {report_file.name}")
        except Exception as e:
            print(f"  ❌ Failed to upload {report_file.name}: {e}")

    print(f"\nUpload complete! Files are now available at s3://{S3_BUCKET_NAME}/.mdfiles/")

if __name__ == "__main__":
    if not all([AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, S3_BUCKET_NAME]):
        print("❌ Missing AWS credentials in .env file")
        exit(1)

    upload_marketing_reports()