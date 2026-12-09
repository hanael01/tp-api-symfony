<?php

namespace App\Controller;

use App\Entity\Contact;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ContactController extends AbstractController
{
    #[Route('/', name: 'homepage', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json(['message' => 'API de contacts']);
    }

    // POST : créer un contact.
    #[Route('/contact', name: 'contact_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, ValidatorInterface $validator): JsonResponse
    {
        $contact = new Contact();
        $error = $this->validatePayload($request, $contact, $validator);
        if ($error !== null) {
            return $error;
        }

        // Rate limit : chercher le dernier contact avec cet email.
        $repository = $em->getRepository(Contact::class);
        $lastContact = $repository->findOneBy(
            ['email' => $contact->email],
            ['dateOfCreation' => 'DESC']
        );

        if ($lastContact !== null) {
            $seconds = time() - $lastContact->dateOfCreation->getTimestamp();
            if ($seconds < 60) {
                return $this->json(['error' => 'Veuillez attendre une minute.'], 429);
            }
        }

        $contact->dateOfCreation = new \DateTimeImmutable();
        $contact->dateOfUpdate = $contact->dateOfCreation;
        $em->persist($contact);
        $em->flush();

        return $this->json($this->contactToArray($contact), 201);
    }

    // GET : chercher un contact par son id.
    #[Route('/contact/{id}', name: 'contact_get', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function getContact(int $id, EntityManagerInterface $em): JsonResponse
    {
        $contact = $em->getRepository(Contact::class)->find($id);
        if ($contact === null) {
            return $this->json(['error' => 'Contact introuvable.'], 404);
        }

        return $this->json($this->contactToArray($contact), 200);
    }

    // PATCH : modifier un contact existant.
    #[Route('/contact/{id}', name: 'contact_update', requirements: ['id' => '\d+'], methods: ['PATCH'])]
    public function update(int $id, Request $request, EntityManagerInterface $em, ValidatorInterface $validator): JsonResponse
    {
        $contact = $em->getRepository(Contact::class)->find($id);
        if ($contact === null) {
            return $this->json(['error' => 'Contact introuvable.'], 404);
        }

        $newContact = new Contact();
        $error = $this->validatePayload($request, $newContact, $validator);
        if ($error !== null) {
            return $error;
        }

        $contact->email = $newContact->email;
        $contact->object = $newContact->object;
        $contact->content = $newContact->content;
        $contact->dateOfUpdate = new \DateTimeImmutable();
        $em->flush();

        return $this->json($this->contactToArray($contact), 200);
    }

    // Vérification des champs pour POST et PATCH.
    private function validatePayload(Request $request, Contact $contact, ValidatorInterface $validator): ?JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
            return $this->json(['error' => 'JSON invalide.'], 400);
        }

        foreach (['email', 'object', 'content'] as $field) {
            if (!isset($data[$field]) || !is_string($data[$field])) {
                return $this->json(['error' => 'Champ invalide : '.$field], 422);
            }
        }

        $contact->email = $data['email'];
        $contact->object = $data['object'];
        $contact->content = $data['content'];

        $errors = $validator->validate($contact);
        if (count($errors) > 0) {
            return $this->json(['error' => $errors[0]->getMessage()], 422);
        }

        return null;
    }

    // Les données à renvoyer en JSON.
    private function contactToArray(Contact $contact): array
    {
        return [
            'id' => $contact->id,
            'email' => $contact->email,
            'object' => $contact->object,
            'content' => $contact->content,
            'dateOfCreation' => $contact->dateOfCreation->format('c'),
            'dateOfUpdate' => $contact->dateOfUpdate->format('c')
        ];
    }
}
