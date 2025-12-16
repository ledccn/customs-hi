<?php

namespace Ledc\Customs\Hi\Contracts;

/**
 * 请求头枚举
 */
enum RequestHeadersEnums: string
{
    /**
     * 访问密钥ID
     */
    case API_ACCESS_KEY = '_api_access_key';
    /**
     * 接口名称
     */
    case API_NAME = '_api_name';
    /**
     * 接口版本
     */
    case API_VERSION = '_api_version';
    /**
     * 毫秒时间戳
     */
    case API_TIMESTAMP = '_api_timestamp';
    /**
     * 签名值
     */
    case API_SIGNATURE = '_api_signature';
    /**
     * 地域
     */
    case REGION = 'region';
}
