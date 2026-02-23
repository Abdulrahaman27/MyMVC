<?php 
require_once(__DIR__ . '/../core/Controller.php');
require_once(__DIR__ . '/../model/UserModel.php');

class UserController extends Controller {
    private $userModel;
    public function __construct()
    {
        $this->userModel = new UserModel();
    }
    public function index()
    {
        $users = $this->userModel->getUsers();
        $this->loadView('users', ['users' => $users]);
    }
}
?>