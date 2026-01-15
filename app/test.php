<?php

$user = 'it@linkfields.com';
$box = imap_open("{outlook.office365.com:993/imap/ssl/novalidate-cert}", 'it@linkfields.com', 'Qum94900');
$status = imap_status($box, "outlook.office365.com", SA_ALL);
echo $status->uidnext;

