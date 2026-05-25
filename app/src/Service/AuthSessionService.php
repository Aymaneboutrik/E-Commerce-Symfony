<?php

namespace App\Service;

use Symfony\Bundle\SecurityBundle\Security;
use App\Entity\User;

class AuthSessionService
{
    public function __construct(private Security $security)
    {
    }

    public function getUser(): ?User
    {
        $user = $this->security->getUser();

        if ($user instanceof User) {
            return $user;
        }

        return null;
    }

    public function isConnected(): bool
    {
        return $this->getUser() !== null;
    }
}
