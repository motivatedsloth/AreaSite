<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\MeetingLocationSearchType;
use App\Entity\MeetingLocation;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\Request;
use App\Importer\MeetingLocationImporter;
use App\Form\MeetingLocationType;
use App\Repository\MeetingLocationRepository;
use App\Repository\MeetingRepository;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/locations')]
class MeetingLocationController extends AbstractController
{
    #[Route('/search', name: 'app_location_search')]
    public function search(): Response
    {
        $form = $this->createForm(MeetingLocationSearchType::class);
        return $this->render('location/search.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/unused', name: 'app_location_unused')]
    #[IsGranted('ROLE_ADMIN')]
    public function unused(MeetingLocationRepository $repo): Response
    {
        $locations = $repo->findLocationsWithoutMeetings();
        return $this->render('location/list.html.twig', [
            'locations' => $locations,
        ]);
    }

    #[Route('/import', name: 'app_location_import')]
    #[IsGranted('ROLE_ADMIN')]
    public function import(Request $request, MeetingLocationImporter $importer): Response
    {
        if($placeid = $request->query->get('placeid')){
            $location = $importer->importPlace($placeid);
            return $this->redirectToRoute('app_location_view', ['id'=>$location->getId()]);
        }
        return $this->render('location/import.html.twig');
    }

    #[Route('/edit/{id}', name: 'app_location_edit')]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(MeetingLocation $location, Request $request, MeetingLocationRepository $repo): Response
    {
        $form = $this->createForm(MeetingLocationType::class, $location);

        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
            $location->setUser($this->getUser());
            $repo->persist($location, true);
            return $this->redirectToRoute('app_location_view', ['id'=>$location->getId()]);
        }

        return $this->render('location/edit.html.twig', [
            'form'=>$form,
            'location' => $location,
        ]);
    }

    #[Route('/view/{id}', name: 'app_location_view')]
    public function view(MeetingLocation $location): Response
    {
        $form = $this->createForm(MeetingLocationSearchType::class);
        return $this->render('location/view.html.twig', [
            'location' => $location,
            'form' => $form
        ]);
    }

    #[Route('/move/{from}/to/{to}', name: 'app_location_change')]
    #[IsGranted('ROLE_ADMIN')]
    public function move(MeetingLocation $from, MeetingLocation $to, MeetingRepository $repo): Response
    {
        $repo->moveMeetings($from, $to);
        return $this->redirectToRoute('app_location_view', ['id' => $from->getId()]);
    }

    #[Route('/delete/{id}', name: 'app_location_delete')]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(MeetingLocation $location, EntityManagerInterface $em): Response
    {
        if(count($location->getMeetings()) == 0){
            $em->remove($location);
            $em->flush();
            $this->addFlash('warning', 'Location deleted.');
            return $this->redirectToRoute('app_location_search');
        }else{
            $repo->persist($location, true);
            $this->addFlash('warning', 'Unable to delete, there are meetings at this location.');
            return $this->redirectToRoute('app_location_view', ['id'=>$location->getId()]);
        }
    }
}
