<?php
declare(strict_types=1);
namespace app\common\service\message;

use app\common\model\Message;

class MessageService
{
    public function push(string $receiverType, int $receiverId, string $messageType, string $title, string $content, int $relationId = 0): Message
    {
        return Message::create([
            'receiver_type' => $receiverType,
            'receiver_id'   => $receiverId,
            'message_type'  => $messageType,
            'title'         => $title,
            'content'       => $content,
            'relation_id'   => $relationId,
            'read_status'   => 0,
            'send_status'   => 1,
            'create_time'   => date('Y-m-d H:i:s'),
        ]);
    }
}
