<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $homes = Home::latest()->get();
        return view('admin.homes.index', compact('homes'));
    }

    public function create()
    {
        return view('admin.homes.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'heading' => 'required|string|max:255',
            'sub_heading' => 'required|string|max:255',
            'btn_name' => 'required|string|max:15',
            'image_uploads' => 'required|array',
            'image_uploads.*' => 'image|mimes:jpeg,png,jpg,gif',
            'more_info_link' => 'nullable|url',
        ]);

        $images = [];
        
        if ($request->hasFile('image_uploads')) {
            foreach ($request->file('image_uploads') as $index => $image) {
                $imagePath = $image->store('homes', 'public');
                $images[] = [
                    'path' => $imagePath,
                    'order' => $index,
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
        }

        Home::create([
            'heading' => $validatedData['heading'],
            'sub_heading' => $validatedData['sub_heading'],
            'btn_name' => $validatedData['btn_name'],
            'images' => $images,
            'more_info_link' => $validatedData['more_info_link'] ?? null,
        ]);

        return redirect()->route('admin.homes.index')
            ->with('success', 'Home slider created successfully.');
    }

    public function edit(Home $home)
    {
        return view('admin.homes.edit', compact('home'));
    }

    public function update(Request $request, Home $home)
    {
        $validatedData = $request->validate([
            'heading' => 'required|string|max:255',
            'sub_heading' => 'required|string|max:255',
            'btn_name' => 'required|string|max:15',
            'image_uploads' => 'nullable|array',
            'image_uploads.*' => 'image|mimes:jpeg,png,jpg,gif',
            'more_info_link' => 'nullable|url',
            'delete_images' => 'nullable|array',
        ]);

        $currentImages = $home->images ?? [];

        // Delete selected images
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageIndex) {
                if (isset($currentImages[$imageIndex])) {
                    // Delete file from storage
                    Storage::disk('public')->delete($currentImages[$imageIndex]['path']);
                    // Remove from array
                    unset($currentImages[$imageIndex]);
                }
            }
            // Reindex array
            $currentImages = array_values($currentImages);
        }

        // Add new images
        if ($request->hasFile('image_uploads')) {
            $currentOrder = count($currentImages);
            
            foreach ($request->file('image_uploads') as $image) {
                $imagePath = $image->store('homes', 'public');
                
                $currentImages[] = [
                    'path' => $imagePath,
                    'order' => $currentOrder,
                    'uploaded_at' => now()->toDateTimeString(),
                ];
                $currentOrder++;
            }
        }

        $home->update([
            'heading' => $validatedData['heading'],
            'sub_heading' => $validatedData['sub_heading'],
            'btn_name' => $validatedData['btn_name'],
            'images' => $currentImages,
            'more_info_link' => $validatedData['more_info_link'] ?? null,
        ]);

        return redirect()->route('admin.homes.index')
            ->with('success', 'Home slider updated successfully.');
    }

    public function destroy(Home $home)
{
    try {
        // Delete images from JSON array
        if (!empty($home->images)) {
            $images = $home->images;
            
            if (is_array($images)) {
                foreach ($images as $image) {
                    try {
                        if (is_array($image) && isset($image['path'])) {
                            Storage::disk('public')->delete($image['path']);
                        } 
                        elseif (is_string($image)) {
                            Storage::disk('public')->delete($image);
                        }
                    } catch (\Exception $e) {
                        // Log the error but continue with deletion
                        \Log::error('Error deleting image file: ' . $e->getMessage());
                    }
                }
            }
        }
        
        // Delete the old single image if it exists
        if ($home->image_link) {
            try {
                Storage::disk('public')->delete($home->image_link);
            } catch (\Exception $e) {
                \Log::error('Error deleting old image link: ' . $e->getMessage());
            }
        }
        
        $home->delete();

        return redirect()->route('admin.homes.index')
            ->with('success', 'Home slider deleted successfully.');
            
    } catch (\Exception $e) {
        \Log::error('Error deleting home slider: ' . $e->getMessage());
        
        return redirect()->route('admin.homes.index')
            ->with('error', 'Error deleting slider. Please check logs for details.');
    }
}
}