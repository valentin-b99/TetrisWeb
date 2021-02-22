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
use Symfony\Component\Security\Guard\GuardAuthenticatorHandler;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

use App\Security\LoginFormAuthenticator;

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
     * @Route("/login", name="login")
     * @param AuthenticationUtils $authenticationUtils
     * @return Response
     */
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        //Check if user is already logged in
        if ($this->isGranted('IS_AUTHENTICATED_FULLY') || ($user = $this->getUser()) !== null)
            return $this->redirectToRoute('index');

        // Get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // Retrive the last email entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error
        ]);
    }

    /**
     * @Route("/logout", name="logout")
     */
    public function logout()
    {
        // controller can be blank: it will never be executed!
    }

    /**
     * @Route("/register", name="register")
     * @param Request $request
     * @param UserPasswordEncoderInterface $passwordEncoder
     * @param LoginFormAuthenticator $login
     * @param GuardAuthenticatorHandler $guard
     * @return Response
     */
    public function register(Request $request, UserPasswordEncoderInterface $passwordEncoder, LoginFormAuthenticator $login, GuardAuthenticatorHandler $guard): Response
    {
        //Check if user is already logged in
        if ($this->isGranted('IS_AUTHENTICATED_FULLY') || ($user = $this->getUser()) !== null)
            return $this->redirectToRoute('index');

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

            return $guard->authenticateUserAndHandleSuccess($new_user, $request, $login, 'index');
        }

        return $this->render('default/register.html.twig', array(
            'form' => $form->createView()
        ));
    }

    /**
     * @Route("/scores", name="scores", methods={"GET"})
     * @param Request $request
     * @return Response
     */
    public function scores(Request $request)
    {
        //@TODO
        return MyTools::createJsonResponseObject(true, "TEST");
    }

    /**
     * @Route("/{username}/scores", name="user_scores", methods={"GET","POST"})
     * @param string $username
     * @param Request $request
     * @return Response
     */
    public function user_scores(string $username, Request $request)
    {
        //@TODO
        return MyTools::createJsonResponseObject(true, "Username: $username.");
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
                'label' => "Password: ",
                'constraints' => array(
                    new NotBlank([
                        'message' => 'Please enter a password',
                    ]),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Your password should be at least {{ limit }} characters',
                        // max length allowed by Symfony for security reasons
                        'max' => 4096,
                    ]),
                ),
            ))
            ->add('save', SubmitType::class, array(
                'label' => 'Register'
            ))
            ->getForm();
    }
}
