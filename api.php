<?php
    header("Content-Type: application/json; charset=utf-8");
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

    require_once "db.php";
    require_once "models/Post.php";
    $post = new Post($pdo);

    $action = $_GET['action'] ?? '';

    switch($action){
        case 'list':
            echo json_encode($post->getAll());
            break;
        case 'create':
            $data = json_decode(file_get_contents('php://input'), true);
            if(!$data || empty($data['title']) || empty($data['body'])){
                http_response_code(422);
                echo json_encode(['error'=>'Title & Body required']);
                exit;
            }
            $id = $post->create($data['title'],$data['body']);
            echo json_encode(['success'=>true,'id'=>$id]);
            break;
        case 'delete':
            $id = $_GET['id'] ?? null;
            if(!$id){
                http_response_code(422);
                echo json_encode(['error'=>'Post ID required']);
                exit;
            }
            $deleted = $post->delete($id);
            echo json_encode(['success'=>$deleted?true:false]);
            break;
        default:
            http_response_code(404);
            echo json_encode(['error'=>'Invalid API route']);
    }
