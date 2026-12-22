<?php

namespace App\DataFixtures;

use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\AsciiSlugger;

class AppFixtures extends Fixture
{
    public const UTILISATRICE_ADMIN = 'utilisatriceAdmin';
    public const UTILISATEUR = 'utilisateur';
    public const NB_UTILISATEURS = 50;

    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        //les données aléatoires seront les mêmes à chaque chargement pour faciliter le débogage
        $faker->seed(1234);

        //Utilisatrice admin
        $utilisatriceAdmin = $this->createUtilisateur(
            identifiant: 'salome',
            prenom: 'Salomé',
            nom: 'Admin',
            email: 'admin@deslivresetmoi.com',
            plainPassword: 'admin',
            roles: ['ROLE_ADMIN'],
        );
        $manager->persist($utilisatriceAdmin);
        $this->addReference(self::UTILISATRICE_ADMIN, $utilisatriceAdmin);

        $slugger = new AsciiSlugger();

        //Utilisateurs et utilisatrices lambda
        for ($i = 1; $i <= self::NB_UTILISATEURS; ++$i) {
            $prenom = $faker->firstName();
            $nom = $faker->lastName();

            $base = $slugger->slug($prenom . ' ' . $nom, '.')->lower();
            $identifiant = $base . $i;
            $email = $identifiant . '@deslivresetmoi.com';

            $utilisateur = $this->createUtilisateur(
                identifiant: $identifiant,
                prenom: $prenom,
                nom: $nom,
                email: $email,
                plainPassword: 'abc123',
            );
            $manager->persist($utilisateur);
            $this->addReference(self::UTILISATEUR . $i, $utilisateur);
        }
        $manager->flush();
    }

    //permet de créer un utilisateur en indiquant toutes ses données et éviter de dupliquer du code
    public function createUtilisateur(
        string $identifiant,
        string $prenom,
        string $nom,
        string $email,
        string $plainPassword,
        array $roles = [],
    ): Utilisateur
    {
        $utilisateur = new Utilisateur();
        $utilisateur->setIdentifiant($identifiant);
        $utilisateur->setPrenom($prenom);
        $utilisateur->setNom($nom);
        $utilisateur->setEmail($email);
        $utilisateur->setRoles($roles);
        $utilisateur->setPassword($this->passwordHasher->hashPassword($utilisateur, $plainPassword));

        return $utilisateur;
    }

}
