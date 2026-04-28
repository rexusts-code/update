IP="192.168.88.250"
PORT_BACKEND="8000"
PORT_FRONTEND="5173"
cleanup() {
    echo -e "\nStopping services..."
    kill $(jobs -p) > /dev/null 2>&1
    exit
}
trap cleanup SIGINT SIGTERM
clear
# Reset data defender saat restart
rm -rf storage/framework/shield/*
echo "link backend  : http://$IP:$PORT_BACKEND"
echo "link frontend : http://$IP:$PORT_FRONTEND"
php artisan serve --host=$IP --port=$PORT_BACKEND > /dev/null 2>&1 &
npm run dev > /dev/null 2>&1 &
wait
