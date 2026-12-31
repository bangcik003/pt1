<?php

class ProductController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("productmodel");
    }

    public function index()
    {
        $records = $this->model->readAll();
        $this->view("products", ["products" => $records]);
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'product_num'          => trim($_POST['product_num'] ?? ''),
                'original_product_num' => trim($_POST['original_product_num'] ?? ''),
                'product_name'         => trim($_POST['product_name'] ?? ''),
                'product_price'        => $_POST['product_price'] ?? 0,
                'category'             => trim($_POST['category'] ?? ''),
                'min_players'          => $_POST['min_players'] ?? 1,
                'max_players'          => $_POST['max_players'] ?? 1,
                'age_rating'           => trim($_POST['age_rating'] ?? ''),
                'play_time'            => $_POST['play_time'] ?? 15,
                'product_quantity'     => $_POST['product_quantity'] ?? 0,
                'product_image'        => trim($_POST['product_image'] ?? ''),
                'description'          => trim($_POST['description'] ?? ''),
            ];

            if (isset($_POST['update'])) {
                $this->model->update($data);
            } else {
                $this->model->create($data);
            }
        }

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function edit($id)
    {
        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($_POST);
        }

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function delete($id = null)
    {
        if ($id !== null) {
            $aproduct = $this->model->readById($id);
            if ($aproduct) {
                $this->model->delete($id);
            }
        }

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }
}