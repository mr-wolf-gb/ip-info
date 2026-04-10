# IP Info

A modern, bilingual (Arabic & French) web application designed for IT support teams. It allows users to easily find and communicate their IP address and other network details without needing to use the command line.

## Features
- **Bilingual Support**: Full interface in Arabic (RTL) and French (LTR).
- **IP Display**: Clearly shows the user's IP address.
- **Copy to Clipboard**: One-click button to copy the IP address.
- **Technical Details**: Shows Hostname and User Agent (Browser/OS) for IT troubleshooting.
- **No Internet Required**: Works entirely on your local network.
- **Modern Design**: Clean, responsive UI using Tailwind-inspired CSS.

## Deployment Options

### Option 1: Docker (Recommended)
If you have Docker and Docker Compose installed:
1. Copy the project folder to your server.
2. Run: `docker-compose up -d`
3. Access the app at `http://your-server-ip:8080`

### Option 2: Native Ubuntu (Nginx + PHP 8.3)
1. Install Nginx and PHP 8.3:
   ```bash
   sudo apt update
   sudo apt install nginx php8.3-fpm php8.3-common
   ```
2. Create the web directory:
   ```bash
   sudo mkdir -p /var/www/ip-info
   sudo cp -r public/ /var/www/ip-info/
   sudo chown -R www-data:www-data /var/www/ip-info
   ```
3. Configure Nginx:
   - Copy `nginx-site.conf` to `/etc/nginx/sites-available/ip-info`
   - Enable the site: `sudo ln -s /etc/nginx/sites-available/ip-info /etc/nginx/sites-enabled/`
   - Test and restart Nginx: `sudo nginx -t && sudo systemctl restart nginx`

## Customization
The main logic and UI are contained in `public/index.php`. You can easily modify the translations or styles there.
