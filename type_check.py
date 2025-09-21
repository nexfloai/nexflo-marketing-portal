#!/usr/bin/env python3
"""
Type checking hook for Claude Code
Runs after Edit, MultiEdit, or Write operations to validate code quality
"""

import os
import sys
import subprocess
import json
from pathlib import Path


def run_command(cmd, cwd=None):
    """Run a command and return the result"""
    try:
        result = subprocess.run(
            cmd,
            shell=True,
            capture_output=True,
            text=True,
            cwd=cwd,
            timeout=30
        )
        return result.returncode == 0, result.stdout, result.stderr
    except subprocess.TimeoutExpired:
        return False, "", "Command timed out"
    except Exception as e:
        return False, "", str(e)


def check_python_files():
    """Check Python files with mypy if available"""
    python_files = list(Path('.').rglob('*.py'))
    if not python_files:
        return True, "No Python files found"

    # Check if mypy is available
    success, _, _ = run_command("which mypy")
    if success:
        success, stdout, stderr = run_command("mypy --ignore-missing-imports .")
        if not success:
            return False, f"Python type check failed:\n{stderr}\n{stdout}"
        return True, "Python type check passed"

    # Fallback to basic syntax check
    for py_file in python_files:
        success, _, stderr = run_command(f"python3 -m py_compile {py_file}")
        if not success:
            return False, f"Python syntax error in {py_file}:\n{stderr}"

    return True, "Python syntax check passed"


def check_typescript_files():
    """Check TypeScript files with tsc if available"""
    ts_files = list(Path('.').rglob('*.ts')) + list(Path('.').rglob('*.tsx'))
    if not ts_files:
        return True, "No TypeScript files found"

    # Check if TypeScript is available
    success, _, _ = run_command("which tsc")
    if success:
        # Check if tsconfig.json exists
        if Path('tsconfig.json').exists():
            success, stdout, stderr = run_command("tsc --noEmit")
            if not success:
                return False, f"TypeScript type check failed:\n{stderr}\n{stdout}"
            return True, "TypeScript type check passed"

    return True, "TypeScript compiler not available or no tsconfig.json"


def check_javascript_files():
    """Check JavaScript files with eslint if available"""
    js_files = list(Path('.').rglob('*.js')) + list(Path('.').rglob('*.jsx'))
    if not js_files:
        return True, "No JavaScript files found"

    # Check if eslint is available
    success, _, _ = run_command("which eslint")
    if success:
        success, stdout, stderr = run_command("eslint . --ext .js,.jsx")
        if not success:
            return False, f"JavaScript linting failed:\n{stdout}\n{stderr}"
        return True, "JavaScript linting passed"

    return True, "ESLint not available"


def main():
    """Main type checking function"""
    print("🔍 Running type checks...")

    checks = [
        ("Python", check_python_files),
        ("TypeScript", check_typescript_files),
        ("JavaScript", check_javascript_files),
    ]

    all_passed = True
    results = []

    for check_name, check_func in checks:
        try:
            success, message = check_func()
            results.append(f"{check_name}: {message}")
            if not success:
                all_passed = False
                print(f"❌ {check_name}: {message}")
            else:
                print(f"✅ {check_name}: {message}")
        except Exception as e:
            all_passed = False
            error_msg = f"Error during {check_name} check: {str(e)}"
            results.append(error_msg)
            print(f"❌ {error_msg}")

    # Write results to log file
    log_dir = Path('.claude/logs')
    log_dir.mkdir(parents=True, exist_ok=True)

    with open(log_dir / 'type_check.log', 'a') as f:
        f.write(f"\n--- Type Check Results ({os.popen('date').read().strip()}) ---\n")
        for result in results:
            f.write(f"{result}\n")
        f.write(f"Overall: {'PASSED' if all_passed else 'FAILED'}\n")

    if all_passed:
        print("🎉 All type checks passed!")
    else:
        print("⚠️  Some type checks failed. Check output above.")
        sys.exit(1)


if __name__ == "__main__":
    main()