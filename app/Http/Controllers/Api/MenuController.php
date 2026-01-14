<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use App\Models\Menu;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get all menus
        $menus = Menu::latest()->with('kategori')->get();

        //return collection of menus as a resource
        return response()->json([
            'result' => $menus,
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
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'nama'     => 'required',
            'idkategori'     => 'required',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi'     => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

         //upload image
        $image = $request->file('image');
        $image->storeAs('public/fotos', $image->hashName());

        //create menu
        $menu = Menu::create([
            'image'     => $image->hashName(),
            'nama'     => $request->nama,
            'idkategori'     => $request->idkategori,
            'harga'     => $request->harga,
            'stok'     => $request->stok,
            'deskripsi'     => $request->deskripsi,
        ]);

        //return response
        return response()->json(['message' => 'Data Menu Berhasil Ditambahkan!']);
    }

    /**
     * show
     *
     * @param  mixed $menu
     * @return void
     */
    public function show($id)
    {
        //find menu by ID
        $menu = Menu::with('kategori')->find($id);

        //return single menu as a resource
        return new ApiResource(true, 'Detail Data menu!', $menu);
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $menu
     * @return void
     */
    public function updateMenu(Request $request, $id)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'nama'     => 'required',
            'idkategori'     => 'required',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi'     => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //find kategori by ID
        $menu = Menu::find($id);

        //upload image
        $image = $request->file('image');
        $image->storeAs('public/fotos', $image->hashName());

        //delete old image
        Storage::delete('public/fotos/'.basename($menu->image));

        //update menu with new image
        $menu->update([
            'image'     => $image->hashName(),
            'nama'     => $request->nama,
            'idkategori'     => $request->idkategori,
            'harga'     => $request->harga,
            'stok'     => $request->stok,
            'deskripsi'     => $request->deskripsi,
        ]);

        //return response
        return response()->json(['message' => 'Data Menu Berhasil Diubah!']);
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $menu
     * @return void
     */
    public function updateNoFotoMenu(Request $request, $id)
    {
         //define validation rules
        $validator = Validator::make($request->all(), [
            'nama'     => 'required',
            'idkategori'     => 'required',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi'     => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //find kategori by ID
        $menu = Menu::find($id);

        // update menu without image
            $menu->update([
                'nama'     => $request->nama,
                'idkategori'     => $request->idkategori,
                'harga'     => $request->harga,
                'stok'     => $request->stok,
                'deskripsi'     => $request->deskripsi,
            ]);

    }

    /**
     * destroy
     *
     * @param  mixed $menu
     * @return void
     */
    public function destroy($id)
    {

        //find menu by ID
        $menu = Menu::find($id);

        $order = OrderDetail::where('idmenu', $id)->count();

        if ($order > 0) {
            return response()->json(['message' => 'Menu tidak dapat dihapus karena masih terkait dengan Order Detail!']);
        }

        //delete image
        Storage::delete('public/fotos/'.basename($menu->image));

        //delete menu
        $menu->delete();

        //return response
        return response()->json(['message' => 'Menu Berhasil Dihapus!']);
    }

    public function getByKategori($id)
    {
        $menu = Menu::where('idkategori', $id)->with('kategori')->get();

        return response()->json([
            'result' => $menu,
        ]);
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $menu
     * @return void
     */
    public function updateStok(Request $request, $id)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'stok' => 'required|integer|min:0',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //find kategori by ID
        $menu = Menu::find($id);

        $menu->update([
            'stok'     => $menu->stok + $request->stok,
        ]);

        //return response
        return response()->json(['message' => 'Stok Berhasil Di Update!']);
    }
}
