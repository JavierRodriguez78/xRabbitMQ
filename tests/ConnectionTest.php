<?php
declare(strict_types=1);
namespace xRabbitMQ\RabbitMQ_Client\Tests;

use PHPUnit\Framework\TestCase;
use xRabbitMQ\RabbitMQ_Client\Connection;

final class ConnectionTest extends TestCase
{

    public function testCreateValidConnection():void
    {
        $conn = new Connection($_ENV['HOST'],$_ENV['PORT'],$_ENV['USERNAME'],$_ENV['PASSWORD'],$_ENV['VHOST']);
        $this->assertInstanceOf(Connection::class, $conn);
    }

    public function testCreateInvalidConnection():void
    {
        $this->expectException(\TypeError::class);
        new Connection($_ENV['HOST'],-1,$_ENV['USERNAME'],$_ENV['PASSWORD'],$_ENV['VHOST']);
    }


}