<?php

namespace Merudairy\Newsite\services\Auth;

use Merudairy\Newsite\models\Auth\User;
use sigawa\mvccore\Application;
use sigawa\mvccore\exception\ValidationException;


class UserService
{
    // create a user
    public function createUser(array $data): User
    {
        $user = new User();
        $user->loadData($data);
        if ($user->validate()) {
            throw new ValidationException($user->getErrorMessages());
        }
        if (!$user->save()) {
            throw new \Exception('Failed to create user');
        }
        return $user;
    }
    //  update the users
    public function updateUser($id, array $data): User
    {
        $user = User::findOne(['id' => $id]);
        if (!$user) {
            throw new \Exception('User not found');
        }

        $user->loadData($data);
        if ($user->validate($id)) {
            throw new ValidationException($user->getErrorMessages());
        }
        if (!$user->save()) {
            throw new \Exception('Failed to update user');
        }
        return $user;
    }
    // delete the user
    public function deleteUser($id): bool
    {
        $user = User::findOne(['id' => $id]);
        if (!$user) {
            throw new \Exception('User not found');
        }
        // soft delete the user
        $user->status = 'deleted';
        return $user->save();
    }
    // get user by id
    public function getUserById($id): ?User
    {
        return User::findOne(['id' => $id, 'status' => 'active']);
    }
    // get all users
    public function getAllUsers(): array
    {
        return User::findAll(['status' => 'active']);
    }
    // login user
    public function login(string $identifier, string $password): ?User
    {
        $user = User::findByEmailOrPhone($identifier);
        if (!$user) {
            throw new \Exception('Invalid username or password');
        }
        if (!password_verify($password, $user->password)) {
            throw new \Exception('Invalid username or password');
        }
        Application::$app->login($user);
        return $user;
    }
}
