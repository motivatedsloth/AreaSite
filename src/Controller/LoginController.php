<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Core\Security;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Google\Client;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use App\Exception\InvalidOauthException;

/** LoginController **/
class LoginController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function index(AuthenticationUtils $authenticationUtiles): Response
    {
        $error = $authenticationUtiles->getLastAuthenticationError();

        $username = $authenticationUtiles->getLastUsername();

        return $this->render('login/index.html.twig', [
            'error'=>$error,
            'last_username'=>$username
        ]);
    }

    #[Route('/logout', name: 'app_logout', methods: ['GET'])]
    public function logout(AuthenticationUtils $authenticationUtiles): Response
    {
    }

    #[Route('/oauth', name: 'app_oauth_google')]
    public function google(Client $client): Response
    {
        $client->setRedirectUri($this->generateUrl('app_process_google', [], UrlGeneratorInterface::ABSOLUTE_URL));
        return $this->redirect($client->createAuthUrl());
    }

    #[Route('/process', name: 'app_process_google')]
    public function process(Client $client, Request $request, EntityManagerInterface $manager, Security $security): Response
    {
        //reject if already logged in
        if($this->getUser()){
            throw $this->createAccessDeniedException("You must log out before attempting to login");
        }

        $session = $request->getSession();
        $repo = $manager->getRepository(User::class);

        if($code = $request->query->get('code')){
            $client->setRedirectUri($this->generateUrl('app_process_google', [], UrlGeneratorInterface::ABSOLUTE_URL));
            $token = $client->fetchAccessTokenWithAuthCode($code);
            $session->set('id_token', $token);
        }

        if($token = $session->get('id_token')){
            $client->setAccessToken($token);
            $info = $client->verifyIdToken();
            if($user = $repo->findOneByEmail($info['email'])){
                if($user->isLocked()){
                    $this->addFlash('success', 'This account is locked, please contact the Area 75 Technology Committee');
                    return $this->redirectToRoute('app_home');
                }
                $user->setIsVerified(true);
            }else{
                $user = new User();
                $user->setEmail($info['email']);
                $user->setFullName($info['name']);
                $user->setIsVerified(true);
            };
            $user->setLastLogin(new \DateTimeImmutable());
            $repo->save($user, true);
            $security->login($user, 'form_login');
            $this->addFlash('success', 'Successfully logged in as ' . $user->getEmail());
            return $this->redirectToRoute('app_home');
        }

        throw new InvalidOauthException("Invalid code or token");
    }
}
