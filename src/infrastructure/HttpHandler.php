<?php
namespace Infrastructure;

use UseCases\UserInteractor;
use UseCases\CommentInteractor;

class HttpHandler
{
    public function __construct(
        private UserInteractor $userInteractor,
        private CommentInteractor $commentInteractor
    ) {}

    public function handle(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Получаем тело запроса (если это POST/PUT)
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        try {
            $result = match (true) {
                $method == 'POST' && $uri == '/api/login'    => $this->handleLogin($input),
                $method == 'POST' && $uri == '/api/register' => $this->handleRegister($input),
                $method == 'POST' && $uri == '/api/comment'  => $this->handleComment($input),
                default => throw new \Exception("Not Found", 404),
            };

            echo json_encode(['success' => true, 'data' => $result]);
        } catch (\Throwable $e) {
            http_response_code($e->getCode() >= 400 ? $e->getCode() : 400);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    private function handleLogin(array $input): array
    {
        $user = $this->userInteractor->login(
            $input['email'] ?? '',
            $input['password'] ?? ''
        );
        
        // Здесь можно записать в сессию
        $_SESSION['user_id'] = $user->id;
        $_SESSION['is_admin'] = $user->isAdmin;
        
        return ['id' => $user->id, 'name' => $user->name, 'isAdmin' => $user->isAdmin];
    }

    private function handleRegister(array $input): array
    {
        $user = $this->userInteractor->register(
            $input['name'] ?? '',
            $input['email'] ?? '',
            $input['password'] ?? ''
        );
        
        $_SESSION['user_id'] = $user->id;
        return ['id' => $user->id, 'name' => $user->name];
    }

    private function handleComment(array $input): array
    {
        if (!isset($_SESSION['user_id'])) {
            throw new \Exception("Unauthorized", 401);
        }

        $comment = $this->commentInteractor->addComment(
            articleId: (int) ($input['articleId'] ?? 0),
            authorId: (int) $_SESSION['user_id'],
            parentId: isset($input['parentId']) ? (int) $input['parentId'] : null,
            content: $input['content'] ?? ''
        );

        return ['id' => $comment->getId(), 'content' => $comment->getContent()];
    }
}