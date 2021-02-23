<?php

namespace App\Controller;

use App\Entity\Score;
use App\MyTools;
use App\Repository\ScoreRepository;
use App\Repository\UserRepository;
use Doctrine\DBAL\Types\IntegerType;
use Doctrine\ORM\EntityManagerInterface;
use phpDocumentor\Reflection\Types\Integer;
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
    /** @var EntityManagerInterface $em */
    private $em;

    /** @var UserRepository $userRepository */
    private $userRepository;

    /** @var ScoreRepository $scoreRepository */
    private $scoreRepository;

    /** @var GuardAuthenticatorHandler $guard */
    private $guard;

    /** @var LoginFormAuthenticator $loginFormAuth */
    private $loginFormAuth;

    /** @var UserPasswordEncoderInterface $passwordEncoder */
    private $passwordEncoder;

    /**
     * DefaultController constructor.
     * @param EntityManagerInterface $em
     * @param GuardAuthenticatorHandler $guard
     * @param LoginFormAuthenticator $loginFormAuth
     * @param UserPasswordEncoderInterface $passwordEncoder
     */
    public function __construct(EntityManagerInterface $em,
                                GuardAuthenticatorHandler $guard,
                                LoginFormAuthenticator $loginFormAuth,
                                UserPasswordEncoderInterface $passwordEncoder)
    {
        parent::__construct();
        $this->em = $em;
        $this->userRepository = $em->getRepository(User::class);
        $this->scoreRepository = $em->getRepository(Score::class);
        $this->guard = $guard;
        $this->loginFormAuth = $loginFormAuth;
        $this->passwordEncoder = $passwordEncoder;
    }

    /**
     * @Route("/", name="index")
     */
    public function index(): Response
    {
        return $this->render('default/index.html.twig', [
            'userConnected' => $this->getUser()
        ]);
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
        if ($this->isGranted('IS_AUTHENTICATED_FULLY') || $this->getUser() !== null)
            return $this->redirectToRoute('index');

        // Get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // Retrive the last email entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('default/login.html.twig', [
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
     * @return Response
     */
    public function register(Request $request): Response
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

            $new_user->setPassword($this->passwordEncoder->encodePassword(
                $new_user,
                $new_user->getPassword()
            ));

            $error = null;
            try {
                $this->userRepository->checkUniqueFields($new_user);
                $entityManager->persist($new_user);
                $entityManager->flush();
            } catch (\Exception $e) {
                $error = $e->getMessage();

                return $this->render('default/register.html.twig', array(
                    'form' => $form->createView(),
                    'error' => "Error: " . $error
                ));
            }

            return $this->guard->authenticateUserAndHandleSuccess($new_user, $request, $this->loginFormAuth, 'index');
        }

        return $this->render('default/register.html.twig', array(
            'form' => $form->createView(),
            'error' => null
        ));
    }

    /**
     * All scores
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
     * Get User
     * @Route("/{username}", name="user", methods={"GET","POST"})
     * @param string $username
     * @param Request $request
     * @return Response
     */
    public function user(string $username, Request $request)
    {
        return new Response("TODO");
    }

    /**
     * Get and Add Scores for one User
     * @Route("/{username}/scores", name="user_scores", methods={"GET","POST"})
     * @param string $username
     * @param Request $request
     * @return Response
     */
    public function user_scores(string $username, Request $request)
    {
        //Check if an user is logged in
        /** @var User $user_logged */
        if ($this->isGranted('IS_AUTHENTICATED_FULLY') || ($user_logged = $this->getUser()) !== null)
            return $this->redirectToRoute('index');

        /** @var User $user */
        $user = $this->userRepository->findOneByUsername($username);
        if (!$user)
            return new Response("Cannot find User.", 404);

        if ($request->isMethod("GET")) {
            $context = array(
                'firstname' => $user->getFirstname(),
                'lastname' => $user->getLastname(),
                'scores' => $user->getScores()
            );
            return MyTools::createJsonResponseObject(true, "Username: $username.", $context);
        }

        //Checking if ID's match
        if ($user->getId() !== $user_logged->getId())
            return new Response("You are not allowed to add a Score for another user.", 405);

        $score = new Score();
        $form = $this->createScoreForm($score);
        $form->handleRequest($request);
        $error = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();

            /** @var Score $new_score */
            $new_score = $form->getData();
            $new_score->setUserId($user_logged);

            try {
                $entityManager->persist($new_score);
                $entityManager->flush();
            } catch (\Exception $e) {
                $error = $e->getMessage();
            }

            return new Response("Score added. TMP<br /> Error: $error");
        }
        /*return $this->render('default/scores.html.twig', array(
            'form' => $form->createView(),
            'error' => "Error: " . $error
        ));*/
        return new Response("Add a score here. TMP");
    }

    /**
     * Create a ScoreForm
     * @param Score $score
     * @return FormInterface
     */
    private function createScoreForm(Score $score): FormInterface
    {
        return $this->createFormBuilder($score)
            ->add('score', IntegerType::class, array(
                'required' => true,
                'label' => "Score: ",
                'constraints' => array(new NotBlank())
            ))
            ->add('level', IntegerType::class, array(
                'required' => true,
                'label' => "Level: ",
                'constraints' => array(new NotBlank())
            ))
            ->add('save', SubmitType::class, array(
                'label' => 'Save'
            ))
            ->getForm();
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
                'label' => "Prenom",
                'attr'=>['autocomplete' => 'off'],
                'constraints' => array(
                    new NotBlank([
                        'message' => 'Veuillez entrer un prénom.',
                    ]),
                    new Length([
                        'maxMessage' => 'Votre prénom ne doit pas faire plus de {{ limit }} charactères.',
                        'max' => 20,
                    ]),
                )
            ))
            ->add('lastname', TextType::class, array(
                'required' => true,
                'label' => "Nom",
                'attr'=>['autocomplete' => 'off'],
                'constraints' => array(
                    new NotBlank([
                        'message' => 'Veuillez entrer un nom.',
                    ]),
                    new Length([
                        'maxMessage' => 'Votre nom ne doit pas faire plus de {{ limit }} charactères.',
                        'max' => 20,
                    ]),
                )
            ))
            ->add('username', TextType::class, array(
                'required' => true,
                'label' => "Pseudo",
                'attr'=>['autocomplete' => 'off'],
                'constraints' => array(
                    new NotBlank([
                        'message' => 'Veuillez entrer un pseudo.',
                    ]),
                    new Length([
                        'maxMessage' => 'Votre pseudo ne doit pas faire plus de {{ limit }} charactères.',
                        'max' => 20,
                    ]),
                )
            ))
            ->add('email', TextType::class, array(
                'required' => true,
                'label' => "E-mail",
                'attr'=>['autocomplete' => 'off']
            ))
            ->add('password', PasswordType::class, array(
                'required' => true,
                'label' => "Mot de passe",
                'attr'=>['autocomplete' => 'off'],
                'constraints' => array(
                    new NotBlank([
                        'message' => 'Veuillez entrer un mot de passe.',
                    ]),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Votre mot de passe ne doit pas faire moins de {{ limit }} charactères.',
                        'max' => 42,
                        'maxMessage' => 'Votre mot de passe ne doit pas faire plus de {{ limit }} charactères.',
                    ]),
                ),
            ))
            ->add('save', SubmitType::class, array(
                'label' => "S'enregistrer"
            ))
            ->getForm();
    }
}
