<?php
class PemainService {
    private $model;

    public function __construct() {
        $this->model = new Pemain();
    }

    public function all() {
        return $this->model->getAll();
    }

    public function create($data) {
        return $this->model->insert($data);
    }

    public function update($id, $data) {
        return $this->model->update($id, $data);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }
}
