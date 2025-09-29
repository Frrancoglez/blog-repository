<?php

namespace App\Services;

use App\Contracts\PostRepositoryInterface;

class PostService
{
    protected $postRepository;
    /**
     * Create a new class instance.
     */
    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function getAll()
    {
        $posts = $this->postRepository->getAll();

        return $posts;
    }

    public function find($id)
    {
        $post = $this->postRepository->find($id);

        return $post;
    }

    public function getByUser($userId)
    {
        $post = $this->postRepository->getByUser($userId);

        return $post;
    }

    public function create(array $data)
    {
        $post = $this->postRepository->create($data);

        return $post;
    }

    public function update(array $data, $id)
    {
        $post = $this->postRepository->find($id);

        $post->update($data);

        return $post;
    }

    public function delete($id)
    {
        $post = $this->postRepository->find($id);

        $post->delete();
    }
}
