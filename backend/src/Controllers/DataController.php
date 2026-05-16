<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\User;
use App\Models\GameData;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class DataController {
    // Receive Game Data (Protected by API Secret Header)
    public function receive(Request $request, Response $response) {
        $secret = $request->getHeaderLine('X-Api-Secret');
        
        if (empty($secret)) {
            $response->getBody()->write(json_encode(['error' => 'Missing API Secret']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }

        $user = User::where('api_secret', $secret)->first();
        if (!$user) {
            $response->getBody()->write(json_encode(['error' => 'Invalid API Secret']));
            return $response->withStatus(403)->withHeader('Content-Type', 'application/json');
        }

        $data = $request->getParsedBody();
        if (empty($data)) {
             $response->getBody()->write(json_encode(['error' => 'Empty payload']));
             return $response->withStatus(400)->withHeader('Content-Type', 'application/json');
        }

        GameData::create([
            'user_id' => $user->id,
            'payload' => $data
        ]);

        $response->getBody()->write(json_encode(['message' => 'Data received']));
        return $response->withHeader('Content-Type', 'application/json');
    }

    // List Data (Protected by JWT for Dashboard)
    public function list(Request $request, Response $response) {
        $authHeader = $request->getHeaderLine('Authorization');
        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $response->getBody()->write(json_encode(['error' => 'Token not provided']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }
        $jwt = $matches[1];
        $key = getenv('JWT_SECRET') ?: 'default_secret_key_change_me';

        try {
            $decoded = JWT::decode($jwt, new Key($key, 'HS256'));
            $userId = $decoded->sub;
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode(['error' => 'Invalid Token']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }

        $data = GameData::where('user_id', $userId)->orderBy('created_at', 'desc')->get();

        $response->getBody()->write($data->toJson());
        return $response->withHeader('Content-Type', 'application/json');
    }
}
