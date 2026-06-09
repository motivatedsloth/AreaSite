<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Helper\Table;
use App\Repository\MeetingFeedRepository;
use App\Importer\MeetingImporter;

#[AsCommand(
    name: 'app:import-meetings',
    description: 'Import meetings from all active feeds',
)]
class ImportMeetingsCommand extends Command
{
    public function __construct(
        private MeetingFeedRepository $repository,
        private MeetingImporter $importer,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('feed', InputArgument::OPTIONAL, 'Feed to import, if omitted all available feeds will be imported.')
            ->addOption('list', null, InputOption::VALUE_NONE, 'List available feeds.')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $arg1 = $input->getArgument('feed');

        if ($arg1) {
            $feeds = $this->repository->findByName(['name'=>$arg1]);
        }else{
            $feeds = $this->repository->findAll();
        }


        if ($input->getOption('list')) {
            $section = $output->section();
            $table = new Table($section);
            $table->setHeaders(["Name", "Url", "Active"]);
            $table->render();
            foreach($feeds as $feed){
                $table->appendRow([
                    $feed->getName(),
                    $feed->getUrl(),
                    $feed->isActive() ? "*" : ""
                ]);
            }
        }else{
            foreach($feeds as $feed){
                if($feed->isActive()){
                    $io->note(sprintf('Now importing: %s', $feed->getName()));
                    $this->importer->import($feed);
                }
            }
        }

        $io->success('Complete');

        return Command::SUCCESS;
    }
}
