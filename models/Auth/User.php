<?php

namespace Merudairy\Newsite\models\Auth;

use sigawa\mvccore\UserModel;

class User extends UserModel
{
    public int $id = 0;
    public ?string $email = '';
    public ?string $fname =null;
    public ?string $phone =null;
    public ?string $lname =null;
    public ?string $password = '';
    public ?string $session_token= null;
    public ?string $last_auth_at = null;
    public ?int $online_status = 0;
    public ?string $status = 'active';
    public ?string $created_at = null;

    
    public static function tableName(): string
    {
        return strtolower('Users');
    }
    public function getDisplayName(): string{
        return $this->fname.' '.$this->lname;
    }
    public function getPermissions(): array{
        return [];
    }
    public function attributes(): array
    {
        return [
            'email',
            'fname',
            'lname',
            'phone',
            'password',
            'session_token',
            'last_auth_at',
            'online_status',
            'status',
            'created_at'
        ];
    }
//    find user by ermail or phone
    public static function findByEmailOrPhone($identifier): ?self
    {
        return self::findOne(['email' => $identifier, 'status' => 'active']) ?? self::findOne(['phone' => $identifier, 'status' => 'active']);
    }

    public function rules()
    {
        return [
            'email' => [self::RULE_REQUIRED, self::RULE_EMAIL, [self::RULE_UNIQUE, 'class' => self::class]],
            'fname' => [self::RULE_REQUIRED],
            'lname' => [self::RULE_REQUIRED],
            'password' => [self::RULE_PASSWORD],
        ];
    }
    public function beforeSave(): void{
        if($this->isNewRecord){
            $this->created_at = date('Y-m-d H:i:s');
            // hash the password
            $this->password = password_hash($this->password, PASSWORD_DEFAULT);
        }
    }
    public function toArray(): array{
        return [
            'id' => $this->id,
            'email' => $this->email,
            'fname' => $this->fname,
            'lname' => $this->lname,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'online_status' => $this->online_status,
            'last_auth_at' => $this->last_auth_at,
        ];
    }

}
