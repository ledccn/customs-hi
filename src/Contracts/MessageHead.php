<?php

namespace Ledc\Customs\Hi\Contracts;

use JsonSerializable;

/**
 * 消息头
 */
final class MessageHead implements JsonSerializable
{
    /**
     * 报⽂唯一标识
     * - 格式： 业务类型_企业代码_业务编号_时间_序号
     * @var string
     */
    protected string $MessageId;
    /**
     * 报文类型
     * - 如： CEB215Message.xml
     * @var string|MessageTypeEnums
     */
    protected string|MessageTypeEnums $MessageType;
    /**
     * 发送⽅标识
     * - 固定值： SHOP
     * @var string
     */
    protected string $SenderID = 'SHOP';
    /**
     * 接收⽅标识
     * - 固定值： PORT
     * @var string
     */
    protected string $ReceiverID = 'PORT';
    /**
     * 发送时间
     * - 格式: yyyy-MM-dd HH:mm:ss
     * @var string
     */
    protected string $SendTime;
    /**
     * 版本号
     * - 固定值： 1.0
     * @var string
     */
    protected string $Version = '1.0';

    /**
     * 构造函数
     * @param string $messageId 报文唯一标识
     * @param string|MessageTypeEnums $messageType 报文类型
     * @param string $sendTime 发送时间
     */
    public function __construct(string $messageId, string|MessageTypeEnums $messageType, string $sendTime)
    {
        $this->MessageId = $messageId;
        $this->setMessageType($messageType);
        $this->SendTime = $sendTime ?: date('Y-m-d H:i:s');
    }

    /**
     * 转换为数组
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'MessageId' => $this->MessageId,
            'MessageType' => $this->getMessageType(),
            'SenderID' => $this->SenderID,
            'ReceiverID' => $this->ReceiverID,
            'SendTime' => $this->SendTime,
            'Version' => $this->Version
        ];
    }

    /**
     * 获取报文唯一标识
     * @return string
     */
    public function getMessageId(): string
    {
        return $this->MessageId;
    }

    /**
     * 获取报文类型
     * @return string
     */
    public function getMessageType(): string
    {
        return is_string($this->MessageType) ? $this->MessageType : $this->MessageType->getMsgType();
    }

    /**
     * 获取发送方标识
     * @return string
     */
    public function getSenderID(): string
    {
        return $this->SenderID;
    }

    /**
     * 获取接收方标识
     * @return string
     */
    public function getReceiverID(): string
    {
        return $this->ReceiverID;
    }

    /**
     * 获取发送时间
     * @return string
     */
    public function getSendTime(): string
    {
        return $this->SendTime;
    }

    /**
     * 获取版本号
     * @return string
     */
    public function getVersion(): string
    {
        return $this->Version;
    }

    /**
     * 设置报文唯一标识
     * @param string $MessageId
     * @return MessageHead
     */
    public function setMessageId(string $MessageId): self
    {
        $this->MessageId = $MessageId;
        return $this;
    }

    /**
     * 设置报文类型
     * @param string|MessageTypeEnums $MessageType
     * @return MessageHead
     */
    public function setMessageType(string|MessageTypeEnums $MessageType): self
    {
        $this->MessageType = is_string($MessageType) ? $MessageType : $MessageType->getMsgType();
        return $this;
    }

    /**
     * 设置发送方标识
     * @param string $SenderID
     * @return MessageHead
     */
    public function setSenderID(string $SenderID): self
    {
        $this->SenderID = $SenderID;
        return $this;
    }

    /**
     * 获取接收方标识
     * @param string $ReceiverID
     * @return MessageHead
     */
    public function setReceiverID(string $ReceiverID): self
    {
        $this->ReceiverID = $ReceiverID;
        return $this;
    }

    /**
     * 获取发送时间
     * @param string $SendTime
     * @return MessageHead
     */
    public function setSendTime(string $SendTime): self
    {
        $this->SendTime = $SendTime;
        return $this;
    }

    /**
     * 获取版本号
     * @param string $Version
     * @return MessageHead
     */
    public function setVersion(string $Version): self
    {
        $this->Version = $Version;
        return $this;
    }
}
