<?php

namespace App\Controller;

use App\Enum\PrioriteIntervention;
use App\Enum\StatutDemandePiece;
use App\Enum\StatutEcheance;
use App\Enum\StatutIntervention;
use App\Enum\TypeIntervention;
use App\Repository\ConsommationPieceRepository;
use App\Repository\DemandePieceRepository;
use App\Repository\EcheanceMaintenanceRepository;
use App\Repository\EquipementRepository;
use App\Repository\InterventionRepository;
use App\Repository\NotificationRepository;
use App\Repository\PanneRepository;
use App\Repository\PieceRechangeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard', methods: ['GET'])]
    public function index(
        Request $request,
        EquipementRepository $equipements,
        PanneRepository $pannes,
        InterventionRepository $interventions,
        EcheanceMaintenanceRepository $echeances,
        ConsommationPieceRepository $consommations,
        PieceRechangeRepository $pieces,
        DemandePieceRepository $demandes,
        NotificationRepository $notifications
    ): Response {
        $utilisateur = $this->getUser();
        $donnees = ['notifications' => $notifications->count(['destinataire' => $utilisateur, 'dateLecture' => null])];

        if ($this->isGranted('ROLE_TECHNICIEN')) {
            $donnees['interventions'] = $interventions->findBy(
                ['technicien' => $utilisateur, 'statut' => [StatutIntervention::PLANIFIEE, StatutIntervention::EN_COURS]],
                ['datePrevue' => 'ASC']
            );
            return $this->render('dashboard/technicien.html.twig', $donnees);
        }

        if ($this->isGranted('ROLE_RESPONSABLE_STOCK')) {
            $donnees['demandes'] = $demandes->count(['statut' => StatutDemandePiece::EN_ATTENTE]);
            $donnees['pieces'] = $pieces->count([]);
            return $this->render('dashboard/stock.html.twig', $donnees);
        }

        $maintenant = new \DateTimeImmutable();
        $mois = $request->query->getString('mois', $maintenant->format('Y-m'));
        if (!preg_match('/^[1-9]\d{3}-(0[1-9]|1[0-2])$/D', $mois) || $mois > $maintenant->format('Y-m')) {
            $mois = $maintenant->format('Y-m');
        }
        $debut = new \DateTimeImmutable($mois . '-01');
        $debutAnalyse = $debut->modify('-5 months');
        $fin = $debut->modify('+1 month');
        $finMesuree = min($fin, $maintenant);
        $machines = $equipements->findAll();
        $incidents = $pannes->findAll();
        $pannesParMachine = [];
        $pannesSurSixMois = [];
        $arrets = [];

        foreach ($incidents as $panne) {
            $machine = $panne->getEquipement()->getId();
            $signalement = $panne->getDateSignalement();
            if ($signalement >= $debut && $signalement < $fin) {
                $pannesParMachine[$machine] = ($pannesParMachine[$machine] ?? 0) + 1;
            }
            if ($signalement >= $debutAnalyse && $signalement < $fin) {
                $pannesSurSixMois[$machine] = ($pannesSurSixMois[$machine] ?? 0) + 1;
            }
            if ($panne->getDebutArret()) {
                $arrets[$machine][] = [$panne->getDebutArret(), $panne->getRemiseEnService() ?? $finMesuree];
            }
        }

        $tempsObserve = 0;
        $tempsArret = 0;
        $machinesParId = [];
        foreach ($machines as $machine) {
            $machinesParId[$machine->getId()] = $machine;
            $debutMachine = max($debut, $machine->getDateInstallation() ?? $debut);
            $tempsObserve += max(0, $finMesuree->getTimestamp() - $debutMachine->getTimestamp());
            $periodes = $arrets[$machine->getId()] ?? [];
            usort($periodes, fn (array $a, array $b) => $a[0] <=> $b[0]);
            $finDernierArret = $debutMachine;
            foreach ($periodes as [$debutArret, $finArret]) {
                $debutArret = max($debutArret, $finDernierArret);
                $finArret = min($finArret, $finMesuree);
                if ($finArret > $debutArret) {
                    $tempsArret += $finArret->getTimestamp() - $debutArret->getTimestamp();
                    $finDernierArret = $finArret;
                }
            }
        }

        $nombreInterventions = 0;
        $urgentes = 0;
        $preventives = 0;
        $interventionsSurSixMois = [];
        foreach ($interventions->findAll() as $intervention) {
            $date = $intervention->getDatePrevue();
            if ($date >= $debut && $date < $fin && $intervention->getStatut() !== StatutIntervention::ANNULEE) {
                $nombreInterventions++;
                $urgentes += (int) ($intervention->getPriorite() === PrioriteIntervention::URGENTE);
                $preventives += (int) ($intervention->getType() === TypeIntervention::PREVENTIVE);
            }
            if ($date >= $debutAnalyse && $date < $fin && $intervention->getStatut() !== StatutIntervention::ANNULEE) {
                $machine = $intervention->getEquipement()->getId();
                $interventionsSurSixMois[$machine] = ($interventionsSurSixMois[$machine] ?? 0) + 1;
            }
        }

        $echeancesProches = [];
        $echeancesDues = 0;
        $echeancesRealisees = 0;
        foreach ($echeances->findBy([], ['datePrevue' => 'ASC']) as $echeance) {
            $date = $echeance->getDatePrevue();
            $statut = $echeance->getStatut();
            if ($statut === StatutEcheance::A_PLANIFIER && $echeance->getPlanPreventif()->isActif() && $date <= $maintenant->modify('+3 days')) {
                $echeancesProches[] = $echeance;
            }
            if ($date >= $debut && $date < $fin && $date <= $maintenant && $statut !== StatutEcheance::ANNULEE
                && ($echeance->getPlanPreventif()->isActif() || $statut !== StatutEcheance::A_PLANIFIER)) {
                $echeancesDues++;
                $echeancesRealisees += (int) ($statut === StatutEcheance::REALISEE);
            }
        }

        $couts = [];
        for ($i = 5; $i >= 0; $i--) {
            $couts[$debut->modify('-' . $i . ' months')->format('Y-m')] = 0;
        }
        $coutsSurSixMois = [];
        foreach ($consommations->findAll() as $consommation) {
            $intervention = $consommation->getIntervention();
            $moisCloture = $intervention->getDateCloture()?->format('Y-m');
            if ($moisCloture !== null && isset($couts[$moisCloture])) {
                $couts[$moisCloture] += $consommation->getCoutTotal();
                $machine = $intervention->getEquipement()->getId();
                $coutsSurSixMois[$machine] = ($coutsSurSixMois[$machine] ?? 0) + $consommation->getCoutTotal();
            }
        }
        arsort($pannesParMachine);
        arsort($pannesSurSixMois);

        return $this->render('dashboard/index.html.twig', $donnees + [
            'mois' => $mois,
            'moisCourant' => $maintenant->format('Y-m'),
            'machines' => count($machines),
            'interventions' => $nombreInterventions,
            'pannes' => array_sum($pannesParMachine),
            'urgentes' => $urgentes,
            'preventives' => $preventives,
            'tauxPreventif' => $echeancesDues ? $echeancesRealisees * 100 / $echeancesDues : null,
            'disponibilite' => $tempsObserve ? ($tempsObserve - $tempsArret) * 100 / $tempsObserve : null,
            'echeances' => $echeancesProches,
            'pannesParMachine' => $pannesParMachine,
            'machinesParId' => $machinesParId,
            'pannesRecurrentes' => array_filter($pannesSurSixMois, fn (int $nombre) => $nombre >= 3),
            'interventionsSurSixMois' => $interventionsSurSixMois,
            'coutsSurSixMois' => $coutsSurSixMois,
            'couts' => $couts,
            'coutMax' => max($couts),
        ]);
    }
}
