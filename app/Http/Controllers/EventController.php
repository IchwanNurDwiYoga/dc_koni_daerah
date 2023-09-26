<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required ',
            'jenis' => 'required',
            'lokasi' => 'required',
            'tanggal_mulai' => 'required | date',
            'tanggal_selesai' => 'required | date',
            'foto' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('event')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/event');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/event' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }


        Event::create([
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'lokasi' => $request->lokasi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'foto' => $foto,
        ]);

        return to_route('event')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        $event = Event::orderBy('created_at', 'desc')->get();

        return Inertia::render('Event', [
            'data' => $event
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required ',
            'data.jenis' => 'required',
            'data.lokasi' => 'required',
            'data.tanggal_mulai' => 'required | date',
            'data.tanggal_selesai' => 'required | date',
            'data.foto' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('event')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $event->foto;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/event');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/event' . '/' . $name;
            }
        } else {
            $foto = $event->foto;
        }

        $event->update([
            'nama' => $request->data['nama'],
            'jenis' => $request->data['jenis'],
            'lokasi' => $request->data['lokasi'],
            'tanggal_mulai' => $request->data['tanggal_mulai'],
            'tanggal_selesai' => $request->data['tanggal_selesai'],
            'foto' => $foto,
        ]);

        return to_route('event')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $image = Event::find($id);
        $image_path = public_path() . $image->foto;

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        Event::destroy($id);

        return to_route('event')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            $image = Event::find($id);
            $image_path = public_path() . $image->foto;

            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        Event::whereIn('id', $ids)->delete();

        return to_route('event')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('event')->delete();

        $files = glob(public_path('/assets/img/event/*'));
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }

        return to_route('event')->with('success', 'Data berhasil dikosongkan');
    }
}
