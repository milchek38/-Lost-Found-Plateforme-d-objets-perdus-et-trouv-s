<?php

namespace App\Repository;

use App\Data\SearchData;
use App\Entity\AnnonceTrouve;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @extends ServiceEntityRepository<AnnonceTrouve>
 *
 * @method AnnonceTrouve|null find($id, $lockMode = null, $lockVersion = null)
 * @method AnnonceTrouve|null findOneBy(array $criteria, array $orderBy = null)
 * @method AnnonceTrouve[]    findAll()
 * @method AnnonceTrouve[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AnnonceTrouveRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AnnonceTrouve::class);
    }


     /**
     *Récupére les produits en lient avec une recherche
     *@return AnnonceTrouve[]
     */
    public function findSearch(SearchData $search): array
    {
        $query = $this->createQueryBuilder('p');
         
    // Ajouter la condition pour le champ q
    if (!empty($search->q)) {
        $query->andWhere('p.titre LIKE :q OR p.pays LIKE :q')
              ->setParameter('q', '%' . $search->q . '%');
    }

    // Ajouter la condition pour le champ categorie
    if (!empty($search->sousCategorie)) {
        $query->join('p.sousCategorie', 'c')
              ->andWhere('c.id IN (:sousCategorie)')
              ->setParameter('sousCategorie', $search->sousCategorie);
    }

    // Récupérer les résultats
    return $query->orderBy('p.datePublication', 'DESC')
                 ->getQuery()
                 ->getResult();
}


    public function save(AnnonceTrouve $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(AnnonceTrouve $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return AnnonceTrouve[] Returns an array of AnnonceTrouve objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?AnnonceTrouve
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
