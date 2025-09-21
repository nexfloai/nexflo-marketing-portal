# Client Report Portal

A modern, secure web portal that allows clients to access and download marketing reports through a user-friendly interface.

## 🚀 Features

- **Secure Authentication**: JWT-based login system with bcrypt password hashing
- **Modern UI**: Responsive design with Tailwind CSS and Vue.js
- **Report Management**: Browse, search, and filter marketing reports by category
- **Real-time Access**: Live report metadata including file sizes and last modified dates
- **Download Functionality**: Direct download of reports in markdown format
- **Category Organization**: Reports automatically categorized (Strategy, SEO, PPC, etc.)
- **User Profiles**: Different access levels for different client types

## 🛠️ Quick Start

1. **Install Dependencies**:
   ```bash
   uv sync
   ```

2. **Start the Server**:
   ```bash
   python app.py
   ```

3. **Access the Portal**:
   Open http://localhost:8000 in your browser

## 🔐 Demo Login

- **Username**: `demo_client`
- **Password**: `password`

## 📊 Available Reports

The portal automatically discovers and serves all marketing reports in your directory:

- Simple_Renovate_GTM_Strategy.md
- Marketing_Department_Structure.md
- Phase1_SEO_Strategy.md
- Phase1_PPC_Campaign_Strategy.md
- Phase1_Website_Optimization.md
- Phase1_Digital_Marketing_Assets.md
- Phase1_Implementation_Summary.md
- Phase2_Content_Marketing_Strategy.md
- Phase2_Social_Media_Community_Strategy.md
- Phase2_Influencer_Partnership_Program.md
- Phase2_Implementation_Guide.md

## 🔧 Configuration

### Adding New Clients

Edit the `clients_db` dictionary in `app.py`:

```python
clients_db = {
    "new_client": {
        "username": "new_client",
        "hashed_password": "$2b$12$...",  # Use get_password_hash("password")
        "is_active": True,
        "access_level": "full"  # or "basic"
    }
}
```

### Environment Variables

Configure in `.env` file:
- `SECRET_KEY`: JWT signing key (change in production!)
- `ACCESS_TOKEN_EXPIRE_MINUTES`: Token expiration time
- `DEBUG`: Development mode

## 🚀 Production Deployment

1. **Update Security**:
   - Change `SECRET_KEY` in `.env`
   - Use a real database instead of `clients_db`
   - Enable HTTPS
   - Configure proper CORS settings

2. **Deploy Options**:
   - **Docker**: Create Dockerfile for containerized deployment
   - **Cloud Platforms**: Deploy to AWS, Google Cloud, or Azure
   - **VPS**: Use nginx + gunicorn for production serving

3. **Database Migration**:
   Replace the in-memory `clients_db` with PostgreSQL/MySQL:
   ```python
   # Example with SQLAlchemy
   from sqlalchemy import create_engine
   from sqlalchemy.orm import sessionmaker
   ```

## 🔒 Security Features

- JWT tokens with configurable expiration
- Bcrypt password hashing
- File path validation to prevent directory traversal
- CORS protection
- Input sanitization
- Secure headers

## 📱 API Endpoints

- `POST /api/login`: Authenticate and get access token
- `GET /api/reports`: List all available reports
- `GET /api/reports/{filename}`: Get specific report content
- `GET /api/user/profile`: Get current user information

## 🎨 Customization

The portal uses:
- **Tailwind CSS**: For responsive styling
- **Vue.js 3**: For reactive frontend
- **Font Awesome**: For icons
- **FastAPI**: For backend API

Customize the UI by editing `templates/dashboard.html` and updating the Tailwind classes.

## 📈 Monitoring

Add monitoring with:
- Request logging
- Error tracking (Sentry)
- Performance monitoring
- Usage analytics

## 🤝 Support

For issues or feature requests, contact your development team.