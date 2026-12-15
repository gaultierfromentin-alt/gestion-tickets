<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class StaffFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $email = 'personnel@example.test';
        $user = $manager->getRepository(User::class)->findOneBy(['email' => $email]);

        if ($user === null) {
            $user = new User();
            $user->setEmail($email);
        }

        $user->setRoles(['ROLE_STAFF']);
        $user->setPassword(
            $this->passwordHasher->hashPassword($user, 'DemoPersonnel!42')
        );

        $manager->persist($user);
        $manager->flush();
    }
}