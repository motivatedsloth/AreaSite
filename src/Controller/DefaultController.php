<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\UserRepository;
use App\Repository\MeetingRepository;
use App\Entity\MeetingGuideListing;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class DefaultController extends AbstractController
{
    #[Route('/feed.php', name: 'app_meeting_feed')]
    public function fetch(MeetingRepository $repo, UrlGeneratorInterface $url): Response
    {
        $feed = $repo->findAll();
        $ret = [];
        foreach($feed as $mtg){
            $ret[] = new MeetingGuideListing($mtg, $url);
        }
        return $this->json($ret);
    }
    
    /**
     * route to catch bookmarks with old url and redirect to new meeting start page
     */
    #[Route('/meetings.html', name: 'app_meeting_orig')]
    public function oldurl(): Response
    {
		return $this->redirectToRoute("constellation_meeting_start");
    }

    /**
     * @Route("/", name="app_default")
     */
	public function indexAction(): Response
	{
		return $this->redirectToRoute("constellation_meeting_start");
	}

    /**
     * @Route("/home", name="app_home")
     */
	public function homeAction(): Response
	{
        $incs = get_included_files();
		return $this->render('index.html.twig', ['files'=>$incs]);
	}

    /**
     * @Route("/repo", name="app_repo")
     */
    public function userAction(UserRepository $repo): Response
    {

		return $this->render('ConstellationUserBundle::user.html.twig');

	}
	
	public function meetingsAction(){

		return $this->redirect('http://mtg.area75.org/meetings.html');
		return $this->render('ConstellationAreaBundle::meetings.html.twig');

	}
	
	public function businessAction(){

		return $this->render('ConstellationAreaBundle::business.html.twig');

	}
	
	public function formsAction(){
		$repo = $this->getDoctrine()->getRepository('ConstellationPageBundle:Page');
		$res = $repo->findBy(array( 'type'=>3 ));
		return $this->render('ConstellationAreaBundle::forms.html.twig', array('forms'=>$res));
	}

    public function exitAction(Request $request){
      return $this->render('ConstellationAreaBundle::exit.html.twig', array('url'=>$request->query->get('link')));
    }

}
