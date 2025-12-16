<?php

namespace Ledc\Customs\Hi\Contracts;

use JsonSerializable;

/**
 * 消息体
 */
final class MessageBody implements JsonSerializable
{
    /**
     * 消息内容
     * - Base64编码的XML报⽂（已加签）
     */
    protected string $data;

    /**
     * 构造函数
     * @param string $data 消息内容
     */
    public function __construct(string $data)
    {
        $this->data = $data;
    }

    /**
     * 转换为数组
     * @return string[]
     */
    public function jsonSerialize(): array
    {
        return [
            'data' => $this->data
        ];
    }

    /**
     * 获取消息内容
     * @return string
     */
    public function getData(): string
    {
        return $this->data;
    }

    /**
     * 设置消息内容
     * @param string $data
     * @return MessageBody
     */
    public function setData(string $data): self
    {
        $this->data = $data;
        return $this;
    }
}
