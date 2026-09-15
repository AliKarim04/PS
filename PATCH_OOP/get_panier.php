<?php
class GetPanier {
    public function __construct() {
        session_start();
    }

    public function handle(): void {
        header('Content-Type: application/json');
        echo json_encode($_SESSION['panier'] ?? []);
    }
}

$getPanier = new GetPanier();
$getPanier->handle();
