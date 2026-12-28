<?php

require  'vendor/autoload.php';

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

function receive()
{
    $connection = new AMQPStreamConnection('localhost', 5672, 'guest', 'guest');

    $channel = $connection->channel();



    $channel->basic_consume(
        'hello',
        '',
        false,
        false,
        false,
        false,
        function (AMQPMessage $msg) {
            try {
                echo "Keldo : " . $msg->getBody();
                $msg->ack();
            } catch (Exception $e) {
                $msg->nack(false);
            }
        }
    );

    echo "Xabar kutilyabdi \n";
    while($channel->is_consuming()){
        $channel->wait();
        echo "Kutimoqda";
    }
}



receive();


