<?php

namespace App\Contracts;

interface PostRepositoryInterface
{
    public function getAll();
    public function find($id);
    public function getByUser($userId);
    public function create(array $data);
    public function update(array $data, $id);
    public function delete($id);
}
