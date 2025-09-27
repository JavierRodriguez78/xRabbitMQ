<?php
declare(strict_types=1);
namespace xRabbitMQ\RabbitMQ_Client\Tests;

use xRabbitMQ\RabbitMQ_Client\Exchange;
use xRabbitMQ\RabbitMQ_Client\xRabbitMQClient;
use PHPUnit\Framework\TestCase;

class xRabbitMQClientTest extends TestCase
{
    private xRabbitMQClient $client;

    public function setUp(): void{
        $this->client = new xRabbitMQClient($_ENV['HOST'],$_ENV['PORT'],$_ENV['USERNAME'],$_ENV['PASSWORD'],$_ENV['VHOST']);
        $this->client->createConnection("prueba");
    }


    public function testExchange():void
    {

        $exchange = new Exchange($this->client->getConnection());
        $exchange("prueba","direct", true,true, true, true, true, null);
    }

    public function testSendMessage():void
    {
        $this->client->publicMessage("prueba","amq.direct","xrabbitmq_rabbitmq","{prueba}");
    }

}