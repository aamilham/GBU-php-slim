<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use MongoDB\BSON\ObjectId;

// routes saya samakan saja ke /users semua, yang membedakan hanya di method, dengan tujuan agar lebih mudah di testing dan penggunaan di frontend
return function ($app) {
    //endpoint untuk add user
    $app->post('/users', function (Request $request, Response $response) {
        $db = Database::connect();
        $parsedBody = $request->getParsedBody();
        // 4 data yang saya buat ada name, email, dan role. ditambah dengan created_at untuk pencatatan audit trail
        $insertResult = $db->users->insertOne([
            'name' => $parsedBody['name'],
            'email' => $parsedBody['email'],
            'role' => $parsedBody['role'] ?? 'user',
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ]);
        // response ketika success
        $payload = json_encode([
            'message' => 'User created successfully',
            'id' => (string) $insertResult->getInsertedId()
        ]);
        $response->getBody()->write($payload);
        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    });

    // endpoint untuk get all user
    $app->get('/users', function (Request $request, Response $response) {
        $db = Database::connect();
        $users = $db->users->find()->toArray();
        
        $response->getBody()->write(json_encode($users));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    });

    //endpoint untuk get user by id
    $app->get('/users/{id}', function (Request $request, Response $response, array $args) {
        $db = Database::connect();
        $id = $args['id'];
        //akan mencari user berdasarkan id, jika tidak ada akan mengembalikan error sesuai validasi
        try {
            $user = $db->users->findOne(['_id' => new ObjectId($id)]);
            if ($user) {
                $response->getBody()->write(json_encode($user));
                return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
            } else {
                $response->getBody()->write(json_encode(['error' => 'User not found']));
                return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
            }
        } catch (Exception $e) {
            $response->getBody()->write(json_encode(['error' => 'Invalid ID format']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    });

    //endpoint untuk update user by id
    $app->put('/users/{id}', function (Request $request, Response $response, array $args) {
        $db = Database::connect();
        $id = $args['id'];
        $parsedBody = $request->getParsedBody();
        //menggunakan updateOne bawaan mongodb untuk update data, dengan filter berdasarkan id, dan update data yang dikirimkan di body request
        try {
            $updateResult = $db->users->updateOne(
                ['_id' => new ObjectId($id)],
                ['$set' => $parsedBody]
            );

            if ($updateResult->getMatchedCount() > 0) {
                $response->getBody()->write(json_encode(['message' => 'User updated successfully']));
                return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
            } else {
                $response->getBody()->write(json_encode(['error' => 'User not found']));
                return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
            }
        } catch (Exception $e) {
            $response->getBody()->write(json_encode(['error' => 'Invalid ID format']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    });
    
    //endpoint untuk delete user by id
    $app->delete('/users/{id}', function (Request $request, Response $response, array $args) {
        $db = Database::connect();
        $id = $args['id'];
        
        try {
            $deleteResult = $db->users->deleteOne(['_id' => new ObjectId($id)]);

            if ($deleteResult->getDeletedCount() > 0) {
                $response->getBody()->write(json_encode(['message' => 'User deleted successfully']));
                return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
            } else {
                $response->getBody()->write(json_encode(['error' => 'User not found']));
                return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
            }
        } catch (Exception $e) {
            $response->getBody()->write(json_encode(['error' => 'Invalid ID format']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    });

};