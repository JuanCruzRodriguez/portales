<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Garage;

class GaragesController extends Controller
{
    public function index()
    {
        $garages = Garage::all();

        return view('garages.index', [
            'garages' => $garages,
        ]);
    }

    public function show(int $id)
    {
        $garage = Garage::findOrFail($id);

        return view('garages.show', [
            'garage' => $garage
        ]);
    }

    public function create()
    {
        return view('garages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:2',
            'description' => 'required|min:5',
            'address' => 'required|min:5',
            'phone' => 'required|numeric',
            'open_time' => 'required',
            'close_time' => 'required',
            'capacity' => 'required|numeric',
            'available_spots' => 'required|integer',
            'price_hour' => 'required|numeric'
        ], [
            'title.required' => 'El título debe estar completo',
            'title.min' => 'El título debe tener al menos :min caracteres',
            'description.required' => 'La descripción debe estar completa',
            'description.min' => 'La descripción debe tener al menos :min caracteres',
            'address.required' => 'La dirección debe estar completa',
            'address.email' => 'La dirección debe ser válida',
            'phone.required' => 'El teléfono debe estar completo',
            'phone.numeric' => 'El teléfono debe contener solo números',
            'open_time.required' => 'La hora de apertura es obligatoria',
            'close_time.required' => 'La hora de cierre es obligatoria',
            'capacity.required' => 'La capacidad es obligatoria',
            'capacity.numeric' => 'La capacidad debe ser numérica',
            'price_hour.required' => 'El precio es obligatorio',
            'price_hour.numeric' => 'El precio debe ser numérico',
        ]);

        $data = $request->only(['title', 'description', 'address', 'phone', 'open_time', 'close_time', 'capacity', 'available_spots','price_hour']);

        $garage = new Garage;
        $garage->fill($data);
        $garage->save();

        return redirect()->route('garages.index')
            ->with('feedback.message', 'El servicio '. e($data['title']) .' se publicó con éxito');
    }

    public function edit(int $id)
    {
        return view('garages.edit', [
            'garage' => Garage::findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'title' => 'required|min:2',
            'description' => 'required|min:5',
            'address' => 'required|min:5',
            'phone' => 'required|numeric',
            'open_time' => 'required',
            'close_time' => 'required',
            'capacity' => 'required|numeric',
            'available_spots' => 'required|integer',
            'price_hour' => 'required|numeric'
        ], [
            'title.required' => 'El título debe estar completo',
            'title.min' => 'El título debe tener al menos :min caracteres',
            'description.required' => 'La descripción debe estar completa',
            'description.min' => 'La descripción debe tener al menos :min caracteres',
            'address.required' => 'La dirección debe estar completa',
            'address.email' => 'La dirección debe ser válida',
            'phone.required' => 'El teléfono debe estar completo',
            'phone.numeric' => 'El teléfono debe contener solo números',
            'open_time.required' => 'La hora de apertura es obligatoria',
            'close_time.required' => 'La hora de cierre es obligatoria',
            'capacity.required' => 'La capacidad es obligatoria',
            'capacity.numeric' => 'La capacidad debe ser numérica',
            'price_hour.required' => 'El precio es obligatorio',
            'price_hour.numeric' => 'El precio debe ser numérico',
        ]);

        $data = $request->only(['title', 'description', 'address', 'phone', 'open_time', 'close_time', 'capacity', 'available_spots', 'price_hour']);
        $garage = Garage::findOrFail($id);
        $garage->update($data);

        return redirect()->route('garages.index')
            ->with('feedback.message', 'El servicio '. e($data['title']) .' se actualizó con éxito');
    }

    public function destroy(int $id)
    {
        $garage = Garage::findOrFail($id);
        $garage->delete();

        return redirect()->route('garages.index')
            ->with('feedback.message', 'El servicio '. e($garage->title) .' fue eliminado con éxito');
    }

    public function delete(int $id)
    {
        return view('garages.delete', [
            'garage' => Garage::findOrFail($id),
        ]);
    }
}
