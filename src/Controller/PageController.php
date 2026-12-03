<?php

namespace App\Controller;

use App\Repository\EquipeRepository;
use App\Repository\ProjetRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use App\Repository\HackathonRepository;
use App\Entity\Hackathon;
use App\Entity\Equipe;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;


class PageController extends AbstractController
{
    #[Route('/', name: 'root')]
    public function home(HackathonRepository $hackathonRepository): Response
    {
        return $this->render('page/root.html.twig', [
            'hackathons' => $hackathonRepository->findAll(),
        ]);
    }

    #[Route('/hackathons', name: 'hackathons')]
    public function hackathons(HackathonRepository $hackathonRepository): Response
    {
        return $this->render('page/hackathons.html.twig', [
            'hackathons' => $hackathonRepository->findAll(),
        ]);
    }

    #[Route('/hackathon/{id}', name: 'hackathons_show', requirements: ['id' => '\d+'])]
    public function show(Hackathon $hackathon): Response
    {
        return $this->render('page/hackathons_show.html.twig', [
            'hackathon' => $hackathon,
        ]);
    }

    #[Route('/equipes', name: 'equipes')]
    public function equipes(EquipeRepository $equipeRepository): Response
    {
        return $this->render('page/equipes.html.twig', [
            'equipes' => $equipeRepository->findAll(),
        ]);
    }

    #[Route('/hackathon/{id}/affectation', name: 'hackathon_affectation', requirements: ['id' => '\d+'])]
    public function affectation(Hackathon $hackathon, Request $request, EquipeRepository $equipeRepository): Response
    {
        $listeEquipes = $equipeRepository->findByHackathon($hackathon->getId());

        $form = $this->createFormBuilder()
            ->add('equipe', EntityType::class, [
                'class' => Equipe::class,
                'label' => 'Équipe : ',
                'choices' => $listeEquipes,
                'choice_label' => 'nom',
                'placeholder' => 'Choisir une équipe',
                'constraints' => [new NotNull()],
            ])
            ->add('enregistrer', SubmitType::class, [
                'label' => 'Enregistrer l’affectation',
            ])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $equipe = $data['equipe'];
            $this->addFlash('success', 'L’affectation concerne l’équipe : ' . $equipe->getNom());

            return $this->redirectToRoute('hackathon_affectation', ['id' => $hackathon->getId()]);
        }

        return $this->render('/page/affectation.html.twig', [
            'hackathon' => $hackathon,
            'form' => $form,
        ]);
    }
}
