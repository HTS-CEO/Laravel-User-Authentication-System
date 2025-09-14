#!/bin/bash

echo "🚀 Laravel User Authentication System Setup"
echo "=========================================="

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 8.1 or higher."
    exit 1
fi

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer."
    exit 1
fi

echo "✅ PHP and Composer are installed"

# Install dependencies
echo "📦 Installing PHP dependencies..."
composer install

# Copy environment file
if [ ! -f .env ]; then
    echo "📝 Creating .env file..."
    cp env.example .env
    echo "✅ .env file created. Please configure your database and mail settings."
else
    echo "✅ .env file already exists"
fi

# Generate application key
echo "🔑 Generating application key..."
php artisan key:generate

# Create storage directories
echo "📁 Creating storage directories..."
mkdir -p storage/app/public
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs

# Set permissions
echo "🔒 Setting permissions..."
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Run migrations
echo "🗄️  Running database migrations..."
php artisan migrate

echo ""
echo "🎉 Setup complete!"
echo ""
echo "Next steps:"
echo "1. Configure your .env file with database and mail settings"
echo "2. Set up social login credentials (Google, Facebook, GitHub)"
echo "3. Run 'php artisan serve' to start the development server"
echo "4. Visit http://localhost:8000 to see your application"
echo ""
echo "For detailed setup instructions, see README.md"
