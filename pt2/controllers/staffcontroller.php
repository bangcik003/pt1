<?php

class StaffController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("staffmodel");
    }

    public function index()
    {
        $this->view("staffs", [
            "staffs" => $this->model->readAll()
        ]);
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'staff_num'          => trim($_POST['staff_num'] ?? ''),
                'original_staff_num' => trim($_POST['original_staff_num'] ?? ''),
                'staff_name'         => trim($_POST['staff_name'] ?? ''),
                'staff_phone'        => trim($_POST['staff_phone'] ?? ''),
                'staff_email'        => trim($_POST['staff_email'] ?? ''),
            ];

            if (isset($_POST['update'])) {
                $this->model->update($data);
            } else {
                $this->model->create($data);
            }
        }

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    public function edit($id)
    {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($_POST);
        }

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    public function delete($id = null)
    {
        if ($id !== null) {
            $astaff = $this->model->readById($id);
            if ($astaff) {
                $this->model->delete($id);
            }
        }

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }
}