<?php

namespace App\Helper;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mime\Address;
use App\Form\EmailFormType;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\Form;
use Symfony\Component\HttpFoundation\RequestStack;

class UserEmailHelper
{

    public function __construct(
        private EntityManagerInterface $entityManager,
        private FormFactoryInterface $formFactory,
        private RequestStack $requestStack,
        private EmailVerifier $emailVerifier
    ){
    }

    public function editEmail(User $user, Request $request): Form
    {
        $emailOriginal = $user->getEmail();
        $form = $this->formFactory->create(EmailFormType::class);

        $form->get('email')->setData($emailOriginal);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = $form->get('email')->getData();
            
            if($emailOriginal == $email){
                $form->get('email')->addError(new FormError('Email is unchanged. Not saved.'));

            }elseif($this->entityManager->getRepository(User::class)->findOneByEmail($email)){
                $form->get('email')->addError(new FormError('An account with this email address already exists.'));

            }else{
                $this->saveEmail($user, $email);

            }//if unchanged elseif duplicate
        }// if submitted

        return $form;
    }

    public function saveEmail(User $user, string $email){
            $user->setEmail($email);
            $user->setIsVerified(false);
            $this->entityManager->persist($user);
            $this->entityManager->flush();
            $this->requestStack->getSession()->getFlashBag()->add("profile_update", "Check your email to verify this new address");
            // generate a signed url and email it to the user
            $this->emailVerifier->sendEmailConfirmation('app_verify_email', $user,
                (new TemplatedEmail())
                    ->from(new Address('webmaster@area75.org', 'Area 75 Website'))
                    ->to($user->getEmail())
                    ->subject('Please Confirm your Email')
                    ->htmlTemplate('registration/confirmation_email.html.twig')
            );
    }
}
