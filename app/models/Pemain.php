<?php
class Pemain extends Model {

    private $table = "pemain";

    public function all() {
        return $this->db->query("SELECT * FROM $this->table ORDER BY id_pemain")->fetchAll();
    }

    public function insert($data) {
        $sql = "INSERT INTO pemain 
        (nama_pemain, posisi, nomor_punggung, usia, status)
        VALUES (:nama, :posisi, :nomor, :usia, :status)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":nama" => $data["nama_pemain"],
            ":posisi" => $data["posisi"],
            ":nomor" => $data["nomor_punggung"],
            ":usia" => $data["usia"],
            ":status" => $data["status"]
        ]);
    }

    public function updateById($id, $data) {
        $sql = "UPDATE pemain SET
            nama_pemain=:nama,
            posisi=:posisi,
            nomor_punggung=:nomor,
            usia=:usia,
            status=:status
            WHERE id_pemain=:id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":nama" => $data["nama_pemain"],
            ":posisi" => $data["posisi"],
            ":nomor" => $data["nomor_punggung"],
            ":usia" => $data["usia"],
            ":status" => $data["status"]
        ]);
    }

    public function deleteById($id) {
        $stmt = $this->db->prepare("DELETE FROM pemain WHERE id_pemain=:id");
        return $stmt->execute([":id" => $id]);
    }
}
