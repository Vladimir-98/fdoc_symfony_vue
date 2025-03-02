<?php

namespace App\Response;

use OpenApi\Annotations as OA;

class LoginResponse extends BaseResponse
{
    /**
     * @OA\Property(type="string", default="1985508a91bb528c87b764802e2e46fd17727716881d9d1355481f3caa5d21d4")
     *
     * @var string
     */
    public string $token;

    /**
     * @OA\Property(type="bool", default="false")
     *
     * @var bool
     */
    public bool $isAdmin = false;

    /**
     * @OA\Property(type="integer", default="99")
     *
     * @var int|null
     */
    public ?int $id = null;

    /**
     * @param string $token
     * @param bool $isAdmin
     * @param int|null $id
     * @param bool $status
     * @param string $message
     */
    public function __construct(
        string $token,
        bool $isAdmin,
        ?int $id,
        bool $status,
        string $message
    )
    {
        $this->id = $id;
        $this->token = $token;
        $this->isAdmin = $isAdmin;

        parent::__construct($status, $message);
    }
}