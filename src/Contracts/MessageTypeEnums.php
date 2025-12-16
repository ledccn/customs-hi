<?php

namespace Ledc\Customs\Hi\Contracts;

/**
 * 支持的报文类型枚举
 * - 消息类型枚举
 */
enum MessageTypeEnums
{
    /**
     * 退货理货明细单
     */
    case CEB215Message;
    /**
     * 汇总申请单
     */
    case CEB701Message;
    /**
     * 汇总结果单
     */
    case CEB792Message;
    /**
     * 出口订单报文
     */
    case CEB303Message;
    /**
     * 出口收款单报文
     */
    case CEB403Message;
    /**
     * 出口运单报文
     */
    case CEB505Message;
    /**
     * 进口订单报文
     */
    case CEB311Message;
    /**
     * 进口支付单报文
     */
    case CEB411Message;
    /**
     * 出口清单
     */
    case CEB603Message;
    /**
     * 出口运单申请
     */
    case CEB607Message;
    /**
     * 出口运单结果
     */
    case CEB608Message;
    /**
     * 出口退货申请单
     */
    case CEB213Message;
    /**
     * 出口退货结果单
     */
    case CEB214Message;
    /**
     * 进口退货申请单
     */
    case CEB625Message;
    /**
     * 进口退货结果单
     */
    case CEB626Message;
    /**
     * 进口入库申请单
     */
    case CEB711Message;
    /**
     * 进口入库结果单
     */
    case CEB712Message;
    /**
     * 进口撤销申请单
     */
    case CEB623Message;

    /**
     * 获取报文类型
     * @return string
     */
    public function getMsgType(): string
    {
        return $this->name . '.xml';
    }
}
