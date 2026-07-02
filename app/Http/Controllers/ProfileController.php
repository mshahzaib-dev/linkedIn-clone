<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\ProfileStoreRequest;
use App\Models\User;
use App\Services\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{

    public function __construct(protected ProfileService $profile) {}

    public function feed()
    {
        return view('feed.index');
    }

    public function show()
    {
        $profile = auth()->user()->profile ?? null;

        return view('profile.show', compact('profile'));
    }


    public function store(ProfileStoreRequest $request)
    {
        try {

            $this->profile->storeOrUpdate($request->validated());
            return redirect()->route('profile.show');
        } catch (\Exception $e) {

            Log::error('Profile store failed', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function CoverImage(ProfileStoreRequest $request)
    {
        try {
            $this->profile->uploadCoverImage(
                auth()->user(),
                $request->file('cover_image')

            );


            return response()->json([
                'success'  => true,
                'message'  => 'Profile cover store  stored successfully.',
            ]);
        } catch (\Exception $e) {

            Log::error('Profile store failed', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function profileImage(ProfileStoreRequest $request)
    {
        try {
            $this->profile->uploadProfieImage(
                auth()->user(),
                $request->file('profile_image')

            );


            return response()->json([
                'success'  => true,
                'message'  => 'Profile Image stored successfully.',
            ]);
        } catch (\Exception $e) {

            Log::error('Profile store failed', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function about(ProfileStoreRequest $request)
    {
        try {
            $this->profile->uploadAbout(
                auth()->user(),
                $request->validated()
            );
            return response()->json([
                'success' => true,
                'message' => 'About Store Successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Profile About  failed', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
