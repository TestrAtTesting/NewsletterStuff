<?php
namespace Infrastructure;

use Domain\User;
use Interfaces\DBUserAdapter;
use UseCases\CommentInteractor;
use UseCases\UserInteractor;

class HttpHandler
{
    public function __construct(
        private UserInteractor    $userInteractor,
        private CommentInteractor $commentInteractor,
    ) {}

    public function handle(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        header('Content-Type: application/json; charset=utf-8');

        $this->restoreSession();

        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $input  = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        try {
            $result = match (true) {
                $method === 'POST' && $uri === '/api/login'    => $this->handleLogin($input),
                $method === 'POST' && $uri === '/api/register' => $this->handleRegister($input),
                $method === 'POST' && $uri === '/api/comment'  => $this->handleComment($input),
                default => throw new \RuntimeException('Not Found', 404),
            };

            echo json_encode(['success' => true, 'data' => $result]);
        } catch (\DomainException $e) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        } catch (\Throwable $e) {
            $code = (int) $e->getCode();
            http_response_code($code >= 400 && $code < 600 ? $code : 500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }


    private function restoreSession(): void
    {
        if (isset($_SESSION['user'])) {
            return;
        }
        if (!isset($_SESSION['login'], $_SESSION['password'])) {
            return;
        }

        $user = $this->userInteractor->attemptSessionLogin($_SESSION['login'], $_SESSION['password']);
        if ($user === null) {
            $_SESSION = [];
        } else {
            $_SESSION['user'] = $user;
        }
    }

    private function currentUser(): User
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user instanceof User) {
            throw new \RuntimeException('Unauthorized', 401);
        }
        return $user;
    }

    private function handleLogin(array $input): array
    {
        $email    = (string) ($input['email'] ?? '');
        $password = (string) ($input['password'] ?? '');

        $user = $this->userInteractor->login($email, $password);

        $this->persistSession($user, $email, $password);

        return [
            'id'      => $user->getId(),
            'name'    => $user->getName(),
            'isAdmin' => $user->getIsAdmin(),
        ];
    }

    private function handleRegister(array $input): array
    {
        $email    = (string) ($input['email'] ?? '');
        $password = (string) ($input['password'] ?? '');

        $user = $this->userInteractor->register(
            name:     (string) ($input['name'] ?? ''),
            email:    $email,
            password: $password,
        );

        $this->persistSession($user, $email, $password);

        return ['id' => $user->getId(), 'name' => $user->getName()];
    }

    private function handleComment(array $input): array
    {
        $user = $this->currentUser();

        $comment = $this->commentInteractor->addComment(
            articleId: (int) ($input['articleId'] ?? 0),
            content:   (string) ($input['content'] ?? ''),
            author:    $user,
        );

        return ['id' => $comment->getId(), 'content' => $comment->getContent()];
    }

    private function persistSession(User $user, string $login, string $password): void
    {
        session_regenerate_id(true);
        $_SESSION['login']    = $login;
        $_SESSION['password'] = $password;
        $_SESSION['user']     = $user;
    }
}