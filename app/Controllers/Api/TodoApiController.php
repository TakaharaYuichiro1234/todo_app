<?php
namespace App\Controllers\Api;

use PDO;
use App\Core\Auth;
use App\Core\BaseApiController;


class TodoApiController extends BaseApiController {
    private PDO $pdo;

    public function __construct() {
        require __DIR__ . '/../../../config/db.php';
        $this->pdo = $pdo;
    }

    public function index(): void 
    {
        $stmt = $this->pdo->query("SELECT * FROM todos ORDER BY id DESC");
        $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->jsonResponse([
            'success' => true,
            'todos' => $todos,
            'errors' => [],
        ]);
    }

    public function store()
    {
        $title = $_POST['title'];
        $description = $_POST['description'];

        $meta = [
            'priority' => $_POST['priority'],
            'tags' => array_map('trim', explode(',', $_POST['tags']))
        ];

        $sql = "
            INSERT INTO todos
            (title, description, meta)
            VALUES
            (:title, :description, :meta)
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':meta' => json_encode($meta)
        ]);

        $this->jsonResponse([
            'success' => true,
            'errors' => [],
        ]);

    }

    public function delete(int $id)
    {
        $sql = "DELETE FROM todos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        $this->jsonResponse([
            'success' => true,
            'errors' => [],
        ]);

    }

    // public function search() {
    //     $keyword = $_GET['keyword'] ?? '';

    //     $sql = "
    //         SELECT
    //             *,
    //             ts_rank(
    //                 search_vector,
    //                 plainto_tsquery('simple', :keyword)
    //             ) AS rank
    //         FROM todos
    //         WHERE search_vector @@ plainto_tsquery('simple', :keyword)
    //         ORDER BY rank DESC
    //     ";

    //     $stmt = $this->pdo->prepare($sql);

    //     $stmt->execute([
    //         ':keyword' => $keyword
    //     ]);

    //     $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);


    //     $this->jsonResponse([
    //         'success' => true,
    //         'todos' => $todos,
    //         'errors' => [],
    //     ]);
    // }

    // public function search() 
    // {

    //     $keyword = $_GET['keyword'] ?? '';
    //     $priority = $_GET['priority'] ?? '';
    //     $tag = $_GET['tag'] ?? '';

    //     $conditions = [];
    //     $params = [];

    //     // 全文検索
    //     if (!empty($keyword)) {

    //         $conditions[] = "
    //             search_vector @@ plainto_tsquery('simple', :keyword)
    //         ";

    //         $params[':keyword'] = $keyword;
    //     }

    //     // JSONB priority検索
    //     if (!empty($priority)) {

    //         $conditions[] = "
    //             meta->>'priority' = :priority
    //         ";

    //         $params[':priority'] = $priority;
    //     }

    //     // JSONB tags検索
    //     if (!empty($tag)) {

    //         $conditions[] = "
    //             meta->'tags' ? :tag
    //         ";

    //         $params[':tag'] = $tag;
    //     }

    //     $where = '';

    //     if (!empty($conditions)) {
    //         $where = 'WHERE ' . implode(' AND ', $conditions);
    //     }

    //     $sql = "
    //         SELECT
    //             *,
    //             ts_rank(
    //                 search_vector,
    //                 plainto_tsquery('simple', :keyword)
    //             ) AS rank
    //         FROM todos
    //         $where
    //         ORDER BY rank DESC NULLS LAST
    //     ";

    //     $stmt = $this->pdo->prepare($sql);

    //     $stmt->execute($params);

    //     $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //     $this->jsonResponse([
    //         'success' => true,
    //         'todos' => $todos,
    //         'errors' => [],
    //     ]);
    // }

    public function search()
    {
        $keyword = $_GET['keyword'] ?? '';
        $priority = $_GET['priority'] ?? '';
        $tag = $_GET['tag'] ?? '';

        $conditions = [];
        $params = [];

        // PGroonga全文検索
        if (!empty($keyword)) {

            $conditions[] = "
                (
                    title &@~ :keyword
                    OR
                    description &@~ :keyword
                )
            ";

            $params[':keyword'] = $keyword;
        }

        // JSONB priority検索
        if (!empty($priority)) {

            $conditions[] = "
                meta->>'priority' = :priority
            ";

            $params[':priority'] = $priority;
        }

        // JSONB tags検索
        if (!empty($tag)) {

            $conditions[] = "
                meta->'tags' ? :tag
            ";

            $params[':tag'] = $tag;
        }

        $where = '';

        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        $sql = "
            SELECT *
            FROM todos
            $where
            ORDER BY id DESC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->jsonResponse([
            'success' => true,
            'todos' => $todos,
            'errors' => [],
        ]);
    }
}
