<?php

class CustomerController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("customermodel");
    }

    public function index()
    {
        $this->view("customers", [
            "customers" => $this->model->readAll()
        ]);
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $registerDate = trim($_POST['customer_register_date'] ?? '');
            $data = [
                'customer_num'           => trim($_POST['customer_num'] ?? ''),
                'original_customer_num'  => trim($_POST['original_customer_num'] ?? ''),
                'customer_name'          => trim($_POST['customer_name'] ?? ''),
                'customer_gender'        => trim($_POST['customer_gender'] ?? ''),
                'customer_phone'         => trim($_POST['customer_phone'] ?? ''),
                'customer_register_date' => $registerDate !== '' ? $registerDate : null,
            ];

            if (isset($_POST['update'])) {
                $this->model->update($data);
            } else {
                $this->model->create($data);
            }
        }

        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    public function edit($id)
    {
        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            header("Location: " . BASE_URL . "customercontroller");
            exit;
        }

        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $registerDate = trim($data['customer_register_date'] ?? '');
            $data['customer_register_date'] = $registerDate !== '' ? $registerDate : null;
            $this->model->update($data);
        }

        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    public function delete($id = null)
    {
        if ($id !== null) {
            $acustomer = $this->model->readById($id);
            if ($acustomer) {
                $this->model->delete($id);
            }
        }

        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }
}