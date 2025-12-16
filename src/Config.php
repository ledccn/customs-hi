<?php

namespace Ledc\Customs\Hi;

use Ledc\Customs\Hi\Contracts\RequestHeadersEnums;

/**
 * 配置类
 */
class Config
{
    /**
     * 访问密钥ID
     * - AccessKey (AK)
     * @var string
     */
    protected readonly string $ak;
    /**
     * 访问密钥
     * - SecretKey (SK)
     * @var string
     */
    protected readonly string $sk;
    /**
     * 企业传输ID
     * - DxpId，您的企业在中国电⼦⼝岸的传输ID
     * @var string
     */
    protected readonly string $dxpid;
    /**
     * 接口地址
     * @var string
     */
    protected string $api_url = self::API_URL;
    /**
     * 区域
     * - PUBLIC公网|INTRA政务外网|INTER政务互联网
     * @var string
     */
    protected string $region = 'PUBLIC';
    /**
     * 生产环境接口地址
     * @var string
     */
    public const string API_URL = 'http://kjds.singlewindow.hn.cn/apione';
    /**
     * 报文推送API
     * @var string
     */
    public const string PUSH_API = 'sbfw.prd.cebcmsg';
    /**
     * 报文查询API
     * @var string
     */
    public const string RECEIPT_API = 'sbfw.prd.cebcreceiptmsg';
    /**
     * 接口版本
     * @var string
     */
    public const string VERSION = '1.0';

    /**
     * 构造函数
     * @param string $ak 访问密钥ID
     * @param string $sk 访问密钥
     * @param string $dxpid 企业传输ID
     */
    public function __construct(string $ak, string $sk, string $dxpid)
    {
        $this->ak = $ak;
        $this->sk = $sk;
        $this->dxpid = $dxpid;
    }

    /**
     * 获取当前毫秒时间戳
     * @return int
     */
    public static function currentTimeMillis(): int
    {
        return (int)floor(microtime(true) * 1000);
    }

    /**
     * 生成签名
     * @param string $apiName 接口名称
     * @param string $timestamp 毫秒时间戳
     * @param string $version 接口版本
     * @param array $queryParams 查询参数（可选）
     * @return string
     */
    final public function signature(string $apiName, string $timestamp, string $version, array $queryParams = []): string
    {
        // 构造参数
        $params = [
            RequestHeadersEnums::API_ACCESS_KEY->value => $this->getAk(),
            RequestHeadersEnums::API_NAME->value => $apiName,
            RequestHeadersEnums::API_TIMESTAMP->value => $timestamp,
            RequestHeadersEnums::API_VERSION->value => $version,
        ];
        if (!empty($queryParams)) {
            $params = array_merge($params, $queryParams);
        }

        // 排序
        ksort($params);

        // 拼接参数
        $plain = [];
        foreach ($params as $key => $value) {
            $plain[] = $key . '=' . $value;
        }
        $plainText = implode('&', $plain);

        // HMAC-SHA1 生成签名
        $signature = base64_encode(hash_hmac('sha1', $plainText, $this->getSk(), true));
        return trim($signature);
    }

    /**
     * 获取访问密钥ID
     * @return string
     */
    public function getAk(): string
    {
        return $this->ak;
    }

    /**
     * 获取访问密钥
     * @return string
     */
    public function getSk(): string
    {
        return $this->sk;
    }

    /**
     * 获取企业传输ID
     * @return string
     */
    public function getDxpid(): string
    {
        return $this->dxpid;
    }

    /**
     * 获取接口地址
     * @return string
     */
    public function getApiUrl(): string
    {
        return $this->api_url;
    }

    /**
     * 获取区域
     * @return string
     */
    public function getRegion(): string
    {
        return $this->region;
    }

    /**
     * 设置接口地址
     * @param string $api_url 接口地址
     * @return self
     */
    public function setApiUrl(string $api_url): self
    {
        $this->api_url = $api_url;
        return $this;
    }
}
