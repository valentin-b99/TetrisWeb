<?php

namespace App\Controller;

use App\MyTools;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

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
        $user = new User();
        $form = $this->createUserForm($user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();

            /** @var User $new_user */
            $new_user = $form->getData();

            $new_user->setPassword($passwordEncoder->encodePassword(
                $new_user,
                $new_user->getPassword()
            ));

            $entityManager->persist($new_user);
            $entityManager->flush();

            //@TODO: Login
            return $this->redirectToRoute('index');
        }

        return $this->render('default/register.html.twig', array(
            'form' => $form->createView()
        ));
    }

    /**
     * Create an UserForm
     * @param User $user
     * @return FormInterface
     */
    private function createUserForm(User $user): FormInterface
    {
        return $this->createFormBuilder($user)
            ->add('firstname', TextType::class, array(
                'required' => true,
                'label' => "Firstname: "
            ))
            ->add('lastname', TextType::class, array(
                'required' => true,
                'label' => "Lastname: "
            ))
            ->add('username', TextType::class, array(
                'required' => true,
                'label' => "Username: "
            ))
            ->add('email', TextType::class, array(
                'required' => true,
                'label' => "E-mail: "
            ))
            ->add('password', PasswordType::class, array(
                'required' => true,
                'label' => "Password: "
            ))
            ->add('save', SubmitType::class, array(
                'label' => 'Register'
            ))
            ->getForm();
    }

    /**
     * @Route("/register", name="register")
     */
    /*public function register(UserPasswordEncoderInterface $passwordEncoder): Response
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
    }*/
}
