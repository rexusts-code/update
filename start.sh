#!/bin/bash

# Fungsi untuk mematikan semua proses saat script dihentikan (Ctrl+C)
cleanup() {
    echo ""
    echo "Stopping servers..."
    kill $(jobs -p)
    exit
}

trap cleanup SIGINT

echo "🚀 Starting INVENTORY ERP System..."

# Menjalankan PHP Artisan Serve di background
php artisan serve &

# Menjalankan NPM Run Dev di background
npm run dev &

echo "✨ System is running!"
echo "🔗 App: http://127.0.0.1:8000"
echo "Press Ctrl+C to stop both servers."

# Menunggu proses background tetap berjalan
wait
