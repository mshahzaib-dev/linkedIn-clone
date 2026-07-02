<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\User;
use GuzzleHttp\Psr7\Request;
use Illuminate\Http\UploadedFile;

class ProfileService
{

    public function storeOrUpdate(array $data): Profile

    {
        return auth()->user()->profile()->updateOrCreate(
            [],
            $data
        );
    }

    public function uploadCoverImage(User $user, UploadedFile $file): Profile
    {

        $path = $file->store('user/cover_image', 'public');

        return $user->profile()->updateOrCreate(
            [],
            [
                'cover_image' => $path
            ]
        );
    }
    public function uploadProfieImage(User $user, UploadedFile $file): Profile
    {

        $path = $file->store('user/profile_image', 'public');

        return $user->profile()->updateOrCreate(
            [],
            [ 
                'profile_image' => $path
            ]
        );
    }

    public function uploadAbout(User $user, array $data)
    {

        return $user->profile()->updateOrCreate(
            [],
            $data
        );
    }
}
