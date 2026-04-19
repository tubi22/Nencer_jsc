<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Storage;
use App\Models\Receipt;

class StorageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $storages = Storage::leftjoin('receipts','storages.id','receipts.storage_id')
            ->select(
                'storages.id','storages.name','storages.cost',
                DB::raw('SUM(receipts.quantity) as total')
            )->whereNull('storages.deleted_at')
            ->groupBy('storages.id', 'storages.name', 'storages.cost')->get();
        return view('pages.storage.index', compact('storages'));
    }


    /**
     * Controller method soft delete a storage
     */
    public function delete($id)
    {
        $storages = Storage::find($id);
        $storages->deleted_at = date('Y-m-d h:i:s');
        $storages->update();
        return redirect('/storages/index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view ('pages.storage.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $param = $request->all();
        $storage = new Storage();
        $storage->name = $param['name'];
        $storage->cost = $param['cost'];
        $storage->save();
        return redirect('/storages/index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $storage = Storage::find($id);
        //Neu khong tim thay storage thi dieu huong ve man hinh index
        if(!$storage){
            return redirect('/storages/index');
        }
        $receipts = Receipt::join(
            'categories','receipts.category_id', 'categories.id'
            )->select(
                'receipts.id','receipts.name','categories.name as category_name',
                'receipts.total_price','receipts.quantity','receipts.delivery_date',
                'receipts.note','receipts.type','receipts.status'
            )->where('storage_id', $storage->id)->get();
            $totalReceipted = 0;
            //Kiem tra neu co du lieu thi convert lai trong type va status
            if(count($receipts)> 0){
                foreach($receipts as $receipt){
                    if ($receipt->type == Receipt::InStock){
                        $receipt->type_txt = "Đơn nhập";
                    }
                    if ($receipt->type == Receipt::OutStock){
                        $receipt->type_txt = "Đơn xuất";
                    }
                    if ($receipt->status == Receipt::STATUS_PROCESSING){
                        $receipt->status_txt = "Đang xử lý";
                    }
                    if ($receipt->status == Receipt::STATUS_DONE){
                        $totalReceipted++;
                        $receipt->status_txt = "Hoàn thành";
                    }
                }
            }
        $totalReceipt = count($receipts);
        return view('pages.storage.edit',compact('storage','receipts','totalReceipted'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $storage = Storage::find($id);
        $param = $request->all();
        $storage->name = $param['name'];
        $storage->cost = $param['cost'];
        $storage->update();
        return redirect('/storages/edit/' . $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
