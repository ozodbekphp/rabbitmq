<?php


require 'vendor/autoload.php';

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

function send(){
    $connection = new AMQPStreamConnection('localhost', 5672, 'guest', 'guest');
    $channel  = $connection->channel();

    $channel->queue_declare('hello', false, true, false, false);

    $message = 'Hello World!';

    $channel->basic_publish(new AMQPMessage($message), '', 'hello');

    echo "Yuborildi: ", $message, "\n";

    $channel->close();
    $connection->close();
}


send();