<?php

namespace App\Http\Controllers;

use App\Actions\OptimizeImageAction;
use App\Http\Resources\PuppyResource;
use App\Models\Puppy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Features;

class PuppyController extends Controller
{

    public function index(Request $request): Response
    {
        $request->session()->flash('info', 'You arrived!');
        return Inertia::render('puppies/index', [
            'canRegister' => Features::enabled(Features::registration()),
            'puppies' => PuppyResource::collection(
                Puppy::query()
                    ->when($request->query('search'), function ($query, $search) {
                        $query->where('trait', 'like', '%' . $search . '%')
                            ->orWhere('name', 'like', '%' . $search . '%');
                    })
                    ->with(['user', 'likedBy'])
                    ->orderByDesc('created_at')
                    ->paginate()
                    ->withQueryString()
            ),
            'likedPuppies' => $request->user() ? PuppyResource::collection($request->user()->likedPuppies) : [],
            'filters' => [
                'search' => $request->query('search'),
            ]
        ]);
    }

    public function like(Request $request, Puppy $puppy): RedirectResponse
    {
        sleep(0.5);
        $puppy->likedBy()->toggle($request->user()->id);
        return back();
    }

    public function store(Request $request): RedirectResponse
    {
        sleep(3);
        // Validate the data
        $request->validate([
            'name' => 'required|string|max:255',
            'trait' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        // Store the uploaded image
        $image_url = null;
        if ($request->hasFile('image')) {
            $optimized = (new OptimizeImageAction())->handle($request->file('image'));
            $path = 'puppies/' . $optimized['file_name'];
            $stored = Storage::disk('public')->put($path, $optimized['encoded']);
            if (!$stored) {
                return back()->withErrors(['image' => 'Failed to upload image.']);
            }
            $image_url = Storage::url($path);
        }

        // Create a new Puppy instance attached to the authenticated user
        $request->user()->puppies()->create([
            'name' => $request->name,
            'trait' => $request->trait,
            'image_url' => $image_url,
        ]);

        // Redirect to the same page
        return redirect()->route('home', ['page' => 1])->with('success', 'Puppy created successfully!');
    }

    public function destroy(Request $request, Puppy $puppy): RedirectResponse
    {
        usleep(500000);
        if ($request->user()->cannot('delete', $puppy)) {
            return redirect()->route('home', ['page' => 1])->withErrors('You are not allowed to delete this puppy!');
        }
        $imagePath = str_replace('/storage/', '', $puppy->image_url);

        $puppy->delete();

        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('home', ['page' => 1])
            ->with('success', 'Puppy deleted successfully!');
    }

    public function update(Request $request, Puppy $puppy): RedirectResponse
    {
        sleep(2);
        // Validate the data
        $request->validate([
            'name' => 'required|string|max:255',
            'trait' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        // If there is a new image
        if ($request->hasFile('image')) {

            $oldImagePath = str_replace('/storage/', '', $puppy->image_url);

            // Optimize and store the new image
            $optimized = (new OptimizeImageAction())->handle($request->file('image'));
            $path = 'puppies/' . $optimized['file_name'];

            $stored = Storage::disk('public')->put($path, $optimized['encoded']);

            if (!$stored) {
                return back()->withErrors(['image' => 'Failed to upload image.']);
            }
            $puppy->image_url = Storage::url($path);

            // Delete the old image
            if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }
        }

        // Update the puppy values
        $puppy->name = $request->name;
        $puppy->trait = $request->trait;


        $puppy->save();

        return back()
            ->with('success', 'Puppy updated successfully!');

    }
}
