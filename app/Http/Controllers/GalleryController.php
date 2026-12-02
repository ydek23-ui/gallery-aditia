<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\PhotoLike;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $photos = Photo::query()
            ->withCount(['likes', 'comments'])
            ->orderBy('id')
            ->get();

        return view('gallery', [
            'photos' => $photos,
            'categories' => $photos->pluck('category')->unique()->values(),
        ]);
    }

    public function likes(Request $request): JsonResponse
    {
        $clientId = $this->clientId($request);

        if (! $clientId) {
            return response()->json(['liked' => []]);
        }

        $liked = PhotoLike::query()
            ->where('client_id', $clientId)
            ->pluck('photo_id');

        return response()->json(['liked' => $liked]);
    }

    public function toggleLike(Request $request, Photo $photo): JsonResponse
    {
        $clientId = $this->clientId($request, required: true);
        abort_if(! $clientId, 422, 'Client ID tidak valid.');

        $like = PhotoLike::query()
            ->where('photo_id', $photo->id)
            ->where('client_id', $clientId)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            PhotoLike::create([
                'photo_id' => $photo->id,
                'client_id' => $clientId,
            ]);
        }

        return response()->json([
            'liked' => $like === null,
            'likes' => $photo->likes()->count(),
        ]);
    }

    public function comments(Photo $photo): JsonResponse
    {
        $comments = $photo->comments()->latest()->get();

        return response()->json([
            'count' => $comments->count(),
            'comments' => $comments->map(fn ($comment) => $this->commentPayload($comment)),
        ]);
    }

    public function storeComment(Request $request, Photo $photo): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:40'],
            'body' => ['required', 'string', 'min:3', 'max:600'],
        ], [], ['name' => 'nama', 'body' => 'komentar']);

        $comment = $photo->comments()->create($data);

        return response()->json([
            'count' => $photo->comments()->count(),
            'comment' => $this->commentPayload($comment),
        ], 201);
    }

    private function commentPayload($comment): array
    {
        return [
            'id' => $comment->id,
            'name' => $comment->name,
            'body' => $comment->body,
            'time' => $comment->created_at->locale('id')->diffForHumans(),
        ];
    }

    private function clientId(Request $request, bool $required = false): ?string
    {
        $clientId = trim((string) $request->header('X-Client-Id', ''));

        if (! preg_match('/^[A-Za-z0-9-]{8,64}$/', $clientId)) {
            return $required ? '' : null;
        }

        return $clientId;
    }
}
