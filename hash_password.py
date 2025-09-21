from passlib.context import CryptContext

pwd_context = CryptContext(schemes=["bcrypt"], deprecated="auto")

# Generate hash for "password"
hashed = pwd_context.hash("password")
print(f"Hashed password: {hashed}")

# Test verification
test = pwd_context.verify("password", hashed)
print(f"Verification test: {test}")