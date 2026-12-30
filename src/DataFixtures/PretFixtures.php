<?php

namespace App\DataFixtures;

use App\Entity\Exemplaire;
use App\Entity\Pret;
use App\Entity\Utilisateur;
use App\Enum\StatutAmitie;
use App\Enum\StatutExemplaire;
use App\Repository\AmitieRepository;
use App\Repository\ExemplaireRepository;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class PretFixtures extends Fixture implements DependentFixtureInterface
{
    // seuils probabilité pour un tirage allant de 0 à 99 :
    // de 0 à 19 → prêt en cours (20%)
    // de 20 à 39 → prêt terminé (20%)
    // après pas de prêt (60%)
    private const PROBA_PRET_EN_COURS = 20;
    private const PROBA_PRET_TERMINE = 20;

    public function __construct(
        private readonly ExemplaireRepository $exemplaireRepository,
        private readonly AmitieRepository $amitieRepository
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(3456);

        //amis acceptés : [idUtilisateur => [Utilisateur, ...]], dans les deux sens
        $amis = [];
        foreach ($this->amitieRepository->findBy(['statut' => StatutAmitie::ACCEPTEE]) as $amitie) {
            $demandeur = $amitie->getDemandeur();
            $destinataire = $amitie->getDestinataire();
            $amis[$demandeur->getId()][] = $destinataire;
            $amis[$destinataire->getId()][] = $demandeur;
        }

        // exemplaires déjà utilisés par un scénario fixe : le tirage aléatoire les ignore
        $exemplaireTraites = [];

        // scénarios fixes pour salome (amies de salome : utilisateur1 et utilisateur2 voir AmitieFixtures)
        $salome = $this->getReference(AppFixtures::UTILISATRICE_ADMIN, Utilisateur::class);
        $utilisateur1 = $this->getReference(AppFixtures::UTILISATEUR . 1, Utilisateur::class);
        $utilisateur2 = $this->getReference(AppFixtures::UTILISATEUR . 2, Utilisateur::class);

        $exemplairesSalome = $this->exemplaireRepository->findBy(['proprietaire' => $salome]);
        $exemplairesUtilisateur2 = $this->exemplaireRepository->findBy(['proprietaire' => $utilisateur2]);

        // 1. salome prête un livre à utilisateur1 (en cours, dans les temps)
        $manager->persist($this->createPret(
            $exemplairesSalome[0],
            $utilisateur1,
            new DateTimeImmutable('-5 days'),
            new DateTimeImmutable('+16 days'),
        ));

        // 2. salome emprunte un livre à utilisateur2 (en cours, en retard)
        $manager->persist($this->createPret(
            $exemplairesUtilisateur2[0],
            $salome,
            new DateTimeImmutable('-25 days'),
            new DateTimeImmutable('-4 days'),
        ));

        // 3. salome a prêté un autre livre à utilisateur2 (terminé : historique)
        $manager->persist($this->createPret(
            $exemplairesSalome[1],
            $utilisateur2,
            new DateTimeImmutable('-3 months'),
            new DateTimeImmutable('-3 months + 21 days'),
            new DateTimeImmutable('-3 months + 18 days'),
        ));

        $exemplaireTraites[$exemplairesSalome[0]->getId()] = true;
        $exemplaireTraites[$exemplairesUtilisateur2[0]->getId()] = true;
        $exemplaireTraites[$exemplairesSalome[1]->getId()] = true;

        // prêts aléatoires
        foreach ($this->exemplaireRepository->findAll() as $exemplaire) {
            if (isset($exemplaireTraites[$exemplaire->getId()])) {
                continue;
            }

            $amisDuProprietaire = $amis[$exemplaire->getProprietaire()->getId()] ?? [];
            if ($amisDuProprietaire === []) {
                continue;
            }

            $tirage = $faker->numberBetween(0, 99);
            $emprunteur = $faker->randomElement($amisDuProprietaire);
            $duree = $faker->randomElement([14, 21, 30]);

            if ($tirage < self::PROBA_PRET_EN_COURS) {
                //prêt en cours : certains sont en retard, d'autre non
                $dateDebut = DateTimeImmutable::createFromInterface($faker->dateTimeBetween('-30 days',
                    '-1 days'));
                $manager->persist($this->createPret(
                    $exemplaire,
                    $emprunteur,
                    $dateDebut,
                    $dateDebut->modify('+' . $duree . ' days'),
                ));
            } elseif ($tirage <self::PROBA_PRET_EN_COURS + self::PROBA_PRET_TERMINE) {
                // prêt terminé : rendu un peu avant ou après la date prévue
                $dateDebut = DateTimeImmutable::createFromInterface($faker->dateTimeBetween('-6 months',
                    '-2 months'));
                $dateFin = $dateDebut->modify('+' . $faker->numberBetween(3, $duree + 7) . ' days');
                $manager->persist($this->createPret(
                    $exemplaire,
                    $emprunteur,
                    $dateDebut,
                    $dateDebut->modify('+' . $duree . ' days'),
                    $dateFin,
                ));
            }
        }

        $manager->flush();
    }

    // un prêt sans date de fin est en cours : l'exemplaire passe alors à EMPRUNTE
    private function createPret(
        Exemplaire $exemplaire,
        Utilisateur $emprunteur,
        DateTimeImmutable $dateDebut,
        DateTimeImmutable $dateRetourPrevu,
        ?DateTimeImmutable $dateFin = null,
    ): Pret {
        $pret = new Pret();
        $pret->setExemplaire($exemplaire);
        $pret->setEmprunteur($emprunteur);
        $pret->setDateDebut($dateDebut);
        $pret->setDateRetourPrevue($dateRetourPrevu);
        $pret->setDateFin($dateFin);

        if ($dateFin === null) {
            $exemplaire->setStatut(StatutExemplaire::EMPRUNTE);
        }

        return $pret;
    }

    public function getDependencies(): array
    {
        return [ExemplaireFixtures::class, AmitieFixtures::class];
    }
}
