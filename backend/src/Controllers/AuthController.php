<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\User;
use Firebase\JWT\JWT;

class AuthController {
    public function register(Request $request, Response $response) {
        $data = $request->getParsedBody();
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        if (empty($username) || empty($password)) {
            $response->getBody()->write(json_encode(['error' => '请填写完整信息']));
            return $response->withStatus(400)->withHeader('Content-Type', 'application/json');
        }

        if (User::where('username', $username)->exists()) {
            $response->getBody()->write(json_encode(['error' => '用户名已存在']));
            return $response->withStatus(409)->withHeader('Content-Type', 'application/json');
        }

        $apiSecret = bin2hex(random_bytes(16)); // Generate 32-char secret

        $user = User::create([
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'api_secret' => $apiSecret
        ]);

        $response->getBody()->write(json_encode(['message' => '注册成功', 'user' => $user]));
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function login(Request $request, Response $response) {
        $data = $request->getParsedBody();
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        $user = User::where('username', $username)->first();

        if (!$user || !password_verify($password, $user->password_hash)) {
            $response->getBody()->write(json_encode(['error' => '用户名或密码错误']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }

        // Generate JWT
        $key = getenv('JWT_SECRET') ?: 'default_secret_key_change_me';
        $payload = [
            'iss' => 'game-receiver',
            'sub' => $user->id,
            'iat' => time(),
            'exp' => time() + 3600 // 1 hour
        ];
        $jwt = JWT::encode($payload, $key, 'HS256');

        $response->getBody()->write(json_encode([
            'token' => $jwt,
            'api_secret' => $user->api_secret,
            'username' => $user->username
        ]));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
