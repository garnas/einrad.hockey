<?php

namespace App\Spieler\Repository;

use App\Shared\DoctrineWrapper;
use App\Shared\SingletonRepositoryTrait;
use App\Spieler\Entity\Spieler;
use Config;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\EntityRepository;

class SpielerRepository
{
    use SingletonRepositoryTrait;

    private EntityRepository $spieler;

    private function __construct()
    {
        $this->spieler = DoctrineWrapper::manager()->getRepository(Spieler::class);
    }

    public function spieler(int $id): ?Spieler
    {
        return $this->spieler->find($id);
    }

    /**
     * Kader eines Teams in einer Saison, indiziert nach Spieler-ID
     * @return Spieler[]
     */
    public function kader(int $teamId, int $saison = Config::SAISON): array
    {
        return DoctrineWrapper::manager()
            ->createQueryBuilder()
            ->select('s')
            ->from(Spieler::class, 's', 's.spielerId')
            ->andWhere('IDENTITY(s.team) = :teamId')
            ->andWhere('s.letzteSaison = :saison')
            ->setParameter('teamId', $teamId)
            ->setParameter('saison', $saison)
            ->getQuery()
            ->getResult();
    }

    /**
     * Spieler anderer Teams, die noch nicht in der aktuellen Saison gemeldet sind (für die Übernahme ins eigene Team)
     * @return Collection|Spieler[]
     */
    public function findUebernehmbareSpieler(int $ausschlussTeamId): Collection|array
    {
        $query = DoctrineWrapper::manager()
            ->createQueryBuilder()
            ->select('s', 't')
            ->from(Spieler::class, 's')
            ->leftJoin('s.team', 't')
            ->andWhere('s.letzteSaison < :saison')
            ->andWhere('s.letzteSaison >= (:saison - 2)')
            ->andWhere('t.id IS NULL OR t.id != :teamId')
            ->orderBy('s.nachname', 'ASC')
            ->addOrderBy('s.vorname', 'ASC')
            ->setParameter('saison', Config::SAISON)
            ->setParameter('teamId', $ausschlussTeamId)
        ;
        return $query->getQuery()->getResult();
    }

    /**
     * @return Collection|Spieler[]
     */
    public function getSpielerAndTeam(): Collection|array
    {
        $query = DoctrineWrapper::manager()
            ->createQueryBuilder()
            ->select('s')
            ->from(Spieler::class, 's')
            ->leftJoin('s.team', 't')
        ;
        return $query->getQuery()->getResult();
    }

    /**
     * Gültige Schiris je Ablaufsaison. Gültig ist ein Status wie in Spieler::isSchiri()
     * @return array<array{schiri: int, anzahl: int, junior: int}>
     */
    public function gueltigeSchirisJeSaison(int $saison = Config::SAISON): array
    {
        return DoctrineWrapper::manager()
            ->createQueryBuilder()
            ->select('s.schiri', 'COUNT(s.spielerId) AS anzahl')
            ->addSelect("SUM(CASE WHEN s.junior = 'Ja' THEN 1 ELSE 0 END) AS junior")
            ->from(Spieler::class, 's')
            ->andWhere('s.schiri >= :saison')
            ->groupBy('s.schiri')
            ->orderBy('s.schiri', 'ASC')
            ->setParameter('saison', $saison)
            ->getQuery()
            ->getArrayResult();
    }

    /**
     * Abgelaufene Schirilizenzen je Ablaufsaison, nur Spieler im Saisonkader aktiver Ligateams
     * @return array<array{schiri: int, anzahl: int, junior: int}>
     */
    public function abgelaufeneSchirisJeSaison(int $saison = Config::SAISON): array
    {
        return DoctrineWrapper::manager()
            ->createQueryBuilder()
            ->select('s.schiri', 'COUNT(s.spielerId) AS anzahl')
            ->addSelect("SUM(CASE WHEN s.junior = 'Ja' THEN 1 ELSE 0 END) AS junior")
            ->from(Spieler::class, 's')
            ->innerJoin('s.team', 't')
            ->andWhere('s.schiri > 0')
            ->andWhere('s.schiri < :saison')
            ->andWhere('s.letzteSaison = :saison')
            ->andWhere("t.aktiv = 'Ja'")
            ->andWhere("t.ligateam = 'Ja'")
            ->groupBy('s.schiri')
            ->orderBy('s.schiri', 'DESC')
            ->setParameter('saison', $saison)
            ->getQuery()
            ->getArrayResult();
    }

    /**
     * Aktive Ligateams mit mindestens zwei gültigen Schiris im Kader der Saison (wie beim Schirifreilos)
     * @return array<array{teamname: string, anzahl: int, junior: int}>
     */
    public function teamsMitZweiSchiris(int $saison = Config::SAISON): array
    {
        return DoctrineWrapper::manager()
            ->createQueryBuilder()
            ->select('t.name AS teamname', 'COUNT(s.spielerId) AS anzahl')
            ->addSelect("SUM(CASE WHEN s.junior = 'Ja' THEN 1 ELSE 0 END) AS junior")
            ->from(Spieler::class, 's')
            ->innerJoin('s.team', 't')
            ->andWhere('s.schiri >= :saison')
            ->andWhere('s.letzteSaison = :saison')
            ->andWhere("t.aktiv = 'Ja'")
            ->andWhere("t.ligateam = 'Ja'")
            ->groupBy('t.id', 't.name')
            ->having('COUNT(s.spielerId) >= 2')
            ->orderBy('anzahl', 'DESC')
            ->addOrderBy('t.name', 'ASC')
            ->setParameter('saison', $saison)
            ->getQuery()
            ->getArrayResult();
    }

    public function speichern(Spieler $spieler): void
    {
        DoctrineWrapper::manager()->persist($spieler);
        DoctrineWrapper::manager()->flush();
    }

    public function delete(Spieler $spieler): void
    {
        DoctrineWrapper::manager()->remove($spieler);
        DoctrineWrapper::manager()->flush();
    }

}
