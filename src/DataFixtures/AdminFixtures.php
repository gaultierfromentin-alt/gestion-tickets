<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AdminFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $email = 'admin@example.test';
        $admin = $manager->getRepository(User::class)->findOneBy(['email' => $email]);

        if ($admin === null) {
            $admin = new User();
            $admin->setEmail($email);
        }

        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, 'DemoTickets!42')
        );

        $manager->persist($admin);
        $manager->flush();
    }
}
