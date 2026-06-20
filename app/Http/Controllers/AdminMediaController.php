<?php
namespace App\Http\Controllers;

use App\Models\{Category, Media, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMediaController extends Controller
{
    public function index(Request $request)
    {
        $media = Media::when($request->q, fn ($query, $term) => $query->where(fn ($query) => $query->where('filename', 'like', "%$term%")->orWhere('title', 'like', "%$term%")->orWhere('alt_text', 'like', "%$term%")))
            ->latest()->paginate(30)->withQueryString();
        return view('admin.media', compact('media'));
    }

    public function store(Request $request)
    {
        $request->validate(['files' => ['required'], 'files.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp,svg,pdf', 'max:10240']]);
        foreach ($request->file('files', []) as $file) {
            $path = $file->store('media/'.now()->format('Y/m'), 'public');
            Media::create([
                'user_id' => $request->user()->id,
                'disk' => 'public',
                'path' => $path,
                'filename' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
                'size' => $file->getSize(),
                'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            ]);
        }
        return back()->with('success', 'Media uploaded.');
    }

    public function update(Request $request, Media $media)
    {
        $data = $request->validate(['title' => ['nullable', 'max:180'], 'alt_text' => ['nullable', 'max:255'], 'caption' => ['nullable', 'max:1000']]);
        $media->update($data);
        return back()->with('success', 'Media details updated.');
    }

    public function destroy(Media $media)
    {
        $assetPath = $media->asset_path;
        abort_if(Product::where('image', $assetPath)->exists() || Category::where('image', $assetPath)->exists(), 422, 'This media item is currently in use.');
        Storage::disk($media->disk)->delete($media->path);
        $media->delete();
        return back()->with('success', 'Media deleted.');
    }
}
