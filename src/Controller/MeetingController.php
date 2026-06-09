<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\GeoCoding\LocationServiceInterface;
use App\Importer\MeetingLocationImporter;
use App\Entity\Meeting;
use App\Entity\DaysTimes;
use App\Entity\MeetingSlug;
use App\Repository\MeetingSlugRepository;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\MeetingRepository;
use App\Twig\AppExtension;
use App\Entity\MeetingLocation;
use App\Form\MeetingType;
use Symfony\Component\String\Slugger\AsciiSlugger;
use App\Repository\MeetingFeedRepository;
use Code4Recovery\Spec;
use App\Form\MeetingSearchType;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\MeetingLocationSearchType;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use App\Entity\District;

#[Route('/meetings')]
class MeetingController extends AbstractController
{
    /** @var float generous area bounds **/
    protected $north = 44.36;
    protected $west = -91.58;
    protected $south = 42.31;
    protected $east = -87.5;

    protected $type_order;
    protected $ignore_types;
    

    public const MI_PER_LAT = 69;
    public const MI_PER_LONG = 50.3;

    public function __construct(
        #[Autowire(param: 'type_order')] array $type_order,
        #[Autowire(param: 'ignore_types')] array $ignore_types,
    ){
        $this->type_order = $type_order;
        $this->ignore_types = $ignore_types;
    }

    #[Route('/', name: 'constellation_meeting_start')]
    public function index(): Response
    {
        return $this->render('meeting/index.html.twig', [
            'controller_name' => 'MeetingController',
        ]);
    }

    #[Route('/position', name: 'constellation_meeting_position')]
    public function position(Request $request, MeetingRepository $repo): Response
    {
        $msg = "";
        $longitude = $request->query->get('longitude', $this->east + $this->west/2);
        $latitude = $request->query->get('latitude', $this->north + $this->south/2);
        if($longitude < $this->west || $longitude > $this->east){
            $longitude = round(($this->east + $this->west)/2, 2);
            $msg = "Your position is outside of Area 75, showing center of the area";
        }
        if($latitude > $this->north || $latitude < $this->south){
            $latitude = round(($this->north + $this->south)/2, 2);
            $msg = "Your position is outside of Area 75, showing center of the area";
        }

        $date = $request->query->get('date', 'now');
        $time = $request->query->get('time', 'now');

        $form = $this->createForm(MeetingSearchType::class);

        return $this->render('meeting/position.html.twig', [
            'msg' => $msg,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'date' => $date,
            'time' => $time,
            'search' => $form,
            'types'=>$repo->savedTypes(),
            'alltypes'=>$this->meetingTypes(),
        ]);
    }

    #[Route('/search', name: 'constellation_meeting_search')]
    public function search(): Response
    {
        $form = $this->createForm(MeetingSearchType::class);
        return $this->render('meeting/search.html.twig', [
            'search' =>$form,
        ]);
    }

    #[Route('/add', name: 'constellation_meeting_add')]
    public function add(): Response
    {
        $this->denyAccessUnlessGranted("ROLE_ADMIN");
        return $this->redirectToRoute('app_location_search');
    }

    #[Route('/fetch', name: 'constellation_meeting_fetch')]
    public function fetch(Request $request, MeetingRepository $repo): Response
    {
        $dt = new \DateTime();
        $date = $request->request->get('date');
        $date = explode("-", $date);
        $dt->setDate(...$date);
        $res = $repo->todaysMeetings($dt);
        return $this->render('meeting/list.html.twig', ['meetings'=>$res]);

        if($request->request->get('online')){
            $res = $repo->findOnline($dt);
        }else{
            $north = $request->request->get('north');
            $south = $request->request->get('south');
            $east = $request->request->get('east');
            $west = $request->request->get('west');

            $res = $repo->findMeetings($north, $south, $east, $west, $dt);
        }

        return $this->render('meeting/list.html.twig', ['meetings'=>$res]);
    }

    #[Route('/view/{id}', name: 'constellation_meeting_view', requirements: ['id' => '\d+'])]
    public function view(Meeting $meeting): Response
    {
        return $this->render('meeting/view.html.twig', [
            "meeting"=>$meeting,
        ]);
    }

    #[Route('/view/{slug}', name: 'constellation_meeting_slug', requirements: ['slug' => '[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*'])]
    public function slug(Meeting $meeting): Response
    {
        return $this->view($meeting);
    }

    #[Route('/edit/{id}', name: 'constellation_meeting_edit', requirements: ['id' => '\d+'])]
    public function edit(Meeting $meeting, Request $request, MeetingRepository $repo): Response
    {
        $this->denyAccessUnlessGranted("ROLE_ADMIN");
        $form = $this->createForm(MeetingType::class, $meeting);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
            if($meeting->isDisbanded()){
                return $this->redirectToRoute('constellation_meeting_delete', ['id'=>$meeting->getId()]);
            }
            $slugger = new AsciiSlugger();
            $meeting->setSlug($slugger->slug($meeting->getName() . "-" . $meeting->getId()));
            $repo->persist($meeting, true);
            $submit = $request->request->get('submit');
            if("Virtual" == $submit){
            }else{
                return $this->redirectToRoute("constellation_meeting_view", ["id"=>$meeting->getId()]);
            }
        }
        return $this->render('meeting/edit.html.twig', [
            "form"=>$form,
            "meeting"=>$meeting,
        ]);
    }

    #[Route('/delete/{id}', name: 'constellation_meeting_delete', requirements: ['id' => '\d+'])]
    public function delete(Meeting $meeting, Request $request, EntityManagerInterface $entityManager): Response
    {
        $location = $meeting->getLocation();
        $this->denyAccessUnlessGranted("ROLE_ADMIN");
        if($request->query->get("confirm", false) == "true"){
            $entityManager->remove($meeting);
            $entityManager->flush();
            return $this->redirectToRoute('app_location_view', ['id'=>$location->getId()]);
        }
        return $this->render("meeting/delete.html.twig", ['meeting'=>$meeting]);
    }

    #[Route('/merge/{meeting}/location/{location}', name: 'constellation_copy_merge', requirements: ['meeting' => '-?\d+', 'location' => '-?\d+'])]
    public function merge(Meeting $meeting, MeetingLocation $location, MeetingRepository $repo): Response
    {
        $this->denyAccessUnlessGranted("ROLE_ADMIN");
        $attrs = $location->getTypes();
        foreach($attrs as $attr){
            $meeting->addType($attr);
        }
        $repo->persist($meeting, true);
        return $this->render('meeting/info.html.twig', ['meeting'=>$meeting]);
    }

    #[Route('/merge/{meeting}/district/{district}', name: 'constellation_copy_district', requirements: ['meeting' => '-?\d+', 'district' => '-?\d+'])]
    public function district(Meeting $meeting, District $district, MeetingRepository $repo): Response
    {
        $this->denyAccessUnlessGranted("ROLE_ADMIN");
        $meeting->addDistrict($district);
        $repo->persist($meeting, true);
        return $this->render('meeting/info.html.twig', ['meeting'=>$meeting]);
    }

    #[Route('/move/{id}', name: 'constellation_meeting_change_location', requirements: ['id' => '\d+'])]
    public function location(Meeting $meeting): Response
    {
        $form = $this->createForm(MeetingLocationSearchType::class);
        $this->denyAccessUnlessGranted("ROLE_ADMIN");
        return $this->render("meeting/move.html.twig", ['meeting'=>$meeting, 'form'=>$form]);
    }

    #[Route('/move/{id}/location/{location}', name: 'constellation_meeting_move', requirements: ['id' => '\d+', 'location' => '-?\d+'])]
    public function move(Meeting $meeting, MeetingLocation $location, MeetingRepository $repo): Response
    {
        $this->denyAccessUnlessGranted("ROLE_ADMIN");
        $meeting->setLocation($location);
        $repo->persist($meeting, true);
        return $this->redirectToRoute("constellation_meeting_view", ["id"=>$meeting->getId()]);
    }

    /**
     * add a new meeting at this location
     */
    #[Route('/location/{location}/add', name: 'constellation_meeting_add', requirements: ['location' => '\d+'])]
    public function addNew(Request $request, MeetingLocation $location, MeetingRepository $repo, MeetingSlugRepository $slugrepo, MeetingFeedRepository $feedrepo): Response
    {
        $this->denyAccessUnlessGranted("ROLE_ADMIN");
        $meeting = new Meeting();
        $form = $this->createForm(MeetingType::class, $meeting);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
            $meeting->setLocation($location);
            $meeting->setSlug(time());
            $repo->persist($meeting, true);
            $slugger = new AsciiSlugger();
            $meeting->setSlug($slugger->slug($meeting->getName() . "-" . $meeting->getId()));
            $repo->persist($meeting, true);
            return $this->redirectToRoute('constellation_meeting_view', ['id' => $meeting->getId()]);

        }
        return $this->render('meeting/addnew.html.twig', [
            'form' => $form,
        ]);
    }

    public function meetingTypes(){
        $spec = new Spec();
        $specs = $spec->getTypesByLanguage('en');
        $ret = [];
        foreach($this->type_order as $tp){
            $ret[$tp] = $specs[$tp];
        }
        $ignore_types = $this->ignore_types;
        foreach($specs as $key=>$val){
            if(array_search($key, $ignore_types) === false){
                $ret[$key] = $specs[$key];
            }
        }
        return $ret;
    }

}
