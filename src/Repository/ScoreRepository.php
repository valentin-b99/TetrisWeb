<?php

namespace App\Repository;

use App\Entity\Score;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use function Doctrine\ORM\QueryBuilder;

/**
 * @method Score|null find($id, $lockMode = null, $lockVersion = null)
 * @method Score|null findOneBy(array $criteria, array $orderBy = null)
 * @method Score[]    findAll()
 * @method Score[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ScoreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Score::class);
    }

    /**
     * @param int $maxResults
     * @return Score[]|null
     */
    public function getBestScores($maxResults = 20)
    {
        /*$one = array('s.score', 's.user');
        $query = $this->createQueryBuilder('s');
        $query->where(
                $query->expr()->in(
                    ':one',
                    $this->createQueryBuilder('ms')
                        ->select('MAX(ms.score), ms.user')
                        ->groupBy('ms.user')
                        ->getDQL()
                )
            )
            ->orderBy('s.score', 'DESC')
            ->setParameter('one', $one)
            ->setMaxResults($maxResults)
            ->getQuery()
            ->getResult();*/
        $sql = "SELECT *
                FROM score as s
                INNER JOIN user as u ON s.user_id = u.id
                WHERE (s.score, s.user_id) in (
                    SELECT MAX(ms.score), ms.user_id 
                    FROM score as ms
                    GROUP BY ms.user_id 
                )
                ORDER BY s.score DESC;";
         $stmt = $this->getEntityManager()->getConnection()->prepare($sql);
         $stmt->execute();
         return $stmt->fetchAll();
    }

    // /**
    //  * @return Score[] Returns an array of Score objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('s.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Score
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
