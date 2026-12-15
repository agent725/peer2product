#!/bin/sh
echo "This script installs the dependencies to be able to run Peer2Product."
echo ""
echo " [.] Installing dependencies..."
sudo apt install php libapache2-mod-php
echo " [.] Configuring Apache2..."
sudo a2enmod rewrite
sudo service apache2 restart
echo ""
echo " [i] Add the following to any .conf file for hosting, then reload apache2:"
echo "      <Directory /var/www/html>"
echo "        AllowOverride All"
echo "      </Directory>"
echo ""
echo "All done! Have fun!"
