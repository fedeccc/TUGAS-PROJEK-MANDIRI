<?php

namespace App\Http\Controllers;

use App\Models\DataMaster;
use App\Exports\DataMasterExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DataMasterController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = $request->boolean('trashed')
                ? DataMaster::onlyTrashed()
                : DataMaster::query();

            return datatables()->of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    $btn  = '<a href="'.route('data-master.show', $row->id).'" class="btn btn-info btn-sm">Lihat</a> ';
                    $btn .= '<a href="'.route('data-master.edit', $row->id).'" class="btn btn-primary btn-sm">Edit</a> ';

                    if ($row->deleted_at) {
                        $btn .= '<a href="'.route('data-master.restore', $row->id).'" class="btn btn-warning btn-sm">Pulihkan</a> ';
                        $btn .= '<form action="'.route('data-master.force-delete', $row->id).'" method="POST" style="display:inline">
                                    '.csrf_field().method_field('DELETE').'
                                    <button class="btn btn-danger btn-sm">Hapus Permanen</button>
                                 </form>';
                    } else {
                        $btn .= '<form action="'.route('data-master.destroy', $row->id).'" method="POST" style="display:inline">
                                    '.csrf_field().method_field('DELETE').'
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                 </form>';
                    }

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('data_master.index');
    }

    public function create()
    {
        return view('data_master.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'nullable|string|max:255',
        ]);

        DataMaster::create($request->all());

        return redirect()->route('data-master.index')
            ->with('success', 'Data Master berhasil dibuat.');
    }

    public function show($id)
    {
        $dataMaster = DataMaster::findOrFail($id);
        return view('data_master.show', compact('dataMaster'));
    }

    public function edit($id)
    {
        $dataMaster = DataMaster::findOrFail($id);
        return view('data_master.edit', compact('dataMaster'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'nullable|string|max:255',
        ]);

        DataMaster::findOrFail($id)->update($request->all());

        return redirect()->route('data-master.index')
            ->with('success', 'Data Master berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DataMaster::findOrFail($id)->delete();

        return redirect()->route('data-master.index')
            ->with('success', 'Data Master berhasil dihapus.');
    }

    public function restore($id)
    {
        DataMaster::withTrashed()->findOrFail($id)->restore();

        return redirect()->route('data-master.index')
            ->with('success', 'Data Master berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        DataMaster::withTrashed()->findOrFail($id)->forceDelete();

        return redirect()->route('data-master.index')
            ->with('success', 'Data Master berhasil dihapus permanen.');
    }

    // ✅ EXPORT EXCEL (AMAN)
    public function export()
    {
        return Excel::download(new DataMasterExport, 'data_master.xlsx');
    }
}
