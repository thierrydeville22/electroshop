<?php

namespace App\Http\Controllers;

use App\Models\Chip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AddChipController extends Controller
{
    public function index(): View
    {
        return view('pages.add-component');
    }

    public function catalog(): View
    {
        return view('pages.chips.index', [
            'chips' => Chip::query()->latest()->paginate(12),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {

        $validated = $request->validate([
            'chip_model' => ['required', 'string', 'max:255'],
            'marques' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'details' => ['nullable', 'string', 'max:5000'],
            'chip_price' => ['required', 'numeric', 'min:0'],
            'chip_type' => ['required', 'string', 'max:255'],
            'chip_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:10240'],
        ]);

        $image = $request->file('chip_image');
        $imagePath = null;

        if ($image instanceof UploadedFile) {
            $filename = $this->makeImageFilename(
                $validated['marques'],
                $validated['chip_model'],
                $image->extension(),
            );
            $imagePath = $image->storeAs('chips', $filename, 'public');

            if ($imagePath === false) {
                return back()
                    ->withInput()
                    ->withErrors(['chip_image' => 'Impossible d’enregistrer cette image.']);
            }
        }

        Chip::create([
            'model' => $validated['chip_model'],
            'brand' => $validated['marques'],
            'quantity' => $validated['quantity'],
            'details' => $validated['details'] ?? null,
            'price' => $validated['chip_price'],
            'type' => $validated['chip_type'],
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->route('add-chip.index')
            ->with('success', 'La carte a été enregistrée avec succès.');
    }

    private function makeImageFilename(string $brand, string $model, string $extension): string
    {
        $productName = Str::slug($brand.'-'.$model) ?: 'carte-mere';

        return $productName.'-'.Str::uuid().'.'.$extension;
    }
}
