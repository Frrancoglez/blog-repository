<?php

namespace App\Repositories;

use App\Contracts\PostRepositoryInterface;
use App\Models\Post;

class PostRepository implements PostRepositoryInterface
{
    protected $model;
    /**
     * Create a new class instance.
     */
    public function __construct(Post $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function getByUser($userId)
    {
        return $this->model->where('user_id', $userId)->get();
    }

    public function create(array $data)
    {
        $post = $this->model->create($data);

        return $post;
    }

    public function update(array $data, $id)
    {
        $post = $this->model->find($id);

        $post->update($data);

        return $post;
    }

    public function delete($id)
    {
        $post = $this->model->find($id);

        $post->delete();
    }
}
