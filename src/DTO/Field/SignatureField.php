<?php

namespace ComCompany\YousignBundle\DTO\Field;

class SignatureField extends Field
{
    public int $x;
    public int $y;
    public int $width;
    public int $height;
    /** @var array<string, mixed> */
    public ?array $display = null;

    public function __construct(
        int $x,
        int $y,
        int $page,
        string $type,
        int $width,
        int $height,
        ?bool $detailed = false
    ) {
        parent::__construct($page, $type);
        $this->x = $x;
        $this->y = $y;
        $this->width = $width;
        $this->height = $height;
        if (null !== $detailed) {
            $this->display = [
                'layout' => 'detailed',
                'options' => [
                    'date_format' => 'dd/MM/yyyy',
                    'time_format' => 'HH:mm',
                    'show_timezone' => false,
                    'show_email' => false,
                ],
            ];
        }
    }

    public function toArray(): array
    {
        return array_merge(
            parent::toArray(),
            get_object_vars($this),
        );
    }
}
