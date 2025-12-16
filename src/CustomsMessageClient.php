<?php

namespace Ledc\Customs\Hi;

use InvalidArgumentException;
use Ledc\Curl\Curl;
use Ledc\Customs\Hi\Contracts\Message;
use Ledc\Customs\Hi\Contracts\MessageBody;
use Ledc\Customs\Hi\Contracts\MessageHead;
use Ledc\Customs\Hi\Contracts\RequestHeadersEnums;
use Ledc\Customs\Hi\Exceptions\BadRequestException;
use Ledc\Customs\Hi\Exceptions\BusinessException;

/**
 * 海南跨境电商平台申报客户端
 */
readonly class CustomsMessageClient
{
    /**
     * 构造函数
     * @param Config $config 配置
     */
    public function __construct(public Config $config)
    {
    }

    /**
     * 推送申报信息
     * @param MessageHead $head
     * @param MessageBody $body
     * @return array
     * @throws BadRequestException
     * @throws BusinessException
     */
    public function push(MessageHead $head, MessageBody $body): array
    {
        $message = new Message($head, $body);
        $params = [
            'Message' => $message->jsonSerialize(),
        ];
        $curl = $this->request('POST', Config::PUSH_API, $params);
        return $this->parseHttpResponse($curl);
    }

    /**
     * 查询申报信息
     * @param string $receiptType 回执类型，如： ceb216msg
     * @param string $qryid 查询时间点，格式：YYYYMMDDhhmmss查询此时间点之后的回执
     * @return array
     * @throws BadRequestException
     */
    public function query(string $receiptType, string $qryid): array
    {
        $curl = $this->request('GET', Config::RECEIPT_API, [], [
            'receiptType' => $receiptType,
            'qryid' => $qryid,
            'dxpid' => $this->config->getDxpId(),
        ]);
        $response = $this->getResponse($curl);

        return json_decode($response, true);
    }

    /**
     * 发送请求
     * @param string $method 请求方法
     * @param string $apiName 接口名称
     * @param array $params 参数
     * @param array $query 查询参数
     * @param string $version 接口版本
     * @return Curl
     */
    final public function request(string $method, string $apiName, array $params = [], array $query = [], string $version = Config::VERSION): Curl
    {
        $curl = new Curl();
        if ('https' === parse_url($this->config->getApiUrl(), PHP_URL_SCHEME)) {
            $curl->setSslVerify(false);
        }
        $curl->setAccept('application/json');
        $curl->setTimeout(10, 15);

        // 生成签名
        $timestamp = Config::currentTimeMillis();
        $signature = $this->config->signature($apiName, (string)$timestamp, $version, $query);
        $headers = [
            RequestHeadersEnums::API_ACCESS_KEY->value => $this->config->getAk(),
            RequestHeadersEnums::API_NAME->value => $apiName,
            RequestHeadersEnums::API_TIMESTAMP->value => $timestamp,
            RequestHeadersEnums::API_VERSION->value => $version,
            RequestHeadersEnums::API_SIGNATURE->value => $signature,
            RequestHeadersEnums::REGION->value => $this->config->getRegion(),
        ];
        $curl->setHeaders($headers);

        // 发起请求
        match ($method) {
            'GET' => $curl->get($this->config->getApiUrl(), $query),
            'POST' => $curl->post($this->config->getApiUrl(), $params, true),
            default => throw new InvalidArgumentException('不支持的请求方法'),
        };

        return $curl;
    }

    /**
     * 获取响应
     * @param Curl $curl
     * @return string
     * @throws BadRequestException
     */
    final protected function getResponse(Curl $curl): string
    {
        // 获取响应
        $response = $curl->getResponse();

        // 验证body
        if (empty($response)) {
            $httpStatus = $curl->getHttpStatus();
            $curlErrorNo = $curl->getErrorCode();
            $curlErrorMessage = $curl->getErrorMessage();
            throw new BadRequestException('CURL请求失败：' . json_encode(compact('httpStatus', 'curlErrorNo', 'curlErrorMessage'), JSON_UNESCAPED_UNICODE));
        }

        // 验证HTTP状态码
        if (!$curl->isSuccess()) {
            throw new BadRequestException('HTTP请求失败：' . $response);
        }

        return $response;
    }

    /**
     * 解析HTTP响应
     * @param Curl $curl
     * @return array
     * @throws BadRequestException|BusinessException
     */
    final protected function parseHttpResponse(Curl $curl): array
    {
        $response = $this->getResponse($curl);

        $result = json_decode($response, true);
        $code = $result['code'] ?? -1;
        $message = $result['message'] ?? '公服未返回错误信息';
        if (200 !== $code) {
            throw new BusinessException($message, $code);
        }

        return $result;
    }
}
