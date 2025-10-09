<?php

namespace Merudairy\Newsite\controllers\Auth;

use Merudairy\Newsite\models\Auth\User;
use Merudairy\Newsite\services\Auth\UserService;
use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;
use sigawa\mvccore\exception\ValidationException;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    public function index(Request $request, Response $response)
    {
        $users = $this->userService->getAllUsers();
        $this->setLayout('auth');
        return $this->render('auth/users', ['users' => $users]);
    }
    // create a user
    public function create(Request $request, Response $response)
    {
        $data = $request->getBody();
        try {
            $user = $this->userService->createUser($data);
            return $response->json(['message' => 'User created successfully', 'user' => $user]);
        } catch (ValidationException $th) {
            //throw $th;
            return $response->json(['error' => ['code' => 400, 'message' => $th->errors]], 400);
        }
    }
    // edit user
    public function edit(Request $request, Response $response, $id)
    {
        $data = $request->getBody();
        $id ??= $request->getParam('id');
        // validate existence of user
        if (!$this->userService->getUserById($id)) {
            return $response->json(['error' => ['code' => 404, 'message' => 'User not found']], 404);
        }
        try {
            $user = $this->userService->updateUser($id, $data);
            return $response->json(['message' => 'User updated successfully', 'user' => $user]);
        } catch (ValidationException $th) {
            //throw $th;
            return $response->json(['error' => ['code' => 400, 'message' => $th->errors]], 400);
        } catch (\Exception $th) {
            return $response->json(['error' => ['code' => 400, 'message' => $th->getMessage()]], 400);
        }
    }
    // delete user
    public function delete(Request $request, Response $response, $id)
    {
        $id ??= $request->getParam('id');
        // validate existence of user
        if (!$this->userService->getUserById($id)) {
            return $response->json(['error' => ['code' => 404, 'message' => 'User not found']], 404);
        }
        try {
            if ($this->userService->deleteUser($id)) {
                return $response->json(['message' => 'User deleted successfully']);
            } else {
                return $response->json(['error' => ['code' => 400, 'message' => 'Failed to delete user']], 400);
            }
        } catch (\Exception $th) {
            return $response->json(['error' => ['code' => 400, 'message' => $th->getMessage()]], 400);
        }
    }
    // view user
    public function view(Request $request, Response $response, $id)
    {
        $id ??= $request->getParam('id');
        $user = $this->userService->getUserById($id);
        if (!$user) {
            return $response->json(['error' => ['code' => 404, 'message' => 'User not found']], 404);
        }
        return $response->json(['user' => $user]);
    }
    // show all users
    public function all(Request $request, Response $response)
    {
        $users = $this->userService->getAllUsers();
        return $response->json(['users' => $users]);
    }

    // login user
    public function login(Request $request, Response $response)
    {
        $data = $request->getBody();
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        if (!$email || !$password) {
            return $response->json(['error' => ['code' => 400, 'message' => 'Email and password are required']], 400);
        }
        try {
            $user = $this->userService->login($email, $password);
            return $response->json(['message' => 'Login successful', 'user' => $user->toArray()]);
        } catch (\Exception $th) {
            return $response->json(['error' => ['code' => 400, 'message' => $th->getMessage()]], 400);
        }
        // return $response->json(['message' => 'Login successful', 'user' => $user]);
    }
}
 