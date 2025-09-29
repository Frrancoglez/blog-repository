<?php

namespace App\Services;

use App\Contracts\UserRepositoryInterface;

class UserService
{
    protected $userRepository;
    /**
     * Create a new class instance.
     */
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAll()
    {
        $users = $this->userRepository->getAll();
        
        return $users;
    }

    public function find($id)
    {
        $user = $this->userRepository->find($id);

        return $user;
    }

    public function update(array $data, $id)
    {
        $user = $this->userRepository->find($id);

        $user->update($data);

        return $user;
    }

    public function delete($id)
    {
        $user = $this->userRepository->find($id);

        $user->delete();
    }
}
