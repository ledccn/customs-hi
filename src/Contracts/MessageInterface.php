<?php

namespace Ledc\Customs\Hi\Contracts;

/**
 * 消息接口
 */
interface MessageInterface
{
    /**
     * 转数组
     * @return array
     */
    public function jsonSerialize(): array;
}
