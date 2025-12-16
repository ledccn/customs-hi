<?php

namespace Ledc\Customs\Hi\Contracts;

use JsonSerializable;

/**
 * 消息
 */
final readonly class Message implements JsonSerializable, MessageInterface
{
    /**
     * 构造函数
     * @param MessageHead $MessageHead 消息头
     * @param MessageBody $MessageBody 消息体
     */
    public function __construct(public MessageHead $MessageHead, public MessageBody $MessageBody)
    {
    }

    /**
     * 转数组
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'MessageHead' => $this->MessageHead->jsonSerialize(),
            'MessageBody' => $this->MessageBody->jsonSerialize(),
        ];
    }
}
