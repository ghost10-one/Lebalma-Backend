<?php
// src/DataFixtures/AppFixtures.php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Customer;
use App\Entity\Product;
use App\Entity\CreditSale;
use App\Entity\Installment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // 1. Créer des utilisateurs
        $users = $this->createUsers($manager);
        
        // 2. Créer des produits
        $products = $this->createProducts($manager);
        
        // 3. Créer des clients
        $customers = $this->createCustomers($manager);
        
        // 4. Créer des ventes à crédit avec échéanciers
        $this->createCreditSales($manager, $customers, $products);

        $manager->flush();
    }

    private function createUsers(ObjectManager $manager): array
    {
        $users = [];

        // Agent 1
        $user1 = new User();
        $user1->setEmail('agent@lebalma.com');
        $user1->setPassword($this->passwordHasher->hashPassword($user1, 'password123'));
        $user1->setRoles(['ROLE_USER', 'ROLE_AGENT']);
        $manager->persist($user1);
        $users[] = $user1;

        // Admin
        $admin = new User();
        $admin->setEmail('admin@lebalma.com');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $admin->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
        $manager->persist($admin);
        $users[] = $admin;

        // Agent 2
        $user2 = new User();
        $user2->setEmail('agent2@lebalma.com');
        $user2->setPassword($this->passwordHasher->hashPassword($user2, 'password123'));
        $user2->setRoles(['ROLE_USER', 'ROLE_AGENT']);
        $manager->persist($user2);
        $users[] = $user2;

        return $users;
    }

    private function createProducts(ObjectManager $manager): array
    {
        $productsData = [
            ['Samsung Galaxy A54', 250000],
            ['iPhone 13', 450000],
            ['iPhone 14 Pro', 650000],
            ['Xiaomi Redmi Note 12', 150000],
            ['Samsung Galaxy S23', 550000],
            ['Réfrigérateur LG', 350000],
            ['Machine à laver Samsung', 280000],
            ['Télévision Samsung 55"', 400000],
            ['Climatiseur LG', 320000],
            ['Laptop HP', 380000],
            ['Laptop Dell', 420000],
            ['iPad Air', 380000],
            ['AirPods Pro', 85000],
            ['Samsung Watch', 120000],
            ['PlayStation 5', 450000],
            ['Xbox Series X', 430000],
            ['Enceinte Bluetooth JBL', 60000],
            ['Appareil photo Canon', 300000],
            ['Casque audio Bose', 150000],
            ['Routeur WiFi TP-Link', 40000],
            ['Clé USB 128GB', 15000],
            ['Disque dur externe 1TB', 60000],
            ['Écran PC 27"', 200000],
            ['Souris gaming Logitech', 30000],
            ['Clavier mécanique Corsair', 80000],
            ['Webcam Logitech', 50000],
            ['Microphone Blue Yeti', 120000],
            ['Trépied Manfrotto', 90000],
            ['Drone DJI Mini 2', 550000],
            ['Montre connectée Fitbit', 130000],
        ];

        $products = [];
        foreach ($productsData as [$nom, $prix]) {
            $product = new Product();
            $product->setNom($nom);
            $product->setPrix($prix);
            $manager->persist($product);
            $products[] = $product;
        }

        return $products;
    }

    private function createCustomers(ObjectManager $manager): array
    {
        $customersData = [
            ['Amadou Diallo', '771234567'],
            ['Fatou Sall', '775678901'],
            ['Mamadou Ba', '776543210'],
            ['Aïssatou Ndiaye', '778901234'],
            ['Ousmane Sy', '773456789'],
            ['Khady Diop', '774567890'],
            ['Moussa Fall', '779012345'],
            ['Mariama Sarr', '772345678'],
            ['Ibrahima Kane', '776789012'],
            ['Coumba Wade', '775432109'],
            ['Cheikh Thiam', '771098765'],
            ['Ndèye Gueye', '774321098'],
            ['Boubacar Cissé', '777654321'],
            ['Seynabou Diagne', '773210987'],
            ['Alioune Mbaye', '778765432'],
            ['Ramatoulaye Faye', '772109876'],
            ['Modou Diouf', '776543219'],
            ['Awa Camara', '775432108'],
            ['Babacar Seck', '779876543'],
            ['Binta Touré', '774321097'],
        ];

        $customers = [];
        foreach ($customersData as [$nom, $telephone]) {
            $customer = new Customer();
            $customer->setNom($nom);
            $customer->setTelephone($telephone);
            $manager->persist($customer);
            $customers[] = $customer;
        }

        return $customers;
    }

    private function createCreditSales(ObjectManager $manager, array $customers, array $products): void
    {
        $periodicites = ['weekly', 'monthly'];
        $statuts = ['en cours', 'en retard', 'payé'];

        // Créer 30 ventes aléatoires
        for ($i = 0; $i < 30; $i++) {
            $customer = $customers[array_rand($customers)];
            $product = $products[array_rand($products)];
            
            $montantTotal = $product->getPrix();
            $montantAcompte = $montantTotal * (rand(10, 30) / 100); // 10-30% d'acompte
            
            $periodicite = $periodicites[array_rand($periodicites)];
            
            // Date acompte entre -60 et -10 jours
            $daysAgo = rand(10, 60);
            $dateAcompte = (new \DateTimeImmutable())->modify("-{$daysAgo} days");

            $creditSale = new CreditSale();
            $creditSale->setCustomer($customer);
            $creditSale->setProduct($product);
            $creditSale->setMontantTotal($montantTotal);
            $creditSale->setMontantAcompte($montantAcompte);
            $creditSale->setPeriodicite($periodicite);
            $creditSale->setDateAcompte($dateAcompte);
            $creditSale->setStatut($statuts[array_rand($statuts)]);

            // Générer les échéances
            $this->generateInstallments($creditSale, $manager);

            $manager->persist($creditSale);
        }
    }

    private function generateInstallments(CreditSale $creditSale, ObjectManager $manager): void
    {
        $resteAPayer = $creditSale->getMontantTotal() - $creditSale->getMontantAcompte();
        $nombreEcheances = rand(3, 6); // Entre 3 et 6 échéances
        $montantParEcheance = $resteAPayer / $nombreEcheances;

        $dateEcheance = $creditSale->getDateAcompte();

        for ($i = 0; $i < $nombreEcheances; $i++) {
            // Calculer la date de chaque échéance
            if ($creditSale->getPeriodicite() === 'weekly') {
                $dateEcheance = $dateEcheance->modify('+1 week');
            } else { // monthly
                $dateEcheance = $dateEcheance->modify('+1 month');
            }

            $installment = new Installment();
            $installment->setCreditSale($creditSale);
            $installment->setMontant($montantParEcheance);
            $installment->setDateEcheance($dateEcheance);

            // Simuler des paiements réalistes
            $now = new \DateTimeImmutable();
            if ($dateEcheance < $now) {
                // Échéance passée : 70% de chance d'être payée
                $isPaid = rand(1, 100) <= 70;
                $installment->setPaye($isPaid);
                
                if ($isPaid) {
                    // Date de paiement aléatoire entre la date d'échéance et maintenant
                    $daysDiff = $now->diff($dateEcheance)->days;
                    $paymentDelay = rand(0, min($daysDiff, 15)); // Max 15 jours de retard
                    $datePaiement = $dateEcheance->modify("+{$paymentDelay} days");
                    $installment->setDatePaiement($datePaiement);
                }
            } else {
                // Échéance future : 10% de chance d'être payée en avance
                $isPaidEarly = rand(1, 100) <= 10;
                $installment->setPaye($isPaidEarly);
                
                if ($isPaidEarly) {
                    $installment->setDatePaiement(new \DateTimeImmutable());
                }
            }

            $creditSale->addInstallment($installment);
            $manager->persist($installment);
        }

        // Mettre à jour le statut de la vente en fonction des échéances
        $this->updateCreditSaleStatus($creditSale);
    }

    private function updateCreditSaleStatus(CreditSale $creditSale): void
    {
        $allPaid = true;
        $hasOverdue = false;
        $now = new \DateTimeImmutable();

        foreach ($creditSale->getInstallments() as $installment) {
            if (!$installment->isPaye()) {
                $allPaid = false;
                
                if ($installment->getDateEcheance() < $now) {
                    $hasOverdue = true;
                }
            }
        }

        if ($allPaid) {
            $creditSale->setStatut('payé');
        } elseif ($hasOverdue) {
            $creditSale->setStatut('en retard');
        } else {
            $creditSale->setStatut('en cours');
        }
    }
}