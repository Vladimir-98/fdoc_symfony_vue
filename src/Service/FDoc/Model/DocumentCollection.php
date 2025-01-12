<?php

namespace App\Service\FDoc\Model;

use Doctrine\Common\Collections\ArrayCollection;

class DocumentCollection
{
    private ArrayCollection $documents;

    public function __construct()
    {
        $this->documents = new ArrayCollection();
    }

    public function add(Document $document): self
    {
        $this->documents[] = $document;
        return $this;
    }

    /**
     * @return ArrayCollection
     */
    public function getAll(): ArrayCollection
    {
        return $this->documents;
    }

}



