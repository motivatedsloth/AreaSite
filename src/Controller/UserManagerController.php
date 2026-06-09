<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Helper\UserEmailHelper;
use SymfonyCasts\Bundle\ResetPassword\ResetPasswordHelperInterface;
use SymfonyCasts\Bundle\ResetPassword\Controller\ResetPasswordControllerTrait;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Security\EmailVerifier;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mime\Address;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Repository\UserRepository;

#[Route('/user')]
#[IsGranted('ROLE_ADMIN')]
class UserManagerController extends AbstractController
{
    
    use ResetPasswordControllerTrait;

    public function __construct(
        private ResetPasswordHelperInterface $resetPasswordHelper,
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('/manager', name: 'app_user_admin_manager')]
    public function index(): Response
    {
        return $this->render('user_manager/index.html.twig');
    }

    #[Route('/search', name: 'app_user_admin_search')]
    public function search(Request $request): Response
    {
        $search = $request->query->get("q");
        $repo = $this->entityManager->getRepository(User::class);
        $res = [];

        $users = $repo->findByEmailSearch($search);
        foreach($users as $user){
            $res[] = $this->user($user);
        }
        return $this->json($res);
    }

    #[Route('/{id}/password', name: 'app_user_admin_password', requirements: ['id' => '\d+'])]
    public function edit(Request $request, User $user, UserRepository $repository, UserPasswordHasherInterface $hasher): Response
    {
        $form = $this->createForm(TextType::class, null, [
            'constraints' => [
                new Length([
                    'min' => 6,
                    'minMessage' => 'The password should be at least {{ limit }} characters',
                ])
            ],
            'label' => false
        ]);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
            // Encode(hash) the plain password, and set it.
            $encodedPassword = $hasher->hashPassword(
                $user,
                $form->getData()
            );

            $user->setPassword($encodedPassword);
            $repository->save($user, true);
            return new Response("", 204);
        }
        return $this->render("user_manager/simple_form.html.twig", ['form'=>$form]);
        
    }

    #[Route('/{id}/email', name: 'app_user_admin_email', requirements: ['id'=> '\d+'])]
    public function email(User $user, Request $request, UserEmailHelper $emailHelper): Response
    {
        $form = $emailHelper->editEmail($user, $request);
        return $this->render('profile/email.html.twig', [
            'emailForm' => $form->createView(),
        ]);
    }

    #[Route('/{id}/verify', name: 'app_user_admin_verify')]
    public function verify(User $user, EmailVerifier $verifier): Response
    {
    // generate a signed url and email it to the user
    $verifier->sendEmailConfirmation('app_verify_email', $user,
        (new TemplatedEmail())
            ->from(new Address('webmaster@area75.org', 'Area 75 Website'))
            ->to($user->getEmail())
            ->subject('Please Confirm your Email')
            ->htmlTemplate('registration/confirmation_email.html.twig')
    );
        return new Response("A new email confirmation link has been sent to " . $user->getEmail(), 200);
    }

    #[Route('/{id}/lock', name: 'app_user_admin_lock')]
    public function lock(User $user, EntityManagerInterface $manager): Response
    {
        $user->setLocked(!$user->isLocked());
        $manager->flush();
        return $this->json($this->user($user));
    }

    private function user($user){
        return [
                "id"=>$user->getEmail() ,
                "name"=>$user->getFullName(),
                "status"=>[
                    "locked"=>$user->isLocked(),
                    "verified"=>$user->isVerified(),
                ],
                "actions"=>[
                    "email"=>$this->generateUrl('app_user_admin_email', ['id'=>$user->getId()]),
                    "lock"=>$this->generateUrl('app_user_admin_lock', ['id'=>$user->getId()]),
                    "verify"=>$this->generateUrl('app_user_admin_verify', ['id'=>$user->getId()]),
                    "password"=>$this->generateUrl('app_user_admin_password', ['id'=>$user->getId()]),
                ]
            ] ;
    }
}
