<?php

namespace App\Repository;

use App\Entity\User;
use App\Entity\RegistroJornada;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RegistroJornada>
 */
class RegistroJornadaRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RegistroJornada::class);
    }

    public function delDia(User $user, \DateTimeInterface $inicio, \DateTimeInterface $fin): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.empleado = :user')
            ->andWhere('r.entrada >= :inicio')
            ->andWhere('r.entrada < :fin')
            ->setParameter('user', $user)
            ->setParameter('inicio', $inicio)
            ->setParameter('fin', $fin)
            ->orderBy('r.entrada', 'DESC')
            ->getQuery()
            ->getResult();
    }


    public function findParaResumen(
        ?User $empleado,
        \DateTimeImmutable $desde,
        \DateTimeImmutable $hasta
    ): array {
        $qb = $this->createQueryBuilder('r')
            ->andWhere('r.entrada >= :desde')
            ->andWhere('r.entrada < :hasta')
            ->setParameter('desde', $desde)
            ->setParameter('hasta', $hasta)
            ->orderBy('r.entrada', 'DESC');

        if ($empleado !== null) {
            $qb->andWhere('r.empleado = :empleado')
                ->setParameter('empleado', $empleado);
        }

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return RegistroJornada[] Returns an array of RegistroJornada objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('r.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?RegistroJornada
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
