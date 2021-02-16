<?php

namespace App\Controller;

use App\MyTools;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

// Import the User entity
use App\Entity\User;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface; // Import the Password Encoder Interface

use App\MyAbstractController;

class DefaultController extends MyAbstractController
{
    /**
     * @Route("/", name="index")
     */
    public function index(): Response
    {
        return $this->render('default/index.html.twig');
    }

    /**
     * @Route("/game", name="game")
     */
    public function game(): Response
    {
        return $this->render('default/game.html.twig');
    }

    /**
     * @Route("/register-test", name="register_test")
     */
    public function registertest(UserPasswordEncoderInterface $passwordEncoder): Response
    {
        // Retrieve the entity manager
        $entityManager = $this->getDoctrine()->getManager();
        
        // Create a new user with random data
        $user = new User();
        $user
            ->setUsername("testtest")
            ->setEmail("dev@testris.com")
            ->setPassword($passwordEncoder->encodePassword(
                $user,
                'password'
            ))
            ->setFirstname("Test")
            ->setLastname("Test");
        
        $entityManager->persist($user);
        $entityManager->flush();

        return MyTools::createJsonResponseObject(true, "Test User Registered Succesfully");
    }
}
