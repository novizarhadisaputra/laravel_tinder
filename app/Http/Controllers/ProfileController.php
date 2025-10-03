<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\PhotoUploadRequest;
use App\Http\Resources\UserResource;
use App\Http\Resources\PhotoResource;
use Illuminate\Support\Facades\Storage;
use App\Models\Photo;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $user->load('photos');
        return new UserResource($user);
    }

    public function update(ProfileUpdateRequest $request)
    {
        $data = $request->validated();

        $user = $request->user();
        $user->fill($data);
        $user->save();

        return new UserResource($user);
    }

    public function uploadPhoto(PhotoUploadRequest $request)
    {
        $user = $request->user();

        if (method_exists($user, 'addMediaFromRequest')) {
            $media = $user->addMediaFromRequest('photo')->toMediaCollection('photos');
            return response()->json(['media' => $media], 201);
        }

        $path = $request->file('photo')->store('photos', 'public');
        $photo = Photo::create(['user_id' => $user->id, 'path' => $path]);

        return new PhotoResource($photo);
    }

    public function deletePhoto($photoId)
    {
        $user = auth()->user();

        if (method_exists($user, 'getMedia')) {
            $media = $user->getMedia('photos')->where('id', $photoId)->first();
            if ($media) {
                $media->delete();
                return response()->json(['deleted' => true]);
            }
            return response()->json(['message' => 'Not found'], 404);
        }

        $photo = Photo::where('id', $photoId)->where('user_id', $user->id)->first();
        if (! $photo) {
            return response()->json(['message' => 'Not found'], 404);
        }

        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return response()->json(['deleted' => true]);
    }
}
