<?php

class ProductModel
{
    private $db;
    private $table = 'tbl_products_a223431';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // READ all records
    public function readAll()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY fld_product_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CREATE a new record
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
                (fld_product_num, fld_product_name, fld_product_price,
                 fld_product_category, fld_product_min_players, fld_product_max_players,
                 fld_product_age_rating, fld_product_play_time, fld_product_quantity,
                 fld_product_description, fld_product_image)
                VALUES
                (:product_num, :product_name, :product_price,
                 :product_category, :min_players, :max_players,
                 :age_rating, :play_time, :product_quantity,
                 :description, :product_image)";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':product_num',      $data['product_num'],      PDO::PARAM_STR);
        $stmt->bindValue(':product_name',     $data['product_name'],     PDO::PARAM_STR);
        $stmt->bindValue(':product_price',    $data['product_price']);
        $stmt->bindValue(':product_category', $data['category'],         PDO::PARAM_STR);
        $stmt->bindValue(':min_players',      (int)$data['min_players'], PDO::PARAM_INT);
        $stmt->bindValue(':max_players',      (int)$data['max_players'], PDO::PARAM_INT);
        $stmt->bindValue(':age_rating',       $data['age_rating'],       PDO::PARAM_STR);
        $stmt->bindValue(':play_time',        (int)$data['play_time'],  PDO::PARAM_INT);
        $stmt->bindValue(':product_quantity', (int)$data['product_quantity'], PDO::PARAM_INT);
        $stmt->bindValue(':description',      $data['description'],      PDO::PARAM_STR);
        $stmt->bindValue(':product_image',    $data['product_image'] ?? '', PDO::PARAM_STR);

        return $stmt->execute();
    }

    // READ a single record by ID
    public function readById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE fld_product_num = :product_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_num', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE a record
    public function update($data)
    {
        $sql = "UPDATE {$this->table}
                SET fld_product_num = :new_product_num,
                    fld_product_name = :product_name,
                    fld_product_price = :product_price,
                    fld_product_category = :product_category,
                    fld_product_min_players = :min_players,
                    fld_product_max_players = :max_players,
                    fld_product_age_rating = :age_rating,
                    fld_product_play_time = :play_time,
                    fld_product_quantity = :product_quantity,
                    fld_product_description = :description,
                    fld_product_image = :product_image
                WHERE fld_product_num = :original_product_num";

        $stmt = $this->db->prepare($sql);

        $original_num = $data['original_product_num'] ?? $data['product_num'];

        $stmt->bindValue(':original_product_num', $original_num,          PDO::PARAM_STR);
        $stmt->bindValue(':new_product_num',      $data['product_num'],     PDO::PARAM_STR);
        $stmt->bindValue(':product_name',         $data['product_name'],    PDO::PARAM_STR);
        $stmt->bindValue(':product_price',        $data['product_price']);
        $stmt->bindValue(':product_category',     $data['category'],        PDO::PARAM_STR);
        $stmt->bindValue(':min_players',          (int)$data['min_players'], PDO::PARAM_INT);
        $stmt->bindValue(':max_players',          (int)$data['max_players'], PDO::PARAM_INT);
        $stmt->bindValue(':age_rating',           $data['age_rating'],      PDO::PARAM_STR);
        $stmt->bindValue(':play_time',            (int)$data['play_time'], PDO::PARAM_INT);
        $stmt->bindValue(':product_quantity',     (int)$data['product_quantity'], PDO::PARAM_INT);
        $stmt->bindValue(':description',          $data['description'],     PDO::PARAM_STR);
        $stmt->bindValue(':product_image',        $data['product_image'] ?? '', PDO::PARAM_STR);

        return $stmt->execute();
    }

    // DELETE a record
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE fld_product_num = :product_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_num', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }
}