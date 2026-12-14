<?php

namespace App;

class UserManager
{
    private array $users = [];

    public function addUser(string $email, string $name): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Неверный email');
        }
        if (!str_ends_with($email, '.ru')) {
            throw new \InvalidArgumentException('Только домены .ru');
        }
        if (isset($this->users[$email])) {
            throw new \InvalidArgumentException('Email уже есть');
        }
        $this->users[$email] = $name;
    }

    public function removeUser(string $email): void
    {
        unset($this->users[$email]);
    }

    public function getUser(string $email): ?string
    {
        return $this->users[$email] ?? null;
    }
}
