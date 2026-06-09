<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\EventRepository;
use Symfony\Component\HttpFoundation\Request;

#[Route('/calendar')]
class CalendarController extends AbstractController
{
    #[Route('/', name: 'app_calendar')]
    public function index(EventRepository $repo, Request $request): Response
    {
        $first = new \DateTime($repo->firstYear());
        return $this->render('calendar/index.html.twig', ['first'=>$first, 'current_month'=>$this->monthView($repo, $request->query->get("year", date('Y')), $request->query->get("month", date('m')))]);
    }

    #[Route('/{year}/{month}', name: 'app_calendar_month', requirements: ['year'=>'[0-9]{4}', 'month'=>'[0-9]{1,2}'])]
    public function month(EventRepository $repo, int $year, int $month): Response
    {
        $response = new Response();
        $response->setContent($this->monthView($repo, $year, $month));
        return $response;
    }

    protected function monthView(EventRepository $repo, int $year, int $month)
    {
        $start = new \DateTime();
        $end = new \DateTime();

        $start->setTimestamp(mktime(0,0,0,$month,1,$year));
        $start->sub(new \DateInterval("P". $start->format("w") ."D"));

        $end->setTimestamp(mktime(0,0,0,$month + 1,1,$year));

        return $this->renderView('calendar/month.html.twig', [
            'year'=>$year,
            'month'=>$month,
            'start'=>$start,
            'end'=>$end
        ]);
    }

}
