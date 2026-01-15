<?php
// Mail server configuration
$server = '{imap.gmail.com:993/imap/ssl}INBOX';
$username = 'Btmtics@gmail.com';
$password = 'Manager@1';

// Attempt to connect to the mail server
$mailbox = imap_open($server, $username, $password);

// Check if the connection was successful
if ($mailbox) {
    echo "Connected to the mail server successfully!";
    // Close the connection
    imap_close($mailbox);
} else {
    echo "Failed to connect to the mail server: " . imap_last_error();
}
?>

