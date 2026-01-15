<?php
namespace App\Services;

use Exception;
use App\Helpers\Logger;
use App\Models\ErrorLog;
use PhpImap\Mailbox;
use App\Models\ImapTicket;

class Imap
{
    private $email;
    private $password;
    private $host;
    private $port;
    private $flags = "";
    private $mailBox = "";
    private $nextUid = 0;
    private $mBox;
    private $mBoxV2 = "";
    private $status = false;
    private $errorMessage = '';

    public function __construct($email, $password, $host, $port, $flags = "", $mailBox = "")
    {
        Logger::info("Class: " . __CLASS__);
        Logger::info("Function: " . __FUNCTION__);

        if (!function_exists('imap_open')) {
            Logger::error("imap_open function does not exist");
            $error_log = new ErrorLog();
            $error_log->section = 'Imap';
            $error_log->title = 'function imap_open not found';
            $error_log->error_text = 'function imap_open not found';
            $error_log->save();
            throw new Exception('imap_open not found');
        }
        $this->email = $email;
        $this->password = $password;
        $this->host = $host;
        $this->port = $port;
        $this->flags = $flags;
        $this->mailBox = $mailBox;

        $fp = @fsockopen($this->host, $this->port, $errno, $errstr, 1);
        if (!$fp) {
            $format = 'fsockopen failed. Tried to connect to %s:%s';
            $this->errorMessage = sprintf($format, $this->host, $this->port);
            Logger::error($this->errorMessage);
            $this->status = false;
            return false;
        } else {
            try {
                $this->mBox = imap_open($this->getFullUri(), $this->email, $this->password);
                $currentDirectory = __DIR__;

                // Go back one level
                $logPath = storage_path('logs');
                $this->mBoxV2 = new Mailbox($this->getFullUri(), $this->email, $this->password, $logPath);
                if ($this->getNextUid() > 0) {
                    Logger::info("imap_open worked successfully");
                    $this->status = true;
                }
            } catch (\Exception $e) {
                $this->errorMessage = $e->getMessage();
                Logger::error($this->errorMessage);
                $this->status = false;
                return false;
            }
        }
    }

    public function setFlags($flags)
    {
        $this->flags = $flags;
    }

    public function setMailBox($mailBox)
    {
        $this->mailBox = $mailBox;
    }

    public function getNextUid()
    {
        $status = imap_status($this->mBox, $this->getHost(), SA_ALL);
        return $status->uidnext;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getEmails($sinceUid, $maxUid)
    {
        Logger::info("**** IMAP Email import started ****");
        $format = 'Get emails from %d to %d';
        Logger::info(sprintf($format, $sinceUid, $maxUid));
        $emails = imap_fetch_overview($this->mBox, "$sinceUid:$maxUid", FT_UID);
        $data = [];
        $i = 0;
        Logger::info("Loop through the emails");
        foreach ($emails as $emailNumber) {
            try {
                $uid = (int) $emailNumber->uid;
                $imapEmailV2 = $this->mBoxV2->getMail($uid);
                $head = $this->mBoxV2->getMailHeader($uid);
            } catch (Exception $e) {
                Logger::info("ImapEmail class exception");
                Logger::info($e->getMessage());
                continue;
            }
            // print_r($head);exit;
            $isReply = false;
            if (isset($imapEmailV2->headers->in_reply_to) && !empty($imapEmailV2->headers->in_reply_to)) {
                $isReply = true;
                $parntMessageId = $imapEmailV2->headers->in_reply_to;
            }
            $uid = $emailNumber->uid;
            // $overview = imap_fetch_overview($this->mBox, $emailNumber->msgno, 0);

            if ($imapEmailV2->textHtml)
                $data[$i]['message'] = $imapEmailV2->textHtml;
            else
                $data[$i]['message'] =  $imapEmailV2->textPlain;
            // print_r($data);exit;
            // $data[$i]['message'] = $imapEmail->getMessage();
            $data[$i]['subject'] = $imapEmailV2->headers->subject;
            $data[$i]['message_id'] = $imapEmailV2->headers->message_id;
            $data[$i]['from'] = $head->fromAddress;
            if(isset($head->fromName))
                $data[$i]['from_name'] = $head->fromName;
            else
                $data[$i]['from_name'] = $head->fromAddress;

            $data[$i]['attachments'] = $this->getAttachments($imapEmailV2);// $imapEmailV2->getAttachments();
            $data[$i]['to'] = $imapEmailV2->headers->toaddress;
            $data[$i]['uid'] = $uid;
            if ($isReply) {
                $data[$i]['tid'] = $this->getReplyTid($imapEmailV2->headers->subject);
            }
            $i++;
            // print_r($data);
        }
        // exit;
        Logger::info("End of the email loop");
        return $data;
    }

    private function getFullUri()
    {
        $format = '{%s:%d%s}%s';
        return sprintf($format, $this->host, $this->port, $this->flags, $this->mailBox);
    }

    private function getHost()
    {
        $format = '{%s}';
        return sprintf($format, $this->host);
    }

    public function getErrorMessage()
    {
        return $this->errorMessage;
    }

    public function getAttachments($email)
    {
        $attachments = [];
        $i = 0;
        // Iterate through attachments
        foreach ($email->getAttachments() as $attachment) {
            // if($attachment->disposition == "inline")
            //     continue;
            // print_r($attachment);
            // // Save attachment to a file
            // // $fileName = 'path/to/save/' . $attachment->name;
            // // file_put_contents($fileName, $attachment->data);
            // // echo "Attachment saved to: $fileName\n";
            $attachments[$i]['is_attachment'] = true;
            $attachments[$i]['filename'] = time() . "-" . $attachment->name;
            $attachments[$i]['content'] =  $attachment->getContents();
            $i++;
        }
        return $attachments;
    }

    public function getReplyTid($subject)
    {

        if ($subject) {
            preg_match_all("/\\[(.*?)\\]/", $subject, $matches);
            if ($matches && count($matches[1]) > 0) {
                return $matches[1][0];
            }
        }

    }
}
