<?php

namespace App\Http\Controllers;

use App\Models\JenisEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class JenisEventController extends Controller
{
    public function store(Request $request)
    {
        // return response()->json($request);
        $validator = Validator::make($request->all(), [
            'jenis' => 'required',
        ]);

        $validator = Validator::make($request->all(), []);

        if ($validator->fails()) {
            return to_route('jenisEvent')->with('error', $validator->errors()->first());
        }

        try {
        JenisEvent::create([
            'nama' => $request->nama,
        ]);
        } catch (\Throwable $th) {
            return to_route('jenisEvent')->with('error', 'Ada kesalahan saat menambahkan jenis event pertandingan');
        }

        return to_route('jenisEvent')->with('success', 'Jenis Event pertandingan berhasil ditambahkan');
    }

    Public Function show()
    {
        $jenis_event = JenisEvent::orderBy('created_at', 'desc')->get();
        return Inertia::render('JenisEvent', ['data'=>$jenis_event]);
    }

    public function update(Request $request, $id)
    {
        $jenisEvent = JenisEvent::find($id);

        $validator = Validator::make($request->all(), [
            'data.jenisEvent' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('jenisEvent')->with('error', $validator->errors()->first());
        }

        $jenisEvent->update([
            'nama' => $request->data['nama'],
        ]);

        return to_route('jenisEvent')->with('success', 'Jenis event pertandingan berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            JenisEvent::destroy($id);
        } catch (\Throwable $th) {
            if ($th->getCode() == 23000) {
                return to_route('jenisEvent')->with('error', 'Fase pertandingan tidak dapat dihapus karena sedang digunakan');
            } else {
                return to_route('jenisEvent')->with('error', 'Ada kesalahan saat menghapus fase pertandingan');
            }
        }

        return to_route('jenisEvent')->with('success', 'Fase pertandingan berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            try {
                JenisEvent::destroy($id);
            } catch (\Throwable $th) {
                if ($th->getCode() == 23000) {
                    return to_route('jenisEvent')->with('error', 'Jenis event pertandingan tidak dapat dihapus karena sedang digunakan');
                } else {
                    return to_route('jenisEvent')->with('error', 'Ada kesalahan saat menghapus jenis event pertandingan');
                }
            }
        }

        return to_route('jenisEvent')->with('success', 'Jenis event pertandingan berhasil dihapus');
    }

    public function destroyAll()
    {
        try {
            DB::table('jenis_event')->delete();
        } catch (\Throwable $th) {
            if ($th->getCode() == 23000) {
                return to_route('jenisEvent')->with('error', 'Jenis Event pertandingan tidak dapat dihapus karena sedang digunakan');
            } else {
                return to_route('jenisEvent')->with('error', 'Ada kesalahan saat menghapus jenis event pertandingan');
            }
        }

        return to_route('jenisEvent')->with('success', 'Jenis event pertandingan berhasil dihapus');
    }

}
