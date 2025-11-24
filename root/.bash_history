ls
ls
ls
cd /
ls
cd etc/
ls
sudo service --status-all
apt install apache2 php7.3
free
df -h
cat /root/.ssh/authorized_keys
apt install -y apt-transport-https lsb-release ca-certificates wget
wget -O /etc/apt/trusted.gpg.d/php.gpg https://packages.sury.org/php/apt.gpg
echo "deb https://packages.sury.org/php/ $(lsb_release -sc) main" | sudo tee /etc/apt/sources.list.d/php.list
$(lsb_release -sc)
apt update
apt search
apt search php7.3
apt search php7.3 | grep postgre
apt search php7.3 | grep pq
apt install php7.3
apt install php7.3 php7.3-zip php7.3-xml php7.3-pq php7.3-gd php7.3-decimal php7.3-pqsql
apt install php7.3 php7.3-zip php7.3-xml php7.3-pq php7.3-gd php7.3-decima php7.3-pgsql
apt install php7.3 php7.3-zip php7.3-xml php7.3-pq php7.3-gd php7.3-decimal php7.3-pgsql
ps -ylC apache2 --sort:rss
free
echo $((6000/30))
apache2ctl -M | grep ssl
cd /etc/apache2/
ls
cd conf-available/
ls
host
hosts
uname -a
ip route
cat /etc/hosts
cat /etc/hostname 
tail /etc/resolv.conf
ls ../mods-enabled/
a2enmod rewrite setenvif headers mime autoindex deflate filter expires include socache_shmcb ssl
systemctl restart apache2
service --status-all
ls ../mods-enabled/
apt search postgre
apt install postgre-all
apt install postgresql-all
apt install postgresql
cd /etc/php/
ls
cd 7.3/
ls
cd mods-available/
ls
cat pgsql.ini 
psql 
sudo -i -u postgres
psql -U nsdadb
psql  -h srv620276 -U nsdadb
service postgresql start
psql  -h srv620276 -U nsdadb
psql  -U nsdadb
cd /etc
cd postgresql
ls
cd 15/
ls
cd main/
ls
cat pg_hba.conf
vi
vi pg_hba.conf 
service postgresql restart
psql  -h srv620276 -U nsdadb
psql -U nsdadb
psql db_sda
psql db_sda -u nsdadb
psql db_sda -U nsdadb
psql db_sda -h srv620276 -U nsdadb
psql db_sda -h 127.0.0.1 -U nsdadb
psql db_sda -h 127.0.0.1 -U nsdadb
ls
cat pg_hba.conf 
apache2ctl -M | grep ssl
service apache2 restart
ps -ef
blkid 
df -h
vipw
ps -ef
killall vigr
ps -ef
killall nano
ps -ef
apt install openssh-sftp-server
useradd --help
groupadd --help
groupadd lh
useradd -D
vigr
useradd -D lh
useradd -g lh -s /usr/bin/bash -m lh
groups
groupadd --help
cat /etc/group
usermod -G disk, lh
vigr
vipw
vigr
vipw
vigr
vigr -s
passwd lh
su lh
passwd --help
passwd lh
cd /etc/php/7.3/
ls
cd ../../apache2/
ls
cd sites-available/
ls
cat 000-default.conf 
ls
cat default-ssl.conf 
cat default-ssl.conf 
ls
ls
cat 000-default.conf
ls
ls ../mods-enabled/
ls ../conf-enabled/
ls
cd ../sites-available/
ls
vi default-ssl.conf
a2enconf ssl-params
a2ensite default-ssl
systemctl reload apache2
apache --version
apache2 --version
apache2 --help
apachectl --help
apachectl --version
cat default-ssl.conf 
e /etc/apache2/sites-available/
cd /etc/apache2/sites-available/
ls
cat 000-default.conf 
ls
cd ../sites-available/
ls
vi 001-luk-dsda.conf
ls
cat 001-luk-dsda.conf 
a2ensite 001-luk-dsda
systemctl reload apache2
ls -dl /home
ls -dl /home/lh
ls -dl /home/lh/php
ls -dl /home/lh/php/sda
ls -dl /home/lh/php/sda/www
cat 001-luk-dsda.conf 
vi 001-luk-dsda.conf 
systemctl reload apache2
ls
a2dissite 001-luk-dsda
systemctl reload apache2
cd /etc/apache2/sites-available/
ls
cat 001-luk-dsda.conf 
vi 001-luk-dsda.conf 
a2ensite 001-luk-dsda.conf 
systemctl stop apache2
cat /var/log/apache2/error.log 
rm /var/log/apache2/*.log
systemctl start apache2
cat /var/log/apache2/error.log 
cat /var/log/apache2/error.log 
cat /var/log/apache2/access.log 
cat /var/log/apache2/other_vhosts_access.log 
a2ensite 001-luk-dsda.conf 
vi 001-luk-dsda.conf 
systemctl reload apache2
vi 001-luk-dsda.conf 
systemctl reload apache2
vi 001-luk-dsda.conf 
systemctl reload apache2
ls
cat default-ssl.conf 
vi 001-luk-dsda.conf 
systemctl reload apache2
cat 001-luk-dsda.conf 
cat 000-default.conf 
ls
cat default-ssl.conf 
ls
cp 001-luk-dsda.conf{,--old}
cat default-ssl.conf > 001-luk-dsda.conf
cat 001-luk-dsda.conf--old 
cat 001-luk-dsda.conf--old >> 001-luk-dsda.conf
vi 001-luk-dsda.conf
vi 001-luk-dsda.conf
systemctl reload apache2
a2ensite 001-luk-dsda.conf
vi 001-luk-dsda.conf
systemctl reload apache2
cat 001-luk-dsda.conf
vi 001-luk-dsda.conf
systemctl reload apache2
service postgresql restart
cd /var/log/apache2
ls
cat error.log
ls
cat error.log
cat error.log.1
cat error.log.2
ls
rm *.log
ls
cat error.log.1
cat error.log.1
cat error.log.
cat error.log.1
ls
cat access.log.1 
service apache2 stop
del *
rm *
ls
service apache2 start
ls
cat error.log 
cat error.log 
apt install rsync
apt intall aria2
apt install aria2
cd /etc/apache2/sites-available/
ls
cat 001-luk-dsda.conf
vi 001-luk-dsda.conf
vi 001-luk-dsda.conf
/etc/init.d/apache2 restart
head 001-luk-dsda.conf
vi 001-luk-dsda.conf
/etc/init.d/apache2 restart
cd /var/lib
ls
cd ../
ls
cd lib/
ls
cd apache2/
ls
cd /var
ls
cd log/
ls
cd apache2/
ls
cat error.log
service apache2 restart
cat error.log
cat error.log
cat error.log
cat error.log
service apache2 restart
cat error.log
cd /var/log/apache2/
ls
cat error.log
cd /var/log/apache2/
cat error.log
cat error.log
cat error.log
cat error.log
cat error.log
ls
cat access.log
ls
cat other_vhosts_access.log
cat error.log.1
cat error.log.10
cat error.log
cat error.log
ll
ls
