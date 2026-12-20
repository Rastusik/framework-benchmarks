<?php

namespace App;

use App\Entity\Author;
use App\Entity\Chirp;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\ORM\AbstractQuery;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Every endpoint runs several statements, as an application's does:
 *
 *   GET  /api/v1/chirps             the count, the page, the page's authors                     3 SELECTs
 *   GET  /api/v1/chirps/{id}        the chirp, its author, how many chirps the author has       3 SELECTs
 *   POST /api/v1/chirps/{id}/likes  one more like (an atomic UPDATE), then the chirp as above   1 UPDATE, 3 SELECTs
 *
 * BENCHMARK_HYDRATION says how: object hydrates Doctrine entities, scalar reads scalar projections through DQL, raw
 * uses DBAL alone.
 */
final class ChirpController
{
    private const CHIRP_DQL = 'c.id AS chirp_id, c.text AS chirp_text, c.likes AS chirp_likes, c.createdAt AS chirp_created_at, c.updatedAt AS chirp_updated_at, IDENTITY(c.author) AS author_id';
    private const AUTHOR_DQL = 'a.id AS author_id, a.username AS author_username, a.createdAt AS author_created_at, a.updatedAt AS author_updated_at';
    private const CHIRP_SQL = 'c.id AS chirp_id, c.text AS chirp_text, c.likes AS chirp_likes, c.created_at AS chirp_created_at, c.updated_at AS chirp_updated_at, c.author_id AS author_id';
    private const AUTHOR_SQL = 'a.id AS author_id, a.username AS author_username, a.created_at AS author_created_at, a.updated_at AS author_updated_at';

    private readonly string $hydration;

    public function __construct(#[Autowire('%env(BENCHMARK_HYDRATION)%')] string $hydration)
    {
        if (!in_array($hydration, ['object', 'scalar', 'raw'], true)) {
            throw new \InvalidArgumentException('BENCHMARK_HYDRATION must be object, scalar or raw.');
        }
        $this->hydration = $hydration;
    }

    #[Route('/up', methods: ['GET'])]
    public function health(): JsonResponse
    {
        return new JsonResponse(['status' => 'ok']);
    }

    #[Route('/api/v1/chirps', methods: ['GET'])]
    public function index(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $page = max(1, $request->query->getInt('page', 1));
        $offset = ($page - 1) * 50;
        $db = $em->getConnection();
        if ($this->hydration === 'raw') {
            $total = (int) $db->fetchOne('SELECT COUNT(*) FROM chirps');
            $chirps = $db->fetchAllAssociative('SELECT ' . self::CHIRP_SQL . ' FROM chirps c ORDER BY c.id DESC LIMIT 50 OFFSET ' . $offset);
            $authors = $chirps === [] ? [] : $db->fetchAllAssociative(
                'SELECT ' . self::AUTHOR_SQL . ' FROM authors a WHERE a.id IN (?)',
                [array_values(array_unique(array_column($chirps, 'author_id')))],
                [ArrayParameterType::INTEGER],
            );
            $data = self::serializeRows($chirps, $authors);
        } elseif ($this->hydration === 'scalar') {
            $total = $em->getRepository(Chirp::class)->count();
            $chirps = $em->createQuery('SELECT ' . self::CHIRP_DQL . ' FROM App\Entity\Chirp c ORDER BY c.id DESC')
                ->setFirstResult($offset)->setMaxResults(50)->getResult(AbstractQuery::HYDRATE_SCALAR);
            $authors = $chirps === [] ? [] : $em->createQuery('SELECT ' . self::AUTHOR_DQL . ' FROM App\Entity\Author a WHERE a.id IN (:ids)')
                ->setParameter('ids', array_values(array_unique(array_column($chirps, 'author_id'))))
                ->getResult(AbstractQuery::HYDRATE_SCALAR);
            $data = self::serializeRows($chirps, $authors);
        } else {
            $total = $em->getRepository(Chirp::class)->count();
            /** @var list<Chirp> $chirps */
            $chirps = $em->createQuery('SELECT c FROM App\Entity\Chirp c ORDER BY c.id DESC')
                ->setFirstResult($offset)->setMaxResults(50)->getResult();
            if ($chirps !== []) {
                // The page's authors in one query: it fills the references the chirps hold.
                $unitOfWork = $em->getUnitOfWork();
                $ids = [];
                foreach ($chirps as $chirp) {
                    $ids[$unitOfWork->getSingleIdentifierValue($chirp->author)] = true;
                }
                $em->createQuery('SELECT a FROM App\Entity\Author a WHERE a.id IN (:ids)')
                    ->setParameter('ids', array_keys($ids))->getResult();
            }
            $data = array_map(static fn (Chirp $chirp): array => $chirp->toArray(), $chirps);
        }
        $last = max(1, (int) ceil($total / 50));
        $path = '/api/v1/chirps';
        $url = static fn (int $number): string => $path . '?page=' . $number;
        $links = [['url' => $page > 1 ? $url($page - 1) : null, 'label' => '&laquo; Previous', 'active' => false]];
        for ($i = 1; $i <= $last; $i++) {
            $links[] = ['url' => $url($i), 'label' => (string) $i, 'active' => $i === $page];
        }
        $links[] = ['url' => $page < $last ? $url($page + 1) : null, 'label' => 'Next &raquo;', 'active' => false];
        return new JsonResponse([
            'current_page' => $page,
            'data' => $data,
            'first_page_url' => $url(1),
            'from' => $data ? $offset + 1 : null,
            'last_page' => $last,
            'last_page_url' => $url($last),
            'links' => $links,
            'next_page_url' => $page < $last ? $url($page + 1) : null,
            'path' => $path,
            'per_page' => 50,
            'prev_page_url' => $page > 1 ? $url($page - 1) : null,
            'to' => $data ? $offset + count($data) : null,
            'total' => $total,
        ]);
    }

    #[Route('/api/v1/chirps/{id}', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): JsonResponse
    {
        $db = $em->getConnection();
        if ($this->hydration === 'raw') {
            $chirp = $db->fetchAssociative('SELECT ' . self::CHIRP_SQL . ' FROM chirps c WHERE c.id = ?', [$id]);
            if ($chirp === false) {
                return self::notFound();
            }
            $author = $db->fetchAssociative('SELECT ' . self::AUTHOR_SQL . ' FROM authors a WHERE a.id = ?', [$chirp['author_id']]);
            $data = self::serializeRows([$chirp], [$author])[0];
            $data['author']['chirps_count'] = (int) $db->fetchOne('SELECT COUNT(*) FROM chirps WHERE author_id = ?', [$chirp['author_id']]);
        } elseif ($this->hydration === 'scalar') {
            $chirp = $em->createQuery('SELECT ' . self::CHIRP_DQL . ' FROM App\Entity\Chirp c WHERE c.id = :id')
                ->setParameter('id', $id)->getOneOrNullResult(AbstractQuery::HYDRATE_SCALAR);
            if ($chirp === null) {
                return self::notFound();
            }
            $author = $em->createQuery('SELECT ' . self::AUTHOR_DQL . ' FROM App\Entity\Author a WHERE a.id = :id')
                ->setParameter('id', $chirp['author_id'])->getSingleResult(AbstractQuery::HYDRATE_SCALAR);
            $data = self::serializeRows([$chirp], [$author])[0];
            $data['author']['chirps_count'] = (int) $em->createQuery('SELECT COUNT(c.id) FROM App\Entity\Chirp c WHERE c.author = :author')
                ->setParameter('author', $chirp['author_id'])->getSingleScalarResult();
        } else {
            $chirp = $em->find(Chirp::class, $id);
            if ($chirp === null) {
                return self::notFound();
            }
            // Reading the author's name loads the author the chirp refers to.
            $data = $chirp->toArray();
            $data['author']['chirps_count'] = $em->getRepository(Chirp::class)->count(['author' => $chirp->author]);
        }
        return new JsonResponse($data);
    }

    #[Route('/api/v1/chirps/{id}/likes', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function like(int $id, EntityManagerInterface $em): JsonResponse
    {
        // Counted in the database, so two requests at once never lose a like.
        $liked = $this->hydration === 'raw'
            ? $em->getConnection()->executeStatement('UPDATE chirps SET likes = likes + 1 WHERE id = ?', [$id])
            : $em->createQuery('UPDATE App\Entity\Chirp c SET c.likes = c.likes + 1 WHERE c.id = :id')->setParameter('id', $id)->execute();
        return $liked === 0 ? self::notFound() : $this->show($id, $em);
    }

    private static function notFound(): JsonResponse
    {
        return new JsonResponse(['message' => 'Not found'], 404);
    }

    /**
     * @param list<array<string, mixed>> $chirps
     * @param list<array<string, mixed>> $authors
     *
     * @return list<array<string, mixed>>
     */
    private static function serializeRows(array $chirps, array $authors): array
    {
        $byId = [];
        foreach ($authors as $author) {
            $byId[(int) $author['author_id']] = [
                'id' => (int) $author['author_id'],
                'username' => $author['author_username'],
                'created_at' => self::formatTimestamp($author['author_created_at']),
                'updated_at' => self::formatTimestamp($author['author_updated_at']),
            ];
        }
        $data = [];
        foreach ($chirps as $chirp) {
            $data[] = [
                'id' => (int) $chirp['chirp_id'],
                'text' => $chirp['chirp_text'],
                'likes' => (int) $chirp['chirp_likes'],
                'author_id' => (int) $chirp['author_id'],
                'created_at' => self::formatTimestamp($chirp['chirp_created_at']),
                'updated_at' => self::formatTimestamp($chirp['chirp_updated_at']),
                'author' => $byId[(int) $chirp['author_id']],
            ];
        }
        return $data;
    }

    private static function formatTimestamp(\DateTimeInterface|string|null $timestamp): ?string
    {
        // The schema uses second-precision UTC timestamps. Preserve the entity JSON format.
        if ($timestamp instanceof \DateTimeInterface) {
            return $timestamp->format('Y-m-d\TH:i:s.u\Z');
        }
        return $timestamp === null ? null : str_replace(' ', 'T', $timestamp) . '.000000Z';
    }
}
