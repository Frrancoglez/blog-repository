<?php

namespace App\Contracts;

interface UserRepositoryInterface
{
    public function getAll();
    public function find($id);
    public function update(array $data, $id);
    public function delete($id);
}
