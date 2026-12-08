<?php
/* ==========================================================================
   includes/ranking.php — business ranking.
   Weighted rating = (v/(v+m))*R + (m/(v+m))*C
     v = this business's review count     R = its average rating
     C = average of ALL reviews           m = RANK_MIN_REVIEWS (config/constants.php)
   A 1-review 5-star business is pulled towards C, so it cannot beat a business
   with many strong reviews. Raise m to be stricter, lower it to be more lenient.
   ========================================================================== */

/** Approved, public businesses with rating stats, best-ranked first. */
function ranked_businesses(PDO $pdo, array $filters = [], int $limit = 0, int $offset = 0): array
{
    $m = (int) RANK_MIN_REVIEWS;
    $where = ["b.status='approved'", 'b.deleted_at IS NULL'];
    $params = [];
    if (!empty($filters['category_id'])) { $where[] = 'b.category_id = ?'; $params[] = (int) $filters['category_id']; }
    if (!empty($filters['search'])) { $where[] = '(b.name LIKE ? OR b.description LIKE ?)'; $params[] = $params[] = '%' . $filters['search'] . '%'; }

    $sql = "SELECT b.id, b.name, b.description, b.image, b.whatsapp, b.category_id, c.name AS category, u.full_name AS owner,
                   COUNT(r.id) AS review_count, ROUND(IFNULL(AVG(r.rating),0),1) AS avg_rating,
                   ((COUNT(r.id)/(COUNT(r.id)+$m))*IFNULL(AVG(r.rating),0) + ($m/(COUNT(r.id)+$m))*(SELECT IFNULL(AVG(rating),3) FROM reviews)) AS score
            FROM businesses b
            JOIN business_categories c ON c.id=b.category_id
            JOIN users u ON u.id=b.user_id
            LEFT JOIN reviews r ON r.business_id=b.id
            WHERE " . implode(' AND ', $where) . ' GROUP BY b.id ORDER BY score DESC, b.id ASC';
    if ($limit > 0) $sql .= ' LIMIT ' . $limit . ' OFFSET ' . $offset;
    $st = $pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}
