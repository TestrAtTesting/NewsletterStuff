<?php
namespace Domain;
class User
{
    private int $id;
    private string $email;
    private string $password;
    private string $name;
    private bool $isAdmin;

    public function __construct(
        $id,
        $email,
        $password,
        $name,
        $isAdmin = false
    ) {
        if ($email == '') {
            throw new \InvalidArgumentException('Email cannot be empty');
        }
        if (iconv_strlen($name, 'utf-8') < 2 || iconv_strlen($name, 'utf-8') > 50) {
            throw new \InvalidArgumentException('Display name must be 2–50 characters');
        }
        if ($password == '') {
            throw new \InvalidArgumentException('Password cannot be empty');
        }
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->isAdmin  = $isAdmin;
    }
    public function getId(){return $this->id;}
    public function getEmail(){return $this->email;}
    public function getPassword(){return $this->password;}
    public function getName(){return $this->name;}
    public function getIsAdmin(){return $this->isAdmin;}
    public function withId(int $id): self
    {
        return new self(
            id:       $id,
            name:     $this->name,
            email:    $this->email,
            password: $this->password,
            isAdmin:  $this->isAdmin,
        );
    }
    
}