************************
Theme colors
************************
Main - #3C787E
Main-lite - #ecf2f2
Main-dark - #326569
************************




php artisan queue:table

php artisan migrate --seed
Later
php artisan migrate:refresh --seed

***************************
php artisan make:model TicketUrgency -cms

************************

How to restart queue
php artisan queue:restart

php artisan queue:work --queue=high,default


tail -f 10 storage/logs/laravel.log
php artisan schedule:run



***************************

How to use Froala with laravel8

1) npm install froala-editor
2) touch resources/froala.js

var FroalaEditor = require('froala-editor');

// to show more buttons in the tool bar
require('froala-editor/js/plugins.pkgd.min.js');


// Initialize editor.
new FroalaEditor('#ticket_message', {
    attribution: false,
    imagePaste: true,
    placeholderText: 'Enter your ticket message here...',
    // pluginsEnabled: ["align", "charCounter", "codeBeautifier", "codeView", "colors", "draggable", "embedly", "emoticons", "entities", "file", "fontFamily", "fontSize", "fullscreen", "image", "imageManager", "inlineStyle", "lineBreaker", "link", "lists", "paragraphFormat", "paragraphStyle", "quote", "save", "table", "url", "wordPaste"],
    // toolbarButtons: ['bold', 'italic', 'underline', 'insertImage', 'insertLink', 'insertTable', 'undo', 'redo']
});

new FroalaEditor('#ticket_reply', {
    attribution: false,
    imagePaste: true,
    placeholderText: 'Enter your ticket reply here ...',
    // pluginsEnabled: ["align", "charCounter", "codeBeautifier", "codeView", "colors", "draggable", "embedly", "emoticons", "entities", "file", "fontFamily", "fontSize", "fullscreen", "image", "imageManager", "inlineStyle", "lineBreaker", "link", "lists", "paragraphFormat", "paragraphStyle", "quote", "save", "table", "url", "wordPaste"],
});


3) touch sass/app.scss

@import '~froala-editor/css/froala_editor.css';
@import '~froala-editor/css/froala_style.css';
@import '~froala-editor/css/plugins.pkgd.min.css';

4) Create a text area
<textarea class="form-control" id="ticket_message" rows="3" name="message" ></textarea>

5) npm run dev

***********************
apt-get install php-imap


***********************

Facory
php artisan make:factory PostFactory --model=Post

**************************************************
php artisan queue:work

***************************

Rename a table field
php artisan make:migration rename_ticket_reply_id_column
composer require doctrine/dbal

**************************
IMAP details to be added
$username = "modulespanel@gmail.com";
$pass = 'S#$DSDSADssas1222';
$host = 'imap.gmail.com';
$port = 993;

/imap/ssl/novalidate-cert

********************************
 imap_open not found at

 php -i | grep php.ini
Configuration File (php.ini) Path => /etc/php/7.2/cli
Loaded Configuration File => /etc/php/7.2/cli/php.ini

extension=imap

 sudo apt-get install php-imap
sudo phpenmod imap

/etc/init.d/apache2 restart

supervisorctl reread
supervisorctl update
service supervisor stop
service supervisor start


************************


How to install on CPANEL

ln -s /home/kycdyuvx/Ticketing_Expert_2021_05_16/public/index.php /home/kycdyuvx/public_html/index.php
 ln -s /home/kycdyuvx/Ticketing_Expert_2021_05_16/public/css /home/kycdyuvx/public_html/css
 ln -s /home/kycdyuvx/Ticketing_Expert_2021_05_16/public/js /home/kycdyuvx/public_html/js
