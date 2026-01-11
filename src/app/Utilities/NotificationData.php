<?php

namespace App\Utilities;

class NotificationData
{
    public $from;

    public $to;

    public $hashToId;

    public $message;

    public $notification;

    public $type;

    public $messageId;

    public $createdAt;

    public $isRead;

    public $messageData;

    public $readAt;

    public $notificationData;

    public $userObject;

    public $extraData;

    public $emailContent;

    public function __construct()
    {
    }

    public function setFrom($from)
    {
        $this->from = $from;
    }

    public function getFrom()
    {
        return $this->from;
    }

    public function setTo($to)
    {
        $this->to = $to;
    }

    public function getNotificationData()
    {
        return $this->notificationData;
    }

    public function setNotificationData($notificationData)
    {
        $this->notificationData = $notificationData;
    }

    public function getTo()
    {
        return $this->to;
    }

    public function setHashToId($hashToId)
    {
        $this->hashToId = $hashToId;
    }

    public function getHashToId()
    {
        return $this->hashToId;
    }

    public function setUserObject($userObject)
    {
        $this->userObject = $userObject;
    }

    public function getUserObject()
    {
        return $this->userObject;
    }

    public function setMessage($message)
    {
        $this->message = $message;
    }

    public function getMessage()
    {
        return $this->message;
    }

    public function setNotification($notification)
    {
        $this->notification = $notification;
    }

    public function getNotification()
    {
        return $this->notification;
    }

    public function setType($type)
    {
        $this->type = $type;
    }

    public function getType()
    {
        return $this->type;
    }

    public function setExtraData($extraData)
    {
        $this->extraData = $extraData;
    }

    public function getExtraData()
    {
        return $this->extraData;
    }

    public function setEmailContent($emailContent)
    {
        $this->emailContent = $emailContent;
    }

    public function getEmailContent()
    {
        return $this->emailContent;
    }

    public function setMessageId($messageId)
    {
        $this->messageId = $messageId;
    }

    public function getMessageId()
    {
        return $this->messageId;
    }

    public function setCreatedAt($createdAt)
    {
        $this->createdAt = $createdAt;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function setIsRead($isRead)
    {
        $this->isRead = $isRead;
    }

    public function getIsRead()
    {
        return $this->isRead;
    }

    public function setReadAt($readAt)
    {
        $this->readAt = $readAt;
    }

    public function getReadAt()
    {
        return $this->readAt;
    }

    public function getMessageData()
    {
        return $this->messageData;
    }
}
