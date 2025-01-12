<?php

namespace App\Command;

use App\Service\FDocService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class SetWebhooksFDocCommand extends Command
{
    protected static $defaultName = 'app:set-webhooks-fdoc';
    protected static $defaultDescription = 'Add a short description for your command';

    private FDocService $fDocService;
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em, FDocService $fDocService)
    {
        $this->em = $em;
        $this->fDocService = $fDocService;

        parent::__construct();
    }

    protected function configure()
    {
        $this
            ->setDescription('Set webhooks')
            ->setHelp('Set webhooks');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln(date('Y-m-d H:i:s'));

        $output->writeln($this->fDocService->setWebhooks());

        return Command::SUCCESS;
    }
}
