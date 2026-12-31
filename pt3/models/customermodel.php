<?php

class CustomerModel
{
    private $db;
    private $table = 'tbl_customers_a223431';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY fld_customer_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE fld_customer_num = :customer_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':customer_num', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
                (fld_customer_num, fld_customer_name, fld_customer_gender,
                 fld_customer_phone, fld_customer_register_date)
                VALUES
                (:customer_num, :customer_name, :customer_gender,
                 :customer_phone, :customer_register_date)";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':customer_num',          $data['customer_num'],          PDO::PARAM_STR);
        $stmt->bindValue(':customer_name',         $data['customer_name'],         PDO::PARAM_STR);
        $stmt->bindValue(':customer_gender',       $data['customer_gender'],       PDO::PARAM_STR);
        $stmt->bindValue(':customer_phone',        $data['customer_phone'],        PDO::PARAM_STR);
        $stmt->bindValue(
            ':customer_register_date',
            $data['customer_register_date'],
            $data['customer_register_date'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        return $stmt->execute();
    }

    public function update($data)
    {
        $sql = "UPDATE {$this->table}
                SET fld_customer_num = :new_customer_num,
                    fld_customer_name = :customer_name,
                    fld_customer_gender = :customer_gender,
                    fld_customer_phone = :customer_phone,
                    fld_customer_register_date = :customer_register_date
                WHERE fld_customer_num = :original_customer_num";

        $stmt = $this->db->prepare($sql);

        $original_num = $data['original_customer_num'] ?? $data['customer_num'];

        $stmt->bindValue(':original_customer_num',  $original_num,                  PDO::PARAM_STR);
        $stmt->bindValue(':new_customer_num',       $data['customer_num'],          PDO::PARAM_STR);
        $stmt->bindValue(':customer_name',          $data['customer_name'],         PDO::PARAM_STR);
        $stmt->bindValue(':customer_gender',        $data['customer_gender'],       PDO::PARAM_STR);
        $stmt->bindValue(':customer_phone',         $data['customer_phone'],        PDO::PARAM_STR);
        $stmt->bindValue(
            ':customer_register_date',
            $data['customer_register_date'],
            $data['customer_register_date'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE fld_customer_num = :customer_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':customer_num', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }
}