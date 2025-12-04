<?php
require 'vendor/autoload.php';
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class UsuariosConectados implements MessageComponentInterface {
    protected $clients;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
        echo "Servidor WebSocket iniciado\n";
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        $this->enviarUsuarios();
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        // Este ejemplo solo notifica conexiones
    }

    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);
        $this->enviarUsuarios();
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        $conn->close();
    }

    private function enviarUsuarios() {
        $usuarios = [];
        foreach ($this->clients as $client) {
            $usuarios[] = "Usuario conectado"; // Podés enviar más info si querés
        }
        $msg = json_encode(["usuarios" => count($usuarios)]);
        foreach ($this->clients as $client) {
            $client->send($msg);
        }
    }
}

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new UsuariosConectados()
        )
    ),
    8080 // puerto websocket
);

$server->run();
