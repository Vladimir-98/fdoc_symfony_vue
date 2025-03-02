<?php

namespace App\Response;

use OpenApi\Annotations as OA;

class IdResponse extends BaseResponse
{
    /**
     * @OA\Property(type="integer", default="99")
     *
     * @var int|null
     */
    public ?int $id = null;

    /**
     * @param int|null $id
     * @param bool $status
     * @param string $message
     */
    public function __construct(
        ?int $id,
        bool $status,
        string $message
    )
    {
        $this->id = $id;
        parent::__construct($status, $message);
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param int|null $id
     * @return IdResponse
     */
    public function setId(?int $id): self
    {
        $this->id = $id;

        return $this;
    }

}