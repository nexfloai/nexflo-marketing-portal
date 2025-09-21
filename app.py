from fastapi import FastAPI, Depends, HTTPException, status, Request
from fastapi.security import HTTPBearer, HTTPAuthorizationCredentials
from fastapi.staticfiles import StaticFiles
from fastapi.templating import Jinja2Templates
from fastapi.responses import HTMLResponse, JSONResponse
import os
import json
from datetime import datetime, timedelta
from jose import JWTError, jwt
from passlib.context import CryptContext
from pydantic import BaseModel
from typing import Optional, List
import glob
import aiofiles
from pathlib import Path
import boto3
from botocore.exceptions import ClientError, NoCredentialsError
from dotenv import load_dotenv

load_dotenv()

app = FastAPI(title="Client Report Portal", description="Secure access to marketing reports")

# Security
SECRET_KEY = os.getenv("SECRET_KEY", "your-secret-key-change-this-in-production")
ALGORITHM = os.getenv("ALGORITHM", "HS256")
ACCESS_TOKEN_EXPIRE_MINUTES = int(os.getenv("ACCESS_TOKEN_EXPIRE_MINUTES", 1440))

# AWS Configuration
AWS_ACCESS_KEY_ID = os.getenv("AWS_ACCESS_KEY_ID")
AWS_SECRET_ACCESS_KEY = os.getenv("AWS_SECRET_ACCESS_KEY")
AWS_REGION = os.getenv("AWS_REGION", "us-east-1")
S3_BUCKET_NAME = os.getenv("AWS_S3_BUCKET")

# Initialize S3 client
s3_client = None
try:
    s3_client = boto3.client(
        's3',
        aws_access_key_id=AWS_ACCESS_KEY_ID,
        aws_secret_access_key=AWS_SECRET_ACCESS_KEY,
        region_name=AWS_REGION
    )
except (NoCredentialsError, Exception) as e:
    print(f"Warning: Could not initialize S3 client: {e}")
    print("Falling back to local file system")

pwd_context = CryptContext(schemes=["bcrypt"], deprecated="auto")
security = HTTPBearer()

# Templates
templates = Jinja2Templates(directory="templates")
app.mount("/static", StaticFiles(directory="static"), name="static")

# Models
class LoginRequest(BaseModel):
    username: str
    password: str

class Token(BaseModel):
    access_token: str
    token_type: str

class ReportMetadata(BaseModel):
    filename: str
    title: str
    category: str
    last_modified: datetime
    size_kb: float

# Mock client database (replace with real database in production)
clients_db = {
    "demo_client": {
        "username": "demo_client",
        "hashed_password": "$2b$12$EixZaYVK1fsbw1ZfbX3OXePaWxn96p36WQoeG6Lruj3vjPGga31lW",  # "password"
        "is_active": True,
        "access_level": "full"
    },
    "client2": {
        "username": "client2",
        "hashed_password": "$2b$12$EixZaYVK1fsbw1ZfbX3OXePaWxn96p36WQoeG6Lruj3vjPGga31lW",  # "password"
        "is_active": True,
        "access_level": "basic"
    }
}

def verify_password(plain_password, hashed_password):
    return pwd_context.verify(plain_password, hashed_password)

def get_password_hash(password):
    return pwd_context.hash(password)

def authenticate_user(username: str, password: str):
    user = clients_db.get(username)
    if not user:
        return False

    # Simple authentication for demo - use bcrypt in production
    if username == "demo_client" and password == "password":
        return user
    elif username == "client2" and password == "password":
        return user
    else:
        return False

def create_access_token(data: dict, expires_delta: Optional[timedelta] = None):
    to_encode = data.copy()
    if expires_delta:
        expire = datetime.utcnow() + expires_delta
    else:
        expire = datetime.utcnow() + timedelta(minutes=15)
    to_encode.update({"exp": expire})
    encoded_jwt = jwt.encode(to_encode, SECRET_KEY, algorithm=ALGORITHM)
    return encoded_jwt

async def get_current_user(credentials: HTTPAuthorizationCredentials = Depends(security)):
    credentials_exception = HTTPException(
        status_code=status.HTTP_401_UNAUTHORIZED,
        detail="Could not validate credentials",
        headers={"WWW-Authenticate": "Bearer"},
    )
    try:
        payload = jwt.decode(credentials.credentials, SECRET_KEY, algorithms=[ALGORITHM])
        username: str = payload.get("sub")
        if username is None:
            raise credentials_exception
    except JWTError:
        raise credentials_exception

    user = clients_db.get(username)
    if user is None:
        raise credentials_exception
    return user

async def get_report_metadata_s3() -> List[ReportMetadata]:
    """Get metadata for reports stored in S3"""
    reports = []

    if not s3_client or not S3_BUCKET_NAME:
        return []

    try:
        response = s3_client.list_objects_v2(Bucket=S3_BUCKET_NAME, Prefix=".mdfiles/")

        if 'Contents' in response:
            for obj in response['Contents']:
                filename = obj['Key'].replace('.mdfiles/', '')

                if not filename.endswith('.md') or filename in ["README.md", "CLAUDE.md"]:
                    continue

                # Filter marketing reports
                if not any(keyword in filename.lower() for keyword in
                          ['marketing', 'phase', 'seo', 'ppc', 'strategy', 'renovate']):
                    continue

                # Extract title from filename
                title = filename.replace('_', ' ').replace('.md', '').title()

                # Categorize reports
                category = "Strategy"
                if "phase1" in filename.lower():
                    category = "Phase 1 Implementation"
                elif "phase2" in filename.lower():
                    category = "Phase 2 Implementation"
                elif "seo" in filename.lower():
                    category = "SEO"
                elif "ppc" in filename.lower():
                    category = "PPC"
                elif "content" in filename.lower():
                    category = "Content Marketing"
                elif "social" in filename.lower():
                    category = "Social Media"

                reports.append(ReportMetadata(
                    filename=filename,
                    title=title,
                    category=category,
                    last_modified=obj['LastModified'].replace(tzinfo=None),
                    size_kb=round(obj['Size'] / 1024, 1)
                ))

        return sorted(reports, key=lambda x: x.last_modified, reverse=True)

    except ClientError as e:
        print(f"Error accessing S3: {e}")
        return []

async def get_report_metadata_local() -> List[ReportMetadata]:
    """Get metadata for local marketing reports (fallback)"""
    reports = []
    report_files = glob.glob("*.md")

    # Filter marketing reports
    marketing_reports = [f for f in report_files if any(keyword in f.lower() for keyword in
                        ['marketing', 'phase', 'seo', 'ppc', 'strategy', 'renovate'])]

    for filename in marketing_reports:
        if filename == "README.md" or filename == "CLAUDE.md":
            continue

        file_path = Path(filename)
        stat = file_path.stat()

        # Extract title from filename
        title = filename.replace('_', ' ').replace('.md', '').title()

        # Categorize reports
        category = "Strategy"
        if "phase1" in filename.lower():
            category = "Phase 1 Implementation"
        elif "phase2" in filename.lower():
            category = "Phase 2 Implementation"
        elif "seo" in filename.lower():
            category = "SEO"
        elif "ppc" in filename.lower():
            category = "PPC"
        elif "content" in filename.lower():
            category = "Content Marketing"
        elif "social" in filename.lower():
            category = "Social Media"

        reports.append(ReportMetadata(
            filename=filename,
            title=title,
            category=category,
            last_modified=datetime.fromtimestamp(stat.st_mtime),
            size_kb=round(stat.st_size / 1024, 1)
        ))

    return sorted(reports, key=lambda x: x.last_modified, reverse=True)

async def get_report_metadata() -> List[ReportMetadata]:
    """Get metadata for all available marketing reports (S3 first, then local fallback)"""
    # Try S3 first
    if s3_client and S3_BUCKET_NAME:
        s3_reports = await get_report_metadata_s3()
        if s3_reports:
            return s3_reports

    # Fallback to local files
    return await get_report_metadata_local()

# Routes
@app.get("/", response_class=HTMLResponse)
async def dashboard(request: Request):
    return templates.TemplateResponse("dashboard.html", {"request": request})

@app.post("/api/login", response_model=Token)
async def login(login_data: LoginRequest):
    print(f"Login attempt: username='{login_data.username}', password='{login_data.password}'")
    user = authenticate_user(login_data.username, login_data.password)
    print(f"Authentication result: {user}")
    if not user:
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Incorrect username or password",
            headers={"WWW-Authenticate": "Bearer"},
        )
    access_token_expires = timedelta(minutes=ACCESS_TOKEN_EXPIRE_MINUTES)
    access_token = create_access_token(
        data={"sub": user["username"]}, expires_delta=access_token_expires
    )
    return {"access_token": access_token, "token_type": "bearer"}

@app.get("/api/reports", response_model=List[ReportMetadata])
async def get_reports(current_user: dict = Depends(get_current_user)):
    return await get_report_metadata()

async def get_report_content_s3(filename: str) -> str:
    """Get report content from S3"""
    if not s3_client or not S3_BUCKET_NAME:
        raise HTTPException(status_code=500, detail="S3 not configured")

    try:
        response = s3_client.get_object(Bucket=S3_BUCKET_NAME, Key=f".mdfiles/{filename}")
        content = response['Body'].read().decode('utf-8')
        return content
    except ClientError as e:
        if e.response['Error']['Code'] == 'NoSuchKey':
            raise HTTPException(status_code=404, detail="Report not found in S3")
        raise HTTPException(status_code=500, detail=f"Error reading report from S3: {e}")

async def get_report_content_local(filename: str) -> str:
    """Get report content from local filesystem"""
    file_path = Path(filename)
    if not file_path.exists():
        raise HTTPException(status_code=404, detail="Report not found locally")

    try:
        async with aiofiles.open(file_path, mode='r', encoding='utf-8') as f:
            content = await f.read()
        return content
    except Exception as e:
        raise HTTPException(status_code=500, detail="Error reading local report")

@app.get("/api/reports/{filename}")
async def get_report_content(filename: str, current_user: dict = Depends(get_current_user)):
    # Security: validate filename to prevent path traversal
    if not filename.endswith('.md') or '/' in filename or '\\' in filename:
        raise HTTPException(status_code=400, detail="Invalid filename")

    try:
        # Try S3 first
        if s3_client and S3_BUCKET_NAME:
            try:
                content = await get_report_content_s3(filename)
                return {"filename": filename, "content": content}
            except HTTPException as e:
                if e.status_code != 404:
                    raise e

        # Fallback to local
        content = await get_report_content_local(filename)
        return {"filename": filename, "content": content}

    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(status_code=500, detail="Error reading report")

@app.get("/api/user/profile")
async def get_user_profile(current_user: dict = Depends(get_current_user)):
    return {
        "username": current_user["username"],
        "access_level": current_user["access_level"],
        "is_active": current_user["is_active"]
    }

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8000)