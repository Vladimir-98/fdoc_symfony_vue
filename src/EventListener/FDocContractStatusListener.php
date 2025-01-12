<?php

namespace App\EventListener;

use App\Entity\FDocContract;
use App\Entity\FDocContractStatusHistory;
use Doctrine\ORM\Event\LifecycleEventArgs;

class FDocContractStatusListener
{
    public function postUpdate(LifecycleEventArgs $event)
    {
        $fDocContract = $event->getEntity();

        if ($fDocContract instanceof FDocContract) {

            $entityManager = $event->getObjectManager();
            $unitOfWork = $entityManager->getUnitOfWork();
            $changes = $unitOfWork->getEntityChangeSet($fDocContract);

            if (isset($changes['status'])) {

                $oldStatus = $changes['status'][0];
                $newStatus = $changes['status'][1];

                $history = new FDocContractStatusHistory();
                $history
                    ->setContract($fDocContract)
                    ->setOldStatus($oldStatus)
                    ->setNewStatus($newStatus);

                $entityManager->persist($history);
                $entityManager->flush();
            }
        }

    }
}
