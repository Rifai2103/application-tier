<?php
class PemainController extends Controller {

    private $model;

    public function __construct() {
        $this->model = new Pemain();
    }

    public function index() {
        $this->success($this->model->all(), "Data pemain");
    }

    public function show($id) {
        $data = $this->model->all();
        $this->success($data);
    }

    public function store() {
        $input = $this->inputJSON();
        $this->model->insert($input);
        $this->success(null, "Pemain ditambahkan");
    }

    public function update($id) {
        $input = $this->inputJSON();
        $this->model->updateById($id, $input);
        $this->success(null, "Pemain diupdate");
    }

    public function delete($id) {
        $this->model->deleteById($id);
        $this->success(null, "Pemain dihapus");
    }
}
