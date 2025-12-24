<?php
class App {

    public function __construct() {

        $url = $_GET['url'] ?? '';
        $url = explode('/', trim($url, '/'));

        $controllerName = ucfirst($url[0] ?? 'pemain') . 'Controller';
        $method = $_SERVER['REQUEST_METHOD'];
        $id = $url[1] ?? null;

        if (!class_exists($controllerName)) {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Controller not found"]);
            exit;
        }

        $controller = new $controllerName();

        switch ($method) {
            case 'GET':
                $id ? $controller->show($id) : $controller->index();
                break;
            case 'POST':
                $controller->store();
                break;
            case 'PUT':
                $controller->update($id);
                break;
            case 'DELETE':
                $controller->delete($id);
                break;
            default:
                http_response_code(405);
        }
    }
}
