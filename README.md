<h3>Menasa Smart Dashboard</h3>

<h3>How to setup ?</h3>
<pre>
# copy .env.example to .env
cp .env.example .env
# installing packages
composer install
npm istall
# generate security key , link storage file
php artisan key:generate
php artisan storage:link
# after connect your database via .env file 
php artisan migrate:fresh
php artisan db:seed
</pre>
<h3>Credentials</h3>
<pre>
login page : http://127.0.0.1:8000/login
email : a@a.com
password : a@a.com
</pre>