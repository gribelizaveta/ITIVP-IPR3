<?php

namespace App;

use DateTime;

class User
{
    private string $username;
    private string $email;
    private ?string $passwordHash = null;
    private DateTime $birthdate;

    public function __construct(string $username, string $email, DateTime $birthdate)
    {
        $this->username = $username;
        $this->email = $email;
        $this->birthdate = $birthdate;
    }

    public function setPassword(string $plainPassword): void
    {
        if (empty($plainPassword)) {
            throw new \InvalidArgumentException("Password cannot be empty");
        }

        $this->passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
    }
    public function verifyPassword(string $plainPassword): bool
    {
        if ($this->passwordHash === null) {
            return false;
        }

        return password_verify($plainPassword, $this->passwordHash);
    }

    public function getAge(): int
    {
        $today = new DateTime();
        $interval = $today->diff($this->birthdate);
        return $interval->y;
    }


    public function getUsername(): string
    {
        return $this->username;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getBirthdate(): DateTime
    {
        return $this->birthdate;
    }
}