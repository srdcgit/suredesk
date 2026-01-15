

               <?php

function decodeAttachment($part, $messageNumber, $server)
{
    $encoding = $part->encoding;
    $attachment = [];

    switch ($encoding) {
        case 0: // 7BIT
        case 1: // 8BIT
            $attachment['data'] = imap_fetchbody($server, $messageNumber, $part->part_number);
            break;

        case 2: // BINARY
            $attachment['data'] = imap_fetchbody($server, $messageNumber, $part->part_number, FT_PEEK);
            $attachment['data'] = base64_decode($attachment['data']);
            break;

        case 3: // BASE64
            $attachment['data'] = imap_fetchbody($server, $messageNumber, $part->part_number);
            $attachment['data'] = base64_decode($attachment['data']);
            break;

        case 4: // QUOTED-PRINTABLE
            $attachment['data'] = imap_fetchbody($server, $messageNumber, $part->part_number);
            $attachment['data'] = quoted_printable_decode($attachment['data']);
            break;

        default:
            $attachment['data'] = "Unsupported encoding: $encoding";
            break;
    }

    return $attachment;
}

function getAttachments($server, $mailbox, $messageNumber)
{
    $structure = imap_fetchstructure($server, $messageNumber);

    $attachments = [];

    if (isset($structure->parts) && count($structure->parts)) {
        foreach ($structure->parts as $partNumber => $part) {
            if ($part->ifdparameters && isset($part->dparameters)) {
                foreach ($part->dparameters as $parameter) {
                    if (strtolower($parameter->attribute) == 'filename') {
                        $attachment = decodeAttachment($part, $messageNumber, $server);
                        $attachment['filename'] = $parameter->value;
                        $attachments[] = $attachment;
                    }
                }
            }

            if ($part->ifparameters && isset($part->parameters)) {
                foreach ($part->parameters as $parameter) {
                    if (strtolower($parameter->attribute) == 'name') {
                        $attachment = decodeAttachment($part, $messageNumber, $server);
                        $attachment['filename'] = $parameter->value;
                        $attachments[] = $attachment;
                    }
                }
            }
        }
    }

    return $attachments;
}

// Example usage:
$server = '{your-imap-server:993/imap/ssl}INBOX';
$username = 'your_username';
$password = 'your_password';

$mailbox = imap_open($server, $username, $password);

if ($mailbox) {
    $messageNumber = 1; // Replace with the desired message number
    $attachments = getAttachments($mailbox, $messageNumber);

    foreach ($attachments as $attachment) {
        file_put_contents($attachment['filename'], $attachment['data']);
        echo 'Attachment saved: ' . $attachment['filename'] . "\n";
    }

    imap_close($mailbox);
} else {
    die('Cannot connect to the mailbox.');
}

?>
   
