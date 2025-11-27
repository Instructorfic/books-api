<?php

require_once APP_ROOT . '/models/Book.php';
require_once APP_ROOT .'/models/BookDAO.php';
require_once APP_ROOT .'/config/database.php';

class BookController
{
    private $bookDAO;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->bookDAO = new BookDAO($db);
    }

    public function getAll()
    {
        return $this->bookDAO->findAll();
    }

    public function getById($id)
    {
        return $this->bookDAO->findById($id);
    }

    public function create()
    {

        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['title'], $input['author'], $input['status'])) {
            throw new Exception("Datos incompletos para crear el libro");
        }

        return $this->bookDAO->create($input);
    }

    public function update($id)
    {

        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['title'], $input['author'], $input['status'])) {
            throw new Exception("Datos incompletos para actualizar el libro");
        }
        return $this->bookDAO->update($id, $input);
    }

    public function delete($id)
    {
        return $this->bookDAO->delete($id);
    }
}