<?php

namespace App\Repository;

use App\Data\SearchData;
use App\Entity\AnnonceRecherche;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AnnonceRecherche>
 *
 * @method AnnonceRecherche|null find($id, $lockMode = null, $lockVersion = null)
 * @method AnnonceRecherche|null findOneBy(array $criteria, array $orderBy = null)
 * @method AnnonceRecherche[]    findAll()
 * @method AnnonceRecherche[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AnnonceRechercheRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AnnonceRecherche::class);
    }

    /**
     *Récupére les produits en lient avec une recherche
     *@return AnnonceRecherche[]
     */
    public function findSearch(SearchData $search): array
    {
        $query = $this->createQueryBuilder('p');
         
    // Ajouter la condition pour le champ q
    if (!empty($search->q)) {
        $query->andWhere('p.titre LIKE :q OR p.Pays LIKE :q')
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
        
    //     ->createQueryBuilder('p')
    //    ->select('c', 'p'); 
    //     // ->join('p.categorie', 'c');
    //     return $query->getQuery()->getResult();
  

    public function save(AnnonceRecherche $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(AnnonceRecherche $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }




   
   public function paginationQuery() 
   {
       return $this->createQueryBuilder('a')
           ->orderBy('a.id', 'ASC')
           ->getQuery()
       ;
   }



//    /**
//     * @return AnnonceRecherche[] Returns an array of AnnonceRecherche objects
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


//    public function findOneBySomeField($value): ?AnnonceRecherche
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
