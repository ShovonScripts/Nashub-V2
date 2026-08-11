<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaUploadService;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    protected $mediaService;

    public function __construct(MediaUploadService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function index()
    {
        $media = auth()->user()->media()->latest()->paginate(12);
        return view('user.media.index', compact('media'));
    }

    public function create()
    {
        return redirect()->route('user.media.index');
    }

    public function store(Request $request)
    {
        $rules = match ($request->file_type) {
            'cv' => ['max:5120', 'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'avatar' => ['max:2048', 'mimetypes:image/jpeg,image/png,image/webp'],
            default => ['max:3072', 'mimetypes:image/jpeg,image/png,image/webp,application/pdf'],
        };

        $validated = $request->validate([
            'file' => array_merge(['required', 'file'], $rules),
            'file_type' => 'required|in:avatar,cv,project_image,gallery',
        ]);

        try {
            $profileId = auth()->user()->profile?->id;

            $media = $this->mediaService->upload(
                $request->file('file'),
                $request->file_type,
                auth()->id(),
                $profileId
            );

            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'File uploaded successfully.']);
            }

            return back()->with('success', 'File uploaded successfully.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['error' => $e->getMessage()], 422);
            }

            return back()->withErrors(['file' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $media = Media::where('user_id', auth()->id())->findOrFail($id);
        return view('user.media.show', compact('media'));
    }

    public function edit($id)
    {
        $media = Media::where('user_id', auth()->id())->findOrFail($id);
        return view('user.media.edit', compact('media'));
    }

    public function update(Request $request, $id)
    {
        $media = Media::where('user_id', auth()->id())->findOrFail($id);

        if ($request->hasFile('file')) {
            $rules = match ($media->file_type) {
                'cv' => ['max:5120', 'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
                'avatar' => ['max:2048', 'mimetypes:image/jpeg,image/png,image/webp'],
                default => ['max:3072', 'mimetypes:image/jpeg,image/png,image/webp,application/pdf'],
            };

            $validated = $request->validate([
                'file' => array_merge(['required', 'file'], $rules),
            ]);

            $this->mediaService->delete($media);

            $media = $this->mediaService->upload(
                $request->file('file'),
                $media->file_type,
                auth()->id(),
                $media->profile_id
            );
        }

        return back()->with('success', 'File updated successfully.');
    }

    public function destroy($id)
    {
        $media = Media::where('user_id', auth()->id())->findOrFail($id);

        $this->mediaService->delete($media);

        return back()->with('success', 'File deleted.');
    }
}
