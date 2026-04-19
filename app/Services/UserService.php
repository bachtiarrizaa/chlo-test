<?php

namespace App\Services;
use App\Models\User;

class UserService
{
    public function create(array $data)
    {
        return User::create($data);
    }

    public function finduserById($id)
    {
        $user = User::find($id);

        if (!$user) {
            throw new \Exception("User Not Found");
        }

        return $user;
    }

    public function findUsers()
    {
        return User::all();
    }

    public function update($id, array $data)
    {
        $user = $this->finduserById($id);
        $user->update($data);
        return $user;
    }

    public function delete($id)
    {
        $user = $this->finduserById($id);
        $user->delete();
        return true;
    }
}