<?php
class Controller {

    protected function json($data, int $code = 200) {
        http_response_code($code);
        header("Content-Type: application/json");
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    protected function success($data = null, string $message = "OK") {
        $res = ["success" => true, "message" => $message];
        if ($data !== null) $res["data"] = $data;
        $this->json($res);
    }

    protected function error(string $message, int $code = 400) {
        $this->json([
            "success" => false,
            "message" => $message
        ], $code);
    }

    protected function inputJSON() {
        return json_decode(file_get_contents("php://input"), true);
    }
}
