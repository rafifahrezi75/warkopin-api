<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Resources\ApiResource;
use App\Models\Menu;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get all kategoris
        $kategoris = Kategori::get();

        //return collection of kategoris as a resource
        return response()->json([
            'result' => $kategoris
        ]);
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return void
     */
    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'kategori'   => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //create kategori
        $kategori = Kategori::create([
            'kategori'   => $request->kategori,
        ]);

        //return response
        return new ApiResource(true, 'Data Kategori Berhasil Ditambahkan!', $kategori);
    }

    /**
     * show
     *
     * @param  mixed $kategori
     * @return void
     */
    public function show($id)
    {
        //find kategori by ID
        $kategori = Kategori::find($id);

        //return single kategori as a resource
        return new ApiResource(true, 'Detail Data Kategori!', $kategori);
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $kategori
     * @return void
     */
    public function update(Request $request, $id)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'kategori'     => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //find kategori by ID
        $kategori = Kategori::find($id);

        $kategori->update([
            'kategori'   => $request->kategori,
        ]);

        //return response
        return new ApiResource(true, 'Data Kategori Berhasil Diubah!', $kategori);
    }

    /**
     * destroy
     *
     * @param  mixed $kategori
     * @return void
     */
    public function destroy($id)
    {

        //find kategori by ID
        $kategori = Kategori::find($id);

        // Check if the kategori is associated with any Menu
        $menuCount = Menu::where('idkategori', $id)->count();

        if ($menuCount > 0) {
            return new ApiResource(false, 'Kategori tidak dapat dihapus karena masih terkait dengan Menu!', null);
        }

        //delete kategori
        $kategori->delete();

        //return response
        return new ApiResource(true, 'Data Kategori Berhasil Dihapus!', null);
    }
}
