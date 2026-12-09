<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'contact')]
class Contact
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 254)]
    #[Assert\NotBlank]
    #[Assert\Email]
    #[Assert\Length(max: 254)]
    public string $email;

    #[ORM\Column(length: 50)]
    #[Assert\Length(min: 10, max: 50)]
    public string $object;

    #[ORM\Column(type: 'text')]
    #[Assert\Length(min: 10, max: 5000)]
    public string $content;

    #[ORM\Column(name: 'dateOfCreation', type: 'datetime_immutable', columnDefinition: 'TIMESTAMP NOT NULL')]
    public \DateTimeImmutable $dateOfCreation;

    #[ORM\Column(name: 'dateOfUpdate', type: 'datetime_immutable', columnDefinition: 'TIMESTAMP NOT NULL')]
    public \DateTimeImmutable $dateOfUpdate;

    public function __construct()
    {
        $this->dateOfCreation = new \DateTimeImmutable();
        $this->dateOfUpdate = $this->dateOfCreation;
    }
}
