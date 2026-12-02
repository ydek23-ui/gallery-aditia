<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PhotoController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(requiredImage: true), [], $this->attributes());

        $data['image'] = $this->saveImage($request);

        Photo::create($data);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Foto berhasil ditambahkan.');
    }

    public function update(Request $request, Photo $photo): RedirectResponse
    {
        $data = $request->validate($this->rules(requiredImage: false), [], $this->attributes());

        if ($request->hasFile('image')) {
            $this->deleteImage($photo->image);
            $data['image'] = $this->saveImage($request);
        }

        $photo->update($data);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Foto berhasil diperbarui.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $this->deleteImage($photo->image);
        $photo->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Foto dan komentarnya telah dihapus.');
    }

    private function rules(bool $requiredImage): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:600'],
            'image' => [
                $requiredImage ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:8192',
            ],
        ];
    }

    private function attributes(): array
    {
        return [
            'title' => 'judul',
            'category' => 'kategori',
            'description' => 'deskripsi',
            'image' => 'gambar',
        ];
    }

    private function saveImage(Request $request): string
    {
        $file = $request->file('image');
        $directory = public_path('uploads/photos');

        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $extension = strtolower($file->extension() ?: 'jpg');
        $name = Str::uuid()->toString().'.'.$extension;

        $file->move($directory, $name);

        return 'uploads/photos/'.$name;
    }

    private function deleteImage(string $path): void
    {
        if (! str_starts_with($path, 'uploads/')) {
            return;
        }

        $fullPath = public_path($path);

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
