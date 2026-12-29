<?php

namespace App\DataFixtures;

use App\Entity\Amitie;
use App\Entity\Utilisateur;
use App\Enum\StatutAmitie;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AmitieFixtures extends Fixture implements DependentFixtureInterface
{
    public const UTILISATEUR = 'utilisateur_';
    private const MIN_DEMANDES = 2;
    private const MAX_DEMANDES = 10;
    private const AMITIE_ACCEPTEE = 75;

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(9012);

        // indice 0 : salome / indice 1 à 50 : utilisateur1 à utilisateur50
        $utilisateurs = [
            $this->getReference(AppFixtures::UTILISATRICE_ADMIN,
                Utilisateur::class),
        ];

        for ($i = 1; $i <= AppFixtures::NB_UTILISATEURS; $i++) {
            $utilisateurs[] = $this->getReference(AppFixtures::UTILISATEUR . $i,
                Utilisateur::class);
        }

        // paires déjà créées, quel que soit le sens : "plusPetitIndice — plusGrandIndice"
        $paires = [];

        // crée une amitié si elle est valide, renvoie false sinon (même personne ou paire déjà prise)
        $ajouterAmitie = function (int $demandeur, int $destinataire, StatutAmitie $statut) use ($manager,
            $utilisateurs, $faker, &$paires): bool {
            $cle = min($demandeur, $destinataire) . '_' . max($demandeur, $destinataire);
            if ($demandeur === $destinataire || isset($paires[$cle])) {
                return false;
            }
            $paires[$cle] = true;

            $date = DateTimeImmutable::createFromInterface($faker->dateTimeBetween(' -6 months',
                'now'));

            $manager->persist($this->createAmitie(
                $utilisateurs[$demandeur],
                $utilisateurs[$destinataire],
                $statut,
                $date,
            ));

            return true;
        };

        // scénarios fixes pour salome (indice 0)
        $ajouterAmitie(0, 1, StatutAmitie::ACCEPTEE);   // demande envoyée et acceptée
        $ajouterAmitie(0, 2, StatutAmitie::ACCEPTEE);   // demande envoyée et acceptée
        $ajouterAmitie(3, 0, StatutAmitie::ACCEPTEE);   // demande reçue et acceptée
        $ajouterAmitie(4, 0, StatutAmitie::EN_ATTENTE); // demande reçue à accepter ou refuser
        $ajouterAmitie(0, 5, StatutAmitie::EN_ATTENTE); // demande envoyée en attente

        // chaque utilisateur envoie 2 à 6 demandes
        for ($a = 0; $a <= AppFixtures::NB_UTILISATEURS; $a++) {
            $nombre = $faker->numberBetween(self::MIN_DEMANDES, self::MAX_DEMANDES);
            $creees = 0;
            $essais = 0;

            while ($creees < $nombre && $essais < 50) {
                $essais++;
                $b = $faker->numberBetween(0, AppFixtures::NB_UTILISATEURS);
                $statut = $faker->boolean(self::AMITIE_ACCEPTEE) ? StatutAmitie::ACCEPTEE
                    : StatutAmitie::EN_ATTENTE;

                if($ajouterAmitie($a, $b, $statut)) {
                    $creees++;
                }
            }
        }

        $manager->flush();
    }

    private function createAmitie(
        Utilisateur $demandeur,
        Utilisateur $destinataire,
        StatutAmitie $statut,
        DateTimeImmutable $date,
    ): Amitie {
        $amitie = new Amitie();
        $amitie->setDemandeur($demandeur);
        $amitie->setDestinataire($destinataire);
        $amitie->setStatut($statut);
        $amitie->setDateDemande($date);

        return $amitie;
    }

    public function getDependencies(): array
    {
        return [AppFixtures::class];
    }
}
