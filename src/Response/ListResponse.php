<?php


namespace App\Response;

use OpenApi\Annotations as OA;

class ListResponse extends BaseResponse
{

    /**
     * @OA\Property(type="string", default="Название таблицы")
     *
     * @var string
     */
    public string $title;

    /**
     * @OA\Property(
     *     type="array",
     *     @OA\Items(
     *         type="object",
     *         @OA\Property(property="key", type="string", example="id"),
     *         @OA\Property(property="name", type="string", example="name")
     *     )
     * )
     *
     * @var array
     */
    public array $columns;

    /**
     * @OA\Property(
     *     type="array",
     *     @OA\Items(
     *         type="object",
     *         @OA\Property(property="id", type="string", example="1"),
     *         @OA\Property(property="name", type="string", example="name")
     *     )
     * )
     *
     * @var array
     */
    public array $items;

    /**
     * @OA\Property(type="integer", default=15)
     *
     * @var int
     */
    public int $total;

    /**
     * @param bool $status
     * @param string $message
     * @param array $columns
     * @param array $items
     * @param string $title
     * @param int $total
     */
    public function __construct(
        bool $status,
        string $message,
        array $columns,
        array $items,
        string $title,
        int $total
    )
    {
        $this->title = $title;
        $this->columns = $columns;
        $this->items = $items;
        $this->total = $total;
        parent::__construct($status, $message);
    }

}