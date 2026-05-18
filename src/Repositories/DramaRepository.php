<?php

namespace DoramaTracker\Repositories;

use DoramaTracker\Core\Database;
use DoramaTracker\Core\Logger;
use DoramaTracker\DTO\DramaDTO;
use PDO;
use DoramaTracker\Enums\CountryCode;

class DramaRepository
{
    private readonly Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): ?DramaDTO
    {
        try {
            $sql = "SELECT d.*, 
                    COALESCE(AVG(ud.rating), 0) as avg_rating 
                    FROM dramas d
                    LEFT JOIN user_dramas ud ON d.id = ud.drama_id
                    WHERE d.id = :id
                    GROUP BY d.id";

            $stmt = $this->db->execute($sql, ['id' => $id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                return DramaDTO::fromArray($result);
            }

            return null;
        } catch (\Exception $exception) {
            Logger::error("Failed to find drama by id", ['id' => $id, 'error' => $exception->getMessage()]);
            return null;
        }
    }

    public function getAll(int $page = 1, int $perPage = 12, ?string $search = null, ?string $country = null): array
    {
        try {
            $offset = ($page - 1) * $perPage;

            $sql = "SELECT d.*, COALESCE(AVG(ud.rating), 0) as avg_rating 
                    FROM dramas d
                    LEFT JOIN user_dramas ud ON d.id = ud.drama_id";

            $countSql = "SELECT COUNT(*) as total FROM dramas d";
            $params = [];
            $conditions = [];

            if ($search) {
                $conditions[] = "d.title LIKE :search";
                $params['search'] = sprintf('%%%s%%', $search);
            }

            if ($country) {
                $conditions[] = "d.country_flag = :country";
                $params['country'] = $country;
            }

            if ($conditions !== []) {
                $whereClause = " WHERE " . implode(" AND ", $conditions);
                $sql .= $whereClause;
                $countSql .= $whereClause;
            }

            $sql .= " GROUP BY d.id ORDER BY d.id LIMIT :limit OFFSET :offset";
            $params['limit'] = $perPage;
            $params['offset'] = $offset;

            $stmt = $this->db->execute($sql, $params);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmtCount = $this->db->execute($countSql, array_diff_key($params, ['limit' => 0, 'offset' => 0]));
            $total = $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];

            $dramas = [];
            foreach ($results as $result) {
                $dramas[] = DramaDTO::fromArray($result);
            }

            return [
                'data' => $dramas,
                'total' => $total,
                'current_page' => $page,
                'per_page' => $perPage,
                'last_page' => ceil($total / $perPage)
            ];
        } catch (\Exception $exception) {
            Logger::error("Failed to get dramas", ['error' => $exception->getMessage()]);
            return ['data' => [], 'total' => 0, 'current_page' => 1, 'per_page' => $perPage, 'last_page' => 1];
        }
    }

    public function getCountries(): array
    {
        return array_map(
            fn(CountryCode $country) => [
                'code' => $country->value,
                'name' => $country->name()
            ],
            CountryCode::cases()
        );
    }
}
