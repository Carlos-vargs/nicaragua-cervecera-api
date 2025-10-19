<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUploadRequest;
use App\Http\Requests\UpdateUploadRequest;
use App\Http\Resources\UploadResource;
use App\Models\Upload;

class UploadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = request()->user();
        $perPage = request()->query('per_page', 15);

        $uploads = Upload::where('uploadable_id', $user->id)
            ->where('uploadable_type', get_class($user))
            ->paginate($perPage);

        return UploadResource::collection($uploads);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUploadRequest $request)
    {
        $uploads = [];

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                // Limpia el nombre del archivo eliminando caracteres especiales
                $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
                $path = $file->storeAs('uploads', $filename, 'public');

                $upload = Upload::create([
                    'name' => $file->getClientOriginalName(),
                    'type' => $file->getClientMimeType(),
                    'source' => $path,
                    'uploadable_id' => $request->input('uploadable_id'),
                    'uploadable_type' => $request->input('uploadable_type'),
                ]);

                $uploads[] = $upload;
            }
            return UploadResource::collection(collect($uploads))
                ->response()
                ->setStatusCode(201);
        }

        return response()->json(['error' => 'No files uploaded'], 400);
    }

    /**
     * Display the specified resource.
     */
    public function show(Upload $upload)
    {
        return new UploadResource($upload);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUploadRequest $request, Upload $upload)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Upload $upload)
    {
        $upload->delete();
        return response()->json(['message' => 'Archivo eliminado correctamente.']);
    }
}
