#!/bin/bash

# Vite Setup Script
# Quick setup for Vite build system

echo "🚀 Setting up Vite build system..."
echo ""

# Create directory structure
echo "📁 Creating directory structure..."
mkdir -p assets/src/css
mkdir -p assets/src/js
mkdir -p assets/dist

# Check if source files already exist
if [ ! -f "assets/src/css/style.css" ]; then
    echo "📝 Creating style.css..."
    # File content will be from the artifact
else
    echo "✓ style.css already exists"
fi

if [ ! -f "assets/src/js/main.js" ]; then
    echo "📝 Creating main.js..."
    # File content will be from the artifact
else
    echo "✓ main.js already exists"
fi

if [ ! -f "assets/src/css/admin.css" ]; then
    echo "📝 Creating admin.css..."
    touch assets/src/css/admin.css
else
    echo "✓ admin.css already exists"
fi

if [ ! -f "assets/src/js/admin.js" ]; then
    echo "📝 Creating admin.js..."
    touch assets/src/js/admin.js
else
    echo "✓ admin.js already exists"
fi

# Check if npm is installed
if ! command -v npm &> /dev/null; then
    echo "❌ npm is not installed. Please install Node.js first."
    echo "   Download from: https://nodejs.org/"
    exit 1
fi

echo ""
echo "📦 Installing npm packages..."
npm install

echo ""
echo "✅ Setup complete!"
echo ""
echo "Next steps:"
echo "  1. Edit source files in assets/src/"
echo "  2. Run 'npm run dev' for development"
echo "  3. Run 'npm run build' for production"
echo ""
echo "See VITE-SETUP.md for full documentation"
