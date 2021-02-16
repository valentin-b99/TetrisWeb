<?php

namespace App\Controller;

use App\MyTools;
use Symfony\Component\HttpFoundation\Request;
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
     * @Route("/register", name="register")
     */
    public function register(UserPasswordEncoderInterface $passwordEncoder): Response
    {
        $request = Request::createFromGlobals();

        if ($request->getMethod() === 'GET')
            return $this->render('default/register.html.twig');

        //If POST:
        $entityManager = $this->getDoctrine()->getManager();

        $user = new User();
        $user
            ->setUsername($request->get('username'))
            ->setEmail($request->get('email'))
            ->setPassword($passwordEncoder->encodePassword(
                $user,
                $request->get('password')
            ))
            ->setFirstname($request->get('firstname'))
            ->setLastname($request->get('lastname'));

        $entityManager->persist($user);
        $entityManager->flush();

        return MyTools::createJsonResponseObject(true, "Test User Registered Succesfully");
    }
}
