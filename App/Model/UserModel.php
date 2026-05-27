<?php

namespace App\Model;

class UserModel
{
    private string $name = '';
    private string $email = '';
    private string $password = '';

    protected static array $fillable = [
        'name',
        'email',
        'password'
    ];

    public function __construct(array $data = [])
    {
        if (isset($data['name'])) {
            $this->setName($data['name']);
        }

        if (isset($data['email'])) {
            $this->setEmail($data['email']);
        }

        if (isset($data['password'])) {
            $this->setPassword($data['password']);
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setName(string $name): self
    {
        $this->name = trim($name);
        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = trim($email);
        return $this;
    }

    public function setPassword(string $password): self
    {
        $this->password = trim($password);
        return $this;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password
        ];
    }
}
