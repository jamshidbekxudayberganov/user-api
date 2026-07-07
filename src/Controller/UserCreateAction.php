<?php

declare(strict_types=1);

namespace App\Controller;

use App\Component\User\UserFactory;
use App\Component\User\UserManager;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserCreateAction extends AbstractController
{
    public function __construct(
        private UserFactory $userFactory,
        private UserManager $userManager,
        private ValidatorInterface $validator
    )
    {

    }

    public function __invoke(User $user): User
    {
        $this->validator->validate($user);

        $user = $this->userFactory->create(
            $user->getEmail(),
            $user->getPassword(),
            $user->getFullname(),
            $user->getSurname(),
            $user->getAge()
        );
        $this->userManager->save($user, true);

        return $user;
    }
}
