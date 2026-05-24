<?php

namespace App\Controllers\Web;

use PDO;
use App\Core\Auth;
use App\Core\BaseWebController;

class TodoController extends BaseWebController
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/../../../config/db.php';
        $this->pdo = $pdo;
    }

    public function index()
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $this->view('index');
    }

   

}
