<?php

namespace App\DataFixtures;

use App\Entity\Idea;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Idea 1
        $idea1 = new Idea();
        $idea1->setTitle('Implement JWT Authentication');
        $idea1->setDescription('Set up a secure login system based on JSON Web Tokens for the API.');
        $idea1->setStatus('In Progress');
        $manager->persist($idea1);

        // Idea 2
        $idea2 = new Idea();
        $idea2->setTitle('Optimize Docker setup for local development');
        $idea2->setDescription('Decrease container build times and add volumes for the React frontend.');
        $idea2->setStatus('Done');
        $manager->persist($idea2);

        // Idea 3
        $idea3 = new Idea();
        $idea3->setTitle('Write E2E tests with Cypress');
        $idea3->setDescription('Create automated tests covering the user flow from login to creating a new idea.');
        $idea3->setStatus('To Do');
        $manager->persist($idea3);

        $manager->flush();
    }
}
