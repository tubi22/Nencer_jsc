<?php

namespace App\Exports;


use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Receipt;
use Carbon\Carbon;

class ReceiptExport implements FromCollection,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $date;
    /**
     * @param mixed $date filter.
     */

    public function __construct($date){
        $this->date = $date;    
    }

    public function collection()
    {
        //lenh query de lau du lieu export
                $receipts = Receipt::join(
            'categories','receipts.category_id', 'categories.id'
            )->select(
                'receipts.id','receipts.name','categories.name as category_name',
                'receipts.total_price','receipts.quantity','receipts.delivery_date',
                'receipts.note','receipts.type','receipts.status'
            )->whereDate('receipts.created_at', $this->date)->get();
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
                    $deliveryDate = Carbon::create($receipt->delivery_date);
                    $receipt->delivery_date = $deliveryDate->format('Y-m-d');
                    unset($receipt->type,$receipt->status);
                }
            }
            return $receipts;
        }

       public function headings(): array
    {
        return [
            'ID',
            'Tên đơn hàng',
            'Danh mục',
            'Tổng chi phí(VND)',
            'Số sản phẩm',
            'Ngày giao',
            'Ghi chú',
            'Loại',
            'Trạng thái'
        ];
    }
}
